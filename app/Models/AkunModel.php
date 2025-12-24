<?php

namespace App\Models;


use CodeIgniter\Model; 

class AkunModel extends Model 
{
    protected $table            = 'akun';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array'; 
    protected $useAutoIncrement = true;
    protected $protectFields    = true;

    protected $allowedFields    = [
        'kode_akun',
        'nama_akun',
        'header_akun',
        'saldo_normal'
    ];

    protected $useTimestamps = false;
}
