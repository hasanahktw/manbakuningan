<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <!-- Welcome Card -->
        <div class="col-lg-12 mb-4 order-0">
            <div class="card bg-label-primary border-0 shadow-none">
                <div class="d-flex align-items-end row">
                    <div class="col-sm-7">
                        <div class="card-body">
                            <h5 class="card-title text-primary">Selamat Datang, <?php echo $this->session->userdata("user_nama") ?>! 🎉</h5>
                            <p class="mb-4">
                                Hari ini adalah hari yang luar biasa untuk terus belajar dan berprestasi di <span class="fw-bold"><?php foreach($setting as $ver){ echo $ver->nama_sekolah; } ?></span>. 
                                Tetap semangat dan patuhi protokol sekolah!
                            </p>
                            <a href="<?php foreach($data_pendaftar as $dt){ echo base_url('pengguna/dashboard/editsiswa/'.$dt->id_pendaftar); } ?>" class="btn btn-sm btn-label-primary">Lihat Profil Lengkap</a>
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

        <?php foreach($data_pendaftar as $data_lengkap){ ?>
        <!-- Student Identity Card -->
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title m-0 me-2">Identitas Siswa</h5>
                    <div class="badge bg-label-info rounded-pill"><?php echo $data_lengkap->nama_kelas ?></div>
                </div>
                <div class="card-body text-center">
                    <div class="mx-auto mb-3">
                        <img src="<?php echo base_url() ?>resources/images/pengguna/nophoto.jpg" alt="Avatar" class="rounded-circle shadow" style="width: 100px; height: 100px; object-fit: cover;">
                    </div>
                    <h5 class="mb-1"><?php echo $data_lengkap->nama_lengkap ?></h5>
                    <span class="d-block mb-3 text-muted small">No. Absen: <?php echo $data_lengkap->siswa_nomorabsen ?></span>
                    
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small">NISN</span>
                        <span class="fw-bold"><?php echo $data_lengkap->nisn ?></span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small">NIK</span>
                        <span class="fw-bold"><?php echo $data_lengkap->nik ?></span>
                    </div>
                    <hr>
                    <div class="text-start">
                        <label class="text-muted small d-block mb-1">Tempat, Tanggal Lahir:</label>
                        <p class="small fw-semibold mb-0"><?php echo $data_lengkap->tempatlahir ?>, <?php echo $data_lengkap->tanggallahir ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Stats & School Info -->
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="row h-100">
                <!-- Payment Stats -->
                <div class="col-12 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="avatar bg-label-success rounded p-2">
                                    <i class="bx bx-wallet fs-3"></i>
                                </div>
                                <div class="dropdown">
                                    <button class="btn p-0" type="button" id="cardOpt3" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt3">
                                        <a class="dropdown-item" href="<?php echo base_url('pengguna/dashboard/pembayaran') ?>">Detail Tagihan</a>
                                    </div>
                                </div>
                            </div>
                            <span class="fw-semibold d-block mb-1 text-muted mt-2">Data Pembayaran</span>
                            <h3 class="card-title mb-2"><?php echo $this->db->where(['nisn'=>"$data_lengkap->nisn"])->from("spp_datasiswa")->count_all_results();?> <small class="text-muted fs-6">Transaksi</small></h3>
                            <small class="text-success fw-semibold"><i class="bx bx-check-circle"></i> Terverifikasi Sistem</small>
                        </div>
                    </div>
                </div>
                <!-- Origin School -->
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar bg-label-warning rounded p-2 me-3">
                                    <i class="bx bx-buildings fs-3"></i>
                                </div>
                                <h6 class="mb-0">Informasi Pendidikan</h6>
                            </div>
                            <label class="text-muted small d-block mb-1">Asal Sekolah:</label>
                            <p class="fw-bold text-primary"><?php echo $data_lengkap->asal_sekolah ?></p>
                            <div class="alert alert-secondary border-0 p-2 small mb-0">
                                <i class="bx bx-info-circle me-1"></i> Data mutasi/pindahan tersinkronisasi.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Violation Table -->
        <div class="col-md-12 col-lg-4 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title m-0 me-2">Catatan Ketertiban</h5>
                    <small class="text-muted">Poin Akumulasi</small>
                </div>
                <div class="card-body">
                    <div class="table-responsive text-nowrap" style="max-height: 250px; overflow-y: auto;">
                        <table class="table table-sm table-borderless">
                            <thead class="border-bottom">
                                <tr>
                                    <th>Pelanggaran</th>
                                    <th class="text-center">Poin</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($data_kasus)): ?>
                                <tr>
                                    <td colspan="2" class="text-center py-4 text-muted">
                                        <i class="bx bx-smile fs-1 d-block mb-2 text-success"></i>
                                        Belum ada catatan pelanggaran.
                                    </td>
                                </tr>
                                <?php else: ?>
                                    <?php foreach($data_kasus as $data_kasussiswa){ ?>
                                    <tr>
                                        <td><span class="fw-semibold small text-dark"><?php echo $data_kasussiswa->nama_kasus ?></span></td>
                                        <td class="text-center"><span class="badge bg-label-danger"><?php echo $data_kasussiswa->poin ?></span></td> 
                                    </tr>
                                    <?php } ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php if(!empty($data_kasus)): ?>
                    <div class="alert alert-warning border-0 p-2 small mt-3 mb-0">
                        <i class="bx bx-error-alt me-1"></i> Harap segera hubungi Wakasek Kesiswaan/BK.
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
</div>
