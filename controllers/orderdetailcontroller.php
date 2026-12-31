
<?php

class OrderDetailController extends Controller {

    private $detailModel;
    private $orderModel;
    private $productModel;

    public function __construct() {
        $this->detailModel = $this->model("orderdetailmodel");
        $this->orderModel = $this->model("ordermodel");
        $this->productModel = $this->model("productmodel");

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
    private function requireOrderDetailAccess() {

        $role = $_SESSION['staff_role'] ?? '';

        if (!in_array($role, ['Admin', 'Normal Staff'], true)) {
            http_response_code(403);
            exit('Access denied. You do not have permission to access Order Details.');
        }
    }

    // Display order details
    public function index($orderNum = null) {

        $this->requireOrderDetailAccess();

        if ($orderNum === null || $orderNum === '') {
            http_response_code(400);
            exit('Order number is required.');
        }

        $order = $this->orderModel->readById($orderNum);

        if (!$order) {
            http_response_code(404);
            exit('Order not found.');
        }

        $_SESSION['current_order_num'] = $orderNum;

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->view("orderdetails", [
            "order" => $order,
            "details" => $this->detailModel->readByOrder($orderNum),
            "products" => $this->productModel->readAll(),
            "flash" => $flash
        ]);
    }

    // Create order detail
    public function save() {

        $this->requireOrderDetailAccess();

        $data = $_POST;
        $orderNum = $data['order_num'] ?? null;

        if (!$orderNum) {
            http_response_code(400);
            exit('Order number is required.');
        }

        $this->detailModel->create($data);

        $this->flash('Order detail created successfully.', 'success');

        header("Location: " . BASE_URL . "orderdetailcontroller/index/" . urlencode($orderNum));
        exit;
    }

    // Edit order detail
    public function edit($id) {

        $this->requireOrderDetailAccess();

        $detail = $this->detailModel->readById($id);

        if (!$detail) {
            http_response_code(404);
            exit('Order detail not found.');
        }

        $orderNum = $detail['fld_order_num'];

        $_SESSION['current_order_num'] = $orderNum;

        $this->view("orderdetails", [
            "order" => $this->orderModel->readById($orderNum),
            "details" => $this->detailModel->readByOrder($orderNum),
            "products" => $this->productModel->readAll(),
            "adetail" => $detail
        ]);
    }

    // Update order detail
    public function update() {

        $this->requireOrderDetailAccess();

        $data = $_POST;
        $detailNum = $data['detail_num'] ?? null;

        if (!$detailNum) {
            http_response_code(400);
            exit('Order detail number is required.');
        }

        $detail = $this->detailModel->readById($detailNum);

        if (!$detail) {
            http_response_code(404);
            exit('Order detail not found.');
        }

        $orderNum = $detail['fld_order_num'];

        $this->detailModel->update($data);

        $this->flash('Order detail updated successfully.', 'success');

        header("Location: " . BASE_URL . "orderdetailcontroller/index/" . urlencode($orderNum));
        exit;
    }

    // Delete order detail
    public function delete($id) {

        $this->requireOrderDetailAccess();

        $detail = $this->detailModel->readById($id);

        if (!$detail) {
            http_response_code(404);
            exit('Order detail not found.');
        }

        $orderNum = $detail['fld_order_num'];

        $this->detailModel->delete($id);

        $this->flash('Order detail deleted successfully.', 'danger');

        header("Location: " . BASE_URL . "orderdetailcontroller/index/" . urlencode($orderNum));
        exit;
    }
}

?>
