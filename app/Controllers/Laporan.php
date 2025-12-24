<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PemasokModel;
use App\Models\PembelianModel;
use App\Models\JurnalUmumModel;
use App\Models\LaporanKeuanganModel;
use App\Models\AkunModel;

class Laporan extends BaseController
{
    protected $pemasokModel;
    protected $pembelianModel;
    protected $jurnalUmumModel;
    protected $laporanKeuanganModel;
    protected $akunModel;
    protected $db;

    public function __construct()
    {
        $this->pemasokModel         = new PemasokModel();
        $this->pembelianModel       = new PembelianModel();
        $this->jurnalUmumModel      = new JurnalUmumModel();
        $this->laporanKeuanganModel = new LaporanKeuanganModel();
        $this->akunModel            = new AkunModel();
        $this->db                   = \Config\Database::connect();
    }

    public function index()
    {
        return $this->index_pembelian();
    }

    // --- HELPER FILTER TANGGAL ---
    private function _getDatesFromRange($range, $inputStart, $inputEnd)
    {
        $startDate = $inputStart;
        $endDate   = $inputEnd;

        if (empty($startDate)) $startDate = date('Y-m-01');
        if (empty($endDate))   $endDate   = date('Y-m-d');

        if ($range == '3bulan') {
            $endDate   = date('Y-m-d');
            $startDate = date('Y-m-d', strtotime('-3 months'));
        } elseif ($range == '6bulan') {
            $endDate   = date('Y-m-d');
            $startDate = date('Y-m-d', strtotime('-6 months'));
        } elseif ($range == '1tahun') {
            $startDate = date('Y-01-01');
            $endDate   = date('Y-12-31');
        } elseif ($range == '12bulan') {
            $endDate   = date('Y-m-d');
            $startDate = date('Y-m-d', strtotime('-12 months'));
        }

        return ['start' => $startDate, 'end' => $endDate];
    }

    // ==========================================================
    // 1. LAPORAN PEMBELIAN
    // ==========================================================
    public function index_pembelian()
    {
        $queryResult = $this->db->table('pembelian')
            ->select('YEAR(tanggal_pembelian) as tahun')
            ->distinct()
            ->orderBy('tahun', 'DESC')
            ->get()->getResultArray();

        $data_tahun = array_column($queryResult, 'tahun');
        if (empty($data_tahun)) $data_tahun = [date('Y')];

        $data = [
            'title'      => 'Laporan Pembelian',
            'data_tahun' => $data_tahun
        ];
        return view('laporan/index_pembelian', $data);
    }

