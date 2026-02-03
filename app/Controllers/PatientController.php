<?php
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../Models/Patient.php';

class PatientController {
    private $model;

    public function __construct() {
        $db = (new Database())->connect();
        $this->model = new Patient($db);
    }

    public function index() {
        $patients = $this->model->getAll(); // array
        $title = 'Patients';
        $activeMenu = 'patients';

        ob_start();
        include __DIR__ . '/../../resources/views/patients/index.blade.php';
        $content = ob_get_clean();

        include __DIR__ . '/../../resources/views/layouts/app.blade.php';
    }

    public function create() {
        $title = 'New Patient';
        $activeMenu = 'patients';

        ob_start();
        include __DIR__ . '/../../resources/views/patients/create.blade.php';
        $content = ob_get_clean();

        include __DIR__ . '/../../resources/views/layouts/app.blade.php';
    }

    public function edit($id) {
        $patient = $this->model->getById($id);

        $title = 'Edit Patient';
        $activeMenu = 'patients';

        ob_start();
        include __DIR__ . '/../../resources/views/patients/edit.blade.php';
        $content = ob_get_clean();

        include __DIR__ . '/../../resources/views/layouts/app.blade.php';
    }

    public function store() {
        $this->model->create($_POST);
        header('Location: index.php?action=patients&success=Patient created');
        exit;
    }

    public function update($id) {
        $this->model->update($id, $_POST);
        header('Location: index.php?action=patients&success=Patient updated');
        exit;
    }

    public function delete($id) {
        $this->model->delete($id);
        header('Location: index.php?action=patients&success=Patient deleted');
        exit;
    }
    public function search() {
    $query = $_GET['query'] ?? '';

    // Call model search
    $patients = $this->patientModel->search($query);

    $title = 'Patients - Search Results';
    $activeMenu = 'patients';

    ob_start();
    include __DIR__ . '/../../resources/views/patients/index.blade.php';
    $content = ob_get_clean();
    include __DIR__ . '/../../resources/views/layouts/app.blade.php';
}

}
?>
