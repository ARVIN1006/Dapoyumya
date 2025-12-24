<?php

namespace App\Models;

use CodeIgniter\Model;

class PemasokModel extends Model
{
    protected $table            = 'pemasok'; 
    protected $primaryKey       = 'pemasok_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;

    protected $allowedFields    = [
        'kode_pemasok',
        'nama_pemasok',
        'kontak_person',
        'kategori',
        'email',
        'alamat',
        'no_telp', 
        'status',
        'total_pembelian',
        'total_barang', 
    ];

    protected $useTimestamps = false; 

    public function getNextKode($prefix = "PM")
    {
        $query = $this->db->table($this->table)
            ->selectMax('kode_pemasok', 'last_code')
            ->like('kode_pemasok', $prefix, 'after') 
            ->get();

        $row = $query->getRow();

        // Logika penomoran
        if ($row && $row->last_code) {
            $last_num_str = substr($row->last_code, strlen($prefix));
            $last_num = (int) $last_num_str;
            $next_num = $last_num + 1;

            // Format kembali dengan 0 di depannya (padding 3 digit)
            $next_code_num = str_pad($next_num, 3, '0', STR_PAD_LEFT);
        } else {
            // Jika INI DATA PERTAMA (tabel masih kosong)
            $next_code_num = "001";
        }
        return $prefix . $next_code_num;
    }

    public function updateStatusUtang($pemasok_id)
    {
        $db = \Config\Database::connect();

        // Cek apakah ada tagihan 'Belum Lunas' untuk pemasok ini
        $cek = $db->table('pembelian')
            ->where('pemasok_id', $pemasok_id)
            ->where('status_pembayaran', 'Belum Lunas')
            ->countAllResults();

        $status_baru = ($cek > 0) ? 'Belum Lunas' : 'Lunas';

        // Update tabel pemasok
        $this->update($pemasok_id, ['status_utang' => $status_baru]);
    }
}
