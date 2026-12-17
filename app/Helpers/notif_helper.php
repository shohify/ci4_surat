<?php

use CodeIgniter\Database\BaseConnection;

if (!function_exists('wa_now_jakarta')) {
    /**
     * Mengembalikan timestamp saat ini (Asia/Jakarta) dalam format Y-m-d H:i:s.
     */
    function wa_now_jakarta(): string
    {
        return (new \DateTime('now', new \DateTimeZone('Asia/Jakarta')))->format('Y-m-d H:i:s');
    }
}

if (!function_exists('log_notif_wa_file')) {
    /**
     * Menulis log error khusus notif WA ke file terpisah:
     * writable/logs/wa/wa-notif-YYYY-MM-DD.log
     *
     * @param string $jenis_notif
     * @param string $error_message
     * @param array<string, mixed> $context
     * @return void
     */
    function log_notif_wa_file(string $jenis_notif, string $error_message, array $context = []): void
    {
        try {
            $nowObj = new \DateTime('now', new \DateTimeZone('Asia/Jakarta'));
            $logDir = rtrim(WRITEPATH, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'logs' . DIRECTORY_SEPARATOR . 'wa';

            if (!is_dir($logDir)) {
                @mkdir($logDir, 0755, true);
            }

            $filePath = $logDir . DIRECTORY_SEPARATOR . 'wa-notif-' . $nowObj->format('Y-m-d') . '.log';

            // Hapus isi pesan panjang dari ringkasan konteks file agar log tetap ringkas
            $fileContext = $context;
            unset($fileContext['pesan']);

            $contextStr = !empty($fileContext)
                ? ' | ' . json_encode($fileContext, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
                : '';

            $line = "[{$nowObj->format('Y-m-d H:i:s')}] [ERROR] [{$jenis_notif}] {$error_message}{$contextStr}" . PHP_EOL;
            @file_put_contents($filePath, $line, FILE_APPEND | LOCK_EX);
        } catch (\Throwable $e) {
            // Jangan sampai error penulisan log mengganggu proses utama
        }
    }
}

if (!function_exists('catat_error_notif_wa')) {
    /**
     * Mencatat error notif WA ke DUA tempat sekaligus:
     * 1. File log khusus (writable/logs/wa/wa-notif-YYYY-MM-DD.log)
     * 2. Tabel database utama `log_notif_wa` (untuk tracking & retry)
     *
     * @param string $jenis_notif
     * @param string $error_message
     * @param array<string, mixed> $data
     * @return void
     */
    function catat_error_notif_wa(string $jenis_notif, string $error_message, array $data = []): void
    {
        // 1. Selalu catat ke file log khusus WA
        log_notif_wa_file($jenis_notif, $error_message, $data);

        // 2. Catat ke tabel log_notif_wa di DB utama (aman jika tabel belum dibuat / DB bermasalah)
        try {
            $db  = \Config\Database::connect();
            $now = wa_now_jakarta();

            $db->table('log_notif_wa')->insert([
                'jenis_notif'    => $jenis_notif,
                'id_surat'       => $data['id_surat'] ?? null,
                'id_user_tujuan' => $data['id_user_tujuan'] ?? null,
                'phone'          => $data['phone'] ?? null,
                'pesan'          => $data['pesan'] ?? null,
                'error_message'  => $error_message,
                'status'         => 'gagal',
                'retry_count'    => 0,
                'created_at'     => $now,
                'updated_at'     => $now,
            ]);
        } catch (\Throwable $e) {
            log_notif_wa_file(
                $jenis_notif,
                'Gagal menyimpan error ke tabel log_notif_wa: ' . $e->getMessage(),
                ['original_error' => $error_message]
            );
        }
    }
}

if (!function_exists('get_wa_db_connection')) {
    /**
     * Membuka koneksi ke wa_db secara aman dengan pengecekan timeout singkat.
     * Mengembalikan null jika server wa_db tidak dapat dijangkau atau gagal konek.
     *
     * @param int $timeout Batas waktu cek koneksi (detik)
     * @param string|null $error Output pesan error jika gagal
     * @return BaseConnection|null
     */
    function get_wa_db_connection(int $timeout = 2, ?string &$error = null): ?BaseConnection
    {
        try {
            $waConfig = config('Database')->wa_db ?? null;
            if (empty($waConfig) || empty($waConfig['hostname'])) {
                $error = 'Konfigurasi wa_db tidak ditemukan.';
                return null;
            }

            $port = !empty($waConfig['port']) ? (int) $waConfig['port'] : 3306;
            $conn = @fsockopen($waConfig['hostname'], $port, $errno, $errstr, $timeout);
            if (!$conn) {
                $error = "Server wa_db ({$waConfig['hostname']}:{$port}) tidak dapat dijangkau ({$errno}: {$errstr}).";
                return null;
            }
            fclose($conn);

            $db_wa = \Config\Database::connect('wa_db');
            $db_wa->initialize();
            return $db_wa;
        } catch (\Throwable $e) {
            $error = 'Gagal konek ke wa_db: ' . $e->getMessage();
            return null;
        }
    }
}

if (!function_exists('simpan_wa_outbox')) {
    /**
     * Menyimpan satu pesan ke tabel wa_outbox secara aman tanpa melempar error ke pemanggil.
     *
     * @param BaseConnection $db_wa
     * @param string $phone
     * @param string $pesan
     * @param int $id_users
     * @param string|null $error Output pesan error jika gagal
     * @return bool
     */
    function simpan_wa_outbox(BaseConnection $db_wa, string $phone, string $pesan, int $id_users = 82, ?string &$error = null): bool
    {
        try {
            $inserted = $db_wa->table('wa_outbox')->insert([
                'phone'    => $phone,
                'pesan'    => $pesan,
                'id_users' => $id_users,
            ]);

            if ($inserted === false) {
                $err   = $db_wa->error();
                $error = 'Gagal insert ke wa_outbox: ' . ($err['message'] ?? 'Unknown DB error');
                return false;
            }

            return true;
        } catch (\Throwable $e) {
            $error = 'Error saat insert ke wa_outbox: ' . $e->getMessage();
            return false;
        }
    }
}

if (!function_exists('retry_notif_wa')) {
    /**
     * Mengirim ulang satu record error dari tabel `log_notif_wa` (dipanggil dari controller Superadmin).
     *
     * @param int $log_id
     * @param int|null $retried_by ID user superadmin yang melakukan retry
     * @return array{status: bool, message: string}
     */
    function retry_notif_wa(int $log_id, ?int $retried_by = null): array
    {
        try {
            $db  = \Config\Database::connect();
            $log = $db->table('log_notif_wa')->where('id', $log_id)->get()->getRow();

            if (!$log) {
                return ['status' => false, 'message' => 'Data log tidak ditemukan.'];
            }

            if ($log->status === 'terkirim') {
                return ['status' => true, 'message' => 'Notifikasi ini sudah berstatus terkirim.'];
            }

            $phone = $log->phone;
            // Jika sebelumnya gagal karena no HP kosong, cek ulang dari tabel user
            if (empty($phone) && !empty($log->id_user_tujuan)) {
                $user  = $db->table('user')->where('id_user', $log->id_user_tujuan)->get()->getRow();
                $phone = $user->no_hp ?? null;
            }

            $now        = wa_now_jakarta();
            $retryCount = ((int) $log->retry_count) + 1;

            if (empty($phone) || empty($log->pesan)) {
                $errMsg = empty($phone)
                    ? 'Nomor HP tujuan masih kosong.'
                    : 'Isi pesan WA kosong sehingga tidak dapat dikirim ulang.';

                $db->table('log_notif_wa')->where('id', $log_id)->update([
                    'error_message' => $errMsg,
                    'retry_count'   => $retryCount,
                    'retried_by'    => $retried_by,
                    'retried_at'    => $now,
                    'updated_at'    => $now,
                ]);
                log_notif_wa_file($log->jenis_notif, "Retry gagal (log #{$log_id}): {$errMsg}");
                return ['status' => false, 'message' => $errMsg];
            }

            $connError = null;
            $db_wa     = get_wa_db_connection(2, $connError);
            if (!$db_wa) {
                $db->table('log_notif_wa')->where('id', $log_id)->update([
                    'phone'         => $phone,
                    'error_message' => $connError,
                    'retry_count'   => $retryCount,
                    'retried_by'    => $retried_by,
                    'retried_at'    => $now,
                    'updated_at'    => $now,
                ]);
                log_notif_wa_file($log->jenis_notif, "Retry gagal (log #{$log_id}): {$connError}", ['phone' => $phone]);
                return ['status' => false, 'message' => $connError];
            }

            $insertError = null;
            $ok          = simpan_wa_outbox($db_wa, $phone, $log->pesan, 82, $insertError);
            if (!$ok) {
                $db->table('log_notif_wa')->where('id', $log_id)->update([
                    'phone'         => $phone,
                    'error_message' => $insertError,
                    'retry_count'   => $retryCount,
                    'retried_by'    => $retried_by,
                    'retried_at'    => $now,
                    'updated_at'    => $now,
                ]);
                log_notif_wa_file($log->jenis_notif, "Retry gagal (log #{$log_id}): {$insertError}", ['phone' => $phone]);
                return ['status' => false, 'message' => $insertError];
            }

            $db->table('log_notif_wa')->where('id', $log_id)->update([
                'phone'       => $phone,
                'status'      => 'terkirim',
                'retry_count' => $retryCount,
                'retried_by'  => $retried_by,
                'retried_at'  => $now,
                'updated_at'  => $now,
            ]);

            return ['status' => true, 'message' => 'Notifikasi WA berhasil dikirim ulang.'];
        } catch (\Throwable $e) {
            log_notif_wa_file('retry_notif_wa', "Error sistem saat retry log #{$log_id}: " . $e->getMessage());
            return ['status' => false, 'message' => 'Terjadi kesalahan saat retry: ' . $e->getMessage()];
        }
    }
}

if (!function_exists('kirim_notif_surat_masuk_dari_klien')) {
    /**
     * Kirim notifikasi WA ke user terkait saat surat dibuat
     *
     * @param string $no_surat
     * @param string $perihal
     * @param int $klien_id
     * @return void
     */
    function kirim_notif_surat_masuk_dari_klien(string $no_surat, string $perihal, int $klien_id): void
    {
        $jenis = 'surat_masuk_klien';
        try {
            $db = \Config\Database::connect(); // koneksi ke database utama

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

            if (empty($users)) {
                return;
            }

            // Siapkan daftar pesan terlebih dahulu agar bisa dicatat ke log_notif_wa jika wa_db gagal
            $antrean = [];
            foreach ($users as $user) {
                if (empty($user['no_hp'])) {
                    continue;
                }

                if (
                    $user['role'] === 'klien'
                    && in_array($user['jabatan'], ['dirut', 'pic'])
                    && $user['klien_id'] == $klien_id
                ) {
                    $pesan_wa = "📨 *Konfirmasi Pengiriman Surat*\n\n"
                        . "Surat telah berhasil dikirim ke sistem dengan rincian berikut:\n\n"
                        . "🔹 *No. Surat* : $no_surat\n"
                        . "🔹 *Perihal*   : $perihal\n\n"
                        . "Terima kasih. Surat akan segera diproses oleh pihak terkait.";
                } elseif ($user['role'] === 'dirut') {
                    $pesan_wa = "📩 *Notifikasi Surat Masuk*\n\n"
                        . "surat dari *$nama_klien* telah masuk ke sistem.\n\n"
                        . "🔹 *No. Surat* : $no_surat\n"
                        . "🔹 *Perihal*   : $perihal\n\n"
                        . "Mohon untuk dapat ditindaklanjuti.";
                } else {
                    continue;
                }

                $antrean[] = [
                    'id_user_tujuan' => $user['id_user'] ?? null,
                    'phone'          => $user['no_hp'],
                    'pesan'          => $pesan_wa,
                ];
            }

            if (empty($antrean)) {
                return;
            }

            $connError = null;
            $db_wa     = get_wa_db_connection(2, $connError);
            if (!$db_wa) {
                foreach ($antrean as $item) {
                    catat_error_notif_wa($jenis, $connError, $item);
                }
                return;
            }

            foreach ($antrean as $item) {
                $insertError = null;
                if (!simpan_wa_outbox($db_wa, $item['phone'], $item['pesan'], 82, $insertError)) {
                    catat_error_notif_wa($jenis, $insertError, $item);
                }
            }
        } catch (\Throwable $e) {
            catat_error_notif_wa($jenis, $e->getMessage());
        }
    }
}

if (!function_exists('kirim_notif_surat_keluar_ke_klien')) {
    /**
     * Kirim notifikasi WA ke user terkait saat surat keluar dibuat
     *
     * @param string $nomor_surat
     * @param string $perihal
     * @param int $klien_id
     * @return void
     */
    function kirim_notif_surat_keluar_ke_klien(string $nomor_surat, string $perihal, int $klien_id): void
    {
        $jenis = 'surat_keluar_klien';
        try {
            $db = \Config\Database::connect(); // koneksi ke database utama

            // Ambil user klien tujuan (role = klien, klien_id = klien_tujuan)
            $users = $db->table('user')
                ->where('role', 'klien')
                ->where('klien_id', $klien_id)
                ->whereIn('jabatan', ['dirut', 'pic'])
                ->get()
                ->getResultArray();

            if (empty($users)) {
                return;
            }

            $pesan_wa = "Surat dari PT Mitranet Software Online\n"
                . "No Surat: $nomor_surat\n"
                . "Perihal: $perihal\n";

            $antrean = [];
            foreach ($users as $user) {
                if (!empty($user['no_hp'])) {
                    $antrean[] = [
                        'id_user_tujuan' => $user['id_user'] ?? null,
                        'phone'          => $user['no_hp'],
                        'pesan'          => $pesan_wa,
                    ];
                }
            }

            if (empty($antrean)) {
                return;
            }

            $connError = null;
            $db_wa     = get_wa_db_connection(2, $connError);
            if (!$db_wa) {
                foreach ($antrean as $item) {
                    catat_error_notif_wa($jenis, $connError, $item);
                }
                return;
            }

            foreach ($antrean as $item) {
                $insertError = null;
                if (!simpan_wa_outbox($db_wa, $item['phone'], $item['pesan'], 82, $insertError)) {
                    catat_error_notif_wa($jenis, $insertError, $item);
                }
            }
        } catch (\Throwable $e) {
            catat_error_notif_wa($jenis, $e->getMessage());
        }
    }
}

if (!function_exists('kirim_notif_disposisi_surat_masuk')) {
    /**
     * Kirim notifikasi WA ke user terkait saat surat masuk didisposisi
     *
     * @param int $id_user_tujuan
     * @param int $id_surat
     * @return void
     */
    function kirim_notif_disposisi_surat_masuk(int $id_user_tujuan, int $id_surat): void
    {
        $jenis = 'disposisi_surat_masuk';
        try {
            $db = \Config\Database::connect(); // koneksi ke database utama

            // Ambil data surat masuk dan nama klien
            $surat = $db->table('surat_masuk')
                ->select('surat_masuk.no_surat, surat_masuk.perihal, klien.nama_klien')
                ->join('klien', 'klien.id_klien = surat_masuk.klien_id', 'left')
                ->where('surat_masuk.id_surat_masuk', $id_surat)
                ->get()->getRow();

            if (!$surat) {
                catat_error_notif_wa($jenis, "Surat masuk ID {$id_surat} tidak ditemukan.", [
                    'id_surat'       => $id_surat,
                    'id_user_tujuan' => $id_user_tujuan,
                ]);
                return;
            }

            // Format pesan WA
            $pesan_wa = "*Notifikasi Disposisi Surat*\n\n"
                . "Nomor Surat : *{$surat->no_surat}*\n"
                . "Perihal     : *{$surat->perihal}*\n"
                . "Klien       : *{$surat->nama_klien}*\n\n"
                . "Anda telah menerima disposisi surat.\nSilakan login aplikasi untuk memproses surat tersebut.";

            // Ambil user tujuan
            $user = $db->table('user')->where('id_user', $id_user_tujuan)->get()->getRow();
            if (!$user || empty($user->no_hp)) {
                catat_error_notif_wa($jenis, "Nomor HP user ID {$id_user_tujuan} tidak ditemukan / kosong.", [
                    'id_surat'       => $id_surat,
                    'id_user_tujuan' => $id_user_tujuan,
                    'pesan'          => $pesan_wa,
                ]);
                return;
            }

            $context = [
                'id_surat'       => $id_surat,
                'id_user_tujuan' => $id_user_tujuan,
                'phone'          => $user->no_hp,
                'pesan'          => $pesan_wa,
            ];

            $connError = null;
            $db_wa     = get_wa_db_connection(2, $connError);
            if (!$db_wa) {
                catat_error_notif_wa($jenis, $connError, $context);
                return;
            }

            $insertError = null;
            if (!simpan_wa_outbox($db_wa, $user->no_hp, $pesan_wa, 82, $insertError)) {
                catat_error_notif_wa($jenis, $insertError, $context);
            }
        } catch (\Throwable $e) {
            catat_error_notif_wa($jenis, $e->getMessage(), [
                'id_surat'       => $id_surat,
                'id_user_tujuan' => $id_user_tujuan,
            ]);
        }
    }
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
        $jenis = 'disposisi_surat_keluar';
        try {
            $db = \Config\Database::connect(); // koneksi ke database utama

            // Ambil data surat keluar
            $surat = $db->table('surat_keluar')
                ->select('no_surat, perihal, prioritas')
                ->where('id_surat_keluar', $id_surat)
                ->get()->getRow();

            if (!$surat) {
                catat_error_notif_wa($jenis, "Surat keluar ID {$id_surat} tidak ditemukan.", [
                    'id_surat'       => $id_surat,
                    'id_user_tujuan' => $id_user_tujuan,
                ]);
                return;
            }

            // Format pesan WA
            $pesan_wa = "*Notifikasi Disposisi Surat Keluar*\n\n"
                . "Nomor Surat : *{$surat->no_surat}*\n"
                . "Perihal     : *{$surat->perihal}*\n"
                . "Prioritas   : *{$surat->prioritas}*\n\n"
                . "Anda telah menerima disposisi surat keluar.\nSilakan login aplikasi untuk menindaklanjuti.";

            // Ambil user tujuan
            $user = $db->table('user')->where('id_user', $id_user_tujuan)->get()->getRow();
            if (!$user || empty($user->no_hp)) {
                catat_error_notif_wa($jenis, "Nomor HP user ID {$id_user_tujuan} tidak ditemukan / kosong.", [
                    'id_surat'       => $id_surat,
                    'id_user_tujuan' => $id_user_tujuan,
                    'pesan'          => $pesan_wa,
                ]);
                return;
            }

            $context = [
                'id_surat'       => $id_surat,
                'id_user_tujuan' => $id_user_tujuan,
                'phone'          => $user->no_hp,
                'pesan'          => $pesan_wa,
            ];

            $connError = null;
            $db_wa     = get_wa_db_connection(2, $connError);
            if (!$db_wa) {
                catat_error_notif_wa($jenis, $connError, $context);
                return;
            }

            $insertError = null;
            if (!simpan_wa_outbox($db_wa, $user->no_hp, $pesan_wa, 82, $insertError)) {
                catat_error_notif_wa($jenis, $insertError, $context);
            }
        } catch (\Throwable $e) {
            catat_error_notif_wa($jenis, $e->getMessage(), [
                'id_surat'       => $id_surat,
                'id_user_tujuan' => $id_user_tujuan,
            ]);
        }
    }
}

if (!function_exists('kirim_notif_disposisi_surat_tugas')) {
    /**
     * Kirim notifikasi WA ke user terkait saat surat tugas didisposisi
     *
     * @param int $id_user_tujuan
     * @param int $id_surat
     * @return void
     */
    function kirim_notif_disposisi_surat_tugas(int $id_user_tujuan, int $id_surat): void
    {
        $jenis = 'disposisi_surat_tugas';
        try {
            $db = \Config\Database::connect(); // koneksi ke database utama

            // Ambil data surat tugas
            $surat = $db->table('surat_tugas')
                ->select('no_surat, tugas')
                ->where('id_surat_tugas', $id_surat)
                ->get()->getRow();

            if (!$surat) {
                catat_error_notif_wa($jenis, "Surat tugas ID {$id_surat} tidak ditemukan.", [
                    'id_surat'       => $id_surat,
                    'id_user_tujuan' => $id_user_tujuan,
                ]);
                return;
            }

            // Format pesan WA
            $pesan_wa = "*Notifikasi Disposisi Surat Tugas*\n\n"
                . "Nomor Surat : *{$surat->no_surat}*\n"
                . "Perihal     : *{$surat->tugas}*\n\n"
                . "Anda telah menerima disposisi surat tugas.\nSilakan login aplikasi untuk menindaklanjuti.";

            // Ambil user tujuan
            $user = $db->table('user')->where('id_user', $id_user_tujuan)->get()->getRow();
            if (!$user || empty($user->no_hp)) {
                catat_error_notif_wa($jenis, "Nomor HP user ID {$id_user_tujuan} tidak ditemukan / kosong.", [
                    'id_surat'       => $id_surat,
                    'id_user_tujuan' => $id_user_tujuan,
                    'pesan'          => $pesan_wa,
                ]);
                return;
            }

            $context = [
                'id_surat'       => $id_surat,
                'id_user_tujuan' => $id_user_tujuan,
                'phone'          => $user->no_hp,
                'pesan'          => $pesan_wa,
            ];

            $connError = null;
            $db_wa     = get_wa_db_connection(2, $connError);
            if (!$db_wa) {
                catat_error_notif_wa($jenis, $connError, $context);
                return;
            }

            $insertError = null;
            if (!simpan_wa_outbox($db_wa, $user->no_hp, $pesan_wa, 82, $insertError)) {
                catat_error_notif_wa($jenis, $insertError, $context);
            }
        } catch (\Throwable $e) {
            catat_error_notif_wa($jenis, $e->getMessage(), [
                'id_surat'       => $id_surat,
                'id_user_tujuan' => $id_user_tujuan,
            ]);
        }
    }
}
