<?php

use CodeIgniter\Database\BaseConnection;

if (!function_exists('kirim_notif_surat_masuk_dari_klien')) {
    /**
     * Kirim notifikasi WA ke user terkait saat surat dibuat
     *
     * @param string $noSurat
     * @param string $perihal
     * @param int $klienId
     * @return void
     */
    function kirim_notif_surat_masuk_dari_klien(string $no_surat, string $perihal, int $klien_id): void
    {
        $db = \Config\Database::connect();           // koneksi ke database utama
        $db_wa = \Config\Database::connect('wa_db'); // koneksi ke database WA

        // Ambil data klien
        $klien = $db->table('klien')
            ->where('id_klien', $klien_id)
            ->get()
            ->getRow();

        $nama_klien = $klien->nama_klien ?? 'Klien Tidak Diketahui';

        // Ambil user: Dirut internal + Dirut & PIC klien terkait
        $users = $db->table('user')
            ->groupStart()
            ->where('role', 'klien')
            ->where('klien_id', $klien_id)
            ->whereIn('jabatan', ['dirut', 'pic'])
            ->groupEnd()
            ->orGroupStart()
            ->where('role', 'dirut')
            ->groupEnd()
            ->get()
            ->getResultArray();

        // Kirim notifikasi WA ke masing-masing user
        foreach ($users as $user) {
            if (!empty($user['no_hp'])) {

                if (
                    $user['role'] === 'klien'
                    && in_array($user['jabatan'], ['dirut', 'pic'])
                    && $user['klien_id'] == $klien_id
                ) {

                    // Konfirmasi untuk Dirut & PIC klien
                    $pesan_wa = "📨 *Konfirmasi Pengiriman Surat*\n\n"
                        . "Surat telah berhasil dikirim ke sistem dengan rincian berikut:\n\n"
                        . "🔹 *No. Surat* : $no_surat\n"
                        . "🔹 *Perihal*   : $perihal\n\n"
                        . "Terima kasih. Surat akan segera diproses oleh pihak terkait.";
                } elseif ($user['role'] === 'dirut') {
                    // Notifikasi internal untuk Dirut perusahaan
                    $pesan_wa = "📩 *Notifikasi Surat Masuk*\n\n"
                        . "surat dari *$nama_klien* telah masuk ke sistem.\n\n"
                        . "🔹 *No. Surat* : $no_surat\n"
                        . "🔹 *Perihal*   : $perihal\n\n"
                        . "Mohon untuk dapat ditindaklanjuti.";
                } else {
                    continue; // Jika tidak relevan, skip
                }

                // Simpan ke outbox WA
                $db_wa->table('wa_outbox')->insert([
                    'phone'     => $user['no_hp'],
                    'pesan'     => $pesan_wa,
                    'id_users'  => 82 // ID user sistem (boleh disesuaikan)
                ]);
            }
        }
    }
}

if (!function_exists('kirim_notif_surat_keluar_ke_klien')) {
    /**
     * Kirim notifikasi WA ke user terkait saat surat dibuat
     *
     * @param string $no_surat
     * @param string $perihal
     * @param int $klien_tujuan
     * @return void
     */

    function kirim_notif_surat_keluar_ke_klien(string $nomor_surat, string $perihal, int $klien_id): void
    {
        $db = \Config\Database::connect(); // koneksi ke database utama
        $db_wa = \Config\Database::connect('wa_db'); // koneksi ke database WA

        // Ambil nama klien tujuan
        $db->table('klien')->where('id_klien', $klien_id)->get()->getRow();

        // Ambil user klien tujuan (role = klien, klien_id = klien_tujuan)
        $users = $db->table('user')
            ->where('role', 'klien')
            ->where('klien_id', $klien_id)
            ->whereIn('jabatan', ['dirut', 'pic'])
            ->get()
            ->getResultArray();

        // Format pesan WA
        $pesan_wa = "Surat dari PT Mitranet Software Online\n"
            . "No Surat: $nomor_surat\n"
            . "Perihal: $perihal\n";

        // Kirim ke wa_outbox
        foreach ($users as $user) {
            if (!empty($user['no_hp'])) {
                $db_wa->table('wa_outbox')->insert([
                    'phone' => $user['no_hp'],
                    'pesan' => $pesan_wa,
                    'id_users' => 82
                ]);
            }
        }
    }
}

