<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('super_admin/components/header');?>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">
        <?php $this->load->view('super_admin/components/navbar');?>
        <?php $this->load->view('super_admin/components/sidebar');?>
        
        <div class="content-wrapper">
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 class="m-0">Laporan Tim</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="<?= base_url('Atasan/dashboard') ?>">Home</a></li>
                                <li class="breadcrumb-item active">Laporan Tim</li>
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
                                    <h3 class="card-title">Filter Laporan Cuti Pegawai</h3>
                                </div>
                                <div class="card-body">
                                    <form action="<?= base_url('Atasan/proses_laporan'); ?>" method="post" target="_blank">
                                        <div class="row">
                                            <div class="col-md-5">
                                                <div class="form-group">
                                                    <label for="start_date">Dari Tanggal</label>
                                                    <input type="date" id="start_date" name="start_date" class="form-control" required>
                                                </div>
                                            </div>
                                            <div class="col-md-5">
                                                <div class="form-group">
                                                    <label for="end_date">Sampai Tanggal</label>
                                                    <input type="date" id="end_date" name="end_date" class="form-control" required>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label>&nbsp;</label>
                                                    <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-print"></i> Buat Laporan</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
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

