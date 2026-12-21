<?php
/**
 * Home Controller - PhoneFit
 * Menangani halaman utama (landing page) dengan statistik dinamis dari database
 */

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Handphone.php';
require_once __DIR__ . '/../models/Criteria.php';
require_once __DIR__ . '/../models/Profile.php';

class HomeController extends BaseController {
    
    /**
     * Tampilkan halaman utama
     */
    public function index() {
        $totalHandphones = 0;
        $totalCriterias = 0;
        $totalProfiles = 0;

        try {
            $handphoneModel = new Handphone($this->db);
            $criteriaModel = new Criteria($this->db);
            $profileModel = new Profile($this->db);

            $totalHandphones = (int)$handphoneModel->countAll();
            $totalCriterias = count($criteriaModel->getAll());
            $totalProfiles = count($profileModel->getAll());
        } catch (Exception $e) {
            error_log('Error HomeController::index() stats: ' . $e->getMessage());
        }

        $data = [
            'title' => 'Beranda',
            'hero_small' => 'SELAMAT DATANG DI PHONEFIT',
            'hero_title' => 'TEMUKAN SMARTPHONE TERBAIK UNTUKMU.',
            'hero_slogan' => 'Smart Choice. Better Experience.',
            'hero_desc' => 'Bingung memilih handphone yang sesuai kebutuhan dan budget? Temukan rekomendasi smartphone terbaik berdasarkan kebutuhan gaming, fotografi, maupun penggunaan harian menggunakan metode SAW.',
            'total_handphones' => $totalHandphones,
            'total_criterias' => $totalCriterias,
            'total_profiles' => $totalProfiles,
        ];
        
        return $this->view('home', $data);
    }
}
