<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMPUS DIGITAL - Layanan Kesehatan Masyarakat</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <style>
        :root {
            --primary: #4361ee;
            --primary-dark: #3f37c9;
            --secondary: #06b6d4;
            --accent: #f72585;
            --bg: #ffffff;
            --surface: #f8f9fa;
            --text: #1e293b;
            --text-muted: #64748b;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text);
            overflow-x: hidden;
            background: var(--bg);
        }

        /* === ANIMATIONS === */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s cubic-bezier(0.5, 0, 0, 1);
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }

        @keyframes blob-bounce {
            0% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0, 0) scale(1); }
        }

        /* === BACKGROUND BLOBS === */
        .blob-cont {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            z-index: 0;
            overflow: hidden;
            pointer-events: none;
        }

        .blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.4;
            animation: blob-bounce 10s infinite ease-in-out alternate;
        }

        .blob-1 { top: -10%; right: -10%; width: 500px; height: 500px; background: #e0e7ff; }
        .blob-2 { bottom: -10%; left: -10%; width: 600px; height: 600px; background: #ecfdf5; animation-delay: 2s; }

        /* === NAVBAR === */
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 5%;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
        }

        nav.scrolled {
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            padding: 15px 5%;
        }

        .logo {
            font-size: 24px;
            font-weight: 800;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .logo i {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 28px;
        }

        .nav-links {
            display: flex;
            gap: 30px;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--text);
            font-weight: 600;
            font-size: 15px;
            transition: color 0.3s;
        }

        .nav-links a:hover { color: var(--primary); }

        .btn-schedule {
            padding: 10px 24px;
            background: white;
            color: var(--primary);
            text-decoration: none;
            border-radius: 50px;
            font-weight: 700;
            border: 2px solid var(--primary);
            transition: all 0.3s;
        }

        .btn-schedule:hover {
            background: var(--primary);
            color: white;
        }

        /* === HERO === */
        .hero {
            padding: 180px 5% 100px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 100vh;
            position: relative;
            z-index: 1;
        }

        .hero-content {
            max-width: 600px;
            z-index: 2;
        }

        .tagline {
            display: inline-block;
            padding: 8px 16px;
            background: #e0e7ff;
            color: var(--primary);
            border-radius: 50px;
            font-weight: 700;
            font-size: 14px;
            margin-bottom: 24px;
        }

        .hero h1 {
            font-size: 64px;
            line-height: 1.1;
            margin-bottom: 24px;
            color: var(--text);
            letter-spacing: -2px;
        }

        .highlight-text {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .hero p {
            font-size: 20px;
            color: var(--text-muted);
            margin-bottom: 40px;
            line-height: 1.6;
        }

        .hero-buttons {
            display: flex;
            gap: 16px;
        }

        .btn-primary {
            padding: 14px 32px;
            background: var(--primary);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 700;
            transition: all 0.3s;
            box-shadow: 0 10px 25px rgba(67, 97, 238, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(67, 97, 238, 0.4);
            background: var(--primary-dark);
        }

        .btn-text {
            padding: 14px 32px;
            color: var(--text);
            text-decoration: none;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-text:hover { color: var(--primary); }

        .hero-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            padding: 30px;
            border-radius: 24px;
            box-shadow: 0 30px 60px rgba(0,0,0,0.1);
            border: 1px solid rgba(255,255,255,0.5);
            width: 420px;
            animation: float 6s ease-in-out infinite;
        }

        /* === SCHEDULE & SERVICES === */
        .section {
            padding: 100px 5%;
            position: relative;
        }

        .section-header {
            text-align: center;
            max-width: 700px;
            margin: 0 auto 60px;
        }

        .section-header h2 {
            font-size: 42px;
            margin-bottom: 16px;
        }
        
        .service-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }

        .service-card {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            border: 1px solid #f1f5f9;
            transition: all 0.3s;
            text-align: center;
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
            border-color: var(--primary);
        }

        .s-icon {
            width: 60px;
            height: 60px;
            background: #e0e7ff;
            color: var(--primary);
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        /* === STEPS (Alur) === */
        .steps-container {
            display: flex;
            justify-content: space-between;
            align-items: center; /* Center Vertically */
            flex-wrap: wrap; /* Allow wrapping on mobile */
            gap: 20px;
            position: relative;
        }

        /* Connecting Line */
        .steps-container::before {
            content: '';
            position: absolute;
            top: 40px; /* Adjust vertical position */
            left: 50px;
            right: 50px;
            height: 2px;
            background: #e2e8f0;
            z-index: 0;
            display: block; /* Ensure visible */
        }

        .step-item {
            position: relative;
            z-index: 1;
            text-align: center;
            flex: 1;
            min-width: 150px;
        }

        .step-num {
            width: 80px;
            height: 80px;
            background: white;
            border: 2px solid #e2e8f0;
            color: var(--text-muted);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: 700;
            margin: 0 auto 20px;
            transition: all 0.3s;
        }

        /* Active/Hover Step Style */
        .step-item:hover .step-num {
            border-color: var(--primary);
            background: var(--primary);
            color: white;
            transform: scale(1.1);
            box-shadow: 0 0 0 8px rgba(67, 97, 238, 0.1);
        }

        /* === FOOTER === */
        footer {
            background: #0f172a;
            color: white;
            padding: 80px 5% 40px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 60px;
            margin-bottom: 60px;
        }

        .footer-logo { font-size: 24px; font-weight: 800; color: white; text-decoration: none; display: block; margin-bottom: 20px;}
        .footer-logo i { color: var(--primary); }
        .footer-text { opacity: 0.7; line-height: 1.6; max-width: 300px; }
        
        .footer-links a { display: block; color: #94a3b8; text-decoration: none; margin-bottom: 12px; transition: color 0.3s; }
        .footer-links a:hover { color: white; }

        .copyright {
            border-top: 1px solid #1e293b;
            padding-top: 40px;
            text-align: center;
            color: #64748b;
            font-size: 14px;
        }

        /* Responsive */
        @media (max-width: 900px) {
            .hero { flex-direction: column; text-align: center; padding-top: 140px; }
            .hero-buttons { justify-content: center; }
            .steps-container::before { display: none; } /* Hide line on mobile */
            .steps-container { flex-direction: column; gap: 40px; }
            .step-item { width: 100%; }

            /* Mobile Nav */
            .mobile-menu-btn { display: block !important; }
            .nav-links {
                position: absolute;
                top: 100%;
                left: 0;
                width: 100%;
                background: white;
                flex-direction: column;
                padding: 30px;
                gap: 20px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.1);
                display: none;
                text-align: center;
                border-top: 1px solid #f1f5f9;
            }
            .nav-links.active { display: flex; animation: slideDown 0.3s ease; }
            .btn-schedule { display: none; } /* Hide CTA on mobile nav to save space */
        }
        
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .mobile-menu-btn {
            display: none;
            font-size: 24px;
            color: var(--primary);
            cursor: pointer;
            padding: 10px;
        }

        /* === MODALS === */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 2000;
            display: none;
            justify-content: center;
            align-items: center;
            backdrop-filter: blur(5px);
        }

        .modal-overlay.active { display: flex; animation: fadeIn 0.3s ease; }

        .modal-box {
            background: white;
            padding: 30px;
            border-radius: 20px;
            width: 90%;
            max-width: 500px;
            position: relative;
            box-shadow: 0 20px 50px rgba(0,0,0,0.2);
        }

        .close-modal {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 24px;
            color: var(--text-muted);
            cursor: pointer;
            transition: color 0.3s;
        }
        .close-modal:hover { color: var(--text); }

        #reader {
            width: 100%;
            border-radius: 12px;
            overflow: hidden;
            background: black;
        }
        
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

        .history-item {
            padding: 15px;
            border-bottom: 1px solid #f1f5f9;
        }
        .history-item:last-child { border-bottom: none; }
        .h-date { font-size: 12px; color: var(--text-muted); }
        .h-poli { font-weight: 700; color: var(--text); margin: 4px 0; }
        .h-diag { font-size: 14px; color: var(--text); background: #f1f5f9; padding: 8px; border-radius: 6px; display: inline-block; }

    </style>
</head>

<body>

    <div class="blob-cont">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
    </div>

    <!-- Navbar -->
    <nav id="navbar" class="reveal active">
        <a href="#" class="logo">
            <i class="fas fa-heartbeat"></i> SIMPUS
        </a>
        <div class="mobile-menu-btn">
            <i class="fas fa-bars"></i>
        </div>
        <div class="nav-links">
            <a href="#services">Layanan</a>
            <a href="#schedule">Jadwal</a>
            <a href="#flow">Alur</a>
            <a href="#contact">Kontak</a>
            <a href="#" onclick="openScanner(event)" style="display:flex; align-items:center; gap:8px;">
                <i class="fas fa-qrcode"></i> Scan QR
            </a>
        </div>
        <a href="#schedule" class="btn-schedule">Cek Jadwal</a>
    </nav>

    <!-- Hero -->
    <section class="hero">
        <div class="hero-content reveal active">
            <span class="tagline">🏥 Melayani Sepenuh Hati</span>
            <h1>Kesehatan Anda <br><span class="highlight-text" id="typing-text">Prioritas Kami</span></h1>
            <p>Akses layanan kesehatan terpadu dengan mudah. Cek jadwal dokter, info poli, dan alur pendaftaran dalam satu genggaman.</p>
            <div class="hero-buttons">
                <a href="#schedule" class="btn-primary">
                    <i class="fas fa-calendar-alt me-2"></i> Lihat Jadwal Dokter
                </a>
                <a href="#flow" class="btn-text">
                    <i class="fas fa-play-circle me-2" style="font-size: 24px; color: var(--primary);"></i> Panduan Pasien
                </a>
            </div>
        </div>
        
        <div class="hero-visual reveal delay-1" id="tilt-card">
            <div class="hero-card">
                 <div style="display:flex; align-items:center; margin-bottom:20px;">
                    <div style="flex:1;">
                        <h4 style="font-size:18px; margin-bottom:4px;">Poli Umum</h4>
                        <span style="font-size:12px; color:var(--text-muted);">Tersedia Hari Ini</span>
                    </div>
                    <div style="width:40px; height:40px; background:#ecfdf5; border-radius:50%; display:flex; align-items:center; justify-content:center; color:#10b981;">
                        <i class="fas fa-check"></i>
                    </div>
                 </div>
                 <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                    <span style="color:var(--text-muted); font-size:14px;">Total Kunjungan</span>
                    <span style="font-weight:700;"><span class="counter" data-target="<?= $todayVisits ?? 0 ?>">0</span> Pasien</span>
                 </div>
                 <div style="height:6px; background:#f1f5f9; border-radius:10px; overflow:hidden;">
                    <div style="width: 75%; height:100%; background:var(--primary);"></div>
                 </div>
                 <div style="margin-top:20px; padding:15px; background:#f8f9fa; border-radius:12px; font-size:13px; color:var(--text-muted); line-height:1.5;">
                    <i class="fas fa-info-circle me-2" style="color:var(--primary)"></i>
                    Pelayanan dibuka mulai pukul 07:30 - 14:00 WIB. Silahkan datang lebih awal untuk pendaftaran.
                 </div>
            </div>
        </div>
    </section>

    <!-- Service Flow -->
    <section id="flow" class="section" style="background:linear-gradient(to bottom, #fff, #f8f9fa);">
        <div class="section-header reveal">
            <h2>Alur Pendaftaran</h2>
            <p style="color:var(--text-muted);">Proses pelayanan yang mudah dan transparan untuk kenyamanan Anda.</p>
        </div>
        <div class="steps-container reveal">
            <div class="step-item">
                <div class="step-num"><i class="fas fa-registered"></i></div>
                <h3>Pendaftaran</h3>
                <p style="font-size:14px; color:var(--text-muted); margin-top:10px;">Ambil nomor antrian di loket pendaftaran.</p>
            </div>
            <div class="step-item">
                <div class="step-num"><i class="fas fa-stethoscope"></i></div>
                <h3>Pemeriksaan</h3>
                <p style="font-size:14px; color:var(--text-muted); margin-top:10px;">Menunggu panggilan di poli tujuan Anda.</p>
            </div>
            <div class="step-item">
                <div class="step-num"><i class="fas fa-pills"></i></div>
                <h3>Farmasi</h3>
                <p style="font-size:14px; color:var(--text-muted); margin-top:10px;">Pengambilan obat di loket apotek.</p>
            </div>
            <div class="step-item">
                <div class="step-num"><i class="fas fa-home"></i></div>
                <h3>Selesai</h3>
                <p style="font-size:14px; color:var(--text-muted); margin-top:10px;">Pasien diperbolehkan pulang.</p>
            </div>
        </div>
    </section>

    <!-- Schedule / Poli Grid -->
    <section id="schedule" class="section">
        <div class="section-header reveal">
            <h2>Poli & Layanan</h2>
            <p style="color:var(--text-muted);">Kami menyediakan berbagai layanan poli spesialis untuk kebutuhan kesehatan keluarga Anda.</p>
        </div>
        <div class="service-grid">
            <?php foreach ($polis as $p): ?>
            <div class="service-card reveal">
                <div class="s-icon">
                    <i class="fas fa-hospital-user"></i>
                </div>
                <h3><?= htmlspecialchars($p['nama_poli']) ?></h3>
                <p style="font-size:14px; color:var(--text-muted); margin: 10px 0 20px;">Layanan pemeriksaan dan konsultasi kesehatan terpadu.</p>
                <div style="display:inline-block; padding: 6px 16px; background:#ecfdf5; color:#10b981; border-radius:50px; font-size:12px; font-weight:700;">
                    Buka: 07:30 - 14:00
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact">
        <div class="footer-grid">
            <div>
                <a href="#" class="footer-logo"><i class="fas fa-heartbeat me-2"></i> SIMPUS</a>
                <p class="footer-text">Memberikan pelayanan kesehatan yang berkualitas, ramah, dan terjangkau bagi seluruh lapisan masyarakat.</p>
            </div>
            <div>
                <h4 style="margin-bottom:20px; font-size:18px;">Tautan Cepat</h4>
                <div class="footer-links">
                    <a href="#services">Layanan</a>
                    <a href="#schedule">Jadwal Dokter</a>
                    <a href="#flow">Alur Pendaftaran</a>
                </div>
            </div>
            <div>
                <h4 style="margin-bottom:20px; font-size:18px;">Hubungi Kami</h4>
                <div class="footer-links">
                    <a href="#"><i class="fas fa-phone me-2"></i> (021) 1234-5678</a>
                    <a href="#"><i class="fas fa-envelope me-2"></i> info@puskesmas.id</a>
                    <a href="<?= base_url('?page=auth&action=login') ?>"><i class="fas fa-lock me-2"></i> Login Staff</a>
                </div>
            </div>
        </div>
        <div class="copyright">
            &copy; 2026 Simpus Digital. Dilindungi Undang-Undang.
        </div>
    </footer>

    <!-- SCANNER MODAL -->
    <div id="scanModal" class="modal-overlay">
        <div class="modal-box" style="text-align: center;">
            <i class="fas fa-times close-modal" onclick="closeScanner()"></i>
            <h3 style="margin-bottom: 20px; font-size: 24px;">Scan Kartu Pasien</h3>
            <p style="color:var(--text-muted); margin-bottom: 20px;">Arahkan kamera ke QR Code di belakang kartu pasien.</p>
            <div id="reader"></div>
            <div id="scan-result" style="margin-top:20px; font-weight:bold; height:20px;"></div>
        </div>
    </div>

    <!-- HISTORY MODAL -->
    <div id="historyModal" class="modal-overlay">
        <div class="modal-box">
            <i class="fas fa-times close-modal" onclick="closeHistory()"></i>
            <h3 style="margin-bottom: 10px; font-size: 24px;">Riwayat Berobat</h3>
            <div id="patient-details" style="margin-bottom: 20px; background: #e0e7ff; padding: 15px; border-radius: 12px; color: var(--primary-dark);">
                <!-- Details injected here -->
            </div>
            <div id="history-list" style="max-height: 300px; overflow-y: auto;">
                <!-- List injected here -->
            </div>
        </div>
    </div>

    <script>
        // === 1. Navbar Scroll Effect ===
        window.addEventListener('scroll', () => {
            const nav = document.getElementById('navbar');
            if (window.scrollY > 50) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        });

        // === 2. Scroll Reveal Observer ===
        const observerOptions = {
            threshold: 0.1,
            rootMargin: "0px"
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

        // === 3. Typing Effect ===
        // We can rotate phrases relevant to patients
        const words = ["Prioritas Kami", "Tanggung Jawab Kami", "Kebanggaan Kami"];
        let wordIndex = 0;
        let charIndex = 0;
        let isDeleting = false;
        const typeTarget = document.getElementById('typing-text');

        function typeEffect() {
            if(!typeTarget) return; 
            const currentWord = words[wordIndex];
            
            if (isDeleting) {
                typeTarget.textContent = currentWord.substring(0, charIndex - 1);
                charIndex--;
            } else {
                typeTarget.textContent = currentWord.substring(0, charIndex + 1);
                charIndex++;
            }

            if (!isDeleting && charIndex === currentWord.length) {
                isDeleting = true;
                setTimeout(typeEffect, 2000); // Pause at full word
            } else if (isDeleting && charIndex === 0) {
                isDeleting = false;
                wordIndex = (wordIndex + 1) % words.length;
                setTimeout(typeEffect, 500);
            } else {
                setTimeout(typeEffect, isDeleting ? 100 : 150);
            }
        }
        // Start typing effect only if element exists
        if(typeTarget) {
            // Initialize with first word already visible or empty? 
            // The HTML has "Prioritas Kami" hardcoded. Let's start deleting it first? 
            // Or just overwrite.
            charIndex = words[0].length; 
            isDeleting = true; // Start by deleting the static text after a delay
            setTimeout(typeEffect, 2000);
        }

        // === 4. Number Counter Animation ===
        const countObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const counter = entry.target;
                    const target = parseInt(counter.getAttribute('data-target'));
                    let count = 0;
                    const duration = 2000; // 2s
                    const increment = target / (duration / 16); 
                    
                    if(target === 0 || isNaN(target)) {
                        counter.innerText = target;
                        return;
                    }

                    const updateCount = () => {
                        count += increment;
                        if (count < target) {
                            counter.innerText = Math.ceil(count);
                            requestAnimationFrame(updateCount);
                        } else {
                            counter.innerText = target;
                        }
                    };
                    updateCount();
                    countObserver.unobserve(counter);
                }
            });
        });

        document.querySelectorAll('.counter').forEach(el => countObserver.observe(el));

        // === 5. 3D Tilt Effect for Hero Card ===
        const card = document.getElementById('tilt-card');
        
        document.addEventListener('mousemove', (e) => {
            if(window.innerWidth < 768 || !card) return; // Disable on mobile
            
            const x = (window.innerWidth / 2 - e.pageX) / 25;
            const y = (window.innerHeight / 2 - e.pageY) / 25;

            // Apply to the inner card wrapper if possible, or the container
            // The container is #tilt-card, child is .hero-card
            const inner = card.querySelector('.hero-card');
            if(inner) {
                inner.style.transform = `rotateY(${x}deg) rotateX(${y}deg)`;
            }
        });


        // === 6. Mobile Menu Toggle ===
        const mobileBtn = document.querySelector('.mobile-menu-btn');
        const navLinks = document.querySelector('.nav-links');

        if(mobileBtn) {
            mobileBtn.addEventListener('click', () => {
                navLinks.classList.toggle('active');
                const icon = mobileBtn.querySelector('i');
                if(navLinks.classList.contains('active')) {
                    icon.classList.remove('fa-bars');
                    icon.classList.add('fa-times');
                } else {
                    icon.classList.remove('fa-times');
                    icon.classList.add('fa-bars');
                }
            });
        }


        // === 7. QR Scanner Logic ===
        let html5QrcodeScanner = null;

        function openScanner(e) {
            if(e) e.preventDefault();
            document.getElementById('scanModal').classList.add('active');
            
            // Initialize Scanner
            if(!html5QrcodeScanner) {
                html5QrcodeScanner = new Html5Qrcode("reader");
            }

            const config = { fps: 10, qrbox: { width: 250, height: 250 } };
            
            html5QrcodeScanner.start(
                { facingMode: "environment" }, 
                config,
                onScanSuccess,
                onScanFailure
            ).catch(err => {
                console.error("Error starting scanner", err);
                document.getElementById('scan-result').innerText = "Gagal membuka kamera: " + err;
            });
        }

        function closeScanner() {
            document.getElementById('scanModal').classList.remove('active');
            if(html5QrcodeScanner) {
                html5QrcodeScanner.stop().then(() => {
                    console.log("Scanner stopped");
                }).catch(err => {
                    console.error("Failed to stop scanner", err);
                });
            }
        }

        function onScanSuccess(decodedText, decodedResult) {
            // Beep logic optional
            console.log(`Scan result: ${decodedText}`);
            
            // Stop scanning temporarily
            html5QrcodeScanner.pause();
            document.getElementById('scan-result').innerText = "Memproses...";

            // AJAX Call to fetch history
            fetch('?page=landing&action=scanHistory', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ no_rm: decodedText })
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    closeScanner(); // Close scan modal
                    showHistory(data.pasien, data.history);
                } else {
                    alert("Gagal: " + data.message);
                    html5QrcodeScanner.resume(); // Resume scanning
                    document.getElementById('scan-result').innerText = "";
                }
            })
            .catch(err => {
                console.error(err);
                alert("Terjadi kesalahan koneksi.");
                html5QrcodeScanner.resume();
            });
        }

        function onScanFailure(error) {
            // handle error if needed, but usually just ignore frame errors
        }

        // === 8. History Modal Logic ===
        function showHistory(pasien, history) {
            const modal = document.getElementById('historyModal');
            const details = document.getElementById('patient-details');
            const list = document.getElementById('history-list');

            // Set Details
            details.innerHTML = `
                <div style="font-weight:700; font-size:18px;">${pasien.nama}</div>
                <div style="font-size:14px; opacity:0.8;">No RM: ${pasien.no_rm}</div>
            `;

            // Set List
            if(history.length === 0) {
                list.innerHTML = `<div style="text-align:center; padding:20px; color:var(--text-muted);">Belum ada riwayat kunjungan.</div>`;
            } else {
                let html = '';
                history.forEach(h => {
                    // Determine Status Badge
                    let statusBadge = '';
                    let statusLabel = 'Dalam Antrian';
                    let statusColor = 'yellow';
                    
                    if(h.status == 'selesai') {
                        statusLabel = 'Selesai';
                        statusColor = 'green';
                    } else if(h.status == 'diperiksa' || h.status == 'dipanggil') {
                        statusLabel = 'Sedang Diperiksa';
                        statusColor = 'blue';
                    } else if(h.status == 'menunggu_obat' || h.status == 'menunggu_bayar') {
                        statusLabel = 'Farmasi/Kasir';
                        statusColor = 'purple';
                    }

                    if(statusColor == 'green') {
                         statusBadge = `<span style="background:#dcfce7; color:#166534; padding:2px 8px; border-radius:12px; font-size:10px; font-weight:700;"><i class="fas fa-check-circle me-1"></i>${statusLabel}</span>`;
                    } else if (statusColor == 'blue') {
                         statusBadge = `<span style="background:#dbeafe; color:#1e40af; padding:2px 8px; border-radius:12px; font-size:10px; font-weight:700;"><i class="fas fa-stethoscope me-1"></i>${statusLabel}</span>`;
                    } else {
                         statusBadge = `<span style="background:#fef9c3; color:#854d0e; padding:2px 8px; border-radius:12px; font-size:10px; font-weight:700;"><i class="fas fa-clock me-1"></i>${statusLabel}</span>`;
                    }

                    // Doctor Name Fallback (Since specific doctor not tracked in DB yet)
                    let doctorDisplay = 'Tim Medis ' + h.nama_poli;

                    html += `
                        <div class="history-item" style="padding:15px; border-bottom:1px solid #f1f5f9; display:flex; flex-direction:column; gap:6px;">
                            <div style="display:flex; justify-content:space-between; align-items:center;">
                                <div class="h-date" style="font-size:12px; color:var(--text-muted);">
                                    <i class="far fa-calendar-alt me-1"></i> ${h.tgl_kunjung}
                                </div>
                                ${statusBadge}
                            </div>
                            
                            <div class="h-poli" style="font-weight:700; font-size:15px; color:var(--primary-dark);">${h.nama_poli}</div>
                            
                            <div style="font-size:13px; color:var(--text); display:flex; align-items:center; gap:6px;">
                                <i class="fas fa-user-md" style="color:var(--secondary);"></i> ${doctorDisplay}
                            </div>
                            
                            <div style="margin-top:4px;">
                                ${h.diagnosa ? `<div class="h-diag" style="background:#f8fafc; padding:8px 12px; border-radius:8px; font-size:13px; color:var(--text); border:1px solid #e2e8f0;"><strong>Diagnosa:</strong> ${h.diagnosa}</div>` 
                                : '<div style="font-size:12px; font-style:italic; color:#94a3b8;">Belum ada diagnosa medis.</div>'}
                            </div>
                        </div>
                    `;
                });
                list.innerHTML = html;
            }

            modal.classList.add('active');
        }

        function closeHistory() {
            document.getElementById('historyModal').classList.remove('active');
        }

    </script>
</body>
</html>