<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<style>
    /* Reset Sidebar Global */
    .app-sidebar {
        display: none !important;
    }

    .app-main {
        margin-left: 0 !important;
    }

    /* Wrapper Utama */
    .profile-bg-wrapper {
        background-color: #FFC107;
        min-height: 90vh;
        padding: 30px;
    }

    /* --- LAYOUT EQUAL HEIGHT --- */
    .row-eq-height {
        display: flex;
        flex-wrap: wrap;
    }

    /* Sidebar Merah */
    .profile-sidebar {
        background-color: #740000;
        /* Merah Tua */
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        height: 100%;
        /* Tinggi mengikuti flex container */
        color: white;
        min-height: 600px;
    }

    /* Kotak Putih Kanan */
    .card-box {
        background: white;
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        height: 100%;
        /* Tinggi mengikuti flex container */
    }

    /* Header Sidebar */
    .profile-sidebar-header {
        border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        margin-bottom: 20px;
        padding-bottom: 10px;
        text-align: center;
    }

    /* Navigasi Menu (Kotak Terpisah) */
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
        /* Jarak antar tombol */
        transition: all 0.3s;
        border: 1px solid rgba(255, 255, 255, 0.1);
        background: rgba(255, 255, 255, 0.05);
    }

    /* Aktif / Hover */
    .nav-profile a:hover,
    .nav-profile a.active {
        background-color: #FFC107;
        color: #000;
        border-color: #FFC107;
        font-weight: bold;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.15);
        transform: translateY(-2px);
    }

    .nav-profile i {
        width: 30px;
        text-align: center;
        margin-right: 10px;
        font-size: 1.1rem;
    }

    /* Tombol Kembali */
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

    /* Foto Profil */
    .avatar-circle {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #FFC107;
    }

    #fileInput {
        display: none;
    }
</style>

<div class="profile-bg-wrapper">
    <div class="container-fluid">
        <div class="row row-eq-height">

            <div class="col-md-3 mb-4">
                <div class="profile-sidebar">
                    <div class="profile-sidebar-header">
                        <a href="<?= base_url('dashboard') ?>" class="btn-back-dash">
                            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
                        </a>
                        <h5 class="font-weight-bold m-0 text-white">MENU PROFIL</h5>
                    </div>

                    <div class="nav-profile">
                        <a href="<?= base_url('profile') ?>" class="<?= url_is('profile') ? 'active' : '' ?>">
                            <i class="fas fa-user"></i> Informasi Pribadi
                        </a>
                        <a href="<?= base_url('profile/payment') ?>" class="<?= url_is('profile/payment') ? 'active' : '' ?>">
                            <i class="fas fa-wallet"></i> Pembayaran
                        </a>
                        <a href="<?= base_url('profile/address') ?>" class="<?= url_is('profile/address') ? 'active' : '' ?>">
                            <i class="fas fa-map-marker-alt"></i> Alamat
                        </a>
                        <a href="<?= base_url('profile/security') ?>" class="<?= url_is('profile/security') ? 'active' : '' ?>">
                            <i class="fas fa-lock"></i> Keamanan
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-9 mb-4">
                <div class="card-box">
                    <h3 class="mb-4 font-weight-bold"><i class="fas fa-crown text-warning"></i> Informasi Pribadi</h3>

                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
                    <?php endif; ?>

                    <form action="<?= base_url('profile/updateProfile') ?>" method="post" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <div class="d-flex align-items-center mb-4 p-3 bg-light rounded">
                            <?php
                            $imgUrl = 'https://ui-avatars.com/api/?name=' . urlencode($firstName . ' ' . $lastName) . '&background=ffc107&color=fff';
                            if (!empty($foto) && file_exists(FCPATH . 'uploads/profile/' . $foto)) {
                                $imgUrl = base_url('uploads/profile/' . $foto);
                            }
                            ?>
                            <img src="<?= $imgUrl ?>" class="avatar-circle mr-3" alt="Foto" id="imgPreview">
                            <div>
                                <button type="button" class="btn btn-sm btn-outline-dark" onclick="document.getElementById('fileInput').click()">
                                    <i class="fas fa-camera"></i> Ganti Foto Profil
                                </button>
                                <input type="file" name="foto_profil" id="fileInput" accept="image/*" onchange="previewImage(event)">
                                <div class="text-muted small mt-1">*Format: JPG/PNG, Max: 2MB.</div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Nama Depan</label>
                                <input type="text" name="first_name" class="form-control" value="<?= esc($firstName) ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Nama Belakang</label>
                                <input type="text" name="last_name" class="form-control" value="<?= esc($lastName) ?>">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-warning font-weight-bold px-4"><i class="fas fa-save"></i> Simpan Perubahan</button>
                    </form>

                    <h5 class="mt-5 border-bottom pb-2">Kontak & Keamanan</h5>

                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div>
                            <strong class="d-block">Nomor Ponsel</strong>
                            <span class="<?= empty($phone) || $phone == '-' ? 'text-muted' : 'text-success' ?>"><?= esc($phone) ?></span>
                        </div>
                        <div>
                            <button class="btn btn-sm btn-light border" onclick="openContactModal('phone', '<?= esc($phone) ?>')">Edit</button>
                            <button class="btn btn-sm btn-danger ml-2" onclick="deleteContact('phone')"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div>
                            <strong class="d-block">Email Utama</strong>
                            <span class="text-muted"><?= esc($email) ?></span>
                        </div>
                        <div>
                            <button class="btn btn-sm btn-light border" onclick="openContactModal('email', '<?= esc($email) ?>')">Edit</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="contactModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= base_url('profile/updateContact') ?>" method="POST">
                <input type="hidden" name="type" id="contactType">
                <input type="hidden" name="action" value="update">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Kontak</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label id="contactLabel">Nilai Baru</label>
                    <input type="text" name="value" id="contactValue" class="form-control" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<form id="deleteContactForm" action="<?= base_url('profile/updateContact') ?>" method="POST">
    <input type="hidden" name="type" id="delType">
    <input type="hidden" name="action" value="delete">
</form>

<script>
    function previewImage(event) {
        var reader = new FileReader();
        reader.onload = function() {
            document.getElementById('imgPreview').src = reader.result;
        }
        if (event.target.files[0]) {
            reader.readAsDataURL(event.target.files[0]);
        }
    }

    function openContactModal(type, val) {
        document.getElementById('contactType').value = type;
        document.getElementById('contactValue').value = (val == '-') ? '' : val;
        document.getElementById('contactLabel').innerText = (type == 'phone' ? 'Nomor Ponsel' : 'Email Address');
        var myModal = new bootstrap.Modal(document.getElementById('contactModal'));
        myModal.show();
    }

    function deleteContact(type) {
        if (confirm('Hapus data kontak ini?')) {
            document.getElementById('delType').value = type;
            document.getElementById('deleteContactForm').submit();
        }
    }
</script>
<?= $this->endSection() ?>