    public function cetak_pembelian()
    {
        $periode       = $this->request->getGet('periode');
        $jenis_laporan = $this->request->getGet('jenis_laporan');

        // Default Filter
        $tgl_awal  = date('Y-m-d');
        $tgl_akhir = date('Y-m-d');
        $label_periode = "Hari Ini (" . date('d M Y') . ")";

        // --- LOGIKA FILTER TANGGAL (TETAP SAMA) ---
        switch ($periode) {
            case 'hari_ini':
                $tgl_awal  = date('Y-m-d');
                $tgl_akhir = date('Y-m-d');
                $label_periode = "Hari Ini (" . date('d M Y') . ")";
                break;
            case 'minggu_ini':
                $tgl_awal  = date('Y-m-d', strtotime('monday this week'));
                $tgl_akhir = date('Y-m-d', strtotime('sunday this week'));
                $label_periode = "Minggu Ini (" . date('d/m/Y', strtotime($tgl_awal)) . " - " . date('d/m/Y', strtotime($tgl_akhir)) . ")";
                break;
            case 'bulan':
                $bulan = $this->request->getGet('filter_bulan') ?: date('m');
                $tahun = $this->request->getGet('filter_tahun');
                if (is_array($tahun)) $tahun = end($tahun);
                if (empty($tahun)) $tahun = date('Y');

                $tgl_awal  = "$tahun-$bulan-01";
                $tgl_akhir = date('Y-m-t', strtotime($tgl_awal));
                $nama_bulan = date('F', mktime(0, 0, 0, $bulan, 10));
                $label_periode = "Bulan $nama_bulan $tahun";
                break;
            case 'tahun':
                $tahun = $this->request->getGet('filter_tahun');
                if (is_array($tahun)) $tahun = end($tahun);
                if (empty($tahun)) $tahun = date('Y');

                $tgl_awal  = "$tahun-01-01";
                $tgl_akhir = "$tahun-12-31";
                $label_periode = "Tahun $tahun";
                break;
            case 'custom':
                $tgl_awal  = $this->request->getGet('tanggal_mulai') ?: date('Y-m-d');
                $tgl_akhir = $this->request->getGet('tanggal_selesai') ?: date('Y-m-d');
                $label_periode = "Periode " . date('d/m/Y', strtotime($tgl_awal)) . " s/d " . date('d/m/Y', strtotime($tgl_akhir));
                break;
        }

        $data = [
            'title'         => 'Cetak Laporan Pembelian',
            'jenis_laporan' => $jenis_laporan,
            'label_periode' => $label_periode,
            'pemasok'       => [],
            'pembelian'     => []
        ];

        if ($jenis_laporan == 'full' || $jenis_laporan == 'pemasok') {
            // Join ke tabel pembelian dan SUM total_harga agar nilainya tidak 0
            $data['pemasok'] = $this->pemasokModel
                ->select('pemasok.*, COALESCE(SUM(pembelian.total_harga), 0) as total_pembelian')
                ->join('pembelian', 'pembelian.pemasok_id = pemasok.pemasok_id', 'left')
                ->groupBy('pemasok.pemasok_id')
                ->findAll();
        }

        // --- AMBIL DATA TRANSAKSI PEMBELIAN ---
        if ($jenis_laporan == 'full' || $jenis_laporan == 'pembelian') {
            $data['pembelian'] = $this->pembelianModel
                ->select('pembelian.*, pemasok.nama_pemasok, pemasok.kode_pemasok')
                ->join('pemasok', 'pemasok.pemasok_id = pembelian.pemasok_id', 'left')
                ->where('tanggal_pembelian >=', $tgl_awal)
                ->where('tanggal_pembelian <=', $tgl_akhir)
                ->orderBy('tanggal_pembelian', 'DESC')
                ->findAll();
        }

        return view('Cetak/cetak_pembelian', $data);
    }

    // ==========================================================
    // 2. JURNAL UMUM
    // ==========================================================
    public function jurnalUmum()
    {
        $queryYears = $this->db->table('jurnal_umum')
            ->select('YEAR(tanggal) as tahun')
            ->distinct()
            ->orderBy('tahun', 'DESC')
            ->get()->getResultArray();

        $data_tahun = array_column($queryYears, 'tahun');
        if (empty($data_tahun)) $data_tahun = [date('Y')];

        $range        = $this->request->getGet('range');
        $filter_bulan = $this->request->getGet('filter_bulan');
        $filter_tahun = $this->request->getGet('filter_tahun');
        $periode      = $this->request->getGet('periode');
        $manual_start = $this->request->getGet('tanggal_mulai');
        $manual_end   = $this->request->getGet('tanggal_selesai');
        $ringkas      = $this->request->getGet('ringkas');

        $tgl_awal  = date('Y-m-01');
        $tgl_akhir = date('Y-m-t');

        if (!empty($range)) {
            $dates = $this->_getDatesFromRange($range, null, null);
            $tgl_awal = $dates['start'];
            $tgl_akhir = $dates['end'];
        } elseif ($periode == 'hari_ini') {
            $tgl_awal  = date('Y-m-d');
            $tgl_akhir = date('Y-m-d');
        } elseif ($periode == 'minggu_ini') {
            $tgl_awal  = date('Y-m-d', strtotime('monday this week'));
            $tgl_akhir = date('Y-m-d', strtotime('sunday this week'));
        } elseif (!empty($manual_start)) {
            $tgl_awal  = $manual_start;
            $tgl_akhir = !empty($manual_end) ? $manual_end : date('Y-m-d');
        } elseif (!empty($filter_bulan) && !empty($filter_tahun)) {
            $tgl_awal  = "$filter_tahun-$filter_bulan-01";
            $tgl_akhir = date('Y-m-t', strtotime($tgl_awal));
        }

        $builder = $this->jurnalUmumModel
            ->select('jurnal_umum.*, akun.nama_akun, akun.kode_akun, akun.header_akun')
            ->join('akun', 'akun.kode_akun = jurnal_umum.kode_akun', 'left')
            ->where('tanggal >=', $tgl_awal)
            ->where('tanggal <=', $tgl_akhir);

        if ($ringkas == '1') {
            $builder->selectSum('debit');
            $builder->selectSum('kredit');
            $builder->groupBy('id_transaksi');
        }

        $jurnalData = $builder->orderBy('tanggal', 'ASC')->orderBy('id_jurnal', 'ASC')->findAll();

        $data = [
            'title'           => 'Laporan Jurnal Umum',
            'jurnal'          => $jurnalData,
            'data_tahun'      => $data_tahun,
            'tanggal_mulai'   => $tgl_awal,
            'tanggal_selesai' => $tgl_akhir,
            'filter_bulan'    => $filter_bulan,
            'filter_tahun'    => $filter_tahun,
            'periode'         => $periode,
            'range'           => $range,
            'ringkas'         => $ringkas
        ];

        return view('laporan/jurnalUmum', $data);
    }

