<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Beautiful Premium Page Header Card -->
    <div class="card mb-4 shadow-sm border-0" style="background: linear-gradient(135deg, #1e3c72, #2a5298); overflow: hidden; position: relative;">
        <!-- Subtle absolute glowing shapes behind text -->
        <div style="position: absolute; width: 150px; height: 150px; background: rgba(255, 255, 255, 0.15); border-radius: 50%; right: -20px; top: -50px; pointer-events: none; filter: blur(10px);"></div>
        <div style="position: absolute; width: 250px; height: 250px; background: rgba(255, 255, 255, 0.08); border-radius: 50%; right: -50px; top: -20px; pointer-events: none; filter: blur(15px);"></div>
        
        <div class="card-body py-4 px-4 d-flex align-items-center justify-content-between">
            <div>
                <h4 class="text-white mb-2 fw-bold" style="letter-spacing: 0.5px;">Pengaturan PPDB</h4>
                <div class="d-flex align-items-center text-white-50 small">
                    <i class="bx bx-home-alt me-1"></i>
                    <span>PPDB</span>
                    <span class="mx-2">/</span>
                    <span class="text-white fw-semibold">Pengaturan PPDB</span>
                </div>
            </div>
            <div class="d-none d-sm-block">
                <i class="bx bx-cog text-white opacity-50" style="font-size: 3.5rem;"></i>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-8 col-lg-7 col-md-12">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bx bx-buildings me-2"></i>Identitas & Informasi PPDB</h5>
                </div>
                <div class="card-body">
                    <form action="<?php echo base_url() ?>master/updatingprofilppdb_save" method="POST" enctype="multipart/form-data">
                        <div class="mb-4">
                            <label class="form-label">Informasi PPDB (Pesan Selamat Datang/Pengumuman)</label>
                            <textarea class="form-control" name="informasi" rows="4" placeholder="Tuliskan informasi atau alur pendaftaran di sini..."><?php echo $data_profilppdb->informasi ?></textarea>
                        </div>
                        
                        <div class="row mb-4">
                            <div class="col-md-5 text-center mb-3 mb-md-0">
                                <label class="form-label d-block mb-3">Latar Belakang Saat Ini</label>
                                <img src="<?php echo base_url(); ?>assets/ppdb/img/<?php echo $data_profilppdb->background; ?>" 
                                     class="img-fluid rounded shadow-sm border p-1" 
                                     style="max-height: 180px;" 
                                     alt="Banner PPDB" />
                            </div>
                            <div class="col-md-7">
                                <label class="form-label">Ganti Gambar Latar (Background)</label>
                                <div class="input-group">
                                    <label class="input-group-text" for="backgroundFile"><i class="bx bx-upload"></i></label>
                                    <input type="file" name="background" class="form-control" id="backgroundFile">
                                </div>
                                <div class="form-text text-muted mt-2 small">
                                    <i class="bx bx-info-circle me-1"></i> Disarankan ukuran 1920x1080px (PNG/JPG).
                                </div>
                            </div>
                        </div>

                        <hr class="my-4 mx-n4" />
                        
                        <div class="pt-2 text-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-save me-1"></i> Simpan Konfigurasi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-lg-5 col-md-12">
            <div class="card mb-4">
                <div class="card-header border-bottom">
                    <h5 class="mb-0"><i class="bx bx-server me-2"></i>Status Sistem</h5>
                </div>
                <div class="card-body pt-4">
                    <?php if($this->session->flashdata('pemberitahuan_berhasil')){ ?>  
                        <div class="alert alert-success alert-dismissible" role="alert">
                            <?php echo $this->session->flashdata('pemberitahuan_berhasil'); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php } ?>

                    <div class="d-flex align-items-center mb-3">
                        <div class="avatar flex-shrink-0 me-3">
                            <span class="avatar-initial rounded bg-label-info"><i class="bx bx-chip"></i></span>
                        </div>
                        <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                            <div class="me-2">
                                <h6 class="mb-0">Memory Usage</h6>
                                <small class="text-muted">Total penggunaan ram server</small>
                            </div>
                            <div class="user-progress">
                                <span class="fw-bold"><?php echo $this->benchmark->memory_usage();?></span>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center mb-3">
                        <div class="avatar flex-shrink-0 me-3">
                            <span class="avatar-initial rounded bg-label-primary"><i class="bx bx-calendar"></i></span>
                        </div>
                        <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                            <div class="me-2">
                                <h6 class="mb-0">Tanggal Server</h6>
                                <small class="text-muted">Sinkronisasi waktu sistem</small>
                            </div>
                            <div class="user-progress text-center">
                                <span class="fw-bold d-block"><?php echo date('d M Y'); ?></span>
                                <small class="text-muted"><i class="bx bx-time small"></i> <?php echo date('H:i:s'); ?></small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="alert alert-primary d-flex align-items-start border-0 shadow-sm" role="alert">
                <span class="badge badge-center rounded-pill bg-primary me-3"><i class="bx bx-rocket"></i></span>
                <div class="d-flex flex-column ps-1">
                    <h6 class="alert-heading d-flex align-items-center fw-bold mb-1">Tips PPDB</h6>
                    <span class="small">Perbarui informasi secara berkala untuk memberikan panduan yang jelas kepada calon wali santri baru.</span>
                </div>
            </div>
        </div>
    </div>
</div>
