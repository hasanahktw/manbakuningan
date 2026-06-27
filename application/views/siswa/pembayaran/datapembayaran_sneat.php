<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Administrasi /</span> Data Pembayaran</h4>

    <div class="card">
        <div class="card-header border-bottom">
            <h5 class="card-title mb-0">Riwayat Administrasi Pembayaran</h5>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th>Jenis Pembayaran</th>
                        <th class="text-center">Total Tagihan</th>
                        <th class="text-center">Telah Dibayar</th>
                        <th class="text-center">Sisa Tagihan</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Detail</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    <?php $no = 1; foreach($data_pendaftar as $res){ 
                        $total_bayar = $res->bayar1+$res->bayar2+$res->bayar3+$res->bayar4+$res->bayar5+$res->bayar6+$res->bayar7+$res->bayar8+$res->bayar9+$res->bayar10+$res->bayar11+$res->bayar12;
                        $sisa = $res->biaya_jenispembayaran - $total_bayar;
                    ?>
                    <tr>
                        <td class="text-center"><?php echo $no++ ?></td>
                        <td>
                            <div class="d-flex flex-column">
                                <span class="fw-bold text-dark"><?php echo $res->nama_jenispembayaran ?></span>
                                <small class="text-muted">Tahun Ajaran <?php echo $res->tahun_jenispembayaran ?></small>
                            </div>
                        </td>
                        <td class="text-center"><span class="badge bg-label-secondary">Rp. <?php echo number_format($res->biaya_jenispembayaran) ?></span></td>
                        <td class="text-center"><span class="badge bg-label-success">Rp. <?php echo number_format($total_bayar) ?></span></td>
                        <td class="text-center">
                            <span class="badge <?php echo ($sisa > 0) ? 'bg-label-danger' : 'bg-label-primary' ?>">
                                Rp. <?php echo number_format($sisa) ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <?php if($sisa <= 0): ?>
                                <span class="badge bg-success"><i class="bx bx-check me-1"></i> LUNAS</span>
                            <?php else: ?>
                                <span class="badge bg-warning"><i class="bx bx-time me-1"></i> BELUM LUNAS</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-icon btn-label-primary" data-bs-toggle="modal" data-bs-target="#modal-detail<?php echo $res->id_sppdatasiswa ?>">
                                <i class="bx bx-show"></i>
                            </button>
                        </td>
                    </tr>

                    <!-- Modal Detail Pembayaran -->
                    <div class="modal fade" id="modal-detail<?php echo $res->id_sppdatasiswa ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content">
                                <div class="modal-header border-bottom">
                                    <h5 class="modal-title">Rekam Transaksi: <?php echo $res->nama_jenispembayaran ?></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body pt-4">
                                    <div class="row g-3">
                                        <?php 
                                        $months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                                        for($i=1; $i<=12; $i++): 
                                            $field = 'bayar'.$i;
                                            $val = $res->$field;
                                        ?>
                                        <div class="col-6 col-md-4">
                                            <label class="form-label small text-muted mb-1"><?php echo $months[$i-1] ?></label>
                                            <div class="input-group input-group-sm">
                                                <span class="input-group-text">Rp</span>
                                                <input type="text" class="form-control bg-light" value="<?php echo number_format($val) ?>" readonly />
                                            </div>
                                        </div>
                                        <?php endfor; ?>
                                    </div>
                                    <div class="mt-4 p-3 bg-label-info rounded text-center">
                                        <h6 class="mb-1">Total Setoran</h6>
                                        <h4 class="mb-0 text-primary">Rp. <?php echo number_format($total_bayar) ?></h4>
                                    </div>
                                </div>
                                <div class="modal-footer bg-light p-2">
                                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Tutup Detail</button>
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
