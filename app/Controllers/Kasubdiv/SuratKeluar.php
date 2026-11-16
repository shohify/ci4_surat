<?php

namespace App\Controllers\Kasubdiv;

use App\Controllers\BaseController;
use App\Models\SuratKeluarModel;
use App\Models\UserModel;
use App\Models\RiwayatSuratKeluarModel;
use App\Models\DisposisiSuratKeluarModel;
use CodeIgniter\HTTP\ResponseInterface;

class SuratKeluar extends BaseController
{
    protected $suratKeluarModel, $userModel, $riwayatSuratKeluarModel, $disposisiSuratKeluarModel;

    public function __construct()
    {
        $this->suratKeluarModel        = new SuratKeluarModel();
        $this->userModel               = new UserModel();
        $this->riwayatSuratKeluarModel = new RiwayatSuratKeluarModel();
        $this->disposisiSuratKeluarModel = new DisposisiSuratKeluarModel();
    }
    public function index()
    {
        $perusahaan = session()->get('perusahaan_id');
        $divisi     = session()->get('divisi_id');
        $data = [
            'title'        => 'Surat Keluar',
            'suratkeluars' => $this->suratKeluarModel->getDataDraft(),
            'kadiv'        => $this->userModel->getKadiv($divisi, $perusahaan),
        ];

        return view('kasubdiv/surat_keluar/index', $data);
    }

    public function disposisi()
    {
        $id_surat = $this->request->getPost('id_surat_keluar');
        $validation = \Config\Services::validation();
        $validation->setRules([
            'id_surat_keluar' => 'required',
            'namakadiv' => [
                'label' => 'Kadiv',
                'rules' => 'required',
                'errors' => ['required' => 'Kadiv wajib diisi.']
            ],
        ]);

        $surat = $this->suratKeluarModel->find($id_surat);

        if (!$validation->withRequest($this->request)->run()) {
            $errors = $validation->getErrors();
            session()->setFlashdata('alert', implode(' ', $errors));
            return redirect()->to(base_url('/kasubdiv/surat-keluar'))->withInput();
        }

        if ($surat->status == 'belum dibaca') {
            session()->setFlashdata('alert', 'Disposisi gagal, harap baca surat terlebih dahulu dengan klik preview.');
            return redirect()->to(base_url('/kasubdiv/surat-keluar'));
        }

        $id_user_kadiv = $this->request->getPost('namakadiv');

        // Ambil user;
        $user = $this->userModel->find($id_user_kadiv);
        if (!$user) {
            session()->setFlashdata('alert', 'User tidak ditemukan.');
            return redirect()->to(base_url('/kasubdiv/surat-keluar'));
        }

        // Cek jika disposisi ke user ini sudah ada
        if ($this->disposisiSuratKeluarModel->sudahDisposisi($id_surat, $id_user_kadiv)) {
            session()->setFlashdata('alert', 'Surat ini sudah didisposisikan ke user tersebut.');
            return redirect()->to(base_url('/kasubdiv/surat-keluar'));
        }

        // Simpan atau update catatan;
        $data = [
            'surat_keluar_id' => $id_surat,
            'user_id'         => $id_user_kadiv,
        ];

        $this->disposisiSuratKeluarModel->insert($data);

        // Diposisisi
        $this->suratKeluarModel->disposisi($id_surat);


        // Riwayat Surat Masuk
        date_default_timezone_set('Asia/Jakarta');
        $now = date('Y-m-d H:i:s');
        $id_user = session()->get('id_user');
        $riwayat = [
            'surat_keluar_id' => $id_surat,
            'keterangan'     => 'Surat Keluar didisposisi oleh Kasubdiv ke Kadiv',
            'user_id'        => $id_user,
            'created_at'     => $now
        ];
        $this->riwayatSuratKeluarModel->insert($riwayat);

        // // Simpan riwayat
        // $this->riwayatSuratMasukModel->insert([
        //     'surat_masuk_id' => $id_surat,
        //     'status'         => $status,
        //     'keterangan'     => 'Kadiv ' . ($status === 'Updated' ? 'memperbarui' : 'memberikan') . ' catatan',
        //     'user_id'        => $id_user,
        //     'created_at'     => date('Y-m-d H:i:s')
        // ]);

        // kirim_notif_disposisi_surat_keluar(
        //     $id_user,
        //     $id_surat
        // );

        session()->setFlashdata('pesan',  'Berhasil disposisi!');
        return redirect()->to(base_url('/kasubdiv/surat-keluar'));
    }

    public function update_status()
    {
        // Ambil ID dari request
        $id = $this->request->getPost('id_surat_keluar');

        if ($id) {
            $model = new SuratKeluarModel();

            $suratKeluar = $model->find($id);

            // Cek jika status surat belum "sudah dibaca"
            if ($suratKeluar->status !== 'sudah dibaca') {
                // Update status surat menjadi "sudah dibaca"
                $update = $model->update($id, ['status' => 'sudah dibaca']);

                if ($update) {
                    //riwayat surat
                    $id_user = session()->get('id_user');
                    date_default_timezone_set('Asia/Jakarta');
                    $created_at = date('Y-m-d H:i:s');
                    $riwayatData = [
                        'surat_keluar_id' => $id,
                        'keterangan' => 'Surat Keluar telah dibaca oleh Kasubdiv',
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
