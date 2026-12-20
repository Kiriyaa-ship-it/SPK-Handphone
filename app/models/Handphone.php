<?php
/**
 * Model Handphone
 * Mengelola data handphone dari database
 */

class Handphone {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getAll() {
        try {
            $stmt = $this->db->query("SELECT * FROM handphones ORDER BY nama ASC");
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log('Handphone::getAll error: ' . $e->getMessage());
            return [];
        }
    }

    public function getById($id) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM handphones WHERE id = :id");
            $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
            $stmt->execute();
            $row = $stmt->fetch();
            return $row ?: null;
        } catch (PDOException $e) {
            error_log('Handphone::getById error: ' . $e->getMessage());
            return null;
        }
    }

    public function getLatest($limit = 5) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM handphones ORDER BY id DESC LIMIT :limit");
            $stmt->bindValue(':limit', max(1, (int)$limit), PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log('Handphone::getLatest error: ' . $e->getMessage());
            return [];
        }
    }

    public function countAll() {
        try {
            $stmt = $this->db->query("SELECT COUNT(*) FROM handphones");
            return (int)$stmt->fetchColumn();
        } catch (PDOException $e) {
            error_log('Handphone::countAll error: ' . $e->getMessage());
            return 0;
        }
    }

    public function countWithImages() {
        try {
            $stmt = $this->db->query("SELECT COUNT(*) FROM handphones WHERE gambar IS NOT NULL AND gambar != ''");
            return (int)$stmt->fetchColumn();
        } catch (PDOException $e) {
            error_log('Handphone::countWithImages error: ' . $e->getMessage());
            return 0;
        }
    }

    public function countSearch($query = '') {
        try {
            $query = trim($query);
            if ($query === '') {
                return $this->countAll();
            }

            $like = '%' . $query . '%';
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM handphones WHERE nama LIKE :q_nama OR merk LIKE :q_merk");
            $stmt->execute([
                ':q_nama' => $like,
                ':q_merk' => $like,
            ]);
            return (int)$stmt->fetchColumn();
        } catch (PDOException $e) {
            error_log('Handphone::countSearch error: ' . $e->getMessage());
            return 0;
        }
    }

    public function searchAndPaginate($query = '', $limit = 8, $offset = 0) {
        try {
            $query = trim($query);
            $limit = max(1, (int)$limit);
            $offset = max(0, (int)$offset);

            if ($query === '') {
                $stmt = $this->db->prepare("SELECT * FROM handphones ORDER BY id ASC LIMIT :limit OFFSET :offset");
                $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
                $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
                $stmt->execute();
                return $stmt->fetchAll();
            }

            $like = '%' . $query . '%';
            $stmt = $this->db->prepare("
                SELECT * FROM handphones
                WHERE nama LIKE :q_nama OR merk LIKE :q_merk
                ORDER BY id ASC
                LIMIT :limit OFFSET :offset
            ");
            $stmt->bindValue(':q_nama', $like, PDO::PARAM_STR);
            $stmt->bindValue(':q_merk', $like, PDO::PARAM_STR);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log('Handphone::searchAndPaginate error: ' . $e->getMessage());
            return [];
        }
    }
}
