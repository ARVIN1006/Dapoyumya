<?php

namespace App\Models;

use CodeIgniter\Model;

class PenjualanModel extends Model
{
    protected $table            = 'penjualan';
    protected $primaryKey       = 'penjualan_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;

    // PERBAIKAN: Tambahkan semua field yang mau disimpan
    protected $allowedFields    = [
        'kode_penjualan',
        'pelanggan_id',

        'tanggal_penjualan',
        'total_belanja',      // Subtotal barang
        'total_harga',        // Jika ada kolom ini di DB
        'biaya_ongkir',
        'grand_total',        // Total Akhir

        'metode_bayar',
        'status_pembayaran',
        'status_penjualan',
        'catatan'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function generateKode()
    {
        $terakhir = $this->orderBy('penjualan_id', 'DESC')->first();

        if ($terakhir) {
            $kode = $terakhir['kode_penjualan'];
            $angka = intval(substr($kode, 3)) + 1;
        } else {
            $angka = 1;
        }

        return 'PJ-' . str_pad($angka, 4, '0', STR_PAD_LEFT);
    }
}
