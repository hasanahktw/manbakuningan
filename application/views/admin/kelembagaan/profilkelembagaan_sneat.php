<?php foreach($dataprofil as $data_profil){ ?> <?php } ?>
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Beautiful Premium Page Header Card -->
    <div class="card mb-4 shadow-sm border-0" style="background: linear-gradient(135deg, #1e3c72, #2a5298); overflow: hidden; position: relative;">
        <!-- Subtle absolute glowing shapes behind text -->
        <div style="position: absolute; width: 150px; height: 150px; background: rgba(255, 255, 255, 0.15); border-radius: 50%; right: -20px; top: -50px; pointer-events: none; filter: blur(10px);"></div>
        <div style="position: absolute; width: 250px; height: 250px; background: rgba(255, 255, 255, 0.08); border-radius: 50%; right: -50px; top: -20px; pointer-events: none; filter: blur(15px);"></div>
        
        <div class="card-body py-4 px-4 d-flex align-items-center justify-content-between">
            <div>
                <h4 class="text-white mb-2 fw-bold" style="letter-spacing: 0.5px;">Profil Sekolah</h4>
                <div class="d-flex align-items-center text-white-50 small">
                    <i class="bx bx-home-alt me-1"></i>
                    <span>Kelembagaan</span>
                    <span class="mx-2">/</span>
                    <span class="text-white fw-semibold">Profil Sekolah</span>
                </div>
            </div>
            <div class="d-none d-sm-block">
                <i class="bx bx-building text-white opacity-50" style="font-size: 3.5rem;"></i>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-8">
            <!-- Identitas Lembaga -->
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Identitas Lembaga</h5>
                    <small class="text-muted float-end">Ubah informasi dasar sekolah</small>
                </div>
                <div class="card-body">
                    <form action="<?php echo base_url() ?>master/updatingprofil_save" method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="mb-3 col-md-4">
                                <label class="form-label">NPSN</label>
                                <input type="text" class="form-control" name="npsn" value="<?php echo $data_profil->npsn ?>" />
                            </div>
                            <div class="mb-3 col-md-4">
                                <label class="form-label">Pemerintah</label>
                                <select class="form-select" name="pemerintah">
                                    <option value="<?php echo $data_profil->pemerintah ?>" selected><?php echo $data_profil->pemerintah ?></option>
                                    <option value="KABUPATEN">KABUPATEN</option>
                                    <option value="PROVINSI">PROVINSI</option>
                                </select>
                            </div>
                            <div class="mb-3 col-md-4">
                                <label class="form-label">Provinsi/Kabupaten</label>
                                <input type="text" class="form-control" name="pemerintahkop" value="<?php echo $data_profil->pemerintahkop ?>" style="text-transform: uppercase" />
                            </div>
                            
                            <div class="mb-3 col-md-6">
                                <label class="form-label">Nama Lembaga</label>
                                <input type="text" class="form-control" name="nama_lembaga" value="<?php echo $data_profil->nama_lembaga ?>" />
                            </div>
                            <div class="mb-3 col-md-6">
                                <label class="form-label">Lembaga Naungan</label>
                                <input type="text" class="form-control" name="nama_lembaganaungan" value="<?php echo $data_profil->nama_lembaganaungan ?>" />
                            </div>

                            <div class="mb-3 col-md-6">
                                <label class="form-label">Status Lembaga</label>
                                <select class="form-select" name="status">
                                    <option value="<?php echo $data_profil->status ?>" selected><?php echo $data_profil->status ?></option>
                                    <option value="Negeri">Negeri</option>
                                    <option value="Swasta">Swasta</option>
                                </select>
                            </div>
                            <div class="mb-3 col-md-6">
                                <label class="form-label">Nomor Telepon</label>
                                <input type="text" class="form-control" name="notelp" value="<?php echo $data_profil->notelp ?>" />
                            </div>

                            <div class="mb-3 col-md-6">
                                <label class="form-label">Alamat Website</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text"><i class="bx bx-globe"></i></span>
                                    <input type="text" class="form-control" name="alamatwebsite" value="<?php echo $data_profil->alamatwebsite ?>" />
                                </div>
                            </div>
                            <div class="mb-3 col-md-6">
                                <label class="form-label">Email</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text"><i class="bx bx-envelope"></i></span>
                                    <input type="email" class="form-control" name="email" value="<?php echo $data_profil->email ?>" />
                                </div>
                            </div>

                            <div class="mb-3 col-md-6">
                                <label class="form-label">Nama Kepala Sekolah</label>
                                <input type="text" class="form-control fw-bold text-primary" name="nama_kepsek" value="<?php echo $data_profil->nama_kepsek ?>" />
                            </div>
                            <div class="mb-3 col-md-6">
                                <label class="form-label">NIP</label>
                                <input type="text" class="form-control" name="nip_kepsek" value="<?php echo $data_profil->nip_kepsek ?>" />
                            </div>

                            <div class="mb-3 col-12">
                                <label class="form-label">Alamat Lembaga</label>
                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <input type="text" class="form-control" name="alamat_lembaga" value="<?php echo $data_profil->alamat_lembaga ?>" placeholder="Jl. Alamat No..." />
                                    </div>
                                    <div class="col-md-3">
                                        <input type="text" class="form-control" name="kota_lembaga" value="<?php echo $data_profil->kota_lembaga ?>" placeholder="Kota/Kab" />
                                    </div>
                                    <div class="col-md-3">
                                        <input type="text" class="form-control" name="provinsi_lembaga" value="<?php echo $data_profil->provinsi_lembaga ?>" placeholder="Provinsi" />
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3 col-12">
                                <label class="form-label">Pesan Berjalan (Banner Headline)</label>
                                <textarea class="form-control" name="pesanberjalan" rows="2"><?php echo $data_profil->pesanberjalan ?></textarea>
                            </div>

                            <div class="mb-3 col-12">
                                <label class="form-label">Link Video Profil (Youtube Embed)</label>
                                <input type="text" class="form-control" name="video_profil" value="<?php echo $data_profil->video_profil ?>" placeholder="https://www.youtube.com/embed/..." />
                            </div>

                            <div class="divider divider-dashed my-4">
                                <div class="divider-text text-uppercase text-muted small">Logo Sekolah</div>
                            </div>

                            <div class="mb-3 col-md-4">
                                <div class="d-flex align-items-start align-items-sm-center gap-4">
                                    <img src="<?php echo base_url(); ?>upload/<?php echo $data_profil->logo; ?>" alt="user-avatar" class="d-block rounded img-thumbnail" height="100" width="100" id="uploadedAvatar" />
                                    <div class="button-wrapper">
                                        <label for="upload" class="btn btn-primary me-2 mb-4" tabindex="0">
                                            <span class="d-none d-sm-block">Ganti Logo</span>
                                            <i class="bx bx-upload d-block d-sm-none"></i>
                                            <input type="file" id="upload" name="logo" class="account-file-input" hidden accept="image/png, image/jpeg" />
                                        </label>
                                        <p class="text-muted mb-0 small">JPG atau PNG. Maks 800K.</p>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="mt-4">
                            <button type="submit" class="btn btn-success me-2">
                                <i class="bx bx-save me-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <!-- Server Info -->
            <div class="card mb-4 border-2 border-primary border-top">
                <div class="card-body">
                    <h5 class="card-title fw-bold">Status Sistem</h5>
                    <ul class="list-unstyled mb-0">
                        <li class="d-flex mb-3">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-primary"><i class="bx bx-microchip"></i></span>
                            </div>
                            <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                <div class="me-2">
                                    <h6 class="mb-0">Memory Usage</h6>
                                    <small class="text-muted">Real-time stats</small>
                                </div>
                                <div class="user-progress">
                                    <small class="fw-bold"><?php echo $this->benchmark->memory_usage();?></small>
                                </div>
                            </div>
                        </li>
                        <li class="d-flex mb-3">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-success"><i class="bx bx-calendar"></i></span>
                            </div>
                            <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                <div class="me-2">
                                    <h6 class="mb-0">Server Date</h6>
                                    <small class="text-muted"><?php echo date('l'); ?></small>
                                </div>
                                <div class="user-progress text-end">
                                    <small class="fw-bold d-block"><?php echo date('d M Y'); ?></small>
                                    <small class="text-muted"><?php echo date('H:i:s'); ?></small>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Video Preview -->
            <div class="card mb-4 overflow-hidden">
                <div class="card-header p-0">
                    <div class="ratio ratio-16x9">
                        <iframe src="<?php echo $data_profil->video_profil ?>" title="Video Profil" allowfullscreen></iframe>
                    </div>
                </div>
                <div class="card-body">
                    <h5 class="card-title">Preview Video Profil</h5>
                    <p class="card-text small text-muted">Akan tampil di halaman depan website sekolah.</p>
                </div>
            </div>
        </div>
    </div>
</div>
