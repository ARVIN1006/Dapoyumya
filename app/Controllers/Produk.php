<?php

namespace App\Controllers;

use App\Models\ProdukModel;
use App\Models\SatuanModel;
use App\Models\KategoriModel;
use CodeIgniter\Controller;

class Produk extends Controller
{
    protected $produkModel;
    protected $satuanModel;
    protected $kategoriModel;

    public function __construct()
    {
        $this->produkModel   = new ProdukModel();
        $this->satuanModel   = new SatuanModel();
        $this->kategoriModel = new KategoriModel();
        helper(['form', 'url', 'number']);
    }

    public function index()
    {
        $data = [
            'title'      => 'Data Produk',
            'validation' => \Config\Services::validation(),
            'produk'     => $this->produkModel->getProdukWithKategori(),
            'kategori'   => $this->kategoriModel->findAll(),
            'satuan'     => $this->satuanModel->findAll()
        ];
        return view('produk/index', $data);
    }

    // GENERATE KODE (LOGIKA GAP FILLING / MENGISI CELAH KOSONG)
    private function generateKode($jenis)
    {
        $prefix = 'PROT';
        if ($jenis == 'Frozen') $prefix = 'PRFR';
        elseif ($jenis == 'Goreng') $prefix = 'PRGR';
        elseif ($jenis == 'Kukus') $prefix = 'PRKS';
        elseif ($jenis == 'Saos') $prefix = 'PRSS';
        elseif ($jenis == 'Lainnya') $prefix = 'PROT';

        // 1. Ambil semua kode produk yang prefix-nya sama
        $semuaProduk = $this->produkModel
            ->like('kode_produk', $prefix, 'after')
            ->select('kode_produk')
            ->orderBy('kode_produk', 'ASC')
            ->findAll();

        // 2. Ekstrak nomor urut yang sudah ada ke dalam array
        $nomorAda = [];
        foreach ($semuaProduk as $p) {
            // Ambil angka dibelakang prefix (misal PRFR001 -> ambil 1)
            $nomorAda[] = intval(substr($p['kode_produk'], 4));
        }

        // 3. Cari nomor terkecil yang kosong (mulai dari 1)
        $nomorBaru = 1;
        while (in_array($nomorBaru, $nomorAda)) {
            $nomorBaru++;
        }

        // 4. Format menjadi 3 digit (001, 002, dst)
        return $prefix . sprintf('%03d', $nomorBaru);
    }

    public function save()
    {
        // 1. VALIDASI DINAMIS (STOK)
        $sistem = $this->request->getPost('sistem');
        $ruleStok = ($sistem == 'Ready') ? 'required|integer' : 'permit_empty'; // Kalau PO, stok tidak wajib

        $rules = [
            'nama_produk'   => 'required|max_length[100]',
            'kategori_id'   => 'required',
            'jenis'         => 'required',
            'harga'         => 'required',
            'hpp_per_unit'  => 'required',
            'stok'          => $ruleStok,
            'isi_per_pack'  => 'required|integer',
            'satuan_produk' => 'required',
            'foto_produk'   => 'max_size[foto_produk,2048]|is_image[foto_produk]|mime_in[foto_produk,image/jpg,image/jpeg,image/png]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/produk')->withInput()->with('validation_errors', $this->validator->getErrors());
        }

        // 2. CEK DUPLIKAT
        $cek = $this->produkModel->where('nama_produk', $this->request->getPost('nama_produk'))
            ->where('kategori_id', $this->request->getPost('kategori_id'))
            ->where('jenis', $this->request->getPost('jenis'))
            ->first();
        if ($cek) {
            session()->setFlashdata('validation_errors', ["Produk tersebut sudah ada!"]);
            return redirect()->to('/produk')->withInput();
        }

        // 3. PROSES
        $fileFoto = $this->request->getFile('foto_produk');
        $namaFoto = ($fileFoto->getError() == 4) ? 'default.png' : $fileFoto->getRandomName();
        if ($namaFoto != 'default.png') $fileFoto->move('img/produk', $namaFoto);

        $harga_bersih = str_replace(['Rp', '.', ','], '', $this->request->getPost('harga'));
        $hpp_bersih   = str_replace(['Rp', '.', ','], '', $this->request->getPost('hpp_per_unit'));

        // Generate kode dengan mengisi nomor yang kosong
        $kodeOtomatis = $this->generateKode($this->request->getPost('jenis'));

        // Jika PO dan stok kosong, set 0
        $stokInput = $this->request->getPost('stok');
        $stokFinal = ($stokInput === '' || $stokInput === null) ? 0 : $stokInput;

