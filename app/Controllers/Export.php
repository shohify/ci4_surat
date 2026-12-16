<?php

namespace App\Controllers;

use Mpdf\Mpdf;
use Endroid\QrCode\QrCode;
use App\Models\KaryawanModel;
use App\Models\SuratMasukModel;
use App\Models\SuratTugasModel;
use App\Models\SuratKeluarModel;
use App\Controllers\BaseController;
use Endroid\QrCode\Writer\PngWriter;
use CodeIgniter\HTTP\ResponseInterface;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;


class Export extends BaseController
{
    protected $suratMasukModel, $suratKeluarModel, $suratTugasModel, $karyawanModel;
    public function __construct()
    {
        $this->suratMasukModel  = new SuratMasukModel();
        $this->suratKeluarModel = new SuratKeluarModel();
        $this->suratTugasModel  = new SuratTugasModel();
        $this->karyawanModel    = new KaryawanModel();
    }

    public function export_backdate($id)
    {
        // Ambil data surat keluar
        $suratkeluar = $this->suratKeluarModel->export($id);

        // Ambil data penerbit
        $penerbit = $this->karyawanModel->getPenerbit($suratkeluar->penerbit_id);

        $penerbit_nama = $penerbit->nama_lengkap ?? '';
        $penerbit_jabatan = $penerbit->nama_jabatan ?? '';

        $jenis_klien = $suratkeluar->jenis_klien;
        if ($jenis_klien == 'Koperasi') {
            $kepada = 'General Manager';
        } else {
            $kepada = 'Direktur';
        }

        $qrImageBase64 = null;

        if (!empty($suratkeluar->qrcode)) {
            $url = base_url('verifikasi/surat/' . $suratkeluar->qrcode);
            $qrCode = new QrCode($url);
            $writer = new PngWriter();
            $result = $writer->write($qrCode);
            $qrImageBase64 = $result->getDataUri();
        } else {
            // Gambar default jika qrcode kosong (konversi ke base64)
            $defaultImagePath = FCPATH . 'assets/images/qrcode.jpg';
            $qrImageBase64 = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($defaultImagePath));
        }

        //Bersihkan sampah tag figure & colgroup bawaan CKEditor
        $konten = $suratkeluar->konten;
        $konten = preg_replace('/<\/?figure[^>]*>/i', '', $konten);
        $konten = preg_replace('/<colgroup>.*?<\/colgroup>/is', '', $konten);
        $suratkeluar->konten_surat = $konten;



        // // Penentuan QR Code
        // $qrcodePath       = 'qrcodes/' . $suratkeluar->qrcode;
        // $qrcode_dirops_path = 'qrcodes/' . $suratkeluar->qrcode_dirops;
        // $qrcode_kadiv_path  = 'qrcodes/' . $suratkeluar->qrcode_kadiv;
        // $defaultSignature = 'assets/images/qrcode.jpg';

        // if (!empty($suratkeluar->qrcode) && file_exists($qrcodePath)) {
        //     $qrcode = $qrcodePath;
        // } elseif (!empty($suratkeluar->qrcode_dirops) && file_exists($qrcode_dirops_path)) {
        //     $qrcode = $qrcode_dirops_path;
        // } elseif (!empty($suratkeluar->qrcode_kadiv) && file_exists($qrcode_kadiv_path)) {
        //     $qrcode = $qrcode_kadiv_path;
        // } else {
        //     $qrcode = $defaultSignature;
        // }

        // Inisialisasi mPDF
        $mpdf = new \Mpdf\Mpdf([
            // 'format' => [210, 330], // format F4
            'format' => [210, 297],
            'margin_top' => 31,
            //'margin_bottom' => 15,
            'margin_left' => 10,
            'margin_right' => 10,
			'margin_footer' => 8,
        ]);

        // margin mengikuti tinggi header/footer
        $mpdf->setAutoTopMargin = 'stretch';
        $mpdf->setAutoBottomMargin = 'stretch';
        $mpdf->autoMarginPadding = 5;
		
		// Agar ukuran tabel tidak mengecil otomatis dan merusak kalkulasi tinggi baris
		$mpdf->shrink_tables_to_fit = 1;
        // Keep-With-Table: menjaga kerapian pemotongan halaman
		$mpdf->use_kwt = true; 

