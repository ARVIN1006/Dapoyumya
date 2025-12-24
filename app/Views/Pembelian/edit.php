<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>
<?php helper('form'); ?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

    body,
    .card,
    input,
    select,
    textarea,
    table,
    .btn {
        font-family: 'Poppins', sans-serif !important;
    }

    .table-custom thead th {
        background-color: #3c2512;
        color: white;
        vertical-align: middle;
        text-align: center;
    }
</style>

<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0" style="font-weight: 700; color: #000;">Edit Pembelian</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="<?= base_url('pembelian') ?>" class="nav-link" style="color: #800000;">Kembali</a></li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="dashboard-container">
    <div class="card shadow-sm">
        <div class="card-body">
            <form action="<?= base_url('pembelian/update/' . $pembelian['pembelian_id']) ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="pembelian_id" value="<?= $pembelian['pembelian_id'] ?>">

                <div class="row g-3 mb-3">
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Kode Pembelian</label>
                        <input type="text" name="kode_pembelian" class="form-control bg-light fw-bold" value="<?= $pembelian['kode_pembelian'] ?>" readonly>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Tanggal</label>
                        <input type="date" name="tanggal_pembelian" class="form-control" value="<?= $pembelian['tanggal_pembelian'] ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Pemasok</label>
                        <select name="pemasok_id" class="form-select" required>
                            <option value="">-- Pilih Pemasok --</option>
                            <?php foreach ($pemasok as $p): ?>
                                <option value="<?= $p['pemasok_id'] ?>" <?= ($p['pemasok_id'] == $pembelian['pemasok_id']) ? 'selected' : '' ?>>
                                    <?= esc($p['nama_pemasok']) ?> (<?= esc($p['kategori']) ?>)
                                </option>
                            <?php endforeach ?>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold text-primary">Status Pembayaran</label>
                        <select name="status_bayar" id="status_bayar_edit" class="form-select border-primary" onchange="toggleMetodeBayar('edit')" required>
                            <option value="Belum Lunas" <?= ($pembelian['status_pembayaran'] == 'Belum Lunas') ? 'selected' : '' ?>>Belum Lunas</option>
                            <option value="Lunas" <?= ($pembelian['status_pembayaran'] == 'Lunas') ? 'selected' : '' ?>>Lunas</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold text-primary">Metode Bayar</label>
                        <select name="metode_pembayaran" id="metode_pembayaran_edit" class="form-select border-primary" <?= ($pembelian['status_pembayaran'] == 'Belum Lunas') ? 'disabled' : '' ?>>
                            <option value="">- Pilih -</option>
                            <option value="Kas" <?= ($pembelian['metode_pembayaran'] ?? '') == 'Kas' ? 'selected' : '' ?>>Kas (Tunai)</option>
                            <option value="Bank" <?= ($pembelian['metode_pembayaran'] ?? '') == 'Bank' ? 'selected' : '' ?>>Bank (Transfer)</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold text-success">Status Barang</label>
                        <select name="status_pembelian" class="form-select border-success" required>
                            <option value="Pending" <?= ($pembelian['status_pembelian'] == 'Pending') ? 'selected' : '' ?>>Pending</option>
                            <option value="Selesai" <?= ($pembelian['status_pembelian'] == 'Selesai') ? 'selected' : '' ?>>Selesai</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="1"><?= $pembelian['keterangan'] ?></textarea>
                    </div>
                </div>

                <hr>
                <h5 class="mb-3 fw-bold text-dark">Item Barang</h5>

                <div class="table-responsive border rounded p-2 bg-light">
                    <table class="table table-bordered bg-white">
                        <thead class="text-center bg-light">
                            <tr>
                                <th style="width: 30%;">Nama Produk</th>
                                <th style="width: 15%;">Jumlah</th>
                                <th style="width: 20%;">Harga Beli</th>
                                <th style="width: 20%;">Subtotal</th>
                                <th style="width: 10%;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="item-list">
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end fw-bold">Total Keseluruhan</td>
                                <td class="text-end fw-bold text-success" id="grand-total">Rp 0</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <button type="button" class="btn btn-info text-white btn-sm mt-2 shadow-sm" onclick="tambahItem()">
                    <i class="fas fa-plus"></i> Tambah Item
                </button>

                <div class="mt-4 text-end">
                    <a href="<?= base_url('pembelian') ?>" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-warning" style="background-color: #ffc107; border-color: #ffc107; color: #000;">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('page_scripts') ?>