    public function cetakJurnalExcel()
    {
        return $this->_cetakJurnal(true);
    }
    public function cetakJurnalPdf()
    {
        return $this->_cetakJurnal(false);
    }

    private function _cetakJurnal($isExcel)
    {
        $range        = $this->request->getGet('range');
        $manual_start = $this->request->getGet('tanggal_mulai');
        $manual_end   = $this->request->getGet('tanggal_selesai');
        $ringkas      = $this->request->getGet('ringkas');

        if (!empty($range)) {
            $dates = $this->_getDatesFromRange($range, null, null);
            $tgl_awal = $dates['start'];
            $tgl_akhir = $dates['end'];
        } else {
            $tgl_awal = $manual_start ?? date('Y-m-01');
            $tgl_akhir = $manual_end ?? date('Y-m-t');
        }

        $builder = $this->jurnalUmumModel
            ->select('jurnal_umum.*, akun.nama_akun, akun.kode_akun, akun.header_akun')
            ->join('akun', 'akun.kode_akun = jurnal_umum.kode_akun', 'left')
            ->where('tanggal >=', $tgl_awal)
            ->where('tanggal <=', $tgl_akhir);

        if ($ringkas == '1') {
            $builder->selectSum('debit');
            $builder->selectSum('kredit');
            $builder->groupBy('id_transaksi');
        }

        $jurnalData = $builder->orderBy('tanggal', 'ASC')->findAll();

        $data = [
            'title' => 'Cetak Jurnal Umum',
            'jurnal' => $jurnalData,
            'tanggal_mulai' => $tgl_awal,
            'tanggal_selesai' => $tgl_akhir,
            'is_excel' => $isExcel
        ];

        if ($isExcel) {
            $filename = "JurnalUmum_" . date('dmy', strtotime($tgl_awal)) . ".xls";
            header("Content-Type: application/vnd.ms-excel");
            header("Content-Disposition: attachment; filename=\"$filename\"");
        }

        return view('Cetak/jurnal_cetak', $data);
    }

