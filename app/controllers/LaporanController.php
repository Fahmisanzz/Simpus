<?php
namespace App\Controllers;

use PDO;

class LaporanController extends \App\Core\Controller
{
    protected $pdo;
    protected $daftarPoliModel;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        // RBAC Check via BaseController
        // Implicitly allows 'admin'. If others need access, add them.
        $this->checkRole(['admin']);

        $this->daftarPoliModel = new \App\Models\DaftarPoli($pdo);
    }

    public function index()
    {
        $startDate = $_GET['start_date'] ?? date('Y-m-01');
        $endDate = $_GET['end_date'] ?? date('Y-m-d');
        $search = $_GET['search'] ?? '';

        $laporan = $this->daftarPoliModel->getLaporan($startDate, $endDate, $search);

        // Calculate Total Pendapatan
        $totalPendapatan = 0;
        foreach ($laporan as $row) {
            if ($row['status_bayar'] == 'lunas') {
                $totalPendapatan += $row['total_biaya'];
            }
        }

        // Sort Trend by Date (Ascending)
        // Reverted as per request to move to Dashboard

        $title = "Laporan Kunjungan & Pendapatan";

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/layouts/sidebar.php';
        require __DIR__ . '/../views/laporan/index.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function export()
    {
        $startDate = $_GET['start_date'] ?? date('Y-m-01');
        $endDate = $_GET['end_date'] ?? date('Y-m-d');
        $search = $_GET['search'] ?? '';

        $laporan = $this->daftarPoliModel->getLaporan($startDate, $endDate, $search);

        // Headers for Excel
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=Laporan_Simpus_" . date('Ymd_His') . ".xls");
        header("Pragma: no-cache");
        header("Expires: 0");

        // Output data as HTML Table (Excel interprets this correctly)
        echo '<table border="1">';
        echo '<thead>
                <tr>
                    <th style="background-color: #f2f2f2;">No</th>
                    <th style="background-color: #f2f2f2;">Tanggal</th>
                    <th style="background-color: #f2f2f2;">No RM</th>
                    <th style="background-color: #f2f2f2;">Nama Pasien</th>
                    <th style="background-color: #f2f2f2;">Poli</th>
                    <th style="background-color: #f2f2f2;">Status Bayar</th>
                    <th style="background-color: #f2f2f2;">Total Biaya</th>
                </tr>
              </thead>';
        echo '<tbody>';

        $totalPendapatan = 0;
        $no = 1;
        foreach ($laporan as $row) {
            $statusBayar = $row['status_bayar'] == 'lunas' ? 'Lunas' : 'Belum';
            $biaya = $row['status_bayar'] == 'lunas' ? $row['total_biaya'] : 0;
            $totalPendapatan += $biaya;

            echo '<tr>';
            echo '<td>' . $no++ . '</td>';
            echo '<td>' . date('d-m-Y', strtotime($row['tgl_kunjung'])) . '</td>';
            echo '<td>' . $row['no_rm'] . '</td>';
            echo '<td>' . $row['nama_pasien'] . '</td>';
            echo '<td>' . $row['nama_poli'] . '</td>';
            echo '<td>' . $statusBayar . '</td>';
            echo '<td>Rp ' . number_format($biaya, 0, ',', '.') . '</td>';
            echo '</tr>';
        }

        echo '<tr>
                <td colspan="6" align="right"><strong>Total Pendapatan</strong></td>
                <td><strong>Rp ' . number_format($totalPendapatan, 0, ',', '.') . '</strong></td>
              </tr>';
        echo '</tbody>';
        echo '</table>';
        exit;
    }
    public function topDiagnosa()
    {
        $startDate = $_GET['start_date'] ?? date('Y-m-01');
        $endDate = $_GET['end_date'] ?? date('Y-m-d');

        // Extract diagnosis code from [CODE] Description format
        // This is tricky if code is inside text. Assuming format "[CODE] Text".
        // Use SUBSTRING_INDEX or Regex in SQL if supported, or fetch and process in PHP.
        // Simple Group By diagnosa column first.
        $stmt = $this->pdo->prepare("
            SELECT TRIM(UPPER(diagnosa)) as diagnosa, COUNT(*) as jumlah 
            FROM rekam_medis rm
            JOIN daftar_poli dp ON rm.id_daftar_poli = dp.id
            WHERE dp.tgl_kunjung BETWEEN :s AND :e
            GROUP BY TRIM(UPPER(diagnosa))
            ORDER BY jumlah DESC
            LIMIT 10
        ");
        $stmt->execute(['s' => $startDate, 'e' => $endDate]);
        $topDiagnosa = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $title = "Laporan 10 Besar Penyakit";
        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/layouts/sidebar.php';
        require __DIR__ . '/../views/laporan/top_diagnosa.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }
}
