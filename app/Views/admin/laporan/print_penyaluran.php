<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penyaluran - SIGAP</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
        }

        .header h1 {
            font-size: 24px;
            margin-bottom: 5px;
        }

        .header h2 {
            font-size: 18px;
            font-weight: normal;
            color: #666;
        }

        .info {
            margin-bottom: 20px;
        }

        .info p {
            margin-bottom: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f5f5f5;
            font-weight: bold;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .total-row {
            background-color: #e8f5e9;
            font-weight: bold;
        }

        .footer {
            margin-top: 30px;
            text-align: right;
        }

        .footer p {
            margin-bottom: 5px;
        }

        @media print {
            body {
                padding: 0;
            }

            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="no-print" style="margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #007bff; color: white; border: none; cursor: pointer; border-radius: 5px;">
            <i class="fas fa-print"></i> Cetak Laporan
        </button>
        <button onclick="window.close()" style="padding: 10px 20px; background: #6c757d; color: white; border: none; cursor: pointer; border-radius: 5px; margin-left: 10px;">
            Tutup
        </button>
    </div>

    <div class="header">
        <h1>SIGAP</h1>
        <h2>Sistem Informasi Galang Bantuan Padang</h2>
        <p style="margin-top: 10px; font-size: 16px; font-weight: bold;">LAPORAN PENYALURAN BANTUAN</p>
    </div>

    <div class="info">
        <p><strong>Periode:</strong> <?= $filters['start_date'] ? date('d/m/Y', strtotime($filters['start_date'])) : 'Semua' ?> s/d <?= $filters['end_date'] ? date('d/m/Y', strtotime($filters['end_date'])) : 'Semua' ?></p>
        <p><strong>Tanggal Cetak:</strong> <?= date('d/m/Y H:i:s') ?></p>
        <p><strong>Total Penyaluran:</strong> <?= count($penyaluran) ?></p>
        <p><strong>Penerima Terbantu:</strong> <?= count(array_unique(array_column($penyaluran, 'penerima_id'))) ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 40px;">No</th>
                <th style="width: 90px;">Tanggal</th>
                <th>Kampanye</th>
                <th>Penerima</th>
                <th class="text-right" style="width: 130px;">Jumlah (Rp)</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($penyaluran)): ?>
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data</td>
                </tr>
            <?php else: ?>
                <?php $no = 1;
                foreach ($penyaluran as $p): ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td><?= date('d/m/Y', strtotime($p['tanggal_penyaluran'])) ?></td>
                        <td><?= esc($p['kampanye_judul']) ?></td>
                        <td><?= esc($p['penerima_nama']) ?></td>
                        <td class="text-right"><?= number_format($p['jumlah_disalurkan'], 0, ',', '.') ?></td>
                        <td><?= esc($p['keterangan'] ?? '-') ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr class="total-row">
                    <td colspan="4" class="text-right"><strong>TOTAL</strong></td>
                    <td class="text-right"><strong>Rp <?= number_format($total, 0, ',', '.') ?></strong></td>
                    <td></td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="footer">
        <p>Padang, <?= date('d F Y') ?></p>
        <p style="margin-top: 60px;"><strong>Administrator</strong></p>
    </div>
</body>

</html>