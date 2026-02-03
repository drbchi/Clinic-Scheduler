<?php
require_once __DIR__ . '/../../config/Database.php';

class Patient {
    private $db;

    public function __construct($db = null) {
        $this->db = $db ?? (new Database())->connect();
    }

    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM patients ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM patients WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO patients (name, email, phone, date_of_birth, address) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $data['name'],
            $data['email'],
            $data['phone'],
            $data['date_of_birth'],
            $data['address'] ?? null
        ]);
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare("UPDATE patients SET name=?, email=?, phone=?, date_of_birth=?, address=? WHERE id=?");
        $stmt->execute([
            $data['name'],
            $data['email'],
            $data['phone'],
            $data['date_of_birth'],
            $data['address'] ?? null,
            $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM patients WHERE id=?");
        $stmt->execute([$id]);
    }

public function search($query) {
    $stmt = $this->db->prepare("SELECT * FROM patients WHERE name LIKE :q OR phone LIKE :q");
    $stmt->execute(['q' => "%$query%"]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

}