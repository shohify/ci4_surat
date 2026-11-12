<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            font-family: Cambria, sans-serif;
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

        /* table {
            width: 100%;
            margin-top: 20px;
            font-size: 11pt;
        } */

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
            page-break-inside: avoid;
            display: inline-block;
            /* margin-top: -50px; */
            /* margin-bottom: 100px; */
            /* Tambahkan jarak ke bawah */
            width: 100%;
        }

        .right-side p {
            margin: 0 0;
        }

        /* Styling untuk List agar Rapat/Lurus */
        ol {
            /* Reset padding default yang terlalu lebar (biasanya 40px) */
            padding-left: 30px;
        }

        /* sub nomor */
        ol ol {
            /* Ubah angka ini untuk mengatur kelurusan */
            /* Semakin kecil angka, semakin geser ke kiri */
            padding-left: 20px !important;
        }

        li {
            /* Memberi jarak sedikit antara teks list */
            text-align: justify;
            /* Agar rata kanan kiri rapi seperti surat resmi */
        }
    </style>
</head>

<body>
    <div style="font-family: Cambria, sans-serif;">
        <table class="header-table" width="100%" style="padding-top: 10px;">
            <tr>
                <td width="60%"></td>
                <td width="40%" style="text-align: left;">Purwokerto, <?= tanggal_indo($tanggal) ?></td>
            </tr>
        </table>
        <table style="width: 100%; font-size: 11pt; border-collapse: collapse; margin-top: 15px;">
            <tr>
                <!-- Kolom kiri -->
                <td style="width: 60%; vertical-align: top;">
                    <table style="width: 100%; font-size: 11pt; border-collapse: collapse;">
                        <tr>
                            <td style="width: 20%; padding: 0;">Nomor</td>
                            <td style="width: 5px; padding: 0; text-align: left;">:</td>
                            <td style="padding: 0 0 0 5px;"><?= $nomor ?></td>
                        </tr>
                        <tr>
                            <td style="padding: 0;">Lampiran</td>
                            <td style="width: 5px; padding: 0; text-align: left;">:</td>
                            <td style="padding: 0 0 0 5px;"><?= $lampiran ?></td>
                        </tr>
                        <tr>
                            <td style="padding: 0;">Perihal</td>
                            <td style="width: 5px; padding: 0; text-align: left;">:</td>
                            <td style="padding: 0 0 0 5px;"><b><?= $perihal ?></b></td>
                        </tr>
                    </table>
                </td>

                <!-- Kolom kanan, disejajarkan tepat dengan Perihal -->
                <td style="width: 40%; vertical-align: baseline; text-align: left; padding-top: 60px;">
                    <p>
                        Kepada Yth.<br>
                        Direktur<br>
                        1. PT. BPR BKK (PERSERODA)<br>
                        2. PT BPR<br>
                        3. PT BPR BANK (PERSERODA)<br>
                        4. PERUMDA BPR<br>
                        5. KOSPIN<br><br>
                        Di<br>
                        Tempat
                    </p>
                </td>
            </tr>
        </table>
        <!-- <table class="header-table" width="100%">
            <tr>
                <td width="63%"></td>
                <td width="37%" style="text-align: left;">Purwokerto, <?= tanggal_indo($tanggal) ?></td>
            </tr>
        </table>
        <table style="font-size: 11pt; width: 100%; border-collapse: collapse;">
            <tr>
                Kolom kiri (Nomor, Lampiran, Perihal)
                <td style="width: 60%; vertical-align: top;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <tr>
                            <td style="width: 20%; text-align: left;">Nomor</td>
                            <td style="width: 5%;">:</td>
                            <td style="width: 75%;"><?= $nomor ?></td>
                        </tr>
                        <tr>
                            <td style="text-align: left;">Lampiran</td>
                            <td>:</td>
                            <td><?= $lampiran ?></td>
                        </tr>
                        <tr>
                            <td style="text-align: left;">Perihal</td>
                            <td>:</td>
                            <td><b><?= $perihal ?></b></td>
                        </tr>
                    </table>
                </td>

                Kolom kanan (Kepada Yth.)
                <td style="width: 40%; vertical-align: top;">
                    <p>
                        Kepada Yth.<br>
                        Direktur<br>
                        1. PT. BPR BKK (PERSERODA)<br>
                        2. PT BPR<br>
                        3. PT BPR BANK (PERSERODA)<br>
                        4. PERUMDA BPR<br>
                        5. KOSPIN<br><br>
                        Di<br>
                        Tempat
                    </p>
                </td>
            </tr>
        </table> -->

        <div style="margin-left: 12%; text-align: justify; font-size: 11pt;">
            <?= $content ?>
        </div>
        <!-- <p><?= $content ?></p> -->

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
        <!-- Bagian "Hormat Kami" dan seterusnya di sebelah kanan
        <div class="right-side">
            <p>Hormat Kami,
            <p>PT. MITRANET SOFTWARE ONLINE</p>
            <p>Purwokerto</p>

            <?php if (!empty($qrcode)) : ?>
                Tampilkan QR code jika dokumen sudah di-approve
                <p><img src="<?= $qrcode ?>" style="height: 100px;" alt="QR Code" loading="lazy">
                </p>
            <?php else : ?>
                Tampilkan tanda tangan gambar jika belum di-approve
            <?php endif; ?>

            <p>SOBIRIN, S.E</p>
            <p>DIREKTUR UTAMA</p>
        </div> -->

    </div>
</body>

</html>