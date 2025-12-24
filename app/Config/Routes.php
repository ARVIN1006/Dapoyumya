    <?php

    use CodeIgniter\Router\RouteCollection;

    /**
     * @var RouteCollection $routes
     */

    // === RUTE PUBLIK (Bisa diakses tanpa login) ===
    $routes->get('/', 'Home::index');
    $routes->get('login', 'Home::login');
    $routes->post('user/account', 'User::account');
    $routes->get('/register', 'Home::register');
    $routes->get('logout', 'User::logout');

    // =======================================================
    // === RUTE INTERNAL (HARUS LOGIN - Filter 'auth') ===
    // =======================================================
    $routes->group('', ['filter' => 'auth'], static function ($routes) {

        $routes->get('search', 'Search::query');
        $routes->post('search', 'Search::query');

        // === GRUP PROFILE ===
        $routes->group('profile', static function ($routes) {
            $routes->get('/', 'Profile::index');
            $routes->post('updateProfile', 'Profile::updateProfile');
            $routes->post('updateContact', 'Profile::updateContact');

            $routes->get('payment', 'Profile::payment');
            $routes->post('payment/save', 'Profile::savePayment');
            $routes->get('payment/delete/(:num)', 'Profile::deletePayment/$1');

            $routes->get('address', 'Profile::address');
            $routes->post('address/save', 'Profile::saveAddress');
            $routes->get('address/delete/(:num)', 'Profile::deleteAddress/$1');

            $routes->get('security', 'Profile::security');
            $routes->post('security/update_password', 'Profile::updatePassword');
        });

        // Dashboard
        $routes->get('dashboard', 'Dashboard::index');

        // === GRUP 1: MASTER DATA ===
        $routes->group('produk', static function ($routes) {
            $routes->get('/', 'Produk::index');
            $routes->get('tambah', 'Produk::tambah');
            $routes->post('save', 'Produk::save');
            $routes->get('edit/(:num)', 'Produk::edit/$1');
            $routes->put('update/(:num)', 'Produk::update/$1');
            $routes->delete('delete/(:num)', 'Produk::delete/$1');
        });

        $routes->group('pemasok', static function ($routes) {
            $routes->get('/', 'Pemasok::index');
            $routes->post('save', 'Pemasok::save');
            $routes->get('edit/(:num)', 'Pemasok::edit/$1');
            $routes->post('update/(:num)', 'Pemasok::update/$1');
            $routes->get('delete/(:num)', 'Pemasok::delete/$1');
        });

        $routes->group('pelanggan', static function ($routes) {
            $routes->get('/', 'Pelanggan::index');
            $routes->post('save', 'Pelanggan::save');
            $routes->post('update/(:num)', 'Pelanggan::update/$1');
            $routes->get('delete/(:num)', 'Pelanggan::delete/$1');
        });

        $routes->group('pegawai', static function ($routes) {
            $routes->get('/', 'Pegawai::index');
            $routes->post('save', 'Pegawai::save');
            $routes->get('edit/(:num)', 'Pegawai::edit/$1');
            $routes->post('update/(:num)', 'Pegawai::update/$1');
            $routes->get('delete/(:num)', 'Pegawai::delete/$1');
            $routes->post('saveGaji', 'Pegawai::saveGaji');
        });


        $routes->group('aset', static function ($routes) {
            $routes->get('/', 'Aset::index');
            $routes->post('save', 'Aset::save');
            $routes->post('update/(:num)', 'Aset::save/$1');
            $routes->get('delete/(:num)', 'Aset::delete/$1');
        });

        $routes->get('akun', 'DataAkun::index');
        $routes->get('akun/create', 'DataAkun::create');
        $routes->post('akun/save', 'DataAkun::save');
        $routes->get('akun/edit/(:num)', 'DataAkun::edit/$1');
        $routes->put('akun/update/(:num)', 'DataAkun::update/$1');
        $routes->delete('akun/delete/(:num)', 'DataAkun::delete/$1');

        // === GRUP 2: TRANSAKSI ===
        $routes->group('penjualan', static function ($routes) {
            $routes->get('/', 'Penjualan::index');
            $routes->get('tambah', 'Penjualan::index');
            $routes->post('save', 'Penjualan::save');
            $routes->get('detail/(:num)', 'Penjualan::detail/$1');

            // AJAX Edit & Delete
            $routes->get('getDetailJson/(:num)', 'Penjualan::getDetailJson/$1');
            $routes->put('update/(:num)', 'Penjualan::update/$1');
            $routes->get('delete/(:num)', 'Penjualan::delete/$1');
        });

        $routes->group('pembelian', static function ($routes) {
            $routes->get('/', 'Pembelian::index');
            $routes->post('save', 'Pembelian::save');

            // --- ROUTE BARU UNTUK EDIT POPUP (AJAX) ---
            $routes->get('getDetailJson/(:num)', 'Pembelian::getDetailJson/$1');
            $routes->put('update/(:num)', 'Pembelian::update/$1');

            $routes->get('delete/(:num)', 'Pembelian::delete/$1');
            $routes->get('utang/(:num)', 'Pembelian::utang/$1');
            $routes->get('detail/(:num)', 'Pembelian::detail/$1');
        });

        $routes->get('/modal', 'Modal::index');
        $routes->post('/modal/save', 'Modal::save');

        $routes->group('pengeluaran', static function ($routes) {
            $routes->get('/', 'Pengeluaran::index');
            $routes->post('save', 'Pengeluaran::save');
            $routes->post('update/(:num)', 'Pengeluaran::update/$1');
            $routes->get('delete/(:num)', 'Pengeluaran::delete/$1');
        });

        // === GRUP 3: LAPORAN ===
        $routes->group('laporan', ['namespace' => 'App\Controllers', 'filter' => 'owner'], static function ($routes) {
            $routes->get('labaRugi', 'Laporan::labaRugi');
            $routes->get('posisiKeuangan', 'Laporan::posisiKeuangan');
            $routes->get('utang', 'Laporan::utang');
            $routes->get('penjualan', 'Laporan::penjualan');
            $routes->get('pembelian', 'Laporan::index_pembelian');
            $routes->get('jurnalUmum', 'Laporan::jurnalUmum');
            $routes->get('bukuBesar', 'Laporan::bukuBesar');

            // Cetak
            $routes->get('cetak_pembelian', 'Laporan::cetak_pembelian');
            $routes->get('cetakJurnalExcel', 'Laporan::cetakJurnalExcel');
            $routes->get('cetakJurnalPdf', 'Laporan::cetakJurnalPdf');
            $routes->get('cetakBukuBesarExcel', 'Laporan::cetakBukuBesarExcel');
            $routes->get('cetakBukuBesarPdf', 'Laporan::cetakBukuBesarPdf');

            $routes->get('cetakLabaRugiExcel', 'Laporan::cetakLabaRugiExcel');
            $routes->get('cetakLabaRugiPdf', 'Laporan::cetakLabaRugiPdf');

            $routes->get('cetakPosisiKeuanganExcel', 'Laporan::cetakPosisiKeuanganExcel');
            $routes->get('cetakPosisiKeuanganPdf', 'Laporan::cetakPosisiKeuanganPdf');
            $routes->get('cetakUtangExcel', 'Laporan::cetakUtangExcel');
            $routes->get('cetakUtangPdf', 'Laporan::cetakUtangPdf');

            $routes->get('penjualan', 'Laporan::penjualan');
            $routes->get('getDetailPenjualanJson/(:num)', 'Laporan::getDetailPenjualanJson/$1'); // Rute untuk AJAX
            $routes->get('cetakPenjualanExcel', 'Laporan::cetakPenjualanExcel');
            $routes->get('cetakPenjualanPdf', 'Laporan::cetakPenjualanPdf');
        });
    });
