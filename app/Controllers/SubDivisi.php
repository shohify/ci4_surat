<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\SubDivisiModel;
use App\Models\DivisiModel;
use CodeIgniter\HTTP\ResponseInterface;

class SubDivisi extends BaseController
{
    protected $subdivisiModel, $divisiModel;

    public function __construct()
    {
        $this->subdivisiModel = new SubDivisiModel();
        $this->divisiModel    = new DivisiModel();
    }
    public function index()
    {
        $data = [
            'title'     => 'Data Sub Divisi',
            'subdivisi' => $this->subdivisiModel->getData(),
            'divisi'    => $this->divisiModel->findAll(),
        ];

        return view('kelola/sub_divisi/index', $data);
    }

    public function add()
    {
        $valid = $this->validate([
            'nama_sub_divisi' => [
                'label' => 'Nama Sub Divisi',
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} harus diisi.'
                ]
            ],
            'divisi_id' => [
                'label' => 'Divisi',
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} harus dipilih.'
                ]
            ]
        ]);

        if (!$valid) {
            $error = $this->validator->listErrors();
            session()->setFlashdata('alert', $error);   

            return redirect()->back()->withInput();
        }

        $data = [
            'nama_sub_divisi' => $this->request->getPost('nama_sub_divisi'),
            'divisi_id'       => $this->request->getPost('divisi_id'),
        ];
        $this->subdivisiModel->insert($data);
        session()->setFlashdata('pesan', 'Data berhasil ditambahkan.');
        return redirect()->to('/kelola/sub-divisi');
    }


    public function update(){
        $valid = $this->validate([
            'nama_sub_divisi' => [
                'label' => 'Nama Sub Divisi',
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} harus diisi.'
                ]
            ],
            'divisi_id' => [
                'label' => 'Divisi',
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} harus dipilih.'
                ]
            ]
        ]);

        if (!$valid) {
            $error = $this->validator->listErrors();
            session()->setFlashdata('alert', $error);   

            return redirect()->back()->withInput();     
        }

        $data = [
            'nama_sub_divisi' => $this->request->getPost('nama_sub_divisi'),
            'divisi_id'       => $this->request->getPost('divisi_id'),
        ];
        $id = $this->request->getPost('id');
        if ($this->subdivisiModel->update($id, $data)) {
            session()->setFlashdata('pesan', 'Data berhasil diupdate.');
            return redirect()->to('/kelola/sub-divisi');
        } else {
            session()->setFlashdata('alert', 'Data gagal diupdate.');
            return redirect()->to('/kelola/sub-divisi');
        }
    }

    public function delete($id)
    {
        $this->subdivisiModel->delete($id);
        session()->setFlashdata('pesan', 'Data berhasil dihapus.');
        return redirect()->to('/kelola/sub-divisi');
    }
}
