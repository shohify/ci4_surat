<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .content {
            margin-top: 20px;
            text-align: left;
        }

        .footer {
            text-align: center;
            font-size: small;
            margin-top: 30px;
        }

        table {
            width: 100%;
            margin-top: 20px;
            font-size: 11pt;
        }

        .signature {
            margin-top: 40px;
            text-align: right;
        }

        .right-align {
            text-align: left;
            /* Tetap rata kiri dalam elemen */
        }

        .header-table td {
            vertical-align: top;
        }

        /* Pengaturan agar teks "Hormat Kami" sampai dengan "Direktur Utama" berada di kanan */
        .right-side {
            text-align: right;
            padding-top: 50px;
            /* Jarak atas agar sesuai dengan penataan */
        }
    </style>
</head>

<body>
    <div style="font-family: Arial, sans-serif;">
        <table class="header-table" width="100%" style="padding-top: 10px;">
            <tr>
                <td width="65%"></td>
                <td width="35%" style="text-align: left;">Purwokerto, <?= tanggal_indo($suratkeluar['tgl_surat']) ?></td>
            </tr>
        </table>
        <table style="width: 100%; font-size: 11pt; border-collapse: collapse; margin-top: 15px;">
            <tr>
                <!-- Kolom kiri -->
                <td style="width: 65%; vertical-align: top;">
                    <table style="width: 100%; font-size: 11pt; border-collapse: collapse;">
                        <tr>
                            <td style="width: 20%; padding: 0;">Nomor</td>
                            <td style="width: 5px; padding: 0; text-align: left;">:</td>
                            <td style="padding: 0 0 0 5px;"><?= $suratkeluar['no_surat'] ?></td>
                        </tr>
                        <tr>
                            <td style="padding: 0;">Lampiran</td>
                            <td style="width: 5px; padding: 0; text-align: left;">:</td>
                            <td style="padding: 0 0 0 5px;"><?= $suratkeluar['lampiran'] ?></td>
                        </tr>
                        <tr>
                            <td style="padding: 0;">Perihal</td>
                            <td style="width: 5px; padding: 0; text-align: left;">:</td>
                            <td style="padding: 0 0 0 5px;"><b><?= $suratkeluar['perihal'] ?></b></td>
                        </tr>
                    </table>
                </td>

                <!-- Kolom kanan, disejajarkan tepat dengan Perihal -->
                <td style="width: 35%; vertical-align: baseline; text-align: left; padding-top: 50px;">
                    <p>Kepada Yth.<br>
                        Direktur<br>
                        <?= $suratkeluar['nama_klien'] ?><br><br>
                        Di<br>
                        <?= $suratkeluar['tempat'] ?>
                    </p>
                </td>
            </tr>
        </table>


        <div style="margin-left: 10%; text-align: justify; font-size: 11pt;">
            <?= $konten ?>
        </div>
        <!-- Bagian "Hormat Kami" dan seterusnya di sebelah kanan -->
        <div class="right-side" style="margin-left: auto; width: 250px; text-align: right;">
            <p style="text-align: center;">Hormat Kami,
            <p style="text-align: center;">PT. MITRANET SOFTWARE ONLINE</p>
            <p style="text-align: center;">Purwokerto</p>

            <?php if (!empty($qrcode)) : ?>
                <!-- Tampilkan QR code jika dokumen sudah di-approve -->
                <div style="text-align: center;">
                    <img src="<?= $qrcode ?>" style="height: 100px;" alt="QR Code" loading="lazy">
                </div>
            <?php else : ?>
                <!-- Tampilkan tanda tangan gambar jika belum di-approve -->
            <?php endif; ?>

            <p style="text-align: center;"><?= $penerbit_nama ?></p>
            <p style="text-align: center;"><?= $penerbit_jabatan ?></p>
        </div>


    </div>
</body>

</html>