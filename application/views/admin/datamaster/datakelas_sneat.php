<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Beautiful Premium Page Header Card -->
    <div class="card mb-4 shadow-sm border-0" style="background: linear-gradient(135deg, #1e3c72, #2a5298); overflow: hidden; position: relative;">
        <!-- Subtle absolute glowing shapes behind text -->
        <div style="position: absolute; width: 150px; height: 150px; background: rgba(255, 255, 255, 0.15); border-radius: 50%; right: -20px; top: -50px; pointer-events: none; filter: blur(10px);"></div>
        <div style="position: absolute; width: 250px; height: 250px; background: rgba(255, 255, 255, 0.08); border-radius: 50%; right: -50px; top: -20px; pointer-events: none; filter: blur(15px);"></div>
        
        <div class="card-body py-4 px-4 d-flex align-items-center justify-content-between">
            <div>
                <h4 class="text-white mb-2 fw-bold" style="letter-spacing: 0.5px;">Data Kelas</h4>
                <div class="d-flex align-items-center text-white-50 small">
                    <i class="bx bx-home-alt me-1"></i>
                    <span>Master Data</span>
                    <span class="mx-2">/</span>
                    <span class="text-white fw-semibold">Data Kelas</span>
                </div>
            </div>
            <div class="d-none d-sm-block">
                <i class="bx bx-door-open text-white opacity-50" style="font-size: 3.5rem;"></i>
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
            <h5 class="mb-0">Daftar Kelas</h5>
            <div class="d-flex gap-2">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-tambah">
                    <i class="bx bx-plus me-1"></i> Tambah Kelas
                </button>
                <a href="<?php echo base_url() ?>master/hapussemuakelas" class="btn btn-outline-danger" onclick="return confirm('Hapus SEMUA data kelas?')">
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
                            <th>Nama Kelas</th>
                            <th class="text-center">Tingkat</th>
                            <th>Kode Kelas</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        <?php $no = 1; foreach($datakelas as $res){ ?>
                        <tr>
                            <td class="text-center"><?php echo $no++ ?></td>
                            <td>
                                <div class="d-flex justify-content-start align-items-center">
                                    <div class="avatar-wrapper">
                                        <div class="avatar me-2 bg-label-secondary p-1">
                                            <i class="bx bx-door-open fs-3 text-primary"></i>
                                        </div>
                                    </div>
                                    <span class="fw-bold text-dark"><?php echo $res->nama_kelas ?></span>
                                </div>
                            </td>
                            <td class="text-center">
                                <?php 
                                    $tingkat_color = 'bg-label-primary';
                                    if(strpos($res->tingkat_kelas, '10') !== false || strpos($res->tingkat_kelas, 'X') !== false) $tingkat_color = 'bg-label-info';
                                    elseif(strpos($res->tingkat_kelas, '11') !== false || strpos($res->tingkat_kelas, 'XI') !== false) $tingkat_color = 'bg-label-warning';
                                    elseif(strpos($res->tingkat_kelas, '12') !== false || strpos($res->tingkat_kelas, 'XII') !== false) $tingkat_color = 'bg-label-success';
                                ?>
                                <span class="badge <?php echo $tingkat_color ?>"><?php echo $res->tingkat_kelas ?></span>
                            </td>
                            <td><small class="text-muted"><?php echo $res->kode_kelas ?></small></td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <button class="btn btn-sm btn-icon btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modal-edit<?php echo $res->id_kelas ?>">
                                        <i class="bx bx-edit-alt"></i>
                                    </button>
                                    <a href="<?php echo base_url() ?>master/hapuskelas/<?php echo $res->id_kelas ?>" class="btn btn-sm btn-icon btn-outline-danger" onclick="return confirm('Hapus kelas ini?')">
                                        <i class="bx bx-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>

                        <!-- Modal Edit Kelas -->
                        <div class="modal fade" id="modal-edit<?php echo $res->id_kelas ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                                <div class="modal-content">
                                    <div class="modal-header border-bottom">
                                        <h5 class="modal-title">Edit Data Kelas</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="<?php echo base_url() ?>master/updatekelas" method="POST">
                                        <div class="modal-body">
                                            <input type="hidden" name="id_kelas" value="<?php echo $res->id_kelas ?>" >
                                            <div class="row g-2">
                                                <div class="col mb-3">
                                                    <label class="form-label">Nama Kelas</label>
                                                    <input type="text" class="form-control text-uppercase" name="nama_kelas" value="<?php echo $res->nama_kelas ?>" required>
                                                </div>
                                                <div class="col mb-3">
                                                    <label class="form-label">Tingkat Kelas</label>
                                                    <select class="form-select" name="tingkat_kelas">
                                                        <option value="<?php echo $res->tingkat_kelas ?>" selected><?php echo $res->tingkat_kelas ?></option>
                                                        <?php foreach ($datatingkat as $key): ?>
                                                        <option value="<?php echo $key->nama_tingkat?>"><?php echo $key->nama_tingkat ?></option>
                                                        <?php endforeach ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary">Update Kelas</button>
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

<!-- Modal Tambah Kelas -->
<div class="modal fade" id="modal-tambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header border-bottom">
                <h5 class="modal-title">Tambah Kelas Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo base_url() ?>master/simpankelas" method="post">
                <div class="modal-body">
                    <input type="hidden" name="kode_kelas" value="<?php echo date('YmdHis').rand(11,99); ?>">
                    <div class="row g-2">
                        <div class="col mb-3">
                            <label class="form-label">Nama Kelas</label>
                            <input type="text" class="form-control text-uppercase" name="nama_kelas" placeholder="CONTOH: XII-RPL-1" required>
                        </div>
                        <div class="col mb-3">
                            <label class="form-label">Tingkat Kelas</label>
                            <select class="form-select" name="tingkat_kelas">
                                <?php foreach ($datatingkat as $key): ?>
                                <option value="<?php echo $key->nama_tingkat?>"><?php echo $key->nama_tingkat ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Kelas</button>
                </div>
            </form>
        </div>
    </div>
</div>
