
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

    public function index($orderNum = null) {
        if ($orderNum === null || $orderNum === '') {
            exit;
        }

        $order = $this->orderModel->readById($orderNum);

        if (!$order) {
            exit;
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

    public function save() {
        $data = $_POST;

        $orderNum = $data['order_num'];

        $this->detailModel->create($data);

        $this->flash('Order detail created successfully.', 'success');
        $this->index($orderNum);
    }

    public function edit($id) {
        $detail = $this->detailModel->readById($id);

        if (!$detail) {
            exit;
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

    public function update() {
        $data = $_POST;

        $detail = $this->detailModel->readById($data['detail_num']);

        if (!$detail) {
            exit;
        }

        $orderNum = $detail['fld_order_num'];

        $this->detailModel->update($data);

        $this->flash('Order detail updated successfully.', 'success');
        $this->index($orderNum);
    }

    public function delete($id) {
        $detail = $this->detailModel->readById($id);

        if (!$detail) {
            exit;
        }

        $orderNum = $detail['fld_order_num'];

        $this->detailModel->delete($id);

        $this->flash('Order detail deleted successfully.', 'danger');
        $this->index($orderNum);
    }
}

?>
