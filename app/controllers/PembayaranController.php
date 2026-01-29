<?php
namespace App\Controllers;

use PDO;
use PDOException;

class PembayaranController
{
    protected $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        // RBAC Check
        if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'apoteker', 'kasir'])) {
            header("Location: " . base_url('?page=dashboard'));
            exit;
        }
    }

    public function index()
    {
        // List patients waiting for payment (status 'diperiksa' in daftar_poli OR 'belum' in pembayaran)
        // Ideally, when doctor finishes, status becomes 'diperiksa' and a record is created in pembayaran table with status 'belum'.

        $sql = "SELECT py.id as id_pembayaran, py.total_biaya, py.status, py.created_at,
                       p.nama AS nama_pasien, p.no_rm, p.no_bpjs,
                       dp.tgl_kunjung, poli.nama_poli
                FROM pembayaran py
                JOIN daftar_poli dp ON py.id_daftar_poli = dp.id
                JOIN pasien p ON dp.id_pasien = p.id
                JOIN poli ON dp.id_poli = poli.id
                WHERE py.status = 'belum'
                ORDER BY py.created_at DESC";

        $stmt = $this->pdo->query($sql);
        $pembayarans = $stmt->fetchAll();

        $title = "Kasir - Pembayaran";
        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/layouts/sidebar.php';
        require __DIR__ . '/../views/pembayaran/index.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function show()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header("Location: " . base_url('?page=pembayaran'));
            exit;
        }

        // Get Payment Detail
        $sql = "SELECT py.*, 
                       p.nama AS nama_pasien, p.no_rm, p.alamat, p.no_bpjs,
                       dp.id as id_daftar_poli, dp.tgl_kunjung,
                       poli.nama_poli,
                       rm.diagnosa
                FROM pembayaran py
                JOIN daftar_poli dp ON py.id_daftar_poli = dp.id
                JOIN pasien p ON dp.id_pasien = p.id
                JOIN poli ON dp.id_poli = poli.id
                LEFT JOIN rekam_medis rm ON rm.id_daftar_poli = dp.id
                WHERE py.id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        $payment = $stmt->fetch();

        if (!$payment) {
            echo "Data pembayaran tidak ditemukan.";
            exit;
        }

        // Get Medicines for this visit
        // Link: pembayaran -> daftar_poli -> rekam_medis -> resep_obat -> obat
        // Note: There might be multiple rekam_medis for one daftar_poli if complex, but usually 1:1 in this simple app.
        // We took id_daftar_poli from payment.

        $sqlObat = "SELECT o.nama_obat, o.harga, ro.jumlah, (o.harga * ro.jumlah) as subtotal
                    FROM resep_obat ro
                    JOIN obat o ON ro.id_obat = o.id
                    JOIN rekam_medis rm ON ro.id_rekam_medis = rm.id
                    WHERE rm.id_daftar_poli = :id_dp";

        $stmtObat = $this->pdo->prepare($sqlObat);
        $stmtObat->execute(['id_dp' => $payment['id_daftar_poli']]);
        $obats = $stmtObat->fetchAll();

        $title = "Detail Pembayaran";
        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/layouts/sidebar.php';
        require __DIR__ . '/../views/pembayaran/detail.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id_pembayaran'];
            $metode = $_POST['metode_bayar']; // Tunai, Debit, BPJS

            // Validate?

            try {
                $this->pdo->beginTransaction();

                // 1. Check if already paid to prevent double stock deduction
                $stmtCheck = $this->pdo->prepare("SELECT status FROM pembayaran WHERE id = :id");
                $stmtCheck->execute(['id' => $id]);
                $currentStatus = $stmtCheck->fetchColumn();

                if ($currentStatus === 'lunas') {
                    // Already processed, just redirect
                    header("Location: " . base_url("?page=pembayaran&action=print&id=$id"));
                    exit;
                }

                // Update Payment Status
                $stmt = $this->pdo->prepare("UPDATE pembayaran SET status = 'lunas', metode_bayar = :m, tanggal_bayar = NOW() WHERE id = :id");
                $stmt->execute(['m' => $metode, 'id' => $id]);

                // Update Daftar Poli Status to 'selesai'
                // First get daftar_poli id
                $stmtGet = $this->pdo->prepare("SELECT id_daftar_poli FROM pembayaran WHERE id = :id");
                $stmtGet->execute(['id' => $id]);
                $py = $stmtGet->fetch();

                $stmtDp = $this->pdo->prepare("UPDATE daftar_poli SET status = 'selesai' WHERE id = :id");
                $stmtDp->execute(['id' => $py['id_daftar_poli']]);

                // Stock already deducted in PoliController since 2026-01-21

                $this->pdo->commit();

                // Redirect to payment list with print_id to trigger popup
                header("Location: " . base_url("?page=pembayaran&success=paid&print_id=$id"));
                exit;

            } catch (PDOException $e) {
                $this->pdo->rollBack();
                echo "Error: " . $e->getMessage();
            }
        }
    }

    public function cetak()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            die("Invalid ID");
        }

        // 1. Fetch Data (Reuse Logic)
        $sql = "SELECT py.*, 
                       p.nama AS nama_pasien, p.no_rm, p.alamat, p.no_bpjs,
                       dp.id as id_daftar_poli, dp.tgl_kunjung,
                       poli.nama_poli,
                       rm.diagnosa
                FROM pembayaran py
                JOIN daftar_poli dp ON py.id_daftar_poli = dp.id
                JOIN pasien p ON dp.id_pasien = p.id
                JOIN poli ON dp.id_poli = poli.id
                LEFT JOIN rekam_medis rm ON rm.id_daftar_poli = dp.id
                WHERE py.id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        $payment = $stmt->fetch();

        if (!$payment) {
            die("Data pembayaran tidak ditemukan.");
        }

        $sqlObat = "SELECT o.nama_obat, o.harga, ro.jumlah, (o.harga * ro.jumlah) as subtotal
                    FROM resep_obat ro
                    JOIN obat o ON ro.id_obat = o.id
                    JOIN rekam_medis rm ON ro.id_rekam_medis = rm.id
                    WHERE rm.id_daftar_poli = :id_dp";

        $stmtObat = $this->pdo->prepare($sqlObat);
        $stmtObat->execute(['id_dp' => $payment['id_daftar_poli']]);
        $obats = $stmtObat->fetchAll();

        // Render HTML Receipt
        require __DIR__ . '/../views/pembayaran/print.php';
    }
    public function print()
    {
        $this->cetak();
    }

    public function panggil()
    {
        // Call patient to pharmacy - updates timestamp so display shows them
        $id_pembayaran = $_GET['id'] ?? null;
        if (!$id_pembayaran) {
            header("Location: " . base_url('?page=pembayaran'));
            exit;
        }

        try {
            // Get daftar_poli id from pembayaran
            $stmt = $this->pdo->prepare("SELECT id_daftar_poli FROM pembayaran WHERE id = :id");
            $stmt->execute(['id' => $id_pembayaran]);
            $result = $stmt->fetch();

            if ($result) {
                // Update timestamp to trigger display
                $stmtUpdate = $this->pdo->prepare("UPDATE daftar_poli SET updated_at = NOW() WHERE id = :id");
                $stmtUpdate->execute(['id' => $result['id_daftar_poli']]);
            }

            header("Location: " . base_url('?page=pembayaran'));
            exit;
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }
}
