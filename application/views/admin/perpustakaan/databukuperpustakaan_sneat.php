<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Beautiful Premium Page Header Card -->
    <div class="card mb-4 shadow-sm border-0" style="background: linear-gradient(135deg, #1e3c72, #2a5298); overflow: hidden; position: relative;">
        <!-- Subtle absolute glowing shapes behind text -->
        <div style="position: absolute; width: 150px; height: 150px; background: rgba(255, 255, 255, 0.15); border-radius: 50%; right: -20px; top: -50px; pointer-events: none; filter: blur(10px);"></div>
        <div style="position: absolute; width: 250px; height: 250px; background: rgba(255, 255, 255, 0.08); border-radius: 50%; right: -50px; top: -20px; pointer-events: none; filter: blur(15px);"></div>
        
        <div class="card-body py-4 px-4 d-flex align-items-center justify-content-between">
            <div>
                <h4 class="text-white mb-2 fw-bold" style="letter-spacing: 0.5px;">Koleksi Buku</h4>
                <div class="d-flex align-items-center text-white-50 small">
                    <i class="bx bx-home-alt me-1"></i>
                    <span>Perpustakaan</span>
                    <span class="mx-2">/</span>
                    <span class="text-white fw-semibold">Koleksi Buku</span>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-tambahbuku">
                    <i class="bx bx-plus me-1"></i> Tambah Koleksi
                </button>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header border-bottom">
            <h5 class="card-title mb-0">Daftar Buku Terdaftar</h5>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th>Informasi Buku</th>
                        <th>Pengarang</th>
                        <th>Penerbit</th>
                        <th class="text-center">Stok</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    <?php $no = 1; foreach($databukuperpustakaan as $res){ ?>
                    <tr>
                        <td class="text-center"><?php echo $no++ ?></td>
                        <td>
                            <div class="d-flex justify-content-start align-items-center">
                                <div class="avatar-wrapper me-3">
                                    <div class="avatar avatar-sm">
                                        <span class="avatar-initial rounded bg-label-primary"><i class="bx bx-book"></i></span>
                                    </div>
                                </div>
                                <div class="d-flex flex-column">
                                    <span class="fw-bold text-dark"><?php echo $res->judulbuku ?></span>
                                    <small class="text-muted">ISBN: <?php echo $res->isbn ?> | Terbit: <?php echo $res->tahunterbit ?></small>
                                </div>
                            </div>
                        </td>
                        <td><span class="text-muted"><?php echo $res->pengarang ?></span></td>
                        <td><span class="text-muted"><?php echo $res->penerbit ?></span></td>
                        <td class="text-center">
                            <span class="badge bg-label-info"><?php echo $res->jumlahbuku ?> Buku</span>
                            <br>
                            <small class="text-muted"><?php echo $res->jumlaheksemplar ?> Eks.</small>
                        </td>
                        <td class="text-center">
                            <div class="dropdown">
                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                    <i class="bx bx-dots-vertical-rounded"></i>
                                </button>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#modal-editbuku<?php echo $res->id_buku ?>">
                                        <i class="bx bx-edit-alt me-1"></i> Edit
                                    </a>
                                    <a class="dropdown-item text-danger tombol-hapus" href="<?php echo base_url() ?>master/hapusbukuperpustakaan/<?php echo $res->id_buku ?>">
                                        <i class="bx bx-trash me-1"></i> Hapus
                                    </a>
                                </div>
                            </div>
                        </td>
                    </tr>

                    <!-- Modal Edit -->
                    <div class="modal fade" id="modal-editbuku<?php echo $res->id_buku ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Data Buku</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form action="<?php echo base_url() ?>master/updatebukuperpustakaan" method="POST">
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">Judul Buku</label>
                                            <input type="text" class="form-control" name="judulbuku" value="<?php echo $res->judulbuku ?>" required />
                                            <input type="hidden" name="id_buku" value="<?php echo $res->id_buku ?>" />
                                        </div>
                                        <div class="row g-2 mb-3">
                                            <div class="col">
                                                <label class="form-label">ISBN</label>
                                                <input type="text" class="form-control" name="isbn" value="<?php echo $res->isbn ?>" />
                                            </div>
                                            <div class="col">
                                                <label class="form-label">Tahun Terbit</label>
                                                <input type="number" class="form-control" name="tahunterbit" value="<?php echo $res->tahunterbit ?>" />
                                            </div>
                                        </div>
                                        <div class="row g-2 mb-3">
                                            <div class="col">
                                                <label class="form-label">Pengarang</label>
                                                <input type="text" class="form-control" name="pengarang" value="<?php echo $res->pengarang ?>" />
                                            </div>
                                            <div class="col">
                                                <label class="form-label">Penerbit</label>
                                                <input type="text" class="form-control" name="penerbit" value="<?php echo $res->penerbit ?>" />
                                            </div>
                                        </div>
                                        <div class="row g-2">
                                            <div class="col">
                                                <label class="form-label">Jumlah Buku</label>
                                                <input type="number" class="form-control" name="jumlahbuku" value="<?php echo $res->jumlahbuku ?>" />
                                            </div>
                                            <div class="col">
                                                <label class="form-label">Ekslempar</label>
                                                <input type="number" class="form-control" name="jumlaheksemplar" value="<?php echo $res->jumlaheksemplar ?>" />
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

<!-- Modal Tambah (Placeholder/Simplified) -->
<div class="modal fade" id="modal-tambahbuku" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Koleksi Buku</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo base_url() ?>master/simpanbuku" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Judul Buku</label>
                        <input type="text" class="form-control" name="nama_buku" placeholder="Input judul lengkap..." required />
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col">
                            <label class="form-label">Kategori</label>
                            <select class="form-select" name="kategori">
                                <option value="Buku Umum">Buku Umum</option>
                                <option value="Buku PAI">Buku PAI</option>
                                <option value="Modul">Modul</option>
                            </select>
                        </div>
                        <div class="col">
                            <label class="form-label">Untuk Kelas</label>
                            <select class="form-select" name="kelas_buku">
                                <option value="Semua Kelas">Semua</option>
                                <?php foreach ($datakelas as $key): ?>
                                <option value="<?php echo $key->nama_kelas ?>"><?php echo $key->nama_kelas ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">File Buku (PDF)</label>
                        <input type="file" class="form-control" name="file_buku" />
                    </div>
                    <div class="mb-0">
                        <label class="form-label">Cover (PNG)</label>
                        <input type="file" class="form-control" name="foto_buku" />
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Koleksi</button>
                </div>
            </form>
        </div>
    </div>
</div>
