<?php
namespace App\Controllers;

use PDO;

class SeederController
{
    protected $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function index()
    {
        echo "<h1>Seeding Database...</h1>";
        $users = [
            [
                'username' => 'admin',
                'password' => 'admin123',
                'role' => 'admin',
                'fullname' => 'Administrator'
            ],
            [
                'username' => 'perawat',
                'password' => 'perawat123',
                'role' => 'perawat',
                'fullname' => 'Perawat Siti'
            ],
            [
                'username' => 'dokter',
                'password' => 'dokter123',
                'role' => 'dokter',
                'fullname' => 'Dr. Budi Santoso'
            ],
            [
                'username' => 'kasir',
                'password' => 'kasir123',
                'role' => 'kasir',
                'fullname' => 'Kasir Andi'
            ]
        ];

        foreach ($users as $user) {
            // Check if exists
            $stmt = $this->pdo->prepare("SELECT id FROM users WHERE username = ?");
            $stmt->execute([$user['username']]);
            if ($stmt->fetch()) {
                echo "User {$user['username']} already exists.<br>";
                continue;
            }

            // Create
            $hash = password_hash($user['password'], PASSWORD_BCRYPT);
            $stmtInsert = $this->pdo->prepare("INSERT INTO users (username, password, role, fullname) VALUES (:u, :p, :r, :f)");
            $stmtInsert->execute([
                'u' => $user['username'],
                'p' => $hash,
                'r' => $user['role'],
                'f' => $user['fullname']
            ]);
            echo "User {$user['username']} created.<br>";
        }

        echo "<br>Done! <a href='" . base_url('?page=auth&action=login') . "'>Go to Login</a>";
    }
}
