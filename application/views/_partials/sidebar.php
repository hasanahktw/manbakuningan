<!-- Menu Left -->
<aside id="layout-menu" class="layout-menu menu-vertical menu">
    <!-- Mobile Sidebar Header with Close Button -->
    <div class="d-flex d-lg-none align-items-center justify-content-between px-4 py-3 border-bottom mb-2 bg-light">
        <span class="fw-bold text-primary"><i class="bx bxs-graduation me-2"></i>SmartSchool</span>
        <a href="javascript:void(0);" class="layout-menu-toggle text-secondary" style="font-size: 1.6rem; line-height: 1;">
            <i class="bx bx-x"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <!-- Dashboard -->
        <li class="menu-item <?php echo ($this->uri->segment(2) == 'dashboard' && $this->uri->segment(3) == '') ? 'active' : '' ?>">
            <a href="<?php echo base_url('admin/dashboard') ?>" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Analytics">Dashboard</div>
            </a>
        </li>

        <!-- Kelembagaan -->
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Kelembagaan</span>
        </li>
        <li class="menu-item <?php echo ($this->uri->segment(2) == 'profilkelembagaan' || $this->uri->segment(2) == 'datapengguna' || $this->uri->segment(2) == 'datasarpras') ? 'active open' : '' ?>">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-dock-top"></i>
                <div data-i18n="Account Settings">Sekolah</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item <?php echo ($this->uri->segment(2) == 'profilkelembagaan') ? 'active' : '' ?>">
                    <a href="<?php echo base_url('master/profilkelembagaan/1') ?>" class="menu-link">
                        <div data-i18n="Account">Profil Sekolah</div>
                    </a>
                </li>
                <li class="menu-item <?php echo ($this->uri->segment(2) == 'datapengguna') ? 'active' : '' ?>">
                    <a href="<?php echo base_url('master/datapengguna') ?>" class="menu-link">
                        <div data-i18n="Notifications">Data Pengguna</div>
                    </a>
                </li>
                <li class="menu-item <?php echo ($this->uri->segment(2) == 'datasarpras') ? 'active' : '' ?>">
                    <a href="<?php echo base_url('master/datasarpras') ?>" class="menu-link">
                        <div data-i18n="Connections">Data Sarpras</div>
                    </a>
                </li>
            </ul>
        </li>

        <!-- Master Data -->
        <li class="menu-header small text-uppercase"><span class="menu-header-text">Master Data</span></li>
        <li class="menu-item <?php echo (in_array($this->uri->segment(2), ['dataguru', 'datakelas', 'datatingkat', 'datawalikelas', 'datasiswa', 'dataalumni'])) ? 'active open' : '' ?>">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-collection"></i>
                <div data-i18n="Master">Data Utama</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item <?php echo ($this->uri->segment(2) == 'dataguru') ? 'active' : '' ?>">
                    <a href="<?php echo base_url('master/dataguru') ?>" class="menu-link">
                        <div data-i18n="Guru">Data Guru</div>
                    </a>
                </li>
                <li class="menu-item <?php echo ($this->uri->segment(2) == 'datasiswa') ? 'active' : '' ?>">
                    <a href="<?php echo base_url('master/datasiswa') ?>" class="menu-link">
                        <div data-i18n="Siswa">Data Siswa</div>
                    </a>
                </li>
                <li class="menu-item <?php echo ($this->uri->segment(2) == 'datakelas') ? 'active' : '' ?>">
                    <a href="<?php echo base_url('master/datakelas') ?>" class="menu-link">
                        <div data-i18n="Kelas">Data Kelas</div>
                    </a>
                </li>
                <li class="menu-item <?php echo ($this->uri->segment(2) == 'datatingkat') ? 'active' : '' ?>">
                    <a href="<?php echo base_url('master/datatingkat') ?>" class="menu-link">
                        <div data-i18n="Tingkat">Data Tingkat</div>
                    </a>
                </li>
                <li class="menu-item <?php echo ($this->uri->segment(2) == 'datawalikelas') ? 'active' : '' ?>">
                    <a href="<?php echo base_url('master/datawalikelas') ?>" class="menu-link">
                        <div data-i18n="Wali">Wali Kelas</div>
                    </a>
                </li>
                <li class="menu-item <?php echo ($this->uri->segment(2) == 'dataalumni') ? 'active' : '' ?>">
                    <a href="<?php echo base_url('master/dataalumni') ?>" class="menu-link">
                        <div data-i18n="Alumni">Data Alumni</div>
                    </a>
                </li>
                <li class="menu-item <?php echo ($this->uri->segment(2) == 'datakelulusan') ? 'active' : '' ?>">
                    <a href="<?php echo base_url('master/datakelulusan') ?>" class="menu-link">
                        <div data-i18n="Lulus">Data Kelulusan</div>
                    </a>
                </li>
            </ul>
        </li>

        <!-- Kesantrian Section -->
        <li class="menu-header small text-uppercase"><span class="menu-header-text">Kesantrian</span></li>
        <li class="menu-item <?php echo (in_array($this->uri->segment(2), ['datapelanggaran', 'dataprestasi', 'datakategoripelanggaran'])) ? 'active open' : '' ?>">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-shield-quarter"></i>
                <div data-i18n="Kesantrian">Ketertiban</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item <?php echo ($this->uri->segment(2) == 'datapelanggaran') ? 'active' : '' ?>">
                    <a href="<?php echo base_url('master/datapelanggaran') ?>" class="menu-link">
                        <div data-i18n="Pelanggaran">Pelanggaran</div>
                    </a>
                </li>
                <li class="menu-item <?php echo ($this->uri->segment(2) == 'dataprestasi') ? 'active' : '' ?>">
                    <a href="<?php echo base_url('master/dataprestasi') ?>" class="menu-link">
                        <div data-i18n="Prestasi">Prestasi</div>
                    </a>
                </li>
                <li class="menu-item <?php echo ($this->uri->segment(2) == 'datakategoripelanggaran') ? 'active' : '' ?>">
                    <a href="<?php echo base_url('master/datakategoripelanggaran') ?>" class="menu-link">
                        <div data-i18n="Kategori">Kategori Kasus</div>
                    </a>
                </li>
            </ul>
        </li>

        <!-- Absensi Section -->
        <li class="menu-header small text-uppercase"><span class="menu-header-text">Absensi</span></li>
        <li class="menu-item <?php echo (in_array($this->uri->segment(2), ['kehadiransiswa', 'kehadiranguru'])) ? 'active open' : '' ?>">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-calendar-check"></i>
                <div data-i18n="Absensi">Kehadiran</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item <?php echo ($this->uri->segment(2) == 'kehadiransiswa') ? 'active' : '' ?>">
                    <a href="<?php echo base_url('master/kehadiransiswa') ?>" class="menu-link">
                        <div data-i18n="Siswa">Kehadiran Siswa</div>
                    </a>
                </li>
            </ul>
        </li>

        <!-- Perpustakaan Section -->
        <li class="menu-header small text-uppercase"><span class="menu-header-text">Perpustakaan</span></li>
        <li class="menu-item <?php echo (in_array($this->uri->segment(2), ['databukuperpustakaan'])) ? 'active open' : '' ?>">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-book-bookmark"></i>
                <div data-i18n="Perpustakaan">Perpustakaan</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item <?php echo ($this->uri->segment(2) == 'databukuperpustakaan') ? 'active' : '' ?>">
                    <a href="<?php echo base_url('master/databukuperpustakaan') ?>" class="menu-link">
                        <div data-i18n="Koleksi">Koleksi Buku</div>
                    </a>
                </li>
            </ul>
        </li>

        <!-- Persuratan Section -->
        <li class="menu-header small text-uppercase"><span class="menu-header-text">Persuratan</span></li>
        <li class="menu-item <?php echo (in_array($this->uri->segment(2), ['suratketeranganaktifsiswa'])) ? 'active open' : '' ?>">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-envelope"></i>
                <div data-i18n="Persuratan">Administrasi</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item <?php echo ($this->uri->segment(2) == 'suratketeranganaktifsiswa') ? 'active' : '' ?>">
                    <a href="<?php echo base_url('master/suratketeranganaktifsiswa') ?>" class="menu-link">
                        <div data-i18n="Surat">Surat Keterangan</div>
                    </a>
                </li>
            </ul>
        </li>

        <!-- PPDB Section -->
        <li class="menu-header small text-uppercase"><span class="menu-header-text">PPDB</span></li>
        <li class="menu-item <?php echo ($this->uri->segment(2) == 'jalurppdb') ? 'active' : '' ?>">
            <a href="<?php echo base_url('master/jalurppdb') ?>" class="menu-link">
                <i class="menu-icon tf-icons bx bx-rocket"></i>
                <div data-i18n="Jalur">Jalur Pendaftaran</div>
            </a>
        </li>
        <li class="menu-item <?php echo ($this->uri->segment(2) == 'settingppdb') ? 'active' : '' ?>">
            <a href="<?php echo base_url('master/settingppdb/1') ?>" class="menu-link">
                <i class="menu-icon tf-icons bx bx-cog"></i>
                <div data-i18n="Profil">Pengaturan PPDB</div>
            </a>
        </li>

        <!-- Misc -->
        <li class="menu-header small text-uppercase"><span class="menu-header-text">Sistem</span></li>
        <li class="menu-item">
            <a href="<?php echo base_url('admin/logout') ?>" class="menu-link border-top mt-2">
                <i class="menu-icon tf-icons bx bx-power-off text-danger"></i>
                <div>Logout</div>
            </a>
        </li>
    </ul>
