<!DOCTYPE html>
<html lang="id">

<head>
    <?php
    if (!function_exists('base_url')) {
        header("Location: ../../../?page=display");
        exit;
    }
    ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display Antrian - Simpus Digital</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --primary:
                <?= $activeTheme['primary'] ?? '#4361ee' ?>
            ;
            --primary-dark:
                <?= $activeTheme['dark'] ?? '#3f37c9' ?>
            ;
            --bg: #f0f2f5;
            --surface: #ffffff;
            --text: #1e293b;
            --text-muted: #64748b;
            --success: #10b981;
            --radius: 16px;
        }

        html,
        body {
            height: 100%;
            overflow: hidden;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background:
                <?= $activeTheme['bg_grad'] ?? 'linear-gradient(135deg, #f0f2f5 0%, #e0e7ff 100%)' ?>
            ;
            display: flex;
            flex-direction: column;
            padding: 16px;
            gap: 16px;
        }

        /* === HEADER === */
        .header {
            background: var(--surface);
            border-radius: var(--radius);
            padding: 14px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* === MARQUEE === */
        .skipped-marquee {
            background: #ef4444;
            color: white;
            padding: 10px 0;
            white-space: nowrap;
            overflow: hidden;
            border-radius: var(--radius);
            box-shadow: 0 4px 10px rgba(239, 68, 68, 0.2);
            display: none;
            /* Hidden by default */
        }

        .skipped-marquee.visible {
            display: block;
        }

        .marquee-content {
            display: inline-block;
            padding-left: 100%;
            animation: marquee 20s linear infinite;
            font-weight: 700;
            font-size: 16px;
        }

        @keyframes marquee {
            0% {
                transform: translate(0, 0);
            }

            100% {
                transform: translate(-100%, 0);
            }
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .brand-icon {
            width: 46px;
            height: 46px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 22px;
        }

        .brand h1 {
            font-size: 20px;
            font-weight: 800;
            color: var(--text);
        }

        .brand span {
            display: block;
            font-size: 11px;
            color: var(--primary);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .clock {
            font-size: 28px;
            font-weight: 800;
            color: var(--text);
            text-align: right;
        }

        .date {
            font-size: 12px;
            color: var(--text-muted);
            font-weight: 500;
            text-align: right;
        }

        /* === MAIN CONTENT === */
        .main-content {
            flex: 1;
            display: grid;
            grid-template-columns: 1fr 300px;
            gap: 16px;
            min-height: 0;
            overflow: hidden;
        }

        /* Left: Active Call */
        .call-card {
            background: var(--surface);
            border-radius: var(--radius);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 30px;
            overflow: hidden;
        }

        .empty-state {
            color: var(--text-muted);
        }

        .empty-state.hidden {
            display: none;
        }

        .empty-state i {
            font-size: 40px;
            opacity: 0.3;
            margin-bottom: 16px;
        }

        .empty-state h2 {
            font-size: 24px;
            color: var(--text);
            margin-bottom: 6px;
        }

        .active-state {
            display: none;
            width: 100%;
        }

        .active-state.visible {
            display: block;
        }

        .call-badge {
            display: inline-block;
            background: #e0e7ff;
            color: var(--primary);
            padding: 6px 20px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 16px;
        }

        .call-poli {
            font-size: 28px;
            font-weight: 800;
            color: var(--text);
            margin-bottom: 10px;
        }

        .call-number {
            font-size: 100px;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1;
            letter-spacing: -4px;
            margin: 10px 0;
        }

        .call-patient {
            font-size: 22px;
            font-weight: 600;
            color: var(--text-muted);
            margin-bottom: 14px;
        }

        .call-action {
            color: var(--primary);
            font-weight: 600;
            font-size: 14px;
        }

        /* Right: Sidebar */
        .sidebar {
            display: flex;
            flex-direction: column;
            gap: 16px;
            overflow: hidden;
        }

        .widget {
            background: var(--surface);
            border-radius: var(--radius);
            padding: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        }

        .widget-title {
            font-size: 12px;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .widget-title i {
            color: var(--primary);
        }

        .stat-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px dashed #e2e8f0;
        }

        .stat-row:last-child {
            border: none;
        }

        .stat-label {
            color: var(--text-muted);
            font-size: 13px;
        }

        .stat-value {
            font-weight: 700;
            color: var(--text);
            font-size: 15px;
        }

        .stat-value.highlight {
            color: var(--primary);
        }

        .stat-badge {
            background: #ecfdf5;
            color: var(--success);
            padding: 3px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
        }

        .info-item {
            margin-bottom: 10px;
        }

        .info-label {
            font-size: 10px;
            color: var(--text-muted);
            text-transform: uppercase;
            font-weight: 700;
            margin-bottom: 2px;
        }

        .info-value {
            font-weight: 700;
            color: var(--text);
            font-size: 13px;
        }

        /* === BOTTOM PANEL === */
        .bottom-panel {
            background: var(--surface);
            border-radius: var(--radius);
            padding: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            flex-shrink: 0;
        }

        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .panel-title {
            font-size: 13px;
            font-weight: 800;
            color: var(--text);
            text-transform: uppercase;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .live-dot {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            color: var(--success);
            font-weight: 600;
        }

        .live-dot::before {
            content: '';
            width: 8px;
            height: 8px;
            background: var(--success);
            border-radius: 50%;
            animation: blink 1.5s infinite;
        }

        @keyframes blink {
            50% {
                opacity: 0.4;
            }
        }

        /* Poli Grid */
        .poli-grid {
            display: flex;
            gap: 12px;
            overflow-x: auto;
            padding-bottom: 6px;
        }

        .poli-grid::-webkit-scrollbar {
            height: 5px;
        }

        .poli-grid::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        .poli-card {
            min-width: 140px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px;
            flex-shrink: 0;
        }

        .poli-card.active {
            background: white;
            border: 2px solid var(--primary);
            box-shadow: 0 6px 16px rgba(67, 97, 238, 0.15);
        }

        .poli-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 6px;
            gap: 6px;
        }

        .poli-name {
            font-size: 10px;
            font-weight: 700;
            color: var(--text);
            text-transform: uppercase;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .poli-status {
            font-size: 8px;
            font-weight: 700;
            padding: 2px 5px;
            border-radius: 4px;
            background: #e2e8f0;
            color: var(--text-muted);
            white-space: nowrap;
        }

        .poli-card.active .poli-status {
            background: #dbeafe;
            color: var(--primary);
        }

        .poli-number {
            font-size: 32px;
            font-weight: 800;
            color: #cbd5e1;
            text-align: center;
            line-height: 1.2;
        }

        .poli-card.active .poli-number {
            color: var(--primary);
        }

        .poli-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 10px;
            color: var(--text-muted);
            border-top: 1px dashed #e2e8f0;
            padding-top: 6px;
            margin-top: 6px;
        }

        .poli-count {
            font-weight: 700;
            color: var(--text);
            background: #f1f5f9;
            padding: 2px 6px;
            border-radius: 8px;
            font-size: 10px;
        }

        /* Overlay */
        #overlay {
            position: fixed;
            inset: 0;
            background: rgba(30, 41, 59, 0.95);
            z-index: 9999;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            cursor: pointer;
        }

        #overlay.hidden {
            display: none;
        }

        .overlay-icon {
            width: 70px;
            height: 70px;
            background: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin-bottom: 20px;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(67, 97, 238, 0.7);
            }

            50% {
                transform: scale(1.05);
                box-shadow: 0 0 0 20px rgba(67, 97, 238, 0);
            }
        }

        #overlay h2 {
            font-weight: 800;
            margin-bottom: 6px;
            font-size: 20px;
        }

        #overlay p {
            opacity: 0.7;
            font-size: 14px;
        }
    </style>
