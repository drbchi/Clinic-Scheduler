<?php
require_once __DIR__ . '/../../config/Database.php';

class Appointment {
    private $db;

    public function __construct($db = null) {
        $this->db = $db ?? (new Database())->connect();
    }

    public function getAll() {
        $stmt = $this->db->query("
            SELECT a.id, a.appointment_date, a.appointment_time, a.duration, a.status, a.notes,
                   p.name AS patient_name, d.name AS doctor_name, d.specialty
            FROM appointments a
            JOIN patients p ON a.patient_id = p.id
            JOIN doctors d ON a.doctor_id = d.id
            ORDER BY a.appointment_date DESC, a.appointment_time DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM appointments WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, duration, status, notes)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $data['patient_id'],
            $data['doctor_id'],
            $data['appointment_date'],
            $data['appointment_time'],
            $data['duration'],
            $data['status'] ?? 'scheduled',
            $data['notes'] ?? null
        ]);
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare("
            UPDATE appointments
            SET patient_id=?, doctor_id=?, appointment_date=?, appointment_time=?, duration=?, status=?, notes=?
            WHERE id=?
        ");
        $stmt->execute([
            $data['patient_id'],
            $data['doctor_id'],
            $data['appointment_date'],
            $data['appointment_time'],
            $data['duration'],
            $data['status'] ?? 'scheduled',
            $data['notes'] ?? null,
            $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM appointments WHERE id=?");
        $stmt->execute([$id]);
    }

public function search($query) {
    $stmt = $this->db->prepare(
        "SELECT * FROM appointments 
         WHERE notes LIKE :q 
         OR appointment_date LIKE :q"
    );
    $stmt->execute(['q' => "%$query%"]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

}
