<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PemasokModel;
use App\Models\PembelianModel;
use App\Models\DetailPembelianModel;
use Exception;

class Pemasok extends BaseController
{
    protected $pemasokModel;
    protected $pembelianModel;
    protected $detailPembelianModel;

    public function __construct()
    {
        $this->pemasokModel   = new PemasokModel();
        $this->pembelianModel = new PembelianModel();
        $this->detailPembelianModel = new DetailPembelianModel();
    }

    // ================== INDEX (PERBAIKAN: HITUNG TOTAL REAL-TIME) ==================
    public function index()
    {
        $pemasokList = $this->pemasokModel->findAll();
        $stats = $this->pembelianModel
            ->select('
                pembelian.pemasok_id, 
                SUM(pembelian.total_harga) as real_total_pembelian,
                SUM(pembelian.total_pesanan) as total_pesan,
                SUM(pembelian.total_pesanan - pembelian.total_diterima) as total_kurang,
                COUNT(CASE WHEN pembelian.status_pembayaran = "Belum Lunas" THEN 1 END) as utang_count
            ')
            ->groupBy('pembelian.pemasok_id')
            ->findAll();

        $statsMap = [];
        foreach ($stats as $s) {
            $statsMap[$s['pemasok_id']] = $s;
        }

        $dataPemasokFinal = [];
        foreach ($pemasokList as $p) {
            $id = $p['pemasok_id'];
            $dataStat = $statsMap[$id] ?? null;

            $p['total_pembelian']      = $dataStat ? $dataStat['real_total_pembelian'] : 0;
            $p['total_barang_pesanan'] = $dataStat ? $dataStat['total_pesan'] : 0;
            $p['barang_kurang']        = $dataStat ? $dataStat['total_kurang'] : 0;
            $p['status_utang'] = ($dataStat && $dataStat['utang_count'] > 0) ? 'Belum Lunas' : 'Lunas';

            $dataPemasokFinal[] = $p;
        }

        $next_kode = $this->pemasokModel->getNextKode();

        $data = [
            'title'      => 'Data Pemasok',
            'pemasok'    => $dataPemasokFinal,
            'kode_baru'  => $next_kode,
            'validation' => session('validation')
        ];

        return view('pemasok/index', $data);
    }

    public function utang($id)
    {
        $pemasok = $this->pemasokModel->find($id);
        if (!$pemasok) {
            return redirect()->to('/pemasok')->with('error', 'Data pemasok tidak ditemukan.');
        }

        // Ambil Transaksi yang Belum Lunas saja
        $listUtang = $this->pembelianModel
            ->where('pemasok_id', $id)
            ->where('status_pembayaran', 'Belum Lunas')
            ->orderBy('tanggal_pembelian', 'ASC')
            ->findAll();

        $data = [
            'title'     => 'Detail Utang Pemasok',
            'pemasok'   => $pemasok,
            'pembelian' => $listUtang
        ];

        return view('pemasok/utang', $data);
    }

    public function save()
    {
        $rules = [
            'kode_pemasok' => 'required|is_unique[pemasok.kode_pemasok]',
            'nama_pemasok' => 'required|is_unique[pemasok.nama_pemasok]',
            'kontak_person' => 'required',
            'no_telp'      => 'required',
            'email'        => 'required|valid_email',
            'alamat'       => 'required',
            'kategori'     => 'required',
            'status'       => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan. Pastikan Kode/Nama belum dipakai.');
        }

        try {
            $this->pemasokModel->save([
                'kode_pemasok'  => $this->request->getPost('kode_pemasok'),
                'nama_pemasok'  => $this->request->getPost('nama_pemasok'),
                'kontak_person' => $this->request->getPost('kontak_person'),
                'no_telp'       => $this->request->getPost('no_telp'),
                'email'         => $this->request->getPost('email'),
                'alamat'        => $this->request->getPost('alamat'),
                'kategori'      => $this->request->getPost('kategori'),
                'status'        => $this->request->getPost('status'),
                'catatan'       => $this->request->getPost('catatan'),
            ]);
            return redirect()->to('/pemasok')->with('success', 'Data pemasok berhasil disimpan.');
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function edit($id)
    {
        $data = [
            'title'   => 'Edit Pemasok',
            'pemasok' => $this->pemasokModel->find($id),
            'validation' => session('validation')
        ];

        if (empty($data['pemasok'])) {
            return redirect()->to('/pemasok')->with('error', 'Data pemasok tidak ditemukan.');
        }

        return view('pemasok/edit', $data);
    }

    public function update($id)
    {
        // Validasi "is_unique" KECUALI data milik sendiri (ignore ID)
        $rules = [
            'nama_pemasok' => "required|is_unique[pemasok.nama_pemasok,pemasok_id,$id]",
            'kode_pemasok' => "required|is_unique[pemasok.kode_pemasok,pemasok_id,$id]",
            'email'        => "required|valid_email",
            'no_telp'      => "required",
            'alamat'       => 'required'
        ];

        if (!$this->validate($rules)) {
            $errors = $this->validator->getErrors();
            $msg = implode(', ', $errors);
            return redirect()->back()->withInput()->with('error', 'Gagal Update: ' . $msg);
        }

        try {
            $data = [
                'nama_pemasok'  => $this->request->getPost('nama_pemasok'),
                'kontak_person' => $this->request->getPost('kontak_person'),
                'no_telp'       => $this->request->getPost('no_telp'),
                'email'         => $this->request->getPost('email'),
                'alamat'        => $this->request->getPost('alamat'),
                'kategori'      => $this->request->getPost('kategori'),
                'status'        => $this->request->getPost('status'),
                'catatan'       => $this->request->getPost('catatan'),
            ];

            $this->pemasokModel->update($id, $data);
            return redirect()->to('/pemasok')->with('success', 'Data berhasil diperbarui.');
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function delete($id)
    {
        // Cek riwayat transaksi agar data aman
        $transaksi = $this->pembelianModel->where('pemasok_id', $id)->first();
        if ($transaksi) {
            return redirect()->to('/pemasok')->with('error', 'Gagal hapus! Pemasok ini memiliki riwayat transaksi pembelian.');
        }

        $this->pemasokModel->delete($id);
        return redirect()->to('/pemasok')->with('success', 'Data berhasil dihapus.');
    }
}
