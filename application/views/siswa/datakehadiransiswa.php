<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold py-3 mb-0"><span class="text-muted fw-light">Akademik /</span> Kehadiran Siswa</h4>
        <div class="text-end">
            <h5 class="mb-0 fw-bold" id="clock-large">00:00:00</h5>
            <small class="text-muted"><?php echo date('d F Y'); ?></small>
        </div>
    </div>

    <!-- Live Clock Script -->
    <script>
        function updateClock() {
            const now = new Date();
            const h = String(now.getHours()).padStart(2, '0');
            const m = String(now.getMinutes()).padStart(2, '0');
            const s = String(now.getSeconds()).padStart(2, '0');
            document.getElementById('clock-large').textContent = h + ":" + m + ":" + s;
        }
        setInterval(updateClock, 1000);
        updateClock();
    </script>

    <?php if($this->session->flashdata('tambah_berhasil')): ?>
    <div class="alert alert-success alert-dismissible" role="alert">
        <?php echo $this->session->flashdata('tambah_berhasil'); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <div class="row">
        <!-- Work Schedule Info -->
        <div class="col-xl-4 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between border-bottom">
                    <h5 class="card-title m-0"><i class="bx bx-time me-2"></i>Jadwal Presensi</h5>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modal-absen-masuk">
                        <i class="bx bx-plus me-1"></i> Absen Masuk
                    </button>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive text-nowrap">
                        <table class="table table-sm">
                            <thead>
                                <tr class="bg-light">
                                    <th>Hari</th>
                                    <th class="text-center">Masuk</th>
                                    <th class="text-center">Pulang</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($jadwalkehadiransiswa as $ress){ ?>
                                <tr>
                                    <td class="fw-bold small"><?php echo $ress->hari ?></td>
                                    <td class="text-center small"><?php echo $ress->jam_masuk_awal ?>-<?php echo $ress->jam_masuk_akhir ?></td>
                                    <td class="text-center small"><?php echo $ress->jam_pulang_awal ?>-<?php echo $ress->jam_pulang_akhir ?></td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Attendance Logs -->
        <div class="col-xl-8 mb-4">
            <div class="card h-100">
                <div class="card-header border-bottom">
                    <h5 class="card-title mb-0">Rekapitulasi Kehadiran Personal</h5>
                </div>
                <div class="table-responsive text-nowrap">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th class="text-center">No</th>
                                <th>Hari / Tanggal</th>
                                <th class="text-center">Masuk</th>
                                <th class="text-center">Pulang</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            <?php $no = 1; foreach($datakehadiransiswa as $res){ ?>
                            <tr>
                                <td class="text-center text-muted"><?php echo $no++ ?></td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="fw-bold text-dark"><?php echo $res->id_hari ?></span>
                                        <small class="text-muted"><?php echo $res->tanggalpresensi ?></small>
                                    </div>
                                </td>
                                <td class="text-center text-success fw-bold"><?php echo $res->stempel_presensi ?></td>
                                <td class="text-center text-primary fw-bold"><?php echo ($res->out_presensi) ? $res->out_presensi : '-' ?></td>
                                <td class="text-center">
                                    <?php if(!$res->out_presensi): ?>
                                        <span class="badge bg-label-warning px-2">DI SEKOLAH</span>
                                    <?php else: ?>
                                        <span class="badge bg-label-success px-2">SELESAI</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if(!$res->out_presensi): ?>
                                    <button class="btn btn-sm btn-dark" data-bs-toggle="modal" data-bs-target="#modal-absen-pulang<?php echo $res->id_kehadiran ?>">
                                        <i class="bx bx-exit me-1"></i> Pulang
                                    </button>
                                    <?php else: ?>
                                        <button class="btn btn-sm btn-light disabled" disabled><i class="bx bx-check"></i></button>
                                    <?php endif; ?>
                                </td>
                            </tr>

                            <!-- Modal Absen Pulang -->
                            <div class="modal fade" id="modal-absen-pulang<?php echo $res->id_kehadiran ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-sm">
                                    <div class="modal-content">
                                        <div class="modal-header border-bottom">
                                            <h5 class="modal-title">Konfirmasi Pulang</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="<?php echo base_url() ?>pengguna/dashboard/updatekehadiransiswa" method="POST">
                                            <div class="modal-body text-center py-4">
                                                <i class="bx bx-run text-primary mb-3" style="font-size: 3.5rem;"></i>
                                                <p>Anda akan melakukan presensi pulang pada jam:</p>
                                                <h3 class="fw-bold text-primary mb-0"><?php echo date("H:i:s"); ?></h3>
                                                <input type="hidden" name="out_presensi" value="<?php echo date("H:i:s"); ?>">
                                                <input type="hidden" name="id_kehadiran" value="<?php echo $res->id_kehadiran ?>">
                                            </div>
                                            <div class="modal-footer p-2 bg-light">
                                                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-primary btn-sm">Ya, Absen Pulang</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Absen Masuk -->
<div class="modal fade" id="modal-absen-masuk" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-label-primary border-bottom">
                <h5 class="modal-title">Presensi Masuk Siswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo base_url() ?>pengguna/dashboard/simpankehadiransiswa" method="POST">
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <div class="avatar avatar-xl mx-auto mb-3">
                            <img src="<?php echo base_url() ?>resources/images/pengguna/nophoto.jpg" alt="Avatar" class="rounded-circle shadow" />
                        </div>
                        <h5 class="mb-0"><?php echo $this->session->userdata("user_nama") ?></h5>
                        <small class="text-muted">Kelas: <?php echo $this->session->userdata("user_kelas") ?></small>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small text-muted">Hari Ini</label>
                            <input type="text" class="form-control fw-bold bg-light" name="id_hari" value="<?php echo strtoupper(date('l')); ?>" readonly />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted">Tanggal</label>
                            <input type="text" class="form-control fw-bold bg-light" name="tanggalpresensi" value="<?php echo date("d-m-Y"); ?>" readonly />
                        </div>
                        <div class="col-12">
                            <label class="form-label small text-muted">Jam Masuk</label>
                            <input type="text" class="form-control form-control-lg text-center fw-bold text-primary" name="stempel_presensi" value="<?php echo date("H:i:s"); ?>" readonly />
                        </div>
                    </div>

                    <input type="hidden" name="nama_siswa" value="<?php echo $this->session->userdata("user_nama") ?>">
                    <input type="hidden" name="status_presensi" value="Hadir">
                    <input type="hidden" name="kelas" value="<?php echo $this->session->userdata("user_kelas") ?>">
                    <input type="hidden" name="nomorabsen" value="<?php echo $this->session->userdata("user_nomorabsen") ?>">
                    <input type="hidden" name="jenis_presensi" value="ABSEN">
                </div>
                <div class="modal-footer border-top bg-light">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary px-4">Absen Sekarang</button>
                </div>
            </form>
        </div>
    </div>
</div>
