<?php

namespace App\Controllers\Dirut;

use App\Models\SuratKeluarModel;
use App\Controllers\BaseController;
use App\Models\RiwayatSuratKeluarModel;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\SuratKeluarApprovalModel;
use App\Models\DisposisiSuratKeluarModel;

class SuratKeluar extends BaseController
{
    protected $suratKeluarModel, $disposisiSuratKeluarModel, $suratKeluarApprovalModel, $riwayatSuratKeluarModel;
    public function __construct()
    {
        $this->suratKeluarModel          = new SuratKeluarModel();
        $this->disposisiSuratKeluarModel = new DisposisiSuratKeluarModel();
        $this->suratKeluarApprovalModel  = new SuratKeluarApprovalModel();
        $this->riwayatSuratKeluarModel   = new RiwayatSuratKeluarModel();
    }
    public function index()
    {
        $data = [
            'title'        => 'Surat Keluar',
            'suratkeluars' => $this->suratKeluarModel->getDisposisi(),
        ];

        return view('dirut/surat_keluar/index', $data);
    }

    public function catatan()
    {
        $validation = \Config\Services::validation();
        $validation->setRules([
            'catatan_dirut' => 'required'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()
                ->to(base_url('dirut/surat-keluar'))
                ->with('alert', 'Catatan wajib diisi');
        }

        // Ambil input
        $id = $this->request->getPost('id_surat_keluar');
        $catatan = $this->request->getPost('catatan_dirut');

        // Update catatan pada surat keluar
        $this->suratKeluarModel->updateCatatanDirut($id, $catatan);
        // Hapus disposisi surat keluar
        $this->disposisiSuratKeluarModel->hapus($id);

        // Ambil data user dari session
        $session = session();
        $user_id = $session->get('id_user');
        // $namaUser = $session->get('nama_user');
        date_default_timezone_set('Asia/Jakarta');
        $now = date('Y-m-d H:i:s');

        // Buat riwayat surat keluar
        $this->riwayatSuratKeluarModel->save([
            'surat_keluar_id' => $id,
            'keterangan'      => 'Surat Keluar diberi catatan oleh Dirut',
            'created_at'      => $now,
            'user_id'         => $user_id,
        ]);

        // Log user
        // $details = sprintf('%s memberikan catatan: "%s" pada surat keluar', $namaUser, $catatanKadiv);
        // log_user($userId, 'create', $details);

        return redirect()
            ->to('dirut/surat-keluar')
            ->with('pesan', 'Berhasil beri catatan');
    }

    public function approve()
    {
        $id_surat = $this->request->getPost('id_surat_keluar');
        if (empty($id_surat)) {
            session()->setFlashdata('error', 'ID surat tidak ditemukan.');
            return redirect()->back();
        }

        $surat = $this->suratKeluarModel->find($id_surat);
        if (!$surat) {
            session()->setFlashdata('error', 'Surat tidak ditemukan.');
            return redirect()->back();
        }

        date_default_timezone_set('Asia/Jakarta');
        $now = date('Y-m-d H:i:s');

        // Ambil data user
        $userId   = session()->get('id_user');

        // Generate kode verifikasi hanya jika belum ada
        if (empty($surat->qrcode)) {
            $kodeVerifikasi = bin2hex(random_bytes(16)); // 32 char
            $this->suratKeluarModel->update($id_surat, [
                'qrcode' => $kodeVerifikasi,
                'progres' => 'approve'
            ]);
        } else {
            $kodeVerifikasi = $surat->qrcode;
        }

        // Simpan ke tabel approval
        $this->suratKeluarApprovalModel->save([
            'surat_keluar_id' => $id_surat,
            'approved_at'     => $now,
            'user_id'         => $userId
        ]);

        // Riwayat Surat Masuk
        date_default_timezone_set('Asia/Jakarta');
        $now = date('Y-m-d H:i:s');
        $id_user = session()->get('id_user');
        $riwayat = [
            'surat_keluar_id' => $id_surat,
            'keterangan'     => 'Surat Keluar telah disetujui oleh Dirut',
            'user_id'        => $id_user,
            'created_at'     => $now
        ];
        $this->riwayatSuratKeluarModel->insert($riwayat);

        // Simpan riwayat
        // $this->riwayatSuratKeluarModel->save([
        //     'surat_keluar_id' => $id_surat,
        //     'status'          => 'Approved',
        //     'keterangan'      => "Disetujui oleh $role",
        //     'created_at'      => $now,
        //     'user_id'         => $userId,
        // ]);

        // // Log user
        // log_user($userId, 'approve', "$namaUser ($role) menyetujui surat keluar");

        // kirim_notif_surat_keluar_ke_klien(
        //     $surat['no_surat'],
        //     $surat['perihal'],
        //     $surat['klien_id'],
        // );

        session()->setFlashdata('pesan', 'Berhasil approve surat.');
        return redirect()->to(base_url('dirut/surat-keluar'));
    }
}
