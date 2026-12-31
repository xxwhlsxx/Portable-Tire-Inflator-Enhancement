
<?php

class ProductController extends Controller {

    private $model;

    public function __construct() {
        $this->model = $this->model("productmodel");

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

    private function requireAdmin() {
        if (!isset($_SESSION['staff_role']) ||
            $_SESSION['staff_role'] !== 'Admin') {

            $this->flash(
                'Access denied. You do not have permission to perform this action.',
                'danger'
            );

            header("Location: " . BASE_URL . "productcontroller");
            exit;
        }
    }

    public function index() {
        $records = $this->model->readAll();

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->view("products", [
            "products" => $records,
            "flash" => $flash
        ]);
    }

    public function save() {
        $this->requireAdmin();

        $data = $_POST;
        $this->model->create($data);

        $this->flash('Product created successfully.', 'success');

        header("Location: " . BASE_URL . "productcontroller");
        exit;
    }

    public function edit($id) {
        $this->requireAdmin();

        $aproduct = $this->model->readById($id);

        if (!$aproduct) {
            http_response_code(404);
            exit('Product not found.');
        }

        $this->view("products", [
            "aproduct" => $aproduct,
            "products" => $this->model->readAll()
        ]);
    }

    public function update() {
        $this->requireAdmin();

        $data = $_POST;
        $this->model->update($data);

        $this->flash('Product updated successfully.', 'success');

        header("Location: " . BASE_URL . "productcontroller");
        exit;
    }

    public function delete($id) {
        $this->requireAdmin();

        $aproduct = $this->model->readById($id);

        if (!$aproduct) {
            http_response_code(404);
            exit('Product not found.');
        }

        $this->model->delete($id);

        $this->flash('Product deleted successfully.', 'danger');

        header("Location: " . BASE_URL . "productcontroller");
        exit;
    }

}

?>
