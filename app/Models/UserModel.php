<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'user';
    protected $primaryKey       = 'id_user';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $allowedFields    = [
        'klien_id',
        'karyawan_id',
        'username',
        'password',
        'role',
        'divisi',
        'divisi_id',
        'sub_divisi_id',
        'perusahaan_id',
        'jabatan',
        'nama_user',
        'email',
        'no_hp',
        'foto',
        'tgl_register',
        'status'
    ];

    public function getData()
    {
        $user = $this->db->table('user');
        $user->select('user.id_user, user.username, user.nama_user, user.role, user.divisi_id, user.sub_divisi_id, user.perusahaan_id, user.status, divisi.nama_divisi, sub_divisi.nama_sub_divisi');
        $user->join('divisi', 'divisi.id = user.divisi_id', 'left');
        $user->join('sub_divisi', 'sub_divisi.id = user.sub_divisi_id', 'left');
        $user->orderBy('role', 'ASC');
        $query = $user->get();

        return $query->getResult();
    }

    public function getUser($id)
    {

        $edit = $this->db->table('user');
        $edit->select('user.*');
        $edit->where('id_user', $id);
        $query = $edit->get();

        return $query->getResult();
    }

    public function getKadiv($divisi = null, $perusahaan = null)
    {
        $builder = $this->select('id_user, nama_user')
            ->where('role', 'kadiv');

        if (!empty($perusahaan)) {
            $builder->where('perusahaan_id', $perusahaan);
        }

        if (!empty($divisi)) {
            $builder->where('divisi_id', $divisi);
        }

        return $builder->get()->getResult();    
    }

    // public function getKadiv($divisi, $perusahaan)
    // {

    //     return $this->select('id_user, nama_user')
    //         ->where('role', 'kadiv')

    //         // jika perusahaan dan divisi not null

    //         ->where('perusahaan_id', $perusahaan)
    //         ->where('divisi_id', $divisi)
    //         ->get()
    //         ->getResult();
    // }

    public function getDirops()
    {

        return $this->select('id_user, nama_user')
            ->where('role', 'dirops')
            ->get()
            ->getResult();
    }

    public function getDirut()
    {
        $perusahaan = session()->get('perusahaan_id');
        return $this->select('id_user, nama_user')
            ->where('role', 'dirut')
            ->where('perusahaan_id', $perusahaan)
            ->get()
            ->getResult();
    }

    public function getStaf($divisi)
    {
        return $this->select('id_user, nama_user')
            ->where('divisi', $divisi)
            ->where('role', 'staf')
            ->where('status', 'Aktif')
            ->get()
            ->getResult();
    }

    public function getKadivNonCbs($divisi_cbs)
    {
        return $this->select('id_user, nama_user, divisi')
            ->where('role', 'kadiv')
            ->where('divisi !=', $divisi_cbs) // Ambil Kadiv dari CBS
            ->get()
            ->getResult();
    }

    // Menghitung total user
    public function total_user_aktif()
    {
        $query = $this->db->query("SELECT COUNT(id_user) AS total_user_aktif FROM user WHERE status='Aktif'");
        return $query->getResult();
    }

    public function total_user_nonaktif()
    {
        $query = $this->db->query("SELECT COUNT(id_user) AS total_user_nonaktif FROM user WHERE status='Non Aktif'");
        return $query->getResult();
    }
}
