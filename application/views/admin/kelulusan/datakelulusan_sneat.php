<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Beautiful Premium Page Header Card -->
    <div class="card mb-4 shadow-sm border-0" style="background: linear-gradient(135deg, #1e3c72, #2a5298); overflow: hidden; position: relative;">
        <!-- Subtle absolute glowing shapes behind text -->
        <div style="position: absolute; width: 150px; height: 150px; background: rgba(255, 255, 255, 0.15); border-radius: 50%; right: -20px; top: -50px; pointer-events: none; filter: blur(10px);"></div>
        <div style="position: absolute; width: 250px; height: 250px; background: rgba(255, 255, 255, 0.08); border-radius: 50%; right: -50px; top: -20px; pointer-events: none; filter: blur(15px);"></div>
        
        <div class="card-body py-4 px-4 d-flex align-items-center justify-content-between">
            <div>
                <h4 class="text-white mb-2 fw-bold" style="letter-spacing: 0.5px;">Data Kelulusan</h4>
                <div class="d-flex align-items-center text-white-50 small">
                    <i class="bx bx-home-alt me-1"></i>
                    <span>Master Data</span>
                    <span class="mx-2">/</span>
                    <span class="text-white fw-semibold">Data Kelulusan</span>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-import">
                    <i class="bx bx-upload me-1"></i> Impor Data
                </button>
                <a href="<?php echo base_url() ?>master/templatekelulusan" class="btn btn-outline-light">
                    <i class="bx bx-download me-1"></i> Template
                </a>
                <a href="<?php echo base_url() ?>master/hapussemuakelulusan" class="btn btn-danger">
                    <i class="bx bx-trash me-1"></i> Kosongkan
                </a>
            </div>
        </div>
    </div>

    <?php if($this->session->flashdata('hapus_berhasil')): ?>
    <div class="alert alert-danger alert-dismissible" role="alert">
        <?php echo $this->session->flashdata('hapus_berhasil'); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <?php if($this->session->flashdata('import_berhasil')): ?>
    <div class="alert alert-success alert-dismissible" role="alert">
        <?php echo $this->session->flashdata('import_berhasil'); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header border-bottom">
            <h5 class="card-title mb-0">Daftar Hasil Kelulusan</h5>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th class="text-center">NISN</th>
                        <th>Identitas Siswa</th>
                        <th class="text-center">Kelas</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Rata-rata Nilai</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    <?php $no = 1; foreach($datakelulusan as $res){ ?>
                    <tr>
                        <td class="text-center text-muted"><?php echo $no++ ?></td>
                        <td class="text-center"><code><?php echo $res->nisn ?></code></td>
                        <td>
                            <div class="d-flex justify-content-start align-items-center">
                                <div class="avatar-wrapper me-3">
                                    <div class="avatar avatar-sm">
                                        <img src="<?php echo base_url() ?>resources/images/pengguna/nophoto.jpg" alt="Avatar" class="rounded-circle">
                                    </div>
                                </div>
                                <div class="d-flex flex-column">
                                    <span class="fw-bold text-dark"><?php echo $res->nama_lengkap ?></span>
                                    <small class="text-muted">Lulusan Tahun <?php echo date('Y') ?></small>
                                </div>
                            </div>
                        </td>
                        <td class="text-center"><span class="badge bg-label-info"><?php echo $res->siswa_kelas ?></span></td>
                        <td class="text-center">
                            <?php if(strtoupper($res->statuslulus) == 'LULUS'): ?>
                                <span class="badge bg-label-success fw-bold"><i class="bx bx-check-circle me-1"></i> <?php echo $res->statuslulus ?></span>
                            <?php else: ?>
                                <span class="badge bg-label-danger fw-bold"><i class="bx bx-x-circle me-1"></i> <?php echo $res->statuslulus ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <span class="fw-bold h6 mb-0"><?php echo $res->nilai ?></span>
                        </td>
                    </tr>
                    <?php } ?>
                    <?php if(empty($datakelulusan)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <div class="text-muted">
                                <i class="bx bx-file-blank fs-1 mb-2"></i>
                                <p class="mb-0">Belum ada data kelulusan yang diimpor.</p>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Import -->
<div class="modal fade" id="modal-import" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-label-primary">
                <h5 class="modal-title">Impor Data Kelulusan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo base_url() ?>importkelulusan/upload" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <i class="bx bx-spreadsheet text-primary" style="font-size: 3rem;"></i>
                        <p class="mt-2 small text-muted">Gunakan file template Excel (.xls) agar format data sesuai sistem.</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih File Template</label>
                        <input type="file" name="userfile" class="form-control" required />
                    </div>
                    <div class="alert alert-info border-0 bg-label-info py-2 mb-0 mt-3 small">
                        <i class="bx bx-info-circle me-1 fw-bold"></i>
                        Data yang sama akan dilewati, pastikan NISN sudah benar.
                    </div>
                </div>
                <div class="modal-footer border-top bg-light">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary px-4">Mulai Impor</button>
                </div>
            </form>
        </div>
    </div>
</div>
