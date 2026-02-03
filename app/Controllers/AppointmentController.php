<?php
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../Models/Appointment.php';
require_once __DIR__ . '/../Models/Patient.php';
require_once __DIR__ . '/../Models/Doctor.php';

class AppointmentController {
    private $db;
    private $appointmentModel;
    private $patientModel;
    private $doctorModel;

    public function __construct() {
        $this->db = (new Database())->connect();
        $this->appointmentModel = new Appointment($this->db);
        $this->patientModel = new Patient($this->db);
        $this->doctorModel = new Doctor($this->db);
    }

    // INDEX
    public function index() {
        $appointments = $this->appointmentModel->getAll();
        $title = 'Appointments';
        $activeMenu = 'appointments';

        ob_start();
        include __DIR__ . '/../../resources/views/appointments/index.blade.php';
        $content = ob_get_clean();
        include __DIR__ . '/../../resources/views/layouts/app.blade.php';
    }

    // CREATE
    public function create() {
        $patients = $this->patientModel->getAll();
        $doctors = $this->doctorModel->getAll();
        $title = 'New Appointment';
        $activeMenu = 'appointments';

        ob_start();
        include __DIR__ . '/../../resources/views/appointments/create.blade.php';
        $content = ob_get_clean();
        include __DIR__ . '/../../resources/views/layouts/app.blade.php';
    }

    // STORE
    public function store() {
        if (!isset($_POST['patient_id'], $_POST['doctor_id'], $_POST['appointment_date'], $_POST['appointment_time'], $_POST['duration'])) {
            header('Location: index.php?action=appointments_create&error=All fields are required');
            exit;
        }

        $this->appointmentModel->create([
            'patient_id' => $_POST['patient_id'],
            'doctor_id' => $_POST['doctor_id'],
            'appointment_date' => $_POST['appointment_date'],
            'appointment_time' => $_POST['appointment_time'],
            'duration' => $_POST['duration'],
            'notes' => $_POST['notes'] ?? null,
            'status' => 'scheduled'
        ]);

        header('Location: index.php?action=appointments&success=Appointment created');
        exit;
    }

    // EDIT
    public function edit($id) {
        $appointment = $this->appointmentModel->getById($id);
        $patients = $this->patientModel->getAll();
        $doctors = $this->doctorModel->getAll();
        $title = 'Edit Appointment';
        $activeMenu = 'appointments';

        ob_start();
        include __DIR__ . '/../../resources/views/appointments/edit.blade.php';
        $content = ob_get_clean();
        include __DIR__ . '/../../resources/views/layouts/app.blade.php';
    }

    // UPDATE
    public function update($id) {
        $this->appointmentModel->update($id, [
            'patient_id' => $_POST['patient_id'],
            'doctor_id' => $_POST['doctor_id'],
            'appointment_date' => $_POST['appointment_date'],
            'appointment_time' => $_POST['appointment_time'],
            'duration' => $_POST['duration'],
            'notes' => $_POST['notes'] ?? null,
            'status' => $_POST['status'] ?? 'scheduled'
        ]);

        header('Location: index.php?action=appointments&success=Appointment updated');
        exit;
    }

    // DELETE
    public function delete($id) {
        $this->appointmentModel->delete($id);
        header('Location: index.php?action=appointments&success=Appointment deleted');
        exit;
    }
    public function search() {
    $query = $_GET['query'] ?? '';

    // Call model search
    $appointments = $this->appointmentModel->search($query);
    $patients = $this->patientModel->getAll();
    $doctors = $this->doctorModel->getAll();

    $title = 'Appointments - Search Results';
    $activeMenu = 'appointments';

    ob_start();
    include __DIR__ . '/../../resources/views/appointments/index.blade.php';
    $content = ob_get_clean();
    include __DIR__ . '/../../resources/views/layouts/app.blade.php';
}


}
