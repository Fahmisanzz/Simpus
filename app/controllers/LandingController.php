<?php
namespace App\Controllers;

use PDO;

class LandingController extends \App\Core\Controller
{
    protected $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function index()
    {
        // Fetch some basic stats for the landing page to make it dynamic
        // e.g. Total Patients, Active Queues (optional)
        $today = date('Y-m-d');

        $stmtP = $this->pdo->query("SELECT COUNT(*) FROM pasien WHERE deleted_at IS NULL");
        $totalPasien = $stmtP->fetchColumn();

        $stmtQ = $this->pdo->prepare("SELECT COUNT(*) FROM daftar_poli WHERE tgl_kunjung = ?");
        $stmtQ->execute([$today]);
        $todayVisits = $stmtQ->fetchColumn();

        // Fetch active Polis for the 'Jadwal' section
        $stmtPolis = $this->pdo->query("SELECT * FROM poli");
        $polis = $stmtPolis->fetchAll(PDO::FETCH_ASSOC);

        require __DIR__ . '/../views/landing/index.php';
    }
    public function scanHistory()
    {
        // Set Header to JSON
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid Request Method']);
            exit;
        }

        // Get Input Data (decode JSON input)
        $input = json_decode(file_get_contents('php://input'), true);
        $no_rm = $input['no_rm'] ?? null;

        if (!$no_rm) {
            echo json_encode(['success' => false, 'message' => 'No RM tidak ditemukan/kosong.']);
            exit;
        }

        // 1. Find Patient
        $stmtP = $this->pdo->prepare("SELECT id, nama, no_rm, tgl_lahir FROM pasien WHERE no_rm = ? AND deleted_at IS NULL LIMIT 1");
        $stmtP->execute([$no_rm]);
        $pasien = $stmtP->fetch(PDO::FETCH_ASSOC);

        if (!$pasien) {
            echo json_encode(['success' => false, 'message' => 'Pasien tidak ditemukan dengan No RM tersebut.']);
            exit;
        }

        $stmtH = $this->pdo->prepare("
            SELECT dp.tgl_kunjung, dp.status, pl.nama_poli, rm.diagnosa
            FROM daftar_poli dp
            JOIN poli pl ON dp.id_poli = pl.id
            LEFT JOIN rekam_medis rm ON dp.id = rm.id_daftar_poli
            WHERE dp.id_pasien = ?
            ORDER BY dp.tgl_kunjung DESC, dp.created_at DESC
            LIMIT 5
        ");
        $stmtH->execute([$pasien['id']]);
        $history = $stmtH->fetchAll(PDO::FETCH_ASSOC);

        // Success Response
        echo json_encode([
            'success' => true,
            'pasien' => [
                'nama' => $pasien['nama'],
                'no_rm' => $pasien['no_rm'],
                'tgl_lahir' => $pasien['tgl_lahir']
            ],
            'history' => $history
        ]);
        exit;
    }
}
