<!DOCTYPE html>
<html>
<head>
    <title>Laporan Rekapitulasi Cuti</title>
    <style>
        /* [PEROMBAKAN TOTAL] CSS untuk tampilan PDF yang lebih profesional */
        @page {
            margin: 30px 40px;
        }

        body {
            font-family: 'Helvetica', sans-serif; /* Menggunakan font sans-serif standar */
            color: #333;
            font-size: 11px;
        }

        .header-table {
            width: 100%;
            border-bottom: 1px solid #000;
            padding-bottom: 10px;
        }
        
        .header-table td {
            vertical-align: middle;
        }

        .logo {
            width: 60px;
            height: auto;
        }

        .header-text {
            text-align: center;
        }

        .header-text h1 {
            margin: 0;
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
            /* [FIX] Mengubah font menjadi Times New Roman */
            font-family: 'Times New Roman', Times, serif;
        }
        
        .header-text p {
            margin: 3px 0;
            font-size: 12px;
            /* [FIX] Mengubah font menjadi Times New Roman */
            font-family: 'Times New Roman', Times, serif;
        }
        
        .report-period {
             text-align: center;
             margin-top: 5px;
             margin-bottom: 20px;
             font-size: 12px;
        }

        .main-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .main-table th, .main-table td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }

        .main-table th {
            background-color: #f2f2f2;
            font-weight: bold;
            font-size: 11px;
        }

        .no-data {
            text-align: center;
            color: #888;
            padding: 20px;
        }

        /* [BARU] Menambahkan nomor halaman di footer */
        .footer {
            position: fixed;
            bottom: -10px;
            left: 0px;
            right: 0px;
            height: 50px;
            text-align: center;
            font-size: 10px;
            color: #888;
        }
    </style>
</head>
<body>
    <!-- [LOGIKA BARU] Mengambil dan meng-encode logo menjadi base64 agar bisa dirender di PDF -->
    <?php
        // Mendapatkan path absolut ke logo
        $logo_path = FCPATH . 'assets/login/images/Logo_kemhan.png';
        
        // Memeriksa apakah file logo ada sebelum digunakan
        if (file_exists($logo_path)) {
            $logo_type = pathinfo($logo_path, PATHINFO_EXTENSION);
            $logo_data = file_get_contents($logo_path);
            $logo_base64 = 'data:image/' . $logo_type . ';base64,' . base64_encode($logo_data);
        } else {
            $logo_base64 = ''; // Kosongkan jika logo tidak ditemukan
        }
    ?>

    <!-- [PEROMBAKAN TOTAL] Header baru dengan layout tabel untuk logo dan teks yang rapi -->
    <table class="header-table">
        <tr>
            <!-- [FIX] Mengubah lebar kolom logo menjadi lebih kecil agar teks lebih ke tengah -->
            <td style="width: 15%; text-align: left;">
                <?php if (!empty($logo_base64)): ?>
                    <img src="<?= $logo_base64; ?>" class="logo">
                <?php endif; ?>
            </td>
            <!-- [FIX] Mengubah lebar kolom teks agar menempati sisa ruang -->
            <td style="width: 70%;" class="header-text">
                <h1>REKAPITULASI CUTI PEGAWAI</h1>
                <p>KEMENTERIAN PERTAHANAN</p>
            </td>
            <!-- [BARU] Menambahkan kolom kosong di kanan agar simetris -->
            <td style="width: 15%;"></td>
        </tr>
    </table>
    
    <div class="report-period">
        <strong>Periode:</strong> <?= date('d M Y', strtotime($start_date)) ?> s/d <?= date('d M Y', strtotime($end_date)) ?>
    </div>


    <table class="main-table">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th>Nama Lengkap</th>
                <th style="width: 15%;">NIP/NRP</th>
                <th style="width: 15%;">Jenis Cuti</th>
                <th style="width: 12%;">Tanggal Mulai</th>
                <th style="width: 12%;">Tanggal Berakhir</th>
                <th style="width: 10%;">Lama Cuti</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($laporan_cuti)): ?>
                <?php $no = 1; foreach ($laporan_cuti as $cuti): ?>
                    <tr>
                        <td style="text-align: center;"><?= $no++; ?></td>
                        <td><?= htmlspecialchars($cuti['nama_lengkap']); ?></td>
                        <td><?= htmlspecialchars($cuti['nip']); ?></td>
                        <td><?= htmlspecialchars($cuti['nama_cuti']); ?></td>
                        <td><?= date('d M Y', strtotime($cuti['mulai'])); ?></td>
                        <td><?= date('d M Y', strtotime($cuti['berakhir'])); ?></td>
                        <td style="text-align: center;"><?= htmlspecialchars($cuti['lama_cuti']); ?> Hari</td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="no-data">Tidak ada data cuti pada periode yang dipilih.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
    
    <!-- [BARU] Menambahkan footer dengan tanggal cetak -->
    <div class="footer">
        Dicetak pada <?= date('d M Y H:i:s') ?>
    </div>
</body>
</html>

