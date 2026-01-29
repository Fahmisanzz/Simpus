<?php
namespace App\Controllers;

use App\Models\Pasien;
use App\Helpers\BarcodeHelper;
use PDO;

class PasienController
{
    protected $pdo;
    protected $pasienModel;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        $this->pasienModel = new Pasien($pdo);

        // RBAC Check
        if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'loket', 'poli'])) {
            // If kasir tries to access, redirect. (Kasir uses PembayaranController which reads Pasien data via SQL joins, so they don't strictly need PasienController index)
            header("Location: " . base_url('?page=dashboard'));
            exit;
        }
    }

    public function index()
    {
        if (isset($_GET['search']) && !empty($_GET['search'])) {
            $pasiens = $this->pasienModel->search($_GET['search']);
        } else {
            $pasiens = $this->pasienModel->getAll();
        }
        $title = "Data Pasien";

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/layouts/sidebar.php';
        require __DIR__ . '/../views/pasien/index.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function create()
    {
        $title = "Tambah Pasien";

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/layouts/sidebar.php';
        require __DIR__ . '/../views/pasien/create.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nik' => $_POST['nik'],
                'nama' => $_POST['nama'],
                'tgl_lahir' => $_POST['tgl_lahir'],
                'jenis_kelamin' => $_POST['jenis_kelamin'],
                'pekerjaan' => $_POST['pekerjaan'] ?? null,
                'agama' => $_POST['agama'] ?? null,
                'status_pernikahan' => $_POST['status_pernikahan'] ?? null,
                'alamat' => $_POST['alamat'],
                'no_hp' => $_POST['no_hp'] ?? null,
                'no_bpjs' => $_POST['no_bpjs'] ?? null
            ];

            $existingPasien = $this->pasienModel->findByNik($data['nik']);
            if ($existingPasien) {
                \App\Core\Flasher::setFlash('error', 'Gagal: NIK ' . $data['nik'] . ' sudah terdaftar atas nama ' . $existingPasien['nama'], 'Duplikasi Data');
                header("Location: " . base_url('?page=pasien&action=create'));
                exit;
            }

            if ($this->pasienModel->create($data)) {
                // Generate Barcode
                $newPasien = $this->pasienModel->findByNik($data['nik']);
                if ($newPasien) {
                    BarcodeHelper::generate($newPasien['no_rm']);
                }

                \App\Core\Flasher::setFlash('success', 'Data pasien berhasil ditambahkan', 'Berhasil');
                header("Location: " . base_url('?page=pasien'));
                exit;
            } else {
                \App\Core\Flasher::setFlash('error', 'Gagal menambahkan data pasien', 'Gagal');
            }
        }
    }

    public function edit()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header("Location: " . base_url('?page=pasien'));
            exit;
        }
        $pasien = $this->pasienModel->find($id);

        $title = "Edit Pasien";
        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/layouts/sidebar.php';
        require __DIR__ . '/../views/pasien/edit.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_GET['id'] ?? null;
            $data = [
                'nik' => $_POST['nik'],
                'nama' => $_POST['nama'],
                'tgl_lahir' => $_POST['tgl_lahir'],
                'jenis_kelamin' => $_POST['jenis_kelamin'],
                'pekerjaan' => $_POST['pekerjaan'] ?? null,
                'agama' => $_POST['agama'] ?? null,
                'status_pernikahan' => $_POST['status_pernikahan'] ?? null,
                'alamat' => $_POST['alamat'],
                'no_hp' => $_POST['no_hp'] ?? null,
                'no_bpjs' => $_POST['no_bpjs'] ?? null
            ];

            // Cek duplikasi NIK (kecuali punya sendiri)
            $existingPasien = $this->pasienModel->findByNik($data['nik']);
            if ($existingPasien && $existingPasien['id'] != $id) {
                \App\Core\Flasher::setFlash('error', 'Gagal: NIK ' . $data['nik'] . ' sudah digunakan oleh pasien lain (' . $existingPasien['nama'] . ')', 'Duplikasi Data');
                header("Location: " . base_url('?page=pasien&action=edit&id=' . $id));
                exit;
            }

            if ($this->pasienModel->update($id, $data)) {
                // Refresh Barcode (just in case, though RM shouldn't change, but consistent file update)
                $updatedPasien = $this->pasienModel->find($id);
                if ($updatedPasien) {
                    BarcodeHelper::generate($updatedPasien['no_rm']);
                }
                \App\Core\Flasher::setFlash('success', 'Data pasien berhasil diperbarui', 'Berhasil');
            } else {
                \App\Core\Flasher::setFlash('error', 'Gagal memperbarui data pasien', 'Gagal');
            }
            header("Location: " . base_url('?page=pasien'));
            exit;
        }
    }

    public function show()
    {
        $id = $_GET['id'] ?? 0;
        $pasien = $this->pasienModel->find($id);

        if (!$pasien) {
            echo "Pasien tidak ditemukan.";
            return;
        }

        // Fetch Visit History
        $stmtHistory = $this->pdo->prepare("
            SELECT dp.*, pl.nama_poli, rm.diagnosa 
            FROM daftar_poli dp 
            JOIN poli pl ON dp.id_poli = pl.id 
            LEFT JOIN rekam_medis rm ON dp.id = rm.id_daftar_poli 
            WHERE dp.id_pasien = :id 
            ORDER BY dp.tgl_kunjung DESC, dp.created_at DESC
        ");
        $stmtHistory->execute(['id' => $id]);
        $riwayat = $stmtHistory->fetchAll();

        $title = "Detail Pasien - " . $pasien['nama'];

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/layouts/sidebar.php';
        require __DIR__ . '/../views/pasien/view.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }
    public function delete()
    {
        $id = $_GET['id'] ?? null;
        if ($id) {
            if ($this->pasienModel->delete($id)) {
                \App\Core\Flasher::setFlash('success', 'Data pasien berhasil dihapus (Soft Delete)', 'Berhasil');
            } else {
                \App\Core\Flasher::setFlash('error', 'Gagal menghapus data pasien', 'Gagal');
            }
        }
        header("Location: " . base_url('?page=pasien'));
        exit;
    }

    public function scan()
    {
        $no_rm = isset($_GET['no_rm']) ? trim($_GET['no_rm']) : (isset($_POST['no_rm']) ? trim($_POST['no_rm']) : null);
        $pasien = null;
        $riwayat = [];
        $message = null;

        if ($no_rm) {
            // Search Patient by No RM using Model (respects Soft Delete)
            $pasien = $this->pasienModel->findByNoRm($no_rm);

            if ($pasien) {
                // Fetch Visit History
                $stmtHistory = $this->pdo->prepare("
                    SELECT dp.*, pl.nama_poli, rm.diagnosa 
                    FROM daftar_poli dp 
                    JOIN poli pl ON dp.id_poli = pl.id 
                    LEFT JOIN rekam_medis rm ON dp.id = rm.id_daftar_poli 
                    WHERE dp.id_pasien = :id 
                    ORDER BY dp.tgl_kunjung DESC, dp.created_at DESC
                ");
                $stmtHistory->execute(['id' => $pasien['id']]);
                $riwayat = $stmtHistory->fetchAll();
            } else {
                $message = "Pasien dengan No RM <strong>" . htmlspecialchars($no_rm) . "</strong> tidak ditemukan.";
            }
        }

        $title = "Scan Barcode Pasien";
        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/layouts/sidebar.php';
        require __DIR__ . '/../views/pasien/scan.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }
    public function trash()
    {
        // View Deleted Patients
        $deletedPasiens = $this->pasienModel->getDeleted();
        $title = "Tempat Sampah (Data Terhapus)";

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/layouts/sidebar.php';
        require __DIR__ . '/../views/pasien/trash.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function restore()
    {
        $id = $_GET['id'] ?? null;
        if ($id) {
            if ($this->pasienModel->restore($id)) {
                \App\Core\Flasher::setFlash('success', 'Data pasien berhasil dipulihkan', 'Berhasil');
            } else {
                \App\Core\Flasher::setFlash('error', 'Gagal memulihkan data pasien', 'Gagal');
            }
        }
        header("Location: " . base_url('?page=pasien&action=trash'));
        exit;
    }

    public function force_delete()
    {
        $id = $_GET['id'] ?? null;
        if ($id) {
            if ($this->pasienModel->permanentDelete($id)) {
                \App\Core\Flasher::setFlash('success', 'Data pasien dihapus permanen', 'Berhasil');
            } else {
                \App\Core\Flasher::setFlash('error', 'Gagal menghapus permanen data pasien', 'Gagal');
            }
        }
        header("Location: " . base_url('?page=pasien&action=trash'));
        exit;
    }
    public function cetakKartu()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header("Location: " . base_url('?page=pasien'));
            exit;
        }

        $pasien = $this->pasienModel->find($id);
        if (!$pasien) {
            echo "Pasien tidak ditemukan.";
            exit;
        }

        // Render HTML Card (Standard Print)
        require __DIR__ . '/../views/pasien/print_card.php';
    }

    public function regenerate()
    {
        // Require role admin
        if ($_SESSION['role'] !== 'admin') {
            die("Unauthorized");
        }

        $pasiens = $this->pasienModel->getAll(); // Includes deleted? NO. Model getAll is WHERE deleted_at IS NULL.
        $count = 0;

        foreach ($pasiens as $p) {
            if (BarcodeHelper::generate($p['no_rm'])) {
                $count++;
            }
        }

        \App\Core\Flasher::setFlash('success', "Berhasil membuat ulang $count barcode.", 'Selesai');
        header("Location: " . base_url('?page=pasien'));
        exit;
    }
    public function migrateRm()
    {
        if ($_SESSION['role'] !== 'admin') {
            die("Unauthorized");
        }

        $pasiens = $this->pasienModel->getAll();
        $count = 0;

        foreach ($pasiens as $p) {
            $oldRm = $p['no_rm'];
            // remove hyphens
            $newRm = str_replace('-', '', $oldRm);

            if ($oldRm !== $newRm) {
                // Direct update query to avoid 'updated_at' change or validation if any
                // But better use model or just PDO here
                $stmt = $this->pdo->prepare("UPDATE pasien SET no_rm = :new WHERE id = :id");
                if ($stmt->execute(['new' => $newRm, 'id' => $p['id']])) {
                    $count++;
                    // Also delete old barcode file if exists to avoid clutter
                    $oldFile = __DIR__ . '/../../public/uploads/barcodes/' . $oldRm . '.png';
                    if (file_exists($oldFile)) {
                        unlink($oldFile);
                    }
                }
            }
        }

        \App\Core\Flasher::setFlash('success', "Berhasil migrasi $count No RM.", 'Migrasi Selesai');
        // Redirect to regenerate to create new images immediately
        header("Location: " . base_url('?page=pasien&action=regenerate'));
        exit;
    }
}
