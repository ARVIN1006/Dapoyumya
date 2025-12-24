<?php

namespace App\Controllers;

use App\Models\AsetModel;
use App\Models\PegawaiModel;
use App\Models\JurnalUmumModel; // <--- 1. Tambahkan Model Jurnal
use CodeIgniter\Controller;

class Aset extends Controller
{
    protected $asetModel;
    protected $pegawaiModel;
    protected $jurnalUmumModel; // <--- 2. Deklarasi Properti

    public function __construct()
    {
        $this->asetModel       = new AsetModel();
        $this->pegawaiModel    = new PegawaiModel();
        $this->jurnalUmumModel = new JurnalUmumModel(); // <--- 3. Inisialisasi Model
        helper(['form', 'url']);
    }

    public function index()
    {
        // Auto Kode
        $terakhir = $this->asetModel->orderBy('aset_id', 'DESC')->first();
        if ($terakhir) {
            $angka = intval(substr($terakhir['kode_aset'], 3));
            $kode_baru = 'AST' . sprintf('%03d', $angka + 1);
        } else {
            $kode_baru = 'AST001';
        }

        $data = [
            'title'     => 'Data Aset Tetap',
            'aset'      => $this->asetModel->getAllAsetWithDepreciation(),
            'totals'    => $this->asetModel->getTotals(),
            'pegawai'   => $this->pegawaiModel->where('status', 'Aktif')->findAll(),
            'kode_baru' => $kode_baru
        ];

        return view('aset/index', $data);
    }

    public function save()
    {
        $id = $this->request->getPost('aset_id');

        // Validasi: Nama aset harus unik (kecuali punya diri sendiri saat edit)
        $ruleNama = $id
            ? "required|is_unique[aset.nama_aset,aset_id,$id]"
            : 'required|is_unique[aset.nama_aset]';

        $rules = [
            'nama_aset'         => $ruleNama,
            'merk'              => 'required',
            'kategori'          => 'required',
            'lokasi'            => 'required',
            'pic'               => 'required',
            'tanggal_perolehan' => 'required',
            'harga_perolehan'   => 'required|numeric',
            'masa_manfaat'      => 'required|numeric',
            'nilai_sisa'        => 'required|numeric',
            'foto'              => 'max_size[foto,2048]|is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png]',
        ];

        $messages = [
            'nama_aset' => [
                'is_unique' => 'Gagal! Nama Aset sudah digunakan. Harap gunakan nama yang berbeda.',
                'required'  => 'Nama Aset wajib diisi.'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('error', $this->validator->listErrors());
        }

        // Upload Foto
        $fileFoto = $this->request->getFile('foto');
        $namaFoto = $this->request->getPost('foto_lama') ?: 'default.png';

        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move('img/aset', $namaFoto);
        }

        $data = [
            'kode_aset'         => $this->request->getPost('kode_aset'),
            'nama_aset'         => $this->request->getPost('nama_aset'),
            'merk'              => $this->request->getPost('merk'),
            'kategori'          => $this->request->getPost('kategori'),
            'lokasi'            => $this->request->getPost('lokasi'),
            'pic'               => $this->request->getPost('pic'),
            'tanggal_perolehan' => $this->request->getPost('tanggal_perolehan'),
            'harga_perolehan'   => $this->request->getPost('harga_perolehan'),
            'masa_manfaat'      => $this->request->getPost('masa_manfaat'),
            'nilai_sisa'        => $this->request->getPost('nilai_sisa'),
            'status'            => $this->request->getPost('status'),
            'foto'              => $namaFoto,
            'catatan'           => $this->request->getPost('catatan'),
        ];

        if ($id) {
            // === LOGIKA UPDATE (Tidak Menjurnal Ulang) ===
            $this->asetModel->update($id, $data);
            $msg = 'Data Aset berhasil diperbarui.';
        } else {
            // === LOGIKA INSERT BARU (OTOMATIS JURNAL) ===
            $this->asetModel->insert($data);

            // 1. DEBIT: Aset Tetap (Bertambah)
            $this->jurnalUmumModel->save([
                'id_transaksi' => 'BELI-' . $data['kode_aset'],
                'tanggal'      => $data['tanggal_perolehan'],
                'kode_akun'    => '12000', // Kode Akun Aset Tetap (Pastikan sesuai COA)
                'debit'        => $data['harga_perolehan'],
                'kredit'       => 0,
                'keterangan'   => 'Pembelian Aset: ' . $data['nama_aset']
            ]);

            // 2. KREDIT: Bank/E-Wallet (Berkurang dari Uang Modal)
            // Saya set default ke 11200 (Bank) karena uang modal kamu banyak di sana.
            $this->jurnalUmumModel->save([
                'id_transaksi' => 'BELI-' . $data['kode_aset'],
                'tanggal'      => $data['tanggal_perolehan'],
                'kode_akun'    => '11200', // Kode Akun Bank / Kas Besar
                'debit'        => 0,
                'kredit'       => $data['harga_perolehan'],
                'keterangan'   => 'Pembayaran Tunai Aset: ' . $data['nama_aset']
            ]);

            $msg = 'Data Aset berhasil ditambahkan & Jurnal otomatis tercatat.';
        }

        return redirect()->to('/aset')->with('success', $msg);
    }

    public function delete($id)
    {
        // Cari data dulu buat ambil kodenya
        $aset = $this->asetModel->find($id);

        if ($aset) {
            // Hapus Data Fisik
            $this->asetModel->delete($id);

            return redirect()->to('/aset')->with('success', 'Data Aset berhasil dihapus.');
        }
        return redirect()->to('/aset')->with('error', 'Data tidak ditemukan.');
    }
}
