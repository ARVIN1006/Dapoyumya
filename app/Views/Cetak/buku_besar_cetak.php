<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Cetak Buku Besar') ?></title>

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

        .button-group {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-bottom: 20px;
        }

        .action-button {
            display: inline-block;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
            border: none;
            font-size: 12px;
        }

        .print-button {
            background-color: #0c3c61;
            color: #fff;
        }

        .back-button {
            background-color: #740000;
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
                border-radius: 0;
            }

            .button-group {
                display: none;
            }

            h2 {
                margin-top: 20px;
                color: #000;
            }

            table th {
                background-color: #ddd !important;
                color: #000 !important;
                -webkit-print-color-adjust: exact;
            }

            @page {
                size: A4 portrait;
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

        <h2>
            Buku Besar: <?= esc($akun_terpilih['nama_akun']) ?> (<?= esc($akun_terpilih['kode_akun']) ?>)
        </h2>

        <?php if (!empty($tanggal_mulai) && !empty($tanggal_selesai)) : ?>
            <p class="text-center" style="font-size: 12px; color: #555; margin-top: -15px; margin-bottom: 20px;">
                Periode: <?= date('d M Y', strtotime($tanggal_mulai)) ?> s/d <?= date('d M Y', strtotime($tanggal_selesai)) ?>
            </p>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th width="15%">Tanggal</th>
                    <th>Keterangan</th>
                    <th width="15%" class="text-end">Debet</th>
                    <th width="15%" class="text-end">Kredit</th>
                    <th width="15%" class="text-end">Saldo</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $saldo_berjalan = $saldo_awal;

                // Mengambil header akun dari kolom 'header_akun' atau karakter pertama 'kode_akun'
                $header = $akun_terpilih['header_akun'] ?? substr($akun_terpilih['kode_akun'], 0, 1);

                // 1=Aset, 5=HPP, 6=Beban => Saldo Normal DEBET
                // 2=Kewajiban, 3=Modal, 4=Pendapatan => Saldo Normal KREDIT
                $tipe_akun_normal = (in_array($header, ['1', '5', '6'])) ? 'DEBET' : 'KREDIT';
                ?>
                <tr style="font-weight: bold; background-color: #eee !important;">
                    <td colspan="4">Saldo Awal per <?= date('d M Y', strtotime($tanggal_mulai)) ?></td>
                    <td class="text-end"><?= number_format($saldo_berjalan, 0, ',', '.') ?></td>
                </tr>
                <?php if (!empty($transaksi)) : ?>
                    <?php foreach ($transaksi as $row) : ?>
                        <?php
                        // Logika Penambahan/Pengurangan Saldo
                        if ($tipe_akun_normal == 'DEBET') {
                            $saldo_berjalan += ($row['debit'] - $row['kredit']);
                        } else {
                            $saldo_berjalan += ($row['kredit'] - $row['debit']);
                        }
                        ?>
                        <tr>
                            <td class="text-center"><?= date('d-m-Y', strtotime($row['tanggal'])) ?></td>
                            <td><?= esc($row['keterangan']) ?></td>
                            <td class="text-end"><?= number_format($row['debit'], 0, ',', '.') ?></td>
                            <td class="text-end"><?= number_format($row['kredit'], 0, ',', '.') ?></td>
                            <td class="text-end"><?= number_format($saldo_berjalan, 0, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="5" class="text-center" style="padding: 20px;">Tidak ada transaksi pada periode ini.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
            <tfoot style="font-weight: bold;">
                <tr style="background-color: #eee !important;">
                    <td colspan="4">Saldo Akhir per <?= date('d M Y', strtotime($tanggal_selesai)) ?></td>
                    <td class="text-end"><?= number_format($saldo_berjalan, 0, ',', '.') ?></td>
                </tr>
            </tfoot>
        </table>

    </div>
</body>

</html>