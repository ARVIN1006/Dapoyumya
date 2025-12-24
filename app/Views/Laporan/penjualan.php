<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<style>
    .table-custom thead th {
        background-color: #3c2512ff;
        color: white;
        font-weight: 600;
        text-transform: uppercase;
        border: 1px solid #000 !important;
        padding: 10px;
        font-size: 0.85rem;
    }

    .table-custom tbody td {
        border: 1px solid #dee2e6;
        padding: 8px 10px;
        font-size: 0.9rem;
    }

    .bg-total-row td {
        background-color: #d4edda;
        font-weight: bold;
        font-size: 1.1em;
        border-top: 2px solid #28a745 !important;
        color: #155724;
    }

    .btn-custom-blue {
        background-color: #0c3c61;
        border-color: #0c3c61;
        color: white;
    }

    .btn-detail {
        background-color: #17a2b8;
        color: white;
        border: none;
        padding: 5px 10px;
        border-radius: 4px;
        font-size: 12px;
        cursor: pointer;
    }
</style>

<div class="header-gradient">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-sm-6">
                <h3 class="mb-0 fw-bold header-title">Laporan Penjualan</h3>
                <p class="text-white-custom mb-0 opacity-75">Ringkasan transaksi penjualan (Status Selesai & Lunas)</p>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Home</a></li>
                    <li class="breadcrumb-item active">Laporan Penjualan</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid content-floating">

    <div class="card shadow-lg mb-4" style="border-radius: 15px; border-top: 3px solid #abababff;">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3">Filter Periode Penjualan</h5>
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted">Periode Cepat</label>
                    <select name="range" class="form-select shadow-sm" onchange="this.form.submit()">
                        <option value="" <?= empty($range) ? 'selected' : '' ?>>-- Manual --</option>
                        <option value="3bulan" <?= ($range == '3bulan') ? 'selected' : '' ?>>3 Bulan Terakhir</option>
                        <option value="6bulan" <?= ($range == '6bulan') ? 'selected' : '' ?>>6 Bulan Terakhir</option>
                        <option value="1tahun" <?= ($range == '1tahun') ? 'selected' : '' ?>>1 Tahun Ini (Jan-Des)</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted">Dari Tanggal</label>
                    <input type="date" name="start_date" class="form-control" value="<?= esc($start_date) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted">Sampai Tanggal</label>
                    <input type="date" name="end_date" class="form-control" value="<?= esc($end_date) ?>">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-custom-blue w-100">Tampilkan</button>
                </div>
            </form>
            <small class="text-muted mt-2 d-block">*Hanya menampilkan transaksi dengan status **Selesai** dan **Lunas**.</small>
        </div>
    </div>

    <div class="action-button-group d-flex justify-content-end mb-3 align-items-center">
        <h6 class="mb-0 me-3 fw-bold text-dark">Periode: <span class="text-primary"><?= date('d M Y', strtotime($start_date)) ?> s/d <?= date('d M Y', strtotime($end_date)) ?></span></h6>

        <div class="btn-group">
            <a href="<?= base_url('laporan/cetakPenjualanExcel') . '?start_date=' . $start_date . '&end_date=' . $end_date . '&range=' . ($range ?? '') ?>" class="btn btn-success btn-sm">
                <i class="fas fa-file-excel"></i> Excel
            </a>
            <a href="<?= base_url('laporan/cetakPenjualanPdf') . '?start_date=' . $start_date . '&end_date=' . $end_date . '&range=' . ($range ?? '') ?>" target="_blank" class="btn btn-danger btn-sm">
                <i class="fas fa-file-pdf"></i> PDF
            </a>

            <button type="button" class="btn btn-secondary btn-sm dropdown-toggle ms-2" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-print"></i> Cetak Cepat
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <h6 class="dropdown-header">Cetak PDF</h6>
                </li>
                <li><a class="dropdown-item" target="_blank" href="<?= base_url('laporan/cetakPenjualanPdf?range=3bulan') ?>">3 Bulan Terakhir</a></li>
                <li><a class="dropdown-item" target="_blank" href="<?= base_url('laporan/cetakPenjualanPdf?range=6bulan') ?>">6 Bulan Terakhir</a></li>
                <li><a class="dropdown-item" target="_blank" href="<?= base_url('laporan/cetakPenjualanPdf?range=1tahun') ?>">1 Tahun (Jan-Des)</a></li>
                <li>
                    <hr class="dropdown-divider">
                </li>
                <li>
                    <h6 class="dropdown-header">Cetak Excel</h6>
                </li>
                <li><a class="dropdown-item" href="<?= base_url('laporan/cetakPenjualanExcel?range=3bulan') ?>">3 Bulan Terakhir</a></li>
                <li><a class="dropdown-item" href="<?= base_url('laporan/cetakPenjualanExcel?range=6bulan') ?>">6 Bulan Terakhir</a></li>
                <li><a class="dropdown-item" href="<?= base_url('laporan/cetakPenjualanExcel?range=1tahun') ?>">1 Tahun (Jan-Des)</a></li>
            </ul>
        </div>
    </div>

    <div class="card shadow-lg" style="border-top: 3px solid #abababff; border-radius: 15px;">
        <div class="card-body p-4">
            <?php if (empty($penjualan)): ?>
                <div class="alert alert-info text-center">Tidak ada data penjualan pada periode ini.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table-custom w-100">
                        <thead>
                            <tr>
                                <th width="15%">Tanggal</th>
                                <th width="15%">No. Nota</th>
                                <th width="30%">Pelanggan</th>
                                <th width="15%">Metode Bayar</th>
                                <th width="15%" class="text-right">Total Belanja (Rp)</th>
                                <th width="10%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($penjualan as $row): ?>
                                <tr>
                                    <td><?= date('d-m-Y H:i', strtotime($row['tanggal_penjualan'])) ?></td>
                                    <td><?= esc($row['kode_penjualan']) ?></td>
                                    <td><?= esc($row['nama_pelanggan'] ?? 'Umum') ?></td>
                                    <td><?= esc($row['metode_bayar']) ?></td>
                                    <td class="text-right fw-bold"><?= number_format($row['grand_total'], 0, ',', '.') ?></td>
                                    <td class="text-center">
                                        <button type="button" class="btn-detail"
                                            onclick="showDetail(<?= $row['penjualan_id'] ?>, '<?= $row['kode_penjualan'] ?>')">
                                            <i class="fas fa-eye"></i> Detail
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr class="bg-total-row">
                                <td colspan="4" class="text-right">GRAND TOTAL OMZET:</td>
                                <td class="text-right">Rp <?= number_format($grand_total, 0, ',', '.') ?></td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title">Detail Transaksi: <span id="modalKodePenjualan" class="fw-bold"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="loadingSpinner" class="text-center py-4">
                    <div class="spinner-border text-primary" role="status"></div>
                    <p class="mt-2">Memuat data...</p>
                </div>

                <table class="table table-bordered table-striped" id="tabelDetail" style="display:none;">
                    <thead>
                        <tr class="table-primary">
                            <th>Produk</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-right">Harga Satuan</th>
                            <th class="text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody id="modalBodyContent">
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
    function showDetail(id, kode) {
        // ... Script tetap sama seperti file asli
        $('#modalKodePenjualan').text(kode);
        var myModal = new bootstrap.Modal(document.getElementById('detailModal'));
        myModal.show();
        $('#loadingSpinner').show();
        $('#tabelDetail').hide();
        $('#modalBodyContent').empty();
        $.ajax({
            url: '<?= base_url('laporan/getDetailPenjualanJson') ?>/' + id,
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                let html = '';
                if (data.length > 0) {
                    data.forEach(function(item) {
                        let harga = new Intl.NumberFormat('id-ID').format(item.harga_jual);
                        let subtotal = new Intl.NumberFormat('id-ID').format(item.subtotal);
                        html += `<tr><td>${item.nama_produk}</td><td class="text-center">${item.jumlah}</td><td class="text-right">Rp ${harga}</td><td class="text-right fw-bold">Rp ${subtotal}</td></tr>`;
                    });
                } else {
                    html = '<tr><td colspan="4" class="text-center">Tidak ada detail item.</td></tr>';
                }
                $('#modalBodyContent').html(html);
                $('#loadingSpinner').hide();
                $('#tabelDetail').fadeIn();
            },
            error: function() {
                $('#loadingSpinner').hide();
                alert('Gagal mengambil data detail.');
            }
        });
    }
</script>

<?= $this->endSection(); ?>