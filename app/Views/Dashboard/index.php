<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    .small-box {
        border-radius: 10px;
        position: relative;
        display: block;
        margin-bottom: 0;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        color: #fff;
        padding: 20px;
        height: 100%;
    }

    .small-box .inner h3 {
        font-size: 2rem;
        font-weight: bold;
        margin: 0 0 10px 0;
        white-space: nowrap;
    }

    .small-box .inner p {
        font-size: 0.9rem;
        margin-bottom: 0;
        opacity: 0.9;
    }

    .small-box .icon {
        position: absolute;
        top: 15px;
        right: 20px;
        z-index: 0;
        font-size: 50px;
        color: rgba(0, 0, 0, 0.15);
    }

    .header-gradient {
        /* Gradasi 3 Warna: Merah Tua -> Oranye -> Kuning Emas */
        background: linear-gradient(135deg, #ffcc33 0%, #f6731cff 50%, #740000 98%);
        padding: 40px 30px 140px 30px;
        border-radius: 0 0 30px 30px;
        margin: -20px -25px 30px -25px;
        box-shadow: 0 4px 15px rgba(116, 0, 0, 0.4);
        position: relative;
        z-index: 1;
    }

    .header-title {
        color: #fff;
        text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.2);
    }

    .text-white-50-custom {
        color: rgba(41, 41, 41, 0.85) !important;
    }

    .white-wrapper {
        background-color: #fff;
        border-radius: 20px;
        padding: 25px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        margin-top: -135px;

        margin-bottom: 20px;
        position: relative;
        z-index: 2;
    }

    .bg-info-custom {
        background: linear-gradient(45deg, #1b5da9ff, #454242ff);
    }

    .bg-success-custom {
        background: linear-gradient(45deg, #0e862aff, #454242ff);
    }

    .bg-warning-custom {
        background: linear-gradient(45deg, #1b5da9ff, #454242ff);
        color: #fff !important;
    }

    .bg-danger-custom {
        background: linear-gradient(45deg, #a51322ff, #454242ff);
    }

    .bg-orange-custom {
        background: linear-gradient(45deg, #9a591cff, #454242ff);
        color: #fff;
    }

    .card-dashboard {
        border: none;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }
</style>

<div class="container-fluid">

    <div class="header-gradient">
        <div class="row align-items-center">
            <div class="col-sm-8">
                <h3 class="mb-1 fw-bold header-title">Dashboard Dapoyumya</h3>
                <p class="text-white-50-custom mb-0">
                    <i class="far fa-calendar-alt me-2"></i>Ringkasan aktivitas bulan ini (<?= date('F Y') ?>)
                </p>
            </div>
            <div class="col-sm-4 text-end d-none d-sm-block">
                <i class="fas fa-utensils text-white-50-custom fa-4x" style="opacity: 0.2;"></i>
            </div>
        </div>
    </div>

    <div class="white-wrapper">
        <h5 class="fw-bold mb-3 text-secondary border-bottom pb-2">
            <i class="fas fa-tachometer-alt me-2"></i>Ikhtisar Keuangan
        </h5>

        <div class="row g-3">
            <div class="col-lg-3 col-6">
                <div class="small-box bg-success-custom">
                    <div class="inner">
                        <h3><?= number_format($pendapatan, 0, ',', '.') ?></h3>
                        <p>Pendapatan (Bulan Ini)</p>
                    </div>
                    <div class="icon"><i class="fas fa-cash-register"></i></div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-danger-custom">
                    <div class="inner">
                        <h3><?= number_format($pengeluaran, 0, ',', '.') ?></h3>
                        <p>Pengeluaran (Bulan Ini)</p>
                    </div>
                    <div class="icon"><i class="fas fa-shopping-cart"></i></div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box <?= $laba >= 0 ? 'bg-info-custom' : 'bg-warning-custom' ?>">
                    <div class="inner">
                        <h3><?= number_format($laba, 0, ',', '.') ?></h3>
                        <p>Estimasi Laba</p>
                    </div>
                    <div class="icon"><i class="fas fa-chart-line"></i></div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-orange-custom">
                    <div class="inner">
                        <h3><?= $transaksi_hari_ini ?></h3>
                        <p>Transaksi Hari Ini</p>
                    </div>
                    <div class="icon"><i class="fas fa-receipt"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-md-8">
            <div class="card card-dashboard h-100">
                <div class="card-header bg-white border-bottom-0">
                    <h5 class="fw-bold mb-0">
                        <i class="fas fa-chart-area me-2" style="color: #0e862a;"></i>
                        Tren Pendapatan (7 Hari Terakhir)
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="salesChart" style="height: 300px; width: 100%;"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-dashboard h-100">
                <div class="card-header bg-white border-bottom-0">
                    <h5 class="fw-bold mb-0 text-danger"><i class="fas fa-exclamation-triangle me-2"></i>Stok Menipis</h5>
                </div>
                <div class="card-body p-0">
                    <?php if (empty($stok_menipis)): ?>
                        <div class="text-center p-4 text-muted">
                            <i class="fas fa-check-circle fa-2x mb-2 text-success"></i><br>
                            Semua stok aman!
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Produk</th>
                                        <th class="text-center">Sisa</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($stok_menipis as $item): ?>
                                        <tr>
                                            <td><?= esc($item['nama_produk']) ?></td>
                                            <td class="text-center">
                                                <span class="badge bg-danger"><?= $item['stok'] ?></span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="card-footer bg-white text-center border-top-0">
                    <a href="<?= base_url('produk') ?>" class="text-decoration-none small">Lihat Semua Produk &rarr;</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const ctx = document.getElementById('salesChart').getContext('2d');
    const salesChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode($chart_tanggal) ?>,
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: <?= json_encode($chart_total) ?>,
                backgroundColor: '#0e862a33',
                borderColor: '#0e862a',
                pointBorderColor: '#0e862a',

                borderWidth: 2,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#fff',
                pointRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });
</script>

<?= $this->endSection() ?>