<?php

namespace App\Models;

use CodeIgniter\Model;

class SuratTugasModel extends Model
{
    protected $table            = 'surat_tugas';
    protected $primaryKey       = 'id_surat_tugas';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'no_surat',
        'nama_sekretaris',
        'pic',
        'anggota',
        'unit_kerja',
        'tempat',
        'alamat',
        'tugas',
        'kendaraan',
        'beban_biaya',
        'lama_bertugas',
        'tgl_tugas_mulai',
        'tgl_tugas_selesai',
        'jam_tugas',
        'tgl_berangkat',
        'jam_berangkat',
        'tgl_kembali',
        'jam_kembali',
        'lpj',
        'laporan',
        'keterangan',
        'status',
        'progres',
        'catatan_kadiv',
        'catatan_dirops',
        'catatan_dirut',
        'tgl_approve_dirut',
        'qrcode',
        'created_at',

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
        $formattedNomorSurat = str_pad($newNomor, 3, '0', STR_PAD_LEFT) . "/MSO-SPPK/{$bulan}/{$currentYear}";

        return $formattedNomorSurat;
    }

    public function getSurat($id)
    {

        $edit = $this->db->table('surat_tugas');
        $edit->select('surat_tugas.*');
        $edit->where('id_surat_tugas', $id);
        $query = $edit->get();

        return $query->getResult();
    }

    public function getSuratByUser()
    {
        $id_user = session()->get('id_user');
        $data = $this->db->table('surat_tugas');
        $data->select('surat_tugas.*');
        $data->join('disposisi_surat_tugas', 'surat_tugas.id_surat_tugas = disposisi_surat_tugas.surat_tugas_id', 'left');
        $data->where('disposisi_surat_tugas.user_id', $id_user);
        $data->where('surat_tugas.progres', 'Proses Approve');
        $query = $data->get();

        return $query->getResult();
    }

    public function getDetailByKode($kodeVerifikasi)
    {
        return $this->select('surat_tugas.*')
            ->where('qrcode', $kodeVerifikasi)
            ->first();
    }

    // Disposisi
    public function disposisi($id_surat)
    {
        $query = "UPDATE surat_tugas SET progres='proses approve'   where id_surat_tugas=$id_surat";
        return $this->db->query($query);
    }

    // Loporan serverside 
    // Method ambil data dengan filter dan paginasi (server-side DataTables)
    public function getDatatablesFiltered($start, $length, $search, $tgl_awal, $tgl_akhir, $progres)
    {
        $builder = $this->db->table($this->table);
        $builder->select('surat_tugas.*');
        // Filter pencarian global
        if (!empty($search)) {
            $builder->groupStart();
            $builder->like('no_surat', $search);
            $builder->orLike('tugas', $search);
            $builder->groupEnd();
        }

        // Filter tanggal terima
        if (!empty($tgl_awal)) {
            $builder->where('created_at >=', $tgl_awal);
        }
        if (!empty($tgl_akhir)) {
            $builder->where('created_at <=', $tgl_akhir);
        }

        // Filter produk
        if (!empty($progres)) {
            $builder->where('progres', $progres);
        }

        // Pagination
        $builder->limit($length, $start);

        // Urut berdasarkan tanggal terima terbaru
        $builder->orderBy('created_at', 'DESC');

        return $builder->get()->getResult();
    }

    // Hitung total data tanpa filter (untuk DataTables)
    public function countAll()
    {
        return $this->countAllResults(false);
    }

    // Hitung total data dengan filter (untuk DataTables)
    public function countFilteredFiltered($search, $tgl_awal, $tgl_akhir, $progres)
    {
        $builder = $this->db->table($this->table);

        if (!empty($search)) {
            $builder->groupStart();
            $builder->like('no_surat', $search);
            $builder->orLike('tugas', $search);
            $builder->groupEnd();
        }

        if (!empty($tgl_awal)) {
            $builder->where('created_at >=', $tgl_awal);
        }
        if (!empty($tgl_akhir)) {
            $builder->where('created_at <=', $tgl_akhir);
        }

        if (!empty($progres)) {
            $builder->where('progres', $progres);
        }


        return $builder->countAllResults();
    }

    // Export data
    public function getFiltered($tanggal_awal = null, $tanggal_akhir = null,  $progres = null)
    {
        // Memulai query builder
        $builder = $this->db->table('surat_tugas');
        $builder->select('surat_tugas.*');

        // Filter berdasarkan rentang tanggal
        if (!empty($tanggal_awal) && !empty($tanggal_akhir)) {
            $builder->where('created_at >=', $tanggal_awal);
            $builder->where('created_at <=', $tanggal_akhir);
        }

        if ($progres) {
            $builder->where('progres', $progres);
        }

        // Mengambil data
        $query = $builder->get();
        return $query->getResult(); // <--- pastikan getResult() digunakan
    }

    public function getAll($progres = null)
    {
        $builder = $this->db->table('surat_tugas');
        $builder->select('surat_tugas.*');

        if (!empty($progres)) {
            $builder->where('progres', $progres);
        }

        return $builder->get()->getResult();
    }
}
