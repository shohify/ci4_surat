<?php

namespace App\Models;

use CodeIgniter\Model;

class DivisiModel extends Model
{
    protected $table            = 'divisi';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nama_divisi',
        'perusahaan_id'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';


    // Validation
    protected $validationRules      = [
        'nama_divisi' => 'required',
        'perusahaan_id' => 'required'
    ];
    protected $validationMessages   = [
        'nama_divisi' => [
            'required' => 'Nama divisi harus diisi.'
        ],
        'perusahaan_id' => [
            'required' => 'Perusahaan harus dipilih.'
        ]

    ];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;


    public function getData()
    {
        $builder = $this->db->table('divisi');
        $builder->select('divisi.*, perusahaan.nama_perusahaan');
        $builder->join('perusahaan', 'divisi.perusahaan_id = perusahaan.id_perusahaan', 'left');
        $query = $builder->get();
        return $query->getResult();
    }

    public function getDivisiByPerusahaan($perusahaan)
    {
        return $this->db->table('divisi')
            ->where('perusahaan_id', $perusahaan)
            ->get()
            ->getResult();
    }
}
