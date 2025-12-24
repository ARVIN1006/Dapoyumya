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

    .img-thumbnail {
        border: 1px solid #ccc;
        border-radius: 8px;
        padding: 2px;
        background-color: #fff;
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
                <h3 class="mb-0 fw-bold header-title">Data Produk</h3>
                <p class="text-white-custom mb-0 opacity-75">Kelola daftar menu dan produk jualan</p>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Home</a></li>
                    <li class="breadcrumb-item active">Data Produk</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid content-floating">

    <div class="card shadow-lg" style="border-top: 3px solid #abababff; border-radius: 15px;">
        <div class="card-body">

            <div class="mb-3">
                <button type="button" class="btn btn-primary shadow-sm"
                    style="background-color: #0c3c61; border-color: #0c3c61;"
                    data-bs-toggle="modal" data-bs-target="#modalTambahProduk">
                    <i class="fas fa-plus me-1"></i> Tambah Produk Baru
                </button>
            </div>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert" style="border-left: 5px solid #28a745;">
                    <i class="fas fa-check-circle me-2"></i> <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('validation_errors')): ?>
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert" style="border-left: 5px solid #dc3545;">
                    <strong><i class="fas fa-exclamation-triangle me-2"></i> Gagal Menyimpan!</strong>
                    <ul class="mb-0 mt-1">
                        <?php foreach (session()->getFlashdata('validation_errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-custom text-nowrap mb-0">
                    <thead class="text-center">
                        <tr>
                            <th>No</th>
                            <th style="width: 120px;">Foto</th>
                            <th>ID Tetap</th>
                            <th>Kode Label</th>

                            <th>Nama Produk</th>

                            <th>Kategori</th>
                            <th>Jenis</th>
                            <th>Sistem</th>
                            <th>Isi/Pack</th>
                            <th>Catatan</th>
                            <th class="text-end">HPP (Modal)</th>
                            <th class="text-end">Harga Jual</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($produk)): ?>
                            <?php $no = 1;
                            foreach ($produk as $p): ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td class="text-center">
                                        <img src="<?= base_url('img/produk/' . esc($p['foto_produk'] ?? 'default.png')) ?>"
                                            class="img-thumbnail shadow-sm"
                                            style="width: 100px; height: 100px; object-fit: cover;">
                                    </td>
                                    <td class="text-center text-dark">PR<?= sprintf('%03d', $p['produk_id']) ?></td>
                                    <td class="text-center text-dark"><?= esc($p['kode_produk']) ?></td>

                                    <td class="text-start text-dark"><?= esc($p['nama_produk']) ?></td>

                                    <td class="text-center text-dark"><?= esc($p['nama_kategori']) ?></td>
                                    <td class="text-center">
                                        <?php
                                        $badge = 'secondary';
                                        if ($p['jenis'] == 'Frozen') $badge = 'info text-dark';
                                        elseif ($p['jenis'] == 'Goreng') $badge = 'warning text-dark';
                                        elseif ($p['jenis'] == 'Kukus') $badge = 'success';
                                        elseif ($p['jenis'] == 'Saos') $badge = 'danger';
                                        ?>
                                        <span class="badge bg-<?= $badge ?>"><?= esc($p['jenis']) ?></span>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($p['sistem'] == 'Ready'): ?>
                                            <span class="badge bg-success">Ready</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark">PO</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center"><?= esc($p['isi_per_pack']) ?></td>
                                    <td class="text-center small text-dark"><?= esc($p['catatan'] ?: '-') ?></td>
                                    <td class="text-end text-dark">Rp<?= number_format($p['hpp_per_unit'], 0, ',', '.') ?></td>
                                    <td class="text-end text-dark">Rp<?= number_format($p['harga'], 0, ',', '.') ?></td>
                                    <td class="text-center text-dark">
                                        <?php if ($p['sistem'] == 'PO'): ?>
                                            <span class="text-muted">-</span>
                                        <?php else: ?>
                                            <?= esc($p['stok']) ?> <?= esc($p['nama_satuan']) ?>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($p['status'] == 'Aktif'): ?>
                                            <span class="badge bg-success">Aktif</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Nonaktif</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-warning btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $p['produk_id'] ?>">
                                            <i class="fas fa-edit"></i>
                                        </button>

                                        <button type="button" class="btn btn-danger btn-sm shadow-sm"
                                            data-bs-toggle="modal" data-bs-target="#modalHapus"
                                            data-id="<?= $p['produk_id'] ?>"
                                            data-nama="<?= esc($p['nama_produk']) ?>">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="15" class="text-center py-4 text-muted">Belum ada data produk</td>
                            </tr>
                        <?php endif ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambahProduk" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header text-white" style="background-color: #0c3c61ff;">
                <h5 class="modal-title">Tambah Produk Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('produk/save') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="alert alert-light border-start border-5 border-info py-2 mb-3">
                        <small><i class="fas fa-info-circle text-info"></i> Kode Tetap & Label akan digenerate otomatis.</small>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3"><label>Nama Produk <span class="text-danger">*</span></label><input type="text" name="nama_produk" class="form-control" required></div>
                            <div class="form-group mb-3"><label>Kategori <span class="text-danger">*</span></label><select name="kategori_id" class="form-control" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    <?php foreach ($kategori as $k): ?><option value="<?= $k['kategori_id'] ?>"><?= $k['nama_kategori'] ?></option><?php endforeach; ?>
                                </select></div>
                            <div class="form-group mb-3"><label>Jenis Olahan <span class="text-danger">*</span></label><select name="jenis" class="form-control" required>
                                    <option value="Frozen">Frozen (Beku)</option>
                                    <option value="Goreng">Goreng</option>
                                    <option value="Kukus">Kukus</option>
                                    <option value="Saos">Saos</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select></div>
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group mb-3"><label>Sistem Order</label><select name="sistem" id="sistem_tambah" class="form-control" onchange="toggleStok('tambah')">
                                            <option value="Ready">Ready Stock</option>
                                            <option value="PO">Pre-Order</option>
                                        </select></div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group mb-3"><label>Status</label><select name="status" class="form-control">
                                            <option value="Aktif">Aktif</option>
                                            <option value="Nonaktif">Nonaktif</option>
                                        </select></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group mb-3"><label>HPP</label><input type="number" name="hpp_per_unit" class="form-control" required></div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group mb-3"><label>Harga Jual</label><input type="number" name="harga" class="form-control" required></div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group mb-3"><label>Stok <span class="text-danger" id="label_stok_tambah">*</span></label><input type="number" name="stok" id="stok_tambah" class="form-control" required min="0"></div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group mb-3"><label>Isi / Pack</label><input type="number" name="isi_per_pack" class="form-control" required min="1" value="1"></div>
                                </div>
                            </div>
                            <div class="form-group mb-3"><label>Satuan</label><select name="satuan_produk" class="form-control" required>
                                    <option value="">-- Pilih --</option><?php foreach ($satuan as $s): ?><option value="<?= $s['satuan_id'] ?>"><?= $s['nama_satuan'] ?></option><?php endforeach; ?>
                                </select></div>
                            <div class="form-group mb-3"><label>Catatan</label><select name="catatan" class="form-control">
                                    <option value="">- Tidak Ada -</option>
                                    <option value="Belum termasuk Chili Oil">Belum termasuk Chili Oil</option>
                                    <option value="Tidak dapat Chili Oil">Tidak dapat Chili Oil</option>
                                    <option value="Free Chili Oil">Free Chili Oil</option>
                                </select></div>
                        </div>
                    </div>
                    <div class="form-group mb-3"><label>Foto Produk</label><input type="file" class="form-control" name="foto_produk" accept="image/*"></div>
                    <div class="form-group"><label>Deskripsi</label><textarea name="deskripsi" class="form-control" rows="2"></textarea></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" style="background-color: #0c3c61ff; border-color: #0c3c61ff;">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php foreach ($produk as $p): ?>
    <div class="modal fade" id="modalEdit<?= $p['produk_id'] ?>" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title">Edit Produk: <b><?= esc($p['nama_produk']) ?></b></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="<?= base_url('produk/update/' . $p['produk_id']) ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <input type="hidden" name="_method" value="PUT">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3"><label>Nama Produk</label><input type="text" name="nama_produk" class="form-control" value="<?= esc($p['nama_produk']) ?>" required></div>
                                <div class="form-group mb-3"><label>Kategori</label><select name="kategori_id" class="form-control" required><?php foreach ($kategori as $k): ?><option value="<?= $k['kategori_id'] ?>" <?= ($p['kategori_id'] == $k['kategori_id']) ? 'selected' : '' ?>><?= $k['nama_kategori'] ?></option><?php endforeach; ?></select></div>
                                <div class="form-group mb-3"><label>Jenis Olahan</label><select name="jenis" class="form-control" required>
                                        <option value="Frozen" <?= ($p['jenis'] == 'Frozen') ? 'selected' : '' ?>>Frozen</option>
                                        <option value="Goreng" <?= ($p['jenis'] == 'Goreng') ? 'selected' : '' ?>>Goreng</option>
                                        <option value="Kukus" <?= ($p['jenis'] == 'Kukus') ? 'selected' : '' ?>>Kukus</option>
                                        <option value="Saos" <?= ($p['jenis'] == 'Saos') ? 'selected' : '' ?>>Saos</option>
                                        <option value="Lainnya" <?= ($p['jenis'] == 'Lainnya') ? 'selected' : '' ?>>Lainnya</option>
                                    </select></div>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group mb-3"><label>Sistem Order</label><select name="sistem" id="sistem_edit_<?= $p['produk_id'] ?>" class="form-control" onchange="toggleStok('<?= $p['produk_id'] ?>')">
                                                <option value="Ready" <?= ($p['sistem'] == 'Ready') ? 'selected' : '' ?>>Ready Stock</option>
                                                <option value="PO" <?= ($p['sistem'] == 'PO') ? 'selected' : '' ?>>Pre-Order</option>
                                            </select></div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group mb-3"><label>Status</label><select name="status" class="form-control">
                                                <option value="Aktif" <?= ($p['status'] == 'Aktif') ? 'selected' : '' ?>>Aktif</option>
                                                <option value="Nonaktif" <?= ($p['status'] == 'Nonaktif') ? 'selected' : '' ?>>Nonaktif</option>
                                            </select></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group mb-3"><label>HPP</label><input type="number" name="hpp_per_unit" class="form-control" value="<?= intval($p['hpp_per_unit']) ?>" required></div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group mb-3"><label>Harga Jual</label><input type="number" name="harga" class="form-control" value="<?= intval($p['harga']) ?>" required></div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group mb-3"><label>Stok <span class="text-danger" id="label_stok_edit_<?= $p['produk_id'] ?>" style="<?= ($p['sistem'] == 'PO') ? 'display:none' : '' ?>">*</span></label><input type="number" name="stok" id="stok_edit_<?= $p['produk_id'] ?>" class="form-control" value="<?= esc($p['stok']) ?>" min="0" <?= ($p['sistem'] == 'PO') ? '' : 'required' ?> <?= ($p['sistem'] == 'PO') ? 'disabled' : '' ?>></div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group mb-3"><label>Isi / Pack</label><input type="number" name="isi_per_pack" class="form-control" value="<?= esc($p['isi_per_pack']) ?>" required></div>
                                    </div>
                                </div>
                                <div class="form-group mb-3"><label>Satuan</label><select name="satuan_produk" class="form-control" required><?php foreach ($satuan as $s): ?><option value="<?= $s['satuan_id'] ?>" <?= ($p['satuan_produk'] == $s['satuan_id']) ? 'selected' : '' ?>><?= $s['nama_satuan'] ?></option><?php endforeach; ?></select></div>
                                <div class="form-group mb-3"><label>Catatan</label><select name="catatan" class="form-control">
                                        <option value="">- Tidak Ada -</option>
                                        <option value="Belum termasuk Chili Oil" <?= ($p['catatan'] == 'Belum termasuk Chili Oil') ? 'selected' : '' ?>>Belum termasuk Chili Oil</option>
                                        <option value="Tidak dapat Chili Oil" <?= ($p['catatan'] == 'Tidak dapat Chili Oil') ? 'selected' : '' ?>>Tidak dapat Chili Oil</option>
                                        <option value="Free Chili Oil" <?= ($p['catatan'] == 'Free Chili Oil') ? 'selected' : '' ?>>Free Chili Oil</option>
                                    </select></div>
                            </div>
                        </div>
                        <div class="form-group mb-3"><label>Ganti Foto</label><input type="file" class="form-control" name="foto_produk" accept="image/*"></div>
                        <div class="form-group"><label>Deskripsi</label><textarea name="deskripsi" class="form-control" rows="2"><?= esc($p['deskripsi']) ?></textarea></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning">Update</button>
                    </div>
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

                <p class="mb-1">Apakah Anda yakin ingin menghapus produk:</p>
                <h5 class="fw-bold text-dark" id="namaProdukHapus">...</h5>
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
    function toggleStok(id) {
        let sistemSelect, stokInput, stokLabel;
        if (id === 'tambah') {
            sistemSelect = document.getElementById('sistem_tambah');
            stokInput = document.getElementById('stok_tambah');
            stokLabel = document.getElementById('label_stok_tambah');
        } else {
            sistemSelect = document.getElementById('sistem_edit_' + id);
            stokInput = document.getElementById('stok_edit_' + id);
            stokLabel = document.getElementById('label_stok_edit_' + id);
        }

        if (sistemSelect.value === 'PO') {
            stokInput.removeAttribute('required');
            stokInput.disabled = true;
            stokInput.value = 0;
            if (stokLabel) stokLabel.style.display = 'none';
        } else {
            stokInput.setAttribute('required', 'required');
            stokInput.disabled = false;
            if (stokLabel) stokLabel.style.display = 'inline';
        }
    }

    // Script untuk mengisi data ke Modal Hapus
    document.addEventListener("DOMContentLoaded", function() {
        const modalHapus = document.getElementById('modalHapus');
        if (modalHapus) {
            modalHapus.addEventListener('show.bs.modal', function(event) {
                // Tombol yang diklik
                const button = event.relatedTarget.closest('.btn');

                // Ambil data dari atribut tombol
                const id = button.getAttribute('data-id');
                const nama = button.getAttribute('data-nama');

                // Isi ke dalam Modal
                document.getElementById('namaProdukHapus').textContent = nama;
                document.getElementById('formHapus').action = `<?= base_url('produk/delete'); ?>/${id}`;
            });
        }
    });
</script>

<?= $this->endSection() ?>