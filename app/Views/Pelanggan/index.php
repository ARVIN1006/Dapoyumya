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

    .badge-umum {
        background-color: #6c757d;
    }

    .badge-langganan {
        background-color: #198754;
    }

    .badge-retail {
        background-color: #0dcaf0;
        color: black;
    }

    .badge-reseller {
        background-color: #ffc107;
        color: black;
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
                <h3 class="mb-0 fw-bold header-title">Master Data Pelanggan</h3>
                <p class="text-white-custom mb-0 opacity-75">Kelola data pelanggan member dan non-member</p>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Home</a></li>
                    <li class="breadcrumb-item active">Pelanggan</li>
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
                    <i class="fas fa-plus me-1"></i> Tambah Pelanggan
                </button>
            </div>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert" style="border-left: 5px solid #28a745;">
                    <i class="fas fa-check-circle me-2"></i> <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php elseif (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert" style="border-left: 5px solid #dc3545;">
                    <i class="fas fa-exclamation-circle me-2"></i> <?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-custom text-nowrap mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama Pelanggan</th>
                            <th>Tipe</th>
                            <th>No HP</th>
                            <th>Alamat</th>
                            <th class="text-center">Total Transaksi</th>
                            <th class="text-end">Total Pembelian (Rp)</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($pelanggan)): ?>
                            <?php $no = 1;
                            foreach ($pelanggan as $p):
                                $tipe = $p['tipe_pelanggan'] ?? 'Umum';
                                $badgeClass = 'badge-umum';
                                if ($tipe == 'Langganan') $badgeClass = 'badge-langganan';
                                if ($tipe == 'Retail') $badgeClass = 'badge-retail';
                                if ($tipe == 'Reseller') $badgeClass = 'badge-reseller';
                            ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td class="text-center fw-bold text-primary"><?= esc($p['kode_pelanggan'] ?? '-') ?></td>
                                    <td class="fw-bold"><?= esc($p['nama_pelanggan']) ?></td>
                                    <td class="text-center">
                                        <span class="badge <?= $badgeClass ?>"><?= esc($tipe) ?></span>
                                    </td>
                                    <td><?= esc($p['no_hp']) ?></td>
                                    <td><?= esc($p['alamat']) ?></td>

                                    <td class="text-center fw-bold"><?= number_format($p['total_transaksi'], 0, ',', '.') ?></td>
                                    <td class="text-end fw-bold text-success">Rp<?= number_format($p['total_pembelian_rp'], 0, ',', '.') ?></td>

                                    <td class="text-center">
                                        <?php if (($p['status'] ?? 'Aktif') == 'Aktif'): ?>
                                            <span class="badge bg-success">Aktif</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Nonaktif</span>
                                        <?php endif; ?>
                                    </td>

                                    <td class="text-center">
                                        <button class="btn btn-warning btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#modalEdit-<?= $p['pelanggan_id'] ?>">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button type="button" class="btn btn-danger btn-sm shadow-sm"
                                            data-bs-toggle="modal" data-bs-target="#modalHapus"
                                            data-id="<?= $p['pelanggan_id'] ?>"
                                            data-nama="<?= esc($p['nama_pelanggan']) ?>">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="10" class="text-center py-4 text-muted">Belum ada data pelanggan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header text-white" style="background-color: #0c3c61ff;">
                <h5 class="modal-title">Tambah Pelanggan Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('pelanggan/save') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Kode Pelanggan</label>
                            <input type="text" class="form-control bg-light" name="kode_pelanggan" value="<?= $kode_baru ?? 'CUST001' ?>" readonly>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-bold">Nama Pelanggan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="nama_pelanggan" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Tipe Pelanggan <span class="text-danger">*</span></label>
                            <select name="tipe_pelanggan" class="form-select" required>
                                <option value="Umum">Umum</option>
                                <option value="Langganan">Langganan</option>
                                <option value="Retail">Retail</option>
                                <option value="Reseller">Reseller</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Nomor HP <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="no_hp" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-bold">Alamat <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="alamat" rows="1" required></textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Status</label>
                            <select name="status" class="form-select">
                                <option value="Aktif">Aktif</option>
                                <option value="Nonaktif">Nonaktif</option>
                            </select>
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

<?php if (!empty($pelanggan)): foreach ($pelanggan as $p): ?>
        <div class="modal fade" id="modalEdit-<?= $p['pelanggan_id'] ?>" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-warning text-dark">
                        <h5 class="modal-title">Edit Data Pelanggan: <b><?= esc($p['nama_pelanggan']) ?></b></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="<?= base_url('pelanggan/update/' . $p['pelanggan_id']) ?>" method="POST">
                        <?= csrf_field() ?>
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Kode Pelanggan</label>
                                    <input type="text" class="form-control bg-light" name="kode_pelanggan" value="<?= esc($p['kode_pelanggan'] ?? '-') ?>" readonly>
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label fw-bold">Nama Pelanggan <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="nama_pelanggan" value="<?= esc($p['nama_pelanggan']) ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Tipe Pelanggan <span class="text-danger">*</span></label>
                                    <select name="tipe_pelanggan" class="form-select" required>
                                        <?php
                                        $types = ['Umum', 'Langganan', 'Retail', 'Reseller'];
                                        foreach ($types as $t):
                                        ?>
                                            <option value="<?= $t ?>" <?= (($p['tipe_pelanggan'] ?? 'Umum') == $t) ? 'selected' : '' ?>><?= $t ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Nomor HP <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="no_hp" value="<?= esc($p['no_hp']) ?>" required>
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label fw-bold">Alamat <span class="text-danger">*</span></label>
                                    <textarea class="form-control" name="alamat" rows="1" required><?= esc($p['alamat']) ?></textarea>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Status</label>
                                    <select name="status" class="form-select">
                                        <option value="Aktif" <?= (($p['status'] ?? 'Aktif') == 'Aktif') ? 'selected' : '' ?>>Aktif</option>
                                        <option value="Nonaktif" <?= (($p['status'] ?? '') == 'Nonaktif') ? 'selected' : '' ?>>Nonaktif</option>
                                    </select>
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

<div class="modal fade" id="modalHapus" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header text-white" style="background-color: #740000;">
                <h5 class="modal-title"><i class="fas fa-exclamation-triangle me-2"></i>Konfirmasi Hapus</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-4">
                <i class="fas fa-trash-alt fa-3x mb-3" style="color: #740000;"></i>
                <p class="mb-1">Apakah Anda yakin ingin menghapus pelanggan:</p>
                <h5 class="fw-bold text-dark" id="namaPelangganHapus">...</h5>
                <small class="text-muted">Data yang dihapus tidak dapat dikembalikan.</small>
            </div>
            <div class="modal-footer justify-content-center bg-light">
                <form id="formHapus" action="" method="get">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn px-4 text-white" style="background-color: #740000;">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Script Modal Hapus
        const modalHapus = document.getElementById('modalHapus');
        if (modalHapus) {
            modalHapus.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget.closest('.btn');
                const id = button.getAttribute('data-id');
                const nama = button.getAttribute('data-nama');

                document.getElementById('namaPelangganHapus').textContent = nama;
                document.getElementById('formHapus').action = `<?= base_url('pelanggan/delete'); ?>/${id}`;
            });
        }
    });
</script>

<?= $this->endSection() ?>