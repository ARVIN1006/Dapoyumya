<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AkunModel;

class DataAkun extends BaseController
{
    protected $akunModel;

    public function __construct()
    {
        $this->akunModel = new AkunModel();
    }

    public function index()
    {
        // Mengambil data dan mengurutkan berdasarkan kode akun
        $data['semua_akun'] = $this->akunModel->orderBy('kode_akun', 'ASC')->findAll();

        return view('akun/index', $data);
    }

    public function save()
    {
        // Validasi Input (Hapus 'kode_akun' dari validasi karena digenerate sistem)
        if (!$this->validate([
            'header_akun' => 'required',
            'nama_akun'   => 'required'
        ])) {
            return redirect()->to('/akun')->with('error', 'Data tidak lengkap. Pastikan Kategori dan Nama Akun terisi.');
        }

        // Ambil Data dari Form
        $header = $this->request->getPost('header_akun'); // 1, 2, 3, dst
        $nama   = $this->request->getPost('nama_akun');
        $saldo  = $this->request->getPost('saldo_normal');

        // GENERATE KODE AKUN OTOMATIS
        // Logika: Cari kode akun terakhir berdasarkan kategori (header), lalu tambah 1
        $kodeBaru = $this->generateKodeAkun($header);

        // Jika form gagal kirim saldo (kosong), kita tentukan sendiri di sini biar aman
        if (empty($saldo)) {
            // Aset(1), HPP(5), Beban(6) = Debit. Sisanya Kredit.
            if (in_array($header, ['1', '5', '6'])) {
                $saldo = 'Debit';
            } else {
                $saldo = 'Kredit';
            }
        }

        // Data untuk Disimpan
        $data = [
            'kode_akun'    => $kodeBaru,
            'nama_akun'    => $nama,
            'header_akun'  => $header,
            'saldo_normal' => $saldo
        ];

        $this->akunModel->save($data);

        return redirect()->to('/akun')->with('success', 'Data Akun berhasil disimpan dengan Kode: ' . $kodeBaru);
    }

    public function edit($id)
    {
        $data = $this->akunModel->find($id);
        return $this->response->setJSON($data);
    }

    public function update($id)
    {
        // Ambil input
        $header = $this->request->getPost('header_akun'); 
        $saldo  = $this->request->getPost('saldo_normal');

        // Pastikan saldo normal terisi saat update juga
        if (empty($saldo)) {
            if (in_array($header, ['1', '5', '6'])) {
                $saldo = 'Debit';
            } else {
                $saldo = 'Kredit';
            }
        }

        $data = [
            'id'      => $id, 
            'kode_akun'    => $this->request->getPost('kode_akun'),
            'nama_akun'    => $this->request->getPost('nama_akun'),
            'header_akun'  => $header,
            'saldo_normal' => $saldo
        ];

        $this->akunModel->save($data);
        return redirect()->to('/akun')->with('success', 'Data Akun berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->akunModel->delete($id);
        return redirect()->to('/akun')->with('success', 'Data Akun berhasil dihapus.');
    }

    private function generateKodeAkun($header)
    {
        $lastAkun = $this->akunModel->like('kode_akun', $header, 'after')
            ->orderBy('kode_akun', 'DESC')
            ->first();

        if ($lastAkun) {
            // Jika ada, ambil kodenya, ubah jadi angka, tambah 1
            // Contoh: "11100" -> 11100 + 100 = 11200
            $lastKode = intval($lastAkun['kode_akun']);
            $newKode  = $lastKode + 100;
        } else {
            $newKode = intval($header . '001');
        }

        return (string)$newKode;
    }
}
