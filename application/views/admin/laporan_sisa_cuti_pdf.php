<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Sisa Cuti Pegawai</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h2 { margin: 0; padding: 0; }
        .header p { margin: 5px 0; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>

    <div class="header">
        <h2>LAPORAN SISA CUTI PEGAWAI</h2>
        <p>SISTEM INFORMASI CUTI PEGAWAI KEMHAN</p>
        <p>Per Tanggal: <?= date('d M Y') ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th>Nama Lengkap</th>
                <th style="width: 25%;">NIP/NRP</th>
                <th style="width: 20%;">Sisa Cuti Tahunan</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($pegawai as $p): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($p['nama_lengkap']); ?></td>
                    <td><?= htmlspecialchars($p['nip']); ?></td>
                    <td><?= htmlspecialchars($p['jatah_cuti']); ?> Hari</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>
