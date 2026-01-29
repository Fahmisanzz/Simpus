<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk #<?= str_pad($payment['id'], 6, '0', STR_PAD_LEFT) ?></title>
    <style>
        @page {
            margin: 0;
            size: 58mm auto;
            /* Thermal paper width */
        }

        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 11px;
            margin: 0;
            padding: 20px 0;
            background: #e9ecef;
            /* Darker bg for contrast in popup */
            color: #000;
            display: flex;
            justify-content: center;
            min-height: 100vh;
        }

        .container {
            width: 58mm;
            background: #fff;
            padding: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin: auto;
            /* Center vertical/horizontal */
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .text-left {
            text-align: left;
        }

        .bold {
            font-weight: bold;
        }

        .header {
            margin-bottom: 15px;
            text-align: center;
        }

        .header h2 {
            font-size: 16px;
            margin: 0 0 5px 0;
            text-transform: uppercase;
            font-weight: 900;
        }

        .header p {
            margin: 2px 0;
            font-size: 10px;
        }

        .divider {
            border-top: 1px dashed #000;
            margin: 8px 0;
        }

        .double-divider {
            border-top: 1px dashed #000;
            border-bottom: 1px dashed #000;
            height: 2px;
            margin: 8px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 2px 0;
            vertical-align: top;
        }

        .info-table td:first-child {
            white-space: nowrap;
            padding-right: 5px;
            width: 60px;
        }

        .item-row td {
            padding-bottom: 4px;
        }

        .total-section {
            margin-top: 5px;
        }

        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 10px;
        }

        .no-print {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }

        @media print {
            body {
                background: none;
                display: block;
                padding: 0;
                min-height: auto;
            }

            .container {
                width: 100%;
                box-shadow: none;
                padding: 0;
                margin: 0;
            }

            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body onload="window.print()">

    <div class="container">
        <!-- Action Buttons -->
        <div class="no-print" style="text-align:center; padding-bottom:10px;">
            <button onclick="window.print()"
                style="background:#2c3e50; color:#fff; border:none; padding:8px 15px; border-radius:4px; cursor:pointer; margin-right:5px;">
                &#128438; CETAK
            </button>
            <button onclick="window.close()"
                style="background:#e74c3c; color:#fff; border:none; padding:8px 15px; border-radius:4px; cursor:pointer;">
                &#10006; TUTUP
            </button>
        </div>

        <div class="header">
            <h2 class="bold">SIMPUS</h2>
            <p class="bold">UPT PUSKESMAS SEHAT SEJAHTERA</p>
            <p>Jl. Raya Soreang No. 123</p>
            <p>Telp: (022) 1234567</p>
        </div>

        <div class="double-divider"></div>

        <table class="info-table">
            <tr>
                <td>Tgl</td>
                <td>: <?= date('d/m/Y H:i', strtotime($payment['created_at'])) ?></td>
            </tr>
            <tr>
                <td>No. Struk</td>
                <td>: #<?= str_pad($payment['id'], 6, '0', STR_PAD_LEFT) ?></td>
            </tr>
            <tr>
                <td>Pasien</td>
                <td>: <?= substr($payment['nama_pasien'], 0, 18) ?></td>
            </tr>
            <tr>
                <td>No. RM</td>
                <td>: <?= $payment['no_rm'] ?></td>
            </tr>
            <tr>
                <td>Poli</td>
                <td>: <?= $payment['nama_poli'] ?></td>
            </tr>
            <tr>
                <td>Kasir</td>
                <td>: <?= $_SESSION['username'] ?? 'Admin' ?></td>
            </tr>
        </table>

        <div class="double-divider"></div>

        <table>
            <?php
            $subtotalObat = 0;
            foreach ($obats as $obat):
                $subtotalObat += $obat['subtotal'];
                ?>
                <tr class="item-row">
                    <td colspan="2">
                        <?= $obat['nama_obat'] ?> <br>
                        <span style="font-size:10px; color #333;">
                            <?= $obat['jumlah'] ?> x <?= number_format($obat['harga'], 0, ',', '.') ?>
                        </span>
                    </td>
                    <td class="text-right" style="vertical-align:bottom;">
                        <?= number_format($obat['subtotal'], 0, ',', '.') ?>
                    </td>
                </tr>
            <?php endforeach; ?>

            <?php
            // Calculate Jasa dynamically
            $total = $payment['total_biaya'];
            $jasa = $total - $subtotalObat;
            if ($jasa > 0):
                ?>
                <tr class="item-row">
                    <td colspan="2">Jasa Pelayanan & Konsultasi</td>
                    <td class="text-right"><?= number_format($jasa, 0, ',', '.') ?></td>
                </tr>
            <?php endif; ?>
        </table>

        <div class="divider"></div>

        <table class="total-section">
            <tr>
                <td class="bold" style="font-size: 14px;">TOTAL</td>
                <td class="text-right bold" style="font-size: 14px;">Rp
                    <?= number_format($payment['total_biaya'], 0, ',', '.') ?>
                </td>
            </tr>
            <tr>
                <td colspan="2" class="text-right" style="padding-top: 5px;">
                    Metode: <span class="bold"><?= strtoupper($payment['metode_bayar']) ?></span>
                </td>
            </tr>
        </table>

        <div class="divider"></div>

        <div class="footer">
            <p>-- TERIMA KASIH --</p>
            <p>Semoga Lekas Sembuh</p>
            <p style="margin-top: 10px; font-size: 9px;">Simpan struk ini sebagai bukti pembayaran yang sah.</p>
        </div>
    </div>

</body>

</html>