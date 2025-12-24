<!doctype html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Dapoyumya | Dashboard</title>
    <meta name="title" content="AdminLTE v4 | Dashboard" />
    <meta name="author" content="ColorlibHQ" />
    <meta name="supported-color-schemes" content="light dark" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">

    <link rel="preload" href="<?= base_url('adminlte/dist/css/adminlte.min.css') ?>" as="style" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" crossorigin="anonymous" />

    <link rel="stylesheet" href="<?= base_url('adminlte/dist/css/adminlte.min.css') ?>" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="<?= base_url('adminlte/dist/css/custom.css') ?>">

    <style>
        /* Reset Dasar */
        :root,
        html,
        body {
            font-family: 'Poppins', sans-serif !important;
            min-height: 100vh;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            /* UBAH WARNA BACKGROUND UTAMA DISINI (KUNING) */
            background-color: #ffcc33 !important;
        }

        .header-gradient {
            /* 1. Gradasi Warna */
            background: linear-gradient(135deg, #ffcc33 0%, #f6731cff 50%, #740000 98%);
            
            /* 2. Padding dalam */
            padding: 40px 30px 140px 30px;
            
            /* 3. KEMBALIKAN LENGKUNGAN (BULAT) */
            /* 0 di atas (biar nempel navbar), 50px di bawah (biar melengkung cantik) */
            border-radius: 0 0 50px 50px !important; 
            
            /* 4. TARIK MENTOK KIRI KANAN (AGRESIF) */
            /* Saya naikkan jadi -48px untuk memastikan menembus semua padding bawaan */
            margin: -20px -48px 30px -48px !important;
            
            /* Bayangan & Posisi */
            box-shadow: 0 4px 15px rgba(116, 0, 0, 0.4);
            position: relative;
            z-index: 1;
        }

        /* TAMBAHAN PENTING: Mencegah Scroll Samping */
        /* Karena kita menarik margin secara paksa, kita harus pastikan tidak ada scrollbar horizontal */
        body, .app-wrapper {
            overflow-x: hidden !important;
        }

        .header-title {
            color: #fff;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.2);
        }

        /* Helper Text Putih Custom */
        .text-white-custom {
            color: #fff !important;
        }

        /* --- STYLE GLOBAL: WRAPPER KONTEN MENGAPUNG --- */
        .content-floating {
            margin-top: -135px;
            position: relative;
            z-index: 2;
            padding: 0 15px;
        }

        /* 1. Wrapper Utama */
        .app-wrapper {
            display: flex;
            width: 100%;
            min-height: 100vh;
            /* Pastikan wrapper juga transparan/kuning */
            background-color: transparent !important;
        }

        /* 2. Sidebar (Kiri - Tetap/Fixed) */
        .app-sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1040;
            overflow-y: auto;
            background-color: #343a40;
        }

        /* 3. Main Content (Kanan) */
        .app-main {
            margin-left: 250px;
            width: calc(100% - 250px);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            position: relative;
            background-color: transparent !important;
        }

        /* 4. PERBAIKAN HEADER */
        .app-main .app-header,
        .app-main nav.navbar {
            position: relative !important;
            width: 100% !important;
            top: auto !important;
            right: auto !important;
            left: auto !important;
            margin: 0 !important;
            z-index: 1000;
        }

        /* 5. Konten Isi */
        .app-content {
            flex: 1;
            padding: 20px;
        }

        /* 6. Responsif untuk HP */
        @media (max-width: 991.98px) {
            .app-sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease-in-out;
            }

            .app-main {
                margin-left: 0 !important;
                width: 100% !important;
            }

            .sidebar-open .app-sidebar {
                transform: translateX(0);
                box-shadow: 3px 0 10px rgba(0, 0, 0, 0.2);
            }
        }
    </style>
</head>

<body class="layout sidebar-expand-lg">

    <div class="app-wrapper">

        <?= $this->include('layout/sidebar') ?>

        <main class="app-main">
            <div class="no-print">
                <?= $this->include('layout/header') ?>
            </div>

            <div class="app-content p-3">
                <div class="container-fluid">
                    <?= $this->renderSection('content') ?>
                </div>
            </div>

            <div class="no-print mt-auto">
                <?= $this->include('layout/footer') ?>
            </div>
        </main>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js"></script>
    <script src="<?= base_url('adminlte/dist/js/adminlte.js') ?>"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <?= $this->renderSection('page_scripts') ?>

    <?php if (session()->getFlashdata('login_success')): ?>
        <script>
            Swal.fire({
                title: 'Login Berhasil!',
                text: 'Hello, <?= esc(session()->get('name')) ?>',
                icon: 'success'
            });
        </script>
    <?php endif; ?>
</body>

</html>