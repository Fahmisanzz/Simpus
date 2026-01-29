<!DOCTYPE html>
<html lang="id">

<head>
    <?php
    if (!function_exists('base_url')) {
        // Direct access detected, redirect to controller
        header("Location: ../../../?page=display");
        exit;
    }
    ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?= $title ?? 'Pilih Display Poli' ?>
    </title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4361ee;
            --primary-dark: #3f37c9;
            --bg: #f0f2f5;
            --surface: #ffffff;
            --text: #1e293b;
            --text-muted: #64748b;
            --radius: 16px;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #f0f2f5 0%, #e0e7ff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            max-width: 1000px;
            width: 100%;
            text-align: center;
        }

        .header {
            margin-bottom: 40px;
        }

        .header h1 {
            font-size: 32px;
            font-weight: 800;
            color: var(--text);
            margin-bottom: 10px;
        }

        .header p {
            color: var(--text-muted);
            font-size: 18px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
        }

        .card {
            background: var(--surface);
            border-radius: var(--radius);
            padding: 30px;
            text-decoration: none;
            color: var(--text);
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 16px;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            border: 2px solid var(--primary);
        }

        .icon {
            width: 80px;
            height: 80px;
            background: #ffffff;
            border: 2px solid var(--primary);
            color: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            transition: all 0.3s ease;
        }

        .card:hover .icon {
            background: var(--primary);
            color: white;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .card h3 {
            font-size: 20px;
            font-weight: 700;
        }

        .stats {
            display: flex;
            gap: 16px;
            margin-top: 10px;
        }

        .stat-item {
            background: #f1f5f9;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
        }

        .stat-item b {
            color: var(--text);
            font-size: 14px;
            display: block;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>Pilih Display Poli</h1>
            <p>Silahkan pilih poli yang ingin ditampilkan di layar ini</p>
        </div>

        <div class="grid">
            <a href="<?= base_url('?page=display&mode=global') ?>" class="card">
                <div class="icon"
                    style="background:linear-gradient(135deg, var(--primary), var(--primary-dark)); color:white">
                    <i class="fas fa-layer-group"></i>
                </div>
                <h3>Display Utama</h3>
                <div class="stats">
                    <div class="stat-item" style="color:var(--text); background:transparent; padding-left:0">
                        Gabungan Semua Poli
                    </div>
                </div>
            </a>

            <?php foreach ($poliList as $poli):
                $tIdx = $poli['id_poli'] % count($themes);
                $theme = $themes[$tIdx];
                ?>
                <a href="<?= base_url('?page=display&poli_id=' . $poli['id_poli']) ?>" class="card"
                    style="--primary: <?= $theme['primary'] ?>; --primary-dark: <?= $theme['dark'] ?>;">
                    <div class="icon">
                        <i class="fas fa-hospital-user"></i>
                    </div>
                    <h3>
                        <?= htmlspecialchars($poli['nama_poli']) ?>
                    </h3>
                    <div class="stats">
                        <div class="stat-item">
                            <b>
                                <?= $poli['sisa_antrian'] ?>
                            </b> Antrian
                        </div>
                        <?php if ($poli['called_queue']): ?>
                            <div class="stat-item"
                                style="color: var(--primary); background: #fff; border: 1px solid var(--primary)">
                                <b>
                                    <?= $poli['called_queue'] ?>
                                </b> Dipanggil
                            </div>
                        <?php endif; ?>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</body>

</html>