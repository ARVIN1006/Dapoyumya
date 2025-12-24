<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailPembelianModel extends Model
{
    protected $table            = 'detail_pembelian';

    // PERBAIKAN 1: Sesuaikan Primary Key dengan database (detail_pembelian_id)
    protected $primaryKey       = 'detail_pembelian_id';

    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;

    protected $allowedFields    = [
        'pembelian_id',
        'produk_id',        
        'jumlah_pesan',
        'jumlah_diterima',
        'harga',
        'subtotal'
    ];
}
