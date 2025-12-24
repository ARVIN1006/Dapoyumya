<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Cetak Jurnal Umum') ?></title>

    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
            color: #333;
            font-size: 12px;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #ddd;
            padding-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #2c3e50;
        }

        .header p {
            margin: 5px 0 0;
            font-size: 14px;
            color: #777;
        }

        h2 {
            font-size: 18px;
            color: #0c3c61;
            border-bottom: 1px solid #ccc;
            padding-bottom: 10px;
            margin-top: 30px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        table th {
            background-color: #f2f2f2;
            color: #333;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 11px;
            border: 1px solid #999;
            padding: 8px;
            text-align: center;
        }

        table td {
            border: 1px solid #999;
            padding: 6px;
            font-size: 11px;
            color: #333;
            vertical-align: top;
        }

        table tbody tr:nth-child(odd) {
            background-color: #ffffff;
        }

        table tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .text-end {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        /* TOMBOL */
        .button-group {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-bottom: 20px;
        }

        .action-button {
            display: inline-block;
            padding: 10px 15px;
            text-align: center;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
            border: none;
            transition: background-color 0.3s;
            font-size: 12px;
        }

        .print-button {
            background-color: #0c3c61;
            color: #fff;
        }

        .back-button {
            background-color: #dc3545;
            color: #fff;
        }

        @media print {
            body {
                background-color: #fff;
                margin: 0;
                padding: 0;
            }

            .container {
                box-shadow: none;
                margin: 0;
                width: 100%;
                max-width: 100%;
                padding: 0;
            }

            .button-group {
                display: none;
            }

            h2 {
                color: #000;
                margin-top: 0;
            }

            table th {
                background-color: #ddd !important;
                color: #000 !important;
                -webkit-print-color-adjust: exact;
            }

            @page {
                size: A4 landscape;
                margin: 10mm;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="button-group">
            <button class="action-button back-button" onclick="window.close()">
                &times; Tutup Tab
            </button>
            <button class="action-button print-button" onclick="window.print()">
                Cetak
            </button>
        </div>

        <div class="header">
            <h1>Laporan Perusahaan "DAPOYUMYA"</h1>
            <p>Dicetak pada: <?php echo date('d F Y H:i:s'); ?></p>
        </div>

        <h2>Jurnal Umum</h2>

        <?php if (!empty($tanggal_mulai) && !empty($tanggal_selesai)) : ?>
            <p class="text-center" style="font-size: 12px; color: #555; margin-top: -15px; margin-bottom: 20px;">
                Periode: <?= date('d M Y', strtotime($tanggal_mulai)) ?> s/d <?= date('d M Y', strtotime($tanggal_selesai)) ?>
            </p>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="10%">Tanggal</th>
                    <th>Keterangan</th>
                    <th width="8%">Ref</th>
                    <th width="12%" class="text-end">Debet</th>
                    <th width="12%" class="text-end">Kredit</th>
                    <th width="8%">Kode Akun</th>
                    <th width="15%">Nama Akun</th>
                    <th width="12%">Kategori</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($jurnal)) : ?>
                    <?php $no = 1;
                    foreach ($jurnal as $row) :
                        // LOGIKA PENENTUAN KATEGORI (SAMA DENGAN VIEW UTAMA) 
                        $kategori = '-';
                        $header = $row['header_akun'] ?? substr($row['kode_akun'] ?? '', 0, 1);

                        switch ($header) {
                            case '1':
                                $kategori = 'Aset';
                                break;
                            case '2':
                                $kategori = 'Kewajiban';
                                break;
                            case '3':
                                $kategori = 'Ekuitas';
                                break;
                            case '4':
                                $kategori = 'Pendapatan';
                                break;
                            case '5':
                                $kategori = 'Harga Pokok Penjualan';
                                break; // HPP
                            case '6':
                                $kategori = 'Beban Operasional';
                                break;     // Beban Ops
                            case '7':
                                $kategori = 'Pendapatan Lain-lain';
                                break;
                            case '8':
                                $kategori = 'Beban Lain-lain';
                                break;
                            default:
                                $kategori = 'Lainnya';
                                break;
                        }
                    ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td class="text-center"><?= date('d-m-Y', strtotime($row['tanggal'])) ?></td>
                            <td><?= esc($row['keterangan']) ?></td>
                            <td class="text-center"><?= esc($row['id_transaksi'] ?? '-') ?></td>
                            <td class="text-end"><?= number_format($row['debit'], 0, ',', '.') ?></td>
                            <td class="text-end"><?= number_format($row['kredit'], 0, ',', '.') ?></td>
                            <td class="text-center"><?= esc($row['kode_akun'] ?? '-') ?></td>
                            <td><?= esc($row['nama_akun']) ?></td>

                            <td class="text-center"><?= $kategori ?></td>
                        </tr>
                    <?php endforeach ?>
                <?php else : ?>
                    <tr>
                        <td colspan="9" class="text-center" style="padding: 20px;">Tidak ada data</td>
                    </tr>
                <?php endif ?>
            </tbody>
        </table>

    </div>

</body>

</html>