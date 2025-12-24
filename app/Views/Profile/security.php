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
                    <h3 class="mb-4 font-weight-bold"><i class="fas fa-shield-alt"></i> Keamanan Akun</h3>

                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
                    <?php endif; ?>
                    <?php if (session()->getFlashdata('errors')): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0 pl-3">
                                <?php foreach (session()->getFlashdata('errors') as $e): ?><li><?= esc($e) ?></li><?php endforeach ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <div class="row">
                        <div class="col-md-8">
                            <div class="border rounded p-3 mb-4" style="border-left: 5px solid #ffc107 !important;">
                                <h5 class="font-weight-bold mb-3">Ubah Kata Sandi</h5>
                                <form action="<?= base_url('profile/security/update_password') ?>" method="POST">
                                    <div class="form-group mb-3">
                                        <label>Password Saat Ini</label>
                                        <input type="password" name="current_password" class="form-control" required>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label>Password Baru</label>
                                        <input type="password" name="new_password" class="form-control" required>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label>Konfirmasi Password Baru</label>
                                        <input type="password" name="confirm_password" class="form-control" required>
                                    </div>
                                    <button type="submit" class="btn btn-warning font-weight-bold mt-2"><i class="fas fa-save"></i> Simpan Password Baru</button>
                                </form>
                            </div>

                            <div class="border rounded p-3" style="border-left: 5px solid #28a745 !important;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h5 class="font-weight-bold mb-1">Otentikasi Dua Faktor (2FA)</h5>
                                        <small class="text-muted">Tambahkan lapisan keamanan ekstra.</small>
                                    </div>
                                    <button class="btn btn-outline-secondary btn-sm" disabled>Segera Hadir</button>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="bg-light p-3 rounded h-100">
                                <h6 class="font-weight-bold"><i class="fas fa-history"></i> Login Terakhir</h6>
                                <p class="small mt-2 mb-0">Browser Saat Ini</p>
                                <span class="badge badge-success">● Sedang Aktif</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>