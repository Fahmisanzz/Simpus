<?php
namespace App\Models;

use PDO;

class DaftarPoli
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getActiveCall($date, $poliId = null)
    {
        $sql = "
            SELECT dp.*, p.nama, p.no_rm, pl.nama_poli,
                   TIMESTAMPDIFF(SECOND, dp.updated_at, NOW()) as seconds_ago
            FROM daftar_poli dp
            JOIN pasien p ON dp.id_pasien = p.id
            JOIN poli pl ON dp.id_poli = pl.id
            WHERE dp.tgl_kunjung = :t AND dp.status = 'dipanggil'
        ";

        $params = ['t' => $date];

        if ($poliId) {
            $sql .= " AND dp.id_poli = :pid";
            $params['pid'] = $poliId;
        }

        $sql .= " ORDER BY dp.updated_at DESC LIMIT 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getWaitingList($date, $limit = 5, $poliId = null)
    {
        $sql = "
            SELECT dp.id, dp.no_antrian, p.nama, pl.nama_poli 
            FROM daftar_poli dp
            JOIN pasien p ON dp.id_pasien = p.id
            JOIN poli pl ON dp.id_poli = pl.id
            WHERE dp.tgl_kunjung = :t AND (dp.status = 'menunggu_screening' OR dp.status = 'menunggu_dokter')
        ";

        $params = ['t' => $date];

        if ($poliId) {
            $sql .= " AND dp.id_poli = :pid";
            $params['pid'] = $poliId;
        }

        $sql .= " ORDER BY dp.created_at ASC LIMIT $limit";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getLaporan($startDate, $endDate, $search = '')
    {
        $sql = "SELECT dp.*, p.nama AS nama_pasien, p.no_rm, pl.nama_poli, 
                       (SELECT total_biaya FROM pembayaran WHERE id_daftar_poli = dp.id LIMIT 1) as total_biaya,
                       (SELECT status FROM pembayaran WHERE id_daftar_poli = dp.id LIMIT 1) as status_bayar,
                       (SELECT metode_bayar FROM pembayaran WHERE id_daftar_poli = dp.id LIMIT 1) as metode_bayar
                FROM daftar_poli dp 
                JOIN pasien p ON dp.id_pasien = p.id 
                JOIN poli pl ON dp.id_poli = pl.id 
                WHERE DATE(dp.tgl_kunjung) BETWEEN :start AND :end";

        $params = ['start' => $startDate, 'end' => $endDate];

        if (!empty($search)) {
            $sql .= " AND (p.nama LIKE :search OR p.no_rm LIKE :search)";
            $params['search'] = "%$search%";
        }

        $sql .= " ORDER BY dp.tgl_kunjung DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    /**
     * Get queue items by status
     *
     * @param string $status
     * @param string|null $date
     * @return array
     */
    public function getQueueByStatus($status, $date = null): array
    {
        $date = $date ?? date('Y-m-d');
        $stmt = $this->pdo->prepare("
            SELECT dp.*, p.nama, p.no_rm, p.alamat, pl.nama_poli 
            FROM daftar_poli dp
            JOIN pasien p ON dp.id_pasien = p.id
            JOIN poli pl ON dp.id_poli = pl.id
            WHERE dp.status = :status AND dp.tgl_kunjung = :date
            ORDER BY dp.created_at ASC
        ");
        $stmt->execute(['status' => $status, 'date' => $date]);
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $result ?: [];
    }

    public function updateStatus($id, $status)
    {
        $stmt = $this->pdo->prepare("UPDATE daftar_poli SET status = :status, updated_at = NOW() WHERE id = :id");
        return $stmt->execute(['id' => $id, 'status' => $status]);
    }

    public function find($id)
    {
        $stmt = $this->pdo->prepare("
            SELECT dp.*, p.nama, p.no_rm, p.tgl_lahir, p.jenis_kelamin, pl.nama_poli, pl.id as id_poli
            FROM daftar_poli dp
            JOIN pasien p ON dp.id_pasien = p.id
            JOIN poli pl ON dp.id_poli = pl.id
            WHERE dp.id = :id
        ");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getPatientVisitCount($poliId, $date = null)
    {
        $date = $date ?? date('Y-m-d');
        $stmt = $this->pdo->prepare("SELECT count(*) FROM daftar_poli WHERE id_poli = :poli_id AND tgl_kunjung = :date");
        $stmt->execute(['poli_id' => $poliId, 'date' => $date]);
        return $stmt->fetchColumn();
    }

    public function getQueueStatsPerPoli($date)
    {
        // Returns list of polis with their current queuing status
        $sql = "
            SELECT 
                p.id as id_poli,
                p.nama_poli,
                (SELECT COUNT(*) FROM daftar_poli WHERE id_poli = p.id AND tgl_kunjung = :d1 AND (status = 'menunggu_dokter' OR status = 'menunggu_screening')) as sisa_antrian,
                (SELECT no_antrian FROM daftar_poli WHERE id_poli = p.id AND tgl_kunjung = :d2 AND (status = 'dipanggil' OR status = 'diperiksa' OR status = 'selesai') ORDER BY updated_at DESC LIMIT 1) as called_queue
            FROM poli p
            WHERE p.status = 'buka'
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['d1' => $date, 'd2' => $date]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function checkRecentCall($currentPoliId = null)
    {
        // Check if ANY poli called in the last 5 seconds
        // Use PHP date to match insertion logic
        $date = date('Y-m-d');

        $stmt = $this->pdo->prepare("
            SELECT TIMESTAMPDIFF(SECOND, updated_at, NOW()) as seconds_ago, id_poli
            FROM daftar_poli 
            WHERE status = 'dipanggil' AND tgl_kunjung = :date
            ORDER BY updated_at DESC 
            LIMIT 1
        ");
        $stmt->execute(['date' => $date]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row && $row['seconds_ago'] !== null && $row['seconds_ago'] < 5) {
            if ($currentPoliId && $row['id_poli'] == $currentPoliId) {
                return false; // Same poli calling again, allow it
            }
            return true; // Conflict found
        }
        return false;
    }

    // Pharmacy Queue Methods
    public function getPharmacyQueue($date)
    {
        // Get patients waiting for meds (menunggu_obat) AND ready for pickup/payment (menunggu_bayar)
        // Order by: waiting for meds first, then meds ready
        $stmt = $this->pdo->prepare("
            SELECT dp.*, p.nama, p.no_rm, pl.nama_poli,
                   (CASE WHEN dp.status = 'menunggu_obat' THEN 1 ELSE 2 END) as priority
            FROM daftar_poli dp
            JOIN pasien p ON dp.id_pasien = p.id
            JOIN poli pl ON dp.id_poli = pl.id
            WHERE dp.tgl_kunjung = :t 
            AND (dp.status = 'menunggu_obat' OR dp.status = 'menunggu_bayar')
            ORDER BY priority ASC, dp.updated_at ASC
        ");
        $stmt->execute(['t' => $date]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getActivePharmacyCall($date)
    {
        // Get the most recent pharmacy call (status 'menunggu_bayar' and 'jumlah_panggil' > 0, OR just recent update?)
        // Usually we check for status 'dipanggil' but for Pharmacy we reuse main table status.
        // If we don't have a 'dipanggil_farmasi' status, we might use 'menunggu_bayar' + recent update time?
        // Let's assume 'menunggu_bayar' IS the state of being called/ready.

        // Better logic: Return the patient who was most recently updated to 'menunggu_bayar' (processed).
        $stmt = $this->pdo->prepare("
            SELECT dp.*, p.nama, p.no_rm, pl.nama_poli,
                   TIMESTAMPDIFF(SECOND, dp.updated_at, NOW()) as seconds_ago
            FROM daftar_poli dp
            JOIN pasien p ON dp.id_pasien = p.id
            JOIN poli pl ON dp.id_poli = pl.id
            WHERE dp.tgl_kunjung = :t 
            AND dp.status = 'menunggu_bayar'
            ORDER BY dp.updated_at DESC
            LIMIT 1
        ");
        $stmt->execute(['t' => $date]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getPharmacyStats($date)
    {
        $stmt = $this->pdo->prepare("
            SELECT 
                COUNT(*) as total_waiting,
                SUM(CASE WHEN pb.status = 'lunas' THEN 1 ELSE 0 END) as total_completed
            FROM daftar_poli dp
            LEFT JOIN pembayaran pb ON dp.id = pb.id_daftar_poli
            WHERE dp.tgl_kunjung = :t AND dp.status = 'selesai'
        ");
        $stmt->execute(['t' => $date]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
