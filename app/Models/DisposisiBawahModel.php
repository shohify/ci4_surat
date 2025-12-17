<?php

namespace App\Models;

use CodeIgniter\Model;

class DisposisiBawahModel extends Model
{
    protected $table            = 'disposisi_bawah';
    protected $primaryKey       = 'id_disposisi_bawah';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'surat_masuk_id',
        'user_id',
    ];

    public function simpanAtauUpdate($suratId, $userId, $data)
    {
        $existing = $this->where('surat_masuk_id', $suratId)
            ->where('user_id', $userId)
            ->first();

        if ($existing) {
            $this->where('surat_masuk_id', $suratId)
                ->where('user_id', $userId)
                ->set($data)
                ->update();
            return 'Updated';
        } else {
            $this->insert($data);
            return 'Disposisi';
        }
    }

    public function getData()
    {
        $id_user = session()->get('id_user');
        $builder = $this->db->table('surat_masuk');
        $builder->select('surat_masuk.*, user.nama_user, CASE WHEN surat_masuk.klien_id IS NOT NULL AND surat_masuk.klien_id != 0 THEN klien.nama_klien ELSE surat_masuk.pengirim_non_klien END as nama_pengirim', false);
        $builder->join('klien', 'klien.id_klien = surat_masuk.klien_id', 'left');
        $builder->join('disposisi_bawah', 'surat_masuk.id_surat_masuk = disposisi_bawah.surat_masuk_id', 'left');
        $builder->join('user', 'surat_masuk.user_id_input = user.id_user', 'left');
        $builder->whereIn('surat_masuk.progres_surat ', ['Proses Disposisi', 'Handle']);
        $builder->where('disposisi_bawah.user_id', $id_user);
        $builder->orderBy('tgl_terima', 'DESC');
        $query = $builder->get();

        return $query->getResult();
    }
}
