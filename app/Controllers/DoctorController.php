<?php
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../Models/Doctor.php';

class DoctorController {
    private $model;

    public function __construct() {
        $db = (new Database())->connect();
        $this->model = new Doctor($db);
    }

    public function index() {
        $doctors = $this->model->getAll(); // array
        $title = 'Doctors';
        $activeMenu = 'doctors';

        ob_start();
        include __DIR__ . '/../../resources/views/doctors/index.blade.php';
        $content = ob_get_clean();

        include __DIR__ . '/../../resources/views/layouts/app.blade.php';
    }

    public function create() {
        $title = 'New Doctor';
        $activeMenu = 'doctors';

        ob_start();
        include __DIR__ . '/../../resources/views/doctors/create.blade.php';
        $content = ob_get_clean();

        include __DIR__ . '/../../resources/views/layouts/app.blade.php';
    }

    public function edit($id) {
        $doctor = $this->model->getById($id);

        $title = 'Edit Doctor';
        $activeMenu = 'doctors';

        ob_start();
        include __DIR__ . '/../../resources/views/doctors/edit.blade.php';
        $content = ob_get_clean();

        include __DIR__ . '/../../resources/views/layouts/app.blade.php';
    }

    public function store() {
        $this->model->create($_POST);
        header('Location: index.php?action=doctors&success=Doctor created');
        exit;
    }

    public function update($id) {
        $this->model->update($id, $_POST);
        header('Location: index.php?action=doctors&success=Doctor updated');
        exit;
    }

    public function delete($id) {
        $this->model->delete($id);
        header('Location: index.php?action=doctors&success=Doctor deleted');
        exit;
    }
    public function search() {
    $query = $_GET['query'] ?? '';

    // Call model search
    $doctors = $this->doctorModel->search($query);

    $title = 'Doctors - Search Results';
    $activeMenu = 'doctors';

    ob_start();
    include __DIR__ . '/../../resources/views/doctors/index.blade.php';
    $content = ob_get_clean();
    include __DIR__ . '/../../resources/views/layouts/app.blade.php';
}

}
?>
