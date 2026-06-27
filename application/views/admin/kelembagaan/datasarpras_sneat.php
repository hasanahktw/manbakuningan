<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Beautiful Premium Page Header Card -->
    <div class="card mb-4 shadow-sm border-0" style="background: linear-gradient(135deg, #1e3c72, #2a5298); overflow: hidden; position: relative;">
        <!-- Subtle absolute glowing shapes behind text -->
        <div style="position: absolute; width: 150px; height: 150px; background: rgba(255, 255, 255, 0.15); border-radius: 50%; right: -20px; top: -50px; pointer-events: none; filter: blur(10px);"></div>
        <div style="position: absolute; width: 250px; height: 250px; background: rgba(255, 255, 255, 0.08); border-radius: 50%; right: -50px; top: -20px; pointer-events: none; filter: blur(15px);"></div>
        
         <div class="card-body py-4 px-4 d-flex align-items-center justify-content-between">
            <div>
                <h4 class="text-white mb-2 fw-bold" style="letter-spacing: 0.5px;">Data Sarpras</h4>
                <div class="d-flex align-items-center text-white-50 small">
                    <i class="bx bx-home-alt me-1"></i>
                    <span>Kelembagaan</span>
                    <span class="mx-2">/</span>
                    <span class="text-white fw-semibold">Data Sarpras</span>
                </div>
            </div>
            <div class="d-none d-sm-block">
                <i class="bx bx-package text-white opacity-50" style="font-size: 3.5rem;"></i>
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
            <h5 class="mb-0">Inventaris Sarana & Prasarana</h5>
            <div class="d-flex gap-2">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-tambah">
                    <i class="bx bx-plus me-1"></i> Tambah Sarpras
                </button>
                <div class="btn-group">
                    <button type="button" class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bx bx-cog me-1"></i> Pengaturan
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item text-danger" href="<?php echo base_url() ?>master/hapussemuasarpras" onclick="return confirm('Hapus SEMUA data inventaris?')"><i class="bx bx-trash me-2"></i>Kosongkan Database</a></li>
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
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Lokasi / Sumber</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        <?php $no = 1; foreach($datasarpras as $res){ ?>
                        <tr>
                            <td class="text-center"><?php echo $no++ ?></td>
                            <td>
                                <div class="d-flex flex-column">
                                    <span class="fw-bold text-dark"><?php echo $res->nama_sarpras ?></span>
                                    <small class="text-muted"><i class="bx bx-barcode-reader"></i> <?php echo $res->kodebarang ?> | <?php echo $res->tahun ?></small>
                                </div>
                            </td>
                            <td><span class="badge bg-label-info text-uppercase small"><?php echo $res->nama_kategorisarpras ?></span></td>
                            <td>
                                <div class="d-flex flex-column">
                                    <small class="fw-bold text-dark"><i class="bx bx-map-pin"></i> <?php echo $res->tempat ?></small>
                                    <small class="text-muted"><i class="bx bx-wallet"></i> <?php echo $res->sumberdana ?></small>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="fw-bold fs-5 text-primary"><?php echo $res->jumlah ?></span>
                                <small class="text-muted d-block small"><?php echo $res->satuan ?></small>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <button class="btn btn-sm btn-icon btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modal-edit<?php echo $res->id_sarpras ?>">
                                        <i class="bx bx-edit-alt"></i>
                                    </button>
                                    <a href="<?php echo base_url() ?>master/hapussarpras/<?php echo $res->id_sarpras ?>" class="btn btn-sm btn-icon btn-outline-danger" onclick="return confirm('Hapus barang ini?')">
                                        <i class="bx bx-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>

                        <!-- Modal Edit -->
                        <div class="modal fade" id="modal-edit<?php echo $res->id_sarpras ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Data Sarpras</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="<?php echo base_url() ?>master/updatesarpras" method="POST">
                                        <div class="modal-body">
                                            <input type="hidden" name="id_sarpras" value="<?php echo $res->id_sarpras ?>" >
                                            <div class="row g-2 mb-3">
                                                <div class="col">
                                                    <label class="form-label">Nama Barang</label>
                                                    <input type="text" class="form-control" name="nama_sarpras" value="<?php echo $res->nama_sarpras ?>" required>
                                                </div>
                                                <div class="col">
                                                    <label class="form-label">Tahun Perolehan</label>
                                                    <input type="text" class="form-control" name="tahun" value="<?php echo $res->tahun ?>">
                                                </div>
                                            </div>
                                            <div class="row g-2 mb-3">
                                                <div class="col">
                                                    <label class="form-label">Jumlah</label>
                                                    <input type="number" class="form-control" name="jumlah" value="<?php echo $res->jumlah ?>">
                                                </div>
                                                <div class="col">
                                                    <label class="form-label">Satuan</label>
                                                    <select class="form-select" name="satuan">
                                                        <option value="<?php echo $res->satuan ?>" selected><?php echo $res->satuan ?></option>
                                                        <option value="Batang">Batang</option>
                                                        <option value="Buah">Buah</option>
                                                        <option value="Ruang">Ruang</option>    
                                                        <option value="Unit">Unit</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="row g-2 mb-3">
                                                <div class="col">
                                                    <label class="form-label">Kategori</label>
                                                    <select class="form-select" name="kode_kategorisarpras">
                                                        <?php foreach ($datakategorisarpras as $key): ?>
                                                        <option value="<?php echo $key->id_kategorisarpras ?>" <?php echo ($key->id_kategorisarpras == $res->kode_kategorisarpras) ? 'selected' : '' ?>><?php echo $key->nama_kategorisarpras ?></option>
                                                        <?php endforeach ?>
                                                    </select>
                                                </div>
                                                <div class="col">
                                                    <label class="form-label">Lokasi Penyimpanan</label>
                                                    <input type="text" class="form-control" name="tempat" value="<?php echo $res->tempat ?>">
                                                </div>
                                            </div>
                                            <div class="row g-2">
                                                <div class="col">
                                                    <label class="form-label">Kode Barang</label>
                                                    <input type="text" class="form-control" name="kodebarang" value="<?php echo $res->kodebarang ?>">
                                                </div>
                                                <div class="col">
                                                    <label class="form-label">Sumber Dana</label>
                                                    <input type="text" class="form-control" name="sumberdana" value="<?php echo $res->sumberdana ?>">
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
                <h5 class="modal-title">Tambah Inventaris Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo base_url() ?>master/simpansarpras" method="post">
                <div class="modal-body">
                    <div class="row g-2 mb-3">
                        <div class="col">
                            <label class="form-label">Nama Barang</label>
                            <input type="text" class="form-control" name="nama_sarpras" placeholder="Contoh: Kursi Guru" required>
                        </div>
                        <div class="col">
                            <label class="form-label">Tahun</label>
                            <input type="number" class="form-control" name="tahun" placeholder="2024" required>
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col">
                            <label class="form-label">Jumlah</label>
                            <input type="number" class="form-control" name="jumlah" placeholder="0" required>
                        </div>
                        <div class="col">
                            <label class="form-label">Satuan</label>
                            <select class="form-select" name="satuan">
                                <option value="Buah">Buah</option>
                                <option value="Batang">Batang</option>
                                <option value="Ruang">Ruang</option>    
                                <option value="Unit">Unit</option>
                            </select>
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col">
                            <label class="form-label">Kategori</label>
                            <select class="form-select" name="kode_kategorisarpras">
                                <?php foreach ($datakategorisarpras as $key): ?>
                                <option value="<?php echo $key->id_kategorisarpras ?>"><?php echo $key->nama_kategorisarpras ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                        <div class="col">
                            <label class="form-label">Lokasi</label>
                            <input type="text" class="form-control" name="tempat" placeholder="Gudang A" required>
                        </div>
                    </div>
                    <div class="row g-2">
                        <div class="col">
                            <label class="form-label">Kode Barang</label>
                            <input type="text" class="form-control" name="kodebarang" placeholder="KODE/UNIQ/001" required>
                        </div>
                        <div class="col">
                            <label class="form-label">Sumber Dana</label>
                            <input type="text" class="form-control" name="sumberdana" placeholder="DANA BOS" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Inventaris</button>
                </div>
            </form>
        </div>
    </div>
</div>
