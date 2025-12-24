<?php

namespace App\Models;

use CodeIgniter\Model;

class PelangganModel extends Model
{
    protected $table            = 'pelanggan';
    protected $primaryKey       = 'pelanggan_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;

    protected $allowedFields    = [
        'kode_pelanggan',
        'nama_pelanggan',
        'tipe_pelanggan',
        'no_hp',
        'alamat'
    ];

    protected $useTimestamps = false;
    protected $validationRules      = [];
    protected $validationMessages   = [];
}
