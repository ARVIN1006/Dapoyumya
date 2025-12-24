<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

    body,
    .card,
    h1,
    h2,
    h3,
    h4,
    h5,
    h6,
    p,
    span,
    div,
    table,
    .btn {
        font-family: 'Poppins', sans-serif !important;
    }

    .table-custom thead th {
        background-color: #3c2512ff;
        color: #fff;
        border: 1px solid #000;
        text-align: center;
    }

    .table-custom tbody td {
        border: 1px solid #dee2e6;
        color: #333;
    }

    .table-custom tbody tr:nth-of-type(even) {
        background-color: #fff8e1;
    }

    .btn-custom-blue {
        background-color: #0c3c61;
        border-color: #0c3c61;
        color: white;
    }

    .btn-custom-blue:hover {
        background-color: #092a45;
        color: white;
    }

    .breadcrumb-item a {
        color: #fff !important;
        text-decoration: none;
    }

    .breadcrumb-item a:hover {
        color: #ffc107 !important;
    }

    .breadcrumb-item.active {
        color: rgba(255, 255, 255, 0.9) !important;
        font-weight: 600;
    }
</style>

<div class="header-gradient">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-sm-6">
                <h3 class="mb-0 fw-bold header-title">Buku Besar</h3>
                <p class="text-white-custom mb-0 opacity-75">Lihat mutasi dan saldo per akun</p>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Home</a></li>
                    <li class="breadcrumb-item active">Buku Besar</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid content-floating">

    <div class="card shadow-lg mb-4" style="border-radius: 15px; border-top: none;">
        <div class="card-body p-4">
            <form method="get" action="<?= base_url('laporan/bukuBesar') ?>">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label fw-bold text-muted small">Pilih Akun</label>
                        <select name="kode_akun" class="form-select shadow-sm" required>
                            <option value="">-- Pilih Akun --</option>
                            <?php foreach ($daftar_akun as $akun): ?>
                                <option value="<?= $akun['kode_akun'] ?>" <?= ($kode_akun == $akun['kode_akun']) ? 'selected' : '' ?>>
                                    (<?= $akun['kode_akun'] ?>) <?= $akun['nama_akun'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold text-muted small">Periode Cepat</label>
                        <select name="range" class="form-select shadow-sm" onchange="this.form.submit()">
                            <option value="" <?= empty($range) ? 'selected' : '' ?>>-- Manual --</option>
                            <option value="3bulan" <?= ($range == '3bulan') ? 'selected' : '' ?>>3 Bulan Terakhir</option>
                            <option value="6bulan" <?= ($range == '6bulan') ? 'selected' : '' ?>>6 Bulan Terakhir</option>
                            <option value="1tahun" <?= ($range == '1tahun') ? 'selected' : '' ?>>1 Tahun Ini (Jan-Des)</option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-bold text-muted small">Dari Tanggal</label>
                        <input type="date" name="tanggal_mulai" class="form-control shadow-sm" value="<?= $tanggal_mulai ?>">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-bold text-muted small">Sampai Tanggal</label>
                        <input type="date" name="tanggal_selesai" class="form-control shadow-sm" value="<?= $tanggal_selesai ?>">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-custom-blue w-100 shadow-sm"><i class="fas fa-search"></i> Tampilkan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <?php if ($kode_akun): ?>
        <div class="card shadow-lg" style="border-top: 3px solid #abababff; border-radius: 15px;">
            <div class="card-body p-0">
                <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="m-0 fw-bold">Detail Transaksi: <span class="text-primary"><?= date('d M Y', strtotime($tanggal_mulai)) ?> s/d <?= date('d M Y', strtotime($tanggal_selesai)) ?></span></h6>

                    <div class="btn-group">
                        <?php $q = http_build_query($_GET); ?>
                        <a href="<?= base_url('laporan/cetakBukuBesarExcel?' . $q) ?>" class="btn btn-success btn-sm"><i class="fas fa-file-excel"></i> Excel (View)</a>
                        <a href="<?= base_url('laporan/cetakBukuBesarPdf?' . $q) ?>" target="_blank" class="btn btn-danger btn-sm"><i class="fas fa-file-pdf"></i> PDF (View)</a>

                        <button type="button" class="btn btn-secondary btn-sm dropdown-toggle ms-2" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-print"></i> Cetak Cepat
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <h6 class="dropdown-header">Cetak PDF</h6>
                            </li>
                            <li><a class="dropdown-item" target="_blank" href="<?= base_url('laporan/cetakBukuBesarPdf?kode_akun=' . $kode_akun . '&range=3bulan') ?>">3 Bulan Terakhir</a></li>
                            <li><a class="dropdown-item" target="_blank" href="<?= base_url('laporan/cetakBukuBesarPdf?kode_akun=' . $kode_akun . '&range=6bulan') ?>">6 Bulan Terakhir</a></li>
                            <li><a class="dropdown-item" target="_blank" href="<?= base_url('laporan/cetakBukuBesarPdf?kode_akun=' . $kode_akun . '&range=1tahun') ?>">1 Tahun (Jan-Des)</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <h6 class="dropdown-header">Cetak Excel</h6>
                            </li>
                            <li><a class="dropdown-item" href="<?= base_url('laporan/cetakBukuBesarExcel?kode_akun=' . $kode_akun . '&range=3bulan') ?>">3 Bulan Terakhir</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('laporan/cetakBukuBesarExcel?kode_akun=' . $kode_akun . '&range=6bulan') ?>">6 Bulan Terakhir</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('laporan/cetakBukuBesarExcel?kode_akun=' . $kode_akun . '&range=1tahun') ?>">1 Tahun (Jan-Des)</a></li>
                        </ul>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-custom text-nowrap mb-0">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Keterangan</th>
                                <th class="text-end">Debet</th>
                                <th class="text-end">Kredit</th>
                                <th class="text-end">Saldo</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="bg-light fw-bold">
                                <td colspan="4">Saldo Awal</td>
                                <td class="text-end"><?= number_format($saldo_awal, 0, ',', '.') ?></td>
                            </tr>

                            <?php
                            $saldo = $saldo_awal;
                            $tipeNormal = (in_array($akun_terpilih['header_akun'] ?? '', ['1', '5', '6'])) ? 'D' : 'K';

                            if (!empty($transaksi)): foreach ($transaksi as $row):
                                    if ($tipeNormal == 'D') $saldo += ($row['debit'] - $row['kredit']);
                                    else $saldo += ($row['kredit'] - $row['debit']);
                            ?>
                                    <tr>
                                        <td class="text-center"><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                                        <td><?= esc($row['keterangan']) ?></td>
                                        <td class="text-end"><?= number_format($row['debit'], 0, ',', '.') ?></td>
                                        <td class="text-end"><?= number_format($row['kredit'], 0, ',', '.') ?></td>
                                        <td class="text-end fw-bold"><?= number_format($saldo, 0, ',', '.') ?></td>
                                    </tr>
                                <?php endforeach;
                            else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4">Tidak ada transaksi di periode ini.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                        <tfoot>
                            <tr class="bg-light fw-bold border-top">
                                <td colspan="4" class="text-end">Saldo Akhir :</td>
                                <td class="text-end"><?= number_format($saldo, 0, ',', '.') ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>