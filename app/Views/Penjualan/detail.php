<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

    body {
        font-family: 'Poppins', sans-serif !important;
    }

    /* 2. STYLE INVOICE */
    .invoice-card {
        background: white;
        padding: 40px;
        max-width: 850px;
        margin: 0 auto;
        border-radius: 8px;
        border: 1px solid #eee;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        color: #333;
    }

    /* Header Invoice */
    .invoice-header {
        display: flex;
        justify-content: space-between;
        margin-bottom: 30px;
        border-bottom: 3px solid #3c2512;
        /* Aksen Coklat Tua */
        padding-bottom: 20px;
    }

    /* Tabel Invoice */
    .table-invoice {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    .table-invoice th,
    .table-invoice td {
        padding: 12px;
        border-bottom: 1px solid #f0f0f0;
    }

    .table-invoice th {
        background-color: #f8f9fa;
        font-weight: 600;
        text-align: left;
        color: #000;
        text-transform: uppercase;
        font-size: 0.85rem;
    }

    /* Status Lunas */
    .status-lunas {
        border: 2px solid #198754;
        color: #198754;
        padding: 5px 15px;
        font-weight: bold;
        border-radius: 50px;
        text-transform: uppercase;
        display: inline-block;
        margin-top: 10px;
        font-size: 0.8rem;
        letter-spacing: 1px;
    }

    /* 3. BREADCRUMB PUTIH */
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
                <h3 class="mb-0 fw-bold header-title">Detail Transaksi</h3>
                <p class="text-white-custom mb-0 opacity-75">Lihat detail dan cetak invoice penjualan</p>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Home</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('penjualan') ?>">Penjualan</a></li>
                    <li class="breadcrumb-item active">Invoice</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid content-floating">

    <div class="row mb-4 justify-content-center">
        <div class="col-md-8 text-center">
            <div class="card shadow-sm border-0 d-inline-block p-2 rounded-pill bg-white">
                <a href="<?= base_url('penjualan') ?>" class="btn btn-secondary rounded-pill px-4 me-2">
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

            <div class="invoice-header">
                <div>
                    <h2 style="margin: 0; font-weight: 800; letter-spacing: 1px; color: #740000;">DAPOYUMYA</h2>
                    <p style="margin: 5px 0 0; font-size: 14px; color: #555;">
                        Jl. Tiban Impian No. 28, Batam<br>
                        Kepulauan Riau - Indonesia<br>
                        HP: 0813-7132-9678
                    </p>
                </div>
                <div style="text-align: right;">
                    <h3 style="margin: 0; color: #333;">INVOICE</h3>
                    <h4 style="margin: 5px 0; color: #000;"><?= esc($penjualan['kode_penjualan']) ?></h4>
                    <p style="margin: 0; font-size: 14px;">
                        <?= date('d F Y', strtotime($penjualan['tanggal_penjualan'])) ?>
                    </p>
                    <div class="status-lunas">
                        <?= esc($penjualan['status_pembayaran'] ?? 'Lunas') ?>
                    </div>
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <strong style="font-size: 16px;">Kepada Yth:</strong><br>
                <span style="font-size: 18px; font-weight: 600;">
                    <?= !empty($penjualan['nama_pelanggan']) ? esc($penjualan['nama_pelanggan']) : 'Pelanggan Umum' ?>
                </span><br>
                <?php if (!empty($penjualan['no_hp'])): ?>
                    <span><?= esc($penjualan['no_hp']) ?></span><br>
                <?php endif; ?>
                <?php if (!empty($penjualan['alamat'])): ?>
                    <span style="color: #666; font-size: 14px;"><?= esc($penjualan['alamat']) ?></span>
                <?php endif; ?>
            </div>

            <table class="table-invoice">
                <thead>
                    <tr>
                        <th style="width: 50%;">Produk</th>
                        <th style="text-align: right;">Harga</th>
                        <th style="text-align: center;">Qty</th>
                        <th style="text-align: right;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($detail as $item): ?>
                        <tr>
                            <td>
                                <strong style="color: #000;"><?= esc($item['nama_produk']) ?></strong>
                            </td>
                            <td style="text-align: right;">Rp <?= number_format($item['harga_jual'], 0, ',', '.') ?></td>
                            <td style="text-align: center;"><?= $item['jumlah'] ?></td>
                            <td style="text-align: right; font-weight: bold;">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div style="margin-top: 20px; display: flex; justify-content: flex-end;">
                <div style="width: 300px;">
                    <table style="width: 100%;">
                        <tr>
                            <td style="padding: 5px; text-align: right;">Subtotal:</td>
                            <td style="padding: 5px; text-align: right; font-weight: bold;">Rp <?= number_format($penjualan['total_belanja'], 0, ',', '.') ?></td>
                        </tr>
                        <?php if ($penjualan['biaya_ongkir'] > 0): ?>
                            <tr>
                                <td style="padding: 5px; text-align: right;">Ongkir:</td>
                                <td style="padding: 5px; text-align: right; font-weight: bold;">Rp <?= number_format($penjualan['biaya_ongkir'], 0, ',', '.') ?></td>
                            </tr>
                        <?php endif; ?>
                        <tr>
                            <td style="padding: 10px 5px; text-align: right; border-top: 2px solid #333; font-size: 18px; font-weight: 800;">TOTAL:</td>
                            <td style="padding: 10px 5px; text-align: right; border-top: 2px solid #333; font-size: 18px; font-weight: 800; color: #000;">
                                Rp <?= number_format($penjualan['grand_total'], 0, ',', '.') ?>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <div style="margin-top: 40px; padding-top: 20px; border-top: 1px dashed #ccc; text-align: center; font-size: 12px; color: #777;">
                <p style="margin: 0;">Metode Pembayaran: <strong><?= esc($penjualan['metode_bayar']) ?></strong></p>
                <p style="margin: 5px 0;">Terima kasih telah berbelanja di Dapoyumya. Barang yang sudah dibeli tidak dapat ditukar.</p>
            </div>

        </div>
    </div>

    <div class="mb-5"></div>
</div>

<script>
    function printArea() {
        // 1. Ambil isi HTML dari area invoice saja
        var printContents = document.getElementById('area-print').innerHTML;
        var originalContents = document.body.innerHTML;

        // 2. Timpa seluruh halaman web dengan isi invoice
        document.body.innerHTML = printContents;

        // 3. Panggil perintah cetak browser
        window.print();

        // 4. Kembalikan halaman seperti semula (Reload) agar Layout Web balik lagi
        window.location.reload();
    }
</script>

<?= $this->endSection() ?>