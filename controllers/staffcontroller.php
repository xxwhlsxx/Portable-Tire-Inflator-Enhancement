
<?php

class StaffController extends Controller {

    private $model;

    public function __construct() {
        $this->model = $this->model("staffmodel");

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    // Flash message
    private function flash($message, $context = 'success') {
        $_SESSION['flash'] = [
            'message' => $message,
            'context' => $context
        ];
    }

    // Allow Admin only
    private function requireAdmin() {

        if (!isset($_SESSION['staff_role']) ||
            $_SESSION['staff_role'] !== 'Admin') {

            http_response_code(403);

            exit(
                'Access denied. Only Admin can access the Staffs section.'
            );
        }
    }

    // Display staff list (Admin only)
    public function index() {

        $this->requireAdmin();

        $records = $this->model->readAll();

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->view("staffs", [
            "staffs" => $records,
            "flash" => $flash
        ]);
    }

    // Create staff (Admin only)
    public function save() {

        $this->requireAdmin();

        if (empty($_POST['staff_password']) ||
            empty($_POST['staff_role'])) {

            $this->flash('Password and role are required.', 'danger');
            header("Location: " . BASE_URL . "staffcontroller");
            exit;
        }

        $data = $_POST;

        $this->model->create($data);

        $this->flash('Staff created successfully.', 'success');

        header("Location: " . BASE_URL . "staffcontroller");
        exit;
    }

    // Edit staff (Admin only)
    public function edit($id) {

        $this->requireAdmin();

        $astaff = $this->model->readById($id);

        if (!$astaff) {
            http_response_code(404);
            exit("Staff not found.");
        }

        $this->view("staffs", [
            "astaff" => $astaff,
            "staffs" => $this->model->readAll()
        ]);
    }

    // Update staff (Admin only)
    public function update() {

        $this->requireAdmin();

        if (empty($_POST['staff_role'])) {
            $this->flash('Please select a staff role.', 'danger');
            header("Location: " . BASE_URL . "staffcontroller");
            exit;
        }

        $data = $_POST;

        $this->model->update($data);

        $this->flash('Staff updated successfully.', 'success');

        header("Location: " . BASE_URL . "staffcontroller");
        exit;
    }

    // Delete staff (Admin only)
    public function delete($id) {

        $this->requireAdmin();

        $astaff = $this->model->readById($id);

        if (!$astaff) {
            http_response_code(404);
            exit("Staff not found.");
        }

        $this->model->delete($id);

        $this->flash('Staff deleted successfully.', 'danger');

        header("Location: " . BASE_URL . "staffcontroller");
        exit;
    }

}

?>