        // Header
        $mpdf->SetHTMLHeader("
        <table width='100%' style='font-family: Cambria, sans-serif;'>
            <tr>
                <th rowspan='3'>
                    <img src='assets/images/mso.png' style='height: 60px;' alt='Logo Perusahaan' />
                </th>
                <td>
                    <h2>PT. Mitranet Software Online</h2>
                    <p>IT Consultant & Software Development</p>
                </td>
            </tr>
        </table>
    ");

        $mpdf->SetHTMLFooter("
    <div style='margin: 0; padding: 0;'>
        <hr style='margin: 0; padding: 0;'> <!-- Hapus margin agar nempel ke atas -->

        <table style='width: 100%; margin: 0; padding: 0; border: none;'>
            <tr>
                <!-- Logo bagian kiri -->
                <td style='width: 60%; text-align: left; vertical-align: top; padding: 0; margin: 0;'>
                    <div style='margin: 0; padding: 0;'>
                        <img src='assets/logo_produk_mso/MBS ONLINE.png' style='height: 60px; margin-right: 5px; vertical-align: middle;'>
                        <img src='assets/logo_produk_mso/MOBILE BANKING.png' style='height: 60px; margin-right: 5px; vertical-align: middle;'>
                        <img src='assets/logo_produk_mso/API GATEWAY.png' style='height: 60px; margin-right: 5px; vertical-align: middle;'>
                        <img src='assets/logo_produk_mso/VA.png' style='height: 60px; margin-right: 5px; vertical-align: middle;'>
                        <img src='assets/logo_produk_mso/Onemitra Pay.png' style='height: 60px; vertical-align: middle;'>
                    </div>
                </td>

                <!-- Alamat bagian kanan -->
                <td style='width: 72%; text-align: right; vertical-align: top; padding: 0; margin: 0;'>
                    <table style='text-align: left; padding: 0; margin: 0; border: none;'>
                        <tr><td style='padding: 0;'><b>Jalan Gerilya Tengah, Komplek Perum Griya Karang Indah Blok B4-5</b></td></tr>
                        <tr><td style='padding: 0;'>Purwokerto, Jawa Tengah 53142</td></tr>
                        <tr><td style='padding: 0;'>Telepon: (0281) 623 789 | Fax: (0281) 657 789</td></tr>
                        <tr><td style='padding: 0;'>Email: official@msodc.co.id | Website: <a href='http://www.msodc.co.id'>www.msodc.co.id</a></td></tr>
                    </table>
                </td>
                <!-- Baris terpisah untuk kolom paraf -->
                <tr>
                    <td colspan='2' style='text-align: right; padding-top: 10px;'>
                        <table border='1' style='border-collapse: collapse; text-align: center; width: 200px; float: right;'>
                            <tr>
                                <td colspan='3' style='height: 20px; font-weight: bold;'>Paraf</td>
                            </tr>
                            <tr>
                                <td style='height: 30px; width: 33.33%;'></td>
                                <td style='height: 30px; width: 33.33%;'></td>
                                <td style='height: 30px; width: 33.33%;'></td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </tr>
        </table>
    </div>
");

        // Konten utama
        $html = view('cetak/print_backdate', [
            // 'tgl_surat'        => $tanggal,
            // 'no_surat'         => $nomor,
            // 'lampiran'         => $lampiran,
            // 'perihal'          => $perihal,
            // 'nama_klien'       => $nama,
            // 'tempat'           => $tempat,
            // 'konten'           => $konten,
            'cetak'            => $suratkeluar,
            'kepada'           => $kepada,
            'qrcode'           => $qrImageBase64,
            'penerbit_nama'    => $penerbit_nama,
            'penerbit_jabatan' => $penerbit_jabatan,
        ]);

        //untuk menaikkan limit PCRE
        ini_set('memory_limit', '512M');
        ini_set('pcre.backtrack_limit', '5000000');
        ini_set('pcre.recursion_limit', '5000000');

        $mpdf->WriteHTML($html);

        // Encode hasil PDF sebagai base64 untuk dikembalikan via AJAX
        $pdfContent = base64_encode($mpdf->Output('', 'S'));

        return $this->response->setJSON([
            'pdf' => $pdfContent,
            'filename' => "Surat_Keluar_{$suratkeluar->no_surat}_{$suratkeluar->nama}.pdf"
        ]);
    }

    public function export_pengumuman($id)
    {
        // Mendapatkan data dari database berdasarkan ID
        $suratkeluar = $this->suratKeluarModel->find($id);
        if (!$suratkeluar) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Data surat keluar tidak ditemukan");
        }

        // Ambil data penerbit
        $penerbit = $this->karyawanModel->getPenerbit($suratkeluar->penerbit_id);

        $penerbit_nama = $penerbit->nama_lengkap ?? '';
        $penerbit_jabatan = $penerbit->nama_jabatan ?? '';

        // Data yang diambil dari database
        $nomor    = $suratkeluar->no_surat;
        $lampiran = $suratkeluar->lampiran;
        $tanggal  = $suratkeluar->tgl_surat;
        $perihal  = $suratkeluar->perihal;
        $tempat   = $suratkeluar->tempat;
        $content  = $suratkeluar->konten;

        // 1. Bersihkan sampah tag <span> dan </span >
        $content = preg_replace('/<span[^>]*>/i', '', $content);
        $content = str_replace('</span>', '', $content);

        // 2. Bersihkan inline style pada tag <ol> agar tidak crash di mPDF
        $content = preg_replace('/<ol\s+style="[^"]*"/i', '<ol', $content);

        if (!empty($suratkeluar->qrcode)) {
            $url = base_url('verifikasi/surat/' . $suratkeluar->qrcode);
            $qrCode = new QrCode($url);
            $writer = new PngWriter();
            $result = $writer->write($qrCode);
            $qrImageBase64 = $result->getDataUri();
        } else {
            // Gambar default jika qrcode kosong (konversi ke base64)
            $defaultImagePath = FCPATH . 'assets/images/qrcode.jpg'; // pastikan path-nya benar
            $qrImageBase64 = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($defaultImagePath));
        }
        // $qrcodePath = 'qrcodes/' . $suratkeluar->qrcode;
        // $defaultSignature = 'assets/images/ttd.png'; // Path tanda tangan default

        // if (empty($suratkeluar->qrcode) || !file_exists($qrcodePath)) {
        //     $qrcode = $defaultSignature; // Gunakan tanda tangan default jika QR code tidak ada
        // } else {
        //     $qrcode = $qrcodePath;
        // }
        // Inisialisasi mPDF
        $mpdf = new \Mpdf\Mpdf([
            'format' => [210, 330], //format f4
            'margin_top' => 35,
        ]);
        //margin mengikuti tinggi header/footer
        $mpdf->setAutoTopMargin = 'stretch';
        $mpdf->setAutoBottomMargin = 'stretch';

