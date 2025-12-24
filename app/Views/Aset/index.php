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
        font-size: 0.80rem;
        border: 1px solid #000 !important;
        vertical-align: middle;
        white-space: nowrap;
        text-align: center;
    }

    .table-custom tbody td {
        vertical-align: middle !important;
        font-size: 0.85rem;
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

    .img-asset-large {
        width: 120px;
        height: 100px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid #ccc;
        background-color: #fff;
        padding: 3px;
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
                <h3 class="mb-0 fw-bold header-title">Data Aset Tetap</h3>
                <p class="text-white-custom mb-0 opacity-75">Kelola daftar aset perusahaan dan penyusutan</p>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Home</a></li>
                    <li class="breadcrumb-item active">Aset Tetap</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid content-floating">

    <div class="card shadow-lg" style="border-top: 3px solid #abababff; border-radius: 15px;">
        <div class="card-body">

            <div class="mb-3">
                <button class="btn btn-custom-add shadow-sm btn-tambah" data-bs-toggle="modal" data-bs-target="#modalAset">
                    <i class="fas fa-plus me-1"></i> Tambah Aset Baru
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
                            <th style="width: 140px;">Foto</th>
                            <th>Kode</th>
                            <th>Nama Aset</th>
                            <th>Merk</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>PIC</th>
                            <th>Tgl Beli</th>
                            <th class="text-end">Harga Perolehan</th>
                            <th>Umur</th>
                            <th class="text-end">Nilai Sisa</th>
                            <th class="text-end">Nilai Buku</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($aset)): ?>
                            <?php $no = 1;
                            foreach ($aset as $a): ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td class="text-center">
                                        <img src="<?= base_url('img/aset/' . ($a['foto'] ?: 'default.png')) ?>" class="img-asset-large shadow-sm">
                                    </td>
                                    <td class="fw-bold text-center text-dark"><?= esc($a['kode_aset']) ?></td>
                                    <td class="fw-bold text-dark"><?= esc($a['nama_aset']) ?></td>
                                    <td class="text-dark"><?= esc($a['merk'] ?? '-') ?></td>
                                    <td class="text-dark"><?= esc($a['kategori']) ?></td>
                                    <td class="text-dark"><?= esc($a['lokasi']) ?></td>
                                    <td class="text-dark fw-bold text-primary"><?= esc($a['pic']) ?></td>
                                    <td class="text-center text-dark"><?= date('d/m/Y', strtotime($a['tanggal_perolehan'])) ?></td>
                                    <td class="text-end fw-bold text-dark">Rp <?= number_format($a['harga_perolehan'], 0, ',', '.') ?></td>
                                    <td class="text-center text-dark"><?= esc($a['masa_manfaat']) ?> Thn</td>
                                    <td class="text-end text-dark">Rp <?= number_format($a['nilai_sisa'], 0, ',', '.') ?></td>
                                    <td class="text-end fw-bold text-success">Rp <?= number_format($a['nilai_buku'] ?? 0, 0, ',', '.') ?></td>
                                    <td class="text-center">
                                        <span class="badge bg-<?= ($a['status'] == 'Aktif' ? 'success' : 'secondary') ?>"><?= esc($a['status']) ?></span>
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-warning btn-sm shadow-sm btn-edit"
                                            data-bs-toggle="modal" data-bs-target="#modalAset"
                                            data-id="<?= $a['aset_id'] ?>"
                                            data-kode="<?= esc($a['kode_aset']) ?>"
                                            data-nama="<?= esc($a['nama_aset']) ?>"
                                            data-merk="<?= esc($a['merk']) ?>"
                                            data-kategori="<?= esc($a['kategori']) ?>"
                                            data-lokasi="<?= esc($a['lokasi']) ?>"
                                            data-pic="<?= esc($a['pic']) ?>"
                                            data-status="<?= esc($a['status']) ?>"
                                            data-foto="<?= esc($a['foto']) ?>"
                                            data-tgl="<?= $a['tanggal_perolehan'] ?>"
                                            data-harga="<?= intval($a['harga_perolehan']) ?>"
                                            data-manfaat="<?= $a['masa_manfaat'] ?>"
                                            data-sisa="<?= intval($a['nilai_sisa']) ?>"
                                            data-catatan="<?= esc($a['catatan']) ?>">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button type="button" class="btn btn-danger btn-sm shadow-sm"
                                            data-bs-toggle="modal" data-bs-target="#modalHapus"
                                            data-id="<?= $a['aset_id'] ?>"
                                            data-nama="<?= esc($a['nama_aset']) ?>">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="15" class="text-center py-4 text-muted">Belum ada data aset.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                    <?php if (!empty($aset)): ?>
                        <tfoot style="background-color: #f0f0f0; border-top: 2px solid #a89696ff;">
                            <tr>
                                <td colspan="9" class="text-end fw-bold text-dark">TOTAL KESELURUHAN :</td>
                                <td class="text-end fw-bold text-dark" style="background-color: #e8f5e9;">
                                    Rp <?= number_format($totals['harga_perolehan'] ?? 0, 0, ',', '.') ?>
                                </td>
                                <td></td>
                                <td class="text-end fw-bold text-dark" style="background-color: #ffebee;">
                                    Rp <?= number_format($totals['nilai_sisa'] ?? 0, 0, ',', '.') ?>
                                </td>
                                <td class="text-end fw-bold text-dark" style="background-color: #e3f2fd;">
                                    Rp <?= number_format($totals['nilai_buku'] ?? 0, 0, ',', '.') ?>
                                </td>
                                <td colspan="2"></td>
                            </tr>
                        </tfoot>
                    <?php endif; ?>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalAset" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header text-white" id="modalHeader" style="background-color: #0c3c61ff;">
                <h5 class="modal-title" id="modalTitle">Tambah Aset Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('aset/save') ?>" method="post" id="formAset" enctype="multipart/form-data">
                <div class="modal-body">
                    <?= csrf_field() ?>
                    <input type="hidden" id="aset_id" name="aset_id">
                    <input type="hidden" id="foto_lama" name="foto_lama">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Kode Aset <span class="text-danger">*</span></label>
                            <input type="text" class="form-control bg-light" id="kode_aset" name="kode_aset" readonly required>
                            <small class="text-muted">Otomatis digenerate sistem</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nama Aset <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama_aset" name="nama_aset" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Merk / Brand <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="merk" name="merk" placeholder="Contoh: Samsung, Honda" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Kategori <span class="text-danger">*</span></label>
                            <select class="form-select" id="kategori" name="kategori" onchange="autoFillUmur()" required>
                                <option value="">-- Pilih --</option>
                                <option value="Elektronik">Elektronik (4 Tahun)</option>
                                <option value="Kendaraan">Kendaraan (8 Tahun)</option>
                                <option value="Mesin">Mesin (8 Tahun)</option>
                                <option value="Furniture">Furniture (4 Tahun)</option>
                                <option value="Bangunan">Bangunan (20 Tahun)</option>
                                <option value="Peralatan">Peralatan (4 Tahun)</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="Aktif">Aktif</option>
                                <option value="Rusak">Rusak</option>
                                <option value="Dijual">Dijual</option>
                                <option value="Musnah">Musnah</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Lokasi <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="lokasi" name="lokasi" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">PIC (Penanggung Jawab) <span class="text-danger">*</span></label>
                            <select class="form-select" id="pic" name="pic" required>
                                <option value="">-- Pilih Pegawai --</option>
                                <?php if (!empty($pegawai)): ?>
                                    <?php foreach ($pegawai as $p): ?>
                                        <option value="<?= esc($p['nama']) ?>">
                                            <?= esc($p['nama']) ?> - <?= esc($p['role']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Tgl Beli <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="tanggal_perolehan" name="tanggal_perolehan" value="<?= date('Y-m-d') ?>" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Harga Perolehan (Rp) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="harga_perolehan" name="harga_perolehan" min="1" oninput="autoFillNilaiSisa()" required>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Umur (Thn) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control bg-light" id="masa_manfaat" name="masa_manfaat" readonly required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Nilai Sisa <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="nilai_sisa" name="nilai_sisa" min="0" required>
                            <small class="text-muted" style="font-size: 10px;">Auto 10%</small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Foto</label>
                            <input type="file" class="form-control" name="foto" accept="image/*">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Catatan</label>
                            <textarea class="form-control" id="catatan" name="catatan" rows="1"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-custom-add" id="btnSave">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalHapus" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header text-white" style="background-color: #740000;">
                <h5 class="modal-title"><i class="fas fa-exclamation-triangle me-2"></i>Konfirmasi Hapus</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-4">
                <i class="fas fa-trash-alt fa-3x mb-3" style="color: #740000;"></i>
                <p class="mb-1">Apakah Anda yakin ingin menghapus aset:</p>
                <h5 class="fw-bold text-dark" id="namaAsetHapus">...</h5>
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
    const kodeBaru = '<?= $kode_baru ?? "AST001" ?>';

    function autoFillUmur() {
        const kat = document.getElementById('kategori').value;
        let umur = 4;
        if (kat === 'Kendaraan' || kat === 'Mesin') umur = 8;
        if (kat === 'Bangunan') umur = 20;
        document.getElementById('masa_manfaat').value = umur;
    }

    function autoFillNilaiSisa() {
        const harga = document.getElementById('harga_perolehan').value;
        if (harga) {
            document.getElementById('nilai_sisa').value = Math.round(harga * 0.1);
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const modalHeader = document.getElementById('modalHeader');
        const btnSave = document.getElementById('btnSave');
        const form = document.getElementById('formAset');

        // Tombol Tambah
        document.querySelector('.btn-tambah').addEventListener('click', function() {
            form.reset();
            document.getElementById('aset_id').value = '';
            document.getElementById('kode_aset').value = kodeBaru;
            document.getElementById('tanggal_perolehan').value = new Date().toISOString().split('T')[0];

            document.getElementById('modalTitle').textContent = 'Tambah Aset Baru';
            btnSave.textContent = 'Simpan';
            btnSave.className = 'btn btn-custom-add';
            modalHeader.className = 'modal-header text-white';
            modalHeader.style.backgroundColor = '#0c3c61ff';
        });

        // Tombol Edit
        document.querySelectorAll('.btn-edit').forEach(btn => {
            btn.addEventListener('click', function() {
                form.reset();
                document.getElementById('modalTitle').textContent = 'Edit Aset: ' + this.dataset.nama;
                btnSave.textContent = 'Update';
                btnSave.className = 'btn btn-warning text-dark';
                modalHeader.className = 'modal-header bg-warning text-dark';
                modalHeader.style.backgroundColor = '';

                document.getElementById('aset_id').value = this.dataset.id;
                document.getElementById('kode_aset').value = this.dataset.kode;
                document.getElementById('nama_aset').value = this.dataset.nama;
                document.getElementById('merk').value = this.dataset.merk;
                document.getElementById('kategori').value = this.dataset.kategori;
                document.getElementById('lokasi').value = this.dataset.lokasi;
                document.getElementById('pic').value = this.dataset.pic;
                document.getElementById('status').value = this.dataset.status;
                document.getElementById('tanggal_perolehan').value = this.dataset.tgl;
                document.getElementById('harga_perolehan').value = this.dataset.harga;
                document.getElementById('masa_manfaat').value = this.dataset.manfaat;
                document.getElementById('nilai_sisa').value = this.dataset.sisa;
                document.getElementById('catatan').value = this.dataset.catatan;
                document.getElementById('foto_lama').value = this.dataset.foto;
            });
        });

        // Modal Hapus
        const modalHapus = document.getElementById('modalHapus');
        if (modalHapus) {
            modalHapus.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget.closest('.btn-danger');
                const url = button.getAttribute('href'); // Ambil URL dari tombol delete lama
                const row = button.closest('tr');
                const nama = row.querySelector('td:nth-child(4)').innerText; // Ambil nama aset dari kolom ke-4

                document.getElementById('namaAsetHapus').textContent = nama;
                document.getElementById('formHapus').action = url;
            });
        }
    });
</script>

<?= $this->endSection() ?>