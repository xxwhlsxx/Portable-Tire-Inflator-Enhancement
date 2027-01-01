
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

    // Restrict product changes to Admin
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

    // Handle product image upload
    private function uploadImage() {

        if (!isset($_FILES['product_image']) ||
            $_FILES['product_image']['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        $file = $_FILES['product_image'];

        // Check upload errors
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $this->flash(
                'Image upload failed. Please try again.',
                'danger'
            );

            return false;
        }

        // Check that the uploaded file exists
        if (!is_uploaded_file($file['tmp_name'])) {
            $this->flash(
                'Invalid uploaded file.',
                'danger'
            );

            return false;
        }

        // Check actual file MIME type
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);

        // Allowed image formats
        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/gif'  => 'gif',
            'image/webp' => 'webp'
        ];

        // Validate MIME type and image content
        if (!array_key_exists($mimeType, $allowedTypes) ||
            getimagesize($file['tmp_name']) === false) {

            $this->flash(
                'Invalid image. Please upload JPG, PNG, GIF or WEBP only.',
                'danger'
            );

            return false;
        }

        // Generate a unique filename
        $extension = $allowedTypes[$mimeType];

        $filename = 'product_' . bin2hex(random_bytes(8)) . '.' . $extension;

        // Save image in the images folder
        $uploadPath = __DIR__ . '/../images/' . $filename;

        if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
            $this->flash(
                'Unable to save the uploaded image.',
                'danger'
            );

            return false;
        }

        return $filename;
    }

    // Display all products
    public function index() {
        $records = $this->model->readAll();

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->view("products", [
            "products" => $records,
            "flash" => $flash
        ]);
    }

    // Create a new product
    public function save() {
        $this->requireAdmin();

        $data = $_POST;

        $image = $this->uploadImage();

        if ($image === false) {
            header("Location: " . BASE_URL . "productcontroller");
            exit;
        }

        // Save uploaded filename or empty value
        $data['product_image'] = $image ?? '';

        $this->model->create($data);

        $this->flash(
            'Product created successfully.',
            'success'
        );

        header("Location: " . BASE_URL . "productcontroller");
        exit;
    }

    // Display product for editing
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

    // Update an existing product
    public function update() {
        $this->requireAdmin();

        $data = $_POST;

        $originalProduct = $this->model->readById(
            $data['original_product_num']
        );

        if (!$originalProduct) {
            http_response_code(404);
            exit('Product not found.');
        }

        $image = $this->uploadImage();

        if ($image === false) {
            header(
                "Location: " . BASE_URL .
                "productcontroller/edit/" .
                urlencode($data['original_product_num'])
            );

            exit;
        }

        // Keep the existing image if no new image is uploaded
        $data['product_image'] = $image ??
            $originalProduct['fld_product_image'];

        $this->model->update($data);

        $this->flash(
            'Product updated successfully.',
            'success'
        );

        header("Location: " . BASE_URL . "productcontroller");
        exit;
    }

    // Delete a product
    public function delete($id) {
        $this->requireAdmin();

        $aproduct = $this->model->readById($id);

        if (!$aproduct) {
            http_response_code(404);
            exit('Product not found.');
        }

        $this->model->delete($id);

        $this->flash(
            'Product deleted successfully.',
            'danger'
        );

        header("Location: " . BASE_URL . "productcontroller");
        exit;
    }

}

?>
