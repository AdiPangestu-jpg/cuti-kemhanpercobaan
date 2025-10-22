<!DOCTYPE html>
<html>
<head>
    <title>Surat Permohonan Cuti</title>
    <style>
        
        @page {
            margin: 40px 50px;
        }

        body {
            font-family: 'Times New Roman', Times, serif; 
            color: #000;
            font-size: 12pt;
            line-height: 1.5;
        }

        .header-table {
            width: 100%;
            border-bottom: 2px solid #000;
            padding-bottom: 5px;
        }
        
        .header-table td {
            vertical-align: middle;
            text-align: center;
        }

        .logo {
            width: 70px;
            height: auto;
        }

        .header-text h1 {
            margin: 0;
            font-size: 16pt;
            font-weight: bold;
        }
        
        .header-text p {
            margin: 2px 0;
            font-size: 12pt;
        }
        
        .content {
            margin-top: 20px;
        }
        
        .date-section {
            text-align: right;
            margin-bottom: 20px;
        }
        
        .address-section table {
            width: 100%;
        }

        .details-table {
            margin-left: 40px;
            border-collapse: collapse;
            width: 100%;
        }

        .details-table td {
            padding: 2px 0;
            vertical-align: top;
        }

        .footer-section {
            margin-top: 50px;
        }

        .signature-section {
            width: 300px;
            float: right;
            text-align: center;
        }
        
        .signature-space {
            height: 60px;
        }

    </style>
</head>
<body>
   
    <?php
        
        $data_cuti = $cuti[0];

        function tgl_indo($tanggal){
            $bulan = array (
                1 =>   'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
            );
            $pecahkan = explode('-', $tanggal);
            return $pecahkan[2] . ' ' . $bulan[ (int)$pecahkan[1] ] . ' ' . $pecahkan[0];
        }

        
        $tglMulai = new DateTime($data_cuti['mulai']);
        $tglBerakhir = new DateTime($data_cuti['berakhir']);
        $durasi = $tglBerakhir->diff($tglMulai)->days + 1;

        
        $logo_path = FCPATH . 'assets/login/images/Logo_kemhan.png';
        if (file_exists($logo_path)) {
            $logo_type = pathinfo($logo_path, PATHINFO_EXTENSION);
            $logo_data = file_get_contents($logo_path);
            $logo_base64 = 'data:image/' . $logo_type . ';base64,' . base64_encode($logo_data);
        } else {
            $logo_base64 = '';
        }
    ?>

    
    <table class="header-table">
        <tr>
            <td style="width: 20%; text-align: left;">
                <?php if (!empty($logo_base64)): ?>
                    <img src="<?= $logo_base64; ?>" class="logo">
                <?php endif; ?>
            </td>
            <td style="width: 60%;" class="header-text">
                <h1>KEMENTERIAN PERTAHANAN</h1>
                <p>FORMULIR PERMINTAAN DAN PEMBERIAN CUTI</p>
            </td>
            <td style="width: 20%;"></td> 
        </tr>
    </table>

    <!-- Isi Surat -->
    <div class="content">

        <div class="date-section">
            <p>Jakarta, <?= tgl_indo($data_cuti['tgl_diajukan']) ?></p>
        </div>

        <div class="address-section">
            <table>
                <tr>
                    <td style="width: 60%;"></td>
                    <td style="width: 40%;">
                        Kepada Yth.<br>
                        Pejabat yang berwenang memberikan cuti<br>
                        di-<br>
                        <span style="padding-left: 20px;">Tempat</span>
                    </td>
                </tr>
            </table>
        </div>

        <p>Dengan hormat,</p>
        <p>Yang bertanda tangan di bawah ini:</p>
        
        <table class="details-table">
            <tr>
                <td style="width: 30%;">Nama</td>
                <td style="width: 5%;">:</td>
                <td style="width: 65%;"><?= htmlspecialchars($data_cuti['nama_lengkap']); ?></td>
            </tr>
            <tr>
                <td>NIP/NRP</td>
                <td>:</td>
                <td><?= htmlspecialchars($data_cuti['nip']); ?></td>
            </tr>
            <tr>
                <td>Pangkat/Gol. Ruang</td>
                <td>:</td>
                <td><?= htmlspecialchars($data_cuti['pangkat']); ?></td>
            </tr>
            <tr>
                <td>Jabatan</td>
                <td>:</td>
                <td><?= htmlspecialchars($data_cuti['jabatan']); ?></td>
            </tr>
        </table>
        
        <p>Dengan ini mengajukan permintaan <?= htmlspecialchars($data_cuti['nama_cuti']); ?> untuk tahun <?= date('Y', strtotime($data_cuti['mulai'])); ?> selama <?= $durasi ?> (<?= trim(ucwords(terbilang($durasi))) ?>) hari kerja, terhitung mulai tanggal <?= tgl_indo($data_cuti['mulai']) ?> sampai dengan tanggal <?= tgl_indo($data_cuti['berakhir']) ?>.</p>
        
        <p>Adapun alasan pengambilan cuti adalah sebagai berikut: <?= htmlspecialchars($data_cuti['alasan']); ?></p>

        <p>Demikian permintaan ini saya buat untuk dapat dipertimbangkan sebagaimana mestinya.</p>

        <div class="footer-section">
            <div class="signature-section">
                <p>Hormat saya,</p>
                <div class="signature-space"></div>
                <p><strong>( <?= htmlspecialchars($data_cuti['nama_lengkap']); ?> )</strong></p>
                <p>NIP. <?= htmlspecialchars($data_cuti['nip']); ?></p>
            </div>
        </div>
    </div>

</body>
</html>

<!-- Fungsi helper untuk mengubah angka menjadi terbilang -->
<?php
function terbilang($nilai) {
    $nilai = abs($nilai);
    $huruf = array("", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas");
    $temp = "";
    if ($nilai < 12) {
        $temp = " ". $huruf[$nilai];
    } else if ($nilai <20) {
        $temp = terbilang($nilai - 10). " belas";
    } else if ($nilai < 100) {
        $temp = terbilang($nilai/10)." puluh". terbilang($nilai % 10);
    } else if ($nilai < 200) {
        $temp = " seratus" . terbilang($nilai - 100);
    } else if ($nilai < 1000) {
        $temp = terbilang($nilai/100) . " ratus" . terbilang($nilai % 100);
    } else if ($nilai < 2000) {
        $temp = " seribu" . terbilang($nilai - 1000);
    } else if ($nilai < 1000000) {
        $temp = terbilang($nilai/1000) . " ribu" . terbilang($nilai % 1000);
    }     
    return $temp;
}
?>

