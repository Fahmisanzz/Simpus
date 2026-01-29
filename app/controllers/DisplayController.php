<?php
namespace App\Controllers;

use PDO;

class DisplayController extends \App\Core\Controller
{
    protected $pdo;
    protected $daftarPoliModel;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        $this->daftarPoliModel = new \App\Models\DaftarPoli($pdo);
    }

    public function index()
    {
        // Theme Logic
        $themes = [
            0 => ['primary' => '#4361ee', 'dark' => '#3f37c9', 'bg_grad' => 'linear-gradient(135deg, #f0f2f5 0%, #e0e7ff 100%)'], // Default Blue
            1 => ['primary' => '#06b6d4', 'dark' => '#0891b2', 'bg_grad' => 'linear-gradient(135deg, #f0fdfa 0%, #cffafe 100%)'], // Cyan
            2 => ['primary' => '#f43f5e', 'dark' => '#e11d48', 'bg_grad' => 'linear-gradient(135deg, #fff1f2 0%, #ffe4e6 100%)'], // Rose
            3 => ['primary' => '#8b5cf6', 'dark' => '#7c3aed', 'bg_grad' => 'linear-gradient(135deg, #f5f3ff 0%, #ede9fe 100%)'], // Violet
            4 => ['primary' => '#f97316', 'dark' => '#ea580c', 'bg_grad' => 'linear-gradient(135deg, #fff7ed 0%, #ffedd5 100%)'], // Orange
            5 => ['primary' => '#10b981', 'dark' => '#059669', 'bg_grad' => 'linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%)'], // Emerald
        ];

        $poliId = $_GET['poli_id'] ?? null;
        $mode = $_GET['mode'] ?? null;

        if (!$poliId && $mode !== 'global') {
            // Show Selection Menu
            $today = date('Y-m-d');
            $poliList = $this->daftarPoliModel->getQueueStatsPerPoli($today);
            $title = "Pilih Display Poli";
            require __DIR__ . '/../views/display/menu.php';
            return;
        }

        // View for TV Display
        $today = date('Y-m-d');

        if ($poliId) {
            $stmt = $this->pdo->prepare("SELECT nama_poli FROM poli WHERE id=?");
            $stmt->execute([$poliId]);
            $poliName = $stmt->fetchColumn();
            $title = "Antrian " . ($poliName ?: 'Poli');
        } else {
            $title = "Antrian Puskesmas";
        }

        // Determine theme index: if poliId set, use it (modulo count). Else 0.
        // We subtract 1 so ID 1 => index 0 (Blue) if we want. Or just ID % count.
        // Let's use ID directly.
        $themeIndex = $poliId ? ($poliId % count($themes)) : 0;
        $activeTheme = $themes[$themeIndex];

        require __DIR__ . '/../views/display/index.php';
    }

    public function data()
    {
        header('Content-Type: application/json');

        $today = date('Y-m-d');
        $poliId = $_GET['poli_id'] ?? null;

        $active = $this->daftarPoliModel->getActiveCall($today, $poliId);
        $waiting = $this->daftarPoliModel->getWaitingList($today, 5, $poliId);

        // If specific poli, we might still want stats for ALL polis for the sidebar (or bottom bar)?
        // The user said "1 display antrian sendiri", maybe sidebar only shows stats for THIS poli?
        // But usually "Queue Status" shows overall load. 
        // Let's keep returning global poliStats for the bottom bar, 
        // but maybe we add specific stats for the sidebar if needed.
        $poliStats = $this->daftarPoliModel->getQueueStatsPerPoli($today);

        // Filter Skipped
        $sqlSkipped = "SELECT dp.no_antrian, p.nama, pl.nama_poli FROM daftar_poli dp JOIN pasien p ON dp.id_pasien=p.id JOIN poli pl ON dp.id_poli=pl.id WHERE DATE(dp.tgl_kunjung)=? AND dp.status='terlewat'";
        $paramsSkipped = [$today];

        if ($poliId) {
            $sqlSkipped .= " AND dp.id_poli = ?";
            $paramsSkipped[] = $poliId;
        }

        $stmtSkipped = $this->pdo->prepare($sqlSkipped);
        $stmtSkipped->execute($paramsSkipped);
        $skipped = $stmtSkipped->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            'active' => $active,
            'waiting' => $waiting,
            'poli_stats' => $poliStats,
            'skipped' => $skipped,
            'system_status' => 'active'
        ]);
        exit;
    }

    public function farmasi()
    {
        // View for Pharmacy/Apotek Display
        $title = "Display Farmasi";
        require __DIR__ . '/../views/display/farmasi.php';
    }

    public function farmasiData()
    {
        header('Content-Type: application/json');

        $today = date('Y-m-d');

        $activeCall = $this->daftarPoliModel->getActivePharmacyCall($today);
        $queue = $this->daftarPoliModel->getPharmacyQueue($today);
        $stats = $this->daftarPoliModel->getPharmacyStats($today);

        echo json_encode([
            'active' => $activeCall,
            'queue' => $queue,
            'stats' => $stats,
            'system_status' => 'active'
        ]);
        exit;
    }
}