        // Mengatur header
        $mpdf->SetHTMLHeader("
        <table width='100%' style='font-family: Cambria, sans-serif;'>
            <tr>
                <th rowspan='3'>
                    <img src='assets/images/mso.png' style='height: 60px;' alt='Logo Perusahaan' />
                </th>
                <td>
                    <h2>PT. Mitranet Software Online</h2>
                    <p>IT Consultant & Software Development</p>
                </td>
            </tr>
        </table>
        <hr>
    ");

        $mpdf->SetHTMLFooter("
    <div style='margin: 0; padding: 0;'>
        <hr style='margin: 0; padding: 0;'>

        <table style='width: 100%; margin: 0; padding: 0; border: none;'>
            <tr>
                <!-- Logo bagian kiri -->
                <td style='width: 60%; text-align: left; vertical-align: top; padding: 0; margin: 0;'>
                    <div style='margin: 0; padding: 0;'>
                        <img src='assets/logo_produk_mso/MBS ONLINE.png' style='height: 60px; margin-right: 5px; vertical-align: middle;'>
                        <img src='assets/logo_produk_mso/MOBILE BANKING.png' style='height: 60px; margin-right: 5px; vertical-align: middle;'>
                        <img src='assets/logo_produk_mso/API GATEWAY.png' style='height: 60px; margin-right: 5px; vertical-align: middle;'>
                        <img src='assets/logo_produk_mso/VA.png' style='height: 60px; margin-right: 5px; vertical-align: middle;'>
                        <img src='assets/logo_produk_mso/Onemitra Pay.png' style='height: 60px; vertical-align: middle;'>
                    </div>
                </td>

                <!-- Alamat bagian kanan -->
                <td style='width: 72%; text-align: right; vertical-align: top; padding: 0; margin: 0;'>
                    <table style='text-align: left; padding: 0; margin: 0; border: none;'>
                        <tr><td style='padding: 0;'><b>Jalan Gerilya Tengah, Komplek Perum Griya Karang Indah Blok B4-5</b></td></tr>
                        <tr><td style='padding: 0;'>Purwokerto, Jawa Tengah 53142</td></tr>
                        <tr><td style='padding: 0;'>Telepon: (0281) 623 789 | Fax: (0281) 657 789</td></tr>
                        <tr><td style='padding: 0;'>Email: official@msodc.co.id | Website: <a href='http://www.msodc.co.id'>www.msodc.co.id</a></td></tr>
                    </table>
                </td>
                <!-- Baris terpisah untuk kolom paraf -->
                <tr>
                    <td colspan='2' style='text-align: right; padding-top: 10px;'>
                        <table border='1' style='border-collapse: collapse; text-align: center; width: 200px; float: right;'>
                            <tr>
                                <td colspan='3' style='height: 20px; font-weight: bold;'>Paraf</td>
                            </tr>
                            <tr>
                                <td style='height: 30px; width: 33.33%;'></td>
                                <td style='height: 30px; width: 33.33%;'></td>
                                <td style='height: 30px; width: 33.33%;'></td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </tr>
        </table>
    </div>
");


        // Konten utama
        $html = view('cetak/print_pengumuman', [
            'tanggal'          => $tanggal,
            'nomor'            => $nomor,
            'lampiran'         => $lampiran,
            'perihal'          => $perihal,
            'tempat'           => $tempat,
            'content'          => $content,
            'qrcode'           => $qrImageBase64,
            'penerbit_nama'    => $penerbit_nama,
            'penerbit_jabatan' => $penerbit_jabatan
        ]);

        //untuk menaikkan limit PCRE
        ini_set('pcre.backtrack_limit', 2000000);
        ini_set('pcre.recursion_limit', 2000000);

        $mpdf->WriteHTML($html);

        // Menyimpan PDF ke dalam string base64
        $pdfContent = base64_encode($mpdf->Output('', 'S'));

        // Mengembalikan respons JSON untuk AJAX
        return $this->response->setJSON(['pdf' => $pdfContent, 'filename' => "Surat_Keluar_{$nomor}.pdf"]);
        // $mpdf->WriteHTML($html);

        // // Menampilkan PDF sebagai unduhan
        // return $this->response->setHeader('Content-Type', 'application/pdf')
        //     ->setHeader('Content-Disposition', 'attachment; filename="Surat_Keluar_' . $nomor . '.pdf"')
        //     ->setBody($mpdf->Output('', 'S'));
    }

    public function export_surat_tugas($id)
    {

        $surattugas = $this->suratTugasModel->find($id);
        if (!$surattugas) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Data surat keluar tidak ditemukan");
        }

        // Data yang diambil dari database
        $no_surat          = $surattugas->no_surat;
        $unit_kerja        = $surattugas->unit_kerja;
        $tempat_dituju     = $surattugas->tempat;
        $alamat            = $surattugas->alamat;
        $tugas             = $surattugas->tugas;
        $tanggal_berangkat = $surattugas->tgl_berangkat;
        $tanggal_kembali   = $surattugas->tgl_kembali;
        $lama_bertugas     = $surattugas->lama_bertugas;
        $jam_tugas         = $surattugas->jam_tugas;
        $tgl_tugas_mulai   = $surattugas->tgl_tugas_mulai;
        $tgl_tugas_selesai = $surattugas->tgl_tugas_selesai;
        $lpj               = $surattugas->lpj;
        $keterangan        = $surattugas->keterangan;
        $jam_berangkat     = $surattugas->jam_berangkat;
        $jam_kembali       = $surattugas->jam_kembali;
        $laporan           = $surattugas->laporan;
        // Ganti baris baru (\n) dengan tag HTML <br>
        $keterangan = nl2br($keterangan);

        // Data dari database
        $anggota = $surattugas->anggota;

        // Memecah anggota menjadi array berdasarkan koma
        $anggota_array = [];  // Inisialisasi sebagai array kosong
        if ($anggota) {
            $anggota_array = explode(',', $anggota); // Memisahkan anggota berdasarkan koma
        }

        $qrImageBase64 = null;

        if (!empty($surattugas->qrcode)) {
            $url = base_url('verifikasi/surat-tugas/' . $surattugas->qrcode);
            $qrCode = new QrCode($url);
            $writer = new PngWriter();
            $result = $writer->write($qrCode);
            $qrImageBase64 = $result->getDataUri();
        } else {
            // Gambar default jika qrcode kosong (konversi ke base64)
            $defaultImagePath = FCPATH . 'assets/images/qrcodeno.jpg';
            $qrImageBase64 = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($defaultImagePath));
        }
        // $qrcode_path = 'qrcodes/surat_tugas/' . $surattugas->qrcode;
        // $default_signature = 'assets/images/qrcodeno.jpg'; // Path tanda tangan default

        // if (empty($surattugas->qrcode) || !file_exists($qrcode_path)) {
        //     $qrcode = $default_signature; // Gunakan tanda tangan default jika QR code tidak ada
        // } else {
        //     $qrcode = $qrcode_path;
        // }

        // // Memecah anggota menjadi array berdasarkan koma
        // $anggotaList = '';
        // if ($anggota) {
        //     $anggotaArray = explode(',', $anggota); // Memisahkan anggota berdasarkan koma
        //     foreach ($anggotaArray as $index => $anggota_item) {
        //         $anggotaList .= "<br>" . ($index + 1) . ") " . trim($anggota_item); // Menambahkan nomor urut
        //     }
        // }



        // Inisialisasi mPDF
        $mpdf = new \Mpdf\Mpdf([
            // 'format' => 'Legal',
            'format' => [210, 330], //format F4
            'margin_top' => 1,
            'margin_bottom' => 20,
            'margin-left' => 10,
            'margin-right' => 10
        ]);

        // Mengatur header
        //     $mpdf->SetHTMLHeader("
        //     <table width='100%' style='font-family: Arial, sans-serif;'>
        //         <tr>
        //             <th rowspan='3'>
        //                 <img src='assets/images/mso.png' style='height: 80px;' alt='Logo Perusahaan' />
        //             </th>
        //             <td>
        //                 <h1>PT. Mitranet Software Online</h1>
        //                 <p>IT Consultant & Software Development</p>
        //             </td>
        //         </tr>
        //     </table>
        //     <hr>
        // ");

