<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Laporan Laba Rugi') ?></title>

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

        .indent-1 {
            padding-left: 20px;
        }

        .indent-2 {
            padding-left: 35px;
            color: #555;
        }

        /* Warna Baris Khusus */
        .section-title {
            background-color: #e9ecef;
            font-weight: bold;
            color: #0c3c61;
        }

        .bg-subtotal {
            background-color: #f8f9fa;
            font-weight: bold;
        }

        .bg-grand {
            background-color: #d1e7dd;
            /* Hijau muda untuk Laba Bersih */
            font-weight: bold;
            font-size: 12px;
        }

        .text-red {
            color: #dc3545;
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
            }

            /* CSS Fix untuk print warna background */
            table th,
            .section-title,
            .bg-subtotal,
            .bg-grand {
                background-color: #ddd !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            /* Override warna khusus saat print agar jelas */
            .bg-grand {
                background-color: #eee !important;
                border-top: 2px solid #000;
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
            <p>LAPORAN LABA RUGI</p>
            <p>Periode: <strong><?= date('d F Y', strtotime($start_date)) ?></strong> s/d <strong><?= date('d F Y', strtotime($end_date)) ?></strong></p>
            <p style="font-size: 11px;">Dicetak pada: <?= date('d F Y H:i') ?></p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>KETERANGAN</th>
                    <th width="30%" class="text-end">JUMLAH (Rp)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="2" class="section-title">I. PENDAPATAN OPERASIONAL</td>
                </tr>
                <tr>
                    <td class="indent-1">Penjualan Bersih</td>
                    <td class="text-end"><?= isset($is_excel) && $is_excel ? $pendapatan : number_format($pendapatan, 0, ',', '.') ?></td>
                </tr>

                <tr>
                    <td colspan="2" style="border:none; height:10px;"></td>
                </tr>

                <tr>
                    <td colspan="2" class="section-title">II. HARGA POKOK PENJUALAN (HPP)</td>
                </tr>
                <tr>
                    <td class="indent-1">Beban Pokok Penjualan</td>
                    <td class="text-end text-red">(<?= isset($is_excel) && $is_excel ? $hpp : number_format($hpp, 0, ',', '.') ?>)</td>
                </tr>

                <tr class="bg-subtotal">
                    <td class="text-bold" style="padding-left: 10px;">LABA KOTOR (I - II)</td>
                    <td class="text-end"><?= isset($is_excel) && $is_excel ? $laba_kotor : number_format($laba_kotor, 0, ',', '.') ?></td>
                </tr>

                <tr>
                    <td colspan="2" style="border:none; height:10px;"></td>
                </tr>

                <tr>
                    <td colspan="2" class="section-title">III. BEBAN OPERASIONAL</td>
                </tr>
                <tr>
                    <td class="indent-1">Beban Gaji Pegawai</td>
                    <td class="text-end"><?= isset($is_excel) && $is_excel ? $beban_gaji : number_format($beban_gaji, 0, ',', '.') ?></td>
                </tr>
                <?php if (!empty($detail_beban_umum)): foreach ($detail_beban_umum as $row): ?>
                        <tr>
                            <td class="indent-1">Beban <?= esc($row['kategori']) ?></td>
                            <td class="text-end"><?= isset($is_excel) && $is_excel ? $row['jumlah_beban'] : number_format($row['jumlah_beban'], 0, ',', '.') ?></td>
                        </tr>
                <?php endforeach;
                endif; ?>

                <tr class="bg-subtotal" style="font-size: 11px; font-style: italic;">
                    <td class="indent-1">Total Beban Operasional</td>
                    <td class="text-end text-red">(<?= isset($is_excel) && $is_excel ? $total_beban_operasional : number_format($total_beban_operasional, 0, ',', '.') ?>)</td>
                </tr>

                <tr>
                    <td colspan="2" style="border:none; height:15px;"></td>
                </tr>

                <tr class="bg-grand">
                    <td style="padding: 12px; text-transform: uppercase;">LABA BERSIH SEBELUM PAJAK</td>
                    <td class="text-end" style="padding: 12px; font-size: 14px;"><?= isset($is_excel) && $is_excel ? $laba_bersih : number_format($laba_bersih, 0, ',', '.') ?></td>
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

    </div>

</body>

</html>