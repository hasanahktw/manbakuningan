<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Beautiful Premium Page Header Card -->
    <div class="card mb-4 shadow-sm border-0" style="background: linear-gradient(135deg, #1e3c72, #2a5298); overflow: hidden; position: relative;">
        <!-- Subtle absolute glowing shapes behind text -->
        <div style="position: absolute; width: 150px; height: 150px; background: rgba(255, 255, 255, 0.15); border-radius: 50%; right: -20px; top: -50px; pointer-events: none; filter: blur(10px);"></div>
        <div style="position: absolute; width: 250px; height: 250px; background: rgba(255, 255, 255, 0.08); border-radius: 50%; right: -50px; top: -20px; pointer-events: none; filter: blur(15px);"></div>
        
        <div class="card-body py-4 px-4 d-flex align-items-center justify-content-between">
            <div>
                <h4 class="text-white mb-2 fw-bold" style="letter-spacing: 0.5px;">Data Guru</h4>
                <div class="d-flex align-items-center text-white-50 small">
                    <i class="bx bx-home-alt me-1"></i>
                    <span>Master Data</span>
                    <span class="mx-2">/</span>
                    <span class="text-white fw-semibold">Data Guru</span>
                </div>
            </div>
            <div class="d-none d-sm-block">
                <i class="bx bx-user text-white opacity-50" style="font-size: 3.5rem;"></i>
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
            <h5 class="mb-0">Daftar Tenaga Pendidik</h5>
            <div class="d-flex gap-2">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-tambah">
                    <i class="bx bx-plus me-1"></i> Tambah Guru
                </button>
                <div class="btn-group">
                    <button type="button" class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bx bx-cog me-1"></i> Aksi
                    </button>
                    <ul class="dropdown-menu text-nowrap">
                        <li><a class="dropdown-item" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#modal-import"><i class="bx bx-upload me-2"></i>Import Guru</a></li>
                        <li><a class="dropdown-item" href="<?php echo base_url() ?>master/download_templateguru"><i class="bx bx-file me-2"></i>Download Template</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="<?php echo base_url() ?>master/hapussemuaguru" onclick="return confirm('Hapus SEMUA data guru?')"><i class="bx bx-trash me-2"></i>Kosongkan Guru</a></li>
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
                            <th>Nama Guru</th>
                            <th>Status & Golongan</th>
                            <th class="text-center">Mapel</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        <?php $no = 1; foreach($dataguru as $res){ ?>
                        <tr>
                            <td class="text-center"><?php echo $no++ ?></td>
                            <td>
                                <div class="d-flex justify-content-start align-items-center">
                                    <div class="avatar-wrapper">
                                        <div class="avatar me-2 overflow-hidden shadow-sm">
                                            <img src="<?php echo base_url(); ?>upload/fotoguru/<?php echo $res->foto_guru; ?>" alt="Avatar" class="rounded-circle" onerror="this.src='<?php echo base_url() ?>resources/images/pengguna/default.png'">
                                        </div>
                                    </div>
                                    <div class="d-flex flex-column">
                                        <span class="fw-bold text-dark"><?php echo $res->nama_guru ?></span>
                                        <small class="text-muted">NIP. <?php echo $res->nip ?></small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex flex-column">
                                    <span class="badge bg-label-primary mb-1"><?php echo $res->status_guru ?></span>
                                    <small class="fw-bold text-muted ps-1">Gol. <?php echo $res->golongan ?></small>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-label-info"><?php echo $res->namamapel ?></span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <button class="btn btn-sm btn-icon btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modal-edit<?php echo $res->id_guru ?>">
                                        <i class="bx bx-edit-alt"></i>
                                    </button>
                                    <a href="<?php echo base_url() ?>master/hapusguru/<?php echo $res->id_guru ?>" class="btn btn-sm btn-icon btn-outline-danger" onclick="return confirm('Hapus guru ini?')">
                                        <i class="bx bx-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>

                        <!-- Modal Edit Guru -->
                        <div class="modal fade" id="modal-edit<?php echo $res->id_guru ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                                <div class="modal-content">
                                    <div class="modal-header border-bottom">
                                        <h5 class="modal-title">Edit Data Guru</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="<?php echo base_url() ?>master/updateguru" method="POST">
                                        <div class="modal-body">
                                            <input type="hidden" name="id_guru" value="<?php echo $res->id_guru ?>" >
                                            <div class="row g-2 mb-3">
                                                <div class="col">
                                                    <label class="form-label">Nama Lengkap</label>
                                                    <input type="text" class="form-control text-uppercase" name="nama_guru" value="<?php echo $res->nama_guru ?>" required>
                                                </div>
                                                <div class="col">
                                                    <label class="form-label">NIP</label>
                                                    <input type="text" class="form-control" name="nip" value="<?php echo $res->nip ?>">
                                                </div>
                                            </div>
                                            <div class="row g-2 mb-3">
                                                <div class="col">
                                                    <label class="form-label">Email</label>
                                                    <input type="email" class="form-control" name="email" value="<?php echo $res->email ?>">
                                                </div>
                                                <div class="col">
                                                    <label class="form-label">No. WA (Phone)</label>
                                                    <input type="text" class="form-control" name="notelp" value="<?php echo $res->notelp ?>">
                                                </div>
                                            </div>
                                            <div class="row g-2 mb-3">
                                                <div class="col">
                                                    <label class="form-label">Status Guru</label>
                                                    <select class="form-select" name="status_guru">
                                                        <option value="<?php echo $res->status_guru ?>" selected><?php echo $res->status_guru ?></option>
                                                        <option value="ASN">ASN</option>
                                                        <option value="HONORER">HONORER</option>
                                                        <option value="P3K">P3K</option>
                                                    </select>
                                                </div>
                                                <div class="col">
                                                    <label class="form-label">Pangkat/Golongan</label>
                                                    <select class="form-select" name="golongan">
                                                        <option value="<?php echo $res->golongan ?>" selected><?php echo $res->golongan ?></option>
                                                        <option value="II/a">II/a</option>
                                                        <option value="II/b">II/b</option>
                                                        <option value="II/c">II/c</option>
                                                        <option value="II/d">II/d</option>
                                                        <option value="III/a">III/a</option>
                                                        <option value="III/b">III/b</option>
                                                        <option value="III/c">III/c</option>
                                                        <option value="III/d">III/d</option>
                                                        <option value="IV/a">IV/a</option>
                                                        <option value="IV/b">IV/b</option>
                                                        <option value="IV/c">IV/c</option>
                                                        <option value="IV/d">IV/d</option>
                                                        <option value="IV/e">IV/e</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col mb-0">
                                                    <label class="form-label">Mengajar Mapel</label>
                                                    <input type="text" class="form-control text-uppercase" name="namamapel" value="<?php echo $res->namamapel ?>">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary">Update Data</button>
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

<!-- Modal Tambah Guru -->
<div class="modal fade" id="modal-tambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header border-bottom">
                <h5 class="modal-title">Tambah Guru Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo base_url() ?>master/simpanguru" method="post">
                <div class="modal-body">
                    <div class="row g-2 mb-3">
                        <div class="col">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" name="nama_guru" placeholder="NAMA LENGKAP" required>
                        </div>
                        <div class="col">
                            <label class="form-label">NIP</label>
                            <input type="text" class="form-control" name="nip" placeholder="NIP" required>
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" placeholder="email@sekolah.sch.id">
                        </div>
                        <div class="col">
                            <label class="form-label">No. WA</label>
                            <input type="text" class="form-control" name="notelp" placeholder="08...">
                        </div>
                    </div>
                    <div class="row g-2">
                        <div class="col">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status_guru">
                                <option value="ASN">ASN</option>
                                <option value="HONORER">HONORER</option>
                                <option value="P3K">P3K</option>
                            </select>
                        </div>
                        <div class="col">
                            <label class="form-label">Golongan</label>
                            <select class="form-select" name="golongan">
                                <option value="-">Tidak Memiliki</option>
                                <option value="II/a">II/a</option>
                                <option value="II/b">II/b</option>
                                <option value="III/a">III/a</option>
                                <option value="III/b">III/b</option>
                                <option value="IV/a">IV/a</option>
                            </select>
                        </div>
                    </div>
                    <input type="hidden" name="role" value="guru">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Guru</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Import Guru -->
<div class="modal fade" id="modal-import" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Import Data Guru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?php echo base_url() ?>import/uploadguru" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">File Excel Template Guru</label>
                        <input type="file" name="userfile" class="form-control" required>
                    </div>
                    <div class="alert alert-info small mb-0">
                        Pastikan format kolom sesuai dengan template yang dapat diunduh di menu Aksi.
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