<script>
    // Data Produk dari PHP
    const produkData = <?= json_encode($produk) ?>;

    // Data Detail Lama dari Controller
    const existingDetail = <?= json_encode($detail_items) ?>;

    // Fungsi Tambah Baris
    function tambahItem(data = null) {
        const itemList = document.getElementById('item-list');
        const newRow = document.createElement('tr');

        // Jika data ada (dari database), pakai nilainya
        let valProduk = data ? data.produk_id : '';
        let valJml = data ? data.jumlah_pesan : 1;
        let valHarga = data ? data.harga : 0;
        let valSub = data ? data.subtotal : 0;

        // Generate Dropdown
        let rowOptions = '<option value="">-- Pilih Produk --</option>';
        if (produkData.length > 0) {
            produkData.forEach(item => {
                let id = item.produk_id;
                let selected = (id == valProduk) ? 'selected' : '';
                rowOptions += `<option value="${id}" ${selected}>${item.nama_produk}</option>`;
            });
        }

        newRow.innerHTML = `
            <td><select name="produk_id[]" class="form-select shadow-sm" required>${rowOptions}</select></td>
            <td><input type="number" name="jumlah[]" class="form-control text-end shadow-sm" value="${valJml}" min="1" oninput="hitungSubtotal(this)" required></td>
            <td><input type="number" name="harga[]" class="form-control text-end shadow-sm" value="${valHarga}" min="0" oninput="hitungSubtotal(this)" required></td>
            <td><input type="text" name="subtotal[]" class="form-control text-end bg-light shadow-sm" value="${formatRupiah(valSub)}" readonly></td>
            <td class="text-center"><button type="button" class="btn btn-danger btn-sm shadow-sm" onclick="hapusItem(this)"><i class="fas fa-trash"></i></button></td>
        `;
        itemList.appendChild(newRow);
        hitungGrandTotal();
    }

    function hitungSubtotal(el) {
        const row = el.closest('tr');
        const jml = parseFloat(row.querySelector('[name="jumlah[]"]').value) || 0;
        const hrg = parseFloat(row.querySelector('[name="harga[]"]').value) || 0;
        const sub = jml * hrg;
        row.querySelector('[name="subtotal[]"]').value = formatRupiah(sub);
        hitungGrandTotal();
    }

    function hitungGrandTotal() {
        let total = 0;
        document.querySelectorAll('[name="subtotal[]"]').forEach(input => {
            let cleanVal = input.value.replace(/[^0-9]/g, '');
            total += parseFloat(cleanVal) || 0;
        });
        document.getElementById('grand-total').textContent = formatRupiah(total);
    }

    function hapusItem(btn) {
        btn.closest('tr').remove();
        hitungGrandTotal();
    }

    function formatRupiah(angka) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0
        }).format(angka);
    }

    // Logic UI: Toggle Metode Bayar
    function toggleMetodeBayar(suffix) {
        const statusEl = document.getElementById('status_bayar_' + suffix);
        const metodeEl = document.getElementById('metode_pembayaran_' + suffix);

        if (statusEl.value === 'Lunas') {
            metodeEl.removeAttribute('disabled');
            // Jika sebelumnya kosong, set default Kas
            if (metodeEl.value === '') metodeEl.value = 'Kas';
        } else {
            metodeEl.setAttribute('disabled', 'disabled');
            metodeEl.value = '';
        }
    }

    // Load Data Lama saat halaman dibuka
    document.addEventListener('DOMContentLoaded', function() {
        // Load Items
        if (existingDetail && existingDetail.length > 0) {
            existingDetail.forEach(item => {
                tambahItem(item);
            });
        } else {
            tambahItem();
        }

        // Set initial state untuk metode bayar
        toggleMetodeBayar('edit');
    });
</script>
<?= $this->endSection() ?>