    // ==========================================================
    // 3. BUKU BESAR
    // ==========================================================
    public function bukuBesar()
    {
        $data_akun  = $this->akunModel->orderBy('kode_akun', 'ASC')->findAll();
        $kode_akun  = $this->request->getGet('kode_akun');
        $range      = $this->request->getGet('range');
        $startInput = $this->request->getGet('tanggal_mulai');
        $endInput   = $this->request->getGet('tanggal_selesai');

        $dates = $this->_getDatesFromRange($range, $startInput, $endInput);
        $tanggal_mulai   = $dates['start'];
        $tanggal_selesai = $dates['end'];

        $jurnal = [];
        $akun_terpilih = null;
        $saldo_awal = 0;

        if ($kode_akun) {
            $akun_terpilih = $this->akunModel->where('kode_akun', $kode_akun)->first();
            $saldoQuery = $this->db->table('jurnal_umum')
                ->select('SUM(debit) as d, SUM(kredit) as k')
                ->where('kode_akun', $kode_akun)
                ->where('tanggal <', $tanggal_mulai)
                ->get()->getRowArray();

            if ($saldoQuery && $akun_terpilih) {
                $d = $saldoQuery['d'] ?? 0;
                $k = $saldoQuery['k'] ?? 0;
                $header_akun = $akun_terpilih['header_akun'] ?? '1';

                if (in_array($header_akun, ['1', '5', '6'])) {
                    $saldo_awal = $d - $k;
                } else {
                    $saldo_awal = $k - $d;
                }
            }

            $jurnal = $this->jurnalUmumModel
                ->select('jurnal_umum.*, akun.nama_akun, akun.kode_akun')
                ->join('akun', 'akun.kode_akun = jurnal_umum.kode_akun')
                ->where('jurnal_umum.kode_akun', $kode_akun)
                ->where('tanggal >=', $tanggal_mulai)
                ->where('tanggal <=', $tanggal_selesai)
                ->orderBy('tanggal', 'ASC')
                ->findAll();
        }

        $data = [
            'title'           => 'Laporan Buku Besar',
            'daftar_akun'     => $data_akun,
            'jurnal'          => $jurnal,
            'transaksi'       => $jurnal,
            'tanggal_mulai'   => $tanggal_mulai,
            'tanggal_selesai' => $tanggal_selesai,
            'kode_akun'       => $kode_akun,
            'akun_terpilih'   => $akun_terpilih,
            'saldo_awal'      => $saldo_awal,
            'range'           => $range
        ];

        return view('laporan/bukuBesar', $data);
    }

    public function cetakBukuBesarExcel()
    {
        return $this->_cetakBukuBesar(true);
    }
    public function cetakBukuBesarPdf()
    {
        return $this->_cetakBukuBesar(false);
    }

    private function _cetakBukuBesar($isExcel)
    {
        $kode_akun  = $this->request->getGet('kode_akun');
        $range      = $this->request->getGet('range');
        $startInput = $this->request->getGet('tanggal_mulai');
        $endInput   = $this->request->getGet('tanggal_selesai');

        if (empty($kode_akun)) return redirect()->to('laporan/bukuBesar');

        $dates = $this->_getDatesFromRange($range, $startInput, $endInput);
        $tgl_awal  = $dates['start'];
        $tgl_akhir = $dates['end'];

        $akun = $this->akunModel->where('kode_akun', $kode_akun)->first();
        $saldo_awal = 0;

        // Hitung Saldo Awal
        $saldoQuery = $this->db->table('jurnal_umum')
            ->select('SUM(debit) as d, SUM(kredit) as k')
            ->where('kode_akun', $kode_akun)
            ->where('tanggal <', $tgl_awal)
            ->get()->getRowArray();

        if ($saldoQuery) {
            $header_akun = $akun['header_akun'] ?? '1';
            $d = $saldoQuery['d'] ?? 0;
            $k = $saldoQuery['k'] ?? 0;
            if (in_array($header_akun, ['1', '5', '6'])) {
                $saldo_awal = $d - $k;
            } else {
                $saldo_awal = $k - $d;
            }
        }

        $transaksi = $this->jurnalUmumModel
            ->where('kode_akun', $kode_akun)
            ->where('tanggal >=', $tgl_awal)
            ->where('tanggal <=', $tgl_akhir)
            ->orderBy('tanggal', 'ASC')
            ->findAll();

        $data = [
            'title'           => 'Cetak Buku Besar',
            'akun_terpilih'   => $akun,
            'transaksi'       => $transaksi,
            'saldo_awal'      => $saldo_awal,
            'tanggal_mulai'   => $tgl_awal,
            'tanggal_selesai' => $tgl_akhir,
            'is_excel'        => $isExcel
        ];

        if ($isExcel) {
            $filename = "BukuBesar_" . $kode_akun . "_" . date('dmy', strtotime($tgl_awal)) . ".xls";
            header("Content-Type: application/vnd.ms-excel");
            header("Content-Disposition: attachment; filename=\"$filename\"");
        }

        return view('Cetak/buku_besar_cetak', $data);
    }

