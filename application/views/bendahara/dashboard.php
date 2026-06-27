<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-lg-12 mb-4 order-0">
            <div class="card card-sneat shadow-none border-0" style="background: linear-gradient(135deg, #696cff 0%, #71dd37 100%);">
                <div class="d-flex align-items-end row">
                    <div class="col-sm-7">
                        <div class="card-body text-white">
                            <h5 class="card-title text-white">Selamat Datang Bendahara! 🎉</h5>
                            <p class="mb-4">
                                Panel keuangan sudah diperbarui ke versi modern. Anda dapat mengontrol setoran SPP dan biaya pendidikan lainnya dengan lebih mudah.
                            </p>
                            <a href="<?php echo base_url('bendahara/dashboard/jenispembayaran') ?>" class="btn btn-sm btn-outline-white" style="border: 1px solid white; color: white;">Atur Jenis Pembayaran</a>
                        </div>
                    </div>
                    <div class="col-sm-5 text-center text-sm-left">
                        <div class="card-body pb-0 px-0 px-md-4 d-flex justify-content-center justify-content-sm-end">
                            <svg width="130" height="130" viewBox="0 0 140 140" fill="none" xmlns="http://www.w3.org/2000/svg" class="img-fluid" style="margin-top: -20px;">
                                <!-- Laptop base -->
                                <path d="M15 110 H125 A 3 3 0 0 1 128 113 V 115 A 3 3 0 0 1 125 118 H 15 A 3 3 0 0 1 12 115 V 113 A 3 3 0 0 1 15 110 Z" fill="#cbd5e1"/>
                                <rect x="25" y="112" width="90" height="3" fill="#94a3b8"/>
                                <!-- Laptop Screen -->
                                <rect x="22" y="45" width="96" height="65" rx="4" fill="#696cff" stroke="#cbd5e1" stroke-width="3"/>
                                <rect x="28" y="51" width="84" height="47" rx="2" fill="#ffffff"/>
                                <!-- User Silhouette on Laptop Screen -->
                                <circle cx="70" cy="65" r="9" fill="#e7e7ff"/>
                                <path d="M52 87C52 79.268 58.268 73 66 73H74C81.732 73 88 79.268 88 87V87H52V87Z" fill="#e7e7ff"/>
                                <!-- Graduation Cap Floating -->
                                <path d="M70 15L105 28L70 41L35 28L70 15Z" fill="#ffab00"/>
                                <path d="M50 33.5V45C50 49 59 52 70 52C81 52 90 49 90 45V33.5" fill="#e28900" stroke="#ffab00" stroke-width="2"/>
                                <path d="M100 29.5V55" stroke="#ffab00" stroke-width="2" stroke-linecap="round"/>
                                <circle cx="100" cy="55" r="2.5" fill="#ffab00"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-3">
        <!-- Statistik Cards -->
        <div class="col-lg-4 col-md-12 col-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <span class="badge bg-label-primary p-2"><i class="bx bx-home-alt text-primary"></i></span>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1">Total Kelas</span>
                    <h3 class="card-title mb-2"><?php echo $this->db->count_all_results('kelas'); ?></h3>
                    <small class="text-success fw-semibold"><i class="bx bx-up-arrow-alt"></i> Aktif</small>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-12 col-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <span class="badge bg-label-warning p-2"><i class="bx bx-receipt text-warning"></i></span>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1">Jenis Pembayaran</span>
                    <h3 class="card-title mb-2"><?php echo $this->db->count_all_results('spp_jenispembayaran'); ?></h3>
                    <small class="text-warning fw-semibold"><i class="bx bx-dots-horizontal-rounded"></i> Terkonfigurasi</small>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-12 col-6 mb-4">
            <div class="card shadow-none border-0 bg-label-success">
                <div class="card-body text-center">
                    <div class="avatar flex-shrink-0 mx-auto mb-3">
                        <i class='bx bxs-check-shield bx-md text-success'></i>
                    </div>
                    <h5 class="card-title mb-1 text-success">Sistem Aman</h5>
                    <p class="mb-0 small text-muted">Data terenkripsi & Backup tersedia</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Log Activity Part -->
    <div class="row">
        <div class="col-md-12 col-lg-8 order-2 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title m-0 me-2">Log Login Terakhir</h5>
                </div>
                <div class="card-body">
                    <ul class="p-0 m-0">
                        <?php foreach($log_login->result() as $log){ ?>
                        <li class="d-flex mb-4 pb-1 border-bottom">
                            <div class="avatar flex-shrink-0 me-3">
                                <img src="<?php echo base_url() ?>resources/images/pengguna/default.png" alt="User" class="rounded" />
                            </div>
                            <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                <div class="me-2">
                                    <small class="text-muted d-block mb-1"><?php echo $log->login_time ?></small>
                                    <h6 class="mb-0"><?php echo $log->user_nama ?></h6>
                                </div>
                                <div class="user-progress d-flex align-items-center gap-1">
                                    <span class="badge bg-label-secondary"><?php echo $log->user_ip ?></span>
                                </div>
                            </div>
                        </li>
                        <?php } ?>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-lg-4 order-3 mb-4">
            <div class="card h-100 bg-light">
                <div class="card-body text-center d-flex flex-column justify-content-center">
                    <i class='bx bxs-help-circle bx-lg text-primary mb-3'></i>
                    <h5>Butuh Bantuan?</h5>
                    <p class="text-muted small">Hubungi Administrator jika Anda mengalami kendala pada sistem keuangan.</p>
                    <button class="btn btn-primary d-grid w-100">Hubungi Admin</button>
                </div>
            </div>
        </div>
    </div>
</div>