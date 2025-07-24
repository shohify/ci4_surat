<?php

namespace App\Models;

use CodeIgniter\Model;

class DisposisiSuratKeluarModel extends Model
{
    protected $table            = 'disposisi_surat_keluar';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'surat_keluar_id',
        'user_id',
    ];

    public function hapus($id)
    {
        return $this->db->table('disposisi_surat_keluar')
            ->where('surat_keluar_id', $id)
            ->delete();
    }

    public function sudahDisposisi($idSurat, $idUser): bool
    {
        return $this->where('surat_keluar_id', $idSurat)
            ->where('user_id', $idUser)
            ->countAllResults() > 0;
    }
}
