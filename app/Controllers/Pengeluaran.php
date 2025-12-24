<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PengeluaranModel;

class Pengeluaran extends BaseController
{
    protected $pengeluaranModel;

    public function __construct()
    {
        $this->pengeluaranModel = new PengeluaranModel();
    }

    public function index()
    {
        $terakhir = $this->pengeluaranModel->orderBy('pengeluaran_id', 'DESC')->first();
        if ($terakhir) {
            $angka = intval(substr($terakhir['kode_pengeluaran'], 4));
            $kode_baru = 'OUT-' . str_pad($angka + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $kode_baru = 'OUT-001';
        }

        $data = [
            'title'         => 'Data Pengeluaran Operasional',
            'pengeluaran'   => $this->pengeluaranModel->orderBy('tanggal', 'DESC')->findAll(),
            'kode_otomatis' => $kode_baru,
            'validation'    => \Config\Services::validation()
        ];

        return view('Pengeluaran/index', $data);
    }

    //FUNGSI BANTUAN AGAR DATA BERSIH
    private function prepareData($request, $id = null)
    {
        $kategori = $request->getPost('kategori');
        $durasi          = null;
        $jumlah          = null;
        $satuan          = null;
        $harga_satuan    = null;
        $konversi_satuan = null;

        // 1. LOGIKA KATEGORI (Durasi vs Rincian)
        if (in_array($kategori, ['Sewa', 'Operasional', 'Listrik', 'Marketing'])) {
            // Simpan Durasi (Gabungan Angka + Satuan Waktu)
            if ($request->getPost('durasi_angka') && $request->getPost('durasi_satuan')) {
                $durasi = $request->getPost('durasi_angka') . ' ' . $request->getPost('durasi_satuan');
            }
            // Paksa Rincian jadi NULL
            $jumlah          = null;
            $satuan          = null;
            $harga_satuan    = null;
            $konversi_satuan = null;
        } else {
            // Kategori Lain (Bahan Baku, dll) -> Simpan Rincian, Durasi NULL
            $jumlah          = $request->getPost('jumlah') ?: null;
            $satuan          = $request->getPost('satuan') ?: null;
            $harga_satuan    = $request->getPost('harga_satuan') ?: null;
            $konversi_satuan = $request->getPost('konversi_satuan') ?: null;
            $durasi          = null;
        }

        // 2. LOGIKA PEMBAYARAN (UTANG/LUNAS)
        $total  = $request->getPost('total_pengeluaran');
        $status = $request->getPost('status');
        $bayar  = $request->getPost('jumlah_dibayar');

        if ($status == 'Lunas') {
            // Jika Lunas, otomatis anggap dibayar penuh
            $fix_bayar = $total;
        } else {
            // Jika Pending, ambil inputan user (atau 0 jika kosong)
            $fix_bayar = $bayar ?: 0;
        }

        // 3. LOGIKA UPLOAD BUKTI
        $fileBukti = $request->getFile('bukti_pembayaran');
        $namaBukti = null;

        // Penanda khusus untuk Update jika tidak ada file baru
        if ($id) {
            $namaBukti = 'SKIP_UPDATE';
        }

        if ($fileBukti && $fileBukti->isValid() && !$fileBukti->hasMoved()) {
            $namaBukti = $fileBukti->getRandomName();
            $fileBukti->move('img/bukti_pengeluaran', $namaBukti);
        }

        return [
            'kode_pengeluaran'  => $request->getPost('kode_pengeluaran'),
            'tanggal'           => $request->getPost('tanggal'),
            'kategori'          => $kategori,
            'nama_pengeluaran'  => $request->getPost('nama_pengeluaran'),
            'deskripsi'         => $request->getPost('deskripsi'),
            'total_pengeluaran' => $total,
            'jumlah_dibayar'    => $fix_bayar, // <--- DATA BARU DISIMPAN DISINI
            'metode_pembayaran' => $request->getPost('metode_pembayaran'),
            'status'            => $status,

            'durasi'            => $durasi,
            'jumlah'            => $jumlah,
            'satuan'            => $satuan,
            'harga_satuan'      => $harga_satuan,
            'konversi_satuan'   => $konversi_satuan,
            'bukti_pembayaran'  => $namaBukti
        ];
    }

    public function save()
    {
        // Validasi
        $rules = [
            'kode_pengeluaran'  => 'required|is_unique[pengeluaran.kode_pengeluaran]',
            'tanggal'           => 'required|valid_date',
            'kategori'          => 'required',
            'nama_pengeluaran'  => 'required',
            'total_pengeluaran' => 'required|numeric',
            'metode_pembayaran' => 'required',
            'status'            => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan. Periksa inputan.');
        }

        $data = $this->prepareData($this->request);

        // Handle Bukti Baru
        if ($data['bukti_pembayaran'] === 'SKIP_UPDATE') $data['bukti_pembayaran'] = null;

        $this->pengeluaranModel->save($data);
        return redirect()->to('/pengeluaran')->with('success', 'Data pengeluaran berhasil disimpan.');
    }

    public function update($id)
    {
        $rules = [
            'kode_pengeluaran'  => "required|is_unique[pengeluaran.kode_pengeluaran,pengeluaran_id,$id]",
            'tanggal'           => 'required|valid_date',
            'kategori'          => 'required',
            'nama_pengeluaran'  => 'required',
            'total_pengeluaran' => 'required|numeric',
            'metode_pembayaran' => 'required',
            'status'            => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Gagal update. Periksa inputan.');
        }

        $data = $this->prepareData($this->request, $id);
        $data['pengeluaran_id'] = $id;

        if ($data['bukti_pembayaran'] === 'SKIP_UPDATE') {
            unset($data['bukti_pembayaran']);
        }

        $this->pengeluaranModel->save($data);
        return redirect()->to('/pengeluaran')->with('success', 'Data pengeluaran berhasil diperbarui.');
    }

    public function delete($id)
    {
        $data = $this->pengeluaranModel->find($id);
        if ($data['bukti_pembayaran'] && file_exists('img/bukti_pengeluaran/' . $data['bukti_pembayaran'])) {
            unlink('img/bukti_pengeluaran/' . $data['bukti_pembayaran']);
        }
        $this->pengeluaranModel->delete($id);
        return redirect()->to('/pengeluaran')->with('success', 'Data berhasil dihapus.');
    }
}