    // ==========================================================
    // 4. LAPORAN LABA RUGI
    // ==========================================================
    public function labaRugi()
    {
        $range      = $this->request->getGet('range');
        $startInput = $this->request->getGet('start_date');
        $endInput   = $this->request->getGet('end_date');

        $dates = $this->_getDatesFromRange($range, $startInput, $endInput);
        $startDate = $dates['start'];
        $endDate   = $dates['end'];

        $pendapatan_hpp    = $this->laporanKeuanganModel->getPendapatanDanHPP($startDate, $endDate);
        $beban_operasional = $this->laporanKeuanganModel->getTotalBebanOperasional($startDate, $endDate);
        $detail_beban_umum = $this->laporanKeuanganModel->getDetailBebanUmum($startDate, $endDate);

        $labaKotor  = $pendapatan_hpp['pendapatan'] - $pendapatan_hpp['hpp'];
        $labaBersih = $labaKotor - $beban_operasional['total_beban'];

        $data = [
            'title'                   => 'Laporan Laba Rugi',
            'start_date'              => $startDate,
            'end_date'                => $endDate,
            'range'                   => $range,
            'pendapatan'              => $pendapatan_hpp['pendapatan'],
            'hpp'                     => $pendapatan_hpp['hpp'],
            'laba_kotor'              => $labaKotor,
            'beban_gaji'              => $beban_operasional['beban_gaji'],
            'total_beban_umum'        => $beban_operasional['beban_umum'],
            'detail_beban_umum'       => $detail_beban_umum,
            'total_beban_operasional' => $beban_operasional['total_beban'],
            'laba_bersih'             => $labaBersih,
        ];

        return view('laporan/labaRugi', $data);
    }

    public function cetakLabaRugiExcel()
    {
        return $this->_cetakLabaRugi(true);
    }
    public function cetakLabaRugiPdf()
    {
        return $this->_cetakLabaRugi(false);
    }

    private function _cetakLabaRugi($isExcel)
    {
        $range      = $this->request->getGet('range');
        $startInput = $this->request->getGet('start_date');
        $endInput   = $this->request->getGet('end_date');

        $dates = $this->_getDatesFromRange($range, $startInput, $endInput);
        $startDate = $dates['start'];
        $endDate   = $dates['end'];

        $pendapatan_hpp    = $this->laporanKeuanganModel->getPendapatanDanHPP($startDate, $endDate);
        $beban_operasional = $this->laporanKeuanganModel->getTotalBebanOperasional($startDate, $endDate);
        $detail_beban_umum = $this->laporanKeuanganModel->getDetailBebanUmum($startDate, $endDate);

        $labaKotor  = $pendapatan_hpp['pendapatan'] - $pendapatan_hpp['hpp'];
        $labaBersih = $labaKotor - $beban_operasional['total_beban'];

        $data = [
            'title'                   => 'Laporan Laba Rugi',
            'start_date'              => $startDate,
            'end_date'                => $endDate,
            'pendapatan'              => $pendapatan_hpp['pendapatan'],
            'hpp'                     => $pendapatan_hpp['hpp'],
            'laba_kotor'              => $labaKotor,
            'beban_gaji'              => $beban_operasional['beban_gaji'],
            'total_beban_umum'        => $beban_operasional['beban_umum'],
            'detail_beban_umum'       => $detail_beban_umum,
            'total_beban_operasional' => $beban_operasional['total_beban'],
            'laba_bersih'             => $labaBersih,
            'is_excel'                => $isExcel
        ];

        if ($isExcel) {
            $filename = "LabaRugi_" . date('dmy', strtotime($startDate)) . ".xls";
            header("Content-Type: application/vnd.ms-excel");
            header("Content-Disposition: attachment; filename=\"$filename\"");
        }

        return view('Cetak/cetak_laba_rugi', $data);
    }

