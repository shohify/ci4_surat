<?php

namespace App\Models;

use CodeIgniter\Model;

class DisposisiKadivModel extends Model
{
    protected $table            = 'disposisi_kadiv';
    protected $primaryKey       = 'id_disposisi';
    protected $useAutoIncrement = true;
    protected $returnType       = 'opject';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'surat_masuk_id',
        'user_id',
    ];

    public function getData()
    {
        $id_user = session()->get('id_user');
        $builder = $this->db->table('surat_masuk');
        $builder->select('surat_masuk.*, CASE WHEN surat_masuk.klien_id IS NOT NULL AND surat_masuk.klien_id != 0 THEN klien.nama_klien ELSE surat_masuk.pengirim_non_klien END as nama_pengirim', false);
        $builder->join('klien', 'klien.id_klien = surat_masuk.klien_id', 'left');
        $builder->join('disposisi_kadiv', 'surat_masuk.id_surat_masuk = disposisi_kadiv.surat_masuk_id', 'left');
        $builder->where('surat_masuk.progres_surat ', 'Proses Disposisi');
        $builder->where('disposisi_kadiv.user_id', $id_user);
        $builder->groupStart()
            ->where('surat_masuk.catatan_kadiv', '')
            ->orWhere('surat_masuk.catatan_kadiv IS NULL')
            ->groupEnd();
        // $builder->where('surat_masuk.catatan_kadiv', '');
        $builder->orderBy('tgl_terima', 'DESC');
        $query = $builder->get();

        // Kembalikan hasil query
        return $query->getResult();
    }
}
