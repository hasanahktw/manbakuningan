<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Beautiful Premium Page Header Card -->
    <div class="card mb-4 shadow-sm border-0" style="background: linear-gradient(135deg, #1e3c72, #2a5298); overflow: hidden; position: relative;">
        <!-- Subtle absolute glowing shapes behind text -->
        <div style="position: absolute; width: 150px; height: 150px; background: rgba(255, 255, 255, 0.15); border-radius: 50%; right: -20px; top: -50px; pointer-events: none; filter: blur(10px);"></div>
        <div style="position: absolute; width: 250px; height: 250px; background: rgba(255, 255, 255, 0.08); border-radius: 50%; right: -50px; top: -20px; pointer-events: none; filter: blur(15px);"></div>
        
        <div class="card-body py-4 px-4 d-flex align-items-center justify-content-between">
            <div>
                <h4 class="text-white mb-2 fw-bold" style="letter-spacing: 0.5px;">Data Siswa</h4>
                <div class="d-flex align-items-center text-white-50 small">
                    <i class="bx bx-home-alt me-1"></i>
                    <span>Master Data</span>
                    <span class="mx-2">/</span>
                    <span class="text-white fw-semibold">Data Siswa</span>
                </div>
            </div>
            <div class="d-none d-sm-block">
                <i class="bx bx-group text-white opacity-50" style="font-size: 3.5rem;"></i>
            </div>
        </div>
    </div>

    <?php if($this->session->flashdata('hapus_berhasil')){ ?>  
        <div class="alert alert-danger alert-dismissible" role="alert">
            <?php echo $this->session->flashdata('hapus_berhasil'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php } ?>

    <?php if($this->session->flashdata('import_berhasil')){ ?>  
        <div class="alert alert-primary alert-dismissible" role="alert">
            <strong>Proses Selesai!</strong> <?php echo $this->session->flashdata('import_berhasil'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php } ?>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Daftar Seluruh Siswa</h5>
            <div class="d-flex gap-2">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-import">
                    <i class="bx bx-upload me-1"></i> Import
                </button>
                <div class="btn-group">
                    <button type="button" class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bx bx-export me-1"></i> Aksi
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?php echo base_url() ?>master/export"><i class="bx bx-download me-2"></i>Export Excel</a></li>
                        <li><a class="dropdown-item" href="<?php echo base_url() ?>master/download_templatesiswa"><i class="bx bx-file me-2"></i>Template Import</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="<?php echo base_url() ?>master/hapussemuasiswa" onclick="return confirm('Apakah Anda yakin ingin menghapus SEMUA data siswa?')"><i class="bx bx-trash me-2"></i>Kosongkan Database</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive text-nowrap">
                <table id="report-table" class="table table-hover">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th>Identitas Siswa</th>
                            <th class="text-center">Kelas</th>
                            <th class="text-center">L/P</th>
                            <th>Tempat, Tgl Lahir</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        <?php $no = 1; foreach($datasiswa as $res){ ?>
                        <tr>
                            <td class="text-center"><?php echo $no++ ?></td>
                            <td>
                                <div class="d-flex justify-content-start align-items-center">
                                    <div class="avatar-wrapper">
                                        <div class="avatar me-2">
                                            <img src="<?php echo base_url() ?>resources/images/pengguna/nophoto.jpg" alt="Avatar" class="rounded-circle">
                                        </div>
                                    </div>
                                    <div class="d-flex flex-column">
                                        <span class="fw-bold text-dark"><?php echo $res->nama_lengkap ?></span>
                                        <small class="text-muted">NIK: <?php echo $res->nik ?></small>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-label-primary"><?php echo $res->nama_kelas ?></span>
                            </td>
                            <td class="text-center">
                                <?php if($res->jeniskelamin == 'Laki-laki' || $res->jeniskelamin == 'L') { ?>
                                    <span class="text-info"><i class="bx bx-male-sign"></i></span>
                                <?php } else { ?>
                                    <span class="text-danger"><i class="bx bx-female-sign"></i></span>
                                <?php } ?>
                            </td>
                            <td>
                                <small><?php echo $res->tempatlahir ?>,<br><?php echo $res->tanggallahir ?></small>
                            </td>
                            <td class="text-center">
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="<?php echo base_url() ?>master/editsiswa/<?php echo $res->id_pendaftar ?>"><i class="bx bx-edit-alt me-1"></i> Edit</a>
                                        <a class="dropdown-item text-danger" href="<?php echo base_url() ?>index.php/master/hapussiswa/<?php echo $res->id_pendaftar ?>" onclick="return confirm('Hapus siswa ini?')"><i class="bx bx-trash me-1"></i> Delete</a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Import -->
<div class="modal fade" id="modal-import" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalCenterTitle">Import Data Siswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?php echo base_url() ?>import/upload" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="row">
                        <div class="col mb-3">
                            <label for="nameWithTitle" class="form-label">File Excel (Template-Siswa.xls)</label>
                            <input type="file" name="userfile" id="nameWithTitle" class="form-control" placeholder="Pilih file excel" required />
                        </div>
                    </div>
                    <div class="alert alert-warning d-flex" role="alert">
                        <span class="badge badge-center rounded-pill bg-warning me-3"><i class="bx bx-info-circle"></i></span>
                        <div class="d-flex flex-column ps-1">
                            <h6 class="alert-heading d-flex align-items-center fw-bold mb-1">Catatan Penting</h6>
                            <span>Pastikan format kolom sesuai dengan template yang telah diunduh untuk menghindari kesalahan input.</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Mulai Import</button>
                </div>
            </form>
        </div>
    </div>
</div>
