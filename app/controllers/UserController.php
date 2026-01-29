<?php
namespace App\Controllers;

use App\Models\User;
use PDO;

class UserController
{
    /**
     * @var \PDO
     */
    protected $pdo;

    /**
     * @var User
     */
    protected $userModel;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        $this->userModel = new User($pdo);

        // RBAC: Admin Only
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            header("Location: " . base_url('?page=dashboard'));
            exit;
        }
    }

    public function index()
    {
        $users = $this->userModel->getAll();
        $title = "Manajemen User";

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/layouts/sidebar.php';
        require __DIR__ . '/../views/users/index.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function create()
    {
        $title = "Link User Baru";
        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/layouts/sidebar.php';
        require __DIR__ . '/../views/users/create.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fullname = $_POST['fullname'];
            $username = $_POST['username'];
            $password = $_POST['password'];
            $role = $_POST['role'];
            $id_poli = !empty($_POST['id_poli']) ? $_POST['id_poli'] : null;

            // Check if username exists
            if ($this->userModel->findByUsername($username)) {
                echo "<script>alert('Username sudah digunakan!'); history.back();</script>";
                return;
            }

            if ($this->userModel->create($username, $password, $role, $fullname, $id_poli)) {
                header("Location: " . base_url('?page=user'));
                exit;
            } else {
                echo "Gagal menyimpan user.";
            }
        }
    }

    public function edit()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header("Location: " . base_url('?page=user'));
            exit;
        }

        $user = $this->userModel->find($id);
        if (!$user) {
            echo "User tidak ditemukan.";
            exit;
        }

        // Fetch Poli for Dropdown
        $stmt = $this->pdo->query("SELECT * FROM poli");
        $polis = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $title = "Edit User";
        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/layouts/sidebar.php';
        require __DIR__ . '/../views/users/edit.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $fullname = $_POST['fullname'];
            $password = !empty($_POST['password']) ? $_POST['password'] : null;
            $role = $_POST['role'];
            $id_poli = !empty($_POST['id_poli']) ? $_POST['id_poli'] : null;

            // Update Profile (Name & Password)
            $this->userModel->updateProfile($id, $fullname, $password);

            // Update Role & Poli
            $this->userModel->updateRole($id, $role, $id_poli);

            header("Location: " . base_url('?page=user'));
            exit;
        }
    }

    public function delete()
    {
        $id = $_GET['id'] ?? null;
        if ($id) {
            // Prevent deleting self
            if ($id == $_SESSION['user_id']) {
                echo "<script>alert('Tidak dapat menghapus akun sendiri!'); window.location='" . base_url('?page=user') . "';</script>";
                return;
            }

            $this->userModel->delete($id);
        }
        header("Location: " . base_url('?page=user'));
        exit;
    }
}
