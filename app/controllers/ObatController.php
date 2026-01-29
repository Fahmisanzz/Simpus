<?php
namespace App\Controllers;

use PDO;

class ObatController
{
    protected $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        // RBAC Check
        if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'apoteker'])) {
            header("Location: " . base_url('?page=dashboard'));
            exit;
        }
    }

    public function index()
    {
        $stmt = $this->pdo->query("SELECT * FROM obat ORDER BY nama_obat ASC");
        $obats = $stmt->fetchAll();

        $title = "Data Obat";
        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/layouts/sidebar.php';
        require __DIR__ . '/../views/obat/index.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function create()
    {
        $title = "Tambah Obat";
        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/layouts/sidebar.php';
        require __DIR__ . '/../views/obat/create.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $kode = $_POST['kode_obat'];
            $nama = $_POST['nama_obat'];
            $stok = $_POST['stok'];
            $harga = $_POST['harga'];

            $stmt = $this->pdo->prepare("INSERT INTO obat (kode_obat, nama_obat, stok, harga) VALUES (:kode, :nama, :stok, :harga)");
            $stmt->execute([
                'kode' => $kode,
                'nama' => $nama,
                'stok' => $stok,
                'harga' => $harga
            ]);

            header("Location: " . base_url('?page=obat'));
            exit;
        }
    }
    public function edit()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header("Location: " . base_url('?page=obat'));
            exit;
        }

        $stmt = $this->pdo->prepare("SELECT * FROM obat WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $obat = $stmt->fetch();

        if (!$obat) {
            echo "Obat tidak ditemukan";
            exit;
        }

        $title = "Edit Obat";
        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/layouts/sidebar.php';
        require __DIR__ . '/../views/obat/edit.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $kode = $_POST['kode_obat'];
            $nama = $_POST['nama_obat'];
            $stok = $_POST['stok'];
            $harga = $_POST['harga'];

            $stmt = $this->pdo->prepare("UPDATE obat SET kode_obat = :kode, nama_obat = :nama, stok = :stok, harga = :harga WHERE id = :id");
            if (
                $stmt->execute([
                    'kode' => $kode,
                    'nama' => $nama,
                    'stok' => $stok,
                    'harga' => $harga,
                    'id' => $id
                ])
            ) {
                \App\Core\Flasher::setFlash('success', 'Data obat berhasil diperbarui', 'Sukses');
            } else {
                \App\Core\Flasher::setFlash('error', 'Gagal memperbarui data obat', 'Error');
            }

            header("Location: " . base_url('?page=obat'));
            exit;
        }
    }
}
