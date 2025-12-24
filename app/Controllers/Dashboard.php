<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        $bulanIni = date('Y-m');
        $hariIni  = date('Y-m-d');

        // 1. Hitung Pendapatan (Bulan Ini) - Status Selesai
        $pendapatan = $this->db->table('penjualan')
            ->selectSum('grand_total')
            ->where('status_penjualan', 'Selesai')
            ->like('tanggal_penjualan', $bulanIni, 'after')
            ->get()->getRow()->grand_total ?? 0;

        // 2. Hitung Pengeluaran (Bulan Ini) - Gabungan Pembelian + Pengeluaran Ops
        $beliBahan = $this->db->table('pembelian')
            ->selectSum('total_harga')
            ->like('tanggal_pembelian', $bulanIni, 'after')
            ->get()->getRow()->total_harga ?? 0;

        $bebanOps = $this->db->table('pengeluaran')
            ->selectSum('total_pengeluaran')
            ->like('tanggal', $bulanIni, 'after')
            ->get()->getRow()->total_pengeluaran ?? 0;

        $totalPengeluaran = $beliBahan + $bebanOps;

        // 3. Hitung Laba Kotor (Estimasi Sederhana Bulan Ini)
        $laba = $pendapatan - $totalPengeluaran;

        // 4. Jumlah Transaksi (Hari Ini)
        $transaksiHariIni = $this->db->table('penjualan')
            ->where('tanggal_penjualan', $hariIni)
            ->countAllResults();

        // 5. Stok Menipis (Limit 5 barang dengan stok < 10)
        // PERBAIKAN: Mengambil kode_produk & nama_produk (tanpa alias 'nama') agar sesuai View
        $stokMenipis = $this->db->table('produk')
            ->select('produk.nama_produk, produk.kode_produk, produk.stok, satuan.nama_satuan as satuan_produk')
            ->join('satuan', 'satuan.satuan_id = produk.satuan_produk', 'left') // Join agar satuan (Pcs/Kg) muncul
            ->where('produk.stok <=', 10)
            ->where('produk.sistem !=', 'PO')
            ->orderBy('produk.stok', 'ASC')
            ->limit(5)
            ->get()->getResultArray();

        // 6. Data Grafik (7 Hari Terakhir)
        $chartData = $this->getChartData();

        $data = [
            'title'              => 'Dashboard',
            'pendapatan'         => $pendapatan,
            'pengeluaran'        => $totalPengeluaran,
            'laba'               => $laba,
            'transaksi_hari_ini' => $transaksiHariIni,
            'stok_menipis'       => $stokMenipis,
            'chart_tanggal'      => $chartData['tanggal'],
            'chart_total'        => $chartData['total']
        ];

        return view('Dashboard/index', $data);
    }

    // Fungsi bantu untuk grafik
    private function getChartData()
    {
        $tanggal = [];
        $total   = [];

        // Loop 7 hari ke belakang
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));

            $sum = $this->db->table('penjualan')
                ->selectSum('grand_total')
                ->where('DATE(tanggal_penjualan)', $date)
                ->where('status_penjualan', 'Selesai')
                ->get()->getRow()->grand_total ?? 0;

            $tanggal[] = date('d/m', strtotime($date)); // Format diperpendek jadi tanggal/bulan (05/12) agar muat di HP
            $total[]   = $sum;
        }

        return ['tanggal' => $tanggal, 'total' => $total];
    }
}
