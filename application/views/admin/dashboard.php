<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Beautiful Premium Page Header Card -->
    <div class="card mb-4 shadow-sm border-0" style="background: linear-gradient(135deg, #1e3c72, #2a5298); overflow: hidden; position: relative;">
        <!-- Subtle absolute glowing shapes behind text -->
        <div style="position: absolute; width: 150px; height: 150px; background: rgba(255, 255, 255, 0.15); border-radius: 50%; right: -20px; top: -50px; pointer-events: none; filter: blur(10px);"></div>
        <div style="position: absolute; width: 250px; height: 250px; background: rgba(255, 255, 255, 0.08); border-radius: 50%; right: -50px; top: -20px; pointer-events: none; filter: blur(15px);"></div>
        
        <div class="card-body py-4 px-4 d-flex align-items-center justify-content-between">
            <div>
                <h4 class="text-white mb-2 fw-bold" style="letter-spacing: 0.5px;">Dashboard Utama</h4>
                <div class="d-flex align-items-center text-white-50 small">
                    <i class="bx bx-home-alt me-1"></i>
                    <span>Sistem</span>
                    <span class="mx-2">/</span>
                    <span class="text-white fw-semibold">Dashboard</span>
                </div>
            </div>
            <div class="d-none d-sm-block">
                <i class="bx bx-desktop text-white opacity-50" style="font-size: 3.5rem;"></i>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Welcome Banner -->
        <div class="col-lg-6 col-md-12 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="d-flex align-items-center row h-100 g-0">
                    <div class="col-sm-8">
                        <div class="card-body">
                            <h5 class="card-title text-primary mb-2 fw-bold">Selamat Datang, Admin! 🎉</h5>
                            <p class="mb-3 text-secondary" style="font-size: 0.85rem; line-height: 1.5;">
                                Anda memiliki <span class="fw-bold text-primary">12</span> pendaftar baru hari ini. Kelola seluruh modul administrasi sekolah dengan mudah dan cepat melalui dashboard baru ini.
                            </p>
                            <a href="<?php echo base_url('master/datasiswa') ?>" class="btn btn-sm btn-primary px-3 rounded-pill fw-semibold">Lihat Data Siswa</a>
                        </div>
                    </div>
                    <div class="col-sm-4 text-center text-sm-end">
                        <div class="card-body pb-0 px-0 px-md-4 d-flex justify-content-center justify-content-sm-end">
                            <svg width="105" height="105" viewBox="0 0 140 140" fill="none" xmlns="http://www.w3.org/2000/svg" class="img-fluid" style="margin-top: -10px; margin-bottom: 10px;">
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

        <!-- Total Siswa -->
        <div class="col-lg-3 col-md-6 col-6 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div class="d-flex align-items-start justify-content-between mb-3">
                        <div class="avatar flex-shrink-0">
                            <span class="avatar-initial rounded bg-label-success p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                <i class="bx bx-user fs-4 text-success"></i>
                            </span>
                        </div>
                    </div>
                    <div>
                        <span class="fw-semibold d-block mb-1 text-muted small">Total Siswa</span>
                        <h3 class="card-title mb-1 text-success fw-bold"><?php echo $jumlah_siswa; ?></h3>
                        <small class="text-success fw-semibold"><i class="bx bx-up-arrow-alt"></i> Aktif</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Guru -->
        <div class="col-lg-3 col-md-6 col-6 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div class="d-flex align-items-start justify-content-between mb-3">
                        <div class="avatar flex-shrink-0">
                            <span class="avatar-initial rounded bg-label-info p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                <i class="bx bx-user-voice fs-4 text-info"></i>
                            </span>
                        </div>
                    </div>
                    <div>
                        <span class="fw-semibold d-block mb-1 text-muted small">Total Guru</span>
                        <h3 class="card-title mb-1 text-info fw-bold"><?php echo $jumlah_guru; ?></h3>
                        <small class="text-muted small">Pendidik Aktif</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Second Row: Detailed Stats -->
    <div class="row">
        <!-- Kelembagaan -->
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-header d-flex align-items-center justify-content-between border-bottom pb-3 mb-3">
                    <h5 class="card-title m-0 text-primary fw-bold">Kelembagaan</h5>
                </div>
                <div class="card-body">
                    <ul class="p-0 m-0">
                        <li class="d-flex mb-4 pb-1 align-items-center">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-primary p-2 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                                    <i class="bx bx-building fs-4 text-primary"></i>
                                </span>
                            </div>
                            <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                <div class="me-2">
                                    <h6 class="mb-0 fw-semibold">Jurusan/Kelas</h6>
                                    <small class="text-muted">Total Ruangan</small>
                                </div>
                                <div class="user-progress">
                                    <span class="badge bg-label-primary rounded-pill px-3 py-2 fw-bold" style="font-size: 0.85rem;"><?php echo $jumlah_kelas; ?></span>
                                </div>
                            </div>
                        </li>
                        <li class="d-flex align-items-center">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-warning p-2 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                                    <i class="bx bx-package fs-4 text-warning"></i>
                                </span>
                            </div>
                            <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                <div class="me-2">
                                    <h6 class="mb-0 fw-semibold">Sarpras</h6>
                                    <small class="text-muted">Inventaris Sekolah</small>
                                </div>
                                <div class="user-progress">
                                    <span class="badge bg-label-warning rounded-pill px-3 py-2 fw-bold" style="font-size: 0.85rem;"><?php echo $jumlah_sarpras; ?></span>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Informasi Sekolah -->
        <div class="col-md-6 col-lg-8 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-header d-flex align-items-center justify-content-between border-bottom pb-3 mb-3">
                    <h5 class="card-title m-0 text-primary fw-bold">Informasi Sekolah</h5>
                </div>
                <div class="card-body d-flex flex-column justify-content-between">
                    <div class="d-flex gap-3 align-items-center p-3 rounded bg-label-primary mb-3">
                        <span class="avatar avatar-md rounded bg-primary text-white d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="bx bx-map fs-3 text-white"></i>
                        </span>
                        <div>
                            <h5 class="mb-1 fw-bold text-primary"><?php echo $school_profile->nama_lembaga; ?></h5>
                            <p class="text-muted mb-0 small"><i class="bx bx-navigation me-1"></i><?php echo $school_profile->alamat_lembaga; ?></p>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="p-3 border rounded bg-light">
                                <small class="text-muted d-block mb-1 text-uppercase fw-semibold" style="font-size: 0.75rem; letter-spacing: 0.5px;">Kepala Sekolah</small>
                                <span class="fw-bold text-dark fs-5"><?php echo $school_profile->nama_kepsek; ?></span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 border rounded bg-light h-100 d-flex flex-column justify-content-center">
                                <small class="text-muted d-block mb-1 text-uppercase fw-semibold" style="font-size: 0.75rem; letter-spacing: 0.5px;">Website Resmi</small>
                                <a href="<?php echo $school_profile->alamatwebsite; ?>" target="_blank" class="text-primary fw-bold text-decoration-none"><i class="bx bx-globe me-1"></i><?php echo $school_profile->alamatwebsite; ?></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
