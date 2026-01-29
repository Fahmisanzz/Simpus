<?php
namespace App\Models;

use PDO;

class Poli
{
    protected $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll()
    {
        $stmt = $this->pdo->query("SELECT * FROM poli ORDER BY nama_poli ASC");
        return $stmt->fetchAll();
    }

    /**
     * @return array|false
     */
    public function find($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM poli WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function create($nama_poli, $status = 'buka', $kode_poli = 'A', $biaya_jasa = 50000)
    {
        $stmt = $this->pdo->prepare("INSERT INTO poli (nama_poli, status, kode_poli, biaya_jasa) VALUES (:nama, :status, :kode, :biaya)");
        return $stmt->execute([
            'nama' => $nama_poli,
            'status' => $status,
            'kode' => $kode_poli,
            'biaya' => $biaya_jasa
        ]);
    }

    public function update($id, $nama_poli, $status, $kode_poli, $biaya_jasa)
    {
        $stmt = $this->pdo->prepare("UPDATE poli SET nama_poli = :nama, status = :status, kode_poli = :kode, biaya_jasa = :biaya WHERE id = :id");
        return $stmt->execute([
            'id' => $id,
            'nama' => $nama_poli,
            'status' => $status,
            'kode' => $kode_poli,
            'biaya' => $biaya_jasa
        ]);
    }

    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM poli WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
