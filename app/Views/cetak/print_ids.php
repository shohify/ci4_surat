<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Surat: <?= $perihal ?></title>
    <style>
        body {
            font-family: Cambria, 'Times New Roman', serif;
            font-size: 11pt;
            line-height: 1.5;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }
    </style>
</head>

<body>
    <div>
        <!-- SEKSI 1: Detail surat dan Tanggal -->
        <table style="width: 100%;">
            <tbody>
                <tr>
                    <!-- Kolom Kiri: Nomor, Lampiran, Perihal -->
                    <td style="width: 60%; vertical-align: top;">
                        <table style="width: 100%;">
                            <tbody>
                                <tr>
                                    <td style="width: 80px; padding-bottom: 2px;">Nomor</td>
                                    <td style="width: 10px; padding-bottom: 2px;">:</td>
                                    <td style="padding-bottom: 2px;"><?= $no_surat ?></td>
                                </tr>
                                <tr>
                                    <td style="padding-bottom: 2px;">Lampiran</td>
                                    <td style="padding-bottom: 2px;">:</td>
                                    <td style="padding-bottom: 2px;"><?= $lampiran ?></td>
                                </tr>
                                <tr>
                                    <td style="padding-bottom: 2px;">Perihal</td>
                                    <td style="padding-bottom: 2px;">:</td>
                                    <td style="padding-bottom: 2px;"><b><?= $perihal ?></b></td>
                                </tr>
                            </tbody>
                        </table>
                    </td>
                    <!-- Kolom Kanan: HANYA Lokasi & Tanggal -->
                    <td style="width: 40%; vertical-align: top; text-align: left;">
                        Purwokerto, <?= tanggal_indo($tgl_surat) ?>
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- SEKSI 2: Penerima Surat (dibuat dalam tabel terpisah agar posisinya di bawah) -->
        <table style="width: 100%; margin-top: 15px;"> <!-- Sesuaikan margin-top untuk jarak vertikal -->
            <tbody>
                <tr>
                    <td style="width: 60%;">&nbsp;</td> <!-- Kolom kiri kosong untuk menjaga alignment horizontal -->
                    <td style="width: 40%; vertical-align: top; text-align: left;">
                        Kepada Yth.<br>
                        Direktur<br>
                        <?= $nama_klien ?><br>
                        Di <?= $tempat ?>
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- SEKSI 3: Konten Surat -->
        <div style="margin-top: 30px; text-align: justify;">
            <?= $konten ?>
        </div>

        <!-- SEKSI 4: Tanda Tangan -->
        <table style="margin-top: 40px;">
            <tbody>
                <tr>
                    <td style="width: 60%;">&nbsp;</td> <!-- Sel kosong untuk mendorong blok tanda tangan ke kanan -->
                    <td style="width: 40%; text-align: center;">
                        Hormat Kami,<br>
                        PT. INDOTEK DIGITAL SOLUSINDO<br>
                        Purwokerto

                        <div style="height: 80px; margin-top: 5px; margin-bottom: 5px;">
                            <?php if (!empty($qrcode)) : ?>
                                <img src="<?= $qrcode ?>" style="height: 80px;" alt="QR Code">
                            <?php endif; ?>
                        </div>

                        <b><u><?= $penerbit_nama ?></u></b><br>
                        <?= $penerbit_jabatan ?>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</body>

</html>