</head>

<body>
    <!-- Overlay -->
    <div id="overlay" onclick="startDisplay()">
        <div class="overlay-icon"><i class="fas fa-play"></i></div>
        <h2>Klik Layar Untuk Memulai</h2>
        <p>Mengaktifkan Audio & Realtime Update</p>
    </div>

    <!-- Header -->
    <header class="header">
        <div class="brand">
            <div class="brand-icon"><i class="fas fa-hospital-user"></i></div>
            <div>
                <h1><?= isset($_GET['poli_id']) ? $title : 'SIMPUS DIGITAL' ?></h1>
                <span><?= isset($_GET['poli_id']) ? 'Sistem Antrian Poli' : 'Sistem Antrian Terpadu' ?></span>
            </div>
        </div>
        <div>
            <div class="clock" id="clock">00:00:00</div>
            <div class="date" id="date">Loading...</div>
        </div>
    </header>

    <!-- Skipped Queue Marquee -->
    <div class="skipped-marquee" id="skipped-marquee">
        <div class="marquee-content" id="marquee-text"></div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Left: Call Display -->
        <div class="call-card">
            <div class="empty-state" id="empty-state">
                <i class="fas fa-mug-hot"></i>
                <h2>Belum Ada Panggilan</h2>
                <p>Silahkan tunggu nomor antrian Anda dipanggil</p>
            </div>
            <div class="active-state" id="active-state">
                <span class="call-badge">Sedang Memanggil</span>
                <div class="call-poli" id="call-poli">POLI UMUM</div>
                <div class="call-number" id="call-number">A001</div>
                <div class="call-patient" id="call-patient">Nama Pasien</div>
                <div class="call-action"><i class="fas fa-arrow-right"></i> Silahkan Masuk Ke Ruangan</div>
            </div>
        </div>

        <!-- Right: Sidebar -->
        <aside class="sidebar">
            <div class="widget">
                <div class="widget-title"><i class="fas fa-server"></i> Status Sistem</div>
                <div class="stat-row">
                    <span class="stat-label">Server</span>
                    <span class="stat-badge">Online</span>
                </div>
                <div class="stat-row">
                    <span class="stat-label">Total Antrian</span>
                    <span class="stat-value" id="total-antrian">0</span>
                </div>
                <div class="stat-row">
                    <span class="stat-label"><?= isset($_GET['poli_id']) ? 'Sisa Antrian' : 'Poli Aktif' ?></span>
                    <span class="stat-value highlight" id="total-poli">0</span>
                </div>
            </div>
            <div class="widget">
                <div class="widget-title"><i class="fas fa-info-circle"></i> Informasi</div>
                <div class="info-item">
                    <div class="info-label">Jam Layanan</div>
                    <div class="info-value">07:30 - 14:00 WIB</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Customer Service</div>
                    <div class="info-value">0812-3456-7890</div>
                </div>
            </div>
        </aside>
    </div>

    <!-- Bottom Panel -->
    <div class="bottom-panel">
        <div class="panel-header">
            <div class="panel-title"><i class="fas fa-th-large" style="color: var(--primary)"></i> Monitor Antrian Poli
            </div>
            <div class="live-dot">Realtime</div>
        </div>
        <div class="poli-grid" id="poli-grid"></div>
    </div>

    <script>
        const synth = window.speechSynthesis;
        let lastId = null;
        let lastUpdatedAt = null;
        let audioQueue = [];
        let isSpeaking = false;
        const poliId = "<?= $_GET['poli_id'] ?? '' ?>";

        function startDisplay() {
            document.getElementById('overlay').classList.add('hidden');
            const u = new SpeechSynthesisUtterance("");
            synth.speak(u);

            setInterval(updateClock, 1000);
            updateClock();
            setInterval(fetchData, 2000);
            fetchData();
            setInterval(processAudioQueue, 200);
        }

        function updateClock() {
            const now = new Date();
            document.getElementById('clock').innerText = now.toLocaleTimeString('id-ID', { hour12: false });
            document.getElementById('date').innerText = now.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
        }

        function fetchData() {
            let url = '<?= base_url("?page=display&action=data") ?>';
            if (poliId) {
                url += '&poli_id=' + poliId;
            }

            fetch(url)
                .then(r => r.json())
                .then(data => {
                    updateMain(data.active);
                    updateStats(data.poli_stats);
                    updateGrid(data.poli_stats);
                    updateSkipped(data.skipped);
                })
                .catch(e => console.error(e));
        }

        function updateSkipped(skipped) {
            const marquee = document.getElementById('skipped-marquee');
            const content = document.getElementById('marquee-text');

            if (skipped && skipped.length > 0) {
                let text = "⚠️ PERHATIAN: Antrian Berikut TELEWAT: ";
                skipped.forEach(s => {
                    text += `[ ${s.no_antrian} - ${s.nama} (${s.nama_poli}) ]   `;
                });
                text += "Silahkan melapor ke LOKET untuk aktivasi ulang. ";

                content.innerText = text;
                marquee.classList.add('visible');
            } else {
                marquee.classList.remove('visible');
            }
        }

        function updateMain(active) {
            const emptyEl = document.getElementById('empty-state');
            const activeEl = document.getElementById('active-state');

            if (!active) {
                emptyEl.classList.remove('hidden');
                activeEl.classList.remove('visible');
                return;
            }

            // HIDE IF OLDER THAN 45 SECONDS (Audio usually takes ~15-20s)
            // This prevents the display from sticking forever until payment
            if (active.seconds_ago > 45) {
                emptyEl.classList.remove('hidden');
                activeEl.classList.remove('visible');
                return;
            }

            emptyEl.classList.add('hidden');
            activeEl.classList.add('visible');

            document.getElementById('call-poli').innerText = active.nama_poli;
            document.getElementById('call-number').innerText = active.no_antrian;
            document.getElementById('call-patient').innerText = active.nama;

            // Trigger if ID changed OR UpdatedAt changed (Re-call)
            if (active.id !== lastId || active.updated_at !== lastUpdatedAt) {
                lastId = active.id;
                lastUpdatedAt = active.updated_at;

                const text = `Nomor antrian, ${active.no_antrian}, atas nama ${active.nama}, silahkan menuju ${active.nama_poli}`;

                // Play twice with Bell in between
                audioQueue.push({ type: 'bell' });
                audioQueue.push({ type: 'speak', text });
                audioQueue.push({ type: 'delay', ms: 1000 }); // Add explicit delay so browser doesn't skip
                audioQueue.push({ type: 'bell' });
                audioQueue.push({ type: 'speak', text });
            }
        }

        function updateStats(stats) {
            if (poliId) {
                // If specific poli, show only its stats
                const myPoli = stats.find(s => s.id_poli == poliId);
                const sisa = myPoli ? parseInt(myPoli.sisa_antrian || 0) : 0;

                document.getElementById('total-poli').innerText = sisa; // Reused element for "Sisa Antrian"
                document.getElementById('total-antrian').innerText = sisa;

            } else {
                // All polis
                document.getElementById('total-poli').innerText = stats.length;
                let total = 0;
                stats.forEach(s => total += parseInt(s.sisa_antrian || 0));
                document.getElementById('total-antrian').innerText = total;
            }
        }

        function updateGrid(stats) {
            const grid = document.getElementById('poli-grid');
            let html = '';

            stats.forEach(p => {
                const hasCall = p.called_queue && p.called_queue !== '';
                const activeClass = hasCall ? 'active' : '';
                const num = hasCall ? p.called_queue : '-';
                const status = hasCall ? 'MEMANGGIL' : 'MENUNGGU';

                html += `
                <div class="poli-card ${activeClass}">
                    <div class="poli-header">
                        <div class="poli-name">${p.nama_poli}</div>
                        <div class="poli-status">${status}</div>
                    </div>
                    <div class="poli-number">${num}</div>
                    <div class="poli-footer">
                        <span>Sisa Antrian</span>
                        <span class="poli-count">${p.sisa_antrian}</span>
                    </div>
                </div>
                `;
            });

            if (stats.length === 0) {
                html = '<div style="color:#94a3b8; margin:auto; padding: 10px;">Tidak ada poli aktif</div>';
            }

            grid.innerHTML = html;
        }

        function processAudioQueue() {
            if (isSpeaking || audioQueue.length === 0) return;

            const item = audioQueue.shift();
            isSpeaking = true;

            if (item.type === 'bell') {
                const bell = new Audio('https://assets.mixkit.co/sfx/preview/mixkit-airport-announcement-ding-1568.mp3');
                bell.volume = 0.7;
                bell.onended = () => { isSpeaking = false; };
                bell.onerror = () => { isSpeaking = false; };
                bell.play().catch(() => isSpeaking = false);
            } else if (item.type === 'delay') {
                setTimeout(() => { isSpeaking = false; }, item.ms);
            } else {
                const u = new SpeechSynthesisUtterance(item.text);
                u.lang = 'id-ID';
                u.rate = 0.85;
                u.onend = () => isSpeaking = false;
                u.onerror = () => isSpeaking = false;
                synth.speak(u);
            }
        }
    </script>
</body>

</html>