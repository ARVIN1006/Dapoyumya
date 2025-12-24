<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<style>
    .app-sidebar {
        display: none !important;
    }

    .app-main {
        margin-left: 0 !important;
    }

    .profile-bg-wrapper {
        background-color: #FFC107;
        min-height: 90vh;
        padding: 30px;
    }

    .row-eq-height {
        display: flex;
        flex-wrap: wrap;
    }

    /* Sidebar Merah */
    .profile-sidebar {
        background-color: #740000;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        height: 100%;
        color: white;
        min-height: 600px;
    }

    .profile-sidebar-header {
        border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        margin-bottom: 20px;
        padding-bottom: 10px;
        text-align: center;
    }

    .nav-profile a {
        display: flex;
        align-items: center;
        padding: 12px 20px;
        color: #fff;
        text-decoration: none;
        font-weight: 500;
        font-size: 16px;
        border-radius: 10px;
        margin-bottom: 12px;
        transition: all 0.3s;
        border: 1px solid rgba(255, 255, 255, 0.1);
        background: rgba(255, 255, 255, 0.05);
    }

    .nav-profile a:hover,
    .nav-profile a.active {
        background-color: #FFC107;
        color: #000;
        border-color: #FFC107;
        font-weight: bold;
        transform: translateY(-2px);
    }

    .nav-profile i {
        width: 30px;
        text-align: center;
        margin-right: 10px;
        font-size: 1.1rem;
    }

    .btn-back-dash {
        display: block;
        background: rgba(0, 0, 0, 0.3);
        color: white;
        padding: 12px;
        border-radius: 10px;
        text-decoration: none;
        text-align: center;
        font-weight: bold;
        margin-bottom: 20px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        transition: 0.3s;
    }

    .btn-back-dash:hover {
        background: rgba(0, 0, 0, 0.5);
        color: #FFC107;
    }

    .card-box {
        background: white;
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        height: 100%;
    }

    /* --- MODAL HEADER CUSTOM --- */
    .modal-header-custom {
        background-color: #0d3b66;
        color: white;
        border-top-left-radius: 8px;
        border-top-right-radius: 8px;
    }

    .modal-header-custom .btn-close {
        filter: invert(1) grayscale(100%) brightness(200%);
    }

    .btn-primary-custom {
        background-color: #0d3b66;
        border-color: #0d3b66;
        color: white;
    }

    .btn-primary-custom:hover {
        background-color: #0a2e50;
        border-color: #0a2e50;
    }

    .payment-item {
        border: 1px solid #eee;
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 15px;
        transition: 0.3s;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .payment-item:hover {
        border-color: #8B0000;
        background: #fffbfb;
    }
</style>

<div class="profile-bg-wrapper">
    <div class="container-fluid">
        <div class="row row-eq-height">
            <div class="col-md-3 mb-4">
                <div class="profile-sidebar">
                    <div class="profile-sidebar-header">
                        <a href="<?= base_url('dashboard') ?>" class="btn-back-dash"><i class="fas fa-arrow-left"></i> Kembali ke Dashboard</a>
                        <h5 class="font-weight-bold m-0 text-white">MENU PROFIL</h5>
                    </div>
                    <div class="nav-profile">
                        <a href="<?= base_url('profile') ?>" class="<?= url_is('profile') ? 'active' : '' ?>"><i class="fas fa-user"></i> Informasi Pribadi</a>
                        <a href="<?= base_url('profile/payment') ?>" class="<?= url_is('profile/payment') ? 'active' : '' ?>"><i class="fas fa-wallet"></i> Pembayaran</a>
                        <a href="<?= base_url('profile/address') ?>" class="<?= url_is('profile/address') ? 'active' : '' ?>"><i class="fas fa-map-marker-alt"></i> Alamat</a>
                        <a href="<?= base_url('profile/security') ?>" class="<?= url_is('profile/security') ? 'active' : '' ?>"><i class="fas fa-lock"></i> Keamanan</a>
                    </div>
                </div>
            </div>

            <div class="col-md-9 mb-4">
                <div class="card-box">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3><i class="fas fa-wallet"></i> Metode Pembayaran</h3>
                        <button class="btn btn-primary-custom" onclick="openModal()">
                            <i class="fas fa-plus"></i> Tambah Rekening
                        </button>
                    </div>

                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
                    <?php endif; ?>

                    <?php if (empty($payments)): ?>
                        <div class="text-center py-5 border rounded bg-light">Belum ada rekening tersimpan.</div>
                    <?php else: ?>
                        <?php foreach ($payments as $p): ?>
                            <div class="payment-item">
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mr-3" style="width: 45px; height: 45px;">
                                        <i class="fas <?= ($p['category'] == 'Bank') ? 'fa-university' : 'fa-mobile-alt' ?>"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-0 font-weight-bold"><?= esc($p['bank_name']) ?> <span class="badge bg-secondary" style="font-size:0.7em"><?= esc($p['category']) ?></span></h5>
                                        <div class="text-muted"><?= esc($p['account_number']) ?> - a.n <?= esc($p['account_holder']) ?></div>
                                    </div>
                                </div>
                                <div>
                                    <button class="btn btn-sm btn-warning mr-2" onclick='openModal(<?= json_encode($p) ?>)'><i class="fas fa-edit"></i></button>
                                    <a href="<?= base_url('profile/payment/delete/' . $p['id']) ?>" onclick="return confirm('Hapus rekening ini?')" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="paymentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= base_url('profile/payment/save') ?>" method="POST">
                <input type="hidden" name="id" id="paymentId">
                <div class="modal-header modal-header-custom">
                    <h5 class="modal-title" id="modalTitle">Tambah Rekening</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Kategori</label>
                        <select name="category" id="category" class="form-select">
                            <option value="Bank">Bank Transfer</option>
                            <option value="E-Wallet">E-Wallet</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Nama Layanan</label>
                        <input type="text" name="bank_name" id="bank_name" class="form-control" list="bankList" placeholder="Contoh: BCA / Gopay" required>
                        <datalist id="bankList">
                            <option value="BCA">
                            <option value="Mandiri">
                            <option value="BRI">
                            <option value="Gopay">
                            <option value="Dana">
                            <option value="ShopeePay">
                        </datalist>
                    </div>
                    <div class="mb-3">
                        <label>Nomor Rekening / HP</label>
                        <input type="number" name="account_number" id="account_number" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Atas Nama</label>
                        <input type="text" name="account_holder" id="account_holder" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary-custom">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openModal(data = null) {
        document.getElementById('paymentId').value = '';
        document.getElementById('category').value = 'Bank';
        document.getElementById('bank_name').value = '';
        document.getElementById('account_number').value = '';
        document.getElementById('account_holder').value = '';
        document.getElementById('modalTitle').innerText = 'Tambah Rekening';
        if (data) {
            document.getElementById('paymentId').value = data.id;
            document.getElementById('category').value = data.category;
            document.getElementById('bank_name').value = data.bank_name;
            document.getElementById('account_number').value = data.account_number;
            document.getElementById('account_holder').value = data.account_holder;
            document.getElementById('modalTitle').innerText = 'Edit Rekening';
        }
        var myModal = new bootstrap.Modal(document.getElementById('paymentModal'));
        myModal.show();
    }
</script>
<?= $this->endSection() ?>