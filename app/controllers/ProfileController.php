<?php
namespace App\Controllers;

use App\Models\User;
use PDO;

class ProfileController
{
    protected $pdo;
    protected $userModel;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        $this->userModel = new User($pdo);
    }

    public function index()
    {
        $userId = $_SESSION['user_id'];
        $user = $this->userModel->find($userId);

        $title = "Pengaturan Profil";
        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/layouts/sidebar.php';
        require __DIR__ . '/../views/profile/index.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = $_SESSION['user_id'];
            $fullname = $_POST['fullname'];
            $password = !empty($_POST['password']) ? $_POST['password'] : null;

            if ($this->userModel->updateProfile($userId, $fullname, $password)) {
                // Update session
                $_SESSION['fullname'] = $fullname;
                header("Location: " . base_url('?page=profile&success=1'));
            } else {
                header("Location: " . base_url('?page=profile&error=1'));
            }
            exit;
        }
    }
}