        // Mengatur footer
        $mpdf->SetHTMLFooter("
        <table width='100%' style='font-size: 10px;'>
            <tr>
                <td style='text-align: center;'>
                    Jalan Gerilya Tengah, Komplek Perum Griya Karang Indah Blok B4-5 Purwokerto, Jawa Tengah 53142
                    <br>Telepon: (0281) 623 789 | Fax: (0281) 657 789
                </td>
                <td style='text-align: right;'></td>
            </tr>
        </table>
    ");

        // Konten utama
        $data = [
            'no_surat'          => $no_surat,
            'unit_kerja'        => $unit_kerja,
            'tempat'            => $tempat_dituju,
            'alamat'            => $alamat,
            'tugas'             => $tugas,
            'tgl_berangkat'     => $tanggal_berangkat,
            'tgl_kembali'       => $tanggal_kembali,
            'lama_bertugas'     => $lama_bertugas,
            'jam_tugas'         => $jam_tugas,
            'tgl_tugas_mulai'   => $tgl_tugas_mulai,
            'tgl_tugas_selesai' => $tgl_tugas_selesai,
            'lpj'               => $lpj,
            'keterangan'        => $keterangan,
            'anggota'           => $anggota_array,
            'qrcode'            => $qrImageBase64,
            'jam_berangkat'     => $jam_berangkat,
            'jam_kembali'       => $jam_kembali,
            'laporan'           => $laporan
        ];

        // Definisikan teks keterangan untuk setiap halaman
        $keterangan_halaman = [
            'Lembar 1 untuk Arsip ' . $surattugas->tempat,
            'Lembar 2 untuk Arsip PT. MITRANET SOFTWARE ONLINE',
            'Lembar 3 untuk Arsip Pegawai'
        ];

        // Loop untuk membuat 3 halaman
        foreach ($keterangan_halaman as $index => $keterangan_text) {
            // Tambahkan teks keterangan ke data yang akan dikirim ke view
            $data['keterangan_lembar'] = $keterangan_text;

            // Tentukan apakah tabel laporan harus ditampilkan.
            // Akan bernilai false untuk halaman pertama (index 0), dan true untuk halaman selanjutnya.
            $data['show_laporan'] = ($index > 0);

            // Tentukan nilai margin-top untuk tanda tangan kanan
            // Jika halaman pertama (index 0), margin -350px. Jika tidak, -420px.
            $data['signature_margin_top'] = ($index == 0) ? '-350px' : '-420px';

            // Render view menjadi HTML
            $html = view('cetak/print_surat_tugas', $data);

            // Tulis HTML ke PDF
            $mpdf->WriteHTML($html);

            // Tambahkan halaman baru jika ini bukan halaman terakhir
            if ($index < count($keterangan_halaman) - 1) {
                $mpdf->AddPage();
            }
        }

        $pdfContent = base64_encode($mpdf->Output('', 'S'));
        return $this->response->setJSON(['pdf' => $pdfContent, 'filename' => "Surat_Tugas_{$data['no_surat']}.pdf"]);

        // // Menulis konten ke dalam PDF
        // $mpdf->WriteHTML($html);

        // // Menyimpan PDF ke dalam string base64
        // $pdfContent = base64_encode($mpdf->Output('', 'S'));

        // // Mengembalikan respons JSON untuk AJAX
        // return $this->response->setJSON(['pdf' => $pdfContent, 'filename' => "Surat_Tugas_{$no_surat}.pdf"]);
    }

    // surat tugas driver
    public function export_surat_tugas_driver($id)
    {

        $surattugas = $this->suratTugasModel->find($id);
        if (!$surattugas) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Data surat tugas tidak ditemukan");
        }

        // Data yang diambil dari database
        $no_surat          = $surattugas->no_surat;
        $unit_kerja        = $surattugas->unit_kerja;
        $tempat_dituju     = $surattugas->tempat;
        $alamat            = $surattugas->alamat;
        $tugas             = $surattugas->tugas;
        $tanggal_berangkat = $surattugas->tgl_berangkat;
        $tanggal_kembali   = $surattugas->tgl_kembali;
        $lama_bertugas     = $surattugas->lama_bertugas;
        $jam_tugas         = $surattugas->jam_tugas;
        $tgl_tugas_mulai   = $surattugas->tgl_tugas_mulai;
        $tgl_tugas_selesai = $surattugas->tgl_tugas_selesai;
        $lpj               = $surattugas->lpj;
        $keterangan        = $surattugas->keterangan;
        $jam_berangkat     = $surattugas->jam_berangkat;
        $jam_kembali       = $surattugas->jam_kembali;
        $laporan           = $surattugas->laporan;
        // Ganti baris baru (\n) dengan tag HTML <br>
        $keterangan = nl2br($keterangan);

        // Data dari database
        $anggota = $surattugas->anggota;

        // Memecah anggota menjadi array berdasarkan koma
        $anggota_array = [];  // Inisialisasi sebagai array kosong
        if ($anggota) {
            $anggota_array = explode(',', $anggota); // Memisahkan anggota berdasarkan koma
        }

        $qrImageBase64 = null;

