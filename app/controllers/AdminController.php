<?php
/**
 * Admin Controller
 * Mengelola admin panel: login, logout (POST+CSRF), dashboard, CRUD handphone
 */

require_once __DIR__ . '/../models/Admin.php';
require_once __DIR__ . '/../models/Handphone.php';

class AdminController extends BaseController {
    private $adminModel;
    private $handphoneModel;

    public function __construct() {
        parent::__construct();
        $this->adminModel = new Admin($this->db);
        $this->handphoneModel = new Handphone($this->db);
    }

    /**
     * Halaman login
     */
    public function login() {
        if (isLoggedIn()) {
            redirect('admin/dashboard');
        }

        if (isPost()) {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';
            $csrfToken = $_POST['csrf_token'] ?? '';

            if (!validateCSRFToken($csrfToken)) {
                setFlash('error', 'Token keamanan tidak valid');
                redirect('admin/login');
            }

            if ($username === '' || $password === '') {
                setFlash('error', 'Username dan password harus diisi');
                redirect('admin/login');
            }

            $admin = $this->adminModel->login($username, $password);

            if ($admin) {
                setLogin($admin);
                setFlash('success', 'Login berhasil');
                redirect('admin/dashboard');
            } else {
                setFlash('error', 'Username atau password salah');
                redirect('admin/login');
            }
        }

        $this->view('admin/login', [], false);
    }

    /**
     * Logout (wajib POST + CSRF)
     */
    public function logout() {
        if (!isPost()) {
            http_response_code(405);
            setFlash('error', 'Method logout tidak valid');
            redirect(isLoggedIn() ? 'admin/dashboard' : 'admin/login');
        }

        $csrfToken = $_POST['csrf_token'] ?? '';
        if (!validateCSRFToken($csrfToken)) {
            setFlash('error', 'Token keamanan tidak valid');
            redirect(isLoggedIn() ? 'admin/dashboard' : 'admin/login');
        }

        logout();
        setFlash('success', 'Logout berhasil');
        redirect('admin/login');
    }

    /**
     * Dashboard admin (4 stat cards + 5 HP terbaru)
     */
    public function dashboard() {
        requireLogin();

        $totalHandphones = $this->handphoneModel->countAll();
        $totalWithImages = $this->handphoneModel->countWithImages();
        $latestHandphones = $this->handphoneModel->getLatest(5);

        $totalCriterias = 0;
        $totalProfiles = 0;
        try {
            $totalCriterias = (int)$this->db->query("SELECT COUNT(*) FROM criterias")->fetchColumn();
            $totalProfiles = (int)$this->db->query("SELECT COUNT(*) FROM profiles")->fetchColumn();
        } catch (PDOException $e) {
            error_log('AdminController::dashboard error: ' . $e->getMessage());
        }

        $this->view('admin/dashboard', [
            'totalHandphones' => $totalHandphones,
            'totalCriterias' => $totalCriterias,
            'totalProfiles' => $totalProfiles,
            'totalWithImages' => $totalWithImages,
            'latestHandphones' => $latestHandphones,
        ], false);
    }

    /**
     * List handphone dengan search (?q=) & pagination (?page=)
     */
    public function handphones() {
        requireLogin();

        $searchQuery = trim($_GET['q'] ?? '');
        $perPage = 8;
        $totalFiltered = $this->handphoneModel->countSearch($searchQuery);
        $totalPages = max(1, (int)ceil($totalFiltered / $perPage));

        $currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        if ($currentPage < 1) $currentPage = 1;
        if ($currentPage > $totalPages) $currentPage = $totalPages;

        $offset = ($currentPage - 1) * $perPage;
        $handphones = $this->handphoneModel->searchAndPaginate($searchQuery, $perPage, $offset);

        $startRow = $totalFiltered > 0 ? $offset + 1 : 0;
        $endRow = min($offset + $perPage, $totalFiltered);

        $this->view('admin/handphones/index', [
            'handphones' => $handphones,
            'searchQuery' => $searchQuery,
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
            'totalFiltered' => $totalFiltered,
            'perPage' => $perPage,
            'startRow' => $startRow,
            'endRow' => $endRow,
        ], false);
    }

