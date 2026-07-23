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
        $riwayat = $this->db->table('riwayat_surat_masuk as r');
        $riwayat->select('r.*, s.no_surat');
        $riwayat->join('surat_masuk as s', 's.id_surat_masuk = r.surat_masuk_id', 'left');
        $riwayat->where('r.surat_masuk_id', $id);
        $riwayat->orderBy('r.created_at', 'desc');

        $query = $riwayat->get();

        return $query->getResult();
    }
}
