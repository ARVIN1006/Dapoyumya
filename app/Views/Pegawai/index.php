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
        text-transform: uppercase;
        font-size: 0.85rem;
        border: 1px solid #000 !important;
        vertical-align: middle;
        text-align: center;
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
                <h3 class="mb-0 fw-bold header-title">Manajemen Data Pegawai</h3>
                <p class="text-white-custom mb-0 opacity-75">Kelola data karyawan, gaji, dan riwayat pembayaran</p>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Home</a></li>
                    <li class="breadcrumb-item active">Data Pegawai</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid content-floating">

    <div class="card shadow-lg" style="border-top: 3px solid #abababff; border-radius: 15px;">
        <div class="card-body">

            <div class="mb-3">
                <button type="button" class="btn btn-custom-add shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahPegawai">
                    <i class="fas fa-user-plus me-1"></i> Tambah Pegawai Baru
                </button>
            </div>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show border-start border-5 border-success shadow-sm" role="alert">
                    <i class="fas fa-check-circle me-2"></i> <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('validation_errors')): ?>
                <div class="alert alert-danger alert-dismissible fade show border-start border-5 border-danger shadow-sm" role="alert">
                    <strong>Perhatian!</strong>
                    <ul class="mb-0 mt-1">
                        <?php foreach (session()->getFlashdata('validation_errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-custom text-nowrap mb-0" id="dataPegawai">
                    <thead>
                        <tr>
                            <th style="width: 5%;">No</th>
                            <th>Kode</th>
                            <th>Nama Pegawai</th>
                            <th>Jabatan</th>
                            <th>Gaji Pokok</th>
                            <th>No. Telp</th>
                            <th>Status</th>
                            <th style="width: 15%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($pegawaiData)): ?>
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">Belum ada data pegawai.</td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1;
                            foreach ($pegawaiData as $p): ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td class="text-center fw-bold text-primary"><?= esc($p['kode_pegawai'] ?? '-') ?></td>
                                    <td><strong><?= esc($p['nama']) ?></strong></td>
                                    <td class="text-center"><span class="badge bg-info text-dark"><?= esc($p['role']) ?></span></td>
                                    <td class="text-end">Rp<?= number_format($p['gaji_pokok'] ?? 0, 0, ',', '.') ?></td>
                                    <td class="text-center"><?= esc($p['no_telp'] ?? '-') ?></td>
                                    <td class="text-center">
                                        <?php $st = $p['status'] ?? 'Aktif'; ?>
                                        <span class="badge <?= ($st == 'Aktif') ? 'bg-success' : 'bg-secondary' ?>"><?= $st ?></span>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-info btn-sm text-white shadow-sm" data-bs-toggle="modal" data-bs-target="#modalDetail<?= $p['id'] ?>" title="Detail">
                                                <i class="fas fa-eye"></i>
                                            </button>

                                            <button class="btn btn-warning btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $p['id'] ?>" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </button>

                                            <button type="button" class="btn btn-danger btn-sm shadow-sm"
                                                onclick="konfirmasiHapus('<?= $p['id'] ?>', '<?= esc($p['nama']) ?>')"
                                                title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambahPegawai" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header text-white" style="background-color: #0c3c61;">
                <h5 class="modal-title"><i class="fas fa-user-plus me-2"></i> Tambah Pegawai Baru</h5>
                <button type="button" class="btn-close text-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= site_url('pegawai/save') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="alert alert-info py-2"><i class="fas fa-info-circle"></i> Kode Pegawai akan dibuat otomatis.</div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="nama" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nomor Telepon (Unik)</label>
                            <input type="number" class="form-control" name="no_telp" placeholder="08..." required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Jabatan/Role <span class="text-danger">*</span></label>
                            <select class="form-control" name="role" required>
                                <option value="">-- Pilih Jabatan --</option>
                                <option value="Karyawan Dapur / Produksi">Karyawan Dapur / Produksi</option>
                                <option value="Packing">Packing</option>
                                <option value="Admin">Admin</option>
                                <option value="Marketing">Marketing</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Gaji Pokok (Rp) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" name="gaji_pokok" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Jenis Kelamin</label>
                            <select class="form-control" name="jenis_kelamin">
                                <option value="Pria">Pria</option>
                                <option value="Wanita">Wanita</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea class="form-control" name="alamat" rows="1"></textarea>
                        </div>
                    </div>
                    <hr>
                    <h6 class="text-primary mb-3">Informasi Pembayaran</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Bank / E-Wallet</label>
                            <input type="text" class="form-control" name="bank">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">No. Rekening</label>
                            <input type="text" class="form-control" name="rekening">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" style="background-color: #0c3c61; border-color: #0c3c61;">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php foreach ($pegawaiData as $p): ?>

    <div class="modal fade" id="modalDetail<?= $p['id'] ?>" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title">Detail Pegawai</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-3">
                        <div style="font-size: 3rem; color: #ccc;"><i class="fas fa-user-circle"></i></div>
                        <h4 class="mt-2"><?= esc($p['nama']) ?></h4>
                        <span class="badge bg-primary"><?= esc($p['kode_pegawai'] ?? 'No Kode') ?></span>
                        <span class="badge bg-warning text-dark"><?= esc($p['role']) ?></span>
                    </div>
                    <table class="table table-sm table-borderless">
                        <tr>
                            <td width="35%">Status</td>
                            <td>: <strong><?= esc($p['status']) ?></strong></td>
                        </tr>
                        <tr>
                            <td>Gaji Pokok</td>
                            <td>: Rp<?= number_format($p['gaji_pokok'], 0, ',', '.') ?></td>
                        </tr>
                        <tr>
                            <td>No. Telepon</td>
                            <td>: <?= esc($p['no_telp']) ?></td>
                        </tr>
                        <tr>
                            <td>Bergabung</td>
                            <td>: <?= esc($p['tgl_gabung']) ?></td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <hr>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Bank/Wallet</strong></td>
                            <td>: <?= esc($p['bank'] ?? '-') ?></td>
                        </tr>
                        <tr>
                            <td><strong>No. Rekening</strong></td>
                            <td>: <?= esc($p['rekening'] ?? '-') ?></td>
                        </tr>
                    </table>
                </div>
                <div class="modal-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#modalRiwayat<?= $p['id'] ?>">
                        <i class="fas fa-history"></i> Riwayat Gaji
                    </button>
                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalGaji<?= $p['id'] ?>">
                        <i class="fas fa-money-bill-wave"></i> Input Gaji
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalRiwayat<?= $p['id'] ?>" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-secondary text-white">
                    <h5 class="modal-title">Riwayat Gaji: <?= esc($p['nama']) ?></h5>
                    <button type="button" class="btn-close text-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body table-responsive">
                    <table class="table table-bordered table-striped table-sm">
                        <thead class="table-dark">
                            <tr>
                                <th>Tanggal Trf</th>
                                <th>Periode Gaji</th>
                                <th>Gaji Pokok</th>
                                <th>Bonus</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $adaRiwayat = false;
                            if (!empty($riwayatGaji)) {
                                foreach ($riwayatGaji as $rg) {
                                    if ($rg['pegawai_id'] == $p['id']) {
                                        $adaRiwayat = true;
                                        $total = $rg['nominal'] + $rg['bonus'];
                            ?>
                                        <tr>
                                            <td><?= date('d/m/Y', strtotime($rg['created_at'])) ?></td>
                                            <td><?= date('d F Y', strtotime($rg['tanggal_gaji'])) ?></td>
                                            <td class="text-end"><?= number_format($rg['nominal'], 0) ?></td>
                                            <td class="text-end text-success"><?= number_format($rg['bonus'], 0) ?></td>
                                            <td class="text-end fw-bold"><?= number_format($total, 0) ?></td>
                                            <td class="text-center"><span class="badge bg-<?= ($rg['status_pembayaran'] == 'Lunas') ? 'success' : 'warning' ?>"><?= $rg['status_pembayaran'] ?></span></td>
                                        </tr>
                                <?php
                                    }
                                }
                            }
                            if (!$adaRiwayat): ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted">Belum ada riwayat gaji.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#modalDetail<?= $p['id'] ?>">Kembali</button></div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalGaji<?= $p['id'] ?>" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="fas fa-hand-holding-usd me-2"></i> Input Penggajian</h5>
                    <button type="button" class="btn-close text-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="<?= site_url('pegawai/saveGaji') ?>" method="POST" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <input type="hidden" name="pegawai_id" value="<?= $p['id'] ?>">
                    <div class="modal-body">
                        <div class="alert alert-light border-success text-success mb-3 p-2">
                            <small>Pegawai:</small> <strong><?= esc($p['nama']) ?></strong> | <small>Jabatan:</small> <strong><?= esc($p['role']) ?></strong>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3"><label class="form-label small">Tanggal Gajian <span class="text-danger">*</span></label><input type="date" class="form-control" name="tanggal_gaji" value="<?= date('Y-m-d') ?>" required></div>
                            <div class="col-md-6 mb-3"><label class="form-label small">Status Pembayaran <span class="text-danger">*</span></label><select class="form-select" name="status_pembayaran" required>
                                    <option value="Lunas" selected>Lunas</option>
                                    <option value="Pending">Pending</option>
                                </select></div>
                        </div>
                        <div class="mb-3"><label class="form-label small">Nominal Gaji Pokok (Read-Only)</label><input type="number" class="form-control bg-light" name="nominal" value="<?= esc($p['gaji_pokok']) ?>" readonly></div>
                        <div class="mb-3"><label class="form-label small">Bonus (Opsional)</label><input type="number" class="form-control" name="bonus" placeholder="0"></div>
                        <div class="mb-3"><label class="form-label small">Ke Rekening / E-Wallet</label><input type="text" class="form-control" name="ke_rekening" value="<?= esc(($p['bank'] ?? '') . ' - ' . ($p['rekening'] ?? '')) ?>"></div>
                        <div class="mb-3"><label class="form-label small">Bukti Transfer (Gambar/PDF - Opsional)</label><input type="file" class="form-control" name="bukti_transfer" accept="image/*,.pdf"></div>
                        <div class="mb-3"><label class="form-label small">Catatan (Opsional)</label><textarea class="form-control" name="catatan" rows="1" placeholder="Cth: Gaji Nov + Lembur"></textarea></div>
                    </div>
                    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#modalDetail<?= $p['id'] ?>">Kembali</button><button type="submit" class="btn btn-success">Simpan Gaji</button></div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalEdit<?= $p['id'] ?>" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title">Edit Pegawai: <?= esc($p['nama']) ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="<?= site_url('pegawai/update/' . $p['id']) ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3"><label>Nama</label><input type="text" class="form-control" name="nama" value="<?= esc($p['nama']) ?>" required></div>
                            <div class="col-md-6 mb-3"><label>No Telp (Harus Unik)</label><input type="number" class="form-control" name="no_telp" value="<?= esc($p['no_telp']) ?>"></div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3"><label>Jabatan</label><select class="form-control" name="role">
                                    <option value="Karyawan Dapur / Produksi" <?= ($p['role'] == 'Karyawan Dapur / Produksi') ? 'selected' : '' ?>>Karyawan Dapur / Produksi</option>
                                    <option value="Packing" <?= ($p['role'] == 'Packing') ? 'selected' : '' ?>>Packing</option>
                                    <option value="Admin" <?= ($p['role'] == 'Admin') ? 'selected' : '' ?>>Admin</option>
                                    <option value="Marketing" <?= ($p['role'] == 'Marketing') ? 'selected' : '' ?>>Marketing</option>
                                </select></div>
                            <div class="col-md-6 mb-3"><label>Gaji Pokok (Ubah disini)</label><input type="number" class="form-control" name="gaji_pokok" value="<?= esc($p['gaji_pokok']) ?>" required></div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3"><label>Bank</label><input type="text" class="form-control" name="bank" value="<?= esc($p['bank'] ?? '') ?>"></div>
                            <div class="col-md-6 mb-3"><label>Rekening</label><input type="text" class="form-control" name="rekening" value="<?= esc($p['rekening'] ?? '') ?>"></div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3"><label>Status</label><select class="form-control" name="status">
                                    <option value="Aktif" <?= ($p['status'] == 'Aktif') ? 'selected' : '' ?>>Aktif</option>
                                    <option value="Cuti" <?= ($p['status'] == 'Cuti') ? 'selected' : '' ?>>Cuti</option>
                                    <option value="Nonaktif" <?= ($p['status'] == 'Nonaktif') ? 'selected' : '' ?>>Nonaktif</option>
                                </select></div>
                            <div class="col-md-6 mb-3"><label>Jenis Kelamin</label><select class="form-control" name="jenis_kelamin">
                                    <option value="Pria" <?= ($p['jenis_kelamin'] == 'Pria') ? 'selected' : '' ?>>Pria</option>
                                    <option value="Wanita" <?= ($p['jenis_kelamin'] == 'Wanita') ? 'selected' : '' ?>>Wanita</option>
                                </select></div>
                        </div>
                        <div class="mb-3"><label>Alamat</label><textarea class="form-control" name="alamat"><?= esc($p['alamat']) ?></textarea></div>
                    </div>
                    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-warning">Simpan Perubahan</button></div>
                </form>
            </div>
        </div>
    </div>

<?php endforeach; ?>

<div class="modal fade" id="modalHapus" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header text-white" style="background-color: #740000;">
                <h5 class="modal-title"><i class="fas fa-exclamation-triangle me-2"></i>Konfirmasi Hapus</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-4">
                <i class="fas fa-trash-alt fa-3x mb-3" style="color: #740000;"></i>
                <p class="mb-1">Apakah Anda yakin ingin menghapus data pegawai:</p>
                <h5 class="fw-bold text-dark" id="namaPegawaiHapus">...</h5>
                <small class="text-muted">Data yang dihapus tidak dapat dikembalikan.</small>
            </div>
            <div class="modal-footer justify-content-center bg-light">
                <a id="btnHapusKonfirm" href="#" class="btn px-4 text-white" style="background-color: #740000;">Ya, Hapus</a>
                <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Batal</button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('page_scripts') ?>
<script>
    function konfirmasiHapus(id, nama) {
        // 1. Isi Nama Pegawai
        const textNama = document.getElementById('namaPegawaiHapus');
        if (textNama) textNama.textContent = nama;

        // 2. Update Link Hapus
        const btnHapus = document.getElementById('btnHapusKonfirm');
        if (btnHapus) btnHapus.setAttribute('href', `<?= base_url('pegawai/delete'); ?>/${id}`);

        // 3. Tampilkan Modal secara Manual
        const modalElement = document.getElementById('modalHapus');
        const modal = new bootstrap.Modal(modalElement);
        modal.show();
    }

    document.addEventListener('DOMContentLoaded', function() {
        if (typeof $.fn.DataTable !== 'undefined') {
            $('#dataPegawai').DataTable({
                "responsive": true,
                "autoWidth": false,
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
                }
            });
        }
    });
</script>
<?= $this->endSection() ?>