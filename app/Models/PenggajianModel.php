<?php

namespace App\Models;

use CodeIgniter\Model;

class PenggajianModel extends Model
{
    protected $table = 'penggajian';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'pegawai_id',
        'tanggal_gaji',
        'nominal',
        'bonus',             
        'ke_rekening',
        'status_pembayaran',
        'bukti_transfer',     
        'catatan'
    ];

    protected $useTimestamps = false;
}
