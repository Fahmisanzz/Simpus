<?php
namespace App\Controllers;

use PDO;

class SuratController
{
    protected $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        // Access: Admin, Dokter, Poli
        if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'poli', 'dokter'])) {
            header("Location: " . base_url('?page=dashboard'));
            exit;
        }
    }

    public function index()
    {
        // List generated letters? For now redirect to dashboard or show form selection
        header("Location: " . base_url('?page=poli'));
    }

    public function create()
    {
        $type = $_GET['type'] ?? 'sakit'; // sakit, sehat, rujukan
        $id_pasien = $_GET['id_pasien'] ?? null;

        if (!$id_pasien) {
            echo "ID Pasien is required";
            exit;
        }

        // Fetch Patient
        $stmt = $this->pdo->prepare("SELECT * FROM pasien WHERE id = :id");
        $stmt->execute(['id' => $id_pasien]);
        $pasien = $stmt->fetch();

        if (!$pasien) {
            echo "Pasien not found";
            exit;
        }

        $title = "Buat Surat " . ucfirst($type);
        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/layouts/sidebar.php';
        require __DIR__ . '/../views/surat/create.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function print()
    {
        // Handle form submission and show Print View
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $type = $_POST['type'];
            $id_pasien = $_POST['id_pasien'];

            // Collect data based on type
            $data = $_POST;

            // Fetch Patient again for details
            $stmt = $this->pdo->prepare("SELECT * FROM pasien WHERE id = :id");
            $stmt->execute(['id' => $id_pasien]);
            $pasien = $stmt->fetch();

            // Fetch Poli/Doctor Details
            $nama_poli = '';
            if (isset($_SESSION['id_poli'])) {
                $stmtPoli = $this->pdo->prepare("SELECT nama_poli FROM poli WHERE id = :id");
                $stmtPoli->execute(['id' => $_SESSION['id_poli']]);
                $nama_poli = $stmtPoli->fetchColumn();
            }

            // Render Print View (No Layouts)
            require __DIR__ . '/../views/surat/print.php';
        }
    }
}
