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

    .table-custom tbody td {
        vertical-align: middle !important;
        font-size: 0.95rem;
        border: 1px solid #dee2e6 !important;
        color: #333;
    }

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
                <h3 class="mb-0 fw-bold header-title">Data Penjualan</h3>
                <p class="text-white-custom mb-0 opacity-75">Kelola transaksi penjualan dan cetak invoice</p>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Home</a></li>
                    <li class="breadcrumb-item active">Penjualan</li>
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
                    <button class="btn btn-custom-add shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                        <i class="fas fa-plus me-1"></i> Tambah Penjualan
                    </button>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="btn-group shadow-sm">
                        <?php $nextOrder = ($current_order == 'ASC') ? 'DESC' : 'ASC'; ?>
                        <a href="<?= base_url('penjualan?sort=tanggal_penjualan&order=' . $nextOrder) ?>" class="btn btn-light border">Tanggal <i class="fas fa-sort"></i></a>
                        <a href="<?= base_url('penjualan?sort=kode_penjualan&order=' . $nextOrder) ?>" class="btn btn-light border">Kode <i class="fas fa-sort"></i></a>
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
                            <th>Pelanggan</th>
                            <th class="text-end">Total Belanja</th>
                            <th>Metode</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($penjualan)): ?>
                            <?php $no = 1;
                            foreach ($penjualan as $p): ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td class="text-center"><?= date('d/m/Y', strtotime($p['tanggal_penjualan'])) ?></td>
                                    <td class="text-center fw-bold text-primary"><?= esc($p['kode_penjualan']) ?></td>
                                    <td><?= esc($p['nama_pelanggan'] ?? 'Umum') ?></td>
                                    <td class="text-end fw-bold">Rp <?= number_format($p['grand_total'], 0, ',', '.') ?></td>
                                    <td class="text-center"><span class="badge bg-info text-dark"><?= esc($p['metode_bayar']) ?></span></td>
                                    <td class="text-center">
                                        <a href="<?= base_url('penjualan/detail/' . $p['penjualan_id']) ?>" class="btn btn-sm btn-info text-white shadow-sm" title="Detail"><i class="fas fa-eye"></i></a>
                                        <button type="button" class="btn btn-danger btn-sm shadow-sm"
                                            onclick="konfirmasiHapus('<?= $p['penjualan_id'] ?>', '<?= esc($p['kode_penjualan']) ?>')"
                                            title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Belum ada data penjualan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <form action="<?= base_url('penjualan/save') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-header text-white" style="background-color: #0c3c61;">
                    <h5 class="modal-title">Input Penjualan Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3 mb-3">
                        <div class="col-md-3">
                            <label class="fw-bold">Kode Transaksi</label>
                            <input type="text" name="kode_penjualan" class="form-control bg-light fw-bold" value="<?= $kode_baru ?>" readonly>
                        </div>
                        <div class="col-md-3">
                            <label class="fw-bold">Tanggal</label>
                            <input type="date" name="tanggal_penjualan" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label class="fw-bold">Pelanggan</label>
                            <select name="pelanggan_id" class="form-select">
                                <option value="">-- Umum --</option>
                                <?php foreach ($pelanggan as $pl): ?>
                                    <option value="<?= $pl['pelanggan_id'] ?>">
                                        <?= esc($pl['nama_pelanggan']) ?> (<?= esc($pl['tipe_pelanggan']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="fw-bold">Metode Bayar</label>
                            <select name="metode_bayar" id="metode_bayar" class="form-select">
                                <option value="Tunai">Tunai</option>
                                <option value="Transfer">Transfer</option>
                                <option value="QRIS">QRIS</option>
                            </select>
                        </div>
                    </div>

                    <hr>

                    <h5 class="fw-bold">Item Produk</h5>
                    <div class="table-responsive border rounded p-2 bg-light">
                        <table class="table table-bordered bg-white mb-0">
                            <thead>
                                <tr class="text-center bg-light">
                                    <th style="width: 35%;">Produk</th>
                                    <th style="width: 15%;">Qty</th>
                                    <th style="width: 20%;">Harga</th>
                                    <th style="width: 20%;">Subtotal</th>
                                    <th style="width: 10%;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="item-list"></tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end fw-bold">Grand Total</td>
                                    <td class="text-end fw-bold text-success">
                                        <span id="grand-total-text">Rp 0</span>
                                        <input type="hidden" id="grand-total-value" value="0">
                                    </td>
                                    <td></td>
                                </tr>
                                <tr class="bg-light">
                                    <td colspan="3" class="text-end fw-bold align-middle">Bayar (Rp)</td>
                                    <td>
                                        <input type="text" name="bayar" id="input-bayar" class="form-control text-end fw-bold" placeholder="0" oninput="hitungKembalian()" required>
                                    </td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-end fw-bold">Kembali</td>
                                    <td class="text-end fw-bold text-primary" id="kembali-text">Rp 0</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <button type="button" class="btn btn-sm btn-info text-white mt-2" onclick="tambahItem()"><i class="fas fa-plus"></i> Tambah Produk</button>

                    <div class="mt-3">
                        <label class="fw-bold">Catatan</label>
                        <textarea name="catatan" class="form-control" rows="1"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" style="background-color: #0c3c61;">Simpan Transaksi</button>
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

<script>
    // 1. DATA PRODUK DARI PHP KE JS
    const produkData = <?= json_encode($produk) ?>;
    let produkOptions = '<option value="">-- Pilih Produk --</option>';

    if (produkData.length > 0) {
        produkData.forEach(item => {
            let id = item.produk_id || item.id_produk || item.id;
            let harga = item.harga_jual || item.harga || 0;
            let stok = item.stok || 0;
            produkOptions += `<option value="${id}" data-harga="${harga}" data-stok="${stok}">
                                ${item.nama_produk} (Stok: ${stok})
                              </option>`;
        });
    }

    // 2. FUNGSI TAMBAH BARIS
    function tambahItem() {
        const row = document.createElement('tr');
        // PERBAIKAN: name="harga_jual[]" agar sesuai controller
        row.innerHTML = `
            <td>
                <select name="produk_id[]" class="form-select shadow-sm" required onchange="updateHarga(this)">
                    ${produkOptions}
                </select>
            </td>
            <td>
                <input type="number" name="jumlah[]" class="form-control text-end" value="1" min="1" oninput="hitungSubtotal(this)" required>
            </td>
            <td>
                <input type="number" name="harga_jual[]" class="form-control text-end bg-light" value="0" readonly>
            </td>
            <td>
                <input type="text" name="subtotal_view[]" class="form-control text-end bg-light" value="0" readonly>
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-danger btn-sm" onclick="hapusItem(this)"><i class="fas fa-trash"></i></button>
            </td>
        `;
        document.getElementById('item-list').appendChild(row);
    }

    // 3. UPDATE HARGA
    function updateHarga(selectElement) {
        const row = selectElement.closest('tr');
        const selectedOption = selectElement.options[selectElement.selectedIndex];
        let harga = parseFloat(selectedOption.getAttribute('data-harga'));
        if (isNaN(harga)) harga = 0;

        // PERBAIKAN: Selector name="harga_jual[]"
        row.querySelector('[name="harga_jual[]"]').value = harga;
        hitungSubtotal(selectElement);
    }

    // 4. HITUNG SUBTOTAL
    function hitungSubtotal(element) {
        const row = element.closest('tr');
        const qty = parseFloat(row.querySelector('[name="jumlah[]"]').value) || 0;
        const harga = parseFloat(row.querySelector('[name="harga_jual[]"]').value) || 0;
        const subtotal = qty * harga;

        row.querySelector('[name="subtotal_view[]"]').value = new Intl.NumberFormat('id-ID').format(subtotal);
        hitungGrandTotal();
    }

    // 5. GRAND TOTAL & KEMBALIAN
    function hitungGrandTotal() {
        let total = 0;
        const rows = document.querySelectorAll('#item-list tr');
        rows.forEach(row => {
            const qty = parseFloat(row.querySelector('[name="jumlah[]"]').value) || 0;
            const harga = parseFloat(row.querySelector('[name="harga_jual[]"]').value) || 0;
            total += (qty * harga);
        });

        // Update UI dan Hidden Value
        document.getElementById('grand-total-text').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
        document.getElementById('grand-total-value').value = total;

        // Trigger hitung kembalian setiap total berubah
        hitungKembalian();
    }

    function hitungKembalian() {
        const total = parseFloat(document.getElementById('grand-total-value').value) || 0;
        // Ambil value bayar, hapus karakter non-angka
        let bayarStr = document.getElementById('input-bayar').value.replace(/[^0-9]/g, '');
        let bayar = parseFloat(bayarStr) || 0;

        // Format ulang tampilan input bayar agar ada ribuan (opsional, visual only)
        // document.getElementById('input-bayar').value = new Intl.NumberFormat('id-ID').format(bayar); 
        // Note: Formatting input value on-the-fly bisa tricky kursornya, jadi biarkan raw atau handle hati-hati.

        let kembali = bayar - total;
        if (kembali < 0) kembali = 0;

        document.getElementById('kembali-text').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(kembali);
    }

    function hapusItem(btn) {
        btn.closest('tr').remove();
        hitungGrandTotal();
    }

    // 6. FUNGSI MODAL HAPUS
    function konfirmasiHapus(id, kode) {
        const textKode = document.getElementById('kodeTransaksiHapus');
        const btnHapus = document.getElementById('btnHapusKonfirm');

        if (textKode) textKode.textContent = kode;
        if (btnHapus) btnHapus.setAttribute('href', `<?= base_url('penjualan/delete'); ?>/${id}`);

        const modalElement = document.getElementById('modalHapus');
        const modal = new bootstrap.Modal(modalElement);
        modal.show();
    }

    // Auto load
    document.addEventListener('DOMContentLoaded', function() {
        tambahItem();
    });
</script>

<?= $this->endSection() ?>