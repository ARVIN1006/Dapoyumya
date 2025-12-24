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

    .bg-subtotal {
        background-color: #d1ecf1;
        font-weight: bold;
    }

    .bg-total {
        background-color: #d4edda;
        font-weight: bold;
        font-size: 1.1em;
        border-top: 2px solid #28a745;
    }

    .bg-divider {
        background-color: #f8f9fa;
        font-weight: bold;
        text-transform: uppercase;
        color: #6c757d;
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
                <h3 class="mb-0 fw-bold header-title">Laporan Laba Rugi</h3>
                <p class="text-white-custom mb-0 opacity-75">Ringkasan pendapatan dan beban perusahaan</p>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Home</a></li>
                    <li class="breadcrumb-item active">Laba Rugi</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid content-floating">

    <div class="card shadow-lg mb-4" style="border-radius: 15px; border-top: none;">
        <div class="card-body p-4">
            <form method="get" action="<?= base_url('laporan/labaRugi') ?>" id="filterForm">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label fw-bold text-muted small">Pilih Periode Cepat</label>
                        <select name="range" id="rangeSelect" class="form-select shadow-sm" onchange="this.form.submit()">
                            <option value="" <?= empty($range) ? 'selected' : '' ?>>-- Manual --</option>
                            <option value="3bulan" <?= ($range == '3bulan') ? 'selected' : '' ?>>3 Bulan Terakhir</option>
                            <option value="6bulan" <?= ($range == '6bulan') ? 'selected' : '' ?>>6 Bulan Terakhir</option>
                            <option value="1tahun" <?= ($range == '1tahun') ? 'selected' : '' ?>>1 Tahun Ini (Jan-Des)</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold text-muted small">Dari Tanggal</label>
                        <input type="date" name="start_date" id="startDateInput" class="form-control shadow-sm" value="<?= $start_date ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold text-muted small">Sampai Tanggal</label>
                        <input type="date" name="end_date" id="endDateInput" class="form-control shadow-sm" value="<?= $end_date ?>">
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-custom-blue w-100 shadow-sm"><i class="fas fa-search"></i> Tampilkan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-lg" style="border-top: 3px solid #abababff; border-radius: 15px;">
        <div class="card-body p-0">
            <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h6 class="m-0 fw-bold text-dark">
                    Periode: <span class="text-primary"><?= date('d M Y', strtotime($start_date)) ?> s/d <?= date('d M Y', strtotime($end_date)) ?></span>
                </h6>

                <div class="btn-group">
                    <?php $q = http_build_query($_GET); ?>
                    <a href="<?= base_url('laporan/cetakLabaRugiExcel?' . $q) ?>" class="btn btn-success btn-sm"><i class="fas fa-file-excel"></i> Excel (View)</a>
                    <a href="<?= base_url('laporan/cetakLabaRugiPdf?' . $q) ?>" target="_blank" class="btn btn-danger btn-sm"><i class="fas fa-file-pdf"></i> PDF (View)</a>

                    <button type="button" class="btn btn-secondary btn-sm dropdown-toggle ms-2" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-print"></i> Cetak Cepat
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <h6 class="dropdown-header">Cetak PDF</h6>
                        </li>
                        <li><a class="dropdown-item" target="_blank" href="<?= base_url('laporan/cetakLabaRugiPdf?range=3bulan') ?>">3 Bulan Terakhir</a></li>
                        <li><a class="dropdown-item" target="_blank" href="<?= base_url('laporan/cetakLabaRugiPdf?range=6bulan') ?>">6 Bulan Terakhir</a></li>
                        <li><a class="dropdown-item" target="_blank" href="<?= base_url('laporan/cetakLabaRugiPdf?range=1tahun') ?>">1 Tahun (Jan-Des)</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <h6 class="dropdown-header">Cetak Excel</h6>
                        </li>
                        <li><a class="dropdown-item" href="<?= base_url('laporan/cetakLabaRugiExcel?range=3bulan') ?>">3 Bulan Terakhir</a></li>
                        <li><a class="dropdown-item" href="<?= base_url('laporan/cetakLabaRugiExcel?range=6bulan') ?>">6 Bulan Terakhir</a></li>
                        <li><a class="dropdown-item" href="<?= base_url('laporan/cetakLabaRugiExcel?range=1tahun') ?>">1 Tahun (Jan-Des)</a></li>
                    </ul>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th>KETERANGAN</th>
                            <th width="25%" class="text-end">JUMLAH (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="bg-divider">
                            <td>I. PENDAPATAN</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>Penjualan Bersih</td>
                            <td class="text-end"><?= number_format($pendapatan, 0, ',', '.') ?></td>
                        </tr>

                        <tr class="bg-divider">
                            <td>II. HARGA POKOK PENJUALAN</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>Beban Pokok Penjualan</td>
                            <td class="text-end text-danger">(<?= number_format($hpp, 0, ',', '.') ?>)</td>
                        </tr>

                        <tr class="bg-subtotal">
                            <td>LABA KOTOR</td>
                            <td class="text-end"><?= number_format($laba_kotor, 0, ',', '.') ?></td>
                        </tr>

                        <tr class="bg-divider">
                            <td>III. BEBAN OPERASIONAL</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>Beban Gaji & Upah</td>
                            <td class="text-end"><?= number_format($beban_gaji, 0, ',', '.') ?></td>
                        </tr>
                        <?php if (!empty($detail_beban_umum)): foreach ($detail_beban_umum as $row): ?>
                                <tr>
                                    <td><?= esc($row['nama_akun']) ?></td>

                                    <td class="text-end"><?= number_format($row['nilai'], 0, ',', '.') ?></td>
                                </tr>
                        <?php endforeach;
                        endif; ?>

                        <tr class="fw-bold text-muted" style="border-top: 2px solid #dee2e6;">
                            <td>Total Beban Operasional</td>
                            <td class="text-end text-danger">(<?= number_format($total_beban_operasional, 0, ',', '.') ?>)</td>
                        </tr>

                        <tr class="bg-total">
                            <td>LABA BERSIH (SEBELUM PAJAK)</td>
                            <td class="text-end"><?= number_format($laba_bersih, 0, ',', '.') ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const rangeSelect = document.getElementById('rangeSelect');
        const startDateInput = document.getElementById('startDateInput');
        const endDateInput = document.getElementById('endDateInput');

        // Fungsi Reset
        function resetRange() {
            if (rangeSelect) {
                rangeSelect.value = "";
            }
        }

        if (startDateInput) startDateInput.addEventListener('change', resetRange);
        if (endDateInput) endDateInput.addEventListener('change', resetRange);
    });
</script>

<?= $this->endSection() ?>