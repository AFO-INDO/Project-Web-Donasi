<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #fff;
            color: #333;
            padding: 20px;
            max-width: 800px;
            margin: 0 auto;
        }

        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding-bottom: 20px;
            border-bottom: 2px solid #00d4aa;
            margin-bottom: 20px;
        }

        .logo h1 {
            color: #00d4aa;
            font-size: 28px;
            margin-bottom: 5px;
        }

        .logo p {
            color: #666;
            font-size: 12px;
        }

        .invoice-title {
            text-align: right;
        }

        .invoice-title h2 {
            font-size: 24px;
            color: #333;
            margin-bottom: 5px;
        }

        .invoice-title .code {
            font-family: monospace;
            background: #f5f5f5;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 14px;
        }

        .status {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 12px;
            text-transform: uppercase;
            margin-bottom: 20px;
        }

        .status.success {
            background: #d4edda;
            color: #155724;
        }

        .status.pending {
            background: #fff3cd;
            color: #856404;
        }

        .status.failed {
            background: #f8d7da;
            color: #721c24;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .info-box {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
        }

        .info-box h3 {
            font-size: 12px;
            color: #666;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .info-box p {
            margin-bottom: 5px;
            font-size: 14px;
        }

        .info-box .label {
            color: #666;
        }

        .kampanye-box {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .kampanye-box h3 {
            font-size: 12px;
            color: #666;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .kampanye-box p {
            font-size: 16px;
            color: #00d4aa;
            font-weight: 600;
        }

        .amount-box {
            background: linear-gradient(135deg, #e8f8f5, #e3f2fd);
            border: 2px solid #00d4aa;
            padding: 30px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 20px;
        }

        .amount-box .label {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .amount-box .amount {
            font-size: 32px;
            font-weight: bold;
            color: #00d4aa;
        }

        .message-box {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .message-box h3 {
            font-size: 12px;
            color: #666;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .message-box p {
            font-style: italic;
            color: #555;
        }

        .footer {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            color: #666;
            font-size: 12px;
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
    <div class="no-print" style="text-align: center; margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 30px; background: #00d4aa; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px;">
            🖨️ Cetak Invoice
        </button>
        <button onclick="window.close()" style="padding: 10px 30px; background: #666; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; margin-left: 10px;">
            ✕ Tutup
        </button>
    </div>

    <div class="invoice-header">
        <div class="logo">
            <h1>SIGAP</h1>
            <p>Sistem Informasi Galang Dana & Penyaluran</p>
        </div>
        <div class="invoice-title">
            <h2>INVOICE</h2>
            <span class="code"><?= esc($transaksi['kode_transaksi']) ?></span>
        </div>
    </div>

    <?php if ($transaksi['status'] === 'berhasil'): ?>
        <span class="status success">✓ Pembayaran Berhasil</span>
    <?php elseif ($transaksi['status'] === 'pending'): ?>
        <span class="status pending">⏳ Menunggu Verifikasi</span>
    <?php else: ?>
        <span class="status failed">✕ Pembayaran Gagal</span>
    <?php endif; ?>

    <div class="info-grid">
        <div class="info-box">
            <h3>Informasi Donatur</h3>
            <p><strong><?= esc($transaksi['donatur_nama']) ?></strong></p>
            <p><?= esc($transaksi['donatur_email']) ?></p>
            <?php if ($transaksi['donatur_telepon']): ?>
                <p><?= esc($transaksi['donatur_telepon']) ?></p>
            <?php endif; ?>
        </div>
        <div class="info-box">
            <h3>Detail Transaksi</h3>
            <p><span class="label">Tanggal:</span> <?= date('d F Y, H:i', strtotime($transaksi['tanggal_donasi'])) ?></p>
            <p><span class="label">Metode:</span> <?= esc(ucfirst($transaksi['metode_pembayaran'])) ?></p>
            <p><span class="label">Kategori:</span> <?= esc($transaksi['kategori_nama'] ?? '-') ?></p>
        </div>
    </div>

    <div class="kampanye-box">
        <h3>Donasi untuk Kampanye</h3>
        <p><?= esc($transaksi['kampanye_judul']) ?></p>
    </div>

    <div class="amount-box">
        <p class="label">Jumlah Donasi</p>
        <p class="amount">Rp <?= number_format($transaksi['jumlah_donasi'], 0, ',', '.') ?></p>
    </div>

    <?php if ($transaksi['pesan']): ?>
        <div class="message-box">
            <h3>Pesan</h3>
            <p>"<?= esc($transaksi['pesan']) ?>"</p>
        </div>
    <?php endif; ?>

    <div class="footer">
        <p>Terima kasih atas donasi Anda!</p>
        <p>Invoice ini dibuat secara otomatis oleh sistem SIGAP pada <?= date('d F Y H:i:s') ?></p>
    </div>
</body>

</html>