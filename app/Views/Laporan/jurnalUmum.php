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
        border: 1px solid #000 !important;
        text-align: center;
        vertical-align: middle;
    }

    .table-custom tbody td {
        border: 1px solid #dee2e6;
        color: #333;
    }

    .table-custom tbody tr:nth-of-type(even) {
        background-color: #fff8e1;
    }

    .table-custom tbody tr:hover {
        background-color: #ffecb3;
    }

    /* BUTTONS */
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
</style>

<div class="header-gradient">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-sm-6">
                <h3 class="mb-0 fw-bold header-title">Jurnal Umum</h3>
                <p class="text-white-custom mb-0 opacity-75">Pencatatan transaksi keuangan harian</p>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Home</a></li>
                    <li class="breadcrumb-item active">Jurnal Umum</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid content-floating">

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success alert-dismissible fade show border-start border-5 border-success mb-3">
            <?= session()->getFlashdata('success') ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-lg mb-4" style="border-radius: 15px; border-top: none;">
        <div class="card-header bg-white border-bottom-0 pt-4 px-4">
            <h5 class="fw-bold text-dark"><i class="fas fa-filter me-2 text-primary"></i> Filter Data</h5>
        </div>
        <div class="card-body px-4 pb-4">
            <form method="get" action="<?= base_url('laporan/jurnalUmum') ?>">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label fw-bold small text-muted">Periode Cepat</label>
                        <select name="range" class="form-select shadow-sm" onchange="this.form.submit()">
                            <option value="" <?= empty($range) ? 'selected' : '' ?>>-- Manual / Hari Ini --</option>
                            <option value="3bulan" <?= ($range == '3bulan') ? 'selected' : '' ?>>3 Bulan Terakhir</option>
                            <option value="6bulan" <?= ($range == '6bulan') ? 'selected' : '' ?>>6 Bulan Terakhir</option>
                            <option value="1tahun" <?= ($range == '1tahun') ? 'selected' : '' ?>>1 Tahun Ini (Jan-Des)</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold small text-muted">Filter Hari/Minggu</label>
                        <div class="btn-group w-100" role="group">
                            <button type="submit" name="periode" value="hari_ini" class="btn btn-outline-secondary btn-sm">Hari Ini</button>
                            <button type="submit" name="periode" value="minggu_ini" class="btn btn-outline-secondary btn-sm">Minggu Ini</button>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-muted">Custom Tanggal</label>
                        <div class="input-group input-group-sm">
                            <input type="date" name="tanggal_mulai" class="form-control" value="<?= $tanggal_mulai ?>">
                            <span class="input-group-text">s/d</span>
                            <input type="date" name="tanggal_selesai" class="form-control" value="<?= $tanggal_selesai ?>">
                        </div>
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
            <div class="p-3 d-flex justify-content-between align-items-center bg-light border-bottom">
                <h6 class="m-0 fw-bold text-dark">
                    Periode: <span class="text-primary"><?= date('d M Y', strtotime($tanggal_mulai)) ?> s/d <?= date('d M Y', strtotime($tanggal_selesai)) ?></span>
                </h6>
                <div class="btn-group">
                    <?php $q = http_build_query($_GET); ?>
                    <a href="<?= base_url('laporan/cetakJurnalExcel?' . $q) ?>" class="btn btn-success btn-sm"><i class="fas fa-file-excel"></i> Excel</a>
                    <a href="<?= base_url('laporan/cetakJurnalPdf?' . $q) ?>" target="_blank" class="btn btn-danger btn-sm"><i class="fas fa-file-pdf"></i> PDF</a>

                    <button type="button" class="btn btn-secondary btn-sm dropdown-toggle ms-2" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-print"></i> Cetak Cepat
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <h6 class="dropdown-header">Cetak PDF</h6>
                        </li>
                        <li><a class="dropdown-item" target="_blank" href="<?= base_url('laporan/cetakJurnalPdf?range=3bulan') ?>">3 Bulan Terakhir</a></li>
                        <li><a class="dropdown-item" target="_blank" href="<?= base_url('laporan/cetakJurnalPdf?range=6bulan') ?>">6 Bulan Terakhir</a></li>
                        <li><a class="dropdown-item" target="_blank" href="<?= base_url('laporan/cetakJurnalPdf?range=1tahun') ?>">1 Tahun (Jan-Des)</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <h6 class="dropdown-header">Cetak Excel</h6>
                        </li>
                        <li><a class="dropdown-item" href="<?= base_url('laporan/cetakJurnalExcel?range=3bulan') ?>">3 Bulan Terakhir</a></li>
                        <li><a class="dropdown-item" href="<?= base_url('laporan/cetakJurnalExcel?range=6bulan') ?>">6 Bulan Terakhir</a></li>
                        <li><a class="dropdown-item" href="<?= base_url('laporan/cetakJurnalExcel?range=1tahun') ?>">1 Tahun (Jan-Des)</a></li>
                    </ul>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-custom text-nowrap mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th class="text-start">Keterangan</th>
                            <th>Ref</th>
                            <th class="text-end">Debet</th>
                            <th class="text-end">Kredit</th>
                            <th>Kode Akun</th>
                            <th class="text-start">Nama Akun</th>
                            <th class="text-start">Kategori</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($jurnal)): $no = 1;
                            foreach ($jurnal as $row):
                                // --- LOGIKA PENENTUAN KATEGORI (UPDATE) ---
                                $kategori = '-';
                                $header = $row['header_akun'] ?? substr($row['kode_akun'], 0, 1);

                                switch ($header) {
                                    case '1':
                                        $kategori = 'Aset';
                                        break;
                                    case '2':
                                        $kategori = 'Kewajiban';
                                        break;
                                    case '3':
                                        $kategori = 'Ekuitas';
                                        break;
                                    case '4':
                                        $kategori = 'Pendapatan';
                                        break;
                                    case '5':
                                        $kategori = 'Harga Pokok Penjualan';
                                        break; // Perbaikan
                                    case '6':
                                        $kategori = 'Beban Operasional';
                                        break;     // Perbaikan
                                    case '7':
                                        $kategori = 'Pendapatan Lain-lain';
                                        break;
                                    case '8':
                                        $kategori = 'Beban Lain-lain';
                                        break;
                                    default:
                                        $kategori = 'Lainnya';
                                        break;
                                }
                        ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td class="text-center"><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                                    <td class="text-start fw-bold"><?= esc($row['keterangan']) ?></td>
                                    <td class="text-center"><?= esc($row['id_transaksi']) ?></td>
                                    <td class="text-end"><?= ($row['debit'] != 0) ? number_format($row['debit'], 0, ',', '.') : '-' ?></td>
                                    <td class="text-end"><?= ($row['kredit'] != 0) ? number_format($row['kredit'], 0, ',', '.') : '-' ?></td>
                                    <td class="text-center text-muted"><?= esc($row['kode_akun']) ?></td>
                                    <td class="text-start text-muted"><?= esc($row['nama_akun']) ?></td>
                                    <td class="text-start small text-primary fw-bold"><?= $kategori ?></td>
                                </tr>
                            <?php endforeach;
                        else: ?>
                            <tr>
                                <td colspan="9" class="text-center py-4 text-muted">Tidak ada data transaksi.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>