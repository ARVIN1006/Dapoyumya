<?php

namespace App\Models;

use CodeIgniter\Model;

class JurnalUmumModel extends Model
{
    protected $table = 'jurnal_umum';
    protected $primaryKey = 'id_jurnal';
    protected $allowedFields = ['id_transaksi', 'tanggal', 'kode_akun', 'debit', 'kredit', 'keterangan'];
    protected $useTimestamps = false;
}