    // ==========================================================
    // 5. LAPORAN POSISI KEUANGAN (NERACA)
    // ==========================================================
    public function posisiKeuangan()
    {
        $range      = $this->request->getGet('range');
        $startInput = $this->request->getGet('start_date');
        $endInput   = $this->request->getGet('end_date');

        $dates = $this->_getDatesFromRange($range, $startInput, $endInput);
        $startDate = $dates['start'];
        $endDate   = $dates['end'];

        // --- ASET ---
        $kode_persediaan = '1105'; // Kode akun dummy untuk stok riil (jika belum ada)
        // Ambil aset lancar dari jurnal, KECUALI akun persediaan lama yang mungkin minus
        $asetLancar = $this->laporanKeuanganModel->getRincianAkun('11', $endDate, ['11400', '11500', $kode_persediaan]);

        // HITUNG STOK RIIL (Metode Dagang)
        $nilaiPersediaan = $this->laporanKeuanganModel->getNilaiPersediaan();

        // Masukkan Nilai Stok Riil ke dalam array Aset Lancar
        $asetLancar[] = [
            'kode_akun' => '11500', // Gunakan kode standar Persediaan Barang Dagang
            'nama_akun' => 'Persediaan Barang Dagang (Stok Riil)',
            'saldo'     => $nilaiPersediaan
        ];

        $asetTetap = $this->laporanKeuanganModel->getRincianAsetTetap();

        // --- KEWAJIBAN ---
        $kewajiban = $this->laporanKeuanganModel->getRincianAkun('2', $endDate);

        // --- MODAL ---
        $modalGL = $this->laporanKeuanganModel->getRincianAkun('3', $endDate);

        // Hitung Total
        $totalAsetLancar   = array_sum(array_column($asetLancar, 'saldo'));
        $totalAsetTetap    = array_sum(array_column($asetTetap, 'saldo'));
        $totalAset         = $totalAsetLancar + $totalAsetTetap;

        $totalKewajiban    = array_sum(array_column($kewajiban, 'saldo'));
        $totalModalDisetor = array_sum(array_column($modalGL, 'saldo'));

        // Laba Rugi Ditahan (Retained Earnings) = Aset - Kewajiban - Modal Disetor
        $labaRugiBerjalan = $totalAset - $totalKewajiban - $totalModalDisetor;

        $modal = $modalGL;
        $modal[] = [
            'kode_akun' => '',
            'nama_akun' => 'Laba/Rugi Berjalan (Retained Earnings)',
            'saldo'     => $labaRugiBerjalan
        ];

        $totalModal  = array_sum(array_column($modal, 'saldo'));
        $totalPasiva = $totalKewajiban + $totalModal;

        $data = [
            'title'             => 'Laporan Posisi Keuangan',
            'range'             => $range,
            'start_date'        => $startDate,
            'end_date'          => $endDate,
            'aset_lancar'       => $asetLancar,
            'aset_tetap'        => $asetTetap,
            'kewajiban'         => $kewajiban,
            'modal'             => $modal,
            'total_aset_lancar' => $totalAsetLancar,
            'total_aset_tetap'  => $totalAsetTetap,
            'total_aset'        => $totalAset,
            'total_kewajiban'   => $totalKewajiban,
            'total_modal'       => $totalModal,
            'total_pasiva'      => $totalPasiva
        ];

        return view('laporan/posisiKeuangan', $data);
    }

    public function cetakPosisiKeuanganExcel()
    {
        return $this->_cetakPosisiKeuangan(true);
    }
    public function cetakPosisiKeuanganPdf()
    {
        return $this->_cetakPosisiKeuangan(false);
    }

