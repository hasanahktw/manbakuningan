<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Beautiful Premium Page Header Card -->
    <div class="card mb-4 shadow-sm border-0" style="background: linear-gradient(135deg, #1e3c72, #2a5298); overflow: hidden; position: relative;">
        <!-- Subtle absolute glowing shapes behind text -->
        <div style="position: absolute; width: 150px; height: 150px; background: rgba(255, 255, 255, 0.15); border-radius: 50%; right: -20px; top: -50px; pointer-events: none; filter: blur(10px);"></div>
        <div style="position: absolute; width: 250px; height: 250px; background: rgba(255, 255, 255, 0.08); border-radius: 50%; right: -50px; top: -20px; pointer-events: none; filter: blur(15px);"></div>
        
        <div class="card-body py-4 px-4 d-flex align-items-center justify-content-between">
            <div>
                <h4 class="text-white mb-2 fw-bold" style="letter-spacing: 0.5px;">Data Pengguna</h4>
                <div class="d-flex align-items-center text-white-50 small">
                    <i class="bx bx-home-alt me-1"></i>
                    <span>Kelembagaan</span>
                    <span class="mx-2">/</span>
                    <span class="text-white fw-semibold">Data Pengguna</span>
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
            <h5 class="mb-0">Daftar Pengguna Sistem</h5>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-tambah">
                <i class="bx bx-plus me-1"></i> Tambah Pengguna
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive text-nowrap">
                <table id="report-table" class="table table-hover">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th>Pengguna</th>
                            <th>Username</th>
                            <th class="text-center">Role</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        <?php $no = 1; foreach($datapengguna as $res){ ?>
                        <tr>
                            <td class="text-center"><?php echo $no++ ?></td>
                            <td>
                                <div class="d-flex justify-content-start align-items-center">
                                    <div class="avatar-wrapper">
                                        <div class="avatar me-2">
                                            <img src="<?php echo base_url() ?>resources/images/pengguna/default.png" alt="Avatar" class="rounded-circle">
                                        </div>
                                    </div>
                                    <div class="d-flex flex-column">
                                        <span class="fw-bold text-dark"><?php echo $res->nama_user ?></span>
                                        <small class="text-muted"><?php echo $res->email ?></small>
                                    </div>
                                </div>
                            </td>
                            <td><code>@<?php echo $res->username ?></code></td>
                            <td class="text-center">
                                <?php 
                                    $role_class = 'bg-label-secondary';
                                    if(strtolower($res->role) == 'admin') $role_class = 'bg-label-primary';
                                    elseif(strtolower($res->role) == 'bendahara') $role_class = 'bg-label-success';
                                    elseif(strtolower($res->role) == 'operator') $role_class = 'bg-label-info';
                                    elseif(in_array(strtolower($res->role), ['bk', 'sarpras'])) $role_class = 'bg-label-warning';
                                ?>
                                <span class="badge <?php echo $role_class ?> text-uppercase"><?php echo $res->role ?></span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <button class="btn btn-sm btn-icon btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modal-edit<?php echo $res->id_user ?>">
                                        <i class="bx bx-edit-alt"></i>
                                    </button>
                                    <a href="<?php echo base_url() ?>master/hapuspengguna/<?php echo $res->id_user ?>" class="btn btn-sm btn-icon btn-outline-danger" onclick="return confirm('Hapus pengguna ini?')">
                                        <i class="bx bx-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>

                        <!-- Modal Edit -->
                        <div class="modal fade" id="modal-edit<?php echo $res->id_user ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Data Pengguna</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="<?php echo base_url() ?>master/updatepengguna" method="POST">
                                        <div class="modal-body">
                                            <input type="hidden" name="id_user" value="<?php echo $res->id_user ?>" >
                                            <div class="row g-2">
                                                <div class="col-12 mb-3">
                                                    <label class="form-label">Nama Lengkap</label>
                                                    <input type="text" class="form-control" name="nama_user" value="<?php echo $res->nama_user ?>" required>
                                                </div>
                                            </div>
                                            <div class="row g-2">
                                                <div class="col mb-3">
                                                    <label class="form-label">Username</label>
                                                    <input type="text" class="form-control" name="username" value="<?php echo $res->username ?>" required>
                                                </div>
                                                <div class="col mb-3">
                                                    <label class="form-label">Role Akses</label>
                                                    <select class="form-select" name="role">
                                                        <option value="<?php echo $res->role ?>" selected><?php echo strtoupper($res->role) ?></option>
                                                        <option value="admin">ADMIN</option>
                                                        <option value="operator">OPERATOR</option>
                                                        <option value="bendahara">BENDAHARA</option>
                                                        <option value="bk">BAGIAN BK</option>
                                                        <option value="sarpras">BAGIAN SARPRAS</option>
                                                        <option value="resepsionis">RESEPSIONIS</option>
                                                        <option value="perpustakaan">PERPUSTAKAAN</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="row g-2">
                                                <div class="col mb-0">
                                                    <label class="form-label">Email</label>
                                                    <input type="email" class="form-control" name="email" value="<?php echo $res->email ?>">
                                                </div>
                                                <div class="col mb-0">
                                                    <label class="form-label">No. Telepon</label>
                                                    <input type="text" class="form-control" name="notelp" value="<?php echo $res->notelp ?>">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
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

<!-- Modal Tambah -->
<div class="modal fade" id="modal-tambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Pengguna Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo base_url() ?>index.php/master/simpanpengguna" method="post">
                <div class="modal-body">
                    <div class="row g-2">
                        <div class="col-12 mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" name="nama_user" placeholder="John Doe" required>
                        </div>
                    </div>
                    <div class="row g-2">
                        <div class="col mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" name="username" placeholder="johndoe" required>
                        </div>
                        <div class="col mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" name="password" placeholder="········" required>
                        </div>
                    </div>
                    <div class="row g-2">
                        <div class="col mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" placeholder="john@example.com">
                        </div>
                        <div class="col mb-3">
                            <label class="form-label">Role Akses</label>
                            <select class="form-select" name="role">
                                <option value="admin">ADMIN</option>
                                <option value="operator">OPERATOR</option>
                                <option value="bendahara">BENDAHARA</option>
                                <option value="bk">BAGIAN BK</option>
                                <option value="sarpras">BAGIAN SARPRAS</option>
                                <option value="resepsionis">RESEPSIONIS</option>
                                <option value="perpustakaan">PERPUSTAKAAN</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col mb-0">
                            <label class="form-label">No. Telepon</label>
                            <input type="text" class="form-control" name="notelp" placeholder="0812...">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Pengguna</button>
                </div>
            </form>
        </div>
    </div>
</div>
