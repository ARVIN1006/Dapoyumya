<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailPenjualanModel extends Model
{
    protected $table            = 'detail_penjualan';
    protected $primaryKey       = 'detail_penjualan_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;

    protected $allowedFields = [
        'penjualan_id',
        'produk_id',
        'harga_satuan',
        'jumlah',
        'harga_modal',
        'harga_jual', 
        'subtotal'
    ];

    protected $useTimestamps = false;
}
