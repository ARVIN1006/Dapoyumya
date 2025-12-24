<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PenjualanModel;
use App\Models\DetailPenjualanModel;
use App\Models\ProdukModel;
use App\Models\PelangganModel;
use App\Models\JurnalUmumModel;

class Penjualan extends BaseController
{
    protected $penjualanModel;
    protected $detailModel;
    protected $produkModel;
    protected $pelangganModel;
    protected $jurnalUmumModel;
    protected $db;

    public function __construct()
    {
        $this->penjualanModel  = new PenjualanModel();
        $this->detailModel     = new DetailPenjualanModel();
        $this->produkModel     = new ProdukModel();
        $this->pelangganModel  = new PelangganModel();
        $this->jurnalUmumModel = new JurnalUmumModel();
        $this->db              = \Config\Database::connect();
        helper(['form', 'url', 'number']);
    }

    public function index()
    {
        $sort = $this->request->getGet('sort') ?? 'tanggal_penjualan';
        $order = $this->request->getGet('order') ?? 'DESC';

        $dataPenjualan = $this->penjualanModel
            ->select('penjualan.*, pelanggan.nama_pelanggan')
            ->join('pelanggan', 'pelanggan.pelanggan_id = penjualan.pelanggan_id', 'left')
            ->orderBy($sort, $order)
            ->findAll();

        $list_produk = $this->produkModel->where('status', 'Aktif')->findAll();
        $list_pelanggan = $this->pelangganModel->findAll();
        $kode_baru = $this->penjualanModel->generateKode();

        $data = [
            'title'         => 'Data Transaksi Penjualan',
            'penjualan'     => $dataPenjualan,
            'produk'        => $list_produk,
            'pelanggan'     => $list_pelanggan,
            'kode_baru'     => $kode_baru,
            'current_order' => $order
        ];

        return view('penjualan/index', $data);
    }

