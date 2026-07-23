<?php

namespace App\Models;

use CodeIgniter\Model;

class RiwayatSuratKeluarModel extends Model
{
    protected $table            = 'riwayat_surat_keluar';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'surat_keluar_id',
        'keterangan',
        'user_id',
        'created_at',
        'updated_at',
    ];

    public function getRiwayat($id)
    {
        $riwayat = $this->db->table('riwayat_surat_keluar as r');
        $riwayat->select('r.*, s.no_surat');
        $riwayat->join('surat_keluar as s', 's.id_surat_keluar = r.surat_keluar_id', 'left');
        $riwayat->where('r.surat_keluar_id', $id);
        $riwayat->orderBy('r.created_at', 'desc');

        $query = $riwayat->get();

        return $query->getResult();
    }
}
