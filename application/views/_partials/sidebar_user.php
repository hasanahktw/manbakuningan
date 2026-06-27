<!-- Menu -->
<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme shadow-sm">
    <div class="app-brand demo" style="height: 80px;">
        <a href="<?php echo base_url('pengguna/dashboard') ?>" class="app-brand-link">
            <span class="app-brand-logo demo">
                <img src="<?php echo base_url(); ?>assets/smartschool/img/logosekolah.png" alt="Logo" style="width: 40px; height: auto;">
            </span>
            <span class="app-brand-text demo menu-text fw-bolder ms-2 text-uppercase" style="font-size: 1.1rem;">
                <?php foreach($setting as $ver){ echo $ver->nama_sekolah; } ?>
            </span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-3">
        <!-- Profile Summary (Student) -->
        <li class="menu-item mb-4 px-4">
            <div class="d-flex align-items-center p-2 bg-label-primary rounded">
                <div class="avatar avatar-md me-2">
                    <img src="<?php echo base_url() ?>resources/images/pengguna/nophoto.jpg" alt class="w-px-40 h-auto rounded-circle" />
                </div>
                <div class="user-info">
                    <h6 class="mb-0 small fw-bold text-truncate" style="max-width: 120px;"><?php echo $this->session->userdata("user_nama") ?></h6>
                    <small class="text-muted" style="font-size: 0.75rem;">Siswa / Santri</small>
                </div>
            </div>
        </li>

        <!-- Main Dashboard -->
        <li class="menu-item <?php echo ($this->uri->segment(2) == 'dashboard' && !$this->uri->segment(3)) ? 'active' : '' ?>">
            <a href="<?php echo base_url('pengguna/dashboard') ?>" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Dashboard">Dashboard</div>
            </a>
        </li>

        <!-- Keuangan Section -->
        <li class="menu-header small text-uppercase"><span class="menu-header-text">Keuangan</span></li>
        <li class="menu-item <?php echo ($this->uri->segment(3) == 'pembayaran') ? 'active' : '' ?>">
            <a href="<?php echo base_url('pengguna/dashboard/pembayaran') ?>" class="menu-link">
                <i class="menu-icon tf-icons bx bx-credit-card"></i>
                <div data-i18n="Pembayaran">Data Pembayaran</div>
            </a>
        </li>

        <!-- Academic Section -->
        <li class="menu-header small text-uppercase"><span class="menu-header-text">Akademik</span></li>
        <li class="menu-item <?php echo ($this->uri->segment(3) == 'kehadiransiswa') ? 'active' : '' ?>">
            <a href="<?php echo base_url('pengguna/dashboard/kehadiransiswa') ?>" class="menu-link">
                <i class="menu-icon tf-icons bx bx-calendar-check"></i>
                <div data-i18n="Presensi">Presensi Masuk</div>
            </a>
        </li>

        <!-- Misc -->
        <li class="menu-header small text-uppercase"><span class="menu-header-text">Lain-lain</span></li>
        <li class="menu-item">
            <a href="<?php echo base_url('pengguna/dashboard/logout') ?>" class="menu-link text-danger border-top mt-2">
                <i class="menu-icon tf-icons bx bx-power-off text-danger"></i>
                <div>Keluar</div>
            </a>
        </li>
    </ul>
</aside>
<!-- / Menu -->

<!-- Layout Page Content -->
<div class="layout-page">
    <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme navbar-sneat" id="layout-navbar">
        <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
            <a class="nav-item nav-link px-0 me-xl-4 d-flex align-items-center justify-content-center" href="javascript:void(0)" aria-label="Toggle Sidebar" style="width: 40px; height: 40px; border-radius: 50%;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-secondary"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
            </a>
        </div>

        <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
            <div class="navbar-nav align-items-center">
                <div class="nav-item d-flex align-items-center">
                    <i class="bx bx-search fs-4 lh-0"></i>
                    <input type="text" class="form-control border-0 shadow-none" placeholder="Cari fitur..." aria-label="Search..." />
                </div>
            </div>

            <ul class="navbar-nav flex-row align-items-center ms-auto">
                <li class="nav-item me-3 text-end d-none d-md-block">
                    <span class="fw-semibold d-block small lh-1"><?php echo $this->session->userdata("user_nama") ?></span>
                    <small class="text-muted" style="font-size: 0.7rem;">Siswa</small>
                </li>
                <li class="nav-item navbar-dropdown dropdown-user dropdown">
                    <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                        <div class="avatar avatar-online">
                            <img src="<?php echo base_url() ?>resources/images/pengguna/nophoto.jpg" alt class="w-px-32 h-auto rounded-circle" />
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="#">
                                <div class="d-flex">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar avatar-online">
                                            <img src="<?php echo base_url() ?>resources/images/pengguna/nophoto.jpg" alt class="w-px-40 h-auto rounded-circle" />
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <span class="fw-semibold d-block"><?php echo $this->session->userdata("user_nama") ?></span>
                                        <small class="text-muted">Siswa Aktif</small>
                                    </div>
                                </div>
                            </a>
                        </li>
                        <li><div class="dropdown-divider"></div></li>
                        <li>
                            <a class="dropdown-item text-danger" href="<?php echo base_url('pengguna/dashboard/logout') ?>">
                                <i class="bx bx-power-off me-2"></i>
                                <span class="align-middle">Log Out</span>
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>
    <div class="content-wrapper">