    // --- FUNGSI SAVE (MONOLITHIC / TANPA MICROSERVICE) ---
    public function save()
    {
        // 1. Ambil Input (Gunakan ?? [] jika input array mungkin kosong)
        $produk_id      = $this->request->getPost('produk_id') ?? [];
        $jumlah         = $this->request->getPost('jumlah') ?? [];
        $harga_jual     = $this->request->getPost('harga_jual') ?? [];

        $tgl_penjualan = $this->request->getPost('tanggal_penjualan');
        $pelanggan_id  = $this->request->getPost('pelanggan_id');
        $metode_bayar  = $this->request->getPost('metode_bayar');
        $catatan       = $this->request->getPost('catatan');

        if (empty($produk_id)) {
            return redirect()->back()->withInput()->with('error', 'Belum ada produk yang dipilih!');
        }

        // Reset Array Index (Menghindari error looping jika ada row yg dihapus di frontend)
        $produk_id  = array_values($produk_id);
        $jumlah     = array_values($jumlah);
        $harga_jual = array_values($harga_jual);
        $count_items = count($produk_id);

        // Cek sinkronisasi panjang array
        if ($count_items !== count($jumlah) || $count_items !== count($harga_jual)) {
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan input data. Data produk, kuantitas, atau harga tidak sinkron.');
        }

        // 2. Mulai Database Transaction
        $this->db->transStart();

        try {
            // A. Hitung Total & Siapkan Data Header
            $grandTotal = 0;
            $totalModal = 0;

            // Loop pertama untuk validasi, hitung total, dan HPP
            $items_to_save = []; // Array sementara untuk menampung detail
            for ($i = 0; $i < $count_items; $i++) {
                $id_produk = $produk_id[$i];
                $qty       = (int)$jumlah[$i];
                $harga     = (float)$harga_jual[$i];

                $produk = $this->produkModel->find($id_produk);

                if (!$produk) {
                    throw new \Exception("Produk dengan ID $id_produk tidak ditemukan.");
                }

                // Cek Stok
                if ($produk['stok'] < $qty) {
                    throw new \Exception("Stok {$produk['nama_produk']} tidak cukup! (Sisa: {$produk['stok']})");
                }

                // Hitung Angka-angka
                // Ambil HPP dari kolom hpp_per_unit (sesuai struktur tabel produk)
                $hpp_satuan = $produk['hpp_per_unit'] ?? 0;
                $subtotal   = $harga * $qty;
                $subtotal_modal = $hpp_satuan * $qty;

                $grandTotal += $subtotal;
                $totalModal += $subtotal_modal;

                // Simpan ke array sementara
                $items_to_save[] = [
                    'id_produk' => $id_produk,
                    'qty' => $qty,
                    'harga' => $harga,
                    'hpp_satuan' => $hpp_satuan,
                    'subtotal' => $subtotal,
                    'subtotal_modal' => $subtotal_modal
                ];
            }

            // B. Simpan Header Penjualan
            $kode_transaksi = $this->penjualanModel->generateKode();
            $final_pelanggan = empty($pelanggan_id) ? null : $pelanggan_id;

            $dataHeader = [
                'kode_penjualan'    => $kode_transaksi,
                'tanggal_penjualan' => $tgl_penjualan,
                'pelanggan_id'      => $final_pelanggan,
                'metode_bayar'      => $metode_bayar,
                'total_harga'       => $grandTotal, // Menggunakan total_harga di tabel penjualan
                'total_belanja'     => $grandTotal,
                'grand_total'       => $grandTotal,
                'status_pembayaran' => 'Lunas',
                'status_penjualan'  => 'Selesai',
                'catatan'           => $catatan,
                // Kolom 'bayar' dan 'kembali' tidak ada di tabel penjualan yang Anda berikan, 
                // jika ada, perlu ditambahkan inputnya di form. Saya hapus dulu.
            ];

            $this->penjualanModel->insert($dataHeader);
            $penjualan_id = $this->penjualanModel->getInsertID();

            // C. Simpan Detail Item & Potong Stok
            foreach ($items_to_save as $item) {
                // Simpan Detail
                $this->detailModel->insert([
                    'penjualan_id' => $penjualan_id,
                    'produk_id'    => $item['id_produk'],
                    'jumlah'       => $item['qty'],
                    'harga_modal'  => $item['hpp_satuan'],
                    'harga_jual'   => $item['harga'],
                    'subtotal'     => $item['subtotal']
                ]);

                // Update Stok Produk (Kurangi)
                $produk = $this->produkModel->find($item['id_produk']);
                $stok_baru = $produk['stok'] - $item['qty'];
                $this->produkModel->update($item['id_produk'], ['stok' => $stok_baru]);
            }

            // D. Catat Jurnal Umum Otomatis
            // Asumsi Kode Akun: Kas=11100, Pendapatan=41000, HPP=51000, Persediaan=11500

            // 1. Kas (Debit) vs Pendapatan (Kredit)
            $kodeAkunKasPiutang = ($metode_bayar == 'Tunai') ? '11100' : '11200'; // Asumsi 11200: Piutang
            $kodeAkunPenjualan = '41000';
            $keterangan_jurnal = 'Penjualan ' . $kode_transaksi;

            // Debit: Kas/Piutang
            $this->jurnalUmumModel->insert([
                'id_transaksi' => $kode_transaksi,
                'tanggal'      => $tgl_penjualan,
                'kode_akun'    => $kodeAkunKasPiutang,
                'debit'        => $grandTotal,
                'kredit'       => 0,
                'keterangan'   => $keterangan_jurnal
            ]);
            // Kredit: Pendapatan
            $this->jurnalUmumModel->insert([
                'id_transaksi' => $kode_transaksi,
                'tanggal'      => $tgl_penjualan,
                'kode_akun'    => $kodeAkunPenjualan,
                'debit'        => 0,
                'kredit'       => $grandTotal,
                'keterangan'   => $keterangan_jurnal
            ]);

            // 2. HPP (Debit) vs Persediaan (Kredit)
            $kodeAkunHPP = '51000';
            $kodeAkunPersediaan = '11500';

            if ($totalModal > 0) {
                // Debit: HPP
                $this->jurnalUmumModel->insert([
                    'id_transaksi' => $kode_transaksi,
                    'tanggal'      => $tgl_penjualan,
                    'kode_akun'    => $kodeAkunHPP,
                    'debit'        => $totalModal,
                    'kredit'       => 0,
                    'keterangan'   => 'HPP ' . $kode_transaksi
                ]);
                // Kredit: Persediaan
                $this->jurnalUmumModel->insert([
                    'id_transaksi' => $kode_transaksi,
                    'tanggal'      => $tgl_penjualan,
                    'kode_akun'    => $kodeAkunPersediaan,
                    'debit'        => 0,
                    'kredit'       => $totalModal,
                    'keterangan'   => 'HPP ' . $kode_transaksi
                ]);
            }

            // Commit Transaksi Database
            $this->db->transComplete();

            if ($this->db->transStatus() === false) {
                throw new \Exception("Gagal menyimpan transaksi ke database.");
            }

            return redirect()->to('/penjualan')->with('success', 'Transaksi Berhasil Disimpan!');
        } catch (\Exception $e) {
            $this->db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    // ... detail() function tidak berubah ...
    public function detail($id)
    {
        $header = $this->penjualanModel
            ->select('penjualan.*, pelanggan.nama_pelanggan, pelanggan.alamat, pelanggan.no_hp')
            ->join('pelanggan', 'pelanggan.pelanggan_id = penjualan.pelanggan_id', 'left')
            ->find($id);

        if (!$header) {
            return redirect()->to('/penjualan')->with('error', 'Data tidak ditemukan.');
        }

        $detail = $this->detailModel
            ->select('detail_penjualan.*, produk.nama_produk, produk.kode_produk')
            ->join('produk', 'produk.produk_id = detail_penjualan.produk_id')
            ->where('penjualan_id', $id)
            ->findAll();

        $data = [
            'title'     => 'Detail Penjualan',
            'penjualan' => $header,
            'detail'    => $detail
        ];

        return view('penjualan/detail', $data);
    }

    // --- FUNGSI DELETE YANG DIPERBAIKI (HARUS MENGEMBALIKAN STOK) ---
    public function delete($id)
    {
        $transaksi = $this->penjualanModel->find($id);
        if (!$transaksi) {
            return redirect()->to('/penjualan')->with('error', 'Data tidak ditemukan.');
        }

        $this->db->transStart();

        try {
            $penjualanID = $transaksi['penjualan_id'];
            $kodePenjualan = $transaksi['kode_penjualan'];

            // 1. KEMBALIKAN STOK PRODUK (KRITIS)
            $details = $this->detailModel->where('penjualan_id', $penjualanID)->findAll();
            if ($details) {
                foreach ($details as $item) {
                    $produk = $this->produkModel->find($item['produk_id']);
                    if ($produk) {
                        $stokBaru = $produk['stok'] + $item['jumlah'];
                        $this->produkModel->update($item['produk_id'], ['stok' => $stokBaru]);
                    }
                }
            }

            // 2. Hapus Jurnal Umum terkait
            $this->jurnalUmumModel->where('id_transaksi', $kodePenjualan)->delete();

            // 3. Hapus Detail dan Header Transaksi
            // Jika ada Foreign Key CASCADE, hapus Header akan menghapus Detail otomatis. 
            // Tapi kita pastikan Detail dihapus lebih dulu untuk keamanan.
            $this->detailModel->where('penjualan_id', $penjualanID)->delete();
            $this->penjualanModel->delete($penjualanID);

            $this->db->transComplete();

            if ($this->db->transStatus() === false) {
                throw new \Exception("Gagal membatalkan transaksi.");
            }

            return redirect()->to('/penjualan')->with('success', 'Transaksi ' . $kodePenjualan . ' berhasil dibatalkan dan stok dikembalikan.');
        } catch (\Exception $e) {
            $this->db->transRollback();
            return redirect()->to('/penjualan')->with('error', 'Gagal membatalkan transaksi: ' . $e->getMessage());
        }
    }
}
