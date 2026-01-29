<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Screening;
use App\Models\DaftarPoli;

class ScreeningController extends Controller
{
    private $screeningModel;
    /** @var DaftarPoli */
    private $daftarPoliModel;

    public function __construct($pdo)
    {
        $this->screeningModel = new Screening($pdo);
        $this->daftarPoliModel = new DaftarPoli($pdo);

        if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'perawat'])) {
            header("Location: " . base_url('?page=dashboard'));
            exit;
        }
    }

    private function view($path, $data = [])
    {
        extract($data);
        require __DIR__ . '/../Views/' . $path . '.php';
    }

    public function index()
    {
        // Get queue for screening (status = 'menunggu_screening')
        // We need to implement getQueueByStatus in DaftarPoli model first or use existing method
        // Existing getWaitingList gets 'menunggu', let's check if we need a new method.
        // For now preventing error by just passing empty array if method missing
        // Ideally: $antrian = $this->daftarPoliModel->getQueueByStatus('menunggu_screening');
        $antrian = $this->daftarPoliModel->getQueueByStatus('menunggu_screening');

        $this->view('layouts/header', ['title' => 'Antrian Screening']);
        $this->view('layouts/sidebar');
        $this->view('screening/index', ['antrian' => $antrian]);
        $this->view('layouts/footer');
    }

    public function create($id_daftar_poli = null)
    {
        // Fallback if ID not passed in argument
        if (!$id_daftar_poli) {
            $id_daftar_poli = $_GET['id'] ?? null;
        }

        // $id_daftar_poli is the ID of the visit
        $visit = $this->daftarPoliModel->find($id_daftar_poli);

        if (!$visit) {
            header('Location: ' . base_url('?page=screening'));
            exit;
        }

        $this->view('layouts/header', ['title' => 'Input Screening']);
        $this->view('layouts/sidebar');
        $this->view('screening/create', ['visit' => $visit]);
        $this->view('layouts/footer');
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_daftar_poli = $_POST['id_daftar_poli'];

            $data = [
                'id_daftar_poli' => $id_daftar_poli,
                'berat_badan' => $_POST['berat_badan'] ?? null,
                'tinggi_badan' => $_POST['tinggi_badan'] ?? null,
                'suhu_tubuh' => $_POST['suhu_tubuh'] ?? null,
                'tekanan_darah' => $_POST['tekanan_darah'] ?? null,
                'keluhan_utama' => $_POST['keluhan_utama'] ?? null,
                'hpht' => $_POST['hpht'] ?? null,
                'lingkar_lengan' => $_POST['lingkar_lengan'] ?? null,
                'riwayat_sakit_gigi' => $_POST['riwayat_sakit_gigi'] ?? null,
                'djj' => $_POST['djj'] ?? null,
                'status_mental' => $_POST['status_mental'] ?? null,
                'resiko_jatuh' => $_POST['resiko_jatuh'] ?? null,
                'catatan_lansia' => $_POST['catatan_lansia'] ?? null,
                'alergi_makanan' => $_POST['alergi_makanan'] ?? null,
                'pantangan_makanan' => $_POST['pantangan_makanan'] ?? null
            ];

            if ($this->screeningModel->create($data)) {
                // Update status to 'menunggu_dokter'
                $this->daftarPoliModel->updateStatus($id_daftar_poli, 'menunggu_dokter');
                header('Location: ' . base_url('?page=screening&status=success'));
            } else {
                header('Location: ' . base_url('?page=screening&action=create&id=' . $id_daftar_poli . '&status=failed'));
            }
        }
    }
}
