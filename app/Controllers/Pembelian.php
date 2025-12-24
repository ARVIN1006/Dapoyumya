<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PembelianModel;
use App\Models\DetailPembelianModel;
use App\Models\ProdukModel;
use App\Models\PemasokModel;
use App\Models\JurnalUmumModel;

class Pembelian extends BaseController
{
    protected $pembelianModel;
    protected $detailModel;
    protected $produkModel;
    protected $pemasokModel;
    protected $jurnalModel;
    protected $db;

    public function __construct()
    {
        $this->pembelianModel = new PembelianModel();
        $this->detailModel    = new DetailPembelianModel();
        $this->produkModel    = new ProdukModel();
        $this->pemasokModel   = new PemasokModel();
        $this->jurnalModel    = new JurnalUmumModel();
        $this->db             = \Config\Database::connect();
        helper(['form', 'url', 'number']);
    }

    public function index()
    {
        // 1. Ambil parameter sort & order dari URL
        $sort  = $this->request->getGet('sort') ?? 'tanggal_pembelian';
        $order = $this->request->getGet('order') ?? 'DESC';

        // 2. Query data
        $dataPembelian = $this->pembelianModel
            ->select('pembelian.*, pemasok.nama_pemasok')
            ->join('pemasok', 'pemasok.pemasok_id = pembelian.pemasok_id', 'left')
            ->orderBy($sort, $order)
            ->findAll();

        // 3. Kirim data ke View
        $data = [
            'title'         => 'Data Pembelian Stok Barang',
            'pembelian'     => $dataPembelian,
            'produk'        => $this->produkModel->where('status', 'Aktif')->findAll(),
            'pemasok'       => $this->pemasokModel->where('status', 'Aktif')->findAll(),
            'kode_baru'     => $this->pembelianModel->generateKode(),
            'current_order' => $order
        ];

        return view('pembelian/index', $data);
    }

