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

    /* MODAL CUSTOM */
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

    .address-card {
        border: 1px solid #eee;
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 15px;
        transition: 0.3s;
    }

    .address-card:hover {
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
                        <h3><i class="fas fa-map-marker-alt"></i> Daftar Alamat</h3>
                        <button class="btn btn-primary-custom" onclick="openAddressModal()">
                            <i class="fas fa-plus"></i> Tambah Alamat
                        </button>
                    </div>

                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
                    <?php endif; ?>

                    <?php if (empty($addresses)): ?>
                        <div class="alert alert-warning">Belum ada alamat tersimpan.</div>
                    <?php else: ?>
                        <?php foreach ($addresses as $addr): ?>
                            <div class="address-card">
                                <div class="d-flex justify-content-between">
                                    <h5 class="font-weight-bold mb-1"><i class="fas fa-home text-primary"></i> <?= esc($addr['label']) ?></h5>
                                    <div>
                                        <button class="btn btn-sm btn-warning" onclick='openAddressModal(<?= json_encode($addr) ?>)'><i class="fas fa-edit"></i></button>
                                        <a href="<?= base_url('profile/address/delete/' . $addr['id']) ?>" onclick="return confirm('Hapus alamat ini?')" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></a>
                                    </div>
                                </div>
                                <p class="font-weight-bold mb-0 mt-2"><?= esc($addr['recipient_name']) ?></p>
                                <p class="text-muted mb-1"><?= esc($addr['full_address']) ?></p>
                                <?php if (!empty($addr['description'])): ?>
                                    <small class="text-info"><i class="fas fa-info-circle"></i> <?= esc($addr['description']) ?></small>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="addressModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="<?= base_url('profile/address/save') ?>" method="POST">
                <input type="hidden" name="id" id="addrId">
                <div class="modal-header modal-header-custom">
                    <h5 class="modal-title" id="addrTitle">Tambah Alamat</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>Lokasi (Label)</label>
                            <input type="text" name="label" id="label" class="form-control" placeholder="Rumah / Kantor" required>
                        </div>
                        <div class="col-md-6">
                            <label>Nama Penerima</label>
                            <input type="text" name="recipient_name" id="recipient_name" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>Alamat Detail</label>
                        <textarea name="full_address" id="full_address" class="form-control" rows="3" placeholder="Jalan, No. Rumah, RT/RW, Kecamatan..." required></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Keterangan (Opsional)</label>
                        <input type="text" name="description" id="description" class="form-control" placeholder="Pagar hitam, dekat masjid...">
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
    function openAddressModal(data = null) {
        document.getElementById('addrId').value = '';
        document.getElementById('label').value = '';
        document.getElementById('recipient_name').value = '';
        document.getElementById('full_address').value = '';
        document.getElementById('description').value = '';
        document.getElementById('addrTitle').innerText = 'Tambah Alamat';
        if (data) {
            document.getElementById('addrId').value = data.id;
            document.getElementById('label').value = data.label;
            document.getElementById('recipient_name').value = data.recipient_name;
            document.getElementById('full_address').value = data.full_address;
            document.getElementById('description').value = data.description;
            document.getElementById('addrTitle').innerText = 'Edit Alamat';
        }
        var myModal = new bootstrap.Modal(document.getElementById('addressModal'));
        myModal.show();
    }
</script>
<?= $this->endSection() ?>