<!DOCTYPE html>
<html lang="id">

<head>
    <?php
    if (!function_exists('base_url')) {
        header("Location: ../../../?page=display&action=farmasi");
        exit;
    }
    ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display Farmasi - Simpus Digital</title>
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
            --primary: #10b981;
            --primary-dark: #059669;
            --bg: #f0fdf4;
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
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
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
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            border-bottom: 4px solid var(--primary);
            flex-shrink: 0;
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
            color: var(--primary);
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
            background: #d1fae5;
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
            font-size: 20px;
            font-weight: 600;
            color: var(--text-muted);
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
            font-size: 28px;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 14px;
        }

        .call-action {
            color: var(--primary);
            font-weight: 600;
            font-size: 16px;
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
            background: #d1fae5;
            color: var(--primary);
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
            color: var(--primary);
            font-weight: 600;
        }

        .live-dot::before {
            content: '';
            width: 8px;
            height: 8px;
            background: var(--primary);
            border-radius: 50%;
            animation: blink 1.5s infinite;
        }

        @keyframes blink {
            50% {
                opacity: 0.4;
            }
        }

        /* Queue Grid */
        .queue-grid {
            display: flex;
            gap: 12px;
            overflow-x: auto;
            padding-bottom: 6px;
        }

        .queue-grid::-webkit-scrollbar {
            height: 5px;
        }

        .queue-grid::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        .queue-card {
            min-width: 160px;
            background: #f0fdf4;
            border: 1px solid #d1fae5;
            border-radius: 10px;
            padding: 12px;
            flex-shrink: 0;
        }

        .queue-card.paid {
            background: white;
            border: 2px solid var(--primary);
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.15);
        }

        .qc-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 6px;
            gap: 6px;
        }

        .qc-name {
            font-size: 11px;
            font-weight: 700;
            color: var(--text);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .qc-status {
            font-size: 8px;
            font-weight: 700;
            padding: 2px 5px;
            border-radius: 4px;
            background: #fef3c7;
            color: #d97706;
            white-space: nowrap;
        }

        .queue-card.paid .qc-status {
            background: #d1fae5;
            color: var(--primary);
        }

        .qc-number {
            font-size: 28px;
            font-weight: 800;
            color: var(--primary);
            text-align: center;
            line-height: 1.2;
            margin: 4px 0;
        }

        .qc-patient {
            font-size: 10px;
            color: var(--text-muted);
            text-align: center;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Overlay */
        #overlay {
            position: fixed;
            inset: 0;
            background: rgba(5, 150, 105, 0.95);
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
            background: white;
            color: var(--primary);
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
                box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.7);
            }

            50% {
                transform: scale(1.05);
                box-shadow: 0 0 0 20px rgba(255, 255, 255, 0);
            }
        }

        #overlay h2 {
            font-weight: 800;
            margin-bottom: 6px;
            font-size: 20px;
        }

        #overlay p {
            opacity: 0.9;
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
            <div class="brand-icon"><i class="fas fa-pills"></i></div>
            <div>
                <h1>FARMASI / APOTEK</h1>
                <span>Pengambilan Obat & Pembayaran</span>
            </div>
        </div>
        <div>
            <div class="clock" id="clock">00:00:00</div>
            <div class="date" id="date">Loading...</div>
        </div>
    </header>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Left: Call Display -->
        <div class="call-card">
            <div class="empty-state" id="empty-state">
                <i class="fas fa-prescription-bottle"></i>
                <h2>Belum Ada Panggilan</h2>
                <p>Menunggu pasien untuk pengambilan obat</p>
            </div>
            <div class="active-state" id="active-state">
                <span class="call-badge">Silahkan Ke Farmasi</span>
                <div class="call-poli" id="call-poli">POLI UMUM</div>
                <div class="call-patient" id="call-patient">Nama Pasien</div>
                <div class="call-number" id="call-number">A001</div>
                <div class="call-action"><i class="fas fa-arrow-right"></i> Ambil Obat & Lakukan Pembayaran</div>
            </div>
        </div>

        <!-- Right: Sidebar -->
        <aside class="sidebar">
            <div class="widget">
                <div class="widget-title"><i class="fas fa-chart-line"></i> Statistik Hari Ini</div>
                <div class="stat-row">
                    <span class="stat-label">Menunggu</span>
                    <span class="stat-value highlight" id="total-waiting">0</span>
                </div>
                <div class="stat-row">
                    <span class="stat-label">Selesai</span>
                    <span class="stat-value" id="total-completed">0</span>
                </div>
                <div class="stat-row">
                    <span class="stat-label">Status</span>
                    <span class="stat-badge">Online</span>
                </div>
            </div>
            <div class="widget">
                <div class="widget-title"><i class="fas fa-info-circle"></i> Informasi</div>
                <div class="info-item">
                    <div class="info-label">Jam Layanan</div>
                    <div class="info-value">07:30 - 14:00 WIB</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Loket Farmasi</div>
                    <div class="info-value">Loket 1 & 2</div>
                </div>
            </div>
        </aside>
    </div>

    <!-- Bottom Panel -->
    <div class="bottom-panel">
        <div class="panel-header">
            <div class="panel-title"><i class="fas fa-list" style="color: var(--primary)"></i> Antrian Farmasi</div>
            <div class="live-dot">Realtime</div>
        </div>
        <div class="queue-grid" id="queue-grid"></div>
    </div>

    <script>
        const synth = window.speechSynthesis;
        let lastId = null;
        let lastUpdatedAt = null;
        let audioQueue = [];
        let isSpeaking = false;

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
            fetch('<?= base_url("?page=display&action=farmasiData") ?>')
                .then(r => r.json())
                .then(data => {
                    updateMain(data.active);
                    updateStats(data.stats);
                    updateQueue(data.queue);
                })
                .catch(e => console.error(e));
        }

        function updateMain(active) {
            const emptyEl = document.getElementById('empty-state');
            const activeEl = document.getElementById('active-state');

            if (!active) {
                emptyEl.classList.remove('hidden');
                activeEl.classList.remove('visible');
                return;
            }

            // HIDE IF OLDER THAN 45 SECONDS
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

                const text = `Nomor antrian, ${active.no_antrian}, atas nama ${active.nama}, silahkan ke farmasi untuk mengambil obat dan melakukan pembayaran`;

                // Play twice with Bell in between
                audioQueue.push({ type: 'bell' });
                audioQueue.push({ type: 'speak', text });
                audioQueue.push({ type: 'delay', ms: 1000 });
                audioQueue.push({ type: 'bell' });
                audioQueue.push({ type: 'speak', text });
            }
        }

        function updateStats(stats) {
            if (stats) {
                document.getElementById('total-waiting').innerText = stats.total_waiting || 0;
                document.getElementById('total-completed').innerText = stats.total_completed || 0;
            }
        }

        function updateQueue(queue) {
            const grid = document.getElementById('queue-grid');
            let html = '';

            if (queue && queue.length > 0) {
                queue.forEach(q => {
                    const isPaid = q.status_bayar === 'lunas';
                    const statusText = isPaid ? 'LUNAS' : 'MENUNGGU';
                    const cardClass = isPaid ? 'paid' : '';

                    html += `
                    <div class="queue-card ${cardClass}">
                        <div class="qc-header">
                            <div class="qc-name">${q.nama_poli}</div>
                            <div class="qc-status">${statusText}</div>
                        </div>
                        <div class="qc-number">${q.no_antrian}</div>
                        <div class="qc-patient">${q.nama}</div>
                    </div>
                    `;
                });
            } else {
                html = '<div style="color:#94a3b8; margin:auto; padding: 10px;">Tidak ada antrian</div>';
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