<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

    body {
        font-family: 'Poppins', sans-serif !important;
    }

    .btn-custom-outline {
        color: #0c3c61;
        border-color: #0c3c61;
        background-color: transparent;
        font-weight: 500;
    }

    .btn-check:checked+.btn-custom-outline,
    .btn-custom-outline:hover {
        background-color: #0c3c61;
        color: white;
        border-color: #0c3c61;
    }

    .btn-cetak-large {
        transition: 0.3s;
        border: none;
        color: white;
        font-weight: 500;
    }

    .btn-cetak-large:hover {
        filter: brightness(90%);
        transform: translateY(-3px);
    }

    .bg-grey-dark {
        background-color: #5f5f60;
    }

    .bg-grey-medium {
        background-color: #8b8b8b;
    }

    .bg-grey-light {
        background-color: #bbbbbb;
    }

    .bg-grey-lighter {
        background-color: #dadada;
        color: #333 !important;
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
                <h3 class="mb-0 fw-bold header-title">Laporan Pembelian & Stok</h3>
                <p class="text-white-custom mb-0 opacity-75">Cetak laporan transaksi dan stok bahan baku</p>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Home</a></li>
                    <li class="breadcrumb-item active">Laporan Pembelian</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid content-floating">
    <div class="card shadow-lg" style="border-top: 3px solid #abababff; border-radius: 15px;">
        <div class="card-header bg-white border-bottom-0 pt-4 px-4">
            <h5 class="fw-bold text-dark"><i class="fas fa-print me-2 text-primary"></i> Filter & Cetak Laporan</h5>
        </div>
        <div class="card-body px-4 pb-4">

            <form method="get" action="<?= base_url('laporan/cetak_pembelian') ?>" target="_blank">

                <div class="mb-4">
                    <label class="form-label fw-bold text-muted mb-3">PILIH PERIODE WAKTU</label>
                    <div class="btn-group w-100 shadow-sm mb-3" role="group">
                        <input type="radio" class="btn-check" name="periode" id="p_hari" value="hari_ini" checked onclick="toggleFilter('hari')">
                        <label class="btn btn-custom-outline" for="p_hari">Hari Ini</label>

                        <input type="radio" class="btn-check" name="periode" id="p_minggu" value="minggu_ini" onclick="toggleFilter('minggu')">
                        <label class="btn btn-custom-outline" for="p_minggu">Minggu Ini</label>

                        <input type="radio" class="btn-check" name="periode" id="p_bulan" value="bulan" onclick="toggleFilter('bulan')">
                        <label class="btn btn-custom-outline" for="p_bulan">Bulanan</label>

                        <input type="radio" class="btn-check" name="periode" id="p_tahun" value="tahun" onclick="toggleFilter('tahun')">
                        <label class="btn btn-custom-outline" for="p_tahun">Tahunan</label>

                        <input type="radio" class="btn-check" name="periode" id="p_custom" value="custom" onclick="toggleFilter('custom')">
                        <label class="btn btn-custom-outline" for="p_custom">Custom Tanggal</label>
                    </div>

                    <div id="filter_container">
                        <div class="row g-2 d-none" id="filter_bulan_row">
                            <div class="col-md-6">
                                <select name="filter_bulan" class="form-select bg-light">
                                    <option value="">-- Pilih Bulan --</option>
                                    <?php $bulan = [1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'];
                                    foreach ($bulan as $k => $v) echo "<option value='$k'>$v</option>"; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <select name="filter_tahun" class="form-select bg-light">
                                    <option value="">-- Pilih Tahun --</option>
                                    <?php foreach ($data_tahun as $t) echo "<option value='$t'>$t</option>"; ?>
                                </select>
                            </div>
                        </div>
                        <div class="row g-2 d-none" id="filter_tahun_row">
                            <div class="col-md-12">
                                <select name="filter_tahun" class="form-select bg-light">
                                    <option value="">-- Pilih Tahun --</option>
                                    <?php foreach ($data_tahun as $t) echo "<option value='$t'>$t</option>"; ?>
                                </select>
                            </div>
                        </div>
                        <div class="row g-2 d-none" id="filter_custom_row">
                            <div class="col-md-6">
                                <input type="date" name="tanggal_mulai" class="form-control bg-light">
                            </div>
                            <div class="col-md-6">
                                <input type="date" name="tanggal_selesai" class="form-control bg-light">
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="text-muted opacity-25">

                <div class="mb-2">
                    <label class="form-label fw-bold text-muted mb-3">PILIH JENIS LAPORAN (PDF)</label>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <button type="submit" name="jenis_laporan" value="full" class="btn btn-cetak-large bg-grey-dark w-100 py-3 shadow-sm rounded-3">
                                <i class="fas fa-file-alt fa-2x mb-2"></i><br>Laporan Lengkap
                            </button>
                        </div>
                        <div class="col-md-3">
                            <button type="submit" name="jenis_laporan" value="pemasok" class="btn btn-cetak-large bg-grey-medium w-100 py-3 shadow-sm rounded-3">
                                <i class="fas fa-truck fa-2x mb-2"></i><br>Data Pemasok
                            </button>
                        </div>
                        <div class="col-md-3">
                            <button type="submit" name="jenis_laporan" value="pembelian" class="btn btn-cetak-large bg-grey-light w-100 py-3 shadow-sm rounded-3">
                                <i class="fas fa-shopping-cart fa-2x mb-2"></i><br>Transaksi Beli
                            </button>
                        </div>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
    function toggleFilter(type) {
        document.getElementById('filter_bulan_row').classList.add('d-none');
        document.getElementById('filter_tahun_row').classList.add('d-none');
        document.getElementById('filter_custom_row').classList.add('d-none');

        if (type === 'bulan') document.getElementById('filter_bulan_row').classList.remove('d-none');
        else if (type === 'tahun') document.getElementById('filter_tahun_row').classList.remove('d-none');
        else if (type === 'custom') document.getElementById('filter_custom_row').classList.remove('d-none');
    }
</script>

<?= $this->endSection() ?>