<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdukModel extends Model
{
    protected $table            = 'produk';
    protected $primaryKey       = 'produk_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields    = [
        'kode_produk',
        'kategori_id',
        'nama_produk',
        'jenis',
        'harga',
        'harga_beli',
        'hpp_per_unit',
        'stok',
        'status',
        'sistem',
        'isi_per_pack',
        'catatan',
        'deskripsi',
        'foto_produk',
        'satuan_produk'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $useSoftDeletes = false;
    protected $deletedField   = 'deleted_at';

    public function getProdukWithKategori()
    {
        return $this->select('produk.*, kategori.nama_kategori, satuan.nama_satuan')
            ->join('kategori', 'kategori.kategori_id = produk.kategori_id', 'left')
            ->join('satuan', 'satuan.satuan_id = produk.satuan_produk', 'left')
            ->orderBy('produk_id', 'ASC')
            ->findAll();
    }

    public function getStokMenipis()
    {
        // Mencari stok <= 5, TETAPI statusnya BUKAN 'PO' dan status produk harus 'Aktif'
        return $this->select('nama_produk, stok')
            ->where('stok <=', 5)
            ->where('sistem !=', 'PO')
            ->where('status', 'Aktif')
            ->orderBy('stok', 'ASC')
            ->findAll();
    }

    // BAGIAN BAWAH YANG DUPLIKAT SUDAH SAYA HAPUS
}