    private function _cetakPosisiKeuangan($isExcel)
    {
        $range      = $this->request->getGet('range');
        $startInput = $this->request->getGet('start_date');
        $endInput   = $this->request->getGet('end_date');

        $dates = $this->_getDatesFromRange($range, $startInput, $endInput);
        $endDate   = $dates['end'];

        // Logic sama seperti fungsi posisiKeuangan()
        $kode_persediaan = '1105';
        $asetLancar = $this->laporanKeuanganModel->getRincianAkun('11', $endDate, ['11400', '11500', $kode_persediaan]);

        $nilaiPersediaan = $this->laporanKeuanganModel->getNilaiPersediaan();
        $asetLancar[] = [
            'kode_akun' => '11500',
            'nama_akun' => 'Persediaan Barang Dagang (Stok Riil)',
            'saldo'     => $nilaiPersediaan
        ];

        $asetTetap = $this->laporanKeuanganModel->getRincianAsetTetap();
        $kewajiban = $this->laporanKeuanganModel->getRincianAkun('2', $endDate);
        $modalGL   = $this->laporanKeuanganModel->getRincianAkun('3', $endDate);

        $totalAsetLancar = array_sum(array_column($asetLancar, 'saldo'));
        $totalAsetTetap  = array_sum(array_column($asetTetap, 'saldo'));
        $totalAset       = $totalAsetLancar + $totalAsetTetap;
        $totalKewajiban  = array_sum(array_column($kewajiban, 'saldo'));
        $totalModalDisetor = array_sum(array_column($modalGL, 'saldo'));

        $labaRugiBerjalan = $totalAset - $totalKewajiban - $totalModalDisetor;

        $modal = $modalGL;
        $modal[] = [
            'kode_akun' => '',
            'nama_akun' => 'Laba/Rugi Berjalan (Retained Earnings)',
            'saldo'     => $labaRugiBerjalan
        ];

        $totalModal  = array_sum(array_column($modal, 'saldo'));
        $totalPasiva = $totalKewajiban + $totalModal;

        $data = [
            'title'             => 'Laporan Posisi Keuangan',
            'start_date'        => $dates['start'],
            'per_tanggal'       => $endDate,
            'aset_lancar'       => $asetLancar,
            'aset_tetap'        => $asetTetap,
            'kewajiban'         => $kewajiban,
            'modal'             => $modal,
            'total_aset_lancar' => $totalAsetLancar,
            'total_aset_tetap'  => $totalAsetTetap,
            'total_aset'        => $totalAset,
            'total_kewajiban'   => $totalKewajiban,
            'total_modal'       => $totalModal,
            'total_pasiva'      => $totalPasiva,
            'is_excel'          => $isExcel
        ];

        if ($isExcel) {
            $filename = "PosisiKeuangan_" . date('dmy', strtotime($endDate)) . ".xls";
            header("Content-Type: application/vnd.ms-excel");
            header("Content-Disposition: attachment; filename=\"$filename\"");
        }

        return view('Cetak/cetak_posisi_keuangan', $data);
    }

    // ==========================================================
    // 6. LAPORAN UTANG (VERSI MICROSERVICE)
    // ==========================================================

    public function utang()
    {
        // 1. Ambil input tanggal dari user (Default hari ini)
        $perTanggal = $this->request->getGet('per_tanggal') ?? date('Y-m-d');

        // 2. Siapkan Client HTTP (CURL) untuk menembak API
        // 'verify' => false PENTING agar bisa connect ke HTTPS Localhost
        $client = \Config\Services::curlrequest(['verify' => false]);

        // URL API sesuai Swagger kamu (Port 7122)
        $apiUrl = "https://localhost:7122/api/Utang?per_tanggal=" . $perTanggal;

        $dataUtangFormatted = [];
        $grandTotalUtang = 0;

        try {
            // 3. Tembak API (GET)
            $response = $client->get($apiUrl);
            
            // 4. Ambil isinya (JSON) dan ubah jadi Array PHP
            $apiData = json_decode($response->getBody(), true);

            // 5. FORMAT ULANG DATA (GROUPING)
            // Karena API mengirim data datar (List), sedangkan View 'utang.php' butuh data dikelompokkan per Pemasok.
            if (!empty($apiData)) {
                foreach ($apiData as $row) {
                    // Pastikan key array sesuai dengan properti JSON di Swagger (huruf kecil semua)
                    $namaPemasok = $row['nama_pemasok'];

                    // Buat wadah untuk pemasok ini jika belum ada
                    if (!isset($dataUtangFormatted[$namaPemasok])) {
                        $dataUtangFormatted[$namaPemasok] = [
                            'transaksi'   => [],
                            'total_utang' => 0
                        ];
                    }

                    // Masukkan data transaksi
                    $dataUtangFormatted[$namaPemasok]['transaksi'][] = $row;
                    
                    // Hitung total
                    $dataUtangFormatted[$namaPemasok]['total_utang'] += $row['total_harga'];
                    $grandTotalUtang += $row['total_harga'];
                }
            }

        } catch (\Exception $e) {
            // JIKA ERROR: Tampilkan pesan error di layar agar ketahuan penyebabnya
            die("<h1>GAGAL KONEK KE MICROSERVICE (PORT 7122):</h1><br>" . $e->getMessage());
        }

        // 6. Kirim ke View (View tidak perlu diubah sama sekali)
        $data = [
            'title'       => 'Laporan Utang Usaha',
            'per_tanggal' => $perTanggal,
            'data_utang'  => $dataUtangFormatted, 
            'grand_total' => $grandTotalUtang
        ];

        return view('laporan/utang', $data);
    }

