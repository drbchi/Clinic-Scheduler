<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// Get action from query string
$action = $_GET['action'] ?? 'appointments';
$id = $_GET['id'] ?? null;

// Include controllers
require_once __DIR__ . '/../config/Auth.php';
require_once __DIR__ . '/../app/Controllers/AuthController.php';
require_once __DIR__ . '/../app/Controllers/PatientController.php';
require_once __DIR__ . '/../app/Controllers/DoctorController.php';
require_once __DIR__ . '/../app/Controllers/AppointmentController.php';

if (!in_array($action, ['login', 'login_post'])) {
    Auth::requireLogin();
}

try {
    switch ($action) {

    case 'login':
        (new AuthController())->showLogin();
        break;

    case 'login_post':
        (new AuthController())->login();
        break;

    case 'logout':
        (new AuthController())->logout();
        break;

        // ==================== APPOINTMENTS ====================
        case 'appointments':
        case '':
            (new AppointmentController())->index();
            break;

        case 'appointments_create':
            (new AppointmentController())->create();
            break;

        case 'appointments_store':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                (new AppointmentController())->store();
            } else {
                header('Location: index.php?action=appointments');
            }
            break;

        case 'appointments_edit':
            if ($id) (new AppointmentController())->edit($id);
            else header('Location: index.php?action=appointments&error=Invalid ID');
            break;

        case 'appointments_update':
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id) (new AppointmentController())->update($id);
            else header('Location: index.php?action=appointments');
            break;

        case 'appointments_delete':
            if ($id) (new AppointmentController())->delete($id);
            else header('Location: index.php?action=appointments&error=Invalid ID');
            break;

        case 'appointments_search':
            (new AppointmentController())->search();
            break;

        case 'appointments_check':
            (new AppointmentController())->checkAvailability();
            exit;

        case 'appointments_search':
    $controller = new AppointmentController();
    $controller->search();
    break;

        // ==================== PATIENTS ====================
        case 'patients':
            (new PatientController())->index();
            break;

        case 'patients_create':
            (new PatientController())->create();
            break;

        case 'patients_store':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') (new PatientController())->store();
            else header('Location: index.php?action=patients');
            break;

        case 'patients_edit':
            if ($id) (new PatientController())->edit($id);
            else header('Location: index.php?action=patients&error=Invalid ID');
            break;

        case 'patients_update':
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id) (new PatientController())->update($id);
            else header('Location: index.php?action=patients');
            break;

        case 'patients_delete':
            if ($id) (new PatientController())->delete($id);
            else header('Location: index.php?action=patients&error=Invalid ID');
            break;

        case 'patients_search':
    $controller = new PatientController();
    $controller->search();
    break;


        // ==================== DOCTORS ====================
        case 'doctors':
            (new DoctorController())->index();
            break;

        case 'doctors_create':
            (new DoctorController())->create();
            break;

        case 'doctors_store':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') (new DoctorController())->store();
            else header('Location: index.php?action=doctors');
            break;

        case 'doctors_edit':
            if ($id) (new DoctorController())->edit($id);
            else header('Location: index.php?action=doctors&error=Invalid ID');
            break;

        case 'doctors_update':
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id) (new DoctorController())->update($id);
            else header('Location: index.php?action=doctors');
            break;

        case 'doctors_delete':
            if ($id) (new DoctorController())->delete($id);
            else header('Location: index.php?action=doctors&error=Invalid ID');
            break;
case 'doctors_search':
    $controller = new DoctorController();
    $controller->search();
    break;



        // ==================== DEFAULT ====================
        default:
            (new AppointmentController())->index();
            break;
    }
} catch (Exception $e) {
    echo "<!DOCTYPE html>
    <html>
    <head>
        <title>Error - Clinic Scheduler</title>
        <style>
            body { font-family: Arial; padding: 50px; background: #f5f5f5; }
            .error-box { background: white; padding: 30px; border-radius: 10px; max-width: 600px; margin: 0 auto; border-left: 5px solid #ef4444; }
            h1 { color: #ef4444; margin: 0 0 20px 0; }
            .error-message { background: #fee2e2; padding: 15px; border-radius: 5px; margin: 20px 0; }
            .back-link { display: inline-block; margin-top: 20px; padding: 10px 20px; background: #3b82f6; color: white; text-decoration: none; border-radius: 5px; }
            .back-link:hover { background: #2563eb; }
        </style>
    </head>
    <body>
        <div class='error-box'>
            <h1>Application Error</h1>
            <p>Something went wrong. Please check the details below:</p>
            <div class='error-message'>
                <strong>Error:</strong> " . htmlspecialchars($e->getMessage()) . "<br>
                <strong>File:</strong> " . htmlspecialchars($e->getFile()) . "<br>
                <strong>Line:</strong> " . $e->getLine() . "
            </div>
            <a href='index.php?action=appointments' class='back-link'>Go to Appointments</a>
        </div>
    </body>
    </html>";
}
?>
