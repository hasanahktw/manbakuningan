<!-- Menu Left -->
<aside id="layout-menu" class="layout-menu menu-vertical menu">
    <div class="app-brand demo">
        <a href="<?php echo base_url('bendahara/dashboard') ?>" class="app-brand-link">
            <span class="app-brand-logo demo">
                <i class='bx bxs-wallet' style="font-size: 2rem; color: #696cff;"></i>
            </span>
            <span class="app-brand-text demo menu-text fw-bolder ms-2">Keuangan</span>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <!-- Dashboard -->
        <li class="menu-item <?php echo ($this->uri->segment(2) == 'dashboard' && !$this->uri->segment(3)) ? 'active' : '' ?>">
            <a href="<?php echo base_url('bendahara/dashboard') ?>" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Dashboard">Dashboard</div>
            </a>
        </li>

        <!-- Master Data -->
        <li class="menu-header small text-uppercase"><span class="menu-header-text">Pengaturan Biaya</span></li>
        <li class="menu-item <?php echo ($this->uri->segment(3) == 'jenispembayaran') ? 'active' : '' ?>">
            <a href="<?php echo base_url('bendahara/dashboard/jenispembayaran') ?>" class="menu-link">
                <i class="menu-icon tf-icons bx bx-cog"></i>
                <div data-i18n="Jenis">Jenis Pembayaran</div>
            </a>
        </li>

        <!-- Pembayaran Dynamic -->
        <li class="menu-header small text-uppercase"><span class="menu-header-text">Data Pembayaran</span></li>
        <li class="menu-item <?php echo ($this->uri->segment(3) == 'datapembayaran') ? 'active open' : '' ?>">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-credit-card"></i>
                <div data-i18n="Pembayaran">Transaksi</div>
            </a>
            <ul class="menu-sub">
                <?php foreach($menujenispembayaran as $res){ ?>
                <li class="menu-item <?php echo ($this->uri->segment(4) == $res->kode_jenispembayaran) ? 'active' : '' ?>">
                    <a href="<?php echo base_url() ?>bendahara/dashboard/datapembayaran/<?php echo $res->kode_jenispembayaran ?>" class="menu-link">
                        <div data-i18n="SPP"><?php echo $res->nama_jenispembayaran ?></div>
                    </a>
                </li>
                <?php } ?>
            </ul>
        </li>

        <!-- Logout -->
        <li class="menu-header small text-uppercase"><span class="menu-header-text">Keamanan</span></li>
        <li class="menu-item">
            <a href="<?php echo base_url('bendahara/dashboard/logout') ?>" class="menu-link border-top mt-2">
                <i class="menu-icon tf-icons bx bx-power-off text-danger"></i>
                <div>Logout</div>
            </a>
        </li>
    </ul>
</aside>
<!-- / Menu -->

<!-- Layout Page Content -->
<div class="layout-page">
    <!-- Navbar -->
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
                    <input type="text" class="form-control border-0 shadow-none" placeholder="Cari transaksi..." aria-label="Search..." />
                </div>
            </div>

            <ul class="navbar-nav flex-row align-items-center ms-auto">
                <li class="nav-item me-3">
                    <div class="d-flex flex-column text-end">
                        <span class="fw-semibold d-block"><?php echo $this->session->userdata("user_nama") ?></span>
                        <small class="text-muted">Bendahara</small>
                    </div>
                </li>
                <li class="nav-item navbar-dropdown dropdown-user dropdown">
                    <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                        <div class="avatar avatar-online">
                            <img src="<?php echo base_url() ?>resources/images/pengguna/default.png" alt class="w-px-40 h-auto rounded-circle" />
                        </div>
                    </a>
                </li>
            </ul>
        </div>
    </nav>
    <!-- / Navbar -->

    <!-- Content wrapper -->
    <div class="content-wrapper">
