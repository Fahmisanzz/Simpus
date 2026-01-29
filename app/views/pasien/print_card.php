<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu Pasien - <?= $pasien['nama'] ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* ID-1 Card Size: 85.60mm x 53.98mm */
        @page {
            size: auto;
            margin: 0;
        }

        :root {
            --primary-gradient: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
            --secondary-color: #3b82f6;
            --accent-color: #f59e0b;
            --text-dark: #1f2937;
            --text-light: #6b7280;
            --white: #ffffff;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f3f4f6;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 40px 0;
            /* Add padding for vertical scroll */
        }

        .container {
            width: 100%;
            display: flex;
            flex-direction: column;
            /* VERTICAL STACK */
            align-items: center;
            gap: 30px;
            /* SPACE BETWEEN CARDS */
        }

        .card-container {
            width: 85.6mm;
            height: 54mm;
            background: #fff;
            border-radius: 3.18mm;
            overflow: hidden;
            position: relative;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            display: flex;
            flex-direction: column;

            /* Print Specifics for the Card Itself */
            page-break-inside: avoid;
        }

        /* Decorative Background Elements */
        .bg-pattern {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: radial-gradient(#e5e7eb 1px, transparent 1px);
            background-size: 4mm 4mm;
            opacity: 0.5;
            z-index: 0;
        }

        .card-header {
            background: var(--primary-gradient);
            height: 14mm;
            display: flex;
            align-items: center;
            padding: 0 4mm;
            position: relative;
            z-index: 1;
        }

        .header-content {
            display: flex;
            align-items: center;
            width: 100%;
            gap: 3mm;
        }

        .logo-box {
            width: 8mm;
            height: 8mm;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 2mm;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 10pt;
            backdrop-filter: blur(5px);
        }

        .header-text {
            color: #fff;
            flex-grow: 1;
        }

        .header-text h1 {
            font-size: 9pt;
            font-weight: 800;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-bottom: 1px;
        }

        .header-text p {
            font-size: 5pt;
            opacity: 0.9;
            font-weight: 500;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .card-body {
            flex-grow: 1;
            padding: 4mm 5mm;
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: row;
        }

        .patient-info {
            flex-grow: 1;
        }

        .patient-name {
            font-size: 10pt;
            font-weight: 800;
            color: #111827;
            text-transform: uppercase;
            margin-bottom: 2mm;
            line-height: 1.2;
        }

        .info-grid {
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 1mm 3mm;
        }

        .info-label {
            font-size: 5.5pt;
            color: #6b7280;
            font-weight: 600;
            text-transform: uppercase;
        }

        .info-value {
            font-size: 6pt;
            color: #374151;
            font-weight: 600;
        }

        .card-footer {
            height: 14mm;
            background: #fff;
            border-top: 1px dashed #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 5mm;
            position: relative;
            z-index: 1;
        }

        .barcode-section {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .barcode-img {
            height: 9mm;
            max-width: 100%;
            object-fit: contain;
        }

        .rm-text {
            font-size: 6pt;
            font-family: monospace;
            font-weight: 700;
            color: #374151;
            letter-spacing: 1px;
            margin-top: 1px;
            text-align: center;
        }

        .qr-placeholder {
            width: 10mm;
            height: 10mm;
            background: #f3f4f6;
            border-radius: 1mm;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14pt;
            color: #d1d5db;
        }

        /* Print Controls */
        .controls {
            position: fixed;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 15px;
            background: #fff;
            padding: 15px 25px;
            border-radius: 50px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            z-index: 1000;
        }

        .btn {
            border: none;
            padding: 10px 20px;
            border-radius: 25px;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-secondary {
            background: #f3f4f6;
            color: #4b5563;
        }

        @media print {
            body {
                background-color: #fff;
                display: block;
                padding: 0;
                margin: 0;
                -webkit-print-color-adjust: exact;
            }

            .container {
                width: 100%;
                display: flex; /* Flex works in print for modern browsers */
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 10mm; /* Gap between cards */
                padding-top: 10mm;
            }

            .controls { display: none; }

            .card-container {
                border-radius: 3.18mm !important;
                border: 1px dashed #d1d5db; /* Cut guide */
                box-shadow: none;
                margin: 0; /* Let flex handle spacing */
                page-break-inside: avoid;
            }

            /* No forced page break, just stack them */
            .back-side {
                page-break-before: auto;
            }

            @page {
                size: A4 portrait; /* Explicitly suggest A4 */
                margin: 0;
            }
        }
    </style>
</head>

<body>

    <div class="container">
        <!-- Front Side -->
        <div class="card-container" id="card-front">
            <div class="bg-pattern"></div>

            <div class="card-header">
                <div class="header-content">
                    <div class="logo-box">
                        <i class="fas fa-hospital-user"></i>
                    </div>
                    <div class="header-text">
                        <h1>SIMPUS DIGITAL</h1>
                        <p>Kartu Identitas Berobat</p>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div class="patient-info">
                    <div class="patient-name">
                        <?= substr(strtoupper($pasien['nama']), 0, 25) ?><?= strlen($pasien['nama']) > 25 ? '...' : '' ?>
                    </div>

                    <div class="info-grid">
                        <div class="info-label">Tgl Lahir</div>
                        <div class="info-value">: <?= date('d/m/Y', strtotime($pasien['tgl_lahir'])) ?></div>

                        <div class="info-label">Jns Kelamin</div>
                        <div class="info-value">: <?= $pasien['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan' ?>
                        </div>

                        <div class="info-label">Alamat</div>
                        <div class="info-value" style="line-height: 1.1;">:
                            <?= strlen($pasien['alamat']) > 40 ? substr($pasien['alamat'], 0, 40) . '...' : $pasien['alamat'] ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer">
                <!-- QR Placeholder (Front) -->
                <div class="qr-placeholder" style="border:none; background:none;">
                    <!-- Empty on front, or maybe logo -->
                    <i class="fas fa-heartbeat" style="color:var(--primary-color); opacity:0.2;"></i>
                </div>

                <!-- Barcode Right -->
                <div class="barcode-section">
                    <?php
                    // Robust Barcode Logic with Sanitization
                    $safeRm = preg_replace('/[^A-Za-z0-9\-_]/', '', $pasien['no_rm']);
                    $barcodePath = 'public/uploads/barcodes/' . $safeRm . '.png';
                    $fullPath = __DIR__ . '/../../../' . $barcodePath;

                    // Attempt regeneration if missing
                    if (!file_exists($fullPath)) {
                        $helperPath = __DIR__ . '/../../Helpers/BarcodeHelper.php';
                        if (file_exists($helperPath)) {
                            require_once $helperPath;
                            if (class_exists('App\Helpers\BarcodeHelper')) {
                                \App\Helpers\BarcodeHelper::generate($pasien['no_rm']);
                            }
                        }
                    }

                    $barcodeUrl = base_url($barcodePath) . '?v=' . time();
                    ?>

                    <img src="<?= $barcodeUrl ?>" alt="<?= $pasien['no_rm'] ?>" class="barcode-img"
                        onerror="this.style.display='none'; this.nextElementSibling.innerHTML='Barcode Error';">

                    <div class="rm-text"><?= $pasien['no_rm'] ?></div>
                </div>
            </div>
        </div>

        <!-- Back Side (Redesigned) -->
        <!-- Back Side (Redesigned) -->
        <div class="card-container back-side" id="card-back">
            <div class="bg-pattern"></div>

            <!-- Back Header -->
            <div class="card-header"
                style="height: 10mm; justify-content: center; background: var(--primary-gradient);">
                <div class="header-text" style="flex-grow: 0; text-align: center;">
                    <h1 style="font-size: 8pt; letter-spacing: 2px;">KARTU PASIEN</h1>
                </div>
            </div>

            <!-- Back Body (Flex Row) -->
            <div
                style="flex-grow: 1; display: flex; flex-direction: row; padding: 4mm 6mm; position: relative; z-index: 2;">

                <!-- Left: Terms -->
                <div
                    style="flex: 1; display: flex; flex-direction: column; justify-content: center; padding-right: 10px;">
                    <h4
                        style="font-size: 6pt; font-weight: 800; color: #1e293b; margin-bottom: 6px; text-transform: uppercase;">
                        KETENTUAN:</h4>
                    <ul
                        style="font-size: 5pt; color: #64748b; line-height: 1.4; padding-left: 10px; margin: 0; list-style-type: square;">
                        <li style="margin-bottom: 2px;">Wajib dibawa saat berobat.</li>
                        <li style="margin-bottom: 2px;">Tidak dapat dipindah tangankan.</li>
                        <li style="margin-bottom: 2px;">Jika hilang, lapor petugas.</li>
                        <li>Scan QR untuk riwayat medis.</li>
                    </ul>
                </div>

                <!-- Right: QR Code (Bottom Right) -->
                <div
                    style="width: 25mm; display: flex; flex-direction: column; align-items: flex-end; justify-content: flex-end;">
                    <div
                        style="background: white; padding: 4px; border-radius: 6px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 2px;">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=<?= urlencode($pasien['no_rm']) ?>&color=0f172a"
                            alt="QR Code" style="width: 22mm; height: 22mm; display: block;">
                    </div>
                    <div style="font-size: 4.5pt; font-weight: 700; color: #94a3b8; text-align: center; width: 100%;">
                        SCAN ME</div>
                </div>

            </div>

            <!-- Back Footer -->
            <div class="card-footer"
                style="height: 6mm; background: #f1f5f9; justify-content: center; border-top: none;">
                <div style="font-size: 5pt; color: #94a3b8; font-weight: 700; letter-spacing: 1px;">
                    WWW.SIMPUS-DIGITAL.COM
                </div>
            </div>
        </div>
    </div>

    <div class="controls">
        <button class="btn btn-secondary" onclick="window.close()">
            <i class="fas fa-times"></i> Tutup
        </button>
        <button class="btn btn-primary" onclick="window.print()">
            <i class="fas fa-print"></i> Cetak Bolak-Balik
        </button>
    </div>

</html>