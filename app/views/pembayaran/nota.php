<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Nota Pembayaran -
        <?= $payment['no_rm'] ?>
    </title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 14px;
            max-width: 80mm;
            margin: 0 auto;
            padding: 10px;
        }

        .header {
            text-align: center;
            border-bottom: 1px dashed #000;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }

        .info {
            margin-bottom: 10px;
        }

        .info table {
            width: 100%;
            border-collapse: collapse;
        }

        .info td {
            vertical-align: top;
        }

        .item-list {
            width: 100%;
            border-bottom: 1px dashed #000;
            margin-bottom: 10px;
            padding-bottom: 5px;
        }

        .item-list td,
        .item-list th {
            text-align: left;
        }

        .total {
            text-align: right;
            font-weight: bold;
            margin-top: 5px;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body onload="window.print()">

    <div class="header">
        <strong>SIMPUS SEHAT SELALU</strong><br>
        Jl. Sehat No. 10 Jakarta<br>
        Telp: (021) 123-4567
    </div>

    <div class="info">
        <table>
            <tr>
                <td>No. Nota</td>
                <td>: #
                    <?= str_pad($payment['id'], 6, '0', STR_PAD_LEFT) ?>
                </td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td>:
                    <?= date('d/m/Y H:i') ?>
                </td>
            </tr>
            <tr>
                <td>Pasien</td>
                <td>:
                    <?= $payment['nama_pasien'] ?> (
                    <?= $payment['no_rm'] ?>)
                </td>
            </tr>
            <tr>
                <td>Poli</td>
                <td>:
                    <?= $payment['nama_poli'] ?>
                </td>
            </tr>
        </table>
    </div>

    <table class="item-list">
        <thead>
            <tr>
                <th>Item</th>
                <th style="text-align:right">Harga</th>
                <th style="text-align:right">Jml</th>
                <th style="text-align:right">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($obats as $obat): ?>
                <tr>
                    <td>
                        <?= $obat['nama_obat'] ?>
                    </td>
                    <td style="text-align:right">
                        <?= number_format($obat['harga'], 0, ',', '.') ?>
                    </td>
                    <td style="text-align:right">
                        <?= $obat['jumlah'] ?>
                    </td>
                    <td style="text-align:right">
                        <?= number_format($obat['subtotal'], 0, ',', '.') ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <tr>
                <td>Jasa Medis</td>
                <td style="text-align:right">50.000</td>
                <td style="text-align:right">1</td>
                <td style="text-align:right">50.000</td>
            </tr>
        </tbody>
    </table>

    <div class="total">
        TOTAL: Rp
        <?= number_format($payment['total_biaya'], 0, ',', '.') ?>
    </div>

    <div style="margin-top: 10px;">
        Metode Bayar:
        <?= htmlspecialchars($payment['metode_bayar'] ?? '-') ?>
    </div>

    <div class="footer">
        Terima Kasih atas kunjungan Anda.<br>
        Semoga Lekas Sembuh.
    </div>

    <div class="no-print" style="margin-top: 20px; text-align: center;">
        <a href="<?= base_url('?page=pembayaran') ?>"
            style="padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px;">Kembali
            ke Kasir</a>
        <a href="<?= base_url('?page=pembayaran&action=cetak&id=' . $payment['id']) ?>" target="_blank"
            style="padding: 10px 20px; background: #28a745; color: white; text-decoration: none; border-radius: 5px; margin-left: 10px;">Download
            PDF</a>
    </div>

</body>

</html>