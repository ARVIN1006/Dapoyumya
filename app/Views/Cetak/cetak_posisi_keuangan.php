<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Laporan Posisi Keuangan') ?></title>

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

        /* Layout Skontro (Kiri-Kanan) */
        .row-skontro {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 20px;
        }

        .col-half {
            flex: 1;
            min-width: 300px;
        }

        h2 {
            font-size: 16px;
            color: #0c3c61;
            border-bottom: 1px solid #ccc;
            padding-bottom: 10px;
            margin-top: 0;
            margin-bottom: 15px;
            text-transform: uppercase;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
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
            padding-left: 30px;
            font-style: italic;
            color: #555;
        }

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
            }

            /* Fix CSS Warning & Print Colors */
            table th,
            .section-title,
            .bg-subtotal,
            .bg-grand {
                background-color: #ddd !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .bg-grand {
                background-color: #eee !important;
            }

            .row-skontro {
                display: flex;
            }

            .col-half {
                width: 50%;
                flex: 0 0 50%;
            }

            @page {
                size: A4 landscape;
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
            <p>LAPORAN POSISI KEUANGAN (NERACA)</p>
            <p>Per Tanggal: <strong><?= date('d F Y', strtotime($per_tanggal)) ?></strong></p>
            <p style="font-size: 11px;">Dicetak pada: <?= date('d F Y H:i:s') ?></p>
        </div>

        <div class="row-skontro">

            <div class="col-half">
                <h2>ASET</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Keterangan</th>
                            <th width="35%" class="text-end">Nilai (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="2" class="section-title">ASET LANCAR</td>
                        </tr>
                        <?php if (!empty($aset_lancar)) : foreach ($aset_lancar as $akun) : ?>
                                <tr>
                                    <td class="indent-1">
                                        <?= esc($akun['nama_akun']) ?>
                                        <div style="font-size:10px; color:#777; font-style:italic;">(<?= $akun['kode_akun'] ?>)</div>
                                    </td>
                                    <td class="text-end"><?= number_format($akun['saldo'], 0, ',', '.') ?></td>
                                </tr>
                            <?php endforeach;
                        else: ?>
                            <tr>
                                <td colspan="2" class="text-center indent-2">- Tidak ada data -</td>
                            </tr>
                        <?php endif; ?>
                        <tr class="bg-subtotal">
                            <td class="text-end">Total Aset Lancar</td>
                            <td class="text-end"><?= number_format($total_aset_lancar, 0, ',', '.') ?></td>
                        </tr>

                        <tr>
                            <td colspan="2" style="border:none; height:15px;"></td>
                        </tr>

                        <tr>
                            <td colspan="2" class="section-title">ASET TIDAK LANCAR</td>
                        </tr>
                        <?php if (!empty($aset_tetap)) : foreach ($aset_tetap as $akun) : ?>
                                <tr>
                                    <td class="indent-1">
                                        <?= esc($akun['nama_akun']) ?>
                                        <div style="font-size:10px; color:#777; font-style:italic;">(<?= $akun['kode_akun'] ?>)</div>
                                    </td>
                                    <td class="text-end"><?= number_format($akun['saldo'], 0, ',', '.') ?></td>
                                </tr>
                            <?php endforeach;
                        else: ?>
                            <tr>
                                <td colspan="2" class="text-center indent-2">- Tidak ada data -</td>
                            </tr>
                        <?php endif; ?>
                        <tr class="bg-subtotal">
                            <td class="text-end">Total Aset Tidak Lancar</td>
                            <td class="text-end"><?= number_format($total_aset_tetap, 0, ',', '.') ?></td>
                        </tr>

                        <tr>
                            <td colspan="2" style="border:none; height:15px;"></td>
                        </tr>

                        <tr class="bg-grand">
                            <td class="text-center">JUMLAH ASET</td>
                            <td class="text-end"><?= number_format($total_aset, 0, ',', '.') ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="col-half">
                <h2>LIABILITAS & EKUITAS</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Keterangan</th>
                            <th width="35%" class="text-end">Nilai (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="2" class="section-title">LIABILITAS (KEWAJIBAN)</td>
                        </tr>
                        <?php if (!empty($kewajiban)) : foreach ($kewajiban as $akun) : ?>
                                <tr>
                                    <td class="indent-1">
                                        <?= esc($akun['nama_akun']) ?>
                                        <div style="font-size:10px; color:#777; font-style:italic;">(<?= $akun['kode_akun'] ?>)</div>
                                    </td>
                                    <td class="text-end"><?= number_format($akun['saldo'], 0, ',', '.') ?></td>
                                </tr>
                            <?php endforeach;
                        else: ?>
                            <tr>
                                <td colspan="2" class="text-center indent-2">- Tidak ada data -</td>
                            </tr>
                        <?php endif; ?>
                        <tr class="bg-subtotal">
                            <td class="text-end">Total Liabilitas</td>
                            <td class="text-end"><?= number_format($total_kewajiban, 0, ',', '.') ?></td>
                        </tr>

                        <tr>
                            <td colspan="2" style="border:none; height:15px;"></td>
                        </tr>

                        <tr>
                            <td colspan="2" class="section-title">EKUITAS (MODAL)</td>
                        </tr>
                        <?php if (!empty($modal)) : foreach ($modal as $akun) : ?>
                                <tr>
                                    <td class="indent-1">
                                        <?= esc($akun['nama_akun']) ?>
                                        <?php if (!empty($akun['kode_akun'])): ?>
                                            <div style="font-size:10px; color:#777; font-style:italic;">(<?= $akun['kode_akun'] ?>)</div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end"><?= number_format($akun['saldo'], 0, ',', '.') ?></td>
                                </tr>
                            <?php endforeach;
                        else: ?>
                            <tr>
                                <td colspan="2" class="text-center indent-2">- Tidak ada data -</td>
                            </tr>
                        <?php endif; ?>
                        <tr class="bg-subtotal">
                            <td class="text-end">Total Ekuitas</td>
                            <td class="text-end"><?= number_format($total_modal, 0, ',', '.') ?></td>
                        </tr>

                        <tr>
                            <td colspan="2" style="border:none; height:15px;"></td>
                        </tr>

                        <tr class="bg-grand">
                            <td class="text-center">JUMLAH LIABILITAS & EKUITAS</td>
                            <td class="text-end"><?= number_format($total_pasiva, 0, ',', '.') ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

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