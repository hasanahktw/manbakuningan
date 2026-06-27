<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Beautiful Premium Page Header Card -->
    <div class="card mb-4 shadow-sm border-0" style="background: linear-gradient(135deg, #1e3c72, #2a5298); overflow: hidden; position: relative;">
        <!-- Subtle absolute glowing shapes behind text -->
        <div style="position: absolute; width: 150px; height: 150px; background: rgba(255, 255, 255, 0.15); border-radius: 50%; right: -20px; top: -50px; pointer-events: none; filter: blur(10px);"></div>
        <div style="position: absolute; width: 250px; height: 250px; background: rgba(255, 255, 255, 0.08); border-radius: 50%; right: -50px; top: -20px; pointer-events: none; filter: blur(15px);"></div>
        
        <div class="card-body py-4 px-4 d-flex align-items-center justify-content-between">
            <div>
                <h4 class="text-white mb-2 fw-bold" style="letter-spacing: 0.5px;">Jalur PPDB</h4>
                <div class="d-flex align-items-center text-white-50 small">
                    <i class="bx bx-home-alt me-1"></i>
                    <span>PPDB</span>
                    <span class="mx-2">/</span>
                    <span class="text-white fw-semibold">Jalur Pendaftaran</span>
                </div>
            </div>
            <div class="d-none d-sm-block">
                <i class="bx bx-rocket text-white opacity-50" style="font-size: 3.5rem;"></i>
            </div>
        </div>
    </div>

    <?php if($this->session->flashdata('tambah_berhasil')){ ?>  
        <div class="alert alert-success alert-dismissible" role="alert">
            <?php echo $this->session->flashdata('tambah_berhasil'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php } ?>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Daftar Jalur Pendaftaran</h5>
            <!-- <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-tambah">
                <i class="bx bx-plus me-1"></i> Tambah Jalur
            </button> -->
        </div>
        <div class="card-body">
            <div class="table-responsive text-nowrap">
                <table id="report-table" class="table table-hover">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th>Nama Jalur</th>
                            <th class="text-center">Kode Jalur</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        <?php $no = 1; foreach($datajalurppdb as $res){ ?>
                        <tr>
                            <td class="text-center"><?php echo $no++ ?></td>
                            <td><span class="fw-bold text-dark"><?php echo $res->nama_jalur ?></span></td>
                            <td class="text-center"><code><?php echo $res->kode_jalur ?></code></td>
                            <td class="text-center">
                                <?php if($res->status_jalur == 'on' || $res->status_jalur == 'AKTIF') { ?>
                                    <span class="badge bg-label-success">BUKA / AKTIF</span>
                                <?php } else { ?>
                                    <span class="badge bg-label-danger">TUTUP</span>
                                <?php } ?>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-icon btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modal-edit<?php echo $res->id_jalur ?>">
                                    <i class="bx bx-edit-alt"></i>
                                </button>
                            </td>
                        </tr>

                        <!-- Modal Edit Jalur -->
                        <div class="modal fade" id="modal-edit<?php echo $res->id_jalur ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                                <div class="modal-content">
                                    <div class="modal-header border-bottom">
                                        <h5 class="modal-title">Edit Jalur Pendaftaran</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="<?php echo base_url() ?>master/updatejalurppdb" method="POST">
                                        <div class="modal-body">
                                            <input type="hidden" name="id_jalur" value="<?php echo $res->id_jalur ?>" >
                                            <div class="mb-3">
                                                <label class="form-label">Nama Jalur</label>
                                                <input type="text" class="form-control text-uppercase" name="nama_jalur" value="<?php echo $res->nama_jalur ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Kode Jalur (Tanpa Spasi)</label>
                                                <input type="text" class="form-control text-uppercase" name="kode_jalur" value="<?php echo $res->kode_jalur ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <div class="form-check form-switch mb-2">
                                                    <input class="form-check-input" type="checkbox" name="status_jalur" id="switch<?php echo $res->id_jalur ?>" <?php echo ($res->status_jalur == 'on') ? 'checked' : '' ?>>
                                                    <label class="form-check-label" for="switch<?php echo $res->id_jalur ?>">Status Pendaftaran (Buka/Tutup)</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary">Update Jalur</button>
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

<!-- Modal Tambah Jalur -->
<div class="modal fade" id="modal-tambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header border-bottom">
                <h5 class="modal-title">Tambah Jalur Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo base_url() ?>master/simpanjalurppdb" method="post">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Jalur</label>
                        <input type="text" class="form-control text-uppercase" name="nama_jalur" placeholder="JALUR REGULER" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kode Jalur</label>
                        <input type="text" class="form-control text-uppercase" name="kode_jalur" placeholder="REGULER" required>
                    </div>
                    <input type="hidden" name="status_jalur" value="on">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Jalur</button>
                </div>
            </form>
        </div>
    </div>
</div>
