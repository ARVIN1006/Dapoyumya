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
    .btn,
    small,
    label,
    input,
    select,
    textarea {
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
        text-align: center;
        white-space: nowrap;
    }

    .table-custom tbody td {
        vertical-align: middle !important;
        font-size: 0.9rem;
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

    .btn-custom-add {
        background-color: #0c3c61;
        border-color: #0c3c61;
        color: white;
    }

    .btn-custom-add:hover {
        background-color: #092a45;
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
                <h3 class="mb-0 fw-bold header-title">Data Pengeluaran Operasional</h3>
                <p class="text-white-custom mb-0 opacity-75">Kelola biaya operasional, listrik, gaji, dan lainnya</p>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Home</a></li>
                    <li class="breadcrumb-item active">Pengeluaran</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid content-floating">

    <div class="card shadow-lg" style="border-top: 3px solid #abababff; border-radius: 15px;">
        <div class="card-body">

            <div class="mb-3">
                <button class="btn btn-custom-add shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    <i class="fas fa-plus me-1"></i> Tambah Pengeluaran
                </button>
            </div>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert" style="border-left: 5px solid #28a745;">
                    <i class="fas fa-check-circle me-2"></i> <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-custom text-nowrap mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Kode</th>
                            <th>Kategori</th>
                            <th>Nama Pengeluaran</th>
                            <th>Status</th>
                            <th class="text-end">Total (Rp)</th>
                            <th>Rincian / Durasi</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($pengeluaran)): ?>
                            <?php $no = 1;
                            foreach ($pengeluaran as $p): ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td class="text-center"><?= date('d/m/Y', strtotime($p['tanggal'])) ?></td>
                                    <td class="text-center fw-bold text-primary"><?= esc($p['kode_pengeluaran']) ?></td>
                                    <td class="text-center"><span class="badge bg-info text-dark"><?= esc($p['kategori']) ?></span></td>
                                    <td><?= esc($p['nama_pengeluaran']) ?></td>

                                    <td class="text-center">
                                        <?php if (($p['status'] ?? 'Lunas') == 'Lunas'): ?>
                                            <span class="badge bg-success">Lunas</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Belum Lunas</span>
                                            <?php $sisa = $p['total_pengeluaran'] - $p['jumlah_dibayar']; ?>
                                            <small class="d-block text-danger fw-bold" style="font-size: 0.7rem;">
                                                Sisa: Rp<?= number_format($sisa, 0, ',', '.') ?>
                                            </small>
                                        <?php endif; ?>
                                    </td>

                                    <td class="text-end fw-bold text-dark">Rp<?= number_format($p['total_pengeluaran'], 0, ',', '.') ?></td>

                                    <td class="text-center small">
                                        <?php if (!empty($p['durasi'])): ?>
                                            <span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i> <?= esc($p['durasi']) ?></span>
                                        <?php elseif (!empty($p['satuan'])): ?>
                                            <span class="text-muted"><?= floatval($p['jumlah']) ?> <?= esc($p['satuan']) ?></span>
                                        <?php else: ?> - <?php endif; ?>
                                    </td>

                                    <td class="text-center">
                                        <div class="btn-group">
                                            <button class="btn btn-info btn-sm text-white shadow-sm" data-bs-toggle="modal" data-bs-target="#modalDetail<?= $p['pengeluaran_id'] ?>" title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </button>

                                            <button class="btn btn-warning btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $p['pengeluaran_id'] ?>">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <a href="<?= base_url('pengeluaran/delete/' . $p['pengeluaran_id']) ?>" class="btn btn-danger btn-sm shadow-sm" onclick="return confirm('Hapus data ini?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="text-center py-4 text-muted">Belum ada data pengeluaran.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header text-white" style="background-color: #0c3c61ff;">
                <h5 class="modal-title">Input Pengeluaran Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('pengeluaran/save') ?>" method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Kode (Auto)</label>
                            <input type="text" class="form-control bg-light" name="kode_pengeluaran" value="<?= $kode_otomatis ?>" readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="tanggal" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Kategori <span class="text-danger">*</span></label>
                            <select name="kategori" class="form-select" id="kategori_add" onchange="toggleInput('add')" required>
                                <option value="">-- Pilih --</option>
                                <?php $cats = ['Operasional', 'Listrik', 'Gas', 'Air', 'Transportasi', 'Marketing', 'Sewa', 'Lain-lain'];
                                foreach ($cats as $c): echo "<option value='$c'>$c</option>";
                                endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-12 d-none" id="div_durasi_add">
                            <label class="form-label fw-bold text-primary">Durasi <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" class="form-control" name="durasi_angka" placeholder="1">
                                <select name="durasi_satuan" class="form-select">
                                    <option value="Bulan">Bulan</option>
                                    <option value="Minggu">Minggu</option>
                                    <option value="Hari">Hari</option>
                                    <option value="Tahun">Tahun</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-bold">Nama Pengeluaran <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="nama_pengeluaran" placeholder="Contoh: Sewa Ruko / Listrik Toko" required>
                        </div>

                        <div class="row mt-2">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Metode Bayar</label>
                                <select name="metode_pembayaran" class="form-select" required>
                                    <?php $methods = ['Cash', 'Transfer', 'QRIS', 'Dana', 'Gopay', 'ShopeePay'];
                                    foreach ($methods as $m): echo "<option value='$m'>$m</option>";
                                    endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Status Pembayaran</label>
                                <select name="status" class="form-select" id="status_add" onchange="toggleStatus('add')" required>
                                    <option value="Lunas" selected>Lunas</option>
                                    <option value="Pending">Belum Lunas / Cicil</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-12 mt-2 d-none bg-warning bg-opacity-10 p-2 rounded border border-warning" id="div_bayar_add">
                            <label class="form-label fw-bold text-dark">Dibayar Berapa Dulu? (DP)</label>
                            <input type="number" class="form-control fw-bold text-primary" name="jumlah_dibayar" placeholder="0 jika belum bayar sama sekali">
                            <small class="text-muted">*Sisa utang akan dihitung otomatis.</small>
                        </div>

                        <div class="col-md-12 mt-2" id="div_rincian_add">
                            <div class="card bg-light border-0">
                                <div class="card-body p-3">
                                    <h6 class="card-title text-muted border-bottom pb-2">Detail Rincian (Opsional)</h6>
                                    <div class="row g-2">
                                        <div class="col-md-3">
                                            <label class="small">Qty</label>
                                            <input type="number" step="0.01" class="form-control form-control-sm calc-input-add" id="qty_add" name="jumlah">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="small">Satuan</label>
                                            <select name="satuan" class="form-select form-select-sm" id="satuan_add" onchange="checkSatuan('add')">
                                                <option value="">-</option>
                                                <?php $units = ['kg', 'liter', 'box', 'pcs', 'pack', 'tabung', 'unit'];
                                                foreach ($units as $u): echo "<option value='$u'>$u</option>";
                                                endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="col-md-6 d-none" id="div_konversi_add">
                                            <label class="small text-primary">Setara Berapa Kg?</label>
                                            <input type="text" class="form-control form-control-sm" name="konversi_satuan">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="small">Harga Satuan</label>
                                            <input type="number" step="0.01" class="form-control form-control-sm calc-input-add" id="price_add" name="harga_satuan">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-bold">Total Tagihan (Rp) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control form-control-lg fw-bold text-danger" id="total_add" name="total_pengeluaran" required>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Deskripsi</label>
                            <textarea class="form-control" name="deskripsi" rows="2"></textarea>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Bukti Pembayaran</label>
                            <input type="file" class="form-control" name="bukti_pembayaran" accept="image/*">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-custom-add">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php if (!empty($pengeluaran)): foreach ($pengeluaran as $p): ?>

        <div class="modal fade" id="modalDetail<?= $p['pengeluaran_id'] ?>" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-info text-white">
                        <h5 class="modal-title"><i class="fas fa-file-invoice-dollar me-2"></i> Detail Pengeluaran</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="text-center mb-4">
                            <h4 class="fw-bold"><?= esc($p['nama_pengeluaran']) ?></h4>
                            <span class="badge bg-secondary"><?= esc($p['kode_pengeluaran']) ?></span>
                            <span class="badge bg-primary"><?= date('d F Y', strtotime($p['tanggal'])) ?></span>
                        </div>

                        <table class="table table-bordered">
                            <tr>
                                <th class="bg-light">Total Tagihan</th>
                                <td class="text-end fw-bold" style="font-size: 1.1rem;">Rp<?= number_format($p['total_pengeluaran'], 0, ',', '.') ?></td>
                            </tr>
                            <tr>
                                <th class="bg-light">Sudah Dibayar</th>
                                <td class="text-end text-success fw-bold">Rp<?= number_format($p['jumlah_dibayar'], 0, ',', '.') ?></td>
                            </tr>
                            <tr class="<?= ($p['total_pengeluaran'] - $p['jumlah_dibayar'] > 0) ? 'table-danger' : 'table-success' ?>">
                                <th>Sisa Utang</th>
                                <td class="text-end fw-bold text-danger" style="font-size: 1.2rem;">
                                    Rp<?= number_format($p['total_pengeluaran'] - $p['jumlah_dibayar'], 0, ',', '.') ?>
                                </td>
                            </tr>
                        </table>

                        <div class="mt-3">
                            <label class="fw-bold">Status:</label>
                            <?php if ($p['status'] == 'Lunas'): ?>
                                <span class="badge bg-success ms-2">Lunas</span>
                            <?php else: ?>
                                <span class="badge bg-danger ms-2">Belum Lunas</span>
                            <?php endif; ?>
                        </div>

                        <?php if ($p['deskripsi']): ?>
                            <div class="mt-3 p-2 bg-light rounded border">
                                <small class="text-muted">Deskripsi:</small><br>
                                <?= esc($p['deskripsi']) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button class="btn btn-warning" data-bs-target="#modalEdit<?= $p['pengeluaran_id'] ?>" data-bs-toggle="modal" data-bs-dismiss="modal">
                            Update Pembayaran
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalEdit<?= $p['pengeluaran_id'] ?>" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-warning text-dark">
                        <h5 class="modal-title">Edit Pengeluaran</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="<?= base_url('pengeluaran/update/' . $p['pengeluaran_id']) ?>" method="POST" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Kode</label>
                                    <input type="text" class="form-control bg-light" name="kode_pengeluaran" value="<?= esc($p['kode_pengeluaran']) ?>" readonly>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Tanggal</label>
                                    <input type="date" class="form-control" name="tanggal" value="<?= esc($p['tanggal']) ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Kategori</label>
                                    <select name="kategori" class="form-select" id="kategori_edit_<?= $p['pengeluaran_id'] ?>" onchange="toggleInput('edit_<?= $p['pengeluaran_id'] ?>')" required>
                                        <?php foreach ($cats as $c): ?>
                                            <option value="<?= $c ?>" <?= ($p['kategori'] == $c) ? 'selected' : '' ?>><?= $c ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-md-12 <?= in_array($p['kategori'], ['Sewa', 'Operasional', 'Listrik', 'Marketing']) ? '' : 'd-none' ?>" id="div_durasi_edit_<?= $p['pengeluaran_id'] ?>">
                                    <label class="form-label fw-bold text-primary">Durasi</label>
                                    <?php
                                    $durasi_parts = explode(' ', $p['durasi'] ?? '');
                                    $angka_durasi = $durasi_parts[0] ?? '';
                                    $satuan_durasi = $durasi_parts[1] ?? 'Bulan';
                                    ?>
                                    <div class="input-group">
                                        <input type="number" class="form-control" name="durasi_angka" value="<?= $angka_durasi ?>">
                                        <select name="durasi_satuan" class="form-select">
                                            <?php $durs = ['Hari', 'Minggu', 'Bulan', 'Tahun'];
                                            foreach ($durs as $d): ?>
                                                <option value="<?= $d ?>" <?= ($satuan_durasi == $d) ? 'selected' : '' ?>><?= $d ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-8">
                                    <label class="form-label fw-bold">Nama Pengeluaran</label>
                                    <input type="text" class="form-control" name="nama_pengeluaran" value="<?= esc($p['nama_pengeluaran']) ?>" required>
                                </div>

                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Metode Bayar</label>
                                        <select name="metode_pembayaran" class="form-select" required>
                                            <?php foreach ($methods as $m): ?>
                                                <option value="<?= $m ?>" <?= ($p['metode_pembayaran'] == $m) ? 'selected' : '' ?>><?= $m ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Status Pembayaran</label>
                                        <select name="status" class="form-select" id="status_edit_<?= $p['pengeluaran_id'] ?>" onchange="toggleStatus('edit_<?= $p['pengeluaran_id'] ?>')" required>
                                            <option value="Lunas" <?= ($p['status'] == 'Lunas') ? 'selected' : '' ?>>Lunas</option>
                                            <option value="Pending" <?= ($p['status'] == 'Pending') ? 'selected' : '' ?>>Belum Lunas / Cicil</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-12 mt-2 <?= ($p['status'] == 'Pending') ? '' : 'd-none' ?> bg-warning bg-opacity-10 p-2 rounded border border-warning" id="div_bayar_edit_<?= $p['pengeluaran_id'] ?>">
                                    <label class="form-label fw-bold text-dark">Total Yang Sudah Dibayar (Akumulasi)</label>
                                    <input type="number" class="form-control fw-bold text-primary" name="jumlah_dibayar" value="<?= floatval($p['jumlah_dibayar']) ?>">
                                    <small class="text-muted">*Update angka ini jika melakukan pembayaran cicilan.</small>
                                </div>

                                <div class="col-md-12 mt-2 <?= in_array($p['kategori'], ['Sewa', 'Operasional', 'Listrik', 'Marketing']) ? 'd-none' : '' ?>" id="div_rincian_edit_<?= $p['pengeluaran_id'] ?>">
                                    <div class="card bg-light border-0">
                                        <div class="card-body p-3">
                                            <h6 class="card-title text-muted border-bottom pb-2">Detail Rincian</h6>
                                            <div class="row g-2">
                                                <div class="col-md-3">
                                                    <label class="small">Qty</label>
                                                    <input type="number" step="0.01" class="form-control form-control-sm calc-input-edit" data-id="<?= $p['pengeluaran_id'] ?>" id="qty_edit_<?= $p['pengeluaran_id'] ?>" name="jumlah" value="<?= esc($p['jumlah']) ?>">
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="small">Satuan</label>
                                                    <select name="satuan" class="form-select form-select-sm" id="satuan_edit_<?= $p['pengeluaran_id'] ?>" onchange="checkSatuan('edit_<?= $p['pengeluaran_id'] ?>')">
                                                        <option value="">-</option>
                                                        <?php foreach ($units as $u): ?>
                                                            <option value="<?= $u ?>" <?= ($p['satuan'] == $u) ? 'selected' : '' ?>><?= $u ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                <div class="col-md-6 <?= ($p['satuan'] == 'tabung') ? '' : 'd-none' ?>" id="div_konversi_edit_<?= $p['pengeluaran_id'] ?>">
                                                    <label class="small text-primary">Setara Berapa Kg?</label>
                                                    <input type="text" class="form-control form-control-sm" name="konversi_satuan" value="<?= esc($p['konversi_satuan']) ?>">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="small">Harga Satuan</label>
                                                    <input type="number" step="0.01" class="form-control form-control-sm calc-input-edit" data-id="<?= $p['pengeluaran_id'] ?>" id="price_edit_<?= $p['pengeluaran_id'] ?>" name="harga_satuan" value="<?= esc($p['harga_satuan']) ?>">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label fw-bold">Total Pengeluaran (Rp)</label>
                                    <input type="number" class="form-control form-control-lg fw-bold text-danger" id="total_edit_<?= $p['pengeluaran_id'] ?>" name="total_pengeluaran" value="<?= esc($p['total_pengeluaran']) ?>" required>
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label">Deskripsi</label>
                                    <textarea class="form-control" name="deskripsi" rows="2"><?= esc($p['deskripsi']) ?></textarea>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">Ganti Bukti (Optional)</label>
                                    <input type="file" class="form-control" name="bukti_pembayaran" accept="image/*">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-warning">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
<?php endforeach;
endif; ?>

<script>
    // 1. Toggle Tampilan Input berdasarkan Kategori
    function toggleInput(id) {
        const select = document.getElementById('kategori_' + id);
        const val = select.value;
        const divDurasi = document.getElementById('div_durasi_' + id);
        const divRincian = document.getElementById('div_rincian_' + id);
        const kategoriDurasi = ['Sewa', 'Operasional', 'Listrik', 'Marketing'];

        if (kategoriDurasi.includes(val)) {
            divDurasi.classList.remove('d-none');
            divRincian.classList.add('d-none');
            if (id === 'add') {
                document.getElementById('qty_add').value = '';
                document.getElementById('price_add').value = '';
            }
        } else {
            divDurasi.classList.add('d-none');
            divRincian.classList.remove('d-none');
        }
    }

    // 2. Toggle Tampilan Konversi Satuan
    function checkSatuan(id) {
        const select = document.getElementById('satuan_' + id);
        const divKonversi = document.getElementById('div_konversi_' + id);
        if (select.value === 'tabung') {
            divKonversi.classList.remove('d-none');
        } else {
            divKonversi.classList.add('d-none');
        }
    }

    // 3. Toggle Status & Reset Pembayaran
    function toggleStatus(id) {
        const statusSelect = document.getElementById('status_' + id);
        const divBayar = document.getElementById('div_bayar_' + id);

        // Ambil elemen input bayar & total untuk logika reset
        let inputBayar = null;
        let inputTotal = null;

        if (id.startsWith('edit_')) {
            const rawId = id.replace('edit_', '');
            inputBayar = document.querySelector(`#div_bayar_${id} input[name='jumlah_dibayar']`);
            inputTotal = document.getElementById('total_edit_' + rawId);
        }

        if (statusSelect.value === 'Pending') {
            divBayar.classList.remove('d-none');

            // LOGIKA OTOMATIS: 
            // Jika masuk ke Pending dan (Bayar == Total), reset Bayar jadi 0
            if (inputBayar && inputTotal) {
                const bayar = parseFloat(inputBayar.value) || 0;
                const total = parseFloat(inputTotal.value) || 0;

                if (bayar >= total && total > 0) {
                    inputBayar.value = 0; // Reset jadi 0 agar sisa utang muncul
                }
            }
        } else {
            divBayar.classList.add('d-none');
        }
    }

    // 4. Kalkulator Otomatis
    document.addEventListener('DOMContentLoaded', function() {
        const qtyAdd = document.getElementById('qty_add');
        const priceAdd = document.getElementById('price_add');
        const totalAdd = document.getElementById('total_add');

        function calcAdd() {
            const q = parseFloat(qtyAdd.value) || 0;
            const p = parseFloat(priceAdd.value) || 0;
            if (q > 0 && p > 0) totalAdd.value = q * p;
        }
        if (qtyAdd && priceAdd) {
            qtyAdd.addEventListener('input', calcAdd);
            priceAdd.addEventListener('input', calcAdd);
        }

        const editInputs = document.querySelectorAll('.calc-input-edit');
        editInputs.forEach(input => {
            input.addEventListener('input', function() {
                const id = this.dataset.id;
                const qty = parseFloat(document.getElementById('qty_edit_' + id).value) || 0;
                const price = parseFloat(document.getElementById('price_edit_' + id).value) || 0;
                const totalField = document.getElementById('total_edit_' + id);
                if (qty > 0 && price > 0) totalField.value = qty * price;
            });
        });
    });
</script>

<?= $this->endSection() ?>