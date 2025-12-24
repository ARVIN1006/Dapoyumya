<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>
<?php helper('form'); ?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

    body,
    .card,
    .modal,
    input,
    select,
    textarea,
    table,
    .btn {
        font-family: 'Poppins', sans-serif !important;
    }

    /* HEADER TABEL */
    .table-custom thead th {
        background-color: #3c2512ff;
        color: #ffffff;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        border: 1px solid #000 !important;
        vertical-align: middle;
        text-align: center;
    }

    /* BODY TABEL */
    .table-custom tbody td {
        vertical-align: middle !important;
        font-size: 0.95rem;
        border: 1px solid #dee2e6 !important;
        color: #333;
    }

    /* INPUT READONLY (HARGA & SUBTOTAL) */
    .input-readonly {
        background-color: #e9ecef !important;
        cursor: not-allowed;
        font-weight: bold;
        color: #495057;
        border: 1px solid #ced4da;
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

    /* BREADCRUMB */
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
</style>

<div class="header-gradient">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-sm-6">
                <h3 class="mb-0 fw-bold header-title">Data Pembelian</h3>
                <p class="text-white-custom mb-0 opacity-75">Kelola stok masuk barang dagang (Trading)</p>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Home</a></li>
                    <li class="breadcrumb-item active">Data Pembelian</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid content-floating">
    <div class="card shadow-lg" style="border-top: 3px solid #abababff; border-radius: 15px;">
        <div class="card-body">
            <div class="row mb-3 align-items-center">
                <div class="col-md-6">
                    <button class="btn btn-custom-add shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahPembelian">
                        <i class="fas fa-plus me-1"></i> Tambah Pembelian Barang
                    </button>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="btn-group shadow-sm">
                        <?php $nextOrder = ($current_order == 'ASC') ? 'DESC' : 'ASC'; ?>
                        <a href="<?= base_url('pembelian?sort=tanggal_pembelian&order=' . $nextOrder) ?>" class="btn btn-light border">Tanggal <i class="fas fa-sort"></i></a>
                        <a href="<?= base_url('pembelian?sort=pemasok_id&order=' . $nextOrder) ?>" class="btn btn-light border">Pemasok <i class="fas fa-sort"></i></a>
                    </div>
                </div>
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
                            <th>Tanggal</th>
                            <th>Kode</th>
                            <th>Pemasok</th>
                            <th>Total Pesan</th>
                            <th>Brg Kurang</th>
                            <th class="text-end">Total Harga</th>
                            <th>Status Bayar</th>
                            <th>Status Barang</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $grandTotalHarga = 0;
                        $grandTotalPesan = 0;
                        ?>
                        <?php if (!empty($pembelian)): ?>
                            <?php $no = 1;
                            foreach ($pembelian as $b):
                                $barang_kurang = (int)($b['total_pesanan'] ?? 0) - (int)($b['total_diterima'] ?? 0);
                                $grandTotalHarga += $b['total_harga'];
                                $grandTotalPesan += ($b['total_pesanan'] ?? 0);
                                $tampilTanggal = ($b['tanggal_pembelian']) ? date('d/m/Y', strtotime($b['tanggal_pembelian'])) : '-';
                            ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td class="text-center"><?= $tampilTanggal ?></td>
                                    <td class="text-center fw-bold text-primary"><?= esc($b['kode_pembelian']) ?></td>
                                    <td><?= esc($b['nama_pemasok']) ?></td>
                                    <td class="text-center font-weight-bold"><?= number_format($b['total_pesanan'] ?? 0, 0, ',', '.') ?></td>
                                    <td class="text-center">
                                        <?php if ($barang_kurang > 0): ?>
                                            <span class="badge bg-danger"><?= $barang_kurang ?></span>
                                        <?php else: ?>
                                            <span class="badge bg-success">0</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end fw-bold">Rp<?= number_format($b['total_harga'], 0, ',', '.') ?></td>
                                    <td class="text-center">
                                        <span class="badge <?= ($b['status_pembayaran'] == 'Lunas') ? 'bg-success' : 'bg-danger' ?>">
                                            <?= esc($b['status_pembayaran']) ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge <?= ($b['status_pembelian'] == 'Selesai') ? 'bg-primary' : 'bg-warning text-dark' ?>">
                                            <?= esc($b['status_pembelian']) ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group shadow-sm">
                                            <a href="<?= base_url('pembelian/detail/' . $b['pembelian_id']) ?>" class="btn btn-info btn-sm text-white" title="Detail"><i class="fas fa-eye"></i></a>
                                            <button type="button" class="btn btn-warning btn-sm" onclick="editPembelian('<?= $b['pembelian_id'] ?>')" title="Edit"><i class="fas fa-edit"></i></button>
                                            <button type="button" class="btn btn-danger btn-sm" onclick="konfirmasiHapus('<?= $b['pembelian_id'] ?>', '<?= esc($b['kode_pembelian']) ?>')" title="Hapus"><i class="fas fa-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="10" class="text-center py-4 text-muted">Belum ada data pembelian</td>
                            </tr>
                        <?php endif ?>
                    </tbody>
                    <?php if (!empty($pembelian)): ?>
                        <tfoot style="background-color: #f0f0f0; border-top: 2px solid #a89696ff;">
                            <tr>
                                <td colspan="4" class="text-end fw-bold text-dark">TOTAL KESELURUHAN :</td>
                                <td class="text-center fw-bold text-dark" style="background-color: #e8f5e9;"><?= number_format($grandTotalPesan, 0, ',', '.') ?></td>
                                <td></td>
                                <td class="text-end fw-bold text-dark" style="background-color: #e8f5e9;">Rp<?= number_format($grandTotalHarga, 0, ',', '.') ?></td>
                                <td colspan="3"></td>
                            </tr>
                        </tfoot>
                    <?php endif; ?>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambahPembelian" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <form action="<?= base_url('pembelian/save') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-header text-white" style="background-color: #0c3c61ff;">
                    <h5 class="modal-title">Tambah Pembelian Barang</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3 mb-3">
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Kode Transaksi</label>
                            <input type="text" name="kode_pembelian" class="form-control bg-light fw-bold" value="<?= $kode_baru ?? 'PB-XXXX' ?>" readonly>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="tanggal_pembelian" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Pemasok <span class="text-danger">*</span></label>
                            <select name="pemasok_id" class="form-select" required>
                                <option value="">-- Pilih Pemasok --</option>
                                <?php if (!empty($pemasok)): foreach ($pemasok as $p): ?>
                                        <option value="<?= $p['pemasok_id'] ?>">
                                            <?= esc($p['nama_pemasok']) ?> (<?= esc($p['kategori']) ?>)
                                        </option>
                                <?php endforeach;
                                endif; ?>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-bold">Status Bayar</label>
                            <select name="status_bayar" id="status_bayar_add" class="form-select" onchange="toggleMetodeBayar('add')" required>
                                <option value="Belum Lunas">Belum Lunas</option>
                                <option value="Lunas">Lunas</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Metode Bayar</label>
                            <select name="metode_pembayaran" id="metode_pembayaran_add" class="form-select" disabled>
                                <option value="">- Otomatis -</option>
                                <option value="Kas">Kas (Tunai)</option>
                                <option value="Bank">Bank (Transfer)</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Status Barang</label>
                            <select name="status_pembelian" class="form-select" required>
                                <option value="Pending">Pending (Barang Belum Sampai)</option>
                                <option value="Selesai" selected>Selesai (Stok Masuk)</option>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Catatan</label>
                            <textarea name="catatan" class="form-control" rows="1"></textarea>
                        </div>
                    </div>
                    <hr>
                    <h5 class="mb-2 fw-bold text-dark">Item Barang</h5>
                    <div class="table-responsive border rounded p-2 bg-light">
                        <table class="table table-bordered bg-white mb-0">
                            <thead class="text-center bg-light">
                                <tr>
                                    <th style="width: 35%;">Nama Produk</th>
                                    <th style="width: 15%;">Jumlah</th>
                                    <th style="width: 20%;">Harga Beli (Satuan)</th>
                                    <th style="width: 20%;">Subtotal</th>
                                    <th style="width: 10%;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="item-list"></tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end fw-bold">Total Keseluruhan</td>
                                    <td class="text-end fw-bold text-success" id="grand-total">Rp 0</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <button type="button" class="btn btn-info text-white btn-sm mt-2 shadow-sm" onclick="tambahItem()"><i class="fas fa-plus"></i> Tambah Item</button>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" style="background-color: #0c3c61ff; border-color: #0c3c61ff;">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEditPembelian" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">Edit Data Pembelian</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEditPembelian" action="" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="_method" value="PUT">
                <input type="hidden" name="pembelian_id" id="edit_pembelian_id">
                <div class="modal-body">
                    <div class="row g-3 mb-3">
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Kode Transaksi</label>
                            <input type="text" name="kode_pembelian" id="edit_kode" class="form-control bg-light fw-bold" readonly>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Tanggal</label>
                            <input type="date" name="tanggal_pembelian" id="edit_tanggal" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Pemasok</label>
                            <select name="pemasok_id" id="edit_pemasok" class="form-select" required>
                                <option value="">-- Pilih Pemasok --</option>
                                <?php if (!empty($pemasok)): foreach ($pemasok as $p): ?>
                                        <option value="<?= $p['pemasok_id'] ?>">
                                            <?= esc($p['nama_pemasok']) ?>
                                        </option>
                                <?php endforeach;
                                endif; ?>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-bold">Status Pembayaran</label>
                            <select name="status_bayar" id="edit_status_bayar" class="form-select" onchange="toggleMetodeBayar('edit')">
                                <option value="Belum Lunas">Belum Lunas</option>
                                <option value="Lunas">Lunas</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Metode Bayar</label>
                            <select name="metode_pembayaran" id="edit_metode_pembayaran" class="form-select" disabled>
                                <option value="">- Pilih -</option>
                                <option value="Kas">Kas (Tunai)</option>
                                <option value="Bank">Bank (Transfer)</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Status Barang</label>
                            <select name="status_pembelian" id="edit_status_pembelian" class="form-select">
                                <option value="Pending">Pending (Barang Belum Sampai)</option>
                                <option value="Selesai">Selesai (Stok Masuk)</option>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Catatan</label>
                            <textarea name="catatan" id="edit_catatan" class="form-control" rows="1"></textarea>
                        </div>
                    </div>
                    <hr>
                    <h5 class="mb-2 fw-bold text-dark">Edit Item Barang</h5>
                    <div class="table-responsive border rounded p-2 bg-light">
                        <table class="table table-bordered bg-white mb-0">
                            <thead class="text-center bg-light">
                                <tr>
                                    <th style="width: 35%;">Nama Produk</th>
                                    <th style="width: 15%;">Jumlah</th>
                                    <th style="width: 20%;">Harga Beli (Satuan)</th>
                                    <th style="width: 20%;">Subtotal</th>
                                    <th style="width: 10%;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="edit-item-list"></tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end fw-bold">Total Keseluruhan</td>
                                    <td class="text-end fw-bold text-success" id="edit-grand-total">Rp 0</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <button type="button" class="btn btn-info text-white btn-sm mt-2 shadow-sm" onclick="tambahItemEdit()"><i class="fas fa-plus"></i> Tambah Item</button>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">Update Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalHapus" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header text-white" style="background-color: #740000;">
                <h5 class="modal-title"><i class="fas fa-exclamation-triangle me-2"></i>Konfirmasi Hapus</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-4">
                <i class="fas fa-trash-alt fa-3x mb-3" style="color: #740000;"></i>
                <p class="mb-1">Apakah Anda yakin ingin menghapus transaksi:</p>
                <h5 class="fw-bold text-dark" id="kodeTransaksiHapus">...</h5>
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
    // 1. DATA MASTER DARI PHP KE JS (Menggunakan Variabel Produk)
    const produkData = <?= !empty($produk) ? json_encode($produk) : '[]' ?>;

    // --- GENERATE DROPDOWN PRODUK ---
    function getProductOptions(selectedId = null) {
        let options = '<option value="" data-harga="0">-- Pilih Produk --</option>';
        produkData.forEach(item => {
            const id = item.produk_id;
            const harga = item.hpp_per_unit || item.harga || 0; // Menggunakan HPP/Harga Beli
            const selected = (id == selectedId) ? 'selected' : '';
            options += `<option value="${id}" data-harga="${harga}" ${selected}>${item.nama_produk}</option>`;
        });
        return options;
    }

    // --- UPDATE HARGA SAAT PRODUK DIPILIH ---
    function updateHarga(el) {
        const row = el.closest('tr');
        // Ambil harga dari atribut data-harga pada option yang dipilih
        const harga = parseFloat(el.options[el.selectedIndex].getAttribute('data-harga')) || 0;

        // Isi ke input harga (bisa diedit jika harga beli berubah)
        row.querySelector('[name="harga[]"]').value = harga;

        // Trigger hitung subtotal
        hitungSub(el);
    }

    // --- LOGIC MODAL TAMBAH ---
    function tambahItem() {
        const options = getProductOptions();
        const row = `<tr>
            <td>
                <select name="produk_id[]" class="form-select shadow-sm" required onchange="updateHarga(this)">
                    ${options}
                </select>
            </td>
            <td>
                <input type="number" name="jumlah[]" class="form-control text-end" value="1" min="1" oninput="hitungSub(this)" required>
            </td>
            <td>
                <input type="number" name="harga[]" class="form-control text-end" value="0" oninput="hitungSub(this)" required>
            </td>
            <td>
                <input type="text" name="subtotal_view[]" class="form-control text-end input-readonly" value="0" readonly>
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-danger btn-sm" onclick="hapusRow(this)"><i class="fas fa-trash"></i></button>
            </td>
        </tr>`;
        document.getElementById('item-list').insertAdjacentHTML('beforeend', row);
    }

    // --- LOGIC MODAL EDIT ---
    function tambahItemEdit(produkId = '', jumlah = 1, harga = 0) {
        const options = getProductOptions(produkId);

        const row = `<tr>
            <td>
                <select name="produk_id[]" class="form-select shadow-sm" required onchange="updateHarga(this)">
                    ${options}
                </select>
            </td>
            <td>
                <input type="number" name="jumlah[]" class="form-control text-end" value="${jumlah}" min="1" oninput="hitungSub(this)" required>
            </td>
            <td>
                <input type="number" name="harga[]" class="form-control text-end" value="${harga}" oninput="hitungSub(this)" required>
            </td>
            <td>
                <input type="text" name="subtotal_view[]" class="form-control text-end input-readonly" value="${formatRupiah(jumlah * harga)}" readonly>
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-danger btn-sm" onclick="hapusRow(this)"><i class="fas fa-trash"></i></button>
            </td>
        </tr>`;

        const tempDiv = document.createElement('tbody');
        tempDiv.innerHTML = row;
        const newRow = tempDiv.firstElementChild;
        document.getElementById('edit-item-list').appendChild(newRow);
        hitungGrandTotal('edit');
    }

    // --- FUNGSI LOAD DATA EDIT ---
    function editPembelian(id) {
        document.getElementById('edit-item-list').innerHTML = '';

        fetch(`<?= base_url('pembelian/getDetailJson') ?>/${id}`)
            .then(response => response.json())
            .then(data => {
                if (data) {
                    document.getElementById('formEditPembelian').action = `<?= base_url('pembelian/update') ?>/${id}`;
                    document.getElementById('edit_pembelian_id').value = id;
                    document.getElementById('edit_kode').value = data.header.kode_pembelian;
                    document.getElementById('edit_tanggal').value = data.header.tanggal_pembelian;
                    document.getElementById('edit_pemasok').value = data.header.pemasok_id;
                    document.getElementById('edit_status_bayar').value = data.header.status_pembayaran;
                    document.getElementById('edit_status_pembelian').value = data.header.status_pembelian;
                    document.getElementById('edit_catatan').value = data.header.catatan || data.header.keterangan || '';

                    // --- POPULATE METODE BAYAR ---
                    // Pastikan data.header.metode_pembayaran ada dari JSON backend
                    if (data.header.metode_pembayaran) {
                        document.getElementById('edit_metode_pembayaran').value = data.header.metode_pembayaran;
                    } else {
                        document.getElementById('edit_metode_pembayaran').value = '';
                    }
                    // Trigger toggle agar state disabled/enabled benar
                    toggleMetodeBayar('edit');

                    if (data.detail && data.detail.length > 0) {
                        data.detail.forEach(item => {
                            // Menggunakan produk_id dari detail
                            tambahItemEdit(item.produk_id, item.jumlah_pesan, item.harga);
                        });
                    }
                    var modal = new bootstrap.Modal(document.getElementById('modalEditPembelian'));
                    modal.show();
                } else {
                    alert('Gagal mengambil data.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Gagal koneksi ke server.');
            });
    }

    // --- PERHITUNGAN OTOMATIS ---
    function hitungSub(el) {
        const row = el.closest('tr');
        const qty = parseFloat(row.querySelector('[name="jumlah[]"]').value) || 0;
        const harga = parseFloat(row.querySelector('[name="harga[]"]').value) || 0;

        const subtotal = qty * harga;
        row.querySelector('[name="subtotal_view[]"]').value = formatRupiah(subtotal);

        const isInEdit = row.closest('#edit-item-list') !== null;
        hitungGrandTotal(isInEdit ? 'edit' : 'add');
    }

    function hitungGrandTotal(mode = 'add') {
        let total = 0;
        const selector = (mode === 'edit') ? '#edit-item-list tr' : '#item-list tr';
        const targetId = (mode === 'edit') ? 'edit-grand-total' : 'grand-total';

        document.querySelectorAll(selector).forEach(row => {
            const qty = parseFloat(row.querySelector('[name="jumlah[]"]').value) || 0;
            const harga = parseFloat(row.querySelector('[name="harga[]"]').value) || 0;
            total += (qty * harga);
        });
        document.getElementById(targetId).textContent = 'Rp ' + formatRupiah(total);
    }

    function hapusRow(btn) {
        const tbody = btn.closest('tbody');
        const isInEdit = tbody.id === 'edit-item-list';
        btn.closest('tr').remove();
        hitungGrandTotal(isInEdit ? 'edit' : 'add');
    }

    function formatRupiah(angka) {
        return new Intl.NumberFormat('id-ID').format(angka);
    }

    function konfirmasiHapus(id, kode) {
        document.getElementById('kodeTransaksiHapus').textContent = kode;
        document.getElementById('btnHapusKonfirm').setAttribute('href', `<?= base_url('pembelian/delete'); ?>/${id}`);
        var modal = new bootstrap.Modal(document.getElementById('modalHapus'));
        modal.show();
    }

    function toggleMetodeBayar(suffix) {
        // suffix bisa 'add' atau 'edit' tergantung ID element
        const statusEl = document.getElementById('status_bayar_' + suffix);
        const metodeEl = document.getElementById('metode_pembayaran_' + suffix);

        if (statusEl && metodeEl) {
            if (statusEl.value === 'Lunas') {
                metodeEl.removeAttribute('disabled');
                metodeEl.setAttribute('required', 'required');
                // Default ke Kas jika kosong
                if (metodeEl.value === '') metodeEl.value = 'Kas';
            } else {
                metodeEl.setAttribute('disabled', 'disabled');
                metodeEl.removeAttribute('required');
                metodeEl.value = '';
            }
        }
    }

    // Panggil sekali saat load untuk memastikan state awal benar
    document.addEventListener('DOMContentLoaded', function() {
        toggleMetodeBayar('add');
    });
</script>
<?= $this->endSection() ?>