<?php
namespace App\Models;

use PDO;

class Screening
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function create($data)
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO screening (id_daftar_poli, berat_badan, tinggi_badan, suhu_tubuh, tekanan_darah, keluhan_utama, hpht, lingkar_lengan, djj, riwayat_sakit_gigi, status_mental, resiko_jatuh, catatan_lansia, alergi_makanan, pantangan_makanan)
            VALUES (:id_daftar_poli, :berat_badan, :tinggi_badan, :suhu_tubuh, :tekanan_darah, :keluhan_utama, :hpht, :lingkar_lengan, :djj, :riwayat_sakit_gigi, :status_mental, :resiko_jatuh, :catatan_lansia, :alergi_makanan, :pantangan_makanan)
        ");
        return $stmt->execute($data);
    }

    public function getByDaftarPoliId($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM screening WHERE id_daftar_poli = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
