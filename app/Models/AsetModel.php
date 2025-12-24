<?php

namespace App\Models;

use CodeIgniter\Model;

class AsetModel extends Model
{
    protected $table            = 'aset';
    protected $primaryKey       = 'aset_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;

    protected $allowedFields = [
        'kode_aset',
        'nama_aset',
        'merk',
        'kategori',
        'lokasi',
        'pic',
        'tanggal_perolehan',
        'harga_perolehan',
        'masa_manfaat',
        'nilai_sisa',
        'metode_penyusutan',
        'akumulasi_penyusutan',
        'nilai_buku',
        'status',
        'foto',
        'catatan',
        'created_at',
        'updated_at'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getTotals()
    {
        $builder = $this->builder();
        $builder->selectSum('harga_perolehan');
        $builder->selectSum('nilai_sisa');
        $builder->selectSum('nilai_buku');
        return $builder->get()->getRowArray();
    }

    public function hitungPenyusutan($asetId)
    {
        $aset = $this->find($asetId);
        if (!$aset) return false;

        $harga = (float)$aset['harga_perolehan'];
        $sisa  = (float)$aset['nilai_sisa'];
        $umur  = (int)$aset['masa_manfaat'];
        $tgl   = new \DateTime($aset['tanggal_perolehan']);
        $now   = new \DateTime(date('Y-m-d'));

        if ($umur <= 0) {
            $this->update($asetId, ['akumulasi_penyusutan' => 0, 'nilai_buku' => $harga]);
            return;
        }

        $susutPerBulan = ($harga - $sisa) / ($umur * 12);

        if ($tgl > $now) {
            $bulanBerjalan = 0;
        } else {
            $diff = $tgl->diff($now);
            $bulanBerjalan = ($diff->y * 12) + $diff->m;
        }

        $akumulasi = $susutPerBulan * $bulanBerjalan;
        $maxSusut  = $harga - $sisa;

        if ($akumulasi > $maxSusut) $akumulasi = $maxSusut;

        $nilaiBuku = $harga - $akumulasi;

        $this->update($asetId, [
            'akumulasi_penyusutan' => round($akumulasi, 0),
            'nilai_buku'           => round($nilaiBuku, 0)
        ]);
    }

    public function getAllAsetWithDepreciation()
    {
        $data = $this->findAll();
        foreach ($data as $d) {
            $this->hitungPenyusutan($d['aset_id']);
        }
        return $this->findAll();
    }
}
