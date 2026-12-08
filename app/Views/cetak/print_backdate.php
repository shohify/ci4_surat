<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            font-family: Cambria, sans-serif;
        }

        .header {
            width: 100%;
            font-family: Cambria, sans-serif;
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
            font-size: 10pt;
            margin: 0;
            font-weight: bold;
        }

        .header p {
            margin: 2px 0;
            font-size: 10pt;
        }

        .content {
            /* margin-top: 20px; */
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

        /* Mengamankan blok tanda tangan agar tidak terpotong ke halaman baru*/
        .signature-table {
            width: 100%;
            margin-top: 20px;
            page-break-inside: avoid;
            border: none !important;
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

        /* Level 1: Angka (1, 2, 3) */
        ol {
            list-style-type: decimal;
        }

        /* Level 2 (Anak): Huruf kecil (a, b, c) */
        ol ol {
            list-style-type: lower-alpha;
        }

        /* Level 3 (Cucu, jika ada): Romawi kecil (i, ii, iii) */
        ol ol ol {
            list-style-type: lower-roman;
        }


        /* Styling untuk List agar Rapat/Lurus
        ol {
            Reset padding default yang terlalu lebar (biasanya 40px)
            padding-left: 30px;
        }

        sub nomor
        ol ol {
            Ubah angka ini untuk mengatur kelurusan
            Semakin kecil angka, semakin geser ke kiri
            padding-left: 20px !important;
        }

        li {
            Memberi jarak sedikit antara teks list
            text-align: justify;
            Agar rata kanan kiri rapi seperti surat resmi
        } */

        /*menampilkan tabel body konten surat*/
		/* Styling KHUSUS tabel dari CKEditor */
		table {
            width: 100%;
            border-collapse: collapse;
            page-break-inside: auto;
        }

        tr {
            page-break-inside: avoid; /* Mencegah 1 baris terbelah di tengah teks */
            page-break-after: auto;
        }

        thead {
            display: table-header-group; /* Mengulang header tabel jika pindah halaman */
        }
	    .surat-body table {
            width: 100% !important;
            border-collapse: collapse !important;
            margin-top: 10px;
            margin-bottom: 15px;
            font-size: 10pt;
            page-break-inside: auto; /* Izinkan tabel terpotong ke halaman baru */
        }

        .surat-body table, 
        .surat-body th, 
        .surat-body td {
            border: 1px solid #000000 !important;
        }

        .surat-body th {
            background-color: #e0e0e0;
            font-weight: bold;
            text-align: center;
            padding: 5px;
        }

        .surat-body td {
            padding: 5px 6px !important;
            vertical-align: top !important;
		    text-align: justify !important;
        }

        .surat-body figure.table {
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        		/*menampilkan tabel body konten surat*/
		/* Styling KHUSUS tabel dari CKEditor */
        /* .surat-body table {
            width: 100% !important;
            border-collapse: collapse !important;
            margin: 12px 0 !important;
            font-size: 10pt;
        }

        .surat-body table, .surat-body th, .surat-body td {
            border: 1px solid #000000 !important;
        }

        .surat-body th, .surat-body td {
            padding: 6px 8px !important;
            vertical-align: top !important;
        } */

        /* Penyesuaian jika CKEditor membungkus tabel dengan tag <figure> */
        /* .surat-body figure.table {
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
        } */
    </style>
</head>

<body>
    <div style="font-family: Cambria, sans-serif;">
        <!-- <table width='100%' style='font-family: Cambria, sans-serif;' class='header'>
            <tr>
                <th rowspan='3'>
                    <img src='assets/images/mso.png' style='height: 60px;' alt='Logo Perusahaan' />
                </th>
                <td>
                    <h2>PT. Mitranet Software Online</h2>
                    <h3>IT Consultan & Software Development</h3>
                </td>
            </tr>
        </table> -->
        <table class="header-table" width="100%" style="padding-top: 10px;">
            <tr>
                <td width="60%"></td>
                <td width="40%" style="text-align: left;">Purwokerto, <?= tanggal_indo($cetak->tgl_surat) ?></td>
            </tr>
        </table>
        <table style="width: 100%; font-size: 11pt; border-collapse: collapse; margin-top: 15px;">
            <tr>
                <!-- Kolom kiri -->
                <td width="60%" valign="top">
					<table class="info-table" width="100%">
						<tr>
							<td class="info-label" width="85" valign="top">
								Nomor
							</td>
							<td class="info-separator" width="15" valign="top">
								:
							</td>
							<td class="info-value" valign="top">
								<?= $cetak->no_surat ?>
							</td>
						</tr>

						<tr>
							<td class="info-label" valign="top">
								Lampiran
							</td>
							<td class="info-separator" valign="top">
								:
							</td>
							<td class="info-value" valign="top">
								<?= $cetak->lampiran ?>
							</td>
						</tr>

						<tr>
							<td class="info-label" valign="top">
								Perihal
							</td>
							<td class="info-separator" valign="top">
								:
							</td>
							<td class="info-value" valign="top" style="font-weight: bold;">
								<?= trim($cetak->perihal) ?>
							</td>
						</tr>
					</table>
				</td>

                <!-- Kolom kanan, disejajarkan tepat dengan Perihal -->
                <td style="width: 40%; vertical-align: baseline; text-align: left; padding-top: 60px;">
                    <p>Kepada Yth.<br>
                        <?= $kepada ?> <?= $cetak->nama ?><br>
                        Di<br>
                        <?= $cetak->tempat ?>
                    </p>
                </td>
            </tr>
        </table>


        <div class="surat-body" style="margin-left: 10%; text-align: justify; font-size: 11pt;">
            <?= $cetak->konten ?>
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