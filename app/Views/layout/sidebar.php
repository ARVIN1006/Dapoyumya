<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
        <a href="<?= base_url('dashboard') ?>" class="brand-link">
            <img src="<?= base_url('adminlte/dist/assets/img/Logo.png') ?>"
                alt="Dapoyumya Logo"
                class="brand-image shadow rounded-circle"
                style="width: 33px; height: 33px; object-fit: cover; opacity: 1;" />

            <span class="brand-text fw-bold" style="font-family: 'Poppins', sans-serif;">DAPOYUMYA</span>
        </a>
    </div>
    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="navigation" data-accordion="false">

                <li class="nav-header">MASTER DATA</li>

                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon bi bi-pencil-square"></i>
                        <p>
                            Data
                            <i class="bi bi-chevron-right nav-arrow"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= base_url('akun'); ?>" class="nav-link">
                                <i class="fas fa-book-open nav-icon"></i>
                                <p>Akun</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= base_url('aset') ?>" class="nav-link">
                                <i class="fas fa-warehouse nav-icon"></i>
                                <p>Aset</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= base_url('pegawai') ?>" class="nav-link">
                                <i class="fas fa-user-tie nav-icon"></i>
                                <p>Pegawai</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= base_url('pelanggan') ?>" class="nav-link">
                                <i class="fas fa-users nav-icon"></i>
                                <p>Pelanggan</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= base_url('pemasok') ?>" class="nav-link">
                                <i class="fas fa-truck nav-icon"></i>
                                <p>Pemasok</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= base_url('produk') ?>" class="nav-link">
                                <i class="fas fa-tags nav-icon"></i>
                                <p>Produk</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-header">FORM INPUT</li>

                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon bi bi-clipboard-fill"></i>
                        <p>
                            Transaksi
                            <i class="bi bi-chevron-right nav-arrow"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= base_url('modal') ?>" class="nav-link">
                                <i class="fas fa-coins nav-icon"></i>
                                <p>Modal</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= base_url('penjualan/tambah') ?>" class="nav-link">
                                <i class="fas fa-cash-register nav-icon"></i>
                                <p>Penjualan</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= base_url('pembelian') ?>" class="nav-link">
                                <i class="fas fa-shopping-cart nav-icon"></i>
                                <p>Pembelian</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= base_url('pengeluaran') ?>" class="nav-link">
                                <i class="fas fa-arrow-circle-down nav-icon"></i>
                                <p>Pengeluaran</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <?php if (session()->get('role') === 'owner'): ?>
                    <li class="nav-header">LAPORAN</li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="fas fa-file-alt nav-icon"></i>
                            <p>
                                Laporan
                                <i class="bi bi-chevron-right nav-arrow"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item"><a href="<?= base_url('laporan/bukuBesar') ?>" class="nav-link"><i class="fas fa-file-alt nav-icon"></i>
                                    <p>Buku Besar</p>
                                </a></li>
                            <li class="nav-item"><a href="<?= base_url('laporan/jurnalUmum') ?>" class="nav-link"><i class="fas fa-file-alt nav-icon"></i>
                                    <p>Jurnal Umum</p>
                                </a></li>
                            <li class="nav-item"><a href="<?= base_url('laporan/labaRugi') ?>" class="nav-link"><i class="fas fa-file-alt nav-icon"></i>
                                    <p>Laba & Rugi</p>
                                </a></li>
                            <li class="nav-item"><a href="<?= base_url('laporan/pembelian') ?>" class="nav-link"><i class="fas fa-file-alt nav-icon"></i>
                                    <p>Pembelian</p>
                                </a></li>
                            <li class="nav-item"><a href="<?= base_url('laporan/penjualan') ?>" class="nav-link"><i class="fas fa-file-alt nav-icon"></i>
                                    <p>Penjualan</p>
                                </a></li>
                            <li class="nav-item"><a href="<?= base_url('laporan/posisiKeuangan') ?>" class="nav-link"><i class="fas fa-file-alt nav-icon"></i>
                                    <p>Posisi Keuangan</p>
                                </a></li>
                            <li class="nav-item"><a href="<?= base_url('laporan/utang') ?>" class="nav-link"><i class="fas fa-file-alt nav-icon"></i>
                                    <p>Utang</p>
                                </a></li>
                        </ul>
                    </li>
                <?php endif; ?>

                <li class="nav-item logout-item">
                    <a href="<?= base_url('logout') ?>" class="nav-link bg-danger text-white">
                        <i class="nav-icon bi bi-box-arrow-in-right"></i>
                        <p>Logout</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>