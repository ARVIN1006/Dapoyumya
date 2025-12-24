<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Laporan Penjualan') ?></title>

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
            vertical-align: middle;
        }

        /* Helper Classes */
        .text-end {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .text-bold {
            font-weight: bold;
        }

        .bg-grand {
            background-color: #d1e7dd;
            font-weight: bold;
            font-size: 12px;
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
            background-color: #740000;
            color: #fff;
        }

        /* Signature Section */
        .signature-section {
            margin-top: 40px;
            width: 100%;
            display: flex;
            justify-content: flex-end;
        }

        .signature-box {
            text-align: center;
            width: 200px;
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
                /* Chrome/Safari Lama */
                print-color-adjust: exact;
                /* Standar Modern (Perbaikan Warning) */
            }

            .bg-grand {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            @page {
                size: A4;
                margin: 10mm;
            }
        }
    </style>
</head>

<body <?php if (isset($is_excel) && !$is_excel) echo 'onload="window.print()"'; ?>>

    <div class="container">

        <?php if (!isset($is_excel) || !$is_excel): ?>
            <div class="button-group">
                <button class="action-button back-button" onclick="window.close()">
                    &times; Tutup Tab
                </button>
                <button class="action-button print-button" onclick="window.print()">
                    Cetak
                </button>
            </div>
        <?php endif; ?>

        <div class="header">
            <h1>Laporan Perusahaan "DAPOYUMYA"</h1>
            <p>LAPORAN PENJUALAN</p>
            <p>Periode: <strong><?= date('d F Y', strtotime($start_date)) ?></strong> s/d <strong><?= date('d F Y', strtotime($end_date)) ?></strong></p>
            <p style="font-size: 11px;">Dicetak pada: <?= date('d F Y H:i') ?></p>
        </div>

        <table>
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="15%">Tanggal</th>
                    <th width="15%">No. Nota</th>
                    <th>Nama Pelanggan</th>
                    <th width="15%">Metode Bayar</th>
                    <th width="20%" class="text-end">Total Belanja (Rp)</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($penjualan)): ?>
                    <tr>
                        <td colspan="6" class="text-center" style="padding: 20px; color: #777;">
                            <strong>Tidak ada data penjualan pada periode ini.</strong>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php
                    $no = 1;
                    foreach ($penjualan as $row):
                    ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td class="text-center"><?= date('d-m-Y', strtotime($row['tanggal_penjualan'])) ?></td>
                            <td class="text-center"><?= isset($is_excel) && $is_excel ? $row['kode_penjualan'] : esc($row['kode_penjualan']) ?></td>
                            <td><?= esc($row['nama_pelanggan'] ?? 'Umum') ?></td>
                            <td class="text-center"><?= esc($row['metode_bayar']) ?></td>
                            <td class="text-end"><?= isset($is_excel) && $is_excel ? $row['grand_total'] : number_format($row['grand_total'], 0, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>

                    <tr class="bg-grand">
                        <td colspan="5" class="text-end" style="padding: 12px;">TOTAL OMZET PERIODE INI</td>
                        <td class="text-end" style="padding: 12px; font-size: 14px;"><?= isset($is_excel) && $is_excel ? $grand_total : number_format($grand_total, 0, ',', '.') ?></td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="signature-section">
            <div class="signature-box">
                <p>Dicetak Oleh,</p>
                <br><br><br>
                <p class="text-bold" style="border-bottom: 1px solid #333; display: inline-block; min-width: 150px;">( Admin )</p>
            </div>
        </div>

    </div>

</body>

</html>