    public function save()
    {
        // 1. Ambil Data Input
        $produk_id  = $this->request->getPost('produk_id');

        if (empty($produk_id)) {
            return redirect()->back()->withInput()->with('error', 'Belum ada produk yang dipilih!');
        }

        // Reset index array agar aman saat looping
        $produk_id  = array_values($produk_id);
        $jumlah     = array_values($this->request->getPost('jumlah') ?? []);
        // Ambil input 'harga' dari view 
        $harga_beli = array_values($this->request->getPost('harga') ?? []);

        $pemasokId       = $this->request->getPost('pemasok_id');
        $tanggalBeli     = $this->request->getPost('tanggal_pembelian');
        $metodeBayar     = $this->request->getPost('metode_pembayaran');
        $statusBayar     = $this->request->getPost('status_bayar');
        $catatan         = $this->request->getPost('catatan');

        // 2. Hitung Grand Total
        $grandTotal = 0;
        $totalItem  = 0;

        for ($i = 0; $i < count($produk_id); $i++) {
            $h = (float)($harga_beli[$i] ?? 0);
            $q = (int)($jumlah[$i] ?? 0);

            $grandTotal += $h * $q;
            $totalItem  += $q;
        }

        $kodePembelian = $this->pembelianModel->generateKode();

        // 3. Mulai Transaksi Database
        $this->db->transStart();

        try {
            // A. Simpan Header Pembelian
            $this->pembelianModel->save([
                'kode_pembelian'    => $kodePembelian,
                'pemasok_id'        => !empty($pemasokId) ? (int)$pemasokId : null,
                'tanggal_pembelian' => $tanggalBeli,
                'total_harga'       => $grandTotal,
                'total_pesanan'     => $totalItem,
                'total_diterima'    => $totalItem,
                'status_pembelian'  => $this->request->getPost('status_pembelian'),
                'status_pembayaran' => $statusBayar,
                'metode_pembayaran' => $metodeBayar,
                'keterangan'        => $catatan
            ]);

            $pembelianID = $this->pembelianModel->getInsertID();
            $id_transaksi_jurnal = 'BELI-' . $pembelianID;

            // B. Simpan Detail & UPDATE STOK
            for ($i = 0; $i < count($produk_id); $i++) {
                $p_id  = (int)$produk_id[$i];
                $qty   = (int)$jumlah[$i];
                $harga = (float)$harga_beli[$i];
                $subtotal = $qty * $harga;

                // 1. Simpan Detail
                $this->detailModel->save([
                    'pembelian_id'    => $pembelianID,
                    'produk_id'       => $p_id,
                    'jumlah_pesan'    => $qty,
                    'jumlah_diterima' => $qty,
                    'harga'           => $harga,
                    'subtotal'        => $subtotal
                ]);

                // 2. Tambah Stok Produk (Jika status Selesai)
                if ($this->request->getPost('status_pembelian') == 'Selesai') {
                    $produk = $this->produkModel->find($p_id);
                    if ($produk) {
                        $stokBaru = $produk['stok'] + $qty;
                        $this->produkModel->update($p_id, ['stok' => $stokBaru]);
                    }
                }
            }

            // C. JURNAL PEMBELIAN
            // Logic Akun Kredit
            if ($statusBayar == 'Belum Lunas') {
                $akunKredit = '21100'; // Utang Usaha
                $ketKredit  = 'Utang Pembelian No. ' . $kodePembelian;
            } else {
                if ($metodeBayar == 'Kas') {
                    $akunKredit = '11100'; // Kas
                } else {
                    $akunKredit = '11200'; // Bank / E-Wallet
                }
                $ketKredit = 'Bayar Tunai Pembelian No. ' . $kodePembelian;
            }

            // 1. Debit (Persediaan Bertambah)
            $this->jurnalModel->save([
                'id_transaksi' => $id_transaksi_jurnal,
                'tanggal'      => $tanggalBeli,
                'kode_akun'    => '11500', 
                'debit'        => $grandTotal,
                'kredit'       => 0,
                'keterangan'   => 'Pembelian Stok: ' . $kodePembelian
            ]);

            // 2. Kredit (Kas/Bank/Utang)
            $this->jurnalModel->save([
                'id_transaksi' => $id_transaksi_jurnal,
                'tanggal'      => $tanggalBeli,
                'kode_akun'    => $akunKredit,
                'debit'        => 0,
                'kredit'       => $grandTotal,
                'keterangan'   => $ketKredit
            ]);

            $this->db->transComplete();

            if ($this->db->transStatus() === false) {
                throw new \Exception("Gagal menyimpan transaksi pembelian.");
            }

            return redirect()->to('/pembelian')->with('success', 'Pembelian berhasil disimpan.');
        } catch (\Exception $e) {
            $this->db->transRollback();
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    // --- FUNGSI TAMBAHAN UNTUK DETAIL & EDIT ---

    public function detail($id)
    {
        $header = $this->pembelianModel
            ->select('pembelian.*, pemasok.nama_pemasok, pemasok.alamat, pemasok.no_telp')
            ->join('pemasok', 'pemasok.pemasok_id = pembelian.pemasok_id', 'left')
            ->find($id);

        if (!$header) {
            return redirect()->to('/pembelian')->with('error', 'Data tidak ditemukan.');
        }

        $detail = $this->detailModel
            ->select('detail_pembelian.*, produk.nama_produk, produk.kode_produk')
            ->join('produk', 'produk.produk_id = detail_pembelian.produk_id')
            ->where('pembelian_id', $id)
            ->findAll();

        $data = [
            'title'        => 'Detail Pembelian',
            'pembelian'    => $header,
            'detail_items' => $detail
        ];

        return view('pembelian/detail', $data);
    }

    public function getDetailJson($id)
    {
        $header = $this->pembelianModel->find($id);
        if (!$header) return $this->response->setJSON(null);

        $detail = $this->detailModel
            ->select('detail_pembelian.*, produk.nama_produk')
            ->join('produk', 'produk.produk_id = detail_pembelian.produk_id')
            ->where('pembelian_id', $id)
            ->findAll();

        return $this->response->setJSON([
            'header' => $header,
            'detail' => $detail
        ]);
    }

    public function update($id)
    {
        // 1. Ambil Data Input
        $produk_id  = $this->request->getPost('produk_id');

        if (empty($produk_id)) {
            return redirect()->back()->withInput()->with('error', 'Belum ada produk yang dipilih!');
        }

        $produk_id  = array_values($produk_id);
        $jumlah     = array_values($this->request->getPost('jumlah') ?? []);
        $harga_beli = array_values($this->request->getPost('harga') ?? []);

        return redirect()->to('/pembelian')->with('error', 'Fitur update stok kompleks belum diaktifkan.');
    }

    public function delete($id)
    {
        $transaksi = $this->pembelianModel->find($id);
        if (!$transaksi) {
            return redirect()->to('/pembelian')->with('error', 'Data tidak ditemukan.');
        }

        $this->db->transStart();

        try {
            $pembelianID = $transaksi['pembelian_id'];

            // 1. Kembalikan Stok (Kurangi Stok karena pembelian dibatalkan)
            $details = $this->detailModel->where('pembelian_id', $pembelianID)->findAll();
            if ($details && $transaksi['status_pembelian'] == 'Selesai') {
                foreach ($details as $item) {
                    $produk = $this->produkModel->find($item['produk_id']);
                    if ($produk) {
                        $stokBaru = $produk['stok'] - $item['jumlah_diterima'];
                        // Cegah minus jika perlu
                        $this->produkModel->update($item['produk_id'], ['stok' => $stokBaru]);
                    }
                }
            }

            // 2. Hapus Jurnal
            $id_transaksi_jurnal = 'BELI-' . $pembelianID;
            $this->jurnalModel->where('id_transaksi', $id_transaksi_jurnal)->delete();

            // 3. Hapus Data
            $this->detailModel->where('pembelian_id', $pembelianID)->delete();
            $this->pembelianModel->delete($pembelianID);

            $this->db->transComplete();

            return redirect()->to('/pembelian')->with('success', 'Transaksi berhasil dihapus.');
        } catch (\Exception $e) {
            $this->db->transRollback();
            return redirect()->to('/pembelian')->with('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }
}
