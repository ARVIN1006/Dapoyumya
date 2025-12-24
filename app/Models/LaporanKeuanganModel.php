<?php

namespace App\Models;

use CodeIgniter\Model;

class LaporanKeuanganModel extends Model
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    // ==========================================================
    // 1. NILAI PERSEDIAAN (Menggunakan Tabel PRODUK)
    // ==========================================================
    public function getNilaiPersediaan()
    {
        // Logic: Hanya hitung stok positif agar nilai aset tidak minus di neraca.
        $query = $this->db->table('produk')
            ->select('SUM(stok * hpp_per_unit) as nilai_total')
            ->where('stok >', 0)
            ->where('status', 'Aktif') // Sesuaikan jika ada kolom status
            ->get()->getRowArray();

        return $query['nilai_total'] ?? 0;
    }

    // ==========================================================
    // 2. LOGIKA POSISI KEUANGAN (NERACA)
    // ==========================================================
    public function getRincianAkun($prefixKode, $perTanggal, $excludeCodes = [])
    {
        $builder = $this->db->table('jurnal_umum')
            ->select('akun.kode_akun, akun.nama_akun')
            ->join('akun', 'akun.kode_akun = jurnal_umum.kode_akun')
            ->where('tanggal <=', $perTanggal)
            ->like('akun.kode_akun', $prefixKode, 'after');

        if (!empty($excludeCodes)) {
            $builder->whereNotIn('akun.kode_akun', $excludeCodes);
        }

        $prefixHeader = substr($prefixKode, 0, 1);

        $builder->selectSum('debit', 'total_debit');
        $builder->selectSum('kredit', 'total_kredit');

        $result = $builder->groupBy('akun.kode_akun')
            ->get()->getResultArray();

        $finalData = [];
        foreach ($result as $row) {
            $saldo = 0;
            // Rumus Saldo Normal
            if (in_array($prefixHeader, ['1', '5', '6', '8'])) {
                // Aset & Beban = Debit - Kredit
                $saldo = $row['total_debit'] - $row['total_kredit'];
            } else {
                // Kewajiban, Modal, Pendapatan = Kredit - Debit
                $saldo = $row['total_kredit'] - $row['total_debit'];
            }

            if ($saldo != 0) {
                $finalData[] = [
                    'kode_akun' => $row['kode_akun'],
                    'nama_akun' => $row['nama_akun'],
                    'saldo'     => $saldo
                ];
            }
        }
        return $finalData;
    }

    public function getRincianAsetTetap()
    {
        // Ambil data aset dari tabel 'aset'
        return $this->db->table('aset')
            ->select('nama_aset as nama_akun, nilai_buku as saldo, "1200" as kode_akun')
            ->get()->getResultArray();
    }

    // ==========================================================
    // 3. LOGIKA LABA RUGI
    // ==========================================================
    public function getPendapatanDanHPP($startDate, $endDate)
    {
        // Pendapatan (Header 4)
        $pendapatan = $this->db->table('jurnal_umum')
            ->select('SUM(kredit - debit) as total')
            ->join('akun', 'akun.kode_akun = jurnal_umum.kode_akun')
            ->where('akun.header_akun', 4)
            ->where('tanggal >=', $startDate)
            ->where('tanggal <=', $endDate)
            ->get()->getRowArray();

        // HPP (Header 5)
        $hpp = $this->db->table('jurnal_umum')
            ->select('SUM(debit - kredit) as total')
            ->join('akun', 'akun.kode_akun = jurnal_umum.kode_akun')
            ->where('akun.header_akun', 5)
            ->where('tanggal >=', $startDate)
            ->where('tanggal <=', $endDate)
            ->get()->getRowArray();

        return [
            'pendapatan' => $pendapatan['total'] ?? 0,
            'hpp'        => $hpp['total'] ?? 0
        ];
    }

    public function getTotalBebanOperasional($startDate, $endDate)
    {
        // Beban Gaji (Cari akun yg namanya mengandung 'Gaji')
        $gaji = $this->db->table('jurnal_umum')
            ->select('SUM(debit - kredit) as total')
            ->join('akun', 'akun.kode_akun = jurnal_umum.kode_akun')
            ->where('akun.header_akun', 6)
            ->like('akun.nama_akun', 'Gaji')
            ->where('tanggal >=', $startDate)
            ->where('tanggal <=', $endDate)
            ->get()->getRowArray();

        // Total Semua Beban (Header 6)
        $semuaBeban = $this->db->table('jurnal_umum')
            ->select('SUM(debit - kredit) as total')
            ->join('akun', 'akun.kode_akun = jurnal_umum.kode_akun')
            ->where('akun.header_akun', 6)
            ->where('tanggal >=', $startDate)
            ->where('tanggal <=', $endDate)
            ->get()->getRowArray();

        $nilaiGaji  = $gaji['total'] ?? 0;
        $nilaiTotal = $semuaBeban['total'] ?? 0;

        return [
            'beban_gaji'  => $nilaiGaji,
            'beban_umum'  => $nilaiTotal - $nilaiGaji,
            'total_beban' => $nilaiTotal
        ];
    }

    public function getDetailBebanUmum($startDate, $endDate)
    {
        return $this->db->table('jurnal_umum')
            ->select('akun.nama_akun, SUM(debit - kredit) as nilai')
            ->join('akun', 'akun.kode_akun = jurnal_umum.kode_akun')
            ->where('akun.header_akun', 6)
            ->notLike('akun.nama_akun', 'Gaji') 
            ->where('tanggal >=', $startDate)
            ->where('tanggal <=', $endDate)
            ->groupBy('akun.kode_akun')
            ->orderBy('nilai', 'DESC')
            ->get()->getResultArray();
    }

    // ==========================================================
    // 4. LOGIKA UTANG (YANG DIPERBAIKI)
    // ==========================================================
    public function getLaporanUtang($perTanggal)
    {
        // 1. Ambil Data Mentah dari Database
        // Mengambil semua pembelian yang statusnya 'Belum Lunas'
        $rawData = $this->db->table('pembelian')
            ->select('pembelian.*, pemasok.nama_pemasok')
            ->join('pemasok', 'pemasok.pemasok_id = pembelian.pemasok_id')
            ->where('status_pembayaran', 'Belum Lunas') // <--- Filter Utang
            ->where('tanggal_pembelian <=', $perTanggal)
            ->orderBy('pemasok.nama_pemasok', 'ASC')
            ->orderBy('pembelian.tanggal_pembelian', 'ASC')
            ->get()
            ->getResultArray();

        // 2. Lakukan Grouping Data
        // Ini langkah krusial agar View tidak error "Undefined array key transaksi"
        $result = [];

        foreach ($rawData as $row) {
            $namaPemasok = $row['nama_pemasok'];

            // Jika grup pemasok ini belum ada, buat wadahnya
            if (!isset($result[$namaPemasok])) {
                $result[$namaPemasok] = [
                    'transaksi'   => [], // <--- Ini KEY yang dicari View
                    'total_utang' => 0
                ];
            }

            // Masukkan data transaksi ke dalam grup pemasok tersebut
            $result[$namaPemasok]['transaksi'][] = $row;

            // Tambahkan nominal ke total utang per pemasok
            // Pastikan kolom harga di tabel pembelian bernama 'total_harga'
            $result[$namaPemasok]['total_utang'] += $row['total_harga'];
        }

        return $result;
    }

    // ==========================================================
    // 5. LOGIKA PENJUALAN
    // ==========================================================
    public function getLaporanPenjualan($startDate, $endDate)
    {
        return $this->db->table('penjualan')
            ->select('penjualan.*, pelanggan.nama_pelanggan, (total_harga) as grand_total')
            ->join('pelanggan', 'pelanggan.pelanggan_id = penjualan.pelanggan_id', 'left')
            ->where('tanggal_penjualan >=', $startDate . ' 00:00:00')
            ->where('tanggal_penjualan <=', $endDate . ' 23:59:59')
            ->orderBy('tanggal_penjualan', 'DESC')
            ->get()->getResultArray();
    }
}
