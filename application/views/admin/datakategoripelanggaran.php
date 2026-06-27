<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Beautiful Premium Page Header Card -->
    <div class="card mb-4 shadow-sm border-0" style="background: linear-gradient(135deg, #1e3c72, #2a5298); overflow: hidden; position: relative;">
        <!-- Subtle absolute glowing shapes behind text -->
        <div style="position: absolute; width: 150px; height: 150px; background: rgba(255, 255, 255, 0.15); border-radius: 50%; right: -20px; top: -50px; pointer-events: none; filter: blur(10px);"></div>
        <div style="position: absolute; width: 250px; height: 250px; background: rgba(255, 255, 255, 0.08); border-radius: 50%; right: -50px; top: -20px; pointer-events: none; filter: blur(15px);"></div>
        
         <div class="card-body py-4 px-4 d-flex align-items-center justify-content-between">
            <div>
                <h4 class="text-white mb-2 fw-bold" style="letter-spacing: 0.5px;">Kategori Pelanggaran</h4>
                <div class="d-flex align-items-center text-white-50 small">
                    <i class="bx bx-home-alt me-1"></i>
                    <span>Kesantrian</span>
                    <span class="mx-2">/</span>
                    <span class="text-white fw-semibold">Kategori Pelanggaran</span>
                </div>
            </div>
            <div class="d-none d-sm-block">
                <i class="bx bx-list-ul text-white opacity-50" style="font-size: 3.5rem;"></i>
            </div>
        </div>
    </div>

    <?php if($this->session->flashdata('hapus_berhasil')){ ?>  
        <div class="alert alert-danger alert-dismissible" role="alert">  
            <?php echo $this->session->flashdata('hapus_berhasil'); ?>  
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>  
    <?php } ?>  

    <?php if($this->session->flashdata('tambah_berhasil')){ ?>  
        <div class="alert alert-success alert-dismissible" role="alert">  
            <?php echo $this->session->flashdata('tambah_berhasil'); ?>  
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>  
    <?php } ?>  

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Daftar Kategori Pelanggaran</h5>
            <div class="d-flex gap-2">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-tambahkategoripelanggaran">
                    <i class="bx bx-plus me-1"></i> Tambah Kategori
                </button>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive text-nowrap">
                <table id="report-table" class="table table-hover">
                    <thead>
                        <tr>
                            <th class="text-center" width="5%">No</th>
                            <th>Nama Kategori Pelanggaran</th>
                            <th class="text-center" width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody><?php $no = 1; foreach($datakategoripelanggaran as $res){ ?>
                        <tr>
                            <td class="text-center"><?php echo $no++ ?></td>
                            <td><strong><?php echo $res->nama_kategorikasus ?></strong></td>
                            <td class="text-center">
                                <a href="#" data-bs-toggle="modal" data-bs-target="#modal-report2<?php echo $res->id_kategorikasus ?>" class="btn btn-icon btn-outline-info btn-sm" title="Edit">
                                    <i class="bx bx-edit"></i>
                                </a>
                                <a href="<?php echo base_url() ?>master/hapuskategoripelanggaran/<?php echo $res->id_kategorikasus ?>" class="btn btn-icon btn-outline-danger btn-sm tombol-hapus" title="Hapus">
                                    <i class="bx bx-trash"></i>
                                </a>
                            </td>
                        </tr>

                        <!-- Modal Edit (Bootstrap 5) -->
                        <div class="modal fade" id="modal-report2<?php echo $res->id_kategorikasus ?>" tabindex="-1" aria-labelledby="modalEditLabel" aria-hidden="true">
                            <div class="modal-dialog modal-md">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="modalEditLabel"><i class="bx bx-edit me-2"></i>Edit Kategori Kasus</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form action="<?php echo base_url() ?>master/updatekategoripelanggaran" method="POST">
                                            <div class="row">
                                                <div class="col-sm-12 mb-3">
                                                    <label class="form-label" for="nama_kategorikasus">Kategori Kasus</label>
                                                    <input type="text" class="form-control" id="nama_kategorikasus" name="nama_kategorikasus" value="<?php echo $res->nama_kategorikasus ?>" autocomplete="off" required>
                                                    <input type="hidden" name="id_kategorikasus" value="<?php echo $res->id_kategorikasus ?>">
                                                </div>
                                                <div class="col-sm-12 text-end">
                                                    <button class="btn btn-info"><i class="bx bx-refresh me-1"></i> Perbarui</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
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

<!-- Modal Tambah Kategori (Bootstrap 5) -->
<div class="modal fade" id="modal-tambahkategoripelanggaran" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTambahLabel"><i class="bx bx-list-ul me-2"></i>Tambah Kategori Pelanggaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="<?php echo base_url() ?>master/simpankategoripelanggaran" method="post" enctype="multipart/form-data" role="form">
                    <div class="row">
                        <div class="col-sm-12 mb-3">
                            <label class="form-label" for="nama_kategorikasus">Nama Kategori Pelanggaran</label>
                            <input type="text" class="form-control" name="nama_kategorikasus" placeholder="Contoh: Terlambat, Merokok" autocomplete="off" required>
                        </div>
                        <div class="col-sm-12 text-end">
                            <button class="btn btn-primary"><i class="bx bx-save me-1"></i> Simpan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>