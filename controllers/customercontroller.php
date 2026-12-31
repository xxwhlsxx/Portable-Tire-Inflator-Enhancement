
<?php

class CustomerController extends Controller {

    private $model;

    public function __construct() {
        $this->model = $this->model("customermodel");

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    // Set a one-shot flash message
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
                'Access denied. Only Admin can access the Customers section.'
            );
        }
    }

    // Display customers (Admin only)
    public function index() {

        $this->requireAdmin();

        $records = $this->model->readAll();

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->view("customers", [
            "customers" => $records,
            "flash" => $flash
        ]);
    }

    // Create customer (Admin only)
    public function save() {

        $this->requireAdmin();

        $data = $_POST;
        $this->model->create($data);

        $this->flash('Customer created successfully.', 'success');

        header("Location: " . BASE_URL . "customercontroller");
        exit;
    }

    // Edit customer (Admin only)
    public function edit($id) {

        $this->requireAdmin();

        $acustomer = $this->model->readById($id);

        if (!$acustomer) {
            http_response_code(404);
            exit('Customer not found.');
        }

        $this->view("customers", [
            "acustomer" => $acustomer,
            "customers" => $this->model->readAll()
        ]);
    }

    // Update customer (Admin only)
    public function update() {

        $this->requireAdmin();

        $data = $_POST;
        $this->model->update($data);

        $this->flash('Customer updated successfully.', 'success');

        header("Location: " . BASE_URL . "customercontroller");
        exit;
    }

    // Delete customer (Admin only)
    public function delete($id) {

        $this->requireAdmin();

        $acustomer = $this->model->readById($id);

        if (!$acustomer) {
            http_response_code(404);
            exit('Customer not found.');
        }

        $this->model->delete($id);

        $this->flash('Customer deleted successfully.', 'danger');

        header("Location: " . BASE_URL . "customercontroller");
        exit;
    }

}

?>
