<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PerusahaanModel;
use App\Models\DivisiModel;
use CodeIgniter\HTTP\ResponseInterface;

class Divisi extends BaseController
{
    protected $perusahaanModel, $divisiModel;

    public function __construct()
    {
        $this->perusahaanModel = new PerusahaanModel();
        $this->divisiModel     = new DivisiModel();
    }
    public function index()
    {
        $data = [
            'title'       => 'Data Divisi',
            'divisi'      => $this->divisiModel->getData(),
            'perusahaans' => $this->perusahaanModel->findAll(),
        ];

        return view('kelola/divisi/index', $data);
    }

    public function add(){
        $valid = $this->validate([
            'nama_divisi' => [
                'label' => 'Nama Divisi',
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} harus diisi.'
                ]
            ],
            'perusahaan_id' => [
                'label' => 'Perusahaan',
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
            'nama_divisi'   => $this->request->getPost('nama_divisi'),
            'perusahaan_id' => $this->request->getPost('perusahaan_id'),
        ];

        $this->divisiModel->insert($data);

        session()->setFlashdata('pesan', 'Data berhasil ditambahkan.');
        return redirect()->to('/kelola/divisi');
    }

    public function update()
    {
        $valid = $this->validate([
            'nama_divisi' => [
                'label' => 'Nama Divisi',
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} harus diisi.'
                ]
            ],
            'perusahaan_id' => [
                'label' => 'Perusahaan',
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
            'nama_divisi'   => $this->request->getPost('nama_divisi'),
            'perusahaan_id' => $this->request->getPost('perusahaan_id'),
        ];

        $id = $this->request->getPost('id');

        //jika data berhasil diupdate, kembalikan pesan sukses
        if ($this->divisiModel->update($id, $data)) {
            session()->setFlashdata('pesan', 'Data berhasil diupdate.');
            return redirect()->to('/kelola/divisi');
        } else {
            session()->setFlashdata('alert', 'Data gagal diupdate.');
            return redirect()->to('/kelola/divisi');
        }
    }

    public function delete($id)
    {
        $this->divisiModel->delete($id);
        session()->setFlashdata('pesan', 'Data berhasil dihapus.');
        return redirect()->to('/kelola/divisi');
    }

    public function get_divisi_by_perusahaan()
    {
        if ($this->request->isAJAX()) {
            $perusahaan = $this->request->getPost('perusahaan_id');

            $data = $this->divisiModel->getDivisiByPerusahaan($perusahaan);

            return $this->response->setJSON($data); // Kirim JSON response
        }
    }
}