    /**
     * Form tambah handphone
     */
    public function createHandphone() {
        requireLogin();

        if (isPost()) {
            $csrfToken = $_POST['csrf_token'] ?? '';
            if (!validateCSRFToken($csrfToken)) {
                setFlash('error', 'Token keamanan tidak valid');
                redirect('admin/handphones/create');
            }

            $data = [
                'nama' => trim($_POST['nama'] ?? ''),
                'merk' => trim($_POST['merk'] ?? ''),
                'harga' => $_POST['harga'] ?? '',
                'chipset_skala' => $_POST['chipset_skala'] ?? '',
                'ram_gb' => $_POST['ram_gb'] ?? '',
                'storage_gb' => $_POST['storage_gb'] ?? '',
                'kamera_skala' => $_POST['kamera_skala'] ?? '',
                'deskripsi' => trim($_POST['deskripsi'] ?? ''),
            ];

            $errors = $this->validateHandphoneData($data);
            if (!empty($errors)) {
                setFlash('error', $errors);
                redirect('admin/handphones/create');
            }

            $data['harga'] = (int)$data['harga'];
            $data['chipset_skala'] = (int)$data['chipset_skala'];
            $data['ram_gb'] = (int)$data['ram_gb'];
            $data['storage_gb'] = (int)$data['storage_gb'];
            $data['kamera_skala'] = (int)$data['kamera_skala'];

            $gambarFilename = null;
            if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE) {
                $uploadResult = $this->handleImageUpload($_FILES['gambar']);
                if ($uploadResult['success']) {
                    $gambarFilename = $uploadResult['filename'];
                } else {
                    setFlash('error', $uploadResult['error']);
                    redirect('admin/handphones/create');
                }
            }

            try {
                $stmt = $this->db->prepare("
                    INSERT INTO handphones (nama, merk, harga, chipset_skala, ram_gb, storage_gb, kamera_skala, deskripsi, gambar)
                    VALUES (:nama, :merk, :harga, :chipset_skala, :ram_gb, :storage_gb, :kamera_skala, :deskripsi, :gambar)
                ");
                $data['gambar'] = $gambarFilename;
                $stmt->execute($data);

                setFlash('success', 'Handphone berhasil ditambahkan');
                redirect('admin/handphones');
            } catch (PDOException $e) {
                error_log('AdminController::createHandphone error: ' . $e->getMessage());
                if ($gambarFilename) {
                    $this->deleteImage($gambarFilename);
                }
                setFlash('error', 'Gagal menambahkan handphone');
                redirect('admin/handphones/create');
            }
        }

        $this->view('admin/handphones/create', [], false);
    }

    /**
     * Form edit handphone
     */
    public function editHandphone($id) {
        requireLogin();

        $handphone = $this->handphoneModel->getById($id);
        if (!$handphone) {
            setFlash('error', 'Handphone tidak ditemukan');
            redirect('admin/handphones');
        }

        if (isPost()) {
            $csrfToken = $_POST['csrf_token'] ?? '';
            if (!validateCSRFToken($csrfToken)) {
                setFlash('error', 'Token keamanan tidak valid');
                redirect('admin/handphones/edit/' . (int)$id);
            }

            $data = [
                'id' => (int)$id,
                'nama' => trim($_POST['nama'] ?? ''),
                'merk' => trim($_POST['merk'] ?? ''),
                'harga' => $_POST['harga'] ?? '',
                'chipset_skala' => $_POST['chipset_skala'] ?? '',
                'ram_gb' => $_POST['ram_gb'] ?? '',
                'storage_gb' => $_POST['storage_gb'] ?? '',
                'kamera_skala' => $_POST['kamera_skala'] ?? '',
                'deskripsi' => trim($_POST['deskripsi'] ?? ''),
            ];

            $errors = $this->validateHandphoneData($data);
            if (!empty($errors)) {
                setFlash('error', $errors);
                redirect('admin/handphones/edit/' . (int)$id);
            }

            $data['harga'] = (int)$data['harga'];
            $data['chipset_skala'] = (int)$data['chipset_skala'];
            $data['ram_gb'] = (int)$data['ram_gb'];
            $data['storage_gb'] = (int)$data['storage_gb'];
            $data['kamera_skala'] = (int)$data['kamera_skala'];

            $gambarFilename = $handphone['gambar'];
            $newUploaded = null;
            if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE) {
                $uploadResult = $this->handleImageUpload($_FILES['gambar']);
                if ($uploadResult['success']) {
                    $newUploaded = $uploadResult['filename'];
                    $gambarFilename = $newUploaded;
                } else {
                    setFlash('error', $uploadResult['error']);
                    redirect('admin/handphones/edit/' . (int)$id);
                }
            }

            try {
                $stmt = $this->db->prepare("
                    UPDATE handphones
                    SET nama = :nama, merk = :merk, harga = :harga,
                        chipset_skala = :chipset_skala, ram_gb = :ram_gb,
                        storage_gb = :storage_gb, kamera_skala = :kamera_skala,
                        deskripsi = :deskripsi, gambar = :gambar
                    WHERE id = :id
                ");
                $data['gambar'] = $gambarFilename;
                $stmt->execute($data);

                if ($newUploaded && !empty($handphone['gambar'])) {
                    $this->deleteImage($handphone['gambar']);
                }

                setFlash('success', 'Handphone berhasil diupdate');
                redirect('admin/handphones');
            } catch (PDOException $e) {
                error_log('AdminController::editHandphone error: ' . $e->getMessage());
                if ($newUploaded) {
                    $this->deleteImage($newUploaded);
                }
                setFlash('error', 'Gagal mengupdate handphone');
                redirect('admin/handphones/edit/' . (int)$id);
            }
        }

        $this->view('admin/handphones/edit', [
            'handphone' => $handphone,
        ], false);
    }

