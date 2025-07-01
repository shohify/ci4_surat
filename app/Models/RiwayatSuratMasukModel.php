<?php

namespace App\Models;

use CodeIgniter\Model;

class RiwayatSuratMasukModel extends Model
{
    protected $table            = 'riwayat_surat_masuk';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'surat_masuk_id',
        'keterangan',
        'user_id',
        'created_at',
        'updated_at',
    ];

    public function getRiwayat($id)
    {
        $riwayat = $this->db->table('riwayat_surat_masuk');
        $riwayat->select('riwayat_surat_masuk.*');
        $riwayat->where('surat_masuk_id', $id);
        $riwayat->orderBy('created_at', 'desc');

        $query = $riwayat->get();

        return $query->getResult();
    }
}
