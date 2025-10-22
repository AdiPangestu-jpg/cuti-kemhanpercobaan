<!DOCTYPE html>
<html lang="en">

<head>
    <?php $this->load->view("admin/components/header.php") ?>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <!-- Notifications -->
    <?php if ($this->session->flashdata('input')): ?>
    <script>
    swal({
        title: "Success!",
        text: "Password berhasil diubah!",
        icon: "success"
    });
    </script>
    <?php endif; ?>

    <?php if ($this->session->flashdata('eror')): ?>
    <script>
    swal({
        title: "Error!",
        text: "<?= $this->session->flashdata('eror') ?>",
        icon: "error"
    });
    </script>
    <?php endif; ?>

    <div class="wrapper">
        <?php $this->load->view("admin/components/navbar.php") ?>
        <?php $this->load->view("admin/components/sidebar.php") ?>

        <div class="content-wrapper">
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 class="m-0">
                                <i class="fas fa-shield-alt text-primary"></i>
                                Pengaturan Keamanan Sistem
                            </h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="<?= base_url('Dashboard/dashboard_admin') ?>">Dashboard</a></li>
                                <li class="breadcrumb-item active">Settings</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <!-- Kolom Ganti Password -->
                        <div class="col-md-6">
                            <div class="card border-primary">
                                <div class="card-header bg-primary text-white">
                                    <h3 class="card-title">
                                        <i class="fas fa-key mr-2"></i>
                                        Ganti Password Admin
                                    </h3>
                                </div>
                                <div class="card-body">
                                    <div class="alert alert-warning">
                                        <i class="fas fa-exclamation-triangle"></i>
                                        <strong>Keamanan Tinggi:</strong> Sistem Kemhan memerlukan password yang kuat!
                                    </div>
                                    
                                    <form action="<?= base_url('Settings/update_password') ?>" method="POST" id="passwordForm">
                                        <div class="form-group">
                                            <label>Username</label>
                                            <input type="text" class="form-control" value="<?= $this->session->userdata('username') ?>" readonly>
                                            <small class="text-muted">Username tidak dapat diubah</small>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label>Password Lama <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <input type="password" class="form-control" name="password_lama" 
                                                    id="password_lama" placeholder="Masukkan password lama" required>
                                                <div class="input-group-append">
                                                    <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('password_lama')">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label>Password Baru <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <input type="password" class="form-control" name="password_baru" 
                                                    id="password_baru" placeholder="Masukkan password baru" required minlength="8">
                                                <div class="input-group-append">
                                                    <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('password_baru')">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="progress mt-2" style="height: 5px;">
                                                <div class="progress-bar" id="passwordStrength" role="progressbar" style="width: 0%"></div>
                                            </div>
                                            <small id="passwordStrengthText" class="text-muted">Kekuatan password</small>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label>Konfirmasi Password Baru <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <input type="password" class="form-control" name="konfirmasi_password" 
                                                    id="konfirmasi_password" placeholder="Ulangi password baru" required minlength="8">
                                                <div class="input-group-append">
                                                    <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('konfirmasi_password')">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <small id="passwordMatch" class="text-muted"></small>
                                        </div>

                                        <!-- Security Questions -->
                                        <div class="form-group">
                                            <label>Pertanyaan Keamanan <span class="text-danger">*</span></label>
                                            <select class="form-control" name="security_question" required>
                                                <option value="">Pilih pertanyaan keamanan</option>
                                                <option value="nama_ibu">Siapa nama ibu kandung Anda?</option>
                                                <option value="sekolah_sd">Di mana Anda bersekolah SD?</option>
                                                <option value="hewan_peliharaan">Apa nama hewan peliharaan pertama Anda?</option>
                                                <option value="kota_lahir">Di kota mana Anda dilahirkan?</option>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label>Jawaban Keamanan <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="security_answer" 
                                                placeholder="Masukkan jawaban untuk verifikasi" required>
                                            <small class="text-muted">Jawaban ini akan digunakan untuk reset password darurat</small>
                                        </div>
                                        
                                        <div class="text-right">
                                            <button type="button" class="btn btn-secondary" onclick="resetForm()">
                                                <i class="fas fa-undo"></i> Reset
                                            </button>
                                            <button type="submit" class="btn btn-warning" id="submitBtn" disabled>
                                                <i class="fas fa-shield-alt"></i> Ubah Password
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Kolom Pengaturan Reset Cuti -->
                        <div class="col-md-6">
                            <div class="card border-danger">
                                <div class="card-header bg-danger text-white">
                                    <h3 class="card-title">
                                        <i class="fas fa-calendar-times mr-2"></i>
                                        Pengaturan Reset Cuti Tahunan
                                    </h3>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted">Mode saat ini: <strong><?= ucfirst($reset_mode ?? 'manual') ?></strong></p>
                                    
                                    <form action="<?= base_url('Settings/update_reset_mode') ?>" method="POST" id="resetModeForm">
                                        <div class="form-group">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="reset_mode" 
                                                    id="manual" value="manual" <?= (($reset_mode ?? 'manual') == 'manual') ? 'checked' : '' ?>>
                                                <label class="form-check-label font-weight-bold text-primary" for="manual">
                                                    Reset Manual
                                                </label>
                                                <small class="form-text text-muted">
                                                    Admin harus menekan tombol reset secara manual setiap awal tahun.
                                                </small>
                                            </div>
                                        </div>
                                        
                                        <div class="form-group">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="reset_mode" 
                                                    id="otomatis" value="otomatis" <?= (($reset_mode ?? 'manual') == 'otomatis') ? 'checked' : '' ?>>
                                                <label class="form-check-label font-weight-bold text-success" for="otomatis">
                                                    Reset Otomatis
                                                </label>
                                                <small class="form-text text-muted">
                                                    Sistem akan otomatis mereset jatah cuti pada tanggal 1 Januari setiap tahun saat admin login.
                                                </small>
                                            </div>
                                        </div>
                                        
                                        <div class="text-center">
                                            <button type="submit" class="btn btn-primary" id="saveResetMode">
                                                <i class="fas fa-save"></i> Simpan Pengaturan
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <!-- Aksi Reset Manual -->
                            <div class="card border-warning">
                                <div class="card-header bg-warning text-dark">
                                    <h4 class="card-title mb-0">
                                        <i class="fas fa-exclamation-triangle mr-2"></i>
                                        Aksi Reset Manual
                                    </h4>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted">
                                        Gunakan tombol ini jika Anda memilih mode "Reset Manual". 
                                        Tindakan ini akan mereset jatah cuti dan menghapus riwayat cuti yang diterima.
                                    </p>
                                    
                                    <div class="text-center">
                                        <button class="btn btn-danger btn-lg" onclick="confirmReset()">
                                            <i class="fas fa-exclamation-triangle"></i>
                                            Lakukan Reset Jatah Cuti Tahunan
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Password Requirements -->
                            <div class="card border-info">
                                <div class="card-header bg-info text-white">
                                    <h4 class="card-title mb-0">
                                        <i class="fas fa-info-circle mr-2"></i>
                                        Syarat Password Kemhan
                                    </h4>
                                </div>
                                <div class="card-body">
                                    <ul class="list-unstyled">
                                        <li><i class="fas fa-check text-success"></i> Minimal 8 karakter</li>
                                        <li><i class="fas fa-check text-success"></i> Mengandung huruf besar (A-Z)</li>
                                        <li><i class="fas fa-check text-success"></i> Mengandung huruf kecil (a-z)</li>
                                        <li><i class="fas fa-check text-success"></i> Mengandung angka (0-9)</li>
                                        <li><i class="fas fa-check text-success"></i> Mengandung karakter khusus (!@#$%)</li>
                                        <li><i class="fas fa-times text-danger"></i> Tidak boleh sama dengan username</li>
                                        <li><i class="fas fa-times text-danger"></i> Tidak boleh mengandung tahun berjalan</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <?php $this->load->view("admin/components/js.php") ?>
    
    <script>
        // Password visibility toggle
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const icon = input.nextElementSibling.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        // Password strength checker
        document.getElementById('password_baru').addEventListener('input', function() {
            const password = this.value;
            const strengthBar = document.getElementById('passwordStrength');
            const strengthText = document.getElementById('passwordStrengthText');
            
            let score = 0;
            let feedback = [];

            // Length check
            if (password.length >= 8) score += 1;
            else feedback.push('minimal 8 karakter');

            // Uppercase check
            if (/[A-Z]/.test(password)) score += 1;
            else feedback.push('huruf besar');

            // Lowercase check  
            if (/[a-z]/.test(password)) score += 1;
            else feedback.push('huruf kecil');

            // Number check
            if (/[0-9]/.test(password)) score += 1;
            else feedback.push('angka');

            // Special character check
            if (/[!@#$%^&*(),.?":{}|<>]/.test(password)) score += 1;
            else feedback.push('karakter khusus');

            // Username check
            const username = '<?= $this->session->userdata("username") ?>';
            if (password.toLowerCase().includes(username.toLowerCase())) {
                score -= 2;
                feedback.push('tidak boleh mengandung username');
            }

            // Current year check
            const currentYear = new Date().getFullYear().toString();
            if (password.includes(currentYear)) {
                score -= 1;
                feedback.push('tidak boleh mengandung tahun berjalan');
            }

            // Update progress bar
            const percentage = Math.max(0, (score / 5) * 100);
            strengthBar.style.width = percentage + '%';
            
            if (percentage < 40) {
                strengthBar.className = 'progress-bar bg-danger';
                strengthText.textContent = 'Lemah - Kurang: ' + feedback.join(', ');
                strengthText.className = 'text-danger';
            } else if (percentage < 80) {
                strengthBar.className = 'progress-bar bg-warning';
                strengthText.textContent = 'Sedang - Kurang: ' + feedback.join(', ');
                strengthText.className = 'text-warning';
            } else {
                strengthBar.className = 'progress-bar bg-success';
                strengthText.textContent = 'Kuat - Password memenuhi syarat keamanan Kemhan';
                strengthText.className = 'text-success';
            }

            checkPasswordMatch();
        });

        // Password match checker
        document.getElementById('konfirmasi_password').addEventListener('input', checkPasswordMatch);

        function checkPasswordMatch() {
            const password = document.getElementById('password_baru').value;
            const confirmPassword = document.getElementById('konfirmasi_password').value;
            const matchText = document.getElementById('passwordMatch');
            const submitBtn = document.getElementById('submitBtn');

            if (confirmPassword.length > 0) {
                if (password === confirmPassword) {
                    matchText.textContent = '✓ Password cocok';
                    matchText.className = 'text-success';
                    
                    // Check if password is strong enough
                    const strengthBar = document.getElementById('passwordStrength');
                    const percentage = parseInt(strengthBar.style.width);
                    
                    if (percentage >= 80) {
                        submitBtn.disabled = false;
                        submitBtn.classList.remove('btn-secondary');
                        submitBtn.classList.add('btn-warning');
                    } else {
                        submitBtn.disabled = true;
                    }
                } else {
                    matchText.textContent = '✗ Password tidak cocok';
                    matchText.className = 'text-danger';
                    submitBtn.disabled = true;
                }
            } else {
                matchText.textContent = '';
                submitBtn.disabled = true;
            }
        }

        // Form reset
        function resetForm() {
            document.getElementById('passwordForm').reset();
            document.getElementById('passwordStrength').style.width = '0%';
            document.getElementById('passwordStrengthText').textContent = 'Kekuatan password';
            document.getElementById('passwordMatch').textContent = '';
            document.getElementById('submitBtn').disabled = true;
        }

        // Confirm reset cuti
        function confirmReset() {
            swal({
                title: "Konfirmasi Reset Cuti Tahunan",
                text: "Tindakan ini akan mereset jatah cuti semua pegawai menjadi 12 hari dan menghapus riwayat cuti yang diterima. Apakah Anda yakin?",
                icon: "warning",
                buttons: {
                    cancel: {
                        text: "Batal",
                        value: null,
                        visible: true,
                        className: "btn btn-secondary",
                        closeModal: true,
                    },
                    confirm: {
                        text: "Ya, Reset Sekarang!",
                        value: true,
                        visible: true,
                        className: "btn btn-danger",
                        closeModal: false
                    }
                }
            }).then((willReset) => {
                if (willReset) {
                    // Show loading
                    swal({
                        title: "Memproses Reset...",
                        text: "Mohon tunggu, sistem sedang mereset jatah cuti.",
                        icon: "info",
                        buttons: false,
                        closeOnClickOutside: false,
                        closeOnEsc: false
                    });
                    
                    // Redirect to reset process
                    window.location.href = "<?= base_url('Settings/proses_reset_cuti') ?>";
                }
            });
        }

        // Reset mode form validation
        document.getElementById('resetModeForm').addEventListener('submit', function(e) {
            const selectedMode = document.querySelector('input[name="reset_mode"]:checked');
            
            if (!selectedMode) {
                e.preventDefault();
                swal('Error!', 'Pilih mode reset cuti terlebih dahulu!', 'error');
                return false;
            }
            
            // Confirm before saving
            const mode = selectedMode.value;
            const modeText = (mode === 'otomatis') ? 'OTOMATIS' : 'MANUAL';
            
            e.preventDefault();
            swal({
                title: "Konfirmasi Perubahan",
                text: `Anda akan mengatur mode reset cuti menjadi ${modeText}. Lanjutkan?`,
                icon: "info",
                buttons: {
                    cancel: "Batal",
                    confirm: {
                        text: "Ya, Simpan",
                        value: true
                    }
                }
            }).then((confirmed) => {
                if (confirmed) {
                    // Submit form
                    document.getElementById('resetModeForm').submit();
                }
            });
        });

        // Form validation
        document.getElementById('passwordForm').addEventListener('submit', function(e) {
            const password = document.getElementById('password_baru').value;
            const confirmPassword = document.getElementById('konfirmasi_password').value;
            
            if (password !== confirmPassword) {
                e.preventDefault();
                swal('Error!', 'Konfirmasi password tidak sesuai!', 'error');
                return false;
            }

            // Final security check
            const strengthBar = document.getElementById('passwordStrength');
            const percentage = parseInt(strengthBar.style.width);
            
            if (percentage < 80) {
                e.preventDefault();
                swal('Error!', 'Password tidak memenuhi syarat keamanan Kemhan!', 'error');
                return false;
            }
        });
    </script>
</body>
</html>

