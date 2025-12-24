<?php

namespace App\Models;

use CodeIgniter\Model;

class PegawaiModel extends Model
{
    protected $table = 'pegawai';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'kode_pegawai', 
        'nama',
        'role',
        'gaji_pokok',
        'status',
        'tgl_gabung',
        'no_telp',
        'alamat',
        'jenis_kelamin',
        'bank',         
        'rekening',     
        'foto'
    ];

    protected $useTimestamps = true;
    protected $useSoftDeletes = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

   
    public function generateKodePegawai()
    {
        $pegawai = $this->select('kode_pegawai')->where('deleted_at', null)->findAll();
        $existingNumbers = [];
        foreach ($pegawai as $p) {
            $number = intval(substr($p['kode_pegawai'], 4));
            $existingNumbers[] = $number;
        }
        $newNumber = 1;
        while (in_array($newNumber, $existingNumbers)) {
            $newNumber++;
        }
        return 'PEG-' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
    }
}
