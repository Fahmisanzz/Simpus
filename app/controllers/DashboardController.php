<?php
namespace App\Controllers;

use PDO;

class DashboardController
{
    protected $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function index()
    {
        $role = $_SESSION['role'] ?? 'guest';

        if ($role === 'loket') {
            $this->dashboardLoket();
        } elseif ($role === 'poli') {
            $this->dashboardPoli();
        } elseif ($role === 'apoteker') {
            $this->dashboardApoteker();
        } elseif ($role === 'perawat') {
            $this->dashboardPerawat();
        } else {
            $this->dashboardAdmin();
        }
    }

    private function dashboardPerawat()
    {
        $today = date('Y-m-d');

        // Stats: Menunggu Screening
        $stmtWait = $this->pdo->prepare("SELECT COUNT(*) FROM daftar_poli WHERE tgl_kunjung = ? AND status = 'menunggu_screening'");
        $stmtWait->execute([$today]);
        $countMenunggu = $stmtWait->fetchColumn();

        // Stats: Selesai Screening (Today) - We count those that are NOT 'menunggu_screening' assuming they passed it?
        // Or better: count those that have a record in `screening` table linked to today's visit
        // But for simplicity, let's count those in 'menunggu_dokter', 'dipanggil', 'diperiksa', 'selesai'
        // Actually, just querying daftar_poli status is easier but implies flow progress
        $stmtDone = $this->pdo->prepare("SELECT COUNT(*) FROM daftar_poli WHERE tgl_kunjung = ? AND status IN ('menunggu_dokter', 'dipanggil', 'diperiksa', 'selesai')");
        $stmtDone->execute([$today]);
        $countSelesai = $stmtDone->fetchColumn();

        // Get List Menunggu Screening
        $stmtList = $this->pdo->prepare("
            SELECT dp.id, dp.no_antrian, p.nama, p.no_rm, pl.nama_poli
            FROM daftar_poli dp
            JOIN pasien p ON dp.id_pasien = p.id
            JOIN poli pl ON dp.id_poli = pl.id
            WHERE dp.tgl_kunjung = :t 
            AND dp.status = 'menunggu_screening'
            ORDER BY dp.created_at ASC
            LIMIT 5
        ");
        $stmtList->execute(['t' => $today]);
        $listMenunggu = $stmtList->fetchAll();

        $title = "Dashboard Perawat";
        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/layouts/sidebar.php';
        require __DIR__ . '/../views/dashboard/perawat.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    private function dashboardLoket()
    {
        $today = date('Y-m-d');
        // Simple Stats for Loket
        $stmtTotal = $this->pdo->prepare("SELECT COUNT(*) FROM daftar_poli WHERE tgl_kunjung = ?");
        $stmtTotal->execute([$today]);
        $total = $stmtTotal->fetchColumn();

        $stmtMenunggu = $this->pdo->prepare("SELECT COUNT(*) FROM daftar_poli WHERE tgl_kunjung = ? AND status='menunggu'");
        $stmtMenunggu->execute([$today]);
        $menunggu = $stmtMenunggu->fetchColumn();

        $stmtSelesai = $this->pdo->prepare("SELECT COUNT(*) FROM daftar_poli WHERE tgl_kunjung = ? AND status='selesai'");
        $stmtSelesai->execute([$today]);
        $selesai = $stmtSelesai->fetchColumn();

        // Fetch Latest Queues
        $stmtList = $this->pdo->prepare("
            SELECT dp.*, p.nama, p.no_rm, pl.nama_poli 
            FROM daftar_poli dp
            JOIN pasien p ON dp.id_pasien = p.id
            JOIN poli pl ON dp.id_poli = pl.id
            WHERE dp.tgl_kunjung = :t 
            ORDER BY dp.created_at DESC
            LIMIT 7
        ");
        $stmtList->execute(['t' => $today]);
        $latestQueues = $stmtList->fetchAll();

        $title = "Dashboard Loket";
        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/layouts/sidebar.php';
        require __DIR__ . '/../views/dashboard/loket.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    private function dashboardPoli()
    {
        // SELF-HEALING SESSION
        if (empty($_SESSION['id_poli'])) {
            $stmtUser = $this->pdo->prepare("SELECT id_poli FROM users WHERE id = ?");
            $stmtUser->execute([$_SESSION['user_id']]);
            $userPoli = $stmtUser->fetchColumn();
            if ($userPoli) {
                $_SESSION['id_poli'] = $userPoli;
            }
        }
        $idPoli = $_SESSION['id_poli'] ?? 0;

        $today = date('Y-m-d');
        // Poli Stats (Filtered by id_poli)
        $stmtQueue = $this->pdo->prepare("SELECT COUNT(*) FROM daftar_poli WHERE tgl_kunjung = ? AND status IN ('menunggu', 'dipanggil') AND id_poli = ?");
        $stmtQueue->execute([$today, $idPoli]);
        $queueCount = $stmtQueue->fetchColumn();

        // My processed patients (Filtered by id_poli)
        $stmtDone = $this->pdo->prepare("SELECT COUNT(*) FROM daftar_poli WHERE tgl_kunjung = ? AND status = 'selesai' AND id_poli = ?");
        $stmtDone->execute([$today, $idPoli]);
        $done = $stmtDone->fetchColumn();

        // Get list of waiting patients (Filtered by id_poli)
        $stmtList = $this->pdo->prepare("
            SELECT dp.*, p.nama, p.no_rm, pl.nama_poli 
            FROM daftar_poli dp
            JOIN pasien p ON dp.id_pasien = p.id
            JOIN poli pl ON dp.id_poli = pl.id
            WHERE dp.tgl_kunjung = :t 
            AND dp.status IN ('menunggu', 'dipanggil')
            AND dp.id_poli = :p
            ORDER BY dp.created_at ASC
            LIMIT 5
        ");
        $stmtList->execute(['t' => $today, 'p' => $idPoli]);
        $waitingList = $stmtList->fetchAll();

        $title = "Dashboard Poli";
        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/layouts/sidebar.php';
        require __DIR__ . '/../views/dashboard/poli.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    private function dashboardApoteker()
    {
        // Stats for Apoteker: Unpaid / Pending Medicine

        // 1. Stats: Pending Payments
        $stmtPending = $this->pdo->query("SELECT COUNT(*) FROM pembayaran WHERE status = 'belum'");
        $pendingCount = $stmtPending->fetchColumn();

        // 2. Stats: Today's Income & Processed Count
        $today = date('Y-m-d');
        $stmtIncome = $this->pdo->prepare("SELECT SUM(total_biaya) as total, COUNT(*) as count FROM pembayaran WHERE status = 'lunas' AND DATE(created_at) = ?");
        $stmtIncome->execute([$today]);
        $incomeRes = $stmtIncome->fetch(PDO::FETCH_ASSOC);
        $incomeToday = $incomeRes['total'] ?? 0;
        $processedToday = $incomeRes['count'] ?? 0;

        // 3. Stats: Low Stock Alert (Threshold < 10)
        $stmtStock = $this->pdo->query("SELECT COUNT(*) FROM obat WHERE stok <= 10");
        $lowStockCount = $stmtStock->fetchColumn();

        // 4. Chart: Last 7 Days Income
        $chartLabels = [];
        $chartValues = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = date('Y-m-d', strtotime("-$i days"));
            $chartLabels[] = date('D, d M', strtotime($d));

            $stmtDay = $this->pdo->prepare("SELECT SUM(total_biaya) FROM pembayaran WHERE status = 'lunas' AND DATE(created_at) = ?");
            $stmtDay->execute([$d]);
            $val = $stmtDay->fetchColumn() ?: 0;
            $chartValues[] = $val;
        }

        // Get recent pending payments
        $stmtList = $this->pdo->query("
            SELECT py.*, p.nama, p.no_rm 
            FROM pembayaran py
            JOIN daftar_poli dp ON py.id_daftar_poli = dp.id
            JOIN pasien p ON dp.id_pasien = p.id
            WHERE py.status = 'belum'
            ORDER BY py.created_at DESC
            LIMIT 5
        ");
        $pendingList = $stmtList->fetchAll();

        $title = "Dashboard Apoteker";
        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/layouts/sidebar.php';
        require __DIR__ . '/../views/dashboard/apoteker.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    private function dashboardAdmin()
    {
        $period = $_GET['period'] ?? 'week'; // day, week, month

        // 1. Total Patients (All Time)
        $stmtPasien = $this->pdo->query("SELECT COUNT(*) FROM pasien");
        $totalPasien = $stmtPasien->fetchColumn();

        // 2. Visits Today
        $stmtKunjungan = $this->pdo->query("SELECT COUNT(*) FROM daftar_poli WHERE DATE(tgl_kunjung) = CURDATE()");
        $kunjunganHariIni = $stmtKunjungan->fetchColumn();

        // 3. Dynamic Stats (Based on Period)
        $chartLabels = [];
        $chartValues = [];
        $bpjsCount = 0;
        $nonBpjsCount = 0;

        if ($period == 'day') {
            // Last 7 Days (same as week but labeled differently? Or maybe hourly? Usually 'day' means 'Today' or 'Daily Trend')
            // User requested "Hari, Minggu, Bulan". 
            // - Hari: Maybe Hourly trend for Today? Or just Today's stats?
            // - Minggu: Last 7 Days (Daily breakdown)
            // - Bulan: This Month (Daily breakdown)

            $startDate = date('Y-m-d');
            $endDate = date('Y-m-d');
            $chartLabelFormat = 'H:i'; // Hourly? Too complex for now, let's stick to "Today" showing just today? 
            // Actually, "Perhari" usually means "Daily Trend" which is what "Last 7 Days" is.
            // Let's interpret:
            // - Week: Last 7 Days
            // - Month: Days of this month
            // - Day: Maybe just today? But a bar chart for 1 day is weird.
            // Let's assume they want the VIEW to be aggregated by Day.
            // Let's default "Day" to "This Week" behavior but explicitly just today? No that's empty.
            // Let's implement:
            // Week: Last 7 Days
            // Month: This Month (1st to 31st)
            // Day: Let's make 'Day' actually mean 'Today's Hourly' if possible, or just re-use Week logic but strictly for "Last 30 Days" vs "Last 7 Days".

            // Re-reading request: "buat grafik dan rasio ini perhari perminggu dan perbulan"
            // "Make this graph and ratio (data) [available] daily, weekly, monthly"

            // Let's implement DATE RANGES for the data.
        }

        // Determine Range
        if ($period == 'month') {
            $startDate = date('Y-m-01');
            $endDate = date('Y-m-t');
        } elseif ($period == 'week') {
            $startDate = date('Y-m-d', strtotime('monday this week'));
            $endDate = date('Y-m-d', strtotime('sunday this week'));
        } else { // 'today' or default
            // If "Hari", maybe show Last 7 days so it looks like "Daily"?
            // Or actually show Today Only?
            $startDate = date('Y-m-d');
            $endDate = date('Y-m-d');
            if ($period == 'week_trend') { // internal use
                $startDate = date('Y-m-d', strtotime('-6 days'));
                $endDate = date('Y-m-d');
            }
        }

        // However, for the CHART (Graph Stick/Batang), we need a series.
        // If Period = Month, Series = Days of Month.
        // If Period = Week, Series = Mon-Sun.
        // If Period = Today, Series = Maybe Hours? Or just 1 big bar? Let's do Hours for Today.

        // FETCH CHART DATA
        if ($period == 'day') {
            // Hourly
            // $sql = SELECT HOUR(created_at), COUNT...
            // Hard to do if updated_at is used or just tgl_kunjung (date only).
            // daftar_poli has created_at (datetime). Good.
            $sqlChart = "SELECT DATE_FORMAT(created_at, '%H:00') as label, COUNT(*) as val 
                          FROM daftar_poli 
                          WHERE DATE(tgl_kunjung) = :t 
                          GROUP BY DATE_FORMAT(created_at, '%H:00')";
            $stmt = $this->pdo->prepare($sqlChart);
            $stmt->execute(['t' => date('Y-m-d')]);
            $raw = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

            // Fill 08:00 to 21:00
            for ($i = 7; $i <= 21; $i++) {
                $k = sprintf("%02d:00", $i);
                $chartLabels[] = $k;
                $chartValues[] = $raw[$k] ?? 0;
            }
            $chartTitle = "Statistik Kunjungan (Hari Ini)";
        } elseif ($period == 'month') {
            $sqlChart = "SELECT DATE(tgl_kunjung) as label, COUNT(*) as val 
                          FROM daftar_poli 
                          WHERE tgl_kunjung BETWEEN :s AND :e 
                          GROUP BY DATE(tgl_kunjung)";
            $stmt = $this->pdo->prepare($sqlChart);
            $stmt->execute(['s' => $startDate, 'e' => $endDate]);
            $raw = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

            $startIdx = (int) date('d', strtotime($startDate));
            $endIdx = (int) date('d', strtotime($endDate));

            for ($i = $startIdx; $i <= $endIdx; $i++) {
                $d = date('Y-m-', strtotime($startDate)) . sprintf("%02d", $i);
                $chartLabels[] = sprintf("%02d", $i); // Label: 01, 02 (Day)
                $chartValues[] = $raw[$d] ?? 0;
            }
            $chartTitle = "Statistik Kunjungan (Bulan Ini)";
        } else {
            // Week (Default)
            $sqlChart = "SELECT DATE(tgl_kunjung) as label, COUNT(*) as val 
                          FROM daftar_poli 
                          WHERE tgl_kunjung BETWEEN :s AND :e 
                          GROUP BY DATE(tgl_kunjung)";
            $stmt = $this->pdo->prepare($sqlChart);
            $stmt->execute(['s' => $startDate, 'e' => $endDate]);
            $raw = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

            $current = strtotime($startDate);
            $end = strtotime($endDate);
            while ($current <= $end) {
                $d = date('Y-m-d', $current);
                $chartLabels[] = date('D', $current); // Mon, Tue
                $chartValues[] = $raw[$d] ?? 0;
                $current = strtotime('+1 day', $current);
            }
            $chartTitle = "Statistik Kunjungan (Minggu Ini)";
        }

        // FETCH RATIO DATA (Based on same period)
        // Ratio is based on Visits (Daftar Poli joined with Pembayaran/Pasien for BPJS?)
        // Wait, 'Ratio Pasien' usually refers to 'BPJS vs Umum' for the people visiting.
        // We can check if `pasien.no_bpjs` is filled for patients who visited in this period.

        $sqlRatio = "SELECT 
                        SUM(CASE WHEN p.no_bpjs IS NOT NULL AND p.no_bpjs != '' THEN 1 ELSE 0 END) as bpjs,
                        SUM(CASE WHEN p.no_bpjs IS NULL OR p.no_bpjs = '' THEN 1 ELSE 0 END) as umum
                     FROM daftar_poli dp
                     JOIN pasien p ON dp.id_pasien = p.id
                     WHERE dp.tgl_kunjung BETWEEN :s AND :e";

        // For 'day', range is just today
        $rStart = ($period == 'day') ? date('Y-m-d') : $startDate;
        $rEnd = ($period == 'day') ? date('Y-m-d') : $endDate;

        $stmtRatio = $this->pdo->prepare($sqlRatio);
        $stmtRatio->execute(['s' => $rStart, 'e' => $rEnd]);
        $ratioRes = $stmtRatio->fetch(PDO::FETCH_ASSOC);

        $bpjsCount = $ratioRes['bpjs'] ?? 0;
        $nonBpjsCount = $ratioRes['umum'] ?? 0;

        $title = "Dashboard Admin";

        // Load View
        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/layouts/sidebar.php';
        require __DIR__ . '/../views/dashboard/index.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }
}
