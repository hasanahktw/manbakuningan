<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Beautiful Premium Page Header Card -->
    <div class="card mb-4 shadow-sm border-0" style="background: linear-gradient(135deg, #1e3c72, #2a5298); overflow: hidden; position: relative;">
        <!-- Subtle absolute glowing shapes behind text -->
        <div style="position: absolute; width: 150px; height: 150px; background: rgba(255, 255, 255, 0.15); border-radius: 50%; right: -20px; top: -50px; pointer-events: none; filter: blur(10px);"></div>
        <div style="position: absolute; width: 250px; height: 250px; background: rgba(255, 255, 255, 0.08); border-radius: 50%; right: -50px; top: -20px; pointer-events: none; filter: blur(15px);"></div>
        
        <div class="card-body py-4 px-4 d-flex align-items-center justify-content-between">
            <div>
                <h4 class="text-white mb-2 fw-bold" style="letter-spacing: 0.5px;">Data Tingkat</h4>
                <div class="d-flex align-items-center text-white-50 small">
                    <i class="bx bx-home-alt me-1"></i>
                    <span>Master Data</span>
                    <span class="mx-2">/</span>
                    <span class="text-white fw-semibold">Data Tingkat</span>
                </div>
            </div>
            <div class="d-none d-sm-block">
                <i class="bx bx-trending-up text-white opacity-50" style="font-size: 3.5rem;"></i>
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
            <h5 class="mb-0">Daftar Tingkat Kelas</h5>
            <div class="d-flex gap-2">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-tambah">
                    <i class="bx bx-plus me-1"></i> Tambah Tingkat
                </button>
                <a href="<?php echo base_url() ?>master/hapussemuatingkat" class="btn btn-outline-danger" onclick="return confirm('Hapus SEMUA data tingkat?')">
                    <i class="bx bx-trash me-1"></i> Kosongkan
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive text-nowrap">
                <table id="report-table" class="table table-hover">
                    <thead>
                        <tr>
                            <th class="text-center" width="10%">No</th>
                            <th class="text-center">Nama Tingkat</th>
                            <th class="text-center" width="20%">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        <?php $no = 1; foreach($datatingkat as $res){ ?>
                        <tr>
                            <td class="text-center"><?php echo $no++ ?></td>
                            <td class="text-center">
                                <span class="badge bg-label-primary px-3 py-2 fs-6 fw-bold"><?php echo $res->nama_tingkat ?></span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <button class="btn btn-sm btn-icon btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modal-edit<?php echo $res->id_tingkat ?>">
                                        <i class="bx bx-edit-alt"></i>
                                    </button>
                                    <a href="<?php echo base_url() ?>master/hapustingkat/<?php echo $res->id_tingkat ?>" class="btn btn-sm btn-icon btn-outline-danger" onclick="return confirm('Hapus tingkat ini?')">
                                        <i class="bx bx-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>

                        <!-- Modal Edit Tingkat -->
                        <div class="modal fade" id="modal-edit<?php echo $res->id_tingkat ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
                                <div class="modal-content">
                                    <div class="modal-header border-bottom">
                                        <h5 class="modal-title">Edit Data Tingkat</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="<?php echo base_url() ?>master/updatingtingkat_save" method="POST">
                                        <div class="modal-body">
                                            <input type="hidden" name="id_tingkat" value="<?php echo $res->id_tingkat ?>" >
                                            <div class="mb-3">
                                                <label class="form-label">Nama Tingkat</label>
                                                <input type="text" class="form-control text-uppercase px-3 py-2 text-center fs-5 fw-bold" name="nama_tingkat" value="<?php echo $res->nama_tingkat ?>" required>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary">Update</button>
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

<!-- Modal Tambah Tingkat -->
<div class="modal fade" id="modal-tambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header border-bottom">
                <h5 class="modal-title">Tambah Tingkat Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo base_url() ?>master/simpantingkat" method="post">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Tingkat</label>
                        <input type="text" class="form-control text-uppercase px-3 py-2 text-center fs-5 fw-bold" name="nama_tingkat" placeholder="X" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
