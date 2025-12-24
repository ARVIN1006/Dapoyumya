<?php

namespace App\Models;

use CodeIgniter\Model;

class PengeluaranModel extends Model
{
    protected $table            = 'pengeluaran';
    protected $primaryKey       = 'pengeluaran_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;

    protected $allowedFields    = [
        'kode_pengeluaran',
        'tanggal',
        'kategori',
        'nama_pengeluaran',
        'deskripsi',
        'jumlah',
        'satuan',
        'durasi',          
        'konversi_satuan', 
        'harga_satuan',
        'total_pengeluaran',
        'jumlah_dibayar',
        'metode_pembayaran',
        'status',
        'bukti_pembayaran'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [];
}
