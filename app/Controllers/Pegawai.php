<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PegawaiModel;
use App\Models\PenggajianModel;
use App\Models\JurnalUmumModel; // Pastikan Model ini dipanggil

class Pegawai extends BaseController
{
    protected $pegawaiModel;
    protected $penggajianModel;
    protected $jurnalUmumModel;

    public function __construct()
    {
        $this->pegawaiModel = new PegawaiModel();
        $this->penggajianModel = new PenggajianModel();
        $this->jurnalUmumModel = new JurnalUmumModel();
    }

    public function index()
    {
        // Ambil data pegawai
        $data['pegawaiData'] = $this->pegawaiModel->findAll();

        // Ambil SEMUA riwayat gaji untuk ditampilkan di popup detail
        $data['riwayatGaji'] = $this->penggajianModel->orderBy('tanggal_gaji', 'DESC')->findAll();

        return view('pegawai/index', $data);
    }

    public function save()
    {
        if (strtolower($this->request->getMethod()) !== 'post') {
            return redirect()->to(base_url('pegawai'));
        }

        $nama = $this->request->getPost('nama');
        $role = $this->request->getPost('role');
        $no_telp = $this->request->getPost('no_telp');

        // CEK DUPLIKAT NAMA & ROLE
        $cekNama = $this->pegawaiModel->where('nama', $nama)->where('role', $role)->first();
        if ($cekNama) {
            session()->setFlashdata('validation_errors', ["Pegawai '$nama' dengan jabatan '$role' sudah ada!"]);
            return redirect()->to(base_url('pegawai'))->withInput();
        }

        // CEK DUPLIKAT NO TELP (Jika diisi)
        if (!empty($no_telp)) {
            $cekTelp = $this->pegawaiModel->where('no_telp', $no_telp)->first();
            if ($cekTelp) {
                session()->setFlashdata('validation_errors', ["Nomor Telepon '$no_telp' sudah digunakan oleh pegawai lain!"]);
                return redirect()->to(base_url('pegawai'))->withInput();
            }
        }

        $kodeBaru = $this->pegawaiModel->generateKodePegawai();

        $data = [
            'kode_pegawai'  => $kodeBaru,
            'nama'          => $nama,
            'role'          => $role,
            'gaji_pokok'    => $this->request->getPost('gaji_pokok'),
            'no_telp'       => $no_telp,
            'alamat'        => $this->request->getPost('alamat'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'bank'          => $this->request->getPost('bank'),
            'rekening'      => $this->request->getPost('rekening'),
            'tgl_gabung'    => date('Y-m-d'),
            'status'        => 'Aktif',
        ];

        if ($this->pegawaiModel->insert($data)) {
            session()->setFlashdata('success', 'Data pegawai berhasil ditambahkan! Kode: ' . $kodeBaru);
        } else {
            session()->setFlashdata('validation_errors', $this->pegawaiModel->errors());
        }

        return redirect()->to(base_url('pegawai'));
    }

    public function update($id = null)
    {
        if (!$id) return redirect()->to(base_url('pegawai'));

        if (strtolower($this->request->getMethod()) === 'post') {
            $no_telp = $this->request->getPost('no_telp');

            // Cek No Telp Kembar (Kecuali punya sendiri)
            if (!empty($no_telp)) {
                $cekTelp = $this->pegawaiModel->where('no_telp', $no_telp)->where('id !=', $id)->first();
                if ($cekTelp) {
                    session()->setFlashdata('validation_errors', ["Nomor Telepon '$no_telp' sudah dipakai pegawai lain."]);
                    return redirect()->to(base_url('pegawai'));
                }
            }

            $dataUpdate = [
                'nama'          => $this->request->getPost('nama'),
                'role'          => $this->request->getPost('role'),
                'gaji_pokok'    => $this->request->getPost('gaji_pokok'),
                'no_telp'       => $no_telp,
                'alamat'        => $this->request->getPost('alamat'),
                'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
                'bank'          => $this->request->getPost('bank'),
                'rekening'      => $this->request->getPost('rekening'),
                'status'        => $this->request->getPost('status'),
            ];

            if ($this->pegawaiModel->update($id, $dataUpdate)) {
                session()->setFlashdata('success', 'Data pegawai berhasil diperbarui!');
            } else {
                session()->setFlashdata('validation_errors', $this->pegawaiModel->errors());
            }
        }

        return redirect()->to(base_url('pegawai'));
    }

    // --- SAVE GAJI (DIPERBAIKI UNTUK MASUK JURNAL) ---
    public function saveGaji()
    {
        if (strtolower($this->request->getMethod()) !== 'post') {
            return redirect()->to(base_url('pegawai'));
        }

        // 1. Handle File Upload (Bukti Transfer)
        $fileBukti = $this->request->getFile('bukti_transfer');
        $namaFile = null;

        if ($fileBukti && $fileBukti->isValid() && !$fileBukti->hasMoved()) {
            $namaFile = $fileBukti->getRandomName();
            $fileBukti->move('uploads/bukti_gaji', $namaFile);
        }

        // 2. Siapkan Data Input
        $pegawaiId   = $this->request->getPost('pegawai_id');
        $tanggalGaji = $this->request->getPost('tanggal_gaji');
        $nominal     = $this->request->getPost('nominal');
        $bonus       = $this->request->getPost('bonus') ?: 0;
        $statusBayar = $this->request->getPost('status_pembayaran');

        // Hitung total uang keluar
        $totalGaji   = $nominal + $bonus;

        // Ambil nama pegawai untuk Keterangan Jurnal
        $pegawai     = $this->pegawaiModel->find($pegawaiId);
        $namaPegawai = $pegawai['nama'] ?? 'Pegawai';

        $dataGaji = [
            'pegawai_id'        => $pegawaiId,
            'tanggal_gaji'      => $tanggalGaji,
            'nominal'           => $nominal,
            'bonus'             => $bonus,
            'ke_rekening'       => $this->request->getPost('ke_rekening'),
            'status_pembayaran' => $statusBayar,
            'catatan'           => $this->request->getPost('catatan'),
            'bukti_transfer'    => $namaFile
        ];

        // 3. Simpan ke Database HR (Tabel Penggajian)
        if ($this->penggajianModel->insert($dataGaji)) {

            // --- LOGIKA JURNAL OTOMATIS ---
            // Hanya catat ke akuntansi jika uang benar-benar keluar (Lunas)
            if ($statusBayar == 'Lunas') {

                $idGajiBaru = $this->penggajianModel->getInsertID();
                $idTransaksi = 'GAJI-' . date('ymd') . '-' . $idGajiBaru;

    
                $this->jurnalUmumModel->insert([
                    'id_transaksi' => $idTransaksi,
                    'tanggal'      => $tanggalGaji,
                    'kode_akun'    => '61000', 
                    'debit'        => $totalGaji,
                    'kredit'       => 0,
                    'keterangan'   => "Beban Gaji: $namaPegawai"
                ]);


                $this->jurnalUmumModel->insert([
                    'id_transaksi' => $idTransaksi,
                    'tanggal'      => $tanggalGaji,
                    'kode_akun'    => '11200', // <--- PERIKSA DB: Akun Kas/Bank
                    'debit'        => 0,
                    'kredit'       => $totalGaji,
                    'keterangan'   => "Pembayaran Gaji: $namaPegawai"
                ]);
            }

            session()->setFlashdata('success', 'Data penggajian berhasil disimpan & dijurnal!');
        } else {
            session()->setFlashdata('validation_errors', ['Gagal Database: ' . json_encode($this->penggajianModel->errors())]);
        }

        return redirect()->to(base_url('pegawai'));
    }

    public function delete($id = null)
    {
        if ($id) {
            $pegawaiLama = $this->pegawaiModel->find($id);

            if ($pegawaiLama) {
                $kodeSampah = $pegawaiLama['kode_pegawai'] . '-deleted-' . time();
                $this->pegawaiModel->update($id, [
                    'kode_pegawai' => $kodeSampah
                ]);
                $this->pegawaiModel->delete($id);

                session()->setFlashdata('success', 'Data berhasil dihapus. Kode ' . $pegawaiLama['kode_pegawai'] . ' kini tersedia kembali.');
            }
        }
        return redirect()->to(base_url('pegawai'));
    }
}
