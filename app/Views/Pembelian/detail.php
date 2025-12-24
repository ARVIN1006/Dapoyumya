<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

    body {
        font-family: 'Poppins', sans-serif !important;
    }

    .invoice-card {
        background: white;
        padding: 40px;
        max-width: 900px;
        margin: 0 auto;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        color: #333;
    }

    .invoice-header {
        border-bottom: 3px solid #3c2512;
        padding-bottom: 20px;
        margin-bottom: 30px;
    }

    .table-invoice {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    .table-invoice th {
        background-color: #f8f9fa;
        text-transform: uppercase;
        font-size: 0.85rem;
        padding: 12px;
    }

    .table-invoice td {
        padding: 12px;
        border-bottom: 1px solid #f0f0f0;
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
</style>

<div class="header-gradient">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-sm-6">
                <h3 class="mb-0 fw-bold header-title">Detail Pembelian</h3>
                <p class="text-white-custom mb-0 opacity-75">Rincian transaksi stok masuk</p>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Home</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('pembelian') ?>">Pembelian</a></li>
                    <li class="breadcrumb-item active">Detail</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid content-floating">

    <div class="row mb-4 justify-content-center">
        <div class="col-md-8 text-center">
            <div class="card shadow-sm border-0 d-inline-block p-2 rounded-pill bg-white">
                <a href="<?= base_url('pembelian') ?>" class="btn btn-secondary rounded-pill px-4 me-2">
                    <i class="fas fa-arrow-left me-2"></i> Kembali
                </a>
                <button onclick="printArea()" class="btn btn-primary rounded-pill px-4" style="background-color: #0c3c61; border-color: #0c3c61;">
                    <i class="fas fa-print me-2"></i> Cetak Invoice
                </button>
            </div>
        </div>
    </div>

    <div id="area-print">
        <div class="invoice-card">

            <div class="invoice-header d-flex justify-content-between align-items-start">
                <div>
                    <h2 style="margin: 0; font-weight: 800; color: #740000;">PURCHASE ORDER</h2>
                    <p class="text-muted mt-1 mb-0">Kode: <strong class="text-dark"><?= esc($pembelian['kode_pembelian']) ?></strong></p>
                    <p class="text-muted mb-0">Tanggal: <?= date('d F Y', strtotime($pembelian['tanggal_pembelian'])) ?></p>
                </div>
                <div class="text-end">
                    <h5 class="text-uppercase text-secondary mb-1">Status Pembayaran</h5>
                    <?php if (esc($pembelian['status_pembayaran']) == 'Lunas') : ?>
                        <span class="badge bg-success fs-6 px-3">LUNAS</span>
                    <?php else : ?>
                        <span class="badge bg-danger fs-6 px-3">BELUM LUNAS</span>
                    <?php endif; ?>

                    <div class="mt-2">
                        <small class="text-muted">Metode Bayar:</small><br>
                        <strong><?= !empty($pembelian['metode_pembayaran']) ? esc($pembelian['metode_pembayaran']) : '-' ?></strong>
                    </div>

                    <div class="mt-2">
                        <small class="text-muted">Status Barang:</small><br>
                        <strong><?= esc($pembelian['status_pembelian']) ?></strong>
                    </div>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-6">
                    <h6 class="text-uppercase text-secondary fw-bold small">Info Pemasok:</h6>
                    <h5 class="fw-bold mb-1"><?= esc($pembelian['nama_pemasok']) ?></h5>
                    <p class="text-muted mb-0" style="font-size: 0.9rem;">
                        <?= esc($pembelian['alamat'] ?? '') ?><br>
                        Telp: <?= esc($pembelian['no_telp'] ?? '-') ?>
                    </p>
                </div>
                <div class="col-6 text-end">
                    <h6 class="text-uppercase text-secondary fw-bold small">Catatan:</h6>
                    <p class="text-dark fst-italic"><?= esc($pembelian['catatan'] ?: '-') ?></p>
                </div>
            </div>

            <table class="table-invoice">
                <thead>
                    <tr>
                        <th style="width: 5%;">No</th>
                        <th style="width: 40%;">Nama Produk</th>
                        <th class="text-center" style="width: 15%;">Qty Pesan</th>
                        <th class="text-center" style="width: 15%;">Qty Terima</th>
                        <th class="text-end" style="width: 25%;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $totalItem = 0;
                    if (!empty($detail_items)):
                        foreach ($detail_items as $item):
                            $totalItem += $item['jumlah_pesan'];
                    ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td>
                                    <strong><?= esc($item['nama_produk']) ?></strong><br>
                                    <small class="text-muted">@ Rp<?= number_format($item['harga'], 0, ',', '.') ?></small>
                                </td>
                                <td class="text-center"><?= number_format($item['jumlah_pesan'], 0, ',', '.') ?></td>
                                <td class="text-center"><?= number_format($item['jumlah_diterima'], 0, ',', '.') ?></td>
                                <td class="text-end fw-bold">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
                            </tr>
                    <?php
                        endforeach;
                    endif;
                    ?>
                </tbody>
            </table>

            <div class="row mt-4">
                <div class="col-6"></div>
                <div class="col-6">
                    <table class="w-100">
                        <tr>
                            <td class="text-end py-2">Total Item:</td>
                            <td class="text-end py-2 fw-bold" style="width: 150px;"><?= $totalItem ?></td>
                        </tr>
                        <tr style="border-top: 2px solid #333; font-size: 1.2rem;">
                            <td class="text-end py-3 fw-bold text-dark">TOTAL HARGA:</td>
                            <td class="text-end py-3 fw-bold text-dark">Rp <?= number_format($pembelian['total_harga'], 0, ',', '.') ?></td>
                        </tr>
                    </table>
                </div>
            </div>

        </div>
    </div>
    <div class="mb-5"></div>
</div>

<script>
    function printArea() {
        var printContents = document.getElementById('area-print').innerHTML;
        var originalContents = document.body.innerHTML;
        document.body.innerHTML = printContents;
        window.print();
        window.location.reload();
    }
</script>

<?= $this->endSection() ?>