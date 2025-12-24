<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Pelanggan extends BaseController
{
    protected $apiUrl = "https://localhost:7244/api/pelanggan";

    public function __construct()
    {
        helper(['form', 'url', 'number']);
    }

    // =================================================================
    // 1. HALAMAN UTAMA (LIST DATA & FORM TAMBAH)
    // =================================================================
    public function index()
    {
        // Siapkan Client HTTP (CURL)
        // 'verify' => false agar mau connect ke Localhost HTTPS
        $client = \Config\Services::curlrequest(['verify' => false]);

        $pelangganData = [];
        $kode_baru = 'CUST001'; // Default value jika API mati

        try {
            // A. Request ke API untuk ambil Data Pelanggan (GET)
            $response = $client->get($this->apiUrl);
            $pelangganData = json_decode($response->getBody(), true);

            // B. Request ke API untuk generate Kode Baru (GET /next-code)
            $responseCode = $client->get($this->apiUrl . '/next-code');
            $codeData = json_decode($responseCode->getBody(), true);

            if (isset($codeData['code'])) {
                $kode_baru = $codeData['code'];
            }
        } catch (\Exception $e) {
            // Jika Microservice mati, jangan biarkan web error total.
            // Tampilkan pesan error tapi halaman tetap loading.
            session()->setFlashdata('error', 'Gagal koneksi ke Microservice Pelanggan (Port 7063). Pastikan Visual Studio Running.');
        }

        $data = [
            'title'       => 'Master Data Pelanggan (Microservice)',
            'pelanggan'   => $pelangganData, // Data ini sudah ada status "Upgrade Tersedia" dari API
            'kode_baru'   => $kode_baru,     // Kode otomatis dari API
            'validation'  => \Config\Services::validation()
        ];

        return view('Pelanggan/index', $data);
    }

    // =================================================================
    // 2. SIMPAN DATA BARU (POST)
    // =================================================================
    public function save()
    {
        // Validasi input di sisi CI4 dulu biar cepat
        if (!$this->validate([
            'nama_pelanggan' => 'required',
            'tipe_pelanggan' => 'required',
            'no_hp'          => 'required',
            'alamat'         => 'required',
        ])) {
            return redirect()->to('/pelanggan')->withInput()->with('error', 'Data tidak lengkap.');
        }

        // Siapkan data JSON untuk dikirim ke API
        $postData = [
            // Kode Pelanggan diambil dari input view (readonly) atau bisa kosong (nanti API generate ulang)
            'kode_pelanggan' => $this->request->getPost('kode_pelanggan'),
            'nama_pelanggan' => $this->request->getPost('nama_pelanggan'),
            'tipe_pelanggan' => $this->request->getPost('tipe_pelanggan'),
            'no_hp'          => $this->request->getPost('no_hp'),
            'alamat'         => $this->request->getPost('alamat'),
            'status'         => $this->request->getPost('status') ?? 'Aktif'
        ];

        try {
            $client = \Config\Services::curlrequest(['verify' => false]);

            // Kirim POST Request
            $response = $client->post($this->apiUrl, [
                'json' => $postData
            ]);

            if ($response->getStatusCode() == 200) {
                return redirect()->to('/pelanggan')->with('success', 'Data berhasil disimpan ke Microservice.');
            } else {
                return redirect()->to('/pelanggan')->with('error', 'Gagal menyimpan data.');
            }
        } catch (\Exception $e) {
            return redirect()->to('/pelanggan')->with('error', 'Error API: ' . $e->getMessage());
        }
    }

    // =================================================================
    // 3. UPDATE DATA (PUT)
    // =================================================================
    public function update($id)
    {
        // Validasi
        if (!$this->validate([
            'nama_pelanggan' => 'required',
            'tipe_pelanggan' => 'required',
            'no_hp'          => 'required',
            'alamat'         => 'required',
        ])) {
            return redirect()->to('/pelanggan')->withInput()->with('error', 'Data tidak lengkap.');
        }

        $postData = [
            'pelanggan_id'   => (int)$id, // Casting ke int
            'nama_pelanggan' => $this->request->getPost('nama_pelanggan'),
            'tipe_pelanggan' => $this->request->getPost('tipe_pelanggan'),
            'no_hp'          => $this->request->getPost('no_hp'),
            'alamat'         => $this->request->getPost('alamat'),
            'status'         => $this->request->getPost('status')
        ];

        try {
            $client = \Config\Services::curlrequest(['verify' => false]);

            // Kirim PUT Request ke URL/ID
            $response = $client->put($this->apiUrl . '/' . $id, [
                'json' => $postData
            ]);

            return redirect()->to('/pelanggan')->with('success', 'Data berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->to('/pelanggan')->with('error', 'Gagal update: ' . $e->getMessage());
        }
    }

    // =================================================================
    // 4. HAPUS DATA (DELETE)
    // =================================================================
    public function delete($id)
    {
        try {
            $client = \Config\Services::curlrequest(['verify' => false]);

            // Kirim DELETE Request
            $response = $client->delete($this->apiUrl . '/' . $id);

            if ($response->getStatusCode() == 200) {
                return redirect()->to('/pelanggan')->with('success', 'Data berhasil dihapus.');
            } else {
                return redirect()->to('/pelanggan')->with('error', 'Gagal menghapus. Data mungkin sedang digunakan.');
            }
        } catch (\Exception $e) {
            return redirect()->to('/pelanggan')->with('error', 'Error API: ' . $e->getMessage());
        }
    }
}
