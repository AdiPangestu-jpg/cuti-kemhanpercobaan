<!DOCTYPE html>
<html lang="en">

<head>
    <?php $this->load->view("pegawai/components/header.php") ?>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    
    <?php if ($this->session->flashdata('input')){ ?>
    <script>
    swal({
        title: "Success!",
        text: "Data Diri Berhasil Diperbarui!",
        icon: "success"
    });
    </script>
    <?php } ?>

    <?php if ($this->session->flashdata('eror')){ ?>
    <script>
    swal({
        title: "Erorr!",
        text: "Data Diri Gagal Diperbarui!",
        icon: "error"
    });
    </script>
    <?php } ?>

    <?php if ($this->session->flashdata('edit')){ ?>
    <script>
    swal({
        title: "Success!",
        text: "Password Berhasil Diubah!",
        icon: "success"
    });
    </script>
    <?php } ?>

    <?php if ($this->session->flashdata('eror_edit')){ ?>
    <script>
    swal({
        title: "Erorr!",
        text: "Password Gagal Diubah!",
        icon: "error"
    });
    </script>
    <?php } ?>
    
    <?php if ($this->session->flashdata('password_err')){ ?>
    <script>
    swal({
        title: "Error Password!",
        text: "Ketik Ulang Password!",
        icon: "error"
    });
    </script>
    <?php } ?>

    <div class="wrapper">

        <!-- Navbar -->
        <?php $this->load->view("pegawai/components/navbar.php") ?>
        <!-- /.navbar -->

        <!-- Main Sidebar Container -->
        <?php $this->load->view("pegawai/components/sidebar.php") ?>

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 class="m-0">Pengaturan Akun</h1>
                        </div><!-- /.col -->
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active">Settings</li>
                            </ol>
                        </div><!-- /.col -->
                    </div><!-- /.row -->
                </div><!-- /.container-fluid -->
            </div>
            <!-- /.content-header -->

            <!-- Main content -->
            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <!-- Kolom Lengkapi Data Diri -->
                        <div class="col-md-7">
                            <div class="card card-primary">
                                <div class="card-header">
                                    <h3 class="card-title">Lengkapi Data Diri</h3>
                                </div>
                                <div class="card-body">
                                    <form action="<?=base_url();?>Settings/lengkapi_data" method="POST">
                                        <input type="hidden" name="id" value="<?=$pegawai['id_user']?>">
                                        
                                        <!-- [MODIFIKASI] Username (NIP/NRP) ditambahkan di sini dan dibuat read-only -->
                                        <div class="form-group">
                                            <label for="username">Username (NIP/NRP)</label>
                                            <input type="text" class="form-control" name="username" value="<?= $pegawai['username'] ?>" readonly>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="nama_lengkap">Nama Lengkap</label>
                                                    <input type="text" class="form-control" name="nama_lengkap" value="<?= $pegawai['nama_lengkap'] ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="nip">NIP / NRP</label>
                                                    <input type="text" class="form-control" name="nip" value="<?= $pegawai['nip'] ?>">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="pangkat">Pangkat / Golongan</label>
                                                    <select class="form-control" name="pangkat">
                                                        <option value="" disabled>Pilih Pangkat / Golongan</option>
                                                        <optgroup label="Golongan IV (Pembina)">
                                                            <option value="Pembina Utama (IV/e)" <?= $pegawai['pangkat'] == 'Pembina Utama (IV/e)' ? 'selected' : '' ?>>Pembina Utama (IV/e)</option>
                                                            <option value="Pembina Utama Madya (IV/d)" <?= $pegawai['pangkat'] == 'Pembina Utama Madya (IV/d)' ? 'selected' : '' ?>>Pembina Utama Madya (IV/d)</option>
                                                            <option value="Pembina Utama Muda (IV/c)" <?= $pegawai['pangkat'] == 'Pembina Utama Muda (IV/c)' ? 'selected' : '' ?>>Pembina Utama Muda (IV/c)</option>
                                                            <option value="Pembina Tingkat I (IV/b)" <?= $pegawai['pangkat'] == 'Pembina Tingkat I (IV/b)' ? 'selected' : '' ?>>Pembina Tingkat I (IV/b)</option>
                                                            <option value="Pembina (IV/a)" <?= $pegawai['pangkat'] == 'Pembina (IV/a)' ? 'selected' : '' ?>>Pembina (IV/a)</option>
                                                        </optgroup>
                                                        <optgroup label="Golongan III (Penata)">
                                                            <option value="Penata Tingkat I (III/d)" <?= $pegawai['pangkat'] == 'Penata Tingkat I (III/d)' ? 'selected' : '' ?>>Penata Tingkat I (III/d)</option>
                                                            <option value="Penata (III/c)" <?= $pegawai['pangkat'] == 'Penata (III/c)' ? 'selected' : '' ?>>Penata (III/c)</option>
                                                            <option value="Penata Muda Tingkat I (III/b)" <?= $pegawai['pangkat'] == 'Penata Muda Tingkat I (III/b)' ? 'selected' : '' ?>>Penata Muda Tingkat I (III/b)</option>
                                                            <option value="Penata Muda (III/a)" <?= $pegawai['pangkat'] == 'Penata Muda (III/a)' ? 'selected' : '' ?>>Penata Muda (III/a)</option>
                                                        </optgroup>
                                                        <optgroup label="TNI - Perwira Tinggi">
                                                            <option value="Jenderal" <?= $pegawai['pangkat'] == 'Jenderal' ? 'selected' : '' ?>>Jenderal</option>
                                                            <option value="Letnan Jenderal" <?= $pegawai['pangkat'] == 'Letnan Jenderal' ? 'selected' : '' ?>>Letnan Jenderal</option>
                                                        </optgroup>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="jabatan">Jabatan</label>
                                                    <select class="form-control" name="jabatan">
                                                        <option value="" disabled>Pilih Jabatan</option>
                                                        <option value="Staf" <?= $pegawai['jabatan'] == 'Staf' ? 'selected' : '' ?>>Staf</option>
                                                        <option value="Analis Kebijakan" <?= $pegawai['jabatan'] == 'Analis Kebijakan' ? 'selected' : '' ?>>Analis Kebijakan</option>
                                                        <option value="Lainnya" <?= $pegawai['jabatan'] == 'Lainnya' ? 'selected' : '' ?>>Lainnya</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="id_jenis_kelamin">Jenis Kelamin</label>
                                                    <select class="form-control" name="id_jenis_kelamin" required>
                                                        <?php foreach($jenis_kelamin as $jk) : ?>
                                                            <option value="<?= $jk["id_jenis_kelamin"] ?>" <?php if($jk["id_jenis_kelamin"] == $pegawai['id_jenis_kelamin']) echo 'selected'; ?>>
                                                                <?= $jk["jenis_kelamin"] ?>
                                                            </option>
                                                        <?php endforeach ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="no_telp">No. Telepon / HP</label>
                                                    <input type="text" class="form-control" name="no_telp" value="<?= $pegawai['no_telp'] ?>">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="alamat">Alamat</label>
                                            <textarea class="form-control" name="alamat" rows="3"><?= $pegawai['alamat'] ?></textarea>
                                        </div>
                                        <button type="submit" class="btn btn-primary">Simpan Data Diri</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Kolom Ganti Password -->
                        <div class="col-md-5">
                            <div class="card card-secondary">
                                <div class="card-header">
                                    <h3 class="card-title">Ganti Password</h3>
                                </div>
                                <div class="card-body">
                                    <form action="<?=base_url();?>Settings/settings_account_pegawai" method="POST">
                                        <!-- [MODIFIKASI] Input username dihapus dari sini -->
                                        <div class="form-group">
                                            <label for="password">Password Baru</label>
                                            <input type="password" class="form-control" id="password" name="password" aria-describedby="password" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="re_password">Ulangi Password Baru</label>
                                            <input type="password" class="form-control" id="re_password" name="re_password" aria-describedby="re_password" required>
                                        </div>
                                        <button type="submit" class="btn btn-primary">Simpan Password</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div><!-- /.container-fluid -->
            </section>
            <!-- /.content -->
        </div>
        <!-- /.content-wrapper -->

        <aside class="control-sidebar control-sidebar-dark">
        </aside>
    </div>
    <!-- ./wrapper -->

    <?php $this->load->view("pegawai/components/js.php") ?>
</body>
</html>

