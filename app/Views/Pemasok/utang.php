<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

    body,
    .card,
    .modal,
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
        color: #ffffff;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        border: 1px solid #000 !important;
        vertical-align: middle;
    }

    .table-custom tbody td {
        vertical-align: middle !important;
        font-size: 0.95rem;
        border: 1px solid #dee2e6 !important;
        color: #333;
    }

    .table-custom tbody tr:nth-of-type(odd) {
        background-color: #ffffff;
    }

    .table-custom tbody tr:nth-of-type(even) {
        background-color: #fff8e1;
    }

    .table-custom tbody tr:hover {
        background-color: #ffecb3 !important;
    }

    .btn-custom-back {
        background-color: #b9bbbdff;
        border-color: rgba(198, 197, 197, 1);
        color: white;
    }

    .btn-custom-back:hover {
        background-color: #ccd2d6ff;
        color: white;
    }

    .breadcrumb-item a {
        color: #ffffff !important;
        text-decoration: none;
    }

    .breadcrumb-item a:hover {
        color: #ffc107 !important;
    }

    .breadcrumb-item.active {
        color: rgba(255, 255, 255, 0.9) !important;
        font-weight: 600;
    }

    .breadcrumb-item+.breadcrumb-item::before {
        color: rgba(255, 255, 255, 0.6) !important;
    }
</style>

<div class="header-gradient">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-sm-6">
                <h3 class="mb-0 fw-bold header-title">Detail Utang Pembelian</h3>
                <p class="text-white-custom mb-0 opacity-75">Rincian tagihan ke pemasok: <b><?= esc($pemasok['nama_pemasok']) ?></b></p>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Home</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('pemasok') ?>">Data Pemasok</a></li>
                    <li class="breadcrumb-item active">Detail Utang</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid content-floating">

    <div class="card shadow-lg" style="border-radius: 15px; border-top: none;">
        <div class="card-body">

            <div class="mb-3">
                <a href="<?= base_url('pemasok') ?>" class="btn btn-custom-back shadow-sm px-4">
                    <i class="fas fa-arrow-left me-2"></i> Kembali ke Daftar Pemasok
                </a>
            </div>

            <div class="card border-0 shadow-none">

                <div class="card-header text-white" style="background-color: #740000; border-radius: 5px 5px 0 0;">
                    <h5 class="card-title mb-0"><i class="fas fa-file-invoice-dollar me-2"></i>Daftar Utang</h5>
                </div>

                <div class="card-body p-0 table-responsive border border-top-0">
                    <table class="table table-custom text-nowrap mb-0">
                        <thead class="text-center">
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Kode Pembelian</th>
                                <th>Total Barang</th>
                                <th>Total Harga</th>
                                <th>Status Pembayaran</th>
                                <th>Status Pembelian</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($pembelian)): ?>
                                <?php $no = 1;
                                foreach ($pembelian as $b): ?>
                                    <tr>
                                        <td class="text-center"><?= $no++ ?></td>
                                        <td class="text-center"><?= date('d/m/Y', strtotime($b['tanggal_pembelian'])) ?></td>
                                        <td class="text-center fw-bold" style="color: #0c3c61;"><?= esc($b['kode_pembelian']) ?></td>

                                        <td class="text-center"><?= esc($b['total_pesanan']) ?> Item</td>

                                        <td class="text-end fw-bold">Rp <?= number_format($b['total_harga'], 0, ',', '.') ?></td>

                                        <td class="text-center">
                                            <span class="badge bg-danger">Belum Lunas</span>
                                        </td>
                                        <td class="text-center">
                                            <?php if (esc($b['status_pembelian']) == 'Selesai') : ?>
                                                <span class="badge bg-primary">Selesai</span>
                                            <?php else : ?>
                                                <span class="badge bg-warning text-dark">Pending</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-5">
                                        <i class="fas fa-check-circle fa-3x mb-3 text-success"></i><br>
                                        Tidak ada data utang untuk pemasok ini.
                                    </td>
                                </tr>
                            <?php endif ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>