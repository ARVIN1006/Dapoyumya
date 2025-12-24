<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\JurnalUmumModel;
use App\Models\AkunModel;

class Modal extends BaseController
{
    protected $jurnalModel;
    protected $akunModel;

    public function __construct()
    {
        $this->jurnalModel = new JurnalUmumModel();
        $this->akunModel   = new AkunModel();
    }

    public function index()
    {
        // Ambil riwayat penyetoran modal (Cari jurnal yang akunnya header 3/Ekuitas dan posisinya Kredit)
        // Kita asumsikan user memfilter jurnal berdasarkan keterangan 'Setor Modal'
        $riwayat = $this->jurnalModel
            ->select('jurnal_umum.*, akun.nama_akun')
            ->join('akun', 'akun.kode_akun = jurnal_umum.kode_akun')
            ->like('keterangan', 'Setor Modal') // Filter sederhana
            ->where('kredit >', 0) // Ambil sisi kreditnya saja untuk list
            ->orderBy('tanggal', 'DESC')
            ->findAll();

        $data = [
            'title'   => 'Input Modal Usaha',
            'riwayat' => $riwayat,
            // Ambil daftar akun KAS dan MODAL untuk dropdown
            'akun_kas'   => $this->akunModel->where('nama_akun LIKE', '%Kas%')->orWhere('nama_akun LIKE', '%Bank%')->findAll(),
            'akun_modal' => $this->akunModel->where('header_akun', 3)->findAll() // 3 biasanya Ekuitas/Modal
        ];

        return view('modal/index', $data);
    }

    public function save()
    {
        // Validasi
        if (!$this->validate([
            'tanggal'      => 'required',
            'jumlah'       => 'required',
            'kode_akun_kas' => 'required', // Uang masuk ke mana?
            'kode_akun_modal' => 'required' // Ini modal siapa?
        ])) {
            return redirect()->back()->with('error', 'Data tidak lengkap!');
        }

        $tanggal   = $this->request->getPost('tanggal');
        $jumlah    = str_replace(['Rp', '.', ','], '', $this->request->getPost('jumlah')); // Bersihkan format uang
        $akunKas   = $this->request->getPost('kode_akun_kas');
        $akunModal = $this->request->getPost('kode_akun_modal');
        $catatan   = $this->request->getPost('keterangan') ?: 'Setor Modal Awal/Tambahan';

        // Buat ID Transaksi Unik
        $id_transaksi = 'MDL-' . date('YmdHis');

        // === LOGIKA AKUNTANSI ===

        // 1. DEBIT: KAS BERTAMBAH
        $this->jurnalModel->save([
            'id_transaksi' => $id_transaksi,
            'tanggal'      => $tanggal,
            'kode_akun'    => $akunKas,
            'debit'        => $jumlah,
            'kredit'       => 0,
            'keterangan'   => $catatan
        ]);

        // 2. KREDIT: MODAL BERTAMBAH
        $this->jurnalModel->save([
            'id_transaksi' => $id_transaksi,
            'tanggal'      => $tanggal,
            'kode_akun'    => $akunModal,
            'debit'        => 0,
            'kredit'       => $jumlah,
            'keterangan'   => $catatan
        ]);

        return redirect()->to('/modal')->with('success', 'Modal berhasil ditambahkan. Kas bertambah.');
    }
}
