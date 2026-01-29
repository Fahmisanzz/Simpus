<?php
namespace App\Controllers;

use PDO;
use PDOException;

class SetupController
{
    protected $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function fix_login()
    {
        echo '<div style="font-family: sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">';
        echo "<h1 style='color: #4361ee;'>SIMPUS Login Fixer</h1>";

        $username = 'admin';
        $password = 'admin123';
        $hash = password_hash($password, PASSWORD_BCRYPT);

        try {
            // 1. Check if table users exists
            $this->pdo->query("SELECT 1 FROM users LIMIT 1");

            // 2. Check if admin user exists
            $stmt = $this->pdo->prepare("SELECT * FROM users WHERE username = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch();

            if ($user) {
                // Update password
                $update = $this->pdo->prepare("UPDATE users SET password = ? WHERE username = ?");
                $update->execute([$hash, $username]);
                echo "<div style='color: #155724; background-color: #d4edda; border-color: #c3e6cb; padding: 15px; border-radius: 5px; margin-bottom: 20px;'>";
                echo "✅ User <b>admin</b> found.<br>";
                echo "✅ Password successfully reset to: <b>admin123</b>";
                echo "</div>";
            } else {
                // Create user
                $insert = $this->pdo->prepare("INSERT INTO users (username, password, role, fullname) VALUES (?, ?, 'admin', 'Administrator')");
                $insert->execute([$username, $hash]);
                echo "<div style='color: #004085; background-color: #cce5ff; border-color: #b8daff; padding: 15px; border-radius: 5px; margin-bottom: 20px;'>";
                echo "ℹ️ User <b>admin</b> was not found.<br>";
                echo "✅ Created new user <b>admin</b> with password: <b>admin123</b>";
                echo "</div>";
            }

            echo "<a href='" . base_url('?page=auth&action=login') . "' style='background-color: #4361ee; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block;'>Go to Login Page</a>";

        } catch (PDOException $e) {
            if (strpos($e->getMessage(), "doesn't exist") !== false) {
                echo "<div style='color: #721c24; background-color: #f8d7da; border-color: #f5c6cb; padding: 15px; border-radius: 5px;'>";
                echo "❌ <b>CRITICAL ERROR: Table 'users' does not exist!</b><br><br>";
                echo "It seems you haven't imported the database structure yet.<br>";
                echo "Please import the file: <code>c:\wamp64\www\antigravity\database.sql</code> using phpMyAdmin.";
                echo "</div>";
            } else {
                echo "<div style='color: red;'>Error: " . $e->getMessage() . "</div>";
            }
        }
        echo '</div>';
    }
}
