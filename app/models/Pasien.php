<?php
namespace App\Models;

use PDO;

class Pasien
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll()
    {
        $stmt = $this->pdo->query("SELECT * FROM pasien WHERE deleted_at IS NULL ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public function search($keyword)
    {
        $keyword = "%$keyword%";
        $stmt = $this->pdo->prepare("SELECT * FROM pasien WHERE (nama LIKE :k OR no_rm LIKE :k OR nik LIKE :k) AND deleted_at IS NULL ORDER BY created_at DESC");
        $stmt->execute(['k' => $keyword]);
        return $stmt->fetchAll();
    }

    public function find($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM pasien WHERE id = :id AND deleted_at IS NULL");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function create($data)
    {
        $no_rm = $this->generateNoRM();
        $stmt = $this->pdo->prepare("INSERT INTO pasien (no_rm, nik, nama, tgl_lahir, jenis_kelamin, pekerjaan, agama, status_pernikahan, alamat, no_hp, no_bpjs) VALUES (:no_rm, :nik, :nama, :tgl_lahir, :jenis_kelamin, :pekerjaan, :agama, :status_pernikahan, :alamat, :no_hp, :no_bpjs)");
        return $stmt->execute([
            'no_rm' => $no_rm,
            'nik' => $data['nik'],
            'nama' => $data['nama'],
            'tgl_lahir' => $data['tgl_lahir'],
            'jenis_kelamin' => $data['jenis_kelamin'],
            'pekerjaan' => $data['pekerjaan'] ?? null,
            'agama' => $data['agama'] ?? null,
            'status_pernikahan' => $data['status_pernikahan'] ?? null,
            'alamat' => $data['alamat'],
            'no_hp' => $data['no_hp'] ?? null,
            'no_bpjs' => $data['no_bpjs']
        ]);
    }

    public function update($id, $data)
    {
        $stmt = $this->pdo->prepare("UPDATE pasien SET nik = :nik, nama = :nama, tgl_lahir = :tgl_lahir, jenis_kelamin = :jenis_kelamin, pekerjaan = :pekerjaan, agama = :agama, status_pernikahan = :status_pernikahan, alamat = :alamat, no_hp = :no_hp, no_bpjs = :no_bpjs, updated_at = NOW() WHERE id = :id");
        return $stmt->execute([
            'id' => $id,
            'nik' => $data['nik'],
            'nama' => $data['nama'],
            'tgl_lahir' => $data['tgl_lahir'],
            'jenis_kelamin' => $data['jenis_kelamin'],
            'pekerjaan' => $data['pekerjaan'] ?? null,
            'agama' => $data['agama'] ?? null,
            'status_pernikahan' => $data['status_pernikahan'] ?? null,
            'alamat' => $data['alamat'],
            'no_hp' => $data['no_hp'] ?? null,
            'no_bpjs' => $data['no_bpjs']
        ]);
    }

    public function delete($id)
    {
        $stmt = $this->pdo->prepare("UPDATE pasien SET deleted_at = NOW() WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function getDeleted()
    {
        $stmt = $this->pdo->query("SELECT * FROM pasien WHERE deleted_at IS NOT NULL ORDER BY deleted_at DESC");
        return $stmt->fetchAll();
    }

    public function restore($id)
    {
        $stmt = $this->pdo->prepare("UPDATE pasien SET deleted_at = NULL WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function permanentDelete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM pasien WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function findWithTrash($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM pasien WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function findByNik($nik)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM pasien WHERE nik = :nik AND deleted_at IS NULL");
        $stmt->execute(['nik' => $nik]);
        return $stmt->fetch();
    }

    public function findByNoRm($no_rm)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM pasien WHERE no_rm = :no_rm AND deleted_at IS NULL");
        $stmt->execute(['no_rm' => $no_rm]);
        return $stmt->fetch();
    }

    private function generateNoRM()
    {
        // Format: RMYYYYMMXXXX (e.g., RM2023100001) - NO HYPHENS for better barcode scanning
        $prefix = "RM" . date('Ym');

        // Get last RM
        $stmt = $this->pdo->prepare("SELECT no_rm FROM pasien WHERE no_rm LIKE :prefix ORDER BY no_rm DESC LIMIT 1");
        $stmt->execute(['prefix' => $prefix . '%']);
        $last = $stmt->fetchColumn();

        if ($last) {
            // Take the last 4 digits
            $last_number = (int) substr($last, -4);
            $new_number = $last_number + 1;
        } else {
            $new_number = 1;
        }

        return $prefix . str_pad($new_number, 4, '0', STR_PAD_LEFT);
    }
}
