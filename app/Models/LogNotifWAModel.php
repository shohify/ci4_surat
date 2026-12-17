<?php

namespace App\Models;

use CodeIgniter\Model;

class LogNotifWAModel extends Model
{
    protected $table            = 'log_notif_wa';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'jenis_notif',
        'id_surat',
        'id_user_tujuan',
        'phone',
        'pesan',
        'error_message',
        'status',
        'retry_count',
        'retried_by',
        'retried_at',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];



        /**
     * Ambil daftar log notif WA beserta nama user tujuan & superadmin yang retry.
     * Isi $status = 'gagal' atau 'terkirim' jika ingin filter, atau null untuk semua.
     */
    public function getLogs(?string $status = null)
    {
        $builder = $this->select('log_notif_wa.*, u.nama_user AS nama_tujuan, r.nama_user AS nama_retrier')
            ->join('user u', 'u.id_user = log_notif_wa.id_user_tujuan', 'left')
            ->join('user r', 'r.id_user = log_notif_wa.retried_by', 'left')
            ->orderBy('log_notif_wa.created_at', 'DESC');

        if (!empty($status)) {
            $builder->where('log_notif_wa.status', $status);
        }

        return $builder->findAll();
    }

    /**
     * Ambil semua log yang masih berstatus gagal (untuk proses retry semua).
     */
    public function getGagal(): array
    {
        return $this->where('status', 'gagal')
            ->orderBy('created_at', 'ASC')
            ->findAll();
    }

    /**
     * Hitung total notif yang masih gagal (bisa dipakai untuk badge sidebar).
     */
    public function countGagal(): int
    {
        return $this->where('status', 'gagal')->countAllResults();
    }

    /**
     * Hapus satu data log berdasarkan ID.
     */
    public function hapusLog(int $id): bool
    {
        return (bool) $this->delete($id);
    }
}
