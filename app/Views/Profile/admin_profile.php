<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Administrator - Dapoyumya</title>

    <link rel="stylesheet" href="<?= base_url('adminlte/dist/css/adminlte.min.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        /* --- LAYOUT FULL WIDTH & BACKGROUND MERAH --- */
        body {
            background-color: #f4f7f6;
            font-family: 'Source Sans Pro', sans-serif;
            margin: 0;
            /* Reset margin bawaan browser */
        }

        .main-wrapper {
            width: 100%;
            /* Lebar Penuh */
            min-height: 100vh;
            /* Tinggi minimal satu layar penuh */
            display: flex;
            padding: 0;
            /* Hapus padding wrapper */
        }

        /* SIDEBAR MERAH */
        .sidebar {
            width: 260px;
            background-color: #740000;
            /* Warna Merah Dashboard */
            color: #fff;
            padding: 20px 0;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
        }

        .main-content {
            flex-grow: 1;
            background: white;
            padding: 30px 40px;
            /* Padding konten */
            position: relative;
        }

        /* --- STYLING LINK SIDEBAR (TEMA MERAH) --- */
        .sidebar-menu a {
            display: block;
            padding: 12px 25px;
            color: rgba(255, 255, 255, 0.8);
            /* Warna teks putih agak transparan */
            text-decoration: none;
            border-left: 4px solid transparent;
            transition: all 0.2s;
            font-size: 1rem;
        }

        .sidebar-menu a:hover {
            background-color: rgba(255, 255, 255, 0.1);
            /* Efek hover terang */
            color: #fff;
        }

        .sidebar-menu a.active {
            background-color: rgba(255, 255, 255, 0.2);
            /* Background aktif */
            color: #ffc107;
            /* Teks aktif kuning */
            border-left: 4px solid #ffc107;
            /* Garis kuning di kiri */
            font-weight: bold;
        }

        .sidebar-menu i {
            width: 30px;
            text-align: center;
            margin-right: 10px;
            color: inherit;
            /* Ikuti warna teks parent */
        }

        /* TOMBOL KEMBALI KE DASHBOARD */
        .back-to-dashboard {
            margin: 0 20px 30px 20px;
            padding: 12px;
            background-color: rgba(255, 255, 255, 0.15);
            /* Transparan putih */
            color: white !important;
            text-align: center;
            border-radius: 6px;
            font-weight: bold;
            display: block;
            text-decoration: none;
            transition: background-color 0.3s;
        }

        .back-to-dashboard:hover {
            background-color: rgba(255, 255, 255, 0.25);
        }

        /* --- ELEMEN KONTEN UTAMA --- */
        .fullscreen-btn {
            position: absolute;
            top: 20px;
            right: 20px;
            background: #f8f9fa;
            border: 1px solid #ddd;
            padding: 8px 12px;
            border-radius: 4px;
            cursor: pointer;
            z-index: 10;
        }

        .content-header {
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 15px;
            margin-bottom: 30px;
            color: #8B0000;
            /* Judul merah */
        }

        .input-group-field {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }

        .input-group-field>div {
            flex-grow: 1;
        }

        .input-group-field label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #555;
        }

        .input-group-field input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ced4da;
            border-radius: 6px;
            box-sizing: border-box;
            background-color: #fff;
        }

        .input-group-field input:disabled {
            background-color: #e9ecef;
            color: #495057;
            cursor: not-allowed;
        }

        .profile-photo-area {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 5px solid #8B0000;
        }

        .profile-photo-area img {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 20px;
            border: 3px solid #dee2e6;
        }

        .setting-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 15px;
            padding: 20px 0;
            border-top: 1px solid #eee;
        }

        .btn-action {
            background-color: #ffc107;
            color: #333;
            border: none;
            padding: 8px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            font-size: 14px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .btn-edit {
            background-color: #e2e6ea;
            border: 1px solid #ced4da;
            color: #495057;
            box-shadow: none;
        }
    </style>
</head>

<body>

    <div class="main-wrapper" id="profileWrapper">

        <div class="sidebar">

            <a href="<?= base_url('dashboard') ?>" class="back-to-dashboard">
                <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
            </a>

            <div class="sidebar-menu">
                <a href="<?= base_url('profile') ?>" class="active"><i class="fas fa-user-cog"></i> Informasi Pribadi</a>
                <a href="<?= base_url('profile/payment') ?>"><i class="fas fa-wallet"></i> Kelola Pembayaran</a>
                <a href="<?= base_url('profile/address') ?>"><i class="fas fa-map-marker-alt"></i> Alamat Bisnis</a>
                <a href="<?= base_url('profile/security') ?>"><i class="fas fa-lock"></i> Keamanan Akun</a>

                <div style="margin-top: 30px; padding: 0 25px; font-size: 12px; color: rgba(255,255,255,0.6); font-weight: bold; text-transform: uppercase; letter-spacing: 1px;">
                    Menu Admin
                </div>
                <a href="<?= base_url('pegawai') ?>"><i class="fas fa-users"></i> Kelola Pegawai</a>
                <a href="<?= base_url('user/account') ?>"><i class="fas fa-user-shield"></i> Kelola Akun User</a>
            </div>
        </div>

        <div class="main-content">

            <button class="fullscreen-btn" id="toggleFullscreen" title="Toggle Fullscreen">
                <i class="fas fa-expand"></i>
            </button>

            <h2 class="content-header">
                <i class="fas fa-user-shield"></i> Informasi Pribadi Administrator
            </h2>

            <?php if (isset($alertMessage)): ?>
                <div class="alert alert-info" style="background-color: #d1ecf1; border-color: #bee5eb; color: #0c5460; padding: 15px; border-radius: 6px; margin-bottom: 25px; display:flex; align-items:center;">
                    <i class="fas fa-info-circle fa-lg mr-2" style="margin-right: 10px;"></i>
                    <span><?= esc($alertMessage) ?></span>
                </div>
            <?php endif; ?>

            <div class="profile-photo-area">
                <img src="<?= base_url('adminlte/dist/assets/img/user2-160x160.jpg') ?>" alt="Foto Profil">
                <div>
                    <h4 style="margin: 0 0 5px 0; font-size: 1.5rem;"><?= esc($firstName . ' ' . $lastName) ?></h4>
                    <span class="badge" style="background-color: #28a745; color: white; padding: 5px 10px; border-radius: 4px; font-size: 14px;">Administrator</span>
                </div>
            </div>

            <form>
                <div class="input-group-field">
                    <div>
                        <label>Nama Depan</label>
                        <input type="text" name="firstName" value="<?= esc($firstName) ?>" disabled>
                    </div>
                    <div>
                        <label>Nama Belakang</label>
                        <input type="text" name="lastName" value="<?= esc($lastName) ?>" disabled>
                    </div>
                </div>

                <div class="input-group-field">
                    <div>
                        <label>Tanggal Bergabung</label>
                        <input type="text" name="joinDate" value="<?= esc($join_date) ?>" disabled>
                    </div>
                    <div>
                        <label>Role</label>
                        <input type="text" name="role" value="<?= esc($role) ?>" disabled>
                    </div>
                </div>
            </form>

            <h3 style="margin-top: 40px; border-top: 1px solid #eee; padding-top: 20px; font-size: 1.25rem; color: #555;">
                <i class="fas fa-shield-alt" style="color: #8B0000;"></i> Pengaturan Kontak & Keamanan
            </h3>

            <div class="setting-item">
                <div>
                    <p style="font-weight: bold;">Nomor Ponsel</p>
                    <p style="color: green; font-weight: 500;">
                        <?= esc($phone) ?>
                        <i class="fas fa-check-circle" style="font-size: 0.8em;"></i>
                    </p>
                </div>
                <button class="btn-action btn-edit" disabled title="Hubungi IT Support untuk mengubah">Edit</button>
            </div>

            <div class="setting-item">
                <div>
                    <p style="font-weight: bold;">Email Utama</p>
                    <p class="text-muted"><?= esc($email) ?></p>
                </div>
                <button class="btn-action btn-edit" disabled title="Hubungi IT Support untuk mengubah">Edit</button>
            </div>

            <div class="setting-item">
                <div>
                    <p style="font-weight: bold;">Password</p>
                    <p class="text-muted small">Disarankan untuk mengganti password secara berkala demi keamanan.</p>
                </div>
                <a href="<?= base_url('profile/security') ?>" class="btn-action">Ubah</a>
            </div>

        </div>
    </div>

    <script>
        const fullscreenBtn = document.getElementById('toggleFullscreen');
        const profileWrapper = document.documentElement;

        fullscreenBtn.addEventListener('click', function() {
            if (!document.fullscreenElement) {
                if (profileWrapper.requestFullscreen) {
                    profileWrapper.requestFullscreen();
                } else if (profileWrapper.webkitRequestFullscreen) {
                    profileWrapper.webkitRequestFullscreen();
                } else if (profileWrapper.msRequestFullscreen) {
                    profileWrapper.msRequestFullscreen();
                }
                fullscreenBtn.innerHTML = '<i class="fas fa-compress"></i>';
            } else {
                if (document.exitFullscreen) {
                    document.exitFullscreen();
                } else if (document.webkitExitFullscreen) {
                    document.webkitExitFullscreen();
                } else if (document.msExitFullscreen) {
                    document.msExitFullscreen();
                }
                fullscreenBtn.innerHTML = '<i class="fas fa-expand"></i>';
            }
        });
    </script>
</body>

</html>