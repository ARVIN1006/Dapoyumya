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

    .breadcrumb-item.active {
        color: rgba(255, 255, 255, 0.9) !important;
        font-weight: 600;
    }

    /* Table Styles within Card */
    .table-report th {
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .table-report td {
        font-size: 0.9rem;
        vertical-align: middle;
    }

    .sub-header {
        background-color: #f8f9fa;
        font-weight: 600;
        color: #555;
    }

    .row-total {
        background-color: #e9ecef;
        font-weight: 700;
    }
</style>

<div class="header-gradient">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-sm-6">
                <h3 class="mb-0 fw-bold header-title">Laporan Posisi Keuangan</h3>
                <p class="text-white-custom mb-0 opacity-75">Neraca (Balance Sheet)</p>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Home</a></li>
                    <li class="breadcrumb-item active">Posisi Keuangan</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid content-floating">

    <div class="card shadow-lg mb-4" style="border-radius: 15px; border-top: none;">
        <div class="card-header bg-white border-bottom-0 pt-4 px-4">
            <h5 class="fw-bold text-dark"><i class="fas fa-filter me-2 text-primary"></i> Filter Data</h5>
        </div>
        <div class="card-body px-4 pb-4">
            <form method="get" action="<?= base_url('laporan/posisiKeuangan') ?>">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label fw-bold small text-muted">Periode Cepat</label>
                        <select name="range" class="form-select shadow-sm" onchange="this.form.submit()">
                            <option value="" <?= empty($range) ? 'selected' : '' ?>>-- Manual / Bulan Ini --</option>
                            <option value="3bulan" <?= ($range == '3bulan') ? 'selected' : '' ?>>3 Bulan Terakhir</option>
                            <option value="6bulan" <?= ($range == '6bulan') ? 'selected' : '' ?>>6 Bulan Terakhir</option>
                            <option value="1tahun" <?= ($range == '1tahun') ? 'selected' : '' ?>>1 Tahun Ini (Jan-Des)</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-muted">Per Tanggal (Cut-Off)</label>
                        <input type="date" name="end_date" class="form-control" value="<?= $end_date ?>">
                        <small class="text-muted d-block mt-1" style="font-size: 11px;">*Mengambil saldo s/d tanggal ini</small>
                    </div>

                    <div class="col-md-2">
                        <button type="submit" class="btn btn-custom-blue w-100 btn-sm">Tampilkan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-lg" style="border-top: 3px solid #abababff; border-radius: 15px;">
        <div class="card-body p-0">
            <div class="p-3 d-flex justify-content-between align-items-center bg-light border-bottom mb-3">
                <h6 class="m-0 fw-bold text-dark">
                    Posisi Per Tanggal: <span class="text-primary"><?= date('d F Y', strtotime($end_date)) ?></span>
                </h6>
                <div class="btn-group">
                    <?php $q = http_build_query($_GET); ?>
                    <a href="<?= base_url('laporan/cetakPosisiKeuanganExcel?' . $q) ?>" class="btn btn-success btn-sm"><i class="fas fa-file-excel"></i> Excel</a>
                    <a href="<?= base_url('laporan/cetakPosisiKeuanganPdf?' . $q) ?>" target="_blank" class="btn btn-danger btn-sm"><i class="fas fa-file-pdf"></i> PDF</a>
                </div>
            </div>

            <div class="row px-3 pb-4">

                <div class="col-lg-6 mb-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-header bg-primary text-white py-3">
                            <h5 class="mb-0 fw-bold"><i class="fas fa-wallet me-2"></i> ASET (AKTIVA)</h5>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-hover table-report mb-0">
                                <thead class="sub-header">
                                    <tr>
                                        <th colspan="2" class="text-primary ps-4 py-2">I. Aset Lancar</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($aset_lancar)): ?>
                                        <?php foreach ($aset_lancar as $akun): ?>
                                            <tr>
                                                <td class="ps-4 text-muted">
                                                    <?= esc($akun['nama_akun']) ?>
                                                    <span class="badge bg-light text-secondary border ms-1"><?= $akun['kode_akun'] ?></span>
                                                </td>
                                                <td class="text-end pe-4 fw-bold text-dark"><?= number_format($akun['saldo'], 0, ',', '.') ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="2" class="text-center text-muted small fst-italic py-2">Tidak ada data aset lancar.</td>
                                        </tr>
                                    <?php endif; ?>

                                    <tr class="row-total text-primary">
                                        <td class="ps-4">Total Aset Lancar</td>
                                        <td class="text-end pe-4"><?= number_format($total_aset_lancar, 0, ',', '.') ?></td>
                                    </tr>
                                </tbody>

                                <thead class="sub-header border-top">
                                    <tr>
                                        <th colspan="2" class="text-primary ps-4 py-2 pt-3">II. Aset Tetap</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($aset_tetap)): ?>
                                        <?php foreach ($aset_tetap as $akun): ?>
                                            <tr>
                                                <td class="ps-4 text-muted">
                                                    <?= esc($akun['nama_akun']) ?>
                                                    <span class="badge bg-light text-secondary border ms-1"><?= $akun['kode_akun'] ?></span>
                                                </td>
                                                <td class="text-end pe-4 fw-bold text-dark"><?= number_format($akun['saldo'], 0, ',', '.') ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="2" class="text-center text-muted small fst-italic py-2">Tidak ada data aset tetap.</td>
                                        </tr>
                                    <?php endif; ?>

                                    <tr class="row-total text-primary">
                                        <td class="ps-4">Total Aset Tetap</td>
                                        <td class="text-end pe-4"><?= number_format($total_aset_tetap, 0, ',', '.') ?></td>
                                    </tr>
                                </tbody>

                                <tfoot class="bg-primary text-white">
                                    <tr>
                                        <td class="ps-4 py-3 h5 mb-0 fw-bold">TOTAL ASET</td>
                                        <td class="text-end pe-4 py-3 h5 mb-0 fw-bold"><?= number_format($total_aset, 0, ',', '.') ?></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 mb-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-header bg-dark text-white py-3">
                            <h5 class="mb-0 fw-bold"><i class="fas fa-balance-scale me-2"></i> KEWAJIBAN & EKUITAS</h5>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-hover table-report mb-0">
                                <thead class="sub-header">
                                    <tr>
                                        <th colspan="2" class="text-danger ps-4 py-2">I. Kewajiban (Liabilitas)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($kewajiban)): ?>
                                        <?php foreach ($kewajiban as $akun): ?>
                                            <tr>
                                                <td class="ps-4 text-muted">
                                                    <?= esc($akun['nama_akun']) ?>
                                                    <span class="badge bg-light text-secondary border ms-1"><?= $akun['kode_akun'] ?></span>
                                                </td>
                                                <td class="text-end pe-4 fw-bold text-dark"><?= number_format($akun['saldo'], 0, ',', '.') ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="2" class="text-center text-muted small fst-italic py-2">Tidak ada data kewajiban.</td>
                                        </tr>
                                    <?php endif; ?>

                                    <tr class="row-total text-danger">
                                        <td class="ps-4">Total Kewajiban</td>
                                        <td class="text-end pe-4"><?= number_format($total_kewajiban, 0, ',', '.') ?></td>
                                    </tr>
                                </tbody>

                                <thead class="sub-header border-top">
                                    <tr>
                                        <th colspan="2" class="text-success ps-4 py-2 pt-3">II. Ekuitas (Modal)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($modal)): ?>
                                        <?php foreach ($modal as $akun): ?>
                                            <tr>
                                                <td class="ps-4 text-muted">
                                                    <?= esc($akun['nama_akun']) ?>
                                                    <?php if (!empty($akun['kode_akun'])): ?>
                                                        <span class="badge bg-light text-secondary border ms-1"><?= $akun['kode_akun'] ?></span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-end pe-4 fw-bold text-dark"><?= number_format($akun['saldo'], 0, ',', '.') ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="2" class="text-center text-muted small fst-italic py-2">Tidak ada data ekuitas.</td>
                                        </tr>
                                    <?php endif; ?>

                                    <tr class="row-total text-success">
                                        <td class="ps-4">Total Ekuitas</td>
                                        <td class="text-end pe-4"><?= number_format($total_modal, 0, ',', '.') ?></td>
                                    </tr>
                                </tbody>

                                <tfoot class="bg-dark text-white">
                                    <tr>
                                        <td class="ps-4 py-3 h5 mb-0 fw-bold">TOTAL PASIVA</td>
                                        <td class="text-end pe-4 py-3 h5 mb-0 fw-bold"><?= number_format($total_pasiva, 0, ',', '.') ?></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>