if (!function_exists('kirim_notif_disposisi_surat_masuk')) {
    /**
     * Kirim notifikasi WA ke user terkait saat surat dibuat
     *
     * @param string $no_surat
     * @param string $perihal
     * @param int $klien_tujuan
     * @param int $id_surat
     * @return void
     */

    function kirim_notif_disposisi_surat_masuk(int $id_user_tujuan, int $id_surat): void
    {
        $db = \Config\Database::connect(); // koneksi ke database utama
        $db_wa = \Config\Database::connect('wa_db'); // koneksi ke database WA

        // Ambil data surat masuk dan nama klien
        $surat = $db->table('surat_masuk')
            ->select('surat_masuk.no_surat, surat_masuk.perihal, klien.nama_klien')
            ->join('klien', 'klien.id_klien = surat_masuk.klien_id', 'left')
            ->where('surat_masuk.id_surat_masuk', $id_surat)
            ->get()->getRow();

        // if (!$surat) {
        //     log_message('error', "Surat masuk tidak ditemukan.");
        //     return;
        // }

        // Ambil user tujuan
        $user = $db->table('user')->where('id_user', $id_user_tujuan)->get()->getRow();
        if (!$user || empty($user->no_hp)) {
            log_message('error', "Nomor HP user tujuan tidak ditemukan.");
            return;
        }

        // Format pesan WA
        $pesan_wa = "*Notifikasi Disposisi Surat*\n\n"
            . "Nomor Surat : *{$surat->no_surat}*\n"
            . "Perihal     : *{$surat->perihal}*\n"
            . "Klien       : *{$surat->nama_klien}*\n\n"
            . "Anda telah menerima disposisi surat.\nSilakan login aplikasi untuk memproses surat tersebut.";

        // Kirim ke tabel wa_outbox
        $db_wa->table('wa_outbox')->insert([
            'phone' => $user->no_hp,
            'pesan' => $pesan_wa,
            'id_users' => 82
        ]);
    }

    if (!function_exists('kirim_notif_disposisi_surat_keluar')) {
        /**
         * Kirim notifikasi WA ke user terkait saat surat keluar didisposisi
         *
         * @param int $id_user_tujuan
         * @param int $id_surat
         * @return void
         */
        function kirim_notif_disposisi_surat_keluar(int $id_user_tujuan, int $id_surat): void
        {
            $db = \Config\Database::connect(); // koneksi ke database utama
            $db_wa = \Config\Database::connect('wa_db'); // koneksi ke database WA

            // Ambil data surat keluar
            $surat = $db->table('surat_keluar')
                ->select('no_surat, perihal, prioritas')
                ->where('id_surat_keluar', $id_surat)
                ->get()->getRow();

            // if (!$surat) {
            //     log_message('error', "Surat keluar tidak ditemukan.");
            //     return;
            // }

            // Ambil user tujuan
            $user = $db->table('user')->where('id_user', $id_user_tujuan)->get()->getRow();
            if (!$user || empty($user->no_hp)) {
                log_message('error', "Nomor HP user dengan tidak ditemukan.");
                return;
            }

            // Format pesan WA
            $pesan_wa = "*Notifikasi Disposisi Surat Keluar*\n\n"
                . "Nomor Surat : *{$surat->nomor_surat}*\n"
                . "Perihal     : *{$surat->perihal}*\n"
                . "Prioritas   : *{$surat->prioritas}*\n\n"
                . "Anda telah menerima disposisi surat keluar.\nSilakan login aplikasi untuk menindaklanjuti.";

            // Kirim ke tabel wa_outbox
            $db_wa->table('wa_outbox')->insert([
                'phone' => $user->no_hp,
                'pesan' => $pesan_wa,
                'id_users' => 82
            ]);
        }
    }

    if (!function_exists('kirim_notif_disposisi_surat_tugas')) {
        /**
         * Kirim notifikasi WA ke user terkait saat surat keluar didisposisi
         *
         * @param int $id_user_tujuan
         * @param int $id_surat
         * @return void
         */
        function kirim_notif_disposisi_surat_tugas(int $id_user_tujuan, int $id_surat): void
        {
            $db = \Config\Database::connect(); // koneksi ke database utama
            $db_wa = \Config\Database::connect('wa_db'); // koneksi ke database WA

            // Ambil data surat keluar
            $surat = $db->table('surat_tugas')
                ->select('no_surat, tugas')
                ->where('id_surat_tugas', $id_surat)
                ->get()->getRow();

            // if (!$surat) {
            //     log_message('error', "Surat keluar tidak ditemukan.");
            //     return;
            // }

            // Ambil user tujuan
            $user = $db->table('user')->where('id_user', $id_user_tujuan)->get()->getRow();
            if (!$user || empty($user->no_hp)) {
                log_message('error', "Nomor HP user dengan tidak ditemukan.");
                return;
            }

            // Format pesan WA
            $pesan_wa = "*Notifikasi Disposisi Surat Tugas*\n\n"
                . "Nomor Surat : *{$surat->no_surat}*\n"
                . "Perihal     : *{$surat->tugas}*\n\n"
                . "Anda telah menerima disposisi surat tugas.\nSilakan login aplikasi untuk menindaklanjuti.";

            // Kirim ke tabel wa_outbox
            $db_wa->table('wa_outbox')->insert([
                'phone' => $user->no_hp,
                'pesan' => $pesan_wa,
                'id_users' => 82
            ]);
        }
    }
}
