<!DOCTYPE html>
<html>
<head>
    <title>Laporan Statistik Cuti Tim</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .header { text-align: center; margin-bottom: 30px; }
        .stats-box { display: inline-block; width: 23%; margin: 1%; padding: 15px; border: 1px solid #ddd; text-align: center; }
        .stats-number { font-size: 24px; font-weight: bold; color: #333; }
        .stats-label { color: #666; margin-top: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: center; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .footer { margin-top: 30px; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h2>KEMENTERIAN PERTAHANAN REPUBLIK INDONESIA</h2>
        <h3>LAPORAN STATISTIK CUTI TIM</h3>
        <p><strong>Tahun: <?= date('Y') ?></strong></p>
        <p>Atasan: <?= htmlspecialchars($atasan['nama_lengkap'] ?? 'N/A') ?></p>
    </div>

    <h4>Statistik Umum:</h4>
    <div style="margin: 20px 0;">
        <div class="stats-box">
            <div class="stats-number"><?= $total_anggota['total_anggota'] ?? 0 ?></div>
            <div class="stats-label">Total Anggota Tim</div>
        </div>
        <div class="stats-box">
            <div class="stats-number"><?= isset($statistik['total_pengajuan']) ? $statistik['total_pengajuan'] : 0 ?></div>
            <div class="stats-label">Total Pengajuan</div>
        </div>
        <div class="stats-box">
            <div class="stats-number"><?= isset($statistik['total_disetujui']) ? $statistik['total_disetujui'] : 0 ?></div>
            <div class="stats-label">Disetujui</div>
        </div>
        <div class="stats-box">
            <div class="stats-number"><?= isset($statistik['total_ditolak']) ? $statistik['total_ditolak'] : 0 ?></div>
            <div class="stats-label">Ditolak</div>
        </div>
    </div>

    <h4>Rekap Hari Cuti per Bulan:</h4>
    <table>
        <thead>
            <tr>
                <th>Bulan</th>
                <th>Total Hari Cuti</th>
                <th>Persentase</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $total_hari_setahun = array_sum(array_column($monthly_data, 'total_days'));
            foreach($monthly_data as $data): 
                $persentase = $total_hari_setahun > 0 ? round(($data['total_days'] / $total_hari_setahun) * 100, 1) : 0;
            ?>
            <tr>
                <td><?= htmlspecialchars($data['month_name']) ?></td>
                <td><?= $data['total_days'] ?></td>
                <td><?= $persentase ?>%</td>
            </tr>
            <?php endforeach; ?>
            <tr style="font-weight: bold; background-color: #f0f0f0;">
                <td>TOTAL</td>
                <td><?= $total_hari_setahun ?></td>
                <td>100%</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak pada: <?= date('d F Y H:i') ?> WIB</p>
        <br><br>
        <p>Atasan,</p>
        <br><br><br>
        <p><?= htmlspecialchars($atasan['nama_lengkap'] ?? 'N/A') ?></p>
    </div>

    <script>
        window.print();
        window.onafterprint = function() {
            window.close();
        };
    </script>
</body>
</html>