        $this->produkModel->save([
            'kode_produk'   => $kodeOtomatis,
            'kategori_id'   => $this->request->getPost('kategori_id'),
            'nama_produk'   => $this->request->getPost('nama_produk'),
            'jenis'         => $this->request->getPost('jenis'),
            'harga'         => $harga_bersih,
            'hpp_per_unit'  => $hpp_bersih,
            'stok'          => $stokFinal,
            'isi_per_pack'  => $this->request->getPost('isi_per_pack'),
            'status'        => $this->request->getPost('status'),
            'sistem'        => $this->request->getPost('sistem'),
            'catatan'       => $this->request->getPost('catatan'),
            'deskripsi'     => $this->request->getPost('deskripsi'),
            'foto_produk'   => $namaFoto,
            'satuan_produk' => $this->request->getPost('satuan_produk')
        ]);

        session()->setFlashdata('success', "Produk berhasil ditambahkan.");
        return redirect()->to('/produk');
    }

    public function update($id)
    {
        $produkLama = $this->produkModel->find($id);
        if (!$produkLama) return redirect()->to('/produk');

        // 1. VALIDASI DINAMIS
        $sistem = $this->request->getPost('sistem');
        $ruleStok = ($sistem == 'Ready') ? 'required|integer' : 'permit_empty';

        if (!$this->validate([
            'nama_produk'   => 'required',
            'kategori_id'   => 'required',
            'jenis'         => 'required',
            'stok'          => $ruleStok,
        ])) {
            return redirect()->to('/produk')->withInput()->with('validation_errors', $this->validator->getErrors());
        }

        // 2. LOGIKA FOTO
        $fileFoto = $this->request->getFile('foto_produk');
        if ($fileFoto->getError() == 4) {
            $namaFotoBaru = $produkLama['foto_produk'];
        } else {
            $namaFotoBaru = $fileFoto->getRandomName();
            $fileFoto->move('img/produk', $namaFotoBaru);
            if ($produkLama['foto_produk'] != 'default.png' && file_exists('img/produk/' . $produkLama['foto_produk'])) {
                unlink('img/produk/' . $produkLama['foto_produk']);
            }
        }

        // 3. REGENERATE KODE JIKA JENIS BERUBAH
        $jenisBaru = $this->request->getPost('jenis');
        $kodeFinal = ($jenisBaru != $produkLama['jenis']) ? $this->generateKode($jenisBaru) : $produkLama['kode_produk'];

        $harga_bersih = str_replace(['Rp', '.', ','], '', $this->request->getPost('harga'));
        $hpp_bersih   = str_replace(['Rp', '.', ','], '', $this->request->getPost('hpp_per_unit'));

        $stokInput = $this->request->getPost('stok');
        $stokFinal = ($stokInput === '' || $stokInput === null) ? 0 : $stokInput;

        $this->produkModel->update($id, [
            'kode_produk'   => $kodeFinal,
            'kategori_id'   => $this->request->getPost('kategori_id'),
            'nama_produk'   => $this->request->getPost('nama_produk'),
            'jenis'         => $jenisBaru,
            'harga'         => $harga_bersih,
            'hpp_per_unit'  => $hpp_bersih,
            'stok'          => $stokFinal,
            'isi_per_pack'  => $this->request->getPost('isi_per_pack'),
            'status'        => $this->request->getPost('status'),
            'sistem'        => $this->request->getPost('sistem'),
            'catatan'       => $this->request->getPost('catatan'),
            'deskripsi'     => $this->request->getPost('deskripsi'),
            'foto_produk'   => $namaFotoBaru,
            'satuan_produk' => $this->request->getPost('satuan_produk')
        ]);

        session()->setFlashdata('success', 'Data produk berhasil diperbarui.');
        return redirect()->to('/produk');
    }

    public function delete($id)
    {
        $produk = $this->produkModel->find($id);
        if ($produk) {
            // 1. Hapus Foto Fisik
            if ($produk['foto_produk'] != 'default.png' && file_exists('img/produk/' . $produk['foto_produk'])) {
                unlink('img/produk/' . $produk['foto_produk']);
            }

            // 2. HAPUS DATA DARI DATABASE (PERBAIKAN UTAMA DI SINI)
            $this->produkModel->delete($id);

            session()->setFlashdata('success', 'Data berhasil dihapus secara permanen.');
        } else {
            session()->setFlashdata('error', 'Data tidak ditemukan.');
        }

        return redirect()->to('/produk');
    }
}
