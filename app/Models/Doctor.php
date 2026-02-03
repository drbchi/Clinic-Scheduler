<?php
require_once __DIR__ . '/../../config/Database.php';

class Doctor {
    private $db;

    public function __construct($db = null) {
        $this->db = $db ?? (new Database())->connect();
    }

    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM doctors ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM doctors WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO doctors (name, specialty, email, phone, working_start, working_end) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $data['name'],
            $data['specialty'],
            $data['email'],
            $data['phone'],
            $data['working_start'],
            $data['working_end']
        ]);
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare("UPDATE doctors SET name=?, specialty=?, email=?, phone=?, working_start=?, working_end=? WHERE id=?");
        $stmt->execute([
            $data['name'],
            $data['specialty'],
            $data['email'],
            $data['phone'],
            $data['working_start'],
            $data['working_end'],
            $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM doctors WHERE id=?");
        $stmt->execute([$id]);
    }

public function search($query) {
    $stmt = $this->db->prepare("SELECT * FROM doctors WHERE name LIKE :q OR specialty LIKE :q");
    $stmt->execute(['q' => "%$query%"]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

}