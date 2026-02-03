<?php
require_once __DIR__ . '/../app/Controllers/AppointmentController.php';
require_once __DIR__ . '/../app/Controllers/DoctorController.php';
require_once __DIR__ . '/../app/Controllers/PatientController.php';

// Get action and optional id from query string
$action = $_GET['action'] ?? 'home';
$id = $_GET['id'] ?? null;

switch ($action) {

    // ======== Appointments ========
    case 'appointments':
        (new AppointmentController())->index();
        break;

    case 'appointments_create':
        (new AppointmentController())->create();
        break;

    case 'appointments_store':
        (new AppointmentController())->store();
        break;

    case 'appointments_edit':
        if ($id) (new AppointmentController())->edit($id);
        break;

    case 'appointments_update':
        if ($id) (new AppointmentController())->update($id);
        break;

    case 'appointments_delete':
        if ($id) (new AppointmentController())->delete($id);
        break;

    case 'appointments_check_availability':
        (new AppointmentController())->checkAvailability();
        break;

    case 'appointments_search':
        (new AppointmentController())->search();
        break;

    // ======== Doctors ========
    case 'doctors':
        (new DoctorController())->index();
        break;

    case 'doctors_create':
        (new DoctorController())->create();
        break;

    case 'doctors_store':
        (new DoctorController())->store();
        break;

    case 'doctors_edit':
        if ($id) (new DoctorController())->edit($id);
        break;

    case 'doctors_update':
        if ($id) (new DoctorController())->update($id);
        break;

    case 'doctors_delete':
        if ($id) (new DoctorController())->delete($id);
        break;

    // ======== Patients ========
    case 'patients':
        (new PatientController())->index();
        break;

    case 'patients_create':
        (new PatientController())->create();
        break;

    case 'patients_store':
        (new PatientController())->store();
        break;

    case 'patients_edit':
        if ($id) (new PatientController())->edit($id);
        break;

    case 'patients_update':
        if ($id) (new PatientController())->update($id);
        break;

    case 'patients_delete':
        if ($id) (new PatientController())->delete($id);
        break;

    // ======== Home / default ========
    default:
        echo "<h1>Welcome to Clinic Scheduler</h1>
              <p><a href='index.php?action=appointments'>Appointments</a> | 
                 <a href='index.php?action=doctors'>Doctors</a> | 
                 <a href='index.php?action=patients'>Patients</a></p>";
        break;
}
