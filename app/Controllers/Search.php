<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Search extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function query()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(404);
        }

        $keyword = $this->request->getGet('q');
        $results = [];

        if (empty($keyword)) {
            return $this->response->setJSON([]);
        }

        // 1. PENCARIAN MENU (Navigasi Sidebar)
        $menus = [
            ['title' => 'Dashboard', 'url' => 'dashboard', 'icon' => 'fas fa-tachometer-alt'],
            ['title' => 'Data Produk', 'url' => 'produk', 'icon' => 'fas fa-tags'],
            ['title' => 'Data Pemasok', 'url' => 'pemasok', 'icon' => 'fas fa-truck'],
            ['title' => 'Data Pelanggan', 'url' => 'pelanggan', 'icon' => 'fas fa-users'],
            ['title' => 'Data Pegawai', 'url' => 'pegawai', 'icon' => 'fas fa-user-tie'],
            ['title' => 'Transaksi Penjualan', 'url' => 'penjualan', 'icon' => 'fas fa-cash-register'],
            ['title' => 'Transaksi Pembelian', 'url' => 'pembelian', 'icon' => 'fas fa-shopping-cart'],
            ['title' => 'Pengeluaran Operasional', 'url' => 'pengeluaran', 'icon' => 'fas fa-arrow-circle-down'],
            ['title' => 'Laporan Laba Rugi', 'url' => 'laporan/labaRugi', 'icon' => 'fas fa-file-invoice-dollar'],
            ['title' => 'Laporan Posisi Keuangan', 'url' => 'laporan/posisiKeuangan', 'icon' => 'fas fa-balance-scale'],
            ['title' => 'Laporan Utang', 'url' => 'laporan/utang', 'icon' => 'fas fa-hand-holding-usd'],
            ['title' => 'Laporan Penjualan', 'url' => 'laporan/penjualan', 'icon' => 'fas fa-chart-line'],
        ];

        foreach ($menus as $menu) {
            if (stripos($menu['title'], $keyword) !== false) {
                $results[] = [
                    'category' => 'Menu',
                    'title'    => $menu['title'],
                    'url'      => base_url($menu['url']),
                    'detail'   => 'Halaman ' . $menu['title']
                ];
            }
        }

        // 2. PENCARIAN PRODUK
        $builder = $this->db->table('produk');
        $builder->like('nama_produk', $keyword);
        $produk = $builder->limit(5)->get()->getResultArray();

        foreach ($produk as $p) {
            $results[] = [
                'category' => 'Produk',
                'title'    => $p['nama_produk'],
                'url'      => base_url('produk'),
                'detail'   => 'Stok: ' . $p['stok'] . ' | Harga: Rp' . number_format($p['harga'], 0, ',', '.')
            ];
        }

        // 3. PENCARIAN PENGELUARAN (Status/Nama)
        $builder = $this->db->table('pengeluaran');
        $builder->groupStart()
            ->like('nama_pengeluaran', $keyword)
            ->orLike('kode_pengeluaran', $keyword)
            ->orLike('status', $keyword)
            ->groupEnd();
        $pengeluaran = $builder->orderBy('tanggal', 'DESC')->limit(5)->get()->getResultArray();

        foreach ($pengeluaran as $out) {
            $results[] = [
                'category' => 'Pengeluaran',
                'title'    => $out['nama_pengeluaran'] . ' (' . $out['status'] . ')',
                'url'      => base_url('pengeluaran'),
                'detail'   => $out['kode_pengeluaran'] . ' - Rp' . number_format($out['total_pengeluaran'], 0, ',', '.')
            ];
        }

        // 4. PENCARIAN UTANG (Pembelian Belum Lunas)
        if (stripos('utang', $keyword) !== false || stripos('belum lunas', $keyword) !== false) {
            $builder = $this->db->table('pembelian');
            $builder->select('pembelian.*, pemasok.nama_pemasok');
            $builder->join('pemasok', 'pemasok.pemasok_id = pembelian.pemasok_id');
            $builder->where('status_pembayaran', 'Belum Lunas');
            $hutang = $builder->orderBy('tanggal_pembelian', 'DESC')->limit(5)->get()->getResultArray();

            foreach ($hutang as $h) {
                $results[] = [
                    'category' => 'Utang / Pembelian',
                    'title'    => 'Utang ke ' . $h['nama_pemasok'],
                    'url'      => base_url('pembelian'),
                    'detail'   => $h['kode_pembelian'] . ' - Total: Rp' . number_format($h['total_harga'], 0, ',', '.')
                ];
            }
        }

        return $this->response->setJSON($results);
    }
}
