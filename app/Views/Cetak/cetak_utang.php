<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Cetak Laporan Utang' ?></title>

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
            border-bottom: 2px solid #512a2aff;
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
            color: #383636ff;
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

        /* Styling Khusus Laporan Utang */
        .bg-pemasok {
            background-color: #e9ecef;
            font-weight: bold;
            color: #0c3c61;
        }

        .bg-total {
            background-color: #f8f9fa;
            font-weight: bold;
        }

        .bg-grand {
            background-color: #fff3f3ff;
            font-weight: bold;
            font-size: 12px;
        }

        .text-end {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .text-bold {
            font-weight: bold;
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
                /* Untuk Chrome/Safari Lama */
                print-color-adjust: exact;
                /* Standar Modern */
            }

            .bg-pemasok,
            .bg-grand,
            .bg-total {
                -webkit-print-color-adjust: exact;
                /* Untuk Chrome/Safari Lama */
                print-color-adjust: exact;
                /* Standar Modern */
            }


            @page {
                size: A4;
                /* Portrait biasanya cukup untuk utang, sesuaikan jika perlu landscape */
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
            <p>Laporan Utang Usaha</p>
            <p>Posisi Per Tanggal: <strong><?= date('d F Y', strtotime($per_tanggal)) ?></strong></p>
            <p style="font-size: 11px;">Dicetak pada: <?= date('d F Y H:i') ?></p>
        </div>

        <?php if (empty($data_utang)): ?>
            <div class="text-center" style="padding: 40px; border: 1px dashed #ccc; color: #777;">
                <p><strong>Tidak ada data utang usaha per tanggal ini.</strong></p>
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th width="15%">Tanggal</th>
                        <th width="20%">No. Faktur</th>
                        <th>Status</th>
                        <th width="25%" class="text-end">Jumlah Utang (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data_utang as $supplierName => $group): ?>
                        <tr>
                            <td colspan="4" class="bg-pemasok">
                                🏢 PEMASOK: <?= esc($supplierName) ?>
                            </td>
                        </tr>

                        <?php foreach ($group['transaksi'] as $row): ?>
                            <tr>
                                <td class="text-center"><?= date('d/m/Y', strtotime($row['tanggal_pembelian'])) ?></td>
                                <td class="text-center"><?= isset($is_excel) && $is_excel ? $row['kode_pembelian'] : esc($row['kode_pembelian']) ?></td>
                                <td class="text-center">
                                    <span style="color: #dc3545; font-weight: bold; font-size: 10px;"><?= strtoupper(esc($row['status_pembayaran'])) ?></span>
                                </td>
                                <td class="text-end"><?= isset($is_excel) && $is_excel ? $row['total_harga'] : number_format($row['total_harga'], 0, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>

                        <tr class="bg-total">
                            <td colspan="3" class="text-end">Total Utang ke <?= esc($supplierName) ?> :</td>
                            <td class="text-end"><?= isset($is_excel) && $is_excel ? $group['total_utang'] : number_format($group['total_utang'], 0, ',', '.') ?></td>
                        </tr>

                        <tr>
                            <td colspan="4" style="border:none; height: 5px; padding:0;"></td>
                        </tr>

                    <?php endforeach; ?>

                    <tr class="bg-grand">
                        <td colspan="3" class="text-end" style="padding: 12px;">GRAND TOTAL UTANG USAHA</td>
                        <td class="text-end" style="padding: 12px; font-size: 14px;"><?= isset($is_excel) && $is_excel ? $grand_total : number_format($grand_total, 0, ',', '.') ?></td>
                    </tr>
                </tbody>
            </table>

            <div class="signature-section">
                <div class="signature-box">
                    <p>Dicetak Oleh,</p>
                    <br><br><br>
                    <p class="text-bold" style="border-bottom: 1px solid #333; display: inline-block; min-width: 150px;">( Admin Keuangan )</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>

</html>