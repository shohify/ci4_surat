<?php

namespace App\Models;

use CodeIgniter\Model;

class RiwayatSuratTugasModel extends Model
{
    protected $table            = 'riwayat_surat_tugas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'surat_tugas_id',
        'keterangan',
        'user_id',
        'created_at',
        'updated_at',
    ];

    public function getData($id)
    {
        $riwayat = $this->db->table('riwayat_surat_tugas');
        $riwayat->select('riwayat_surat_tugas.*');
        $riwayat->where('surat_tugas_id', $id);
        $riwayat->orderBy('created_at', 'desc');

        $query = $riwayat->get();

        return $query->getResult();
    }
}