    public function cetakUtangExcel()
    {
        $perTanggal = $this->request->getGet('per_tanggal') ?? date('Y-m-d');
        $dataUtang = $this->laporanKeuanganModel->getLaporanUtang($perTanggal);

        $grandTotalUtang = 0;
        foreach ($dataUtang as $pemasok) {
            $grandTotalUtang += $pemasok['total_utang'];
        }

        $data = [
            'title' => 'Laporan Utang Usaha',
            'per_tanggal' => $perTanggal,
            'data_utang' => $dataUtang,
            'grand_total' => $grandTotalUtang,
            'is_excel' => true
        ];

        $filename = "LaporanUtang_" . date('dmy', strtotime($perTanggal)) . ".xls";
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"$filename\"");

        return view('Cetak/cetak_utang', $data);
    }

    public function cetakUtangPdf()
    {
        $perTanggal = $this->request->getGet('per_tanggal') ?? date('Y-m-d');
        $dataUtang = $this->laporanKeuanganModel->getLaporanUtang($perTanggal);

        $grandTotalUtang = 0;
        foreach ($dataUtang as $pemasok) {
            $grandTotalUtang += $pemasok['total_utang'];
        }

        $data = [
            'title' => 'Laporan Utang Usaha',
            'per_tanggal' => $perTanggal,
            'data_utang' => $dataUtang,
            'grand_total' => $grandTotalUtang,
            'is_excel' => false
        ];

        return view('Cetak/cetak_utang', $data);
    }

    // ==========================================================
    // 7. LAPORAN PENJUALAN
    // ==========================================================
    public function penjualan()
    {
        $range      = $this->request->getGet('range');
        $startInput = $this->request->getGet('start_date');
        $endInput   = $this->request->getGet('end_date');

        $dates = $this->_getDatesFromRange($range, $startInput, $endInput);
        $startDate = $dates['start'];
        $endDate   = $dates['end'];

        $dataPenjualan = $this->laporanKeuanganModel->getLaporanPenjualan($startDate, $endDate);

        $grandTotal = 0;
        foreach ($dataPenjualan as $row) {
            $grandTotal += $row['grand_total'];
        }

        $data = [
            'title'       => 'Laporan Penjualan',
            'start_date'  => $startDate,
            'end_date'    => $endDate,
            'range'       => $range,
            'penjualan'   => $dataPenjualan,
            'grand_total' => $grandTotal
        ];
        return view('laporan/penjualan', $data);
    }

    public function cetakPenjualanExcel()
    {
        return $this->_cetakPenjualan(true);
    }
    public function cetakPenjualanPdf()
    {
        return $this->_cetakPenjualan(false);
    }

    private function _cetakPenjualan($isExcel)
    {
        $range      = $this->request->getGet('range');
        $startInput = $this->request->getGet('start_date');
        $endInput   = $this->request->getGet('end_date');

        $dates = $this->_getDatesFromRange($range, $startInput, $endInput);
        $startDate = $dates['start'];
        $endDate   = $dates['end'];

        $dataPenjualan = $this->laporanKeuanganModel->getLaporanPenjualan($startDate, $endDate);

        $grandTotal = 0;
        foreach ($dataPenjualan as $row) {
            $grandTotal += $row['grand_total'];
        }

        $data = [
            'title'       => 'Laporan Penjualan',
            'start_date'  => $startDate,
            'end_date'    => $endDate,
            'penjualan'   => $dataPenjualan,
            'grand_total' => $grandTotal,
            'is_excel'    => $isExcel
        ];

        if ($isExcel) {
            $filename = "LaporanPenjualan_" . date('dmy', strtotime($startDate)) . ".xls";
            header("Content-Type: application/vnd.ms-excel");
            header("Content-Disposition: attachment; filename=\"$filename\"");
        }

        return view('Cetak/cetak_penjualan', $data);
    }

    // AJAX DETAIL PENJUALAN
    public function getDetailPenjualanJson($id)
    {
        $data = $this->db->table('detail_penjualan')
            ->select('detail_penjualan.*, produk.nama_produk, produk.kode_produk')
            ->join('produk', 'produk.produk_id = detail_penjualan.produk_id')
            ->where('penjualan_id', $id)
            ->get()->getResultArray();

        return $this->response->setJSON($data);
    }
}
