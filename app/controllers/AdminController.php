<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Handphone.php';

class AdminController extends BaseController {
    private $handphoneModel;

    public function __construct() {
        parent::__construct();
        if (!isset($_SESSION['admin_logged_in'])) {
            header('Location: ' . url('admin/login'));
            exit;
        }
        $this->handphoneModel = new Handphone($this->db);
    }

    public function dashboard() {
        $stats = [
            'totalHandphones' => $this->handphoneModel->countAll(),
            'totalCriterias' => $this->db->query("SELECT COUNT(*) FROM criterias")->fetchColumn(),
            'totalProfiles' => $this->db->query("SELECT COUNT(*) FROM profiles")->fetchColumn(),
            'totalWithImages' => $this->handphoneModel->countWithImages()
        ];
        
        $data = [
            'title' => 'Dashboard',
            'stats' => $stats,
            'latest' => $this->handphoneModel->getLatest(5)
        ];
        return $this->view('admin/dashboard', $data);
    }

    public function handphones() {
        $page = (int)($_GET['page'] ?? 1);
        $search = $_GET['q'] ?? '';
        $limit = 8;
        $offset = ($page - 1) * $limit;

        $data = [
            'title' => 'Daftar Handphone',
            'handphones' => $this->handphoneModel->searchAndPaginate($search, $limit, $offset),
            'total' => $this->handphoneModel->countSearch($search),
            'page' => $page,
            'limit' => $limit,
            'search' => $search
        ];
        return $this->view('admin/handphones/index', $data);
    }
}
