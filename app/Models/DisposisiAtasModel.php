<?php

namespace App\Models;

use CodeIgniter\Model;

class DisposisiAtasModel extends Model
{
    protected $table            = 'disposisi_atas';
    protected $primaryKey       = 'id_disposisi_atas';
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
            return 'Created';
        }
    }

    public function getDataDirops()
    {
        $id_user = session()->get('id_user');
        // Buat query untuk mengambil surat masuk yang telah didisposisi oleh Kadiv
        $builder = $this->db->table('surat_masuk');
        $builder->select('surat_masuk.*, CASE WHEN surat_masuk.klien_id IS NOT NULL AND surat_masuk.klien_id != 0 THEN klien.nama_klien ELSE surat_masuk.pengirim_non_klien END as nama_pengirim', false);
        $builder->join('klien', 'klien.id_klien = surat_masuk.klien_id', 'left');
        $builder->join('disposisi_atas', 'surat_masuk.id_surat_masuk = disposisi_atas.surat_masuk_id', 'left');
        $builder->where('disposisi_atas.user_id', $id_user);
        $builder->groupStart()
            ->where('surat_masuk.catatan_dirops', '')
            ->orWhere('surat_masuk.catatan_dirops IS NULL')
            ->groupEnd();
        // $builder->where('surat_masuk.catatan_dirops', '');
        $builder->where('surat_masuk.progres_surat', 'Proses Disposisi');
        $builder->orderBy('tgl_terima', 'DESC');
        $query = $builder->get();

        // Kembalikan hasil query
        return $query->getResult();
    }

    public function getDataDirut()
    {
        $id_user = session()->get('id_user');
        // Buat query untuk mengambil surat masuk yang telah didisposisi oleh Kadiv
        $builder = $this->db->table('surat_masuk');
        $builder->select('surat_masuk.*, CASE WHEN surat_masuk.klien_id IS NOT NULL AND surat_masuk.klien_id != 0 THEN klien.nama_klien ELSE surat_masuk.pengirim_non_klien END as nama_pengirim', false);
        $builder->join('klien', 'klien.id_klien = surat_masuk.klien_id', 'left');
        $builder->join('disposisi_atas', 'surat_masuk.id_surat_masuk = disposisi_atas.surat_masuk_id', 'left');
        $builder->where('disposisi_atas.user_id', $id_user);
        $builder->whereIn('surat_masuk.progres_surat', ['Proses Disposisi', 'Handle']);
        $builder->orderBy('tgl_terima', 'DESC');
        $query = $builder->get();

        // Kembalikan hasil query
        return $query->getResult();
    }
}
