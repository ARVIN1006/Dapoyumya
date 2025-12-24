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
        background-color: #343a40;
        color: #fff;
        border: 1px solid #000;
        text-align: center;
    }

    .table-custom tbody td {
        border: 1px solid #dee2e6;
        color: #333;
    }

    .bg-group {
        background-color: #e9ecef;
        font-weight: bold;
        color: #495057;
    }

    .bg-subtotal {
        background-color: #f8f9fa;
        font-weight: bold;
        border-top: 2px solid #adb5bd;
    }

    .btn-custom-blue {
        background-color: #0c3c61;
        border-color: #0c3c61;
        color: white;
    }

    .breadcrumb-item a {
        color: #fff !important;
    }

    .breadcrumb-item.active {
        color: rgba(255, 255, 255, 0.9) !important;
    }
</style>

<div class="header-gradient">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-sm-6">
                <h3 class="mb-0 fw-bold header-title">Laporan Utang Usaha</h3>
                <p class="text-white-custom mb-0 opacity-75">Monitoring utang pembelian ke pemasok</p>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Home</a></li>
                    <li class="breadcrumb-item active">Laporan Utang</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid content-floating">

    <div class="card shadow-lg mb-4" style="border-radius: 15px; border-top: none;">
        <div class="card-body p-4">
            <form method="get" action="">
                <div class="row g-3 align-items-end">
                    <div class="col-md-10">
                        <label class="form-label fw-bold text-muted small">Tampilkan Utang Belum Lunas Per Tanggal</label>
                        <input type="date" name="per_tanggal" class="form-control shadow-sm" value="<?= esc($per_tanggal) ?>">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-custom-blue w-100 shadow-sm">Tampilkan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-lg" style="border-top: 3px solid #abababff; border-radius: 15px;">
        <div class="card-body p-0">
            <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                <h6 class="m-0 fw-bold text-dark">GRAND TOTAL: <span class="text-danger">Rp <?= number_format($grand_total, 0, ',', '.') ?></span></h6>
                <div class="btn-group">
                    <?php $q = '?per_tanggal=' . $per_tanggal; ?>
                    <a href="<?= base_url('laporan/cetakUtangExcel' . $q) ?>" class="btn btn-success btn-sm"><i class="fas fa-file-excel"></i> Excel</a>
                    <a href="<?= base_url('laporan/cetakUtangPdf' . $q) ?>" target="_blank" class="btn btn-danger btn-sm"><i class="fas fa-file-pdf"></i> PDF</a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th>Tanggal Beli</th>
                            <th>No. Faktur (Kode)</th>
                            <th>Status</th>
                            <th class="text-end">Jumlah Utang (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($data_utang)): ?>
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">Tidak ada utang usaha yang belum lunas.</td>
                            </tr>
                            <?php else: foreach ($data_utang as $supplierName => $group): ?>
                                <tr class="bg-group">
                                    <td colspan="4"><i class="fas fa-building me-2"></i> <?= esc($supplierName) ?></td>
                                </tr>
                                <?php foreach ($group['transaksi'] as $row): ?>
                                    <tr>
                                        <td><?= date('d-m-Y', strtotime($row['tanggal_pembelian'])) ?></td>
                                        <td><?= esc($row['kode_pembelian']) ?></td>
                                        <td><span class="badge bg-danger">Belum Lunas</span></td>
                                        <td class="text-end"><?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <tr class="bg-subtotal">
                                    <td colspan="3" class="text-end">Total ke <?= esc($supplierName) ?>:</td>
                                    <td class="text-end text-danger"><?= number_format($group['total_utang'], 0, ',', '.') ?></td>
                                </tr>
                        <?php endforeach;
                        endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>