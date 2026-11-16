<?php

namespace App\Controllers\Kasubdiv;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class SuratMasuk extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Surat Masuk',
        ];

        return view('kasubdiv/surat_masuk/index', $data);
    }
}
