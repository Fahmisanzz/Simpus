<?php
namespace App\Controllers;

use PDO;
use PDOException;

class PoliController
{
    protected $pdo;
    protected $screeningModel;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        // Base Access: Admin, Perawat, Dokter
        if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'loket', 'poli', 'perawat'])) {
            header("Location: " . base_url('?page=dashboard'));
            exit;
        }
        $this->screeningModel = new \App\Models\Screening($pdo);
    }

    public function index()
    {
        // SELF-HEALING SESSION: If role is poli but id_poli missing, fetch it!
        if ($_SESSION['role'] == 'poli' && empty($_SESSION['id_poli'])) {
            $stmtUser = $this->pdo->prepare("SELECT id_poli FROM users WHERE id = ?");
            $stmtUser->execute([$_SESSION['user_id']]);
            $userPoli = $stmtUser->fetchColumn();
            if ($userPoli) {
                $_SESSION['id_poli'] = $userPoli;
            }
        }

        // 1. Fetch Queue List (Existing)
        // 1. Fetch Queue List (Existing)
        $today = date('Y-m-d');
        $sql = "SELECT dp.*, p.nama AS nama_pasien, p.no_rm, pl.nama_poli 
                FROM daftar_poli dp 
                JOIN pasien p ON dp.id_pasien = p.id 
                JOIN poli pl ON dp.id_poli = pl.id 
                WHERE dp.tgl_kunjung = :today AND (dp.status = 'menunggu_screening' OR dp.status = 'menunggu_dokter' OR dp.status = 'dipanggil' OR dp.status = 'diperiksa' OR dp.status = 'selesai')";

        // Filter for specific Poli (Doctor)
        if ($_SESSION['role'] == 'poli' && !empty($_SESSION['id_poli'])) {
            $sql .= " AND dp.id_poli = " . intval($_SESSION['id_poli']);
        }

        $sql .= " ORDER BY dp.created_at DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['today' => $today]);
        $kunjungan = $stmt->fetchAll();

        // 2. Fetch Data for Quick Register Form (Only if Admin/Loket)
        $pasiens = [];
        $polis = [];
        if (in_array($_SESSION['role'], ['admin', 'loket'])) {
            $stmtP = $this->pdo->query("SELECT * FROM pasien WHERE deleted_at IS NULL ORDER BY nama ASC");
            $pasiens = $stmtP->fetchAll();

            $stmtPl = $this->pdo->query("SELECT * FROM poli WHERE status = 'buka'");
            $polis = $stmtPl->fetchAll();

            // 3. Fetch Skipped Patients for Reactivation
            $stmtSkipped = $this->pdo->prepare("
                SELECT dp.*, p.nama AS nama_pasien, p.no_rm, pl.nama_poli 
                FROM daftar_poli dp 
                JOIN pasien p ON dp.id_pasien = p.id 
                JOIN poli pl ON dp.id_poli = pl.id 
                WHERE dp.tgl_kunjung = :today AND dp.status = 'terlewat'
                ORDER BY dp.updated_at DESC
            ");
            $stmtSkipped->execute(['today' => $today]);
            $skipped = $stmtSkipped->fetchAll();
        }

        $title = "Kunjungan & Antrian Poli";

        // Get Poli Name for Display
        $poliName = "";
        if (!empty($_SESSION['id_poli'])) {
            $stmtP = $this->pdo->prepare("SELECT nama_poli FROM poli WHERE id = ?");
            $stmtP->execute([$_SESSION['id_poli']]);
            $poliName = $stmtP->fetchColumn();
        }

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/layouts/sidebar.php';
        require __DIR__ . '/../views/poli/index.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function create()
    {
        // Redirect to Index (One Page Registration)
        header("Location: " . base_url('?page=poli'));
        exit;
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_pasien = $_POST['id_pasien'];
            $id_poli = $_POST['id_poli'];
            $keluhan = $_POST['keluhan'];
            $tgl = date('Y-m-d');

            // Generate Queue Number (A001)
            // 1. Get Code from Poli Table
            $stmtPoli = $this->pdo->prepare("SELECT kode_poli FROM poli WHERE id = ?");
            $stmtPoli->execute([$id_poli]);
            $prefix = $stmtPoli->fetchColumn() ?: 'A'; // Default to A if null

            // 2. Count existing queues for this poli today
            $stmtCount = $this->pdo->prepare("SELECT COUNT(*) FROM daftar_poli WHERE id_poli = ? AND DATE(tgl_kunjung) = ?");
            $stmtCount->execute([$id_poli, $tgl]);
            $currentCount = $stmtCount->fetchColumn();

            $no_antrian = $prefix . sprintf("%03d", $currentCount + 1);

            $stmt = $this->pdo->prepare("INSERT INTO daftar_poli (id_pasien, id_poli, tgl_kunjung, keluhan, status, no_antrian) VALUES (:p, :pl, :tgl, :k, 'menunggu_screening', :na)");
            $stmt->execute([
                'p' => $id_pasien,
                'pl' => $id_poli,
                'tgl' => $tgl,
                'k' => $keluhan,
                'na' => $no_antrian
            ]);

            header("Location: " . base_url('?page=poli'));
            exit;
        }
    }

    public function periksa()
    {
        // Exal: Dokter Only (or Admin for debug)
        if (!in_array($_SESSION['role'], ['admin', 'poli'])) {
            echo "Akses Ditolak. Hanya Dokter yang bisa melakukan pemeriksaan.";
            exit;
        }

        $id = $_GET['id'] ?? null;
        if (!$id) {
            header("Location: " . base_url('?page=poli'));
            exit;
        }

        // Fetch visit detail
        $sql = "SELECT dp.*, p.nama AS nama_pasien, p.no_rm, p.tgl_lahir, p.jenis_kelamin, pl.nama_poli 
                FROM daftar_poli dp 
                JOIN pasien p ON dp.id_pasien = p.id 
                JOIN poli pl ON dp.id_poli = pl.id 
                WHERE dp.id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        $pasien = $stmt->fetch();

        if (!$pasien) {
            echo "Data tidak ditemukan";
            exit;
        }

        // Fetch Screening Data
        $screening = $this->screeningModel->getByDaftarPoliId($id);

        // Fetch Medicine list for prescription
        $stmtObat = $this->pdo->query("SELECT * FROM obat ORDER BY nama_obat ASC");
        $obatList = $stmtObat->fetchAll();

        $title = "Pemeriksaan Pasien";
        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/layouts/sidebar.php';
        require __DIR__ . '/../views/poli/periksa.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function store_periksa()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_daftar_poli = $_POST['id_daftar_poli'];
            $diagnosa = $_POST['diagnosa'];
            $tindakan = $_POST['tindakan'];
            $obat_ids = $_POST['obat_id'] ?? [];
            $jumlahs = $_POST['jumlah'] ?? [];
            $aturan = $_POST['aturan_pakai'] ?? [];

            try {
                $this->pdo->beginTransaction();

                // 2. Insert into rekam_medis
                // Combine kode_diagnosa into diagnosa text since column doesn't exist
                $diagnosa_text = $_POST['diagnosa'];
                if (!empty($_POST['kode_diagnosa'])) {
                    $diagnosa_text = "[" . $_POST['kode_diagnosa'] . "] " . $diagnosa_text;
                }

                $stmtRM = $this->pdo->prepare("INSERT INTO rekam_medis (id_daftar_poli, diagnosa, tindakan) VALUES (:id_daftar, :diag, :tindakan)");
                $stmtRM->execute([
                    'id_daftar' => $id_daftar_poli,
                    // tgl_periksa handled by created_at in DB
                    'diag' => $diagnosa_text,
                    'tindakan' => $_POST['tindakan']
                ]);

                $id_rekam_medis = $this->pdo->lastInsertId();

                // 2. Insert Resep Obat (Without Stock Deduction)
                if (!empty($obat_ids)) {
                    $stmtResep = $this->pdo->prepare("INSERT INTO resep_obat (id_rekam_medis, id_obat, jumlah, aturan_pakai, jenis_resep, status) VALUES (:irm, :io, :j, :a, :jr, 'menunggu')");

                    // Get jenis_resep array from POST, default to internal if not present
                    $jenis_reseps = $_POST['jenis_resep'] ?? [];

                    for ($i = 0; $i < count($obat_ids); $i++) {
                        if (!empty($obat_ids[$i]) && $jumlahs[$i] > 0) {
                            $jenis = $jenis_reseps[$i] ?? 'internal';

                            // Optional: Warning if Internal but stock empty?
                            // For now, let's allow Doctor to request, Pharmacist checks later.
                            // Or we check solely for notification/feedback, but don't block?
                            // Let's keep it simple: Just insert request.

                            $stmtResep->execute([
                                'irm' => $id_rekam_medis,
                                'io' => $obat_ids[$i],
                                'j' => $jumlahs[$i],
                                'a' => $aturan[$i],
                                'jr' => $jenis
                            ]);
                        }
                    }
                }

                // 3. Update Status Daftar Poli to 'menunggu_obat' (Handover to Pharmacy)
                // If no meds, maybe go straight to payment?
                // But Doctor triggers 'jasa dokter' which implies payment exists.
                // If there are meds, go to Apotek. If no meds, go to waiting payment?
                // Let's stick to: Go to 'menunggu_obat' if meds exist, else 'menunggu_bayar' or 'selesai' (if free?).
                // Usually always pay for service.
                // Current flow: Go to 'menunggu_obat' if there are meds.
                // If NO meds, usually straight to cashier (menunggu_bayar).

                $nextStatus = (!empty($obat_ids)) ? 'menunggu_obat' : 'menunggu_bayar';

                // If going straight to waiting payment (no meds), we might need to create payment record HERE
                // OR let Cashier/Apotek handle it.
                // Better: If no meds, create payment record for Jasa Dokter immediately.

                if (empty($obat_ids)) {
                    // Get Biaya Jasa from Poli
                    $stmtFee = $this->pdo->prepare("SELECT p.biaya_jasa FROM poli p JOIN daftar_poli dp ON p.id = dp.id_poli WHERE dp.id = ?");
                    $stmtFee->execute([$id_daftar_poli]);
                    $biaya_jasa = $stmtFee->fetchColumn() ?: 50000;

                    $stmtPay = $this->pdo->prepare("INSERT INTO pembayaran (id_daftar_poli, total_biaya, status) VALUES (:id, :total, 'belum')");
                    $stmtPay->execute(['id' => $id_daftar_poli, 'total' => $biaya_jasa]);
                }

                $stmtStatus = $this->pdo->prepare("UPDATE daftar_poli SET status = :s WHERE id = :id");
                $stmtStatus->execute(['s' => $nextStatus, 'id' => $id_daftar_poli]);

                $this->pdo->commit();
                header("Location: " . base_url('?page=poli&success=periksa'));

            } catch (PDOException $e) {
                $this->pdo->rollBack();
                echo "Error: " . $e->getMessage();
                exit;
            }
        }
    }
    public function panggil()
    {
        if (!in_array($_SESSION['role'], ['admin', 'poli'])) {
            header("Location: " . base_url('?page=poli'));
            exit;
        }

        $id = $_GET['id'] ?? null;
        if ($id) {
            // Check for conflict
            $daftarPoliModel = new \App\Models\DaftarPoli($this->pdo);
            $currentPoliId = $_SESSION['id_poli'] ?? null;

            // If we don't know the poli id, we might fetch it from the queue item
            if (!$currentPoliId) {
                $item = $daftarPoliModel->find($id);
                $currentPoliId = $item['id_poli'];
            }

            if ($daftarPoliModel->checkRecentCall($currentPoliId)) {
                // Conflict!
                header("Location: " . base_url('?page=poli&error=wait_5s'));
                exit;
            }

            // CHECK COUNT
            $stmtGet = $this->pdo->prepare("SELECT jumlah_panggil FROM daftar_poli WHERE id = ?");
            $stmtGet->execute([$id]);
            $currentCount = $stmtGet->fetchColumn();

            if ($currentCount >= 2) {
                // Max limits reached (2 calls already made), now MARK AS SKIPPED
                $stmt = $this->pdo->prepare("UPDATE daftar_poli SET status = 'terlewat', updated_at = NOW() WHERE id = :id");
                $stmt->execute(['id' => $id]);
            } else {
                // Determine status (keep 'dipanggil' usually)
                // INCREMENT CALL COUNT
                $stmt = $this->pdo->prepare("UPDATE daftar_poli SET status = 'dipanggil', jumlah_panggil = jumlah_panggil + 1, updated_at = NOW() WHERE id = :id");
                $stmt->execute(['id' => $id]);
            }
        }

        header("Location: " . base_url('?page=poli'));
        exit;
    }

    public function skip()
    {
        if (!in_array($_SESSION['role'], ['admin', 'poli'])) {
            header("Location: " . base_url('?page=poli'));
            exit;
        }

        $id = $_GET['id'] ?? null;
        if ($id) {
            // Set status to 'terlewat'
            $stmt = $this->pdo->prepare("UPDATE daftar_poli SET status = 'terlewat', updated_at = NOW() WHERE id = :id");
            $stmt->execute(['id' => $id]);
        }

        header("Location: " . base_url('?page=poli'));
        exit;
    }

    public function reactivate()
    {
        // Only Loket/Admin can reactivate
        if (!in_array($_SESSION['role'], ['admin', 'loket'])) {
            header("Location: " . base_url('?page=poli'));
            exit;
        }

        $id = $_GET['id'] ?? null;
        if ($id) {
            // 1. Get current data for ID Poli and Date
            $stmtGet = $this->pdo->prepare("SELECT id_poli, tgl_kunjung, id_pasien FROM daftar_poli WHERE id = ?");
            $stmtGet->execute([$id]);
            $currentData = $stmtGet->fetch();

            if ($currentData) {
                $id_poli = $currentData['id_poli'];
                $tgl = $currentData['tgl_kunjung'];

                // 2. Generate NEW Queue Number (Last + 1)
                $stmtPoli = $this->pdo->prepare("SELECT kode_poli FROM poli WHERE id = ?");
                $stmtPoli->execute([$id_poli]);
                $prefix = $stmtPoli->fetchColumn() ?: 'A';

                // Use LOCK for atomic update or just simple max + 1
                $stmtCount = $this->pdo->prepare("SELECT COUNT(*) FROM daftar_poli WHERE id_poli = ? AND tgl_kunjung = ?");
                $stmtCount->execute([$id_poli, $tgl]);
                $currentCount = $stmtCount->fetchColumn();

                $new_no_antrian = $prefix . sprintf("%03d", $currentCount + 1);

                // 3. Update the record: Reset status so they go back to Doctor, but with NEW NUMBER
                // We skip screening because data is already there attached to this ID
                $stmtUpdate = $this->pdo->prepare("UPDATE daftar_poli SET no_antrian = :na, status = 'menunggu_dokter', jumlah_panggil = 0, updated_at = NOW() WHERE id = :id");
                $stmtUpdate->execute([
                    'na' => $new_no_antrian,
                    'id' => $id
                ]);

                header("Location: " . base_url('?page=poli&success=reactivated&new_no=' . $new_no_antrian));
                exit;
            }
        }
        header("Location: " . base_url('?page=poli&error=reactivation_failed'));
        exit;
    }

    public function getPasienDetail()
    {
        header('Content-Type: application/json');
        error_log('getPasienDetail called');

        if (!in_array($_SESSION['role'], ['admin', 'loket', 'poli', 'perawat'])) {
            error_log('Access denied for role: ' . ($_SESSION['role'] ?? 'none'));
            http_response_code(403);
            echo json_encode(['error' => 'Akses ditolak']);
            exit;
        }

        $no_rm = $_GET['no_rm'] ?? '';
        error_log('Searching for RM: ' . $no_rm);

        if (empty($no_rm)) {
            error_log('Empty RM number');
            echo json_encode(['error' => 'Nomor RM tidak boleh kosong']);
            exit;
        }

        // Fetch Pasien
        $stmt = $this->pdo->prepare("SELECT * FROM pasien WHERE no_rm = :rm AND deleted_at IS NULL");
        $stmt->execute(['rm' => $no_rm]);
        $pasien = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$pasien) {
            error_log('Patient not found for RM: ' . $no_rm);
            echo json_encode(['error' => 'Pasien tidak ditemukan']);
            exit;
        }

        error_log('Patient found: ' . $pasien['nama']);

        // Fetch History
        $stmtHistory = $this->pdo->prepare("
            SELECT dp.*, pl.nama_poli, rm.diagnosa 
            FROM daftar_poli dp 
            JOIN poli pl ON dp.id_poli = pl.id 
            LEFT JOIN rekam_medis rm ON dp.id = rm.id_daftar_poli 
            WHERE dp.id_pasien = :id 
            ORDER BY dp.tgl_kunjung DESC 
            LIMIT 5
        ");
        $stmtHistory->execute(['id' => $pasien['id']]);
        $riwayat = $stmtHistory->fetchAll(PDO::FETCH_ASSOC);

        error_log('History count: ' . count($riwayat));

        // CHECK IF PATIENT IS SKIPPED (TERLEWAT) TODAY
        $stmtSkipped = $this->pdo->prepare("
            SELECT dp.*, pl.nama_poli 
            FROM daftar_poli dp 
            JOIN poli pl ON dp.id_poli = pl.id 
            WHERE dp.id_pasien = :id 
              AND DATE(dp.tgl_kunjung) = CURDATE() 
              AND dp.status = 'terlewat'
            ORDER BY dp.updated_at DESC
            LIMIT 1
        ");
        $stmtSkipped->execute(['id' => $pasien['id']]);
        $skipped = $stmtSkipped->fetch(PDO::FETCH_ASSOC);

        echo json_encode([
            'pasien' => $pasien,
            'riwayat' => $riwayat,
            'skipped' => $skipped ? $skipped : null
        ]);
        exit;
    }

    public function searchPasien()
    {
        if (!in_array($_SESSION['role'], ['admin', 'loket'])) {
            http_response_code(403);
            exit;
        }

        $q = $_GET['q'] ?? '';
        $results = [];

        if (strlen($q) >= 2) {
            $stmt = $this->pdo->prepare("SELECT * FROM pasien WHERE (nama LIKE :q OR no_rm LIKE :q) AND deleted_at IS NULL LIMIT 20");
            $stmt->execute(['q' => "%$q%"]);
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($data as $row) {
                // Calculate Exact Age
                $birthDate = new \DateTime($row['tgl_lahir']);
                $today = new \DateTime('today');
                $age = $birthDate->diff($today)->y;

                $results[] = [
                    'id' => $row['id'],
                    'text' => $row['no_rm'] . ' - ' . $row['nama'],
                    'nik' => $row['nik'],
                    'nama' => $row['nama'], // Add raw Name
                    'age' => $age,
                    'jk' => $row['jenis_kelamin'],
                    'alamat' => $row['alamat'],
                    'no_hp' => $row['no_hp'],
                    'pekerjaan' => $row['pekerjaan'],
                    'agama' => $row['agama'],
                    'bpjs' => $row['no_bpjs'] ?: '-'
                ];
            }
        }

        header('Content-Type: application/json');
        echo json_encode(['results' => $results]);
        exit;
    }
}
