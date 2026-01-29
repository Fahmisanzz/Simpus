<?php
namespace App\Controllers;

use PDO;

class DiagnosaController
{
    protected $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function search()
    {
        header('Content-Type: application/json');

        $query = $_GET['q'] ?? '';

        if (strlen($query) < 2) {
            echo json_encode([]);
            exit;
        }

        // Search by code or name
        $sql = "SELECT * FROM master_diagnosa 
                WHERE kode LIKE :q OR nama_penyakit LIKE :q 
                LIMIT 10";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['q' => "%$query%"]);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode($results);
        exit;
    }
}
