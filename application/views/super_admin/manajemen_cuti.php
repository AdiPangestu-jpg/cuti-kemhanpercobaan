<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('super_admin/components/header');?>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">
        <?php $this->load->view('super_admin/components/navbar');?>
        <?php $this->load->view('super_admin/components/sidebar');?>
        <style>
        #example1 thead th {
            background-color: #4e73df; 
            color: white; 
        }
    </style>
        
        <div class="content-wrapper">
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 class="m-0">Manajemen Cuti Tim</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="<?= base_url('Atasan/dashboard') ?>">Home</a></li>
                                <li class="breadcrumb-item active">Manajemen Cuti</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            
            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Daftar Pengajuan Cuti dari Pegawai</h3>
                                </div>
                                <div class="card-body">
                                    <table id="example1" class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Nama Pegawai</th>
                                                <th>NIP</th>
                                                <th>Tanggal Pengajuan</th>
                                                <th>Jenis Cuti</th>
                                                <th>Durasi</th>
                                                <th>Status</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- [PERBAIKAN] Mengubah nama variabel dari $cuti_bawahan menjadi $cuti_list -->
                                            <?php $no=1; foreach($cuti_list as $cuti) : ?>
                                            <tr>
                                                <td><?=$no++;?></td>
                                                <td><?=$cuti['nama_lengkap']?></td>
                                                <td><?=$cuti['nip']?></td>
                                                <td><?= date('d M Y', strtotime($cuti['tgl_diajukan'])) ?></td>
                                                <td><?= $cuti['nama_cuti'] ?? 'Cuti Tahunan' ?></td>
                                                <td><?= date('d M Y', strtotime($cuti['mulai'])) ?> s/d <?= date('d M Y', strtotime($cuti['berakhir'])) ?></td>
                                                <td>
                                                    <?php if ($cuti['id_status_cuti'] == 1) { ?>
                                                        <span class="badge badge-warning">Menunggu Persetujuan Anda</span>
                                                    <?php } else if ($cuti['id_status_cuti'] == 2) { ?>
                                                        <span class="badge badge-success">Diterima Admin</span>
                                                     <?php } else if ($cuti['id_status_cuti'] == 3) { ?>
                                                        <span class="badge badge-danger">Ditolak</span>
                                                    <?php } else if ($cuti['id_status_cuti'] == 4) { ?>
                                                        <span class="badge badge-info">Menunggu Verifikasi Admin</span>
                                                    <?php } ?>
                                                </td>
                                                <td>
                                                    <!-- Tombol hanya muncul jika statusnya 'Menunggu Persetujuan Anda' -->
                                                    <?php if ($cuti['id_status_cuti'] == 1) : ?>
                                                        <a href="<?= base_url();?>Atasan/setujui_cuti/<?=$cuti['id_cuti']?>" class="btn btn-success btn-sm" onclick="return confirm('Apakah Anda yakin ingin menyetujui pengajuan ini?')"><i class="fa fa-check"></i> Setujui</a>
                                                        <a href="<?= base_url();?>Atasan/tolak_cuti/<?=$cuti['id_cuti']?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menolak pengajuan ini?')"><i class="fa fa-times"></i> Tolak</a>
                                                    <?php endif; ?>
                                                    <!-- Tombol detail bisa ditambahkan di sini jika perlu -->
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
        
        <footer class="main-footer">
            <strong>Copyright &copy; 2025 <a href="#">SI Cuti Kemhan</a>.</strong>
        </footer>
    </div>
    
    <?php $this->load->view('super_admin/components/js');?>
</body>
</html>

