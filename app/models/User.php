<?php
namespace App\Models;

use PDO;

class User
{
    /**
     * @var \PDO
     */
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * @param string $username
     * @return array|false
     */
    public function findByUsername($username)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
        $stmt->execute(['username' => $username]);
        return $stmt->fetch();
    }

    public function login($username, $password)
    {
        $user = $this->findByUsername($username);
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }

    public function create($username, $password, $role, $fullname, $id_poli = null)
    {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->pdo->prepare("INSERT INTO users (username, password, role, fullname, id_poli) VALUES (:username, :password, :role, :fullname, :id_poli)");
        return $stmt->execute([
            'username' => $username,
            'password' => $hash,
            'role' => $role,
            'fullname' => $fullname,
            'id_poli' => $id_poli
        ]);
    }

    /**
     * @param int $id
     * @return array|false
     */
    public function find($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function updateProfile($id, $fullname, $password = null)
    {
        if ($password) {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $this->pdo->prepare("UPDATE users SET fullname = :fullname, password = :password WHERE id = :id");
            return $stmt->execute(['fullname' => $fullname, 'password' => $hash, 'id' => $id]);
        } else {
            $stmt = $this->pdo->prepare("UPDATE users SET fullname = :fullname WHERE id = :id");
            return $stmt->execute(['fullname' => $fullname, 'id' => $id]);
        }
    }

    public function updateRole($id, $role, $id_poli = null)
    {
        $stmt = $this->pdo->prepare("UPDATE users SET role = :role, id_poli = :id_poli WHERE id = :id");
        return $stmt->execute(['role' => $role, 'id_poli' => $id_poli, 'id' => $id]);
    }

    /**
     * @return array
     */
    public function getAll()
    {
        $stmt = $this->pdo->query("
            SELECT users.*, poli.nama_poli 
            FROM users 
            LEFT JOIN poli ON users.id_poli = poli.id 
            ORDER BY users.created_at DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM users WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function updateSessionToken($id, $token)
    {
        $stmt = $this->pdo->prepare("UPDATE users SET session_token = :token WHERE id = :id");
        return $stmt->execute(['token' => $token, 'id' => $id]);
    }

    public function getSessionToken($id)
    {
        $stmt = $this->pdo->prepare("SELECT session_token FROM users WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetchColumn();
    }
}
