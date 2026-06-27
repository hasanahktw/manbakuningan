<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Beautiful Premium Page Header Card -->
    <div class="card mb-4 shadow-sm border-0" style="background: linear-gradient(135deg, #1e3c72, #2a5298); overflow: hidden; position: relative;">
        <!-- Subtle absolute glowing shapes behind text -->
        <div style="position: absolute; width: 150px; height: 150px; background: rgba(255, 255, 255, 0.15); border-radius: 50%; right: -20px; top: -50px; pointer-events: none; filter: blur(10px);"></div>
        <div style="position: absolute; width: 250px; height: 250px; background: rgba(255, 255, 255, 0.08); border-radius: 50%; right: -50px; top: -20px; pointer-events: none; filter: blur(15px);"></div>
        
         <div class="card-body py-4 px-4 d-flex align-items-center justify-content-between">
            <div>
                <h4 class="text-white mb-2 fw-bold" style="letter-spacing: 0.5px;">Data Prestasi</h4>
                <div class="d-flex align-items-center text-white-50 small">
                    <i class="bx bx-home-alt me-1"></i>
                    <span>Kesantrian</span>
                    <span class="mx-2">/</span>
                    <span class="text-white fw-semibold">Data Prestasi</span>
                </div>
            </div>
            <div class="d-none d-sm-block">
                <i class="bx bx-trophy text-white opacity-50" style="font-size: 3.5rem;"></i>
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

    <?php if($this->session->flashdata('import_berhasil')){ ?>  
        <div class="alert alert-info alert-dismissible" role="alert">  
            <strong>Proses Selesai </strong> <?php echo $this->session->flashdata('import_berhasil'); ?>  
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>  
    <?php } ?>  

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Daftar Prestasi</h5>
            <div class="d-flex gap-2">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-report">
                    <i class="bx bx-plus me-1"></i> Tambah Prestasi
                </button>
                <a href="<?php echo base_url() ?>index.php/master/cetak_prestasi" class="btn btn-outline-secondary">
                    <i class="bx bx-download me-1"></i> Download Laporan
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive text-nowrap">
                <table id="report-table" class="table table-hover">
                    <thead>
                        <tr class="text-center">
                            <th>No</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Nama Prestasi</th>
                            <th>Juara</th>
                            <th>Tingkat</th>
                            <th>Tahun</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody><?php $no = 1; foreach($prestasi as $res){ ?>
                        <tr>
                            <td class="text-center"><?php echo $no++ ?></td>
                            <td><strong><?php echo $res->nama_siswa ?></strong></td>
                            <td class="text-center"><span class="badge bg-label-primary"><?php echo $res->nama_kelas ?></span></td>
                            <td class="text-center"><?php echo $res->nama_prestasi ?></td>
                            <td class="text-center"><span class="badge bg-label-success">Juara <?php echo $res->juara ?></span></td>
                            <td class="text-center"><?php echo $res->tingkat ?></td>
                            <td class="text-center"><?php echo $res->tahun ?></td>
                            <td class="text-center">
                                <a href="<?php echo base_url() ?>master/hapusprestasi/<?php echo $res->id_prestasi ?>" class="btn btn-icon btn-outline-danger btn-sm tombol-hapus" title="Hapus">
                                    <i class="bx bx-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Prestasi (Bootstrap 5) -->
<div class="modal fade" id="modal-report" tabindex="-1" aria-labelledby="modalTambahPrestasi" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTambahPrestasi"><i class="bx bx-trophy me-2"></i>Tambah Prestasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="<?php echo base_url() ?>master/simpanprestasi" method="post" enctype="multipart/form-data" role="form">
                    <div class="row">
                    
                        <div class="col-sm-6 mb-3">
                            <label class="form-label" for="nama_siswa">Nama Siswa</label>
                            <select class="form-select" id="nama_siswa" name="nama_siswa">
                                <?php foreach ($datasiswa as $key): ?>
                                <option value="<?php echo $key->nama_lengkap ?>"><?php echo $key->siswa_kelas ?> | <?php echo $key->nama_lengkap ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>

                        <div class="col-sm-6 mb-3">
                            <label class="form-label" for="nama_kelas">Kelas</label>
                            <select class="form-select" id="nama_kelas" name="nama_kelas">
                                <?php foreach ($datakelas as $key): ?>
                                <option value="<?php echo $key->nama_kelas ?>"><?php echo $key->nama_kelas ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>

                        <div class="col-sm-12 mb-3">
                            <label class="form-label" for="nama_prestasi">Nama Prestasi</label>
                            <input type="text" class="form-control" name="nama_prestasi" placeholder="Lomba Sains Tingkat Nasional" autocomplete="off" required>
                        </div>

                        <div class="col-sm-4 mb-3">
                            <label class="form-label" for="juara">Juara</label>
                            <input type="text" class="form-control" name="juara" placeholder="1" autocomplete="off">
                        </div>

                        <div class="col-sm-4 mb-3">
                            <label class="form-label" for="tingkat">Tingkat</label>
                            <select class="form-select" id="tingkat" name="tingkat">
                                <option value="Kabupaten">Kabupaten</option>
                                <option value="Provinsi">Provinsi</option>
                                <option value="Nasional">Nasional</option>
                                <option value="Internasional">Internasional</option>
                            </select>
                        </div>

                        <div class="col-sm-4 mb-3">
                            <label class="form-label" for="tahun">Tahun</label>
                            <input type="number" class="form-control" name="tahun" placeholder="Tahun Prestasi" autocomplete="off">
                        </div>

                        <div class="col-sm-12">
                            <button class="btn btn-primary"><i class="bx bx-save me-1"></i> Simpan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>