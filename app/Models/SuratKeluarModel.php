<?php

namespace App\Models;

use CodeIgniter\Model;

class SuratKeluarModel extends Model
{
    protected $table            = 'surat_keluar';
    protected $primaryKey       = 'id_surat_keluar';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'surat_masuk_id',
        'nomor_surat_masuk',
        'template',
        'jenis_surat',
        'klien_id',
        'nama_klien',
        'tempat',
        'no_surat',
        'tgl_surat',
        'lampiran',
        'file_lampiran',
        'perihal',
        'konten',
        'penerbit_id',
        'progres',
        'status',
        'prioritas',
        'file_scan',
        'qrcode',
        'qrcode_dirops',
        'qrcode_kadiv',
        'tagas',
        'handle_by',
        'catatan_kadiv',
        'catatan_dirops',
        'catatan_dirut',
        'tgl_kirim',
        'waktu_kirim',
        'metode_kirim',
        'tgl_approve_kadiv',
        'tgl_approve_dirops',
        'tgl_approve_dirut',
        'tgl_arsip',
        'created_at',
        'updated_at',
        'user_id_input',
        'divisi',
        'perusahaan_id',
        'divisi_id'

    ];

    public function generateNomorSurat()
    {
        $currentYear = date('Y');

        // Cek nomor surat terakhir di tahun ini berdasarkan parsing tahun dari nomor_surat
        $lastSurat = $this->like('no_surat', "/{$currentYear}", 'before')
            ->orderBy('no_surat', 'DESC')
            ->first();

        if ($lastSurat) {
            // Ambil nomor urut dari surat terakhir dan tambahkan 1
            $lastNomor = (int) substr($lastSurat->no_surat, 0, 3);
            $newNomor = $lastNomor + 1;
        } else {
            // Reset nomor jika tidak ada surat di tahun ini
            $newNomor = 1;
        }

        // Format bulan dalam angka romawi
        $bulanRomawi = [
            'I',
            'II',
            'III',
            'IV',
            'V',
            'VI',
            'VII',
            'VIII',
            'IX',
            'X',
            'XI',
            'XII'
        ];
        $bulan = $bulanRomawi[date('n') - 1];

        // Format nomor surat
        $formattedNomorSurat = str_pad($newNomor, 3, '0', STR_PAD_LEFT) . "/MSO/{$bulan}/{$currentYear}";

        return $formattedNomorSurat;
    }

    // SERVERSIDE DATATABLE
    public function getDatatables()
    {
        $request = service('request');
        $search = $request->getPost('search')['value'] ?? null;
        $order = $request->getPost('order');
        $columns = $request->getPost('columns');

        $builder = $this->select('surat_keluar.*')
                ->join('klien', 'klien.id_klien = surat_keluar.klien_id', 'left');
        $role = session()->get('role');
        $allakses = ['superadmin','dirops', 'dirut'];

        if(!in_array($role, $allakses)){
            $builder->where('surat_keluar.perusahaan_id', session()->get('perusahaan_id'));
            $builder->where('surat_keluar.divisi_id', session()->get('divisi_id'));
        }

        if ($search) {
            $builder->groupStart()
                ->like('surat_keluar.no_surat', $search)
                ->orLike('surat_keluar.perihal', $search)
                ->orLike('klien.nama_klien', $search)
                ->groupEnd();
        }

        // Default order
        $orderField = 'surat_keluar.created_at';
        $orderDir = 'desc';

        if ($order && isset($order[0]['column']) && isset($order[0]['dir']) && isset($columns[$order[0]['column']]['data'])) {
            $orderField = $columns[$order[0]['column']]['data'];
            $orderDir = $order[0]['dir'];
        }

        $builder->orderBy($orderField, $orderDir);
        return $builder;
    }

    public function getDataTablesResult()
    {
        $builder = $this->getDatatables();

        // Cast ke int agar tidak error
        $length = isset($_POST['length']) ? (int)$_POST['length'] : 10;
        $start  = isset($_POST['start']) ? (int)$_POST['start'] : 0;

        if ($length != -1) {
            $builder->limit($length, $start);
        }

        return $builder->get()->getResult();
    }

    public function countFiltered()
    {
        return $this->getDatatables()->countAllResults(false);
    }

    public function countAllData()
    {
        return $this->join('klien', 'klien.id_klien = surat_keluar.klien_id', 'left')->countAllResults();
    }

    public function getData()
    {

        $data = $this->db->table('surat_keluar');
        $data->select('surat_keluar.*');
        $data->join('klien', 'klien.id_klien = surat_keluar.klien_id', 'left');
        $data->orderBy('created_at', 'desc');
        $query = $data->get();

        return $query->getResult();
    }

    // DATA DRAFT Kasubdiv KADIV
    public function getDataDraft()
    {
        $perusahaan = session()->get('perusahaan_id');
        $divisi     = session()->get('divisi_id');

        $data = $this->db->table('surat_keluar');
        $data->select('surat_keluar.*, COALESCE(klien.nama_klien, surat_keluar.nama_klien) AS nama_klien');
        $data->where('progres', 'draft');
        $data->join('klien', 'klien.id_klien = surat_keluar.klien_id', 'left');
        $data->where('surat_keluar.perusahaan_id', $perusahaan);
        $data->where('surat_keluar.divisi_id', $divisi);
        $data->orderBy('surat_keluar.created_at', 'desc');
        $query = $data->get();

        return $query->getResult();
    }

    public function getDisposisi()
    {
        $id_user = session()->get('id_user');

        $disposisi = $this->db->table('surat_keluar');
        $disposisi->select('surat_keluar.*');
        $disposisi->where('progres', 'Proses Approve');
        $disposisi->join('klien', 'klien.id_klien = surat_keluar.klien_id', 'left');
        $disposisi->join('disposisi_surat_keluar', 'surat_keluar.id_surat_keluar = disposisi_surat_keluar.surat_keluar_id', 'left');
        $disposisi->where('disposisi_surat_keluar.user_id', $id_user);
        $disposisi->orderBy('surat_keluar.created_at', 'desc');
        $query = $disposisi->get();

        return $query->getResult();
    }

    // TAMBAH SURAT
    public function getSuratByUser()
    {
        $id_user = session()->get('id_user');
        $divisi  = session()->get('divisi');

        $surat = $this->db->table('surat_keluar');
        $surat->select('surat_keluar.*');
        $surat->join('klien', 'klien.id_klien = surat_keluar.klien_id', 'left');
        $surat->where('surat_keluar.user_id_input', $id_user);
        $surat->where('surat_keluar.divisi', $divisi);
        $query = $surat->get();

        return $query->getResult();
    }

    public function getSurat($id)
    {

        $edit = $this->db->table('surat_keluar');
        $edit->select('surat_keluar.*');
        $edit->where('id_surat_keluar', $id);
        $query = $edit->get();

        return $query->getResult();
    }

    public function getDetailByKode($kodeVerifikasi)
    {
        return $this->select('surat_keluar.*, karyawan.nama_lengkap, jabatan.nama_jabatan')
            ->join('karyawan', 'karyawan.id_karyawan = surat_keluar.penerbit_id', 'left')
            ->join('jabatan', 'jabatan.id_jabatan = karyawan.jabatan_id', 'left')
            ->where('surat_keluar.qrcode', $kodeVerifikasi)
            ->first();
    }

    //Detail Manual
    public function getManual($id)
    {
        $manual = $this->db->table('surat_keluar');
        $manual->select('surat_keluar.*');
        $manual->join('klien', 'klien.id_klien = surat_keluar.klien_id', 'left');
        $manual->where('surat_keluar.id_surat_keluar', $id);
        $manual->where('surat_keluar.jenis_surat', 'manual');

        if(session()->get('role') == 'klien'){
            $manual->where('surat_keluar.klien_id', session()->get('klien_id'));
        }
        $query = $manual->get();

        return $query->getResult();
    }

    //Disposisi
    public function disposisi($id_surat)
    {
        $query = "UPDATE surat_keluar SET progres='proses approve', status='belum dibaca'   where id_surat_keluar=$id_surat";
        return $this->db->query($query);
    }


    //CATATAN
    public function updateCatatanKadiv($id, $catatan_kadiv)
    {
        $query = "UPDATE surat_keluar SET catatan_kadiv = ? , progres = 'revisi-1' WHERE id_surat_keluar = $id";
        return $this->db->query($query, [$catatan_kadiv]);
    }

    public function updateCatatanDirops($id, $catatan_dirops)
    {
        $query = "UPDATE surat_keluar SET catatan_dirops = ? , progres = 'revisi-2' WHERE id_surat_keluar = $id";
        return $this->db->query($query, [$catatan_dirops]);
    }

    public function updateCatatanDirut($id, $catatan_dirut)
    {
        $query = "UPDATE surat_keluar SET catatan_dirut = ? , progres = 'revisi-3' WHERE id_surat_keluar = $id";
        return $this->db->query($query, [$catatan_dirut]);
    }

    //DATA KLIEN
    public function getSuratKeluar()
    {
        $id_klien = session()->get('klien_id');
        $data = $this->db->table('surat_keluar');
        $data->select('surat_keluar.*');
        $data->join('klien', 'klien.id_klien = surat_keluar.klien_id', 'left');
        $data->where('surat_keluar.klien_id', $id_klien);
        $data->where('surat_keluar.progres', 'Approve');
        $query = $data->get();

        return $query->getResult();
    }

    // Loporan serverside 
    // Method ambil data dengan filter dan paginasi (server-side DataTables)
    public function getDatatablesFiltered($start, $length, $search, $tgl_awal, $tgl_akhir, $klien_id, $progres)
    {
        $perusahaan = session()->get('perusahaan_id');
        $divisi     = session()->get('divisi_id');

        $builder = $this->db->table($this->table);
        $builder->select('surat_keluar.*');
        $builder->join('klien', 'klien.id_klien = surat_keluar.klien_id', 'left');

        if(!empty($perusahaan) && !empty($divisi)) {
            $builder->where('surat_keluar.perusahaan_id', $perusahaan);
            $builder->where('surat_keluar.divisi_id', $divisi);
        }

        // Filter pencarian global
        if (!empty($search)) {
            $builder->groupStart();
            $builder->like('surat_keluar.no_surat', $search);
            $builder->orLike('surat_keluar.perihal', $search);
            $builder->orLike('klien.nama_klien', $search);
            $builder->groupEnd();
        }

        // Filter tanggal terima
        if (!empty($tgl_awal)) {
            $builder->where('surat_keluar.tgl_surat >=', $tgl_awal);
        }
        if (!empty($tgl_akhir)) {
            $builder->where('surat_keluar.tgl_surat <=', $tgl_akhir);
        }

        // Filter klien
        if (!empty($klien_id)) {
            $builder->where('surat_keluar.klien_id', $klien_id);
        }

        // Filter produk
        if (!empty($progres)) {
            $builder->where('surat_keluar.progres', $progres);
        }

        // Pagination
        $builder->limit($length, $start);

        // Urut berdasarkan tanggal terima terbaru
        $builder->orderBy('surat_keluar.tgl_surat', 'DESC');

        return $builder->get()->getResult();
    }

    // Hitung total data tanpa filter (untuk DataTables)
    public function countAll()
    {
        return $this->countAllResults(false);
    }

    // Hitung total data dengan filter (untuk DataTables)
    public function countFilteredFiltered($search, $tgl_awal, $tgl_akhir, $klien_id, $progres)
    {
        $perusahaan = session()->get('perusahaan_id');
        $divisi     = session()->get('divisi_id');

        $builder = $this->db->table($this->table);
        $builder->join('klien', 'klien.id_klien = surat_keluar.klien_id', 'left');

        if(!empty($perusahaan) && !empty($divisi)) {
            $builder->where('surat_keluar.perusahaan_id', $perusahaan);
            $builder->where('surat_keluar.divisi_id', $divisi);
        }

        if (!empty($search)) {
            $builder->groupStart();
            $builder->like('surat_keluar.no_surat', $search);
            $builder->orLike('surat_keluar.perihal', $search);
            $builder->orLike('klien.nama_klien', $search);
            $builder->groupEnd();
        }

        if (!empty($tgl_awal)) {
            $builder->where('surat_keluar.tgl_surat >=', $tgl_awal);
        }
        if (!empty($tgl_akhir)) {
            $builder->where('surat_keluar.tgl_surat <=', $tgl_akhir);
        }

        if (!empty($klien_id)) {
            $builder->where('surat_keluar.klien_id', $klien_id);
        }

        if (!empty($progres)) {
            $builder->where('surat_keluar.progres', $progres);
        }


        return $builder->countAllResults();
    }

    // Export data
    public function getFiltered($tanggal_awal = null, $tanggal_akhir = null, $nama_klien = null, $progres = null)
    {
        $perusahaan = session()->get('perusahaan_id');
        $divisi     = session()->get('divisi_id');

        $builder = $this->db->table('surat_keluar');
        $builder->select('surat_keluar.*, klien.nama_klien');
        $builder->join('klien', 'klien.id_klien = surat_keluar.klien_id', 'left');
        if(!empty($perusahaan) && !empty($divisi)) {
            $builder->where('surat_keluar.perusahaan_id', $perusahaan);
            $builder->where('surat_keluar.divisi_id', $divisi);
        }
        $builder->orderBy('surat_keluar.tgl_surat', 'DESC');

        // Filter berdasarkan rentang tanggal
        if (!empty($tanggal_awal) && !empty($tanggal_akhir)) {
            $builder->where('surat_keluar.tgl_surat >=', $tanggal_awal);
            $builder->where('surat_keluar.tgl_surat <=', $tanggal_akhir);
        }

        if ($nama_klien) {
            $builder->where('surat_keluar.klien_id', $nama_klien);
        }

        if ($progres) {
            $builder->where('surat_keluar.progres', $progres);
        }

        // Mengambil data
        $query = $builder->get();
        return $query->getResult();
    }

    public function getAll($nama_klien = null, $progres = null)
    {
        $perusahaan = session()->get('perusahaan_id');
        $divisi     = session()->get('divisi_id');

        $builder = $this->db->table('surat_keluar');
        $builder->select('surat_keluar.*, klien.nama_klien');
        $builder->join('klien', 'klien.id_klien = surat_keluar.klien_id', 'left');
        if(!empty($perusahaan) && !empty($divisi)) {
            $builder->where('surat_keluar.perusahaan_id', $perusahaan);
            $builder->where('surat_keluar.divisi_id', $divisi);
        }
        $builder->orderBy('surat_keluar.tgl_surat', 'DESC');

        if (!empty($nama_klien)) {
            $builder->like('klien.nama_klien', $nama_klien);
        }

        if (!empty($progres)) {
            $builder->where('surat_keluar.progres', $progres);
        }

        return $builder->get()->getResult();
    }

    // Menghitung total surat
    public function total_surat_keluar_klien()
    {
        $klien_id = session()->get('klien_id');
        $query = $this->db->query("SELECT COUNT(id_surat_keluar) AS total_surat_keluar_klien FROM surat_keluar WHERE klien_id='$klien_id'");
        return $query->getResult();
    }

    public function total_surat_keluar()
    {
        $query = $this->db->query("SELECT COUNT(id_surat_keluar) AS total_surat_keluar FROM surat_keluar");
        return $query->getResult();
    }

    // export surat
    public function export($id)
    {
        $builder = $this->db->table('surat_keluar');
        $builder->select('surat_keluar.no_surat, surat_keluar.tgl_surat, surat_keluar.perihal, surat_keluar.lampiran,surat_keluar.tempat, surat_keluar.konten, surat_keluar.penerbit_id, surat_keluar.qrcode, klien.jenis_klien, COALESCE(klien.nama_klien, surat_keluar.nama_klien) as nama');
        $builder->join('klien', 'klien.id_klien = surat_keluar.klien_id', 'left');
        $builder->where('surat_keluar.id_surat_keluar', $id);
        return $builder->get()->getRow();
    }
}
