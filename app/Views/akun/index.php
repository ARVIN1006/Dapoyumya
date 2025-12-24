<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>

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
        border: 1px solid #1a1a1a !important;
        vertical-align: middle;
        text-align: center;
    }

    .table-custom tbody td {
        vertical-align: middle !important;
        font-size: 0.95rem;
        border: 1px solid #dee2e6 !important;
        color: #333;
        padding: 8px 12px;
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

    /* Badge Posisi & Status */
    .badge-posisi {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 4px;
        color: white;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        min-width: 70px;
        text-align: center;
    }

    .bg-debit {
        background-color: #198754 !important;
    }

    .bg-kredit {
        background-color: #dc3545 !important;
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
                <h3 class="mb-0 fw-bold header-title">Master Data Akun</h3>
                <p class="text-white-custom mb-0 opacity-75">Kelola daftar akun untuk pencatatan akuntansi</p>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Home</a></li>
                    <li class="breadcrumb-item active">Data Akun</li>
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
                    data-bs-toggle="modal" data-bs-target="#modalAkun">
                    <i class="fas fa-plus me-1"></i> Tambah Akun Baru
                </button>
            </div>

            <?php if (session()->getFlashdata('success')) : ?>
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert" style="border-left: 5px solid #28a745;">
                    <i class="fas fa-check-circle me-2"></i> <?= session()->getFlashdata('success'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert" style="border-left: 5px solid #dc3545;">
                    <i class="fas fa-exclamation-circle me-2"></i> <?= session()->getFlashdata('error'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-custom text-nowrap mb-0" id="dataTableAkun">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="15%">Kode Akun</th>
                            <th class="text-start">Nama Akun</th>
                            <th>Kategori</th>
                            <th>Saldo Normal</th>
                            <th width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($semua_akun)) : ?>
                            <?php $no = 1;
                            foreach ($semua_akun as $akun) : ?>
                                <tr>
                                    <td class="text-center"><?= $no++; ?></td>
                                    <td class="text-center fw-bold" style="color: #740000; letter-spacing: 0.5px;">
                                        <?= esc($akun['kode_akun']); ?>
                                    </td>
                                    <td class="fw-bold text-start text-dark">
                                        <?= esc($akun['nama_akun']); ?>
                                    </td>
                                    <td class="text-center">
                                        <?php
                                        $kategori = $akun['header_akun'];
                                        if ($kategori == '1') $kategori = 'Aset';
                                        elseif ($kategori == '2') $kategori = 'Liabilitas';
                                        elseif ($kategori == '3') $kategori = 'Ekuitas';
                                        elseif ($kategori == '4') $kategori = 'Pendapatan';
                                        elseif ($kategori == '5') $kategori = 'Beban HPP';
                                        elseif ($kategori == '6') $kategori = 'Beban Operasional';

                                        $badgeColor = 'secondary';
                                        if (stripos($kategori, 'Aset') !== false) $badgeColor = 'success';
                                        elseif (stripos($kategori, 'Liabilitas') !== false) $badgeColor = 'danger';
                                        elseif (stripos($kategori, 'Ekuitas') !== false) $badgeColor = 'info text-dark';
                                        elseif (stripos($kategori, 'Pendapatan') !== false) $badgeColor = 'primary';
                                        elseif (stripos($kategori, 'Beban') !== false) $badgeColor = 'warning text-dark';
                                        ?>
                                        <span class="badge bg-<?= $badgeColor ?>"><?= esc($kategori); ?></span>
                                    </td>
                                    <td class="text-center">
                                        <?php
                                        $posisi = strtolower($akun['saldo_normal'] ?? 'debit');
                                        $bgPosisi = ($posisi == 'debit') ? 'bg-debit' : 'bg-kredit';
                                        ?>
                                        <span class="badge-posisi <?= $bgPosisi ?>">
                                            <?= strtoupper($posisi); ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-warning btn-sm shadow-sm btn-edit"
                                            data-bs-toggle="modal" data-bs-target="#modalAkun"
                                            data-id="<?= $akun['id']; ?>">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button type="button" class="btn btn-danger btn-sm shadow-sm btn-hapus"
                                            data-bs-toggle="modal" data-bs-target="#modalHapus"
                                            data-id="<?= $akun['id']; ?>"
                                            data-nama="<?= esc($akun['nama_akun']); ?>">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="fas fa-inbox fa-3x mb-3 text-secondary"></i><br>
                                    Belum ada data akun. Silakan tambah data baru.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                    <tfoot style="background-color: #f8f9fa;">
                        <tr>
                            <td colspan="6" class="text-end fw-bold text-dark small p-2">TOTAL DATA: <?= count($semua_akun ?? []) ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalAkun" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header text-white" id="modalHeader" style="background-color: #0c3c61;">
                <h5 class="modal-title" id="modalAkunLabel"><i class="fas fa-plus-circle me-2"></i>Tambah Akun Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form action="" method="post" id="formAkun">
                <div class="modal-body">
                    <?= csrf_field(); ?>
                    <div id="method-container"></div>

                    <div class="alert alert-info d-flex align-items-center mb-3" role="alert">
                        <i class="fas fa-info-circle fa-lg me-2"></i>
                        <div class="small">
                            Kode Akun akan digenerate otomatis oleh sistem.
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold mb-1">Kategori Akun <span class="text-danger">*</span></label>
                        <select class="form-select" id="tipe_akun" name="header_akun" required>
                            <option value="" selected disabled>-- Pilih Kategori --</option>
                            <option value="1">Aset (Harta)</option>
                            <option value="2">Liabilitas (Utang)</option>
                            <option value="3">Ekuitas (Modal)</option>
                            <option value="4">Pendapatan</option>
                            <option value="5">Beban Pokok Penjualan (HPP)</option>
                            <option value="6">Beban Operasional</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold mb-1">Nama Akun <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama_akun" name="nama_akun" placeholder="Contoh: Kas Kecil" required>
                    </div>

                    <input type="hidden" name="saldo_normal" id="saldo_normal">

                    <div class="mb-3" id="row-kode-akun" style="display:none;">
                        <label class="fw-bold mb-1">Kode Akun (Readonly)</label>
                        <input type="text" class="form-control bg-light fw-bold text-primary" id="kode_akun" name="kode_akun" readonly>
                    </div>
                </div>

                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btnSave" style="background-color: #0c3c61; border-color: #0c3c61;">Simpan Data</button>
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
                
                <p class="mb-1">Apakah Anda yakin ingin menghapus akun:</p>
                <h5 class="fw-bold text-dark" id="namaAkunHapus">...</h5>
                <small class="text-muted">Data yang dihapus tidak dapat dikembalikan.</small>
            </div>

            <div class="modal-footer justify-content-center bg-light">
                <form id="formHapus" action="" method="post">
                    <?= csrf_field(); ?>
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Batal</button>
                    
                    <button type="submit" class="btn px-4 text-white" style="background-color: #740000;">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function updateSaldoNormal() {
        const tipeSelect = document.getElementById('tipe_akun');
        const saldoInput = document.getElementById('saldo_normal');
        if (!tipeSelect || !saldoInput) return;

        const tipe = tipeSelect.value;
        if (tipe == '1' || tipe == '5' || tipe == '6') {
            saldoInput.value = 'Debit';
        } else {
            saldoInput.value = 'Kredit';
        }
    }

    document.addEventListener("DOMContentLoaded", function() {
        const modalAkun = document.getElementById('modalAkun');
        const modalHapus = document.getElementById('modalHapus');
        const formAkun = document.getElementById('formAkun');
        const modalLabel = document.getElementById('modalAkunLabel');
        const modalHeader = document.getElementById('modalHeader');
        const methodContainer = document.getElementById('method-container');
        const btnSave = document.getElementById('btnSave');
        const rowKode = document.getElementById('row-kode-akun');
        const tipeSelect = document.getElementById('tipe_akun');

        if (tipeSelect) {
            tipeSelect.addEventListener('change', updateSaldoNormal);
        }

        if (modalAkun) {
            modalAkun.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget.closest('.btn');
                if (!button) return;
                const id = button.getAttribute('data-id');

                formAkun.reset();
                methodContainer.innerHTML = '';
                document.getElementById('nama_akun').value = '';
                document.getElementById('saldo_normal').value = '';

                if (id) {
                    // MODE EDIT (Kuning)
                    modalLabel.innerHTML = '<i class="fas fa-edit me-2"></i>Edit Data Akun';
                    formAkun.action = `<?= base_url('akun/update'); ?>/${id}`;
                    methodContainer.innerHTML = '<input type="hidden" name="_method" value="PUT">';
                    rowKode.style.display = 'block';

                    modalHeader.style.setProperty('background-color', '#ffc107', 'important');
                    modalHeader.classList.remove('text-white');
                    modalHeader.classList.add('text-dark');
                    const btnClose = modalHeader.querySelector('.btn-close');
                    if (btnClose) btnClose.classList.remove('btn-close-white');

                    btnSave.className = 'btn btn-warning';
                    btnSave.textContent = 'Update Data';
                    btnSave.style.backgroundColor = '#ffc107';
                    btnSave.style.borderColor = '#ffc107';
                    btnSave.style.color = '#000';

                    fetch(`<?= base_url('akun/edit'); ?>/${id}`)
                        .then(res => res.json())
                        .then(data => {
                            document.getElementById('kode_akun').value = data.kode_akun;
                            document.getElementById('tipe_akun').value = data.header_akun;
                            document.getElementById('nama_akun').value = data.nama_akun;
                            updateSaldoNormal();
                        });

                } else {
                    // MODE TAMBAH (Biru Dongker)
                    modalLabel.innerHTML = '<i class="fas fa-plus-circle me-2"></i>Tambah Akun Baru';
                    formAkun.action = `<?= base_url('akun/save'); ?>`;
                    rowKode.style.display = 'none';

                    modalHeader.style.setProperty('background-color', '#0c3c61', 'important');
                    modalHeader.classList.add('text-white');
                    modalHeader.classList.remove('text-dark');
                    const btnClose = modalHeader.querySelector('.btn-close');
                    if (btnClose) btnClose.classList.add('btn-close-white');

                    btnSave.className = 'btn btn-primary';
                    btnSave.textContent = 'Simpan Data';
                    btnSave.style.backgroundColor = '#0c3c61';
                    btnSave.style.borderColor = '#0c3c61';
                    btnSave.style.color = '#fff';
                }
            });
        }

        if (modalHapus) {
            modalHapus.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget.closest('.btn');
                const id = button.getAttribute('data-id');
                const nama = button.getAttribute('data-nama');
                document.getElementById('namaAkunHapus').textContent = nama;
                document.getElementById('formHapus').action = `<?= base_url('akun/delete'); ?>/${id}`;
            });
        }
    });
</script>

<?= $this->endSection(); ?>