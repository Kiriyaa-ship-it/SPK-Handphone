<?php
/**
 * Handphone Model
 * Mengelola data tabel handphones dengan PDO prepared statements
 */

class Handphone {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getAll() {
        $stmt = $this->db->prepare("SELECT * FROM handphones ORDER BY id DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getLatest($limit = 5) {
        $stmt = $this->db->prepare("SELECT * FROM handphones ORDER BY id DESC LIMIT :limit");
        $stmt->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countAll() {
        $stmt = $this->db->query("SELECT COUNT(*) FROM handphones");
        return (int) $stmt->fetchColumn();
    }

    public function countWithImages() {
        $stmt = $this->db->query("SELECT COUNT(*) FROM handphones WHERE gambar IS NOT NULL AND gambar != ''");
        return (int) $stmt->fetchColumn();
    }

    public function searchAndPaginate($search = '', $limit = 8, $offset = 0) {
        if (!empty($search)) {
            $stmt = $this->db->prepare("SELECT * FROM handphones WHERE nama LIKE :q OR merk LIKE :q ORDER BY id DESC LIMIT :limit OFFSET :offset");
            $stmt->bindValue(':q', '%' . $search . '%', PDO::PARAM_STR);
        } else {
            $stmt = $this->db->prepare("SELECT * FROM handphones ORDER BY id DESC LIMIT :limit OFFSET :offset");
        }
        $stmt->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int) $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countSearch($search = '') {
        if (!empty($search)) {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM handphones WHERE nama LIKE :q OR merk LIKE :q");
            $stmt->bindValue(':q', '%' . $search . '%', PDO::PARAM_STR);
            $stmt->execute();
            return (int) $stmt->fetchColumn();
        }
        return $this->countAll();
    }

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM handphones WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $sql = "INSERT INTO handphones (nama, merk, harga, chipset_skala, ram_gb, storage_gb, kamera_skala, gambar) 
                VALUES (:nama, :merk, :harga, :chipset_skala, :ram_gb, :storage_gb, :kamera_skala, :gambar)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'nama' => $data['nama'],
            'merk' => $data['merk'],
            'harga' => $data['harga'],
            'chipset_skala' => $data['chipset_skala'],
            'ram_gb' => $data['ram_gb'],
            'storage_gb' => $data['storage_gb'],
            'kamera_skala' => $data['kamera_skala'],
            'gambar' => $data['gambar'] ?? null
        ]);
    }

    public function update($id, $data) {
        $sql = "UPDATE handphones SET nama = :nama, merk = :merk, harga = :harga, 
                chipset_skala = :chipset_skala, ram_gb = :ram_gb, storage_gb = :storage_gb, 
                kamera_skala = :kamera_skala";
        
        $params = [
            'id' => $id,
            'nama' => $data['nama'],
            'merk' => $data['merk'],
            'harga' => $data['harga'],
            'chipset_skala' => $data['chipset_skala'],
            'ram_gb' => $data['ram_gb'],
            'storage_gb' => $data['storage_gb'],
            'kamera_skala' => $data['kamera_skala']
        ];

        if (!empty($data['gambar'])) {
            $sql .= ", gambar = :gambar";
            $params['gambar'] = $data['gambar'];
        }

        $sql .= " WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM handphones WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