        if (!empty($surattugas->qrcode)) {
            $url = base_url('verifikasi/surat-tugas/' . $surattugas->qrcode);
            $qrCode = new QrCode($url);
            $writer = new PngWriter();
            $result = $writer->write($qrCode);
            $qrImageBase64 = $result->getDataUri();
        } else {
            // Gambar default jika qrcode kosong (konversi ke base64)
            $defaultImagePath = FCPATH . 'assets/images/qrcode.jpg';
            $qrImageBase64 = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($defaultImagePath));
        }
        
        // Inisialisasi mPDF
        $mpdf = new \Mpdf\Mpdf([
            // 'format' => 'Legal',
            'format' => [210, 330], //format F4
            'margin_top' => 1,
            'margin_bottom' => 20,
            'margin-left' => 10,
            'margin-right' => 10
        ]);

        // Mengatur footer
        $mpdf->SetHTMLFooter("
        <table width='100%' style='font-size: 10px;'>
            <tr>
                <td style='text-align: center;'>
                    Jalan Gerilya Tengah, Komplek Perum Griya Karang Indah Blok B4-5 Purwokerto, Jawa Tengah 53142
                    <br>Telepon: (0281) 623 789 | Fax: (0281) 657 789
                </td>
                <td style='text-align: right;'></td>
            </tr>
        </table>
    ");

        // Konten utama
        $data = [
            'no_surat'          => $no_surat,
            'unit_kerja'        => $unit_kerja,
            'tempat'            => $tempat_dituju,
            'alamat'            => $alamat,
            'tugas'             => $tugas,
            'tgl_berangkat'     => $tanggal_berangkat,
            'tgl_kembali'       => $tanggal_kembali,
            'lama_bertugas'     => $lama_bertugas,
            'jam_tugas'         => $jam_tugas,
            'tgl_tugas_mulai'   => $tgl_tugas_mulai,
            'tgl_tugas_selesai' => $tgl_tugas_selesai,
            'lpj'               => $lpj,
            'keterangan'        => $keterangan,
            'anggota'           => $anggota_array,
            'qrcode'            => $qrImageBase64,
            'jam_berangkat'     => $jam_berangkat,
            'jam_kembali'       => $jam_kembali,
            'laporan'           => $laporan
        ];

        // Render view menjadi HTML
        $html = view('cetak/print_surat_tugas_driver', $data);
        // Tulis HTML ke PDF
        $mpdf->WriteHTML($html);


        $pdfContent = base64_encode($mpdf->Output('', 'S'));
        return $this->response->setJSON(['pdf' => $pdfContent, 'filename' => "Surat_Tugas_{$data['no_surat']}.pdf"]);
    }

    // surat tugas direksi
    public function export_surat_tugas_direksi($id)
    {

        $surattugas = $this->suratTugasModel->find($id);
        if (!$surattugas) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Data surat tugas tidak ditemukan");
        }

        // Data yang diambil dari database
        $no_surat          = $surattugas->no_surat;
        $unit_kerja        = $surattugas->unit_kerja;
        $tempat_dituju     = $surattugas->tempat;
        $alamat            = $surattugas->alamat;
        $tugas             = $surattugas->tugas;
        $tanggal_berangkat = $surattugas->tgl_berangkat;
        $tanggal_kembali   = $surattugas->tgl_kembali;
        $lama_bertugas     = $surattugas->lama_bertugas;
        $jam_tugas         = $surattugas->jam_tugas;
        $tgl_tugas_mulai   = $surattugas->tgl_tugas_mulai;
        $tgl_tugas_selesai = $surattugas->tgl_tugas_selesai;
        $lpj               = $surattugas->lpj;
        $keterangan        = $surattugas->keterangan;
        $jam_berangkat     = $surattugas->jam_berangkat;
        $jam_kembali       = $surattugas->jam_kembali;
        $laporan           = $surattugas->laporan;
        // Ganti baris baru (\n) dengan tag HTML <br>
        $keterangan = nl2br($keterangan);

        // Data dari database
        $anggota = $surattugas->anggota;

        // Memecah anggota menjadi array berdasarkan koma
        $anggota_array = [];  // Inisialisasi sebagai array kosong
        if ($anggota) {
            $anggota_array = explode(',', $anggota); // Memisahkan anggota berdasarkan koma
        }

        $qrImageBase64 = null;

        if (!empty($surattugas->qrcode)) {
            $url = base_url('verifikasi/surat-tugas/' . $surattugas->qrcode);
            $qrCode = new QrCode($url);
            $writer = new PngWriter();
            $result = $writer->write($qrCode);
            $qrImageBase64 = $result->getDataUri();
        } else {
            // Gambar default jika qrcode kosong (konversi ke base64)
            $defaultImagePath = FCPATH . 'assets/images/qrcode.jpg';
            $qrImageBase64 = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($defaultImagePath));
        }
        
        // Inisialisasi mPDF
        $mpdf = new \Mpdf\Mpdf([
            // 'format' => 'Legal',
            'format' => [210, 330], //format F4
            'margin_top' => 1,
            'margin_bottom' => 20,
            'margin-left' => 10,
            'margin-right' => 10
        ]);

        // Mengatur footer
        $mpdf->SetHTMLFooter("
        <table width='100%' style='font-size: 10px;'>
            <tr>
                <td style='text-align: center;'>
                    Jalan Gerilya Tengah, Komplek Perum Griya Karang Indah Blok B4-5 Purwokerto, Jawa Tengah 53142
                    <br>Telepon: (0281) 623 789 | Fax: (0281) 657 789
                </td>
                <td style='text-align: right;'></td>
            </tr>
        </table>
    ");

        // Konten utama
        $data = [
            'no_surat'          => $no_surat,
            'unit_kerja'        => $unit_kerja,
            'tempat'            => $tempat_dituju,
            'alamat'            => $alamat,
            'tugas'             => $tugas,
            'tgl_berangkat'     => $tanggal_berangkat,
            'tgl_kembali'       => $tanggal_kembali,
            'lama_bertugas'     => $lama_bertugas,
            'jam_tugas'         => $jam_tugas,
            'tgl_tugas_mulai'   => $tgl_tugas_mulai,
            'tgl_tugas_selesai' => $tgl_tugas_selesai,
            'lpj'               => $lpj,
            'keterangan'        => $keterangan,
            'anggota'           => $anggota_array,
            'qrcode'            => $qrImageBase64,
            'jam_berangkat'     => $jam_berangkat,
            'jam_kembali'       => $jam_kembali,
            'laporan'           => $laporan
        ];

        // Render view menjadi HTML
        $html = view('cetak/print_surat_tugas_direksi', $data);
        // Tulis HTML ke PDF
        $mpdf->WriteHTML($html);


        $pdfContent = base64_encode($mpdf->Output('', 'S'));
        return $this->response->setJSON(['pdf' => $pdfContent, 'filename' => "Surat_Tugas_{$data['no_surat']}.pdf"]);
    }

    // Export IDS
    public function export_ids($id)
    {
        // Ambil data surat keluar
        $suratkeluar = $this->suratKeluarModel->find($id);

        // Ambil data penerbit
        $penerbit = $this->karyawanModel->getPenerbit($suratkeluar->penerbit_id);

        $penerbit_nama = $penerbit->nama_lengkap ?? '';
        $penerbit_jabatan = $penerbit->nama_jabatan ?? '';

        // Data surat keluar
        $nomor      = $suratkeluar->no_surat;
        $tanggal    = $suratkeluar->tgl_surat;
        $perihal    = $suratkeluar->perihal;
        $lampiran   = $suratkeluar->lampiran;
        $nama       = $suratkeluar->nama_klien;
        $tempat     = $suratkeluar->tempat;
        $konten     = $suratkeluar->konten;

        $qrImageBase64 = null;

        if (!empty($suratkeluar->qrcode)) {
            $url = base_url('verifikasi/surat/' . $suratkeluar->qrcode);
            $qrCode = new QrCode($url);
            $writer = new PngWriter();
            $result = $writer->write($qrCode);
            $qrImageBase64 = $result->getDataUri();
        } else {
            // Gambar default jika qrcode kosong (konversi ke base64)
            $defaultImagePath = FCPATH . 'assets/images/qrcode.jpg';
            if (file_exists($defaultImagePath)) {
                $qrImageBase64 = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($defaultImagePath));
            }
        }

        // Inisialisasi mPDF
        $mpdf = new Mpdf([
            'format' => [210, 297],
            'margin_top' => 31,
            'margin_bottom' => 25, // Beri ruang lebih untuk footer
            'margin_left' => 10,
            'margin_right' => 10,
        ]);

        // Header
        $mpdf->SetHTMLHeader("
            <table width='100%' style='font-family: Cambria, sans-serif;'>
                <tr>
                    <th rowspan='3'>
                        <img src='assets/images/ids.png' style='height: 60px;' alt='Logo Perusahaan' />
                    </th>
                    <td>
                        <h2>PT. INDOTEK DIGITAL SOLUSINDO</h2>
                        <p>Ruko Perum Griya Karang Indah Blok B.5</p>
                        <p>Jl Gerilya Kel. Karangpucung Kec. Purwokerto Selatan Kab. Banyumas</p>
                    </td>
                </tr>
            </table>
        ");

        $mpdf->SetHTMLFooter("
            <div style='font-family: Cambria, sans-serif; font-size: 8pt;'>
                <table style='width: 100%;'>
                    <tbody>
                        <tr>
                            <!-- Kolom kiri untuk mendorong konten ke kanan -->
                            <td style='width: 40%;'></td>
                            
                            <!-- Kolom kanan berisi semua konten footer -->
                            <td style='width: 90%; text-align: right; vertical-align: top;'>
                                
                                <!-- Alamat -->
                                <b>Jalan Gerilya Tengah, Komplek Perum Griya Karang Indah Blok B4-5 Purwokerto</b><br>
                                official@digitechsolusindo.co.id <br> 
                                <a href='https://www.digitechsolusindo.co.id'>www.digitechsolusindo.co.id</a>
                                
                                <!-- Tabel Paraf (dibuat dengan div agar float berfungsi baik) -->
                                <div style='text-align: right;'>
                                    <table border='1' style='display: inline-block; border-collapse: collapse; text-align: center; width: 200px; font-size: 9pt;'>
                                        <tbody>
                                            <tr>
                                                <td colspan='3' style='height: 20px; font-weight: bold;'>Paraf</td>
                                            </tr>
                                            <tr>
                                                <td style='height: 30px; width: 33.33%;'></td>
                                                <td style='height: 30px; width: 33.33%;'></td>
                                                <td style='height: 30px; width: 33.33%;'></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        ");

        // Konten utama
        $html = view('cetak/print_ids', [
            'tgl_surat'         => $tanggal,
            'no_surat'          => $nomor,
            'lampiran'          => $lampiran,
            'perihal'           => $perihal,
            'nama_klien'        => $nama,
            'tempat'            => $tempat,
            'konten'            => $konten,
            'qrcode'            => $qrImageBase64,
            'penerbit_nama'     => $penerbit_nama,
            'penerbit_jabatan'  => $penerbit_jabatan,
        ]);

        ini_set('pcre.backtrack_limit', 2000000);
        ini_set('pcre.recursion_limit', 2000000);
        $mpdf->WriteHTML($html);

        // Encode hasil PDF sebagai base64 untuk dikembalikan via AJAX
        $pdfContent = base64_encode($mpdf->Output('', 'S'));

        return $this->response->setJSON([
            'pdf' => $pdfContent,
            'filename' => "Surat_Keluar_{$nomor}.pdf"
        ]);
    }


    // Lapoaran Surat Masuk
    public function export_surat_masuk_pdf()
    {

        // Ambil data dari filter
        $tanggal_awal  = $this->request->getPost('tanggal_awal');
        $tanggal_akhir = $this->request->getPost('tanggal_akhir');
        $nama_klien    = $this->request->getPost('nama_klien');
        $progres       = $this->request->getPost('progres');

        if (empty($tanggal_awal) && empty($tanggal_akhir)) {
            $filteredData = $this->suratMasukModel->getAll($nama_klien, $progres);
            $periode = "Semua Data";
        } else {
            $filteredData = $this->suratMasukModel->getFiltered($tanggal_awal, $tanggal_akhir, $nama_klien, $progres);
            $periode = 'Periode ' . tanggal_indo($tanggal_awal) . ' s/d ' . tanggal_indo($tanggal_akhir);
        }

        $mpdf = new Mpdf([
            'format' => 'A4',
            'margin_top' => 30,
            'margin_bottom' => 20,
            'margin_left' => 15,
            'margin_right' => 15,
        ]);

        // HEADER
        $header = '
    <div class="pdf-header" style="text-align: center; margin-bottom: 20px;">
        <h3>Laporan Surat Masuk</h3>
        <p>' . $periode . '</p>
    </div>';
        $mpdf->SetHTMLHeader($header);

        // CSS dan TABLE HEADER
        $mpdf->WriteHTML('<style>
        .pdf-header {
            text-align: center;
            font-weight: bold;
            font-size: 14pt;
            margin-bottom: 20px;
        }
        .table-bordered {
            border: 1px solid black;
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }
        .table-bordered th, .table-bordered td {
            border: 1px solid black;
            padding: 7px;
            text-align: left;
        }
        .table-bordered th {
            background-color: #f2f2f2;
        }
        .table-bordered tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }
    </style>');

        $mpdf->WriteHTML('<table class="table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Tgl Surat</th>
                <th>No Surat</th>
                <th>BPR/Klien</th>
                <th>Perihal</th>
                <th>Progres</th>
                <th>Tgl Terima</th>
            </tr>
        </thead>
        <tbody>');

        $no = 1;
        foreach ($filteredData as $data) {

            $mpdf->WriteHTML('
        <tr>
            <td>' . $no . '</td>
            <td>' . date('d/m/Y', strtotime($data->tgl_surat)) . '</td>
            <td>' . $data->no_surat . '</td>
            <td>' . $data->nama_klien . '</td>
            <td>' . $data->perihal . '</td>
            <td>' . $data->progres_surat . '</td>
            <td>' . date('d/m/Y', strtotime($data->tgl_terima)) . '</td>
        </tr>');

            $no++;
        }
        $mpdf->WriteHTML('</tbody></table>');
        // $mpdf->Output('Laporan Surat Masuk.pdf', 'D');

        //Output sebagai string (bukan ke file, bukan ke browser langsung)
        $pdfContent = $mpdf->Output('', 'S');

        //Kirim response blob yang benar ke front-end AJAX
        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="Laporan Surat Masuk.pdf"')
            ->setBody($pdfContent);
    }
    public function export_surat_masuk_excel()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $tanggal_awal  = $this->request->getPost('tanggal_awal');
        $tanggal_akhir = $this->request->getPost('tanggal_akhir');
        $nama_klien    = $this->request->getPost('nama_klien');
        $progres       = $this->request->getPost('progres');

        // Ambil data sesuai filter atau semua data
        $periode_text = "Semua Data";
        if (!empty($tanggal_awal) && !empty($tanggal_akhir)) {
            $periode_text = "Periode : " . tanggal_indo($tanggal_awal) . " s/d " . tanggal_indo($tanggal_akhir);
        }

        // Set judul laporan di baris atas
        $sheet->setCellValue('A1', 'Laporan Surat Masuk');
        $sheet->setCellValue('A2', $periode_text);
        $sheet->mergeCells('A1:I1');
        $sheet->mergeCells('A2:I2');

        // Header kolom
        $sheet->setCellValue('A4', 'No')
            ->setCellValue('B4', 'Tgl Surat')
            ->setCellValue('C4', 'No Surat')
            ->setCellValue('D4', 'BPR/Klien')
            ->setCellValue('E4', 'Perihal')
            ->setCellValue('F4', 'Progres')
            // ->setCellValue('G4', 'Status Surat')
            ->setCellValue('G4', 'Handler')
            ->setCellValue('H4', 'Tgl Terima');


        // Ambil data berdasarkan kondisi filter
        $query = $this->suratMasukModel->getFiltered($tanggal_awal, $tanggal_akhir, $nama_klien, $progres);
        // if (!empty($tanggal_awal) && !empty($tanggal_akhir)) {
        //     $query = $this->suratMasukModel->getFiltered($tanggal_awal, $tanggal_akhir, $nama_klien, $progres);
        // } else {
        //     $query = $this->suratMasukModel->getAll($nama_klien, $progres);
        // }

        // Isi data
        $row = 5;
        $no = 1;
        foreach ($query as $data) {
            $sheet->setCellValue('A' . $row, $no);
            $sheet->setCellValue('B' . $row, date('d/m/Y', strtotime($data->tgl_surat)));
            $sheet->setCellValue('C' . $row, $data->no_surat);
            $sheet->setCellValue('D' . $row, $data->nama_klien);
            $sheet->setCellValue('E' . $row, $data->perihal);
            // $sheet->setCellValue('G' . $row, $data->status_surat);
            $sheet->setCellValue('F' . $row, $data->progres_surat);
            $sheet->setCellValue('G' . $row, $data->handler_surat);
            $sheet->setCellValue('H' . $row, date('d/m/Y', strtotime($data->tgl_terima)));

            $no++;
            $row++;
        }

        // Atur header untuk download file
        // Set orientasi halaman dan judul sheet
        $sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
        $sheet->setTitle("Laporan Surat Masuk");

        ob_end_clean(); //digunakan ketika file tidak bisa dibuka diexcel
        // Set header untuk mendownload file Excel
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="Laporan Surat Masuk.xlsx"');
        header('Cache-Control: max-age=0');

        // Simpan file Excel
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    // Laporan Surat Keluar
    public function export_surat_keluar_pdf()
    {

        // Ambil data dari filter
        $tanggal_awal  = $this->request->getPost('tanggal_awal');
        $tanggal_akhir = $this->request->getPost('tanggal_akhir');
        $nama_klien    = $this->request->getPost('nama_klien');
        $progres       = $this->request->getPost('progres');

        if (empty($tanggal_awal) && empty($tanggal_akhir)) {
            $filteredData = $this->suratKeluarModel->getAll($nama_klien, $progres);
            $periode = "Semua Data";
        } else {
            $filteredData = $this->suratKeluarModel->getFiltered($tanggal_awal, $tanggal_akhir, $nama_klien, $progres);
            $periode = 'Periode ' . tanggal_indo($tanggal_awal) . ' s/d ' . tanggal_indo($tanggal_akhir);
        }

        $mpdf = new Mpdf([
            'format' => 'A4',
            'margin_top' => 30,
            'margin_bottom' => 20,
            'margin_left' => 15,
            'margin_right' => 15,
        ]);

        // HEADER
        $header = '
    <div class="pdf-header" style="text-align: center; margin-bottom: 20px;">
        <h3>Laporan Surat Keluar</h3>
        <p>' . $periode . '</p>
    </div>';
        $mpdf->SetHTMLHeader($header);

        // CSS dan TABLE HEADER
        $mpdf->WriteHTML('<style>
        .pdf-header {
            text-align: center;
            font-weight: bold;
            font-size: 14pt;
            margin-bottom: 20px;
        }
        .table-bordered {
            border: 1px solid black;
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }
        .table-bordered th, .table-bordered td {
            border: 1px solid black;
            padding: 7px;
            text-align: left;
        }
        .table-bordered th {
            background-color: #f2f2f2;
        }
        .table-bordered tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }
    </style>');

        $mpdf->WriteHTML('<table class="table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Tgl Surat</th>
                <th>No Surat</th>
                <th>Perihal</th>
                <th>BPR/Klien</th>
                <th>Progres</th>
            </tr>
        </thead>
        <tbody>');

        $no = 1;
        foreach ($filteredData as $data) {

            $mpdf->WriteHTML('
        <tr>
            <td>' . $no . '</td>
            <td>' . date('d/m/Y', strtotime($data->tgl_surat)) . '</td>
            <td>' . $data->no_surat . '</td>
            <td>' . $data->perihal . '</td>
            <td>' . $data->nama_klien . '</td>
            <td>' . $data->progres . '</td>
        </tr>');

            $no++;
        }
        $mpdf->WriteHTML('</tbody></table>');
        // $mpdf->Output('Laporan Surat Masuk.pdf', 'D');

        //Output sebagai string (bukan ke file, bukan ke browser langsung)
        $pdfContent = $mpdf->Output('', 'S');

        //Kirim response blob yang benar ke front-end AJAX
        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="Laporan Surat Keluar.pdf"')
            ->setBody($pdfContent);
    }
    public function export_surat_keluar_excel()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $tanggal_awal  = $this->request->getPost('tanggal_awal');
        $tanggal_akhir = $this->request->getPost('tanggal_akhir');
        $nama_klien    = $this->request->getPost('nama_klien');
        $progres       = $this->request->getPost('progres');

        // Ambil data sesuai filter atau semua data
        $periode_text = "Semua Data";
        if (!empty($tanggal_awal) && !empty($tanggal_akhir)) {
            $periode_text = "Periode : " . tanggal_indo($tanggal_awal) . " s/d " . tanggal_indo($tanggal_akhir);
        }

        // Set judul laporan di baris atas
        $sheet->setCellValue('A1', 'Laporan Surat Keluar');
        $sheet->setCellValue('A2', $periode_text);
        $sheet->mergeCells('A1:I1');
        $sheet->mergeCells('A2:I2');

        // Header kolom
        $sheet->setCellValue('A4', 'No')
            ->setCellValue('B4', 'Tgl Surat')
            ->setCellValue('C4', 'No Surat')
            ->setCellValue('D4', 'BPR/Klien')
            ->setCellValue('E4', 'Perihal')
            ->setCellValue('F4', 'Progres');


        // Ambil data berdasarkan kondisi filter
        $query = $this->suratKeluarModel->getFiltered($tanggal_awal, $tanggal_akhir, $nama_klien, $progres);
        // if (!empty($tanggal_awal) && !empty($tanggal_akhir)) {
        //     $query = $this->suratKeluarModel->getFiltered($tanggal_awal, $tanggal_akhir, $nama_klien, $progres);
        // } else {
        //     $query = $this->suratKeluarModel->getAll($nama_klien, $progres);
        // }

        // Isi data
        $row = 5;
        $no = 1;
        foreach ($query as $data) {
            $sheet->setCellValue('A' . $row, $no);
            $sheet->setCellValue('B' . $row, date('d/m/Y', strtotime($data->tgl_surat)));
            $sheet->setCellValue('C' . $row, $data->no_surat);
            $sheet->setCellValue('D' . $row, $data->nama_klien);
            $sheet->setCellValue('E' . $row, $data->perihal);
            $sheet->setCellValue('F' . $row, $data->progres);

            $no++;
            $row++;
        }

        // Atur header untuk download file
        // Set orientasi halaman dan judul sheet
        $sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
        $sheet->setTitle("Laporan Surat Keluar");

        ob_end_clean(); //digunakan ketika file tidak bisa dibuka diexcel
        // Set header untuk mendownload file Excel
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="Laporan Surat Keluar.xlsx"');
        header('Cache-Control: max-age=0');

        // Simpan file Excel
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    // Export Surat Tugas
    public function export_surat_tugas_pdf()
    {

        // Ambil data dari filter
        $tanggal_awal  = $this->request->getPost('tanggal_awal');
        $tanggal_akhir = $this->request->getPost('tanggal_akhir');
        $progres       = $this->request->getPost('progres');

        if (empty($tanggal_awal) && empty($tanggal_akhir)) {
            $filteredData = $this->suratTugasModel->getAll($progres);
            $periode = "Semua Data";
        } else {
            $filteredData = $this->suratTugasModel->getFiltered($tanggal_awal, $tanggal_akhir, $progres);
            $periode = 'Periode ' . tanggal_indo($tanggal_awal) . ' s/d ' . tanggal_indo($tanggal_akhir);
        }

        $mpdf = new Mpdf([
            'format' => 'A4',
            'margin_top' => 30,
            'margin_bottom' => 20,
            'margin_left' => 15,
            'margin_right' => 15,
        ]);

        // HEADER
        $header = '
    <div class="pdf-header" style="text-align: center; margin-bottom: 20px;">
        <h3>Laporan Surat Keluar</h3>
        <p>' . $periode . '</p>
    </div>';
        $mpdf->SetHTMLHeader($header);

        // CSS dan TABLE HEADER
        $mpdf->WriteHTML('<style>
        .pdf-header {
            text-align: center;
            font-weight: bold;
            font-size: 14pt;
            margin-bottom: 20px;
        }
        .table-bordered {
            border: 1px solid black;
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }
        .table-bordered th, .table-bordered td {
            border: 1px solid black;
            padding: 7px;
            text-align: left;
        }
        .table-bordered th {
            background-color: #f2f2f2;
        }
        .table-bordered tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }
    </style>');

        $mpdf->WriteHTML('<table class="table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nomor Surat</th>
                <th>Unit Kerja</th>
                <th>Tugas</th>
                <th>Progres</th>
            </tr>
        </thead>
        <tbody>');

        $no = 1;
        foreach ($filteredData as $data) {

            $mpdf->WriteHTML('
        <tr>
            <td>' . $no . '</td>
            <td>' . $data->no_surat . '</td>
            <td>' . $data->unit_kerja . '</td>
            <td>' . $data->tugas . '</td>
            <td>' . $data->progres . '</td>
        </tr>');

            $no++;
        }
        $mpdf->WriteHTML('</tbody></table>');
        // $mpdf->Output('Laporan Surat Masuk.pdf', 'D');

        //Output sebagai string (bukan ke file, bukan ke browser langsung)
        $pdfContent = $mpdf->Output('', 'S');

        //Kirim response blob yang benar ke front-end AJAX
        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="Laporan Surat Tugas.pdf"')
            ->setBody($pdfContent);
    }
    public function export_surat_tugas_excel()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $tanggal_awal  = $this->request->getPost('tanggal_awal');
        $tanggal_akhir = $this->request->getPost('tanggal_akhir');
        $progres       = $this->request->getPost('progres');

        // Ambil data sesuai filter atau semua data
        $periode_text = "Semua Data";
        if (!empty($tanggal_awal) && !empty($tanggal_akhir)) {
            $periode_text = "Periode : " . tanggal_indo($tanggal_awal) . " s/d " . tanggal_indo($tanggal_akhir);
        }

        // Set judul laporan di baris atas
        $sheet->setCellValue('A1', 'Laporan Surat Tugas');
        $sheet->setCellValue('A2', $periode_text);
        $sheet->mergeCells('A1:I1');
        $sheet->mergeCells('A2:I2');

        // Header kolom
        $sheet->setCellValue('A4', 'No')
            ->setCellValue('B4', 'No Surat')
            ->setCellValue('C4', 'Unit Kerja')
            ->setCellValue('D4', 'Tugas')
            ->setCellValue('E4', 'Tempat')
            ->setCellValue('F4', 'Alamat')
            ->setCellValue('G4', 'Progres');

        // Ambil data
        if (!empty($tanggal_awal) && !empty($tanggal_akhir)) {
            $query = $this->suratTugasModel->getFiltered($tanggal_awal, $tanggal_akhir, $progres);
        } else {
            $query = $this->suratTugasModel->getAll($progres);
        }

        // Isi data
        $row = 5;
        $no = 1;
        foreach ($query as $data) {
            $sheet->setCellValue('A' . $row, $no);
            $sheet->setCellValue('B' . $row, $data->no_surat);
            $sheet->setCellValue('C' . $row, $data->unit_kerja);
            $sheet->setCellValue('D' . $row, $data->tugas);
            $sheet->setCellValue('E' . $row, $data->tempat);
            $sheet->setCellValue('F' . $row, $data->alamat);
            $sheet->setCellValue('G' . $row, $data->progres);

            $no++;
            $row++;
        }

        // Atur header untuk download file
        // Set orientasi halaman dan judul sheet
        $sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
        $sheet->setTitle("Laporan Surat Tugas");

        ob_end_clean(); //digunakan ketika file tidak bisa dibuka diexcel
        // Set header untuk mendownload file Excel
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="Laporan Surat Tugas.xlsx"');
        header('Cache-Control: max-age=0');

        // Simpan file Excel
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }
}