    /**
     * Hapus handphone (wajib POST + CSRF)
     */
    public function deleteHandphone($id) {
        requireLogin();

        if (!isPost()) {
            setFlash('error', 'Method tidak valid');
            redirect('admin/handphones');
        }

        $csrfToken = $_POST['csrf_token'] ?? '';
        if (!validateCSRFToken($csrfToken)) {
            setFlash('error', 'Token keamanan tidak valid');
            redirect('admin/handphones');
        }

        try {
            $handphone = $this->handphoneModel->getById($id);
            if (!$handphone) {
                setFlash('error', 'Handphone tidak ditemukan');
                redirect('admin/handphones');
            }

            $stmt = $this->db->prepare("DELETE FROM handphones WHERE id = :id");
            $stmt->execute([':id' => (int)$id]);

            if (!empty($handphone['gambar'])) {
                $this->deleteImage($handphone['gambar']);
            }

            setFlash('success', 'Handphone berhasil dihapus');
        } catch (PDOException $e) {
            error_log('AdminController::deleteHandphone error: ' . $e->getMessage());
            setFlash('error', 'Gagal menghapus handphone');
        }

        redirect('admin/handphones');
    }

    /**
     * Validasi ketat data handphone
     */
    private function validateHandphoneData($data) {
        $errors = [];

        if ($data['nama'] === '') $errors[] = 'Nama handphone harus diisi';
        if ($data['merk'] === '') $errors[] = 'Merk harus diisi';

        $harga = filter_var($data['harga'], FILTER_VALIDATE_INT);
        if ($harga === false || $harga <= 0) $errors[] = 'Harga harus berupa angka positif';

        $chipset = filter_var($data['chipset_skala'], FILTER_VALIDATE_INT);
        if ($chipset === false || $chipset < 1 || $chipset > 5) $errors[] = 'Chipset skala harus 1-5';

        $ram = filter_var($data['ram_gb'], FILTER_VALIDATE_INT);
        if ($ram === false || $ram <= 0) $errors[] = 'RAM harus berupa angka positif';

        $storage = filter_var($data['storage_gb'], FILTER_VALIDATE_INT);
        if ($storage === false || $storage <= 0) $errors[] = 'Storage harus berupa angka positif';

        $kamera = filter_var($data['kamera_skala'], FILTER_VALIDATE_INT);
        if ($kamera === false || $kamera < 1 || $kamera > 5) $errors[] = 'Kamera skala harus 1-5';

        return $errors;
    }

    /**
     * Handle upload gambar dengan validasi error, ukuran, MIME, ekstensi
     */
    private function handleImageUpload($file) {
        $uploadDir = __DIR__ . '/../../public/images/handphones/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            switch ($file['error']) {
                case UPLOAD_ERR_INI_SIZE:
                case UPLOAD_ERR_FORM_SIZE:
                    return ['success' => false, 'error' => 'Ukuran file terlalu besar (maksimal 2MB)'];
                case UPLOAD_ERR_PARTIAL:
                    return ['success' => false, 'error' => 'File hanya terupload sebagian'];
                case UPLOAD_ERR_NO_FILE:
                    return ['success' => false, 'error' => 'Tidak ada file yang diupload'];
                default:
                    return ['success' => false, 'error' => 'Gagal upload file (Kode error: ' . (int)$file['error'] . ')'];
            }
        }

        if ($file['size'] > 2 * 1024 * 1024) {
            return ['success' => false, 'error' => 'Ukuran file maksimal 2MB'];
        }

        $allowedMimes = ['image/jpeg', 'image/jpg', 'image/png', 'image/pjpeg', 'image/x-png'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mimeType, $allowedMimes, true)) {
            return ['success' => false, 'error' => 'Format file harus JPG, JPEG, atau PNG'];
        }

        $allowedExts = ['jpg', 'jpeg', 'png'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExts, true)) {
            return ['success' => false, 'error' => 'Ekstensi file harus jpg, jpeg, atau png'];
        }

        $filename = uniqid('hp_') . '_' . time() . '.' . $ext;
        $targetPath = $uploadDir . $filename;

        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            return ['success' => true, 'filename' => $filename];
        }

        return ['success' => false, 'error' => 'Gagal menyimpan file'];
    }

    /**
     * Hapus file gambar dengan basename() untuk mencegah path traversal
     */
    private function deleteImage($filename) {
        if (empty($filename)) return;

        $safeName = basename($filename);
        $filePath = __DIR__ . '/../../public/images/handphones/' . $safeName;
        if (is_file($filePath)) {
            @unlink($filePath);
        }
    }
}
