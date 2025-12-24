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

    /* Breadcrumb */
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
                <h3 class="mb-0 fw-bold header-title">Data Pemasok</h3>
                <p class="text-white-custom mb-0 opacity-75">Kelola data supplier produk jadi dan peralatan</p>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Home</a></li>
                    <li class="breadcrumb-item active">Data Pemasok</li>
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
                    <i class="fas fa-plus me-1"></i> Tambah Data Pemasok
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
                    <thead class="text-center">
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama Pemasok</th>
                            <th>Kontak Person</th>
                            <th>Kategori</th>
                            <th>Email</th>
                            <th>Alamat</th>
                            <th>No. Telepon</th>
                            <th>Status</th>
                            <th>Total Pesanan</th>
                            <th>Barang Kurang</th>
                            <th>Total Pembelian</th>
                            <th>Status Utang</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sumPesanan = 0;
                        $sumBarangKurang = 0;
                        $sumPembelian = 0;
                        ?>
                        <?php if (!empty($pemasok)): ?>
                            <?php $no = 1;
                            foreach ($pemasok as $p): ?>
                                <?php
                                $sumPesanan += $p['total_barang_pesanan'] ?? 0;
                                $sumBarangKurang += $p['barang_kurang'] ?? 0;
                                $sumPembelian += $p['total_pembelian'] ?? 0;
                                ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td class="text-center fw-bold"><?= esc($p['kode_pemasok'] ?? '-') ?></td>
                                    <td><?= esc($p['nama_pemasok']) ?></td>
                                    <td><?= esc($p['kontak_person'] ?? '-') ?></td>
                                    <td><?= esc($p['kategori'] ?? '-') ?></td>
                                    <td><?= esc($p['email'] ?? '-') ?></td>
                                    <td><?= esc($p['alamat']) ?></td>
                                    <td><?= esc($p['no_telp']) ?></td>
                                    <td class="text-center">
                                        <?php if (esc($p['status'] ?? 'Aktif') == 'Aktif') : ?>
                                            <span class="badge bg-success">Aktif</span>
                                        <?php else : ?>
                                            <span class="badge bg-secondary">Nonaktif</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center"><?= esc($p['total_barang_pesanan'] ?? 0) ?></td>
                                    <td class="text-center">
                                        <?php if (($p['barang_kurang'] ?? 0) > 0): ?>
                                            <span class="badge bg-danger"><?= esc($p['barang_kurang']) ?></span>
                                        <?php else: ?>
                                            <span class="badge bg-success">0</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end">Rp <?= number_format($p['total_pembelian'] ?? 0, 0, ',', '.') ?></td>
                                    <td class="text-center">
                                        <?php if ($p['status_utang'] == 'Belum Lunas') : ?>
                                            <a href="<?= base_url('pembelian/utang/' . $p['pemasok_id']) ?>" class="badge bg-warning text-dark text-decoration-none">Belum Lunas</a>
                                        <?php else : ?>
                                            <span class="badge bg-success">Lunas</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-warning btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $p['pemasok_id'] ?>"><i class="fas fa-edit"></i></button>
                                        <button type="button" class="btn btn-danger btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#modalHapus" data-id="<?= $p['pemasok_id'] ?>" data-nama="<?= esc($p['nama_pemasok']) ?>"><i class="fas fa-trash"></i></button>
                                    </td>
                                </tr>
                            <?php endforeach ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="14" class="text-center py-4 text-muted">Belum ada data pemasok</td>
                            </tr>
                        <?php endif ?>
                    </tbody>
                    <?php if (!empty($pemasok)): ?>
                        <tfoot style="background-color: #f0f0f0; border-top: 2px solid #a89696ff;">
                            <tr>
                                <td colspan="9" class="text-end fw-bold text-dark">TOTAL KESELURUHAN :</td>
                                <td class="text-center fw-bold text-dark" style="background-color: #e3f2fd;"><?= number_format($sumPesanan, 0, ',', '.') ?></td>
                                <td class="text-center fw-bold text-dark" style="background-color: #ffebee;"><?= number_format($sumBarangKurang, 0, ',', '.') ?></td>
                                <td class="text-end fw-bold text-dark" style="background-color: #e8f5e9;">Rp <?= number_format($sumPembelian, 0, ',', '.') ?></td>
                                <td colspan="2"></td>
                            </tr>
                        </tfoot>
                    <?php endif; ?>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header text-white" style="background-color: #0c3c61ff;">
                <h5 class="modal-title">Tambah Data Pemasok</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('pemasok/save') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Kode Pemasok</label><input type="text" name="kode_pemasok" class="form-control" value="<?= old('kode_pemasok', $kode_baru ?? '') ?>" readonly><small class="text-muted">Otomatis by sistem.</small></div>
                        <div class="col-md-6"><label class="form-label">Nama Pemasok <span class="text-danger">*</span></label><input type="text" name="nama_pemasok" class="form-control" value="<?= old('nama_pemasok') ?>" required></div>
                        <div class="col-md-6"><label class="form-label">Kontak Person</label><input type="text" name="kontak_person" class="form-control" value="<?= old('kontak_person') ?>"></div>
                        <div class="col-md-6"><label class="form-label">No. Telepon <span class="text-danger">*</span></label><input type="text" name="no_telp" class="form-control" value="<?= old('no_telp') ?>" required></div>
                        <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?= old('email') ?>"></div>

                        <div class="col-md-6">
                            <label class="form-label">Kategori <span class="text-danger">*</span></label>
                            <select name="kategori" class="form-select" required>
                                <option value="">-- Pilih --</option>
                                <option value="produk jadi">produk jadi</option>
                                <option value="Kemasan">Kemasan</option>
                                <option value="Peralatan">Peralatan</option>
                                <option value="Distributor">Distributor</option>
                            </select>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Alamat <span class="text-danger">*</span></label>
                            <textarea name="alamat" class="form-control" rows="2" required><?= old('alamat') ?></textarea>
                        </div>

                        <div class="col-md-6"><label class="form-label">Status</label><select name="status" class="form-select">
                                <option value="Aktif">Aktif</option>
                                <option value="Nonaktif">Nonaktif</option>
                            </select></div>
                        <div class="col-md-6"><label class="form-label">Catatan</label><textarea name="catatan" class="form-control" rows="1"><?= old('catatan') ?></textarea></div>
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

