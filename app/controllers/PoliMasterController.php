<?php
namespace App\Controllers;

use App\Models\Poli;
use PDO;

class PoliMasterController extends \App\Core\Controller
{
    protected $pdo;

    /** @var \App\Models\Poli */
    protected $poliModel;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        $this->poliModel = new Poli($pdo);

        // RBAC: Admin Only
        $this->checkRole(['admin']);
    }

    public function index()
    {
        $polis = $this->poliModel->getAll();
        $title = "Manajemen Poli";

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/layouts/sidebar.php';
        require __DIR__ . '/../views/poli_master/index.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function create()
    {
        $title = "Tambah Poli Baru";
        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/layouts/sidebar.php';
        require __DIR__ . '/../views/poli_master/create.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama_poli = $_POST['nama_poli'];
            $status = $_POST['status'];
            $kode_poli = $_POST['kode_poli'] ?? 'A';
            $biaya_jasa = $_POST['biaya_jasa'] ?? 50000;

            if ($this->poliModel->create($nama_poli, $status, $kode_poli, $biaya_jasa)) {
                \App\Core\Flasher::setFlash('success', 'Poli berhasil ditambahkan', 'Berhasil');
                header("Location: " . base_url('?page=poli_master'));
                exit;
            } else {
                \App\Core\Flasher::setFlash('error', 'Gagal menyimpan poli', 'Gagal');
                header("Location: " . base_url('?page=poli_master&action=create'));
                exit;
            }
        }
    }

    public function edit()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header("Location: " . base_url('?page=poli_master'));
            exit;
        }

        $poli = $this->poliModel->find($id);
        if (!$poli) {
            echo "Poli tidak ditemukan.";
            exit;
        }

        $title = "Edit Poli";
        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/layouts/sidebar.php';
        require __DIR__ . '/../views/poli_master/edit.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $nama_poli = $_POST['nama_poli'];
            $status = $_POST['status'];
            $kode_poli = $_POST['kode_poli'];
            $biaya_jasa = $_POST['biaya_jasa'];

            if ($this->poliModel->update($id, $nama_poli, $status, $kode_poli, $biaya_jasa)) {
                \App\Core\Flasher::setFlash('success', 'Poli berhasil diperbarui', 'Berhasil');
            } else {
                \App\Core\Flasher::setFlash('error', 'Gagal update poli', 'Gagal');
            }
            header("Location: " . base_url('?page=poli_master'));
            exit;
        }
    }

    public function delete()
    {
        $id = $_GET['id'] ?? null;
        if ($id) {
            if ($this->poliModel->delete($id)) {
                \App\Core\Flasher::setFlash('success', 'Poli berhasil dihapus', 'Berhasil');
            } else {
                \App\Core\Flasher::setFlash('error', 'Gagal menghapus poli', 'Gagal');
            }
        }
        header("Location: " . base_url('?page=poli_master'));
        exit;
    }
}
