<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold py-3 mb-0"><span class="text-muted fw-light">Transaksi /</span> Data Pembayaran</h4>
        <div class="d-flex gap-2">
            <div class="card p-2 bg-label-primary shadow-none border-0">
                <div class="d-flex align-items-center">
                    <div class="avatar flex-shrink-0 me-2">
                        <span class="avatar-initial rounded bg-primary"><i class="bx bx-wallet"></i></span>
                    </div>
                    <div>
                        <small class="d-block mb-0">Total Penerimaan</small>
                        <h6 class="mb-0 text-primary">Rp. <?php echo number_format($bayar1+$bayar2+$bayar3+$bayar4+$bayar5+$bayar6+$bayar7+$bayar8+$bayar9+$bayar10+$bayar11+$bayar12);?></h6>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header border-bottom d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">List Pembayaran Siswa</h5>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th>Siswa</th>
                        <th>Kelas</th>
                        <th class="text-center">Tagihan</th>
                        <th class="text-center">Dibayar</th>
                        <th class="text-center">Tunggakan</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    <?php $no = 1; foreach($datapembayaransiswa as $res){ ?>
                    <tr>
                        <td class="text-center"><?php echo $no++ ?></td>
                        <td>
                            <div class="d-flex justify-content-start align-items-center">
                                <div class="avatar-wrapper me-2">
                                    <div class="avatar avatar-sm">
                                        <span class="avatar-initial rounded-circle bg-label-info"><?php echo substr($res->nama_siswa, 0, 1) ?></span>
                                    </div>
                                </div>
                                <div class="d-flex flex-column">
                                    <span class="fw-bold text-truncate"><?php echo $res->nama_siswa ?></span>
                                    <small class="text-muted">NISN: <?php echo $res->nisn ?></small>
                                </div>
                            </div>
                        </td>
                        <td><?php echo $res->nama_kelas ?></td>
                        <td class="text-center">
                            <span class="badge bg-label-secondary">Rp. <?php echo number_format($res->biaya_jenispembayaran) ?></span>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-label-success text-success">Rp. <?php echo number_format($res->bayar1+$res->bayar2+$res->bayar3+$res->bayar4+$res->bayar5+$res->bayar6+$res->bayar7+$res->bayar8+$res->bayar9+$res->bayar10+$res->bayar11+$res->bayar12) ?></span>
                        </td>
                        <td class="text-center">
                            <?php 
                            $tunggakan = ($res->biaya_jenispembayaran)-($res->bayar1+$res->bayar2+$res->bayar3+$res->bayar4+$res->bayar5+$res->bayar6+$res->bayar7+$res->bayar8+$res->bayar9+$res->bayar10+$res->bayar11+$res->bayar12);
                            ?>
                            <span class="badge <?php echo $tunggakan > 0 ? 'bg-label-danger' : 'bg-label-primary' ?>">
                                Rp. <?php echo number_format($tunggakan) ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-icon btn-info" data-bs-toggle="modal" data-bs-target="#modal-pembayaranspp<?php echo $res->id_sppdatasiswa ?>">
                                <i class="bx bx-credit-card"></i>
                            </button>
                        </td>
                    </tr>

                    <!-- Modal Transaksi -->
                    <div class="modal fade" id="modal-pembayaranspp<?php echo $res->id_sppdatasiswa ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header border-bottom bg-label-primary">
                                    <h5 class="modal-title">Rekam Transaksi: <?php echo $res->nama_siswa ?></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form action="<?php echo base_url() ?>bendahara/dashboard/bayarspp" method="POST">
                                    <input type="hidden" name="id_sppdatasiswa" value="<?php echo $res->id_sppdatasiswa ?>" >
                                    <input type="hidden" name="kode_pembayaran" value="<?php echo $res->kode_pembayaran ?>" >
                                    
                                    <div class="modal-body pb-0">
                                        <div class="alert alert-info py-2 small">
                                            <i class="bx bx-info-circle me-1"></i> Biaya: <?php echo $res->nama_jenispembayaran ?> - Tahun <?php echo $res->tahun_jenispembayaran ?>
                                        </div>
                                        <div class="row row-cols-1 row-cols-md-3 g-3">
                                            <?php 
                                            $bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                                            for($i=1; $i<=12; $i++){
                                                $field = "bayar".$i;
                                            ?>
                                            <div class="col">
                                                <div class="p-2 border rounded">
                                                    <label class="form-label small fw-bold mb-1"><?php echo $bulan[$i-1] ?></label>
                                                    <div class="input-group input-group-sm input-group-merge">
                                                        <span class="input-group-text">Rp</span>
                                                        <input type="number" class="form-control" name="bayar<?php echo $i ?>" value="<?php echo $res->$field ?>" />
                                                    </div>
                                                </div>
                                            </div>
                                            <?php } ?>
                                        </div>
                                    </div>
                                    <div class="modal-footer mt-4">
                                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                                        <button type="submit" class="btn btn-primary">Update Data Pembayaran</button>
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