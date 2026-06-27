<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Beautiful Premium Page Header Card -->
    <div class="card mb-4 shadow-sm border-0" style="background: linear-gradient(135deg, #1e3c72, #2a5298); overflow: hidden; position: relative;">
        <!-- Subtle absolute glowing shapes behind text -->
        <div style="position: absolute; width: 150px; height: 150px; background: rgba(255, 255, 255, 0.15); border-radius: 50%; right: -20px; top: -50px; pointer-events: none; filter: blur(10px);"></div>
        <div style="position: absolute; width: 250px; height: 250px; background: rgba(255, 255, 255, 0.08); border-radius: 50%; right: -50px; top: -20px; pointer-events: none; filter: blur(15px);"></div>
        
        <div class="card-body py-4 px-4 d-flex align-items-center justify-content-between">
            <div>
                <h4 class="text-white mb-2 fw-bold" style="letter-spacing: 0.5px;">Data Wali Kelas</h4>
                <div class="d-flex align-items-center text-white-50 small">
                    <i class="bx bx-home-alt me-1"></i>
                    <span>Master Data</span>
                    <span class="mx-2">/</span>
                    <span class="text-white fw-semibold">Data Wali Kelas</span>
                </div>
            </div>
            <div class="d-none d-sm-block">
                <i class="bx bx-user-check text-white opacity-50" style="font-size: 3.5rem;"></i>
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
            <h5 class="mb-0">Daftar Wali Kelas</h5>
            <div class="d-flex gap-2">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-tambah">
                    <i class="bx bx-plus me-1"></i> Tambah Wali Kelas
                </button>
                <a href="<?php echo base_url() ?>master/hapussemuawalikelas" class="btn btn-outline-danger" onclick="return confirm('Hapus SEMUA data walikelas?')">
                    <i class="bx bx-trash me-1"></i> Kosongkan
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive text-nowrap">
                <table id="report-table" class="table table-hover">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th>Nama Guru / Wali Kelas</th>
                            <th class="text-center">Username</th>
                            <th class="text-center">Password</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        <?php $no = 1; foreach($datawalikelas as $res){ ?>
                        <tr>
                            <td class="text-center"><?php echo $no++ ?></td>
                            <td>
                                <div class="d-flex justify-content-start align-items-center">
                                    <div class="avatar-wrapper">
                                        <div class="avatar me-2 bg-label-success p-1">
                                            <i class="bx bx-user-check fs-3"></i>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-column">
                                        <span class="fw-bold text-dark"><?php echo $res->nama_guru ?></span>
                                        <small class="text-primary fw-bold">Wali Kelas: <?php echo $res->kelas ?></small>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center"><code class="fs-6"><?php echo $res->userwali ?></code></td>
                            <td class="text-center"><span class="text-muted"><?php echo $res->passwali ?></span></td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <button class="btn btn-sm btn-icon btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modal-edit<?php echo $res->id_walikelas ?>">
                                        <i class="bx bx-edit-alt"></i>
                                    </button>
                                    <a href="<?php echo base_url() ?>master/hapuswalikelas/<?php echo $res->id_walikelas ?>" class="btn btn-sm btn-icon btn-outline-danger" onclick="return confirm('Hapus wali kelas ini?')">
                                        <i class="bx bx-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>

                        <!-- Modal Edit Wali Kelas -->
                        <div class="modal fade" id="modal-edit<?php echo $res->id_walikelas ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                                <div class="modal-content">
                                    <div class="modal-header border-bottom">
                                        <h5 class="modal-title">Edit Akses Wali Kelas</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="<?php echo base_url() ?>master/updatewalikelas" method="POST">
                                        <div class="modal-body">
                                            <input type="hidden" name="id_walikelas" value="<?php echo $res->id_walikelas ?>" >
                                            <div class="row g-2 mb-3">
                                                <div class="col">
                                                    <label class="form-label">Username</label>
                                                    <input type="text" class="form-control" name="userwali" value="<?php echo $res->userwali ?>" required>
                                                </div>
                                                <div class="col">
                                                    <label class="form-label">Password</label>
                                                    <input type="text" class="form-control" name="passwali" value="<?php echo $res->passwali ?>" required>
                                                </div>
                                            </div>
                                            <div class="mb-0">
                                                <label class="form-label">Pindah ke Kelas</label>
                                                <select class="form-select" name="kelas">
                                                    <option value="<?php echo $res->kelas ?>" selected>Tetap di <?php echo $res->kelas ?></option>
                                                    <?php foreach ($datakelas as $key): ?>
                                                    <option value="<?php echo $key->nama_kelas?>"><?php echo $key->nama_kelas ?></option>
                                                    <?php endforeach ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary">Update Akses</button>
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

<!-- Modal Tambah Wali Kelas -->
<div class="modal fade" id="modal-tambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header border-bottom">
                <h5 class="modal-title">Tambah Wali Kelas Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo base_url() ?>master/simpanwalikelas" method="post">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Pilih Guru</label>
                        <select class="form-select" name="nama_walikelas" required>
                            <option value="">-- Pilih Guru --</option>
                            <?php foreach ($dataguru as $key): ?>
                            <option value="<?php echo $key->nip?>"><?php echo $key->nama_guru ?></option>
                            <?php endforeach ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tugas Sebagai Wali Kelas</label>
                        <select class="form-select" name="kelas" required>
                            <option value="">-- Pilih Kelas --</option>
                            <?php foreach ($datakelas as $key): ?>
                            <option value="<?php echo $key->nama_kelas?>"><?php echo $key->nama_kelas ?></option>
                            <?php endforeach ?>
                        </select>
                    </div>
                    <div class="row g-2">
                        <div class="col">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" name="userwali" placeholder="Wali123" required>
                        </div>
                        <div class="col">
                            <label class="form-label">Password</label>
                            <input type="text" class="form-control" name="passwali" placeholder="Pass123" required>
                        </div>
                    </div>
                    <input type="hidden" name="role" value="walikelas">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
