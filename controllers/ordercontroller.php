
<?php

class OrderController extends Controller {

    private $orderModel;
    private $customerModel;
    private $staffModel;
    private $detailModel;

    public function __construct() {
        $this->orderModel = $this->model("ordermodel");
        $this->customerModel = $this->model("customermodel");
        $this->staffModel = $this->model("staffmodel");
        $this->detailModel = $this->model("orderdetailmodel");

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    private function flash($message, $context = 'success') {
        $_SESSION['flash'] = [
            'message' => $message,
            'context' => $context
        ];
    }

    // Allow Admin and Normal Staff
    private function requireOrderAccess() {

        $role = $_SESSION['staff_role'] ?? '';

        if (!in_array($role, ['Admin', 'Normal Staff'], true)) {
            http_response_code(403);
            exit('Access denied. You do not have permission to access Orders.');
        }
    }

    // Display orders
    public function index() {

        $this->requireOrderAccess();

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->view("orders", [
            "orders" => $this->orderModel->readAll(),
            "customers" => $this->customerModel->readAll(),
            "staffs" => $this->staffModel->readAll(),
            "flash" => $flash
        ]);
    }

    // Create order
    public function save() {

        $this->requireOrderAccess();

        $data = $_POST;
        $this->orderModel->create($data);

        $this->flash('Order created successfully.', 'success');

        header("Location: " . BASE_URL . "ordercontroller");
        exit;
    }

    // Edit order
    public function edit($id) {

        $this->requireOrderAccess();

        $order = $this->orderModel->readById($id);

        if (!$order) {
            http_response_code(404);
            exit('Order not found.');
        }

        $this->view("orders", [
            "aorder" => $order,
            "orders" => $this->orderModel->readAll(),
            "customers" => $this->customerModel->readAll(),
            "staffs" => $this->staffModel->readAll()
        ]);
    }

    // Update order
    public function update() {

        $this->requireOrderAccess();

        $data = $_POST;
        $this->orderModel->update($data);

        $this->flash('Order updated successfully.', 'success');

        header("Location: " . BASE_URL . "ordercontroller");
        exit;
    }

    // Delete order
    public function delete($id) {

        $this->requireOrderAccess();

        $order = $this->orderModel->readById($id);

        if (!$order) {
            http_response_code(404);
            exit('Order not found.');
        }

        $this->orderModel->delete($id);

        $this->flash('Order deleted successfully.', 'danger');

        header("Location: " . BASE_URL . "ordercontroller");
        exit;
    }

    // View invoice (Admin and Normal Staff)
    public function invoice($id) {

        $this->requireOrderAccess();

        $order = $this->orderModel->readById($id);

        if (!$order) {
            http_response_code(404);
            exit('Order not found.');
        }

        $details = $this->detailModel->readByOrder($id);

        $this->view("invoice", [
            "order" => $order,
            "details" => $details
        ]);
    }
}

?>
