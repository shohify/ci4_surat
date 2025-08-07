<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Perintah Perjalanan Kerja</title>
    <style>
        body {
            font-family: Calibri, sans-serif;
            font-size: 10pt;
            margin: 0;
        }

        .header {
            width: 100%;
            font-family: Calibri, sans-serif;
        }

        .header table {
            width: 100%;
            border-collapse: collapse;
        }

        .header th,
        .header td {
            vertical-align: top;
            padding: 5px;
        }

        .header h1 {
            font-size: 14pt;
            margin: 0;
            font-weight: bold;
        }

        .header p {
            margin: 2px 0;
            font-size: 10pt;
        }

        .subheader {
            text-align: center;
            font-size: 10pt;
            margin-top: 0;
        }

        .content {
            margin-top: -10px;
            font-size: 10pt;
        }

        .content table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .content table td {
            vertical-align: top;
            padding: 2px 5px;
        }

        .checkbox {
            display: inline-block;
            width: 15px;
            height: 15px;
            border: 1px solid black;
            text-align: center;
            line-height: 15px;
            margin-right: 5px;
            vertical-align: middle;
        }


        .footer {
            font-size: 11pt;
            margin-top: 20px;
            page-break-inside: avoid;
            position: relative;
            height: 150px;
        }

        .footer .left-signature {
            text-align: center;
            width: 45%;
            position: absolute;
            left: 0;
            top: 10px;
        }

        .footer .right-signature {
            text-align: center;
            width: 45%;
            position: absolute;
            right: 0;
            top: 0;
        }

        .signature-space {
            height: 60px;
        }

        .footer p {
            margin: 5px 0;
        }

        /* --- STYLE BARU UNTUK FOOTER PER HALAMAN --- */
        .page-footer {
            position: fixed;
            bottom: 5px;
            /* Atur jarak dari bawah */
            left: 10px;
            width: 100%;
            font-size: 9pt;
            text-align: right;
        }
    </style>
</head>

