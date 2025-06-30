<?php

namespace App\Models;

use CodeIgniter\Model;

class RiwayatSuratMasukModel extends Model
{
    protected $table            = 'riwayat_surat_masuk';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'surat_masuk_id',
        'keterangan',
        'user_id',
        'created_at',
        'updated_at',
    ];
}
