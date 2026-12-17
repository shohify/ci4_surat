<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\LogNotifWAModel;
use CodeIgniter\HTTP\ResponseInterface;

class LogNotifWA extends BaseController
{
    protected $logNotifWaModel;

    public function __construct()
    {
        $this->logNotifWaModel = new LogNotifWAModel();
    }
    public function index()
    {
        $status = $this->request->getGet('status'); // opsional: ?status=gagal / ?status=terkirim

        $data = [
            'title'       => 'Log Error Notif WA',
            'logs'        => $this->logNotifWaModel->getLogs($status),
            'status'      => $status,
            'total_gagal' => $this->logNotifWaModel->countGagal(),
        ];

        return view('kelola/log_notif_wa/index', $data);
    }

    public function retry($id)
    {
        $superadminId = (int) session()->get('id_user');
        $hasil        = retry_notif_wa((int) $id, $superadminId);

        if ($hasil['status']) {
            session()->setFlashdata('pesan', $hasil['message']);
        } else {
            session()->setFlashdata('error', $hasil['message']);
        }

        return redirect()->to('/kelola/log-notif-wa');
    }

    public function retry_semua()
    {
        $superadminId = (int) session()->get('id_user');
        $logsGagal    = $this->logNotifWaModel->getGagal();

        if (empty($logsGagal)) {
            session()->setFlashdata('pesan', 'Tidak ada notifikasi gagal untuk dikirim ulang.');
            return redirect()->to('/kelola/log-notif-wa');
        }

        $berhasil = 0;
        $gagal    = 0;

        foreach ($logsGagal as $log) {
            $hasil = retry_notif_wa((int) $log->id, $superadminId);
            if ($hasil['status']) {
                $berhasil++;
            } else {
                $gagal++;
            }
        }

        if ($gagal === 0) {
            session()->setFlashdata('pesan', "Berhasil kirim ulang {$berhasil} notifikasi WA.");
        } else {
            session()->setFlashdata('alert', "Kirim ulang selesai: {$berhasil} berhasil, {$gagal} masih gagal.");
        }

        return redirect()->to('/kelola/log-notif-wa');
    }

    public function hapus($id)
    {
        $this->logNotifWaModel->hapusLog((int) $id);
        session()->setFlashdata('pesan', 'Data log berhasil dihapus.');

        return redirect()->to('/kelola/log-notif-wa');
    }
}