<body>
    <table width='100%' style='font-family: Calibri, sans-serif;' class='header'>
        <tr>
            <th rowspan='3'>
                <img src='assets/images/mso.png' style='height: 80px;' alt='Logo Perusahaan' />
            </th>
            <td>
                <h1>PT. Mitranet Software Online</h1>
                <h2>IT Consultan & Software Development</h2>
            </td>
        </tr>
    </table>
    <div class="subheader">
        <p><b><u>SURAT PERINTAH PERJALANAN KERJA</u></b>
            <br>
            Nomor : <?= $no_surat ?>
        </p>
    </div>

    <div class="content">
        <p>Diperintahkan kepada:</p>
        <table>
            <tr>
                <td valign="top" style="width: 40%; text-align:left">1. Nama</td>
                <td style="width: 60%;">:
                    <?php
                    $no = 1;
                    foreach ($anggota as $anggota_item) {
                        if ($no == 1) {
                            echo $no . ') ' . trim($anggota_item) . '<br>';
                        } else {
                            echo '&nbsp;&nbsp;' . $no . ') ' . trim($anggota_item) . '<br>';
                        }
                        $no++;
                    }
                    ?>
                </td>
            </tr>
            <tr>
                <td>2. Unit Kerja</td>
                <td>: <?= $unit_kerja ?></td>
            </tr>
            <tr>
                <td colspan="2">3. Tujuan Perjalanan Dinas</td>
            </tr>
            <tr>
                <td>&nbsp;&nbsp;&nbsp; a. Nama tempat yang dituju</td>
                <td> : <?= $tempat ?></td>
            </tr>
            <tr>
                <td>&nbsp;&nbsp;&nbsp; b. Alamat yang dituju</td>
                <td> : <?= $alamat ?></td>
            </tr>
            <tr>
                <td>&nbsp;&nbsp;&nbsp; c. Maksud</td>
                <td> : <?= $tugas ?></td>
            </tr>
            <tr>
                <td colspan="2">
                    <div> &nbsp;&nbsp;&nbsp; d. Perjalanan dinas menggunakan</div>
                    <table>
                        <tbody>
                            <tr>
                                <td style="width: 40px;"></td>
                                <td>
                                    <table>
                                        <tbody>
                                            <tr>
                                                <td>1) Kendaraan Operasional</td>
                                                <td>&#9744; AVANZA</td>
                                                <td>&#9744; XENIA</td>
                                                <td>&#9744; </td>
                                            </tr>
                                            <tr>
                                                <td>2) Kendaraan Umum</td>
                                                <td>&#9744; Kereta Api</td>
                                                <td>&#9744; Pesawat</td>
                                                <td>&#9744; Bus/Travel</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </td>
            </tr>
            <tr>
                <td>&nbsp;&nbsp;&nbsp; e. Beban Biaya </td>
                <td> : &#9744; MSO &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    &#9744; BPR/KOSPIN : Rp. ...................
                </td>
            </tr>

            <tr>
                <td colspan="2">4. Waktu & Tanggal Bertugas</td>
            </tr>
            <tr>
                <td>&nbsp;&nbsp;&nbsp; a. Tanggal & Jam Berangkat</td>
                <td> : <?= tanggal_indo($tgl_berangkat) ?> Jam <?= $jam_berangkat ?></td>
            </tr>
            <tr>
                <td>&nbsp;&nbsp;&nbsp; b. Lama Tugas</td>
                <td> : <?= $lama_bertugas ?> hari kerja</td>
            </tr>
            <tr>
                <td>&nbsp;&nbsp;&nbsp; c. Tanggal Bertugas</td>
                <td> : <?= tanggal_indo($tgl_bertugas) ?></td>
            </tr>
            <tr>
                <td>&nbsp;&nbsp;&nbsp; d. Jam Tugas</td>
                <td> : <?= $jam_tugas ?></td>
            </tr>
            <tr>
                <td>&nbsp;&nbsp;&nbsp; e. Tanggal & Jam Kembali</td>
                <td> : <?= tanggal_indo($tgl_kembali) ?> Jam <?= $jam_kembali ?></td>
            </tr>
            <tr>
                <td>5. Laporan Pertanggung Jawaban</td>
                <td>: <?= $lpj ?></td>
            </tr>
            <tr>
                <td colspan="2">6. Keterangan lain-lain</td>
            </tr>
            <tr>
                <td colspan="2" style="font-size: 10pt; padding-left: 40px;">
                    <?= $keterangan ?>
                </td>
            </tr>
        </table>
    </div>

    <!-- Tambahan tabel untuk yang diberi tugas -->
    <table border="1" style="width: 55%; border-collapse: collapse; margin-top: 20px;">
        <tr>
            <td colspan="3" style="text-align: left; padding: 8px;">Yang diberi Tugas:</td>
        </tr>
        <?php $no = 1; ?>
        <?php foreach ($anggota as $anggotaItem): ?>
            <tr>
                <td style="width: 5%; text-align: center; padding: 10px; border-right: 1px solid #000;"><?= $no++ ?></td> <!-- Add vertical border -->
                <td style="padding: 8px;"><?= trim($anggotaItem) ?></td>
                <td></td>
            </tr>
        <?php endforeach; ?>

        <!-- Tambahkan baris kosong jika diperlukan -->
        <?php for ($i = count($anggota); $i < 4; $i++): ?>
            <tr>
                <td style="width: 5%; text-align: center; padding: 8px; border-right: 1px solid #000;"><?= $no++ ?></td>
                <td style="padding: 8px;">&nbsp;</td>
                <td></td>
            </tr>
        <?php endfor; ?>

        <?php if ($show_laporan): ?>
            <tr>
                <td colspan="3" style="text-align: left; padding: 8px;">Laporan:</td>
            </tr>
            <tr>
                <td style="width: 5%; text-align: center; padding: 8px; border-right: 1px solid #000;">1</td>
                <td style="padding: 8px;"><?= $laporan ?></td>
                <td></td>
            </tr>
        <?php endif; ?>
    </table>

    <div class="footer" style="page-break-inside: avoid; display: flex; flex-wrap: wrap; margin-top: 20px;">
        <!-- Tanda tangan kiri -->
        <div class="left-signature" style="width:50%; text-align: center; margin-top: 10px;">
            <p>Mengetahui</p>
            <p>Pejabat yang dituju</p><br><br>
            <p>(..........................................)</p>
        </div>

        <!-- Tanda tangan kanan -->
        <div class="right-signature" style="margin-top:<?= $signature_margin_top ?>; margin-left: 450px; width: 30%; text-align: center;">
            <p>Purwokerto, <?= tanggal_indo($tgl_bertugas) ?></p>
            <p>PT. Mitranet Software Online</p>

            <?php if (!empty($qrcode)) : ?>
                <p><img src="<?= $qrcode ?>" style="height: 100px;" alt="QR Code" loading="lazy"></p>
            <?php endif; ?>

            <!-- Buat wrapper inline-block agar bisa rata tengah terhadap container -->
            <div style="display: inline-block; text-align: center;">
                <p>(Sobirin, SE)</p>
                <p>Direktur Utama</p>
            </div>
        </div>

    </div>
    <!-- --- ELEMEN BARU UNTUK MENAMPILKAN FOOTER --- -->
    <!-- Elemen ini akan menampilkan teks yang dikirim dari controller -->
    <div class="page-footer">
        <?= $keterangan_lembar ?>
    </div>

</body>

</html>