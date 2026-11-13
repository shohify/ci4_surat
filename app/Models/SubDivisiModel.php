<?php

namespace App\Models;

use CodeIgniter\Model;

class SubDivisiModel extends Model
{
    protected $table            = 'sub_divisi';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nama_sub_divisi',
        'divisi_id',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];


    public function getData(){
        $builder = $this->db->table('sub_divisi');
        $builder->select('sub_divisi.*, divisi.nama_divisi, perusahaan.nama_perusahaan');
        $builder->join('divisi', 'sub_divisi.divisi_id = divisi.id', 'left');
        $builder->join('perusahaan', 'divisi.perusahaan_id = perusahaan.id_perusahaan', 'left');
        $query = $builder->get();
        return $query->getResult();
    }
}