</aside>
<!-- / Menu -->

<!-- Fixed Top Full-Width Navbar (Option B) -->
<nav class="navbar-sneat-fixed" id="layout-navbar">
    <!-- Section 1 (Left): Hamburger Button for Mobile / Brand Logo for Desktop -->
    <div class="navbar-left-section">
        <!-- Mobile Menu Toggle Button (Hamburger) -->
        <a href="javascript:void(0);" class="layout-menu-toggle btn btn-icon btn-link text-dark d-lg-none" style="font-size: 1.6rem; padding: 0;">
            <i class="bx bx-menu"></i>
        </a>

        <!-- Desktop Brand Logo -->
        <div class="logo-wrapper d-none d-lg-flex">
            <a href="<?php echo base_url('admin/dashboard') ?>" class="app-brand-link d-flex align-items-center text-decoration-none">
                <span class="app-brand-logo demo">
                    <i class='bx bxs-graduation' style="font-size: 2rem; color: #696cff;"></i>
                </span>
                <span class="app-brand-text demo menu-text fw-bolder ms-2" style="font-size: 1.35rem; color: #566a7f; font-weight: 700;">SmartSchool</span>
            </a>
        </div>
    </div>

    <!-- Section 2 (Center): Centered Logo for Mobile / Aligned Academic Year for Desktop -->
    <div class="navbar-center-section">
        <!-- Mobile Centered Brand Logo & Name -->
        <div class="d-flex d-lg-none align-items-center justify-content-center">
            <a href="<?php echo base_url('admin/dashboard') ?>" class="app-brand-link d-flex align-items-center text-decoration-none">
                <span class="app-brand-logo demo">
                    <i class='bx bxs-graduation' style="font-size: 1.8rem; color: #696cff;"></i>
                </span>
                <span class="app-brand-text demo menu-text fw-bolder ms-2" style="font-size: 1.2rem; color: #566a7f; font-weight: 700;">SmartSchool</span>
            </a>
        </div>

        <!-- Desktop Aligned Tahun Pelajaran (perfectly aligned with starting content area) -->
        <div class="ps-4 border-start d-none d-lg-block">
            <span class="badge bg-label-primary px-3 py-2" style="font-size: 0.85rem;">
                <i class="bx bx-calendar me-1"></i>
                Tahun Pelajaran: <strong><?php echo $this->session->userdata("tahun_akademik") ? $this->session->userdata("tahun_akademik") : date('Y'); ?></strong>
            </span>
        </div>
    </div>

    <!-- Section 3 (Right): User Profile Dropdown -->
    <div class="navbar-right-section">
        <div class="d-flex align-items-center gap-3">
            <div class="text-end d-none d-md-block">
                <span class="fw-semibold d-block small lh-1 text-dark"><?php echo $this->session->userdata("user_nama") ?></span>
                <small class="text-muted" style="font-size: 0.75rem;">Administrator</small>
            </div>
            
            <div class="dropdown">
                <a class="nav-link dropdown-toggle hide-arrow p-0" href="javascript:void(0);" data-bs-toggle="dropdown">
                    <div class="avatar avatar-online">
                        <img src="<?php echo base_url() ?>resources/images/pengguna/default.png" alt="User Avatar" class="w-px-40 h-auto rounded-circle border p-1" />
                    </div>
                </a>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                <li class="px-4 py-2 border-bottom">
                    <span class="fw-bold d-block text-dark"><?php echo $this->session->userdata("user_nama") ?></span>
                    <small class="text-muted">admin@smartschool.com</small>
                </li>
                <li><a class="dropdown-item mt-2" href="<?php echo base_url('master/profilkelembagaan/1') ?>"><i class="bx bx-building me-2"></i> Profil Sekolah</a></li>
                <li><a class="dropdown-item" href="<?php echo base_url('master/datapengguna') ?>"><i class="bx bx-user me-2"></i> Pengguna</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger" href="<?php echo base_url('admin/logout') ?>"><i class="bx bx-power-off me-2"></i> Log Out</a></li>
            </ul>
        </div>
    </div>
</div>
</nav>

<!-- Layout Page Content -->
<div class="layout-page">

    <!-- Content wrapper -->
    <div class="content-wrapper">
