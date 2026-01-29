<?php
namespace App\Controllers;

use PDO;
use PDOException;

class ApotekController
{
    protected $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        // Access Control: Admin & Apotek
        if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'apotek', 'farmasi', 'apoteker'])) {
            header("Location: " . base_url('?page=dashboard'));
            exit;
        }
    }

    public function index()
    {
        // 1. Fetch Patients waiting for Medicine (status 'menunggu_obat')
        $sql = "SELECT dp.*, p.nama AS nama_pasien, p.no_rm, pl.nama_poli 
                FROM daftar_poli dp 
                JOIN pasien p ON dp.id_pasien = p.id 
                JOIN poli pl ON dp.id_poli = pl.id 
                WHERE dp.status = 'menunggu_obat' 
                ORDER BY dp.updated_at ASC"; // FIFO
        $stmt = $this->pdo->query($sql);
        $antrian = $stmt->fetchAll();

        // 2. Fetch Patients Ready for Call/Pickup (status 'menunggu_bayar')
        // In this flow, 'menunggu_bayar' means Meds are done, waiting for transfer/payment.
        $sqlReady = "SELECT dp.*, p.nama AS nama_pasien, p.no_rm, pl.nama_poli 
                FROM daftar_poli dp 
                JOIN pasien p ON dp.id_pasien = p.id 
                JOIN poli pl ON dp.id_poli = pl.id 
                WHERE dp.status = 'menunggu_bayar' 
                ORDER BY dp.updated_at DESC"; // Latest first
        $stmtReady = $this->pdo->query($sqlReady);
        $ready = $stmtReady->fetchAll();

        $title = "Antrian Farmasi";
        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/layouts/sidebar.php';
        require __DIR__ . '/../views/apotek/index.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function panggil()
    {
        $id = $_GET['id'] ?? null;
        if ($id) {
            // Update timestamp to trigger 'Active Call' on Display Farmasi
            $stmt = $this->pdo->prepare("UPDATE daftar_poli SET updated_at = NOW() WHERE id = :id");
            $stmt->execute(['id' => $id]);
        }
        header("Location: " . base_url('?page=apotek'));
        exit;
    }

    public function detail()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header("Location: " . base_url('?page=apotek'));
            exit;
        }

        // Fetch Visit & Patient Info
        $stmt = $this->pdo->prepare("
            SELECT dp.*, p.nama AS nama_pasien, p.no_rm, pl.nama_poli, rm.id AS id_rekam_medis
            FROM daftar_poli dp 
            JOIN pasien p ON dp.id_pasien = p.id 
            JOIN poli pl ON dp.id_poli = pl.id 
            LEFT JOIN rekam_medis rm ON dp.id = rm.id_daftar_poli
            WHERE dp.id = :id
        ");
        $stmt->execute(['id' => $id]);
        $data = $stmt->fetch();

        if (!$data) {
            echo "Data tidak ditemukan";
            exit;
        }

        // Fetch Prescription Items
        $resep = [];
        if ($data['id_rekam_medis']) {
            $stmtResep = $this->pdo->prepare("
                SELECT ro.*, o.nama_obat, o.harga, o.stok 
                FROM resep_obat ro 
                JOIN obat o ON ro.id_obat = o.id 
                WHERE ro.id_rekam_medis = :irm
            ");
            $stmtResep->execute(['irm' => $data['id_rekam_medis']]);
            $resep = $stmtResep->fetchAll();
        }

        $title = "Proses Resep";
        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/layouts/sidebar.php';
        require __DIR__ . '/../views/apotek/detail.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function process()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_daftar_poli = $_POST['id_daftar_poli'];
            $id_rekam_medis = $_POST['id_rekam_medis'];

            try {
                $this->pdo->beginTransaction();

                // 1. Process Stock Deduction (for 'internal' items)
                $stmtResep = $this->pdo->prepare("SELECT * FROM resep_obat WHERE id_rekam_medis = ?");
                $stmtResep->execute([$id_rekam_medis]);
                $items = $stmtResep->fetchAll();

                $total_biaya_obat = 0;

                foreach ($items as $item) {
                    if ($item['jenis_resep'] == 'internal') {
                        // Check stock again (Concurrency check)
                        $stmtCheck = $this->pdo->prepare("SELECT stok, harga FROM obat WHERE id = ? FOR UPDATE");
                        $stmtCheck->execute([$item['id_obat']]);
                        $obat = $stmtCheck->fetch();

                        if ($obat['stok'] < $item['jumlah']) {
                            throw new \Exception("Stok tidak cukup saat pemrosesan akhir: Obat ID " . $item['id_obat']);
                        }

                        // Deduct Stock
                        $stmtUpdate = $this->pdo->prepare("UPDATE obat SET stok = stok - ? WHERE id = ?");
                        $stmtUpdate->execute([$item['jumlah'], $item['id_obat']]);

                        $total_biaya_obat += ($obat['harga'] * $item['jumlah']);
                    }

                    // Update Item Status
                    $stmtItemStatus = $this->pdo->prepare("UPDATE resep_obat SET status = 'selesai' WHERE id = ?");
                    $stmtItemStatus->execute([$item['id']]);
                }

                // 2. Create Payment Record
                // Get Biaya Jasa from Poli
                $stmtFee = $this->pdo->prepare("SELECT p.biaya_jasa FROM poli p JOIN daftar_poli dp ON p.id = dp.id_poli WHERE dp.id = ?");
                $stmtFee->execute([$id_daftar_poli]);
                $biaya_jasa = $stmtFee->fetchColumn() ?: 50000;

                $total_biaya = $total_biaya_obat + $biaya_jasa; // + Jasa Dokter

                $stmtPay = $this->pdo->prepare("INSERT INTO pembayaran (id_daftar_poli, total_biaya, status) VALUES (:id, :total, 'belum')");
                $stmtPay->execute(['id' => $id_daftar_poli, 'total' => $total_biaya]);

                // 3. Update Daftar Poli Status
                $stmtDp = $this->pdo->prepare("UPDATE daftar_poli SET status = 'menunggu_bayar' WHERE id = :id");
                $stmtDp->execute(['id' => $id_daftar_poli]);

                $this->pdo->commit();
                header("Location: " . base_url('?page=apotek&success=process'));

            } catch (\Exception $e) {
                $this->pdo->rollBack();
                echo "Error: " . $e->getMessage();
                exit; // Or redirect with error
            }
        }
    }
}
