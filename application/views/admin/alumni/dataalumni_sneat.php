<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Beautiful Premium Page Header Card -->
    <div class="card mb-4 shadow-sm border-0" style="background: linear-gradient(135deg, #1e3c72, #2a5298); overflow: hidden; position: relative;">
        <!-- Subtle absolute glowing shapes behind text -->
        <div style="position: absolute; width: 150px; height: 150px; background: rgba(255, 255, 255, 0.15); border-radius: 50%; right: -20px; top: -50px; pointer-events: none; filter: blur(10px);"></div>
        <div style="position: absolute; width: 250px; height: 250px; background: rgba(255, 255, 255, 0.08); border-radius: 50%; right: -50px; top: -20px; pointer-events: none; filter: blur(15px);"></div>
        
        <div class="card-body py-4 px-4 d-flex align-items-center justify-content-between">
            <div>
                <h4 class="text-white mb-2 fw-bold" style="letter-spacing: 0.5px;">Data Alumni</h4>
                <div class="d-flex align-items-center text-white-50 small">
                    <i class="bx bx-home-alt me-1"></i>
                    <span>Master Data</span>
                    <span class="mx-2">/</span>
                    <span class="text-white fw-semibold">Data Alumni</span>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="<?php echo base_url() ?>master/exportdatalumni" class="btn btn-success">
                    <i class="bx bx-download me-1"></i> Download Excel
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

    <div class="card">
        <div class="card-header border-bottom">
            <h5 class="card-title mb-0">Database Alumni</h5>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th>Biodata Alumni</th>
                        <th>Pekerjaan / Karir</th>
                        <th>Studi Lanjut</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    <?php $no = 1; foreach($dataalumni as $res){ ?>
                    <tr>
                        <td class="text-center"><?php echo $no++ ?></td>
                        <td>
                            <div class="d-flex justify-content-start align-items-center">
                                <div class="avatar-wrapper me-3">
                                    <div class="avatar avatar-sm">
                                        <img src="<?php echo base_url() ?>resources/images/pengguna/nophoto.jpg" alt="Avatar" class="rounded-circle">
                                    </div>
                                </div>
                                <div class="d-flex flex-column">
                                    <span class="fw-bold text-dark"><?php echo $res->nama_alumni ?></span>
                                    <small class="text-muted">
                                        <span class="text-success"><?php echo $res->thn_masuk ?></span> - 
                                        <span class="text-danger"><?php echo $res->thn_lulus ?></span>
                                    </small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <?php if($res->pekerjaan): ?>
                            <div class="d-flex flex-column">
                                <span class="fw-semibold small text-primary"><?php echo $res->namaperusahaan ?></span>
                                <small class="text-muted"><?php echo $res->pekerjaan ?> (<?php echo $res->ikatankerja ?>)</small>
                                <small class="text-dark">Rp. <?php echo number_format($res->penghasilan) ?></small>
                            </div>
                            <?php else: ?>
                            <span class="badge bg-label-secondary">Belum Bekerja</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($res->perguruantinggi): ?>
                            <div class="d-flex flex-column">
                                <span class="fw-semibold small text-info"><?php echo $res->perguruantinggi ?></span>
                                <small class="text-muted"><?php echo $res->programstudi ?></small>
                            </div>
                            <?php else: ?>
                            <span class="badge bg-label-secondary">Tidak Kuliah</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <a href="<?php echo base_url() ?>master/hapusalumni/<?php echo $res->id_alumni ?>" class="btn btn-sm btn-icon btn-label-danger tombol-hapus" title="Hapus Data">
                                <i class="bx bx-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
