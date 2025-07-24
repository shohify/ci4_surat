<?php

namespace App\Controllers\Dirops;

use App\Models\UserModel;
use App\Models\SuratKeluarModel;
use App\Controllers\BaseController;
use App\Models\RiwayatSuratKeluarModel;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\SuratKeluarApprovalModel;
use App\Models\DisposisiSuratKeluarModel;

class SuratKeluar extends BaseController
{
    protected $suratKeluarModel, $disposisiSuratKeluarModel, $suratKeluarApprovalModel, $userModel, $riwayatSuratKeluarModel;
    public function __construct()
    {
        $this->suratKeluarModel          = new SuratKeluarModel();
        $this->disposisiSuratKeluarModel = new DisposisiSuratKeluarModel();
        $this->suratKeluarApprovalModel  = new SuratKeluarApprovalModel();
        $this->userModel                 = new UserModel();
        $this->riwayatSuratKeluarModel   = new RiwayatSuratKeluarModel();
    }
    public function index()
    {
        $data = [
            'title'        => 'Surat Keluar',
            'suratkeluars' => $this->suratKeluarModel->getDisposisi(),
            'users'        => $this->userModel->getDirut(),
        ];

        return view('dirops/surat_keluar/index', $data);
    }

    public function catatan()
    {
        $validation = \Config\Services::validation();
        $validation->setRules([
            'catatan_dirops' => 'required'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()
                ->to(base_url('dirops/surat-keluar'))
                ->with('alert', 'Catatan wajib diisi');
        }

        // Ambil input
        $id = $this->request->getPost('id_surat_keluar');
        $catatan = $this->request->getPost('catatan_dirops');

        // Update catatan pada surat keluar
        $this->suratKeluarModel->updateCatatanDirops($id, $catatan);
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
            'keterangan'      => 'Surat Keluar diberi catatan oleh Dirops',
            'created_at'      => $now,
            'user_id'         => $user_id,
        ]);

        // Log user
        // $details = sprintf('%s memberikan catatan: "%s" pada surat keluar', $namaUser, $catatanKadiv);
        // log_user($userId, 'create', $details);

        return redirect()
            ->to('dirops/surat-keluar')
            ->with('pesan', 'Berhasil beri catatan');
    }

    public function disposisi()
    {
        $id_surat = $this->request->getPost('id_surat_keluar');
        $validation = \Config\Services::validation();
        $validation->setRules([
            'id_surat_keluar' => 'required',
            'namadirut' => [
                'label' => 'Dirut',
                'rules' => 'required',
                'errors' => ['required' => 'Dirut wajib diisi.']
            ],
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            $errors = $validation->getErrors();
            session()->setFlashdata('alert', implode(' ', $errors));
            return redirect()->to(base_url('/dirops/surat-keluar'))->withInput();
        }

        $surat = $this->suratKeluarModel->find($id_surat);
        if ($surat->status == 'belum dibaca') {
            session()->setFlashdata('alert', 'Disposisi gagal, harap baca surat terlebih dahulu dengan klik preview.');
            return redirect()->to(base_url('/dirops/surat-keluar'));
        }

        $id_user_dirut = $this->request->getPost('namadirut');

        // Ambil user;
        $user = $this->userModel->find($id_user_dirut);
        if (!$user) {
            session()->setFlashdata('alert', 'User tidak ditemukan.');
            return redirect()->to(base_url('/dirops/surat-keluar'));
        }

        // Cek jika disposisi ke user ini sudah ada
        if ($this->disposisiSuratKeluarModel->sudahDisposisi($id_surat, $id_user_dirut)) {
            session()->setFlashdata('alert', 'Surat ini sudah didisposisikan ke user tersebut.');
            return redirect()->to(base_url('/dirops/surat-keluar'));
        }

        // Simpan atau update catatan;
        $data = [
            'surat_keluar_id' => $id_surat,
            'user_id' => $id_user_dirut
        ];

        $this->disposisiSuratKeluarModel->insert($data);

        // Update status surat masuk
        $this->suratKeluarModel->disposisi($id_surat);

        // Riwayat Surat Masuk
        date_default_timezone_set('Asia/Jakarta');
        $now = date('Y-m-d H:i:s');
        $id_user = session()->get('id_user');
        $riwayat = [
            'surat_keluar_id' => $id_surat,
            'keterangan'      => 'Surat Keluar didisposisi oleh Dirops ke Dirut',
            'user_id'         => $id_user,
            'created_at'      => $now
        ];
        $this->riwayatSuratKeluarModel->insert($riwayat);

        // kirim_notif_disposisi_surat_keluar(
        //     $id_user,
        //     $id_surat
        // );

        session()->setFlashdata('pesan',  'Berhasil disposisi!');
        return redirect()->to(base_url('/dirops/surat-keluar'));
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
            'keterangan'     => 'Surat Keluar telah disetujui oleh Dirops',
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
        return redirect()->to(base_url('dirops/surat-keluar'));
    }

    public function update_status()
    {
        // Ambil ID dari request
        $id = $this->request->getPost('id_surat_keluar');

        if ($id) {

            $suratKeluar = $this->suratKeluarModel->find($id);

            // Cek jika status surat belum "sudah dibaca"
            if ($suratKeluar->status !== 'sudah dibaca') {
                // Update status surat menjadi "sudah dibaca"
                $update = $this->suratKeluarModel->update($id, ['status' => 'sudah dibaca']);

                if ($update) {
                    //riwayat surat
                    $id_user = session()->get('id_user');
                    date_default_timezone_set('Asia/Jakarta');
                    $created_at = date('Y-m-d H:i:s');
                    $riwayatData = [
                        'surat_keluar_id' => $id,
                        'keterangan' => 'Surat Keluar telah dibaca oleh Dirops',
                        'created_at' => $created_at,
                        'user_id' => $id_user,
                    ];
                    $this->riwayatSuratKeluarModel->save($riwayatData);

                    // //log user
                    // $details = $nama_user . ' telah membaca surat keluar';
                    // $action = 'dibaca';

                    // log_user($id_user, $action, $details);

                    return $this->response->setJSON(['success' => true]);
                }
            } else {
                // Jika status sudah "sudah dibaca", kembalikan response success tanpa menambahkan riwayat dan log
                return $this->response->setJSON(['success' => true, 'message' => 'Status surat sudah dibaca.']);
            }
        }
        return $this->response->setJSON(['success' => false, 'message' => 'Gagal memperbarui status surat.']);
    }
}
