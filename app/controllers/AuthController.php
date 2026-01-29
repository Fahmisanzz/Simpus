<?php
namespace App\Controllers;

use App\Models\User;
use PDO;

class AuthController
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
        $this->login();
    }

    public function login()
    {
        // If already logged in, redirect to dashboard
        if (isset($_SESSION['user_id'])) {
            header("Location: " . base_url('?page=dashboard'));
            exit;
        }

        // Check for Single Session Error
        if (isset($_GET['error']) && $_GET['error'] == 'single_session') {
            $error = "Sesi Anda telah berakhir karena akun ini login di perangkat lain.";
        }

        // Load view
        require __DIR__ . '/../views/auth/login.php';
    }

    public function authenticate()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';

            $user = $this->userModel->login($username, $password);

            if ($user) {
                // Regenerate Session ID for security
                session_regenerate_id(true);

                // Generate and store Single Session Token
                $token = bin2hex(random_bytes(32));
                $this->userModel->updateSessionToken($user['id'], $token);

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['fullname'] = $user['fullname'];
                $_SESSION['id_poli'] = $user['id_poli'] ?? null;
                $_SESSION['session_token'] = $token;

                header("Location: " . base_url('?page=dashboard'));
                exit;
            } else {
                $error = "Username atau password salah.";
                require __DIR__ . '/../views/auth/login.php';
            }
        }
    }

    public function logout()
    {
        session_destroy();
        header("Location: " . base_url('?page=auth&action=login'));
        exit;
    }
}