<?php foreach ($pemasok as $p): ?>
    <div class="modal fade" id="modalEdit<?= $p['pemasok_id'] ?>" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title">Edit Pemasok: <b><?= esc($p['nama_pemasok']) ?></b></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="<?= base_url('pemasok/update/' . $p['pemasok_id']) ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6"><label class="form-label">Kode Pemasok</label><input type="text" name="kode_pemasok" class="form-control" value="<?= esc($p['kode_pemasok']) ?>" readonly></div>
                            <div class="col-md-6"><label class="form-label">Nama Pemasok <span class="text-danger">*</span></label><input type="text" name="nama_pemasok" class="form-control" value="<?= esc($p['nama_pemasok']) ?>" required></div>
                            <div class="col-md-6"><label class="form-label">Kontak Person</label><input type="text" name="kontak_person" class="form-control" value="<?= esc($p['kontak_person']) ?>"></div>
                            <div class="col-md-6"><label class="form-label">No. Telepon <span class="text-danger">*</span></label><input type="text" name="no_telp" class="form-control" value="<?= esc($p['no_telp']) ?>" required></div>
                            <div class="col-md-12"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?= esc($p['email']) ?>"></div>
                            <div class="col-md-6">
                                <label class="form-label">Kategori <span class="text-danger">*</span></label>
                                <select name="kategori" class="form-select" required>
                                    <option value="produk jadi" <?= ($p['kategori'] == 'produk jadi') ? 'selected' : '' ?>>produk jadi</option>
                                    <option value="Kemasan" <?= ($p['kategori'] == 'Kemasan') ? 'selected' : '' ?>>Kemasan</option>
                                    <option value="Peralatan" <?= ($p['kategori'] == 'Peralatan') ? 'selected' : '' ?>>Peralatan</option>
                                    <option value="Distributor" <?= ($p['kategori'] == 'Distributor') ? 'selected' : '' ?>>Distributor</option>
                                </select>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Alamat <span class="text-danger">*</span></label>
                                <textarea name="alamat" class="form-control" rows="2" required><?= esc($p['alamat']) ?></textarea>
                            </div>
                            <div class="col-md-6"><label class="form-label">Status</label><select name="status" class="form-select" required>
                                    <option value="Aktif" <?= ($p['status'] == 'Aktif') ? 'selected' : '' ?>>Aktif</option>
                                    <option value="Nonaktif" <?= ($p['status'] == 'Nonaktif') ? 'selected' : '' ?>>Nonaktif</option>
                                </select></div>
                            <div class="col-md-12"><label class="form-label">Catatan</label><textarea name="catatan" class="form-control" rows="2"><?= esc($p['catatan']) ?></textarea></div>
                        </div>
                    </div>
                    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-warning">Update</button></div>
                </form>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<div class="modal fade" id="modalHapus" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header text-white" style="background-color: #740000;">
                <h5 class="modal-title"><i class="fas fa-exclamation-triangle me-2"></i>Konfirmasi Hapus</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body text-center py-4">
                <i class="fas fa-trash-alt fa-3x mb-3" style="color: #740000;"></i>

                <p class="mb-1">Apakah Anda yakin ingin menghapus pemasok:</p>
                <h5 class="fw-bold text-dark" id="namaPemasokHapus">...</h5>
                <small class="text-muted">Data yang dihapus tidak dapat dikembalikan.</small>
            </div>

            <div class="modal-footer justify-content-center bg-light">
                <form id="formHapus" action="" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Batal</button>

                    <button type="submit" class="btn px-4 text-white" style="background-color: #740000;">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const modalHapus = document.getElementById('modalHapus');
        if (modalHapus) {
            modalHapus.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget.closest('.btn');
                const id = button.getAttribute('data-id');
                const nama = button.getAttribute('data-nama');
                document.getElementById('namaPemasokHapus').textContent = nama;
                document.getElementById('formHapus').action = `<?= base_url('pemasok/delete'); ?>/${id}`;
            });
        }
        <?php if (session('validation') && !empty(session('validation')->getErrors())) : ?>
            var hasUniqueError = <?= session()->getFlashdata('error') ? 'true' : 'false' ?>;
            if (!hasUniqueError) {
                var modalTambah = new bootstrap.Modal(document.getElementById('modalTambah'));
                modalTambah.show();
            }
        <?php endif; ?>
    });
</script>

<?= $this->endSection() ?>