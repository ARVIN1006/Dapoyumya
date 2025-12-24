<?php

namespace App\Models;

use CodeIgniter\Model;

class PembelianModel extends Model
{
    protected $table            = 'pembelian';
    protected $primaryKey       = 'pembelian_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'kode_pembelian',
        'pemasok_id',
        'tanggal_pembelian',
        'total_harga',
        'total_pesanan',
        'total_diterima',
        'metode_pembayaran',
        'status_pembayaran',
        'status_pembelian',
        'keterangan'
    ];

    // Dates
    protected $useTimestamps = true; // Aktifkan jika ada created_at
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    // Fungsi Generate Kode Otomatis
    public function generateKode()
    {
        $terakhir = $this->orderBy('pembelian_id', 'DESC')->first();

        if ($terakhir) {
            // Cek tipe data $terakhir (Array atau Object)
            if (is_array($terakhir)) {
                $kode = $terakhir['kode_pembelian'];
            } else {
                $kode = $terakhir->kode_pembelian;
            }

            // Ambil angka terakhir, misal PB-0001 -> ambil 1
            $angka = intval(substr($kode, 3)) + 1;
        } else {
            $angka = 1;
        }

        return 'PB-' . str_pad($angka, 4, '0', STR_PAD_LEFT);
    }
}
