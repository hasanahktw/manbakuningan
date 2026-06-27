<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold py-3 mb-0"><span class="text-muted fw-light">Master Data /</span> Jenis Pembayaran</h4>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-tambahjenispembayaran">
            <i class="bx bx-plus me-1"></i> Tambah Jenis Pembayaran
        </button>
    </div>

    <?php if($this->session->flashdata('hapus_berhasil')): ?>
    <div class="alert alert-danger alert-dismissible" role="alert">
        <?php echo $this->session->flashdata('hapus_berhasil'); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <?php if($this->session->flashdata('tambah_berhasil')): ?>
    <div class="alert alert-success alert-dismissible" role="alert">
        <?php echo $this->session->flashdata('tambah_berhasil'); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header border-bottom">
            <h5 class="card-title mb-0">Daftar Biaya Pendidikan</h5>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th>Jenis Pembayaran</th>
                        <th>Tagihan</th>
                        <th class="text-center">Kode</th>
                        <th class="text-center">Tahun</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    <?php $no = 1; foreach($datajenispembayaran as $res){ ?>
                    <tr>
                        <td class="text-center"><?php echo $no++ ?></td>
                        <td>
                            <span class="fw-bold"><?php echo $res->nama_jenispembayaran ?></span>
                        </td>
                        <td>
                            <span class="badge bg-label-success">Rp. <?php echo number_format($res->biaya_jenispembayaran) ?></span>
                        </td>
                        <td class="text-center"><code class="text-primary"><?php echo $res->kode_jenispembayaran ?></code></td>
                        <td class="text-center"><?php echo $res->tahun_jenispembayaran ?></td>
                        <td class="text-center">
                            <div class="dropdown">
                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                    <i class="bx bx-dots-vertical-rounded"></i>
                                </button>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#modal-editjenispembayaran<?php echo $res->id_sppjenispembayaran ?>">
                                        <i class="bx bx-edit-alt me-1"></i> Edit
                                    </a>
                                    <a class="dropdown-item" href="<?php echo base_url() ?>bendahara/dashboard/templatesiswaspp/<?php echo $res->id_sppjenispembayaran ?>/<?php echo $res->id_role ?>">
                                        <i class="bx bx-download me-1"></i> Download Template
                                    </a>
                                    <a class="dropdown-item" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#modal-import">
                                        <i class="bx bx-upload me-1"></i> Import Siswa
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item text-danger tombol-hapus" href="<?php echo base_url() ?>bendahara/dashboard/hapusjenispembayaran/<?php echo $res->id_sppjenispembayaran ?>">
                                        <i class="bx bx-trash me-1"></i> Hapus
                                    </a>
                                </div>
                            </div>
                        </td>
                    </tr>

                    <!-- Modal Edit -->
                    <div class="modal fade" id="modal-editjenispembayaran<?php echo $res->id_sppjenispembayaran ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Jenis Pembayaran</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form action="<?php echo base_url() ?>bendahara/dashboard/updatejenispembayaran" method="POST">
                                    <div class="modal-body">
                                        <div class="row g-2">
                                            <div class="col mb-3">
                                                <label class="form-label">Nama Pembayaran</label>
                                                <input type="text" class="form-control" name="nama_jenispembayaran" value="<?php echo $res->nama_jenispembayaran ?>" oninput="this.value = this.value.toUpperCase()" required />
                                                <input type="hidden" name="id_sppjenispembayaran" value="<?php echo $res->id_sppjenispembayaran ?>" />
                                            </div>
                                        </div>
                                        <div class="row g-2">
                                            <div class="col mb-0">
                                                <label class="form-label">Besar Tagihan</label>
                                                <div class="input-group input-group-merge">
                                                    <span class="input-group-text">Rp</span>
                                                    <input type="number" class="form-control" name="biaya_jenispembayaran" value="<?php echo $res->biaya_jenispembayaran ?>" required />
                                                </div>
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

<!-- Modal Tambah -->
<div class="modal fade" id="modal-tambahjenispembayaran" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Jenis Pembayaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo base_url() ?>bendahara/dashboard/simpanjenispembayaran" method="POST">
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col">
                            <label class="form-label">Jenis Pembayaran</label>
                            <input type="text" class="form-control" name="nama_jenispembayaran" placeholder="Contoh: SPP BULANAN" oninput="this.value = this.value.toUpperCase()" required />
                            <input type="hidden" name="id_role" value="pengguna" />
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col">
                            <label class="form-label">Total Tagihan</label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" name="biaya_jenispembayaran" placeholder="0" required />
                            </div>
                        </div>
                        <div class="col">
                            <label class="form-label">Tahun Ajaran</label>
                            <input type="number" class="form-control" name="tahun_jenispembayaran" placeholder="2024" required />
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <label class="form-label">Kode Transaksi</label>
                            <input type="text" class="form-control bg-light" name="kode_jenispembayaran" value="<?= $kode_pembayaran; ?>" readonly />
                        </div>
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

<!-- Modal Import -->
<div class="modal fade" id="modal-import" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-label-info">
                <h5 class="modal-title">Import Data Pendaftar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?php echo base_url() ?>bendahara/dashboard/uploadjenispembayaransiswa" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <i class='bx bx-cloud-upload bx-lg text-info mb-2'></i>
                        <p class="small text-muted">Gunakan file Excel (.xlsx) yang sudah diunduh dari template sistem.</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih File Master</label>
                        <input type="file" name="userfile" class="form-control" required />
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info">Mulai Import</button>
                </div>
            </form>
        </div>
    </div>
</div>