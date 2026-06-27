<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Beautiful Premium Page Header Card -->
    <div class="card mb-4 shadow-sm border-0" style="background: linear-gradient(135deg, #1e3c72, #2a5298); overflow: hidden; position: relative;">
        <!-- Subtle absolute glowing shapes behind text -->
        <div style="position: absolute; width: 150px; height: 150px; background: rgba(255, 255, 255, 0.15); border-radius: 50%; right: -20px; top: -50px; pointer-events: none; filter: blur(10px);"></div>
        <div style="position: absolute; width: 250px; height: 250px; background: rgba(255, 255, 255, 0.08); border-radius: 50%; right: -50px; top: -20px; pointer-events: none; filter: blur(15px);"></div>
        
        <div class="card-body py-4 px-4 d-flex align-items-center justify-content-between">
            <div>
                <h4 class="text-white mb-2 fw-bold" style="letter-spacing: 0.5px;">Surat Keterangan Aktif</h4>
                <div class="d-flex align-items-center text-white-50 small">
                    <i class="bx bx-home-alt me-1"></i>
                    <span>Administrasi</span>
                    <span class="mx-2">/</span>
                    <span class="text-white fw-semibold">Surat Keterangan Aktif</span>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-tambahsurat">
                    <i class="bx bx-plus-circle me-1"></i> Buat Surat
                </button>
            </div>
        </div>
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
            <h5 class="card-title mb-0">Arsip Surat Keterangan</h5>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th>Siswa</th>
                        <th>Nomor Surat</th>
                        <th class="text-center">Tanggal</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    <?php $no = 1; foreach($datasuratketeranganaktifsiswa as $res){ ?>
                    <tr>
                        <td class="text-center"><?php echo $no++ ?></td>
                        <td>
                            <div class="d-flex justify-content-start align-items-center">
                                <div class="avatar-wrapper me-3">
                                    <div class="avatar avatar-sm">
                                        <img src="<?php echo base_url() ?>resources/images/pengguna/default.png" alt="Avatar" class="rounded-circle">
                                    </div>
                                </div>
                                <div class="d-flex flex-column">
                                    <span class="fw-bold"><?php echo $res->nama_lengkap ?></span>
                                    <small class="text-muted">ID: <?php echo $res->id_siswa ?></small>
                                </div>
                            </div>
                        </td>
                        <td><code class="text-primary"><?php echo $res->nosurat ?></code></td>
                        <td class="text-center">
                            <span class="badge bg-label-info">
                                <i class="bx bx-calendar me-1"></i>
                                <?php echo date('d M Y', strtotime($res->tanggal)) ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="<?php echo base_url() ?>master/print_suratketeranganaktifsiswa/<?php echo $res->id_siswa ?>" class="btn btn-sm btn-icon btn-label-info" title="Cetak Surat">
                                    <i class="bx bx-printer"></i>
                                </a>
                                <a href="<?php echo base_url() ?>master/hapussuratketeranganaktifsiswa/<?php echo $res->id_suratketeranganaktifsiswa ?>" class="btn btn-sm btn-icon btn-label-danger tombol-hapus" title="Hapus">
                                    <i class="bx bx-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Surat -->
<div class="modal fade" id="modal-tambahsurat" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-label-primary">
                <h5 class="modal-title">Buat Surat Keterangan Aktif Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo base_url() ?>master/simpansuratketeranganaktif" method="POST">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg-7 border-end">
                            <h6 class="fw-bold mb-3"><i class="bx bx-user-check me-1 text-primary"></i> Pilih Siswa</h6>
                            <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                                <table class="table table-sm table-striped">
                                    <thead class="sticky-top bg-white">
                                        <tr>
                                            <th class="text-center" width="50">#</th>
                                            <th>Nama Lengkap</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($datasiswa as $key){ ?>
                                        <tr>
                                            <td class="text-center">
                                                <div class="form-check d-flex justify-content-center">
                                                    <input class="form-check-input" type="checkbox" name="id_siswa" value="<?php echo $key->id_pendaftar?>">
                                                </div>
                                            </td>
                                            <td><?php echo $key->nama_lengkap ?></td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="col-lg-5 ps-lg-4 mt-lg-0 mt-4">
                            <h6 class="fw-bold mb-3"><i class="bx bx-detail me-1 text-primary"></i> Identitas Surat</h6>
                            <div class="mb-3">
                                <label class="form-label">Nomor Surat</label>
                                <input type="text" name="nosurat" class="form-control" placeholder="Contoh: 001/SK/2024" required />
                                <div class="form-text text-muted">Pastikan nomor surat unik & sesuai agenda.</div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Tanggal Surat</label>
                                <input type="date" name="tanggal" class="form-control" value="<?php echo date('Y-m-d'); ?>" required />
                            </div>
                            <div class="alert alert-warning py-2 mb-0 border-0 bg-label-warning text-dark small">
                                <i class="bx bx-error me-1 fw-bold"></i>
                                Periksa kembali data sebelum menyimpan untuk menghindari kesalahan cetak.
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4">Simpan & Proses</button>
                </div>
            </form>
        </div>
    </div>
</div>
