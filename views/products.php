
<?php
ob_start();

$products = $products ?? [];
$isEditing = isset($aproduct) && is_array($aproduct);

$isAdmin = isset($_SESSION['staff_role']) &&
           $_SESSION['staff_role'] === 'Admin';

$brands = ['VoltX', 'AirMoto', 'TurboPress', 'DrivePulse', 'RoadGuard'];
$conditions = ['New', 'Used', 'Refurbished'];

$selectedBrand = $aproduct['fld_product_brand'] ?? '';
$selectedCondition = $aproduct['fld_product_condition'] ?? '';
?>

<!-- Page Heading -->
<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <h2 class="mb-1">Products</h2>
        <p class="text-muted mb-0">
            Manage and track all your portable tire inflators
        </p>
    </div>
</div>

<?php if ($isAdmin): ?>

<!-- Product Form -->
<div class="card shadow-sm mb-4">
    <div class="card-body">

        <div class="row g-0 align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-pencil-square text-primary me-2"></i>
                    <?= $isEditing ? 'Edit Product' : 'Product Form' ?>
                </h5>

                <small class="text-muted">
                    <?= $isEditing
                        ? 'Update the details of the selected portable tire inflator'
                        : 'Fill in the details of a portable tire inflator' ?>
                </small>
            </div>

            <div class="col-auto">
                <span class="badge bg-primary">* Required fields</span>
            </div>
        </div>

        <hr>

        <form action="<?= BASE_URL ?>productcontroller/<?= $isEditing ? 'update' : 'save' ?>"
            method="post"
            enctype="multipart/form-data"
            class="needs-validation"
            novalidate>

            <?php if ($isEditing): ?>
                <input type="hidden" name="original_product_num"
                    value="<?= htmlspecialchars($aproduct['fld_product_num']) ?>">
            <?php endif; ?>

            <div class="row g-3">

                <div class="col-md-3">
                    <label for="product_num" class="form-label">
                        Product ID <span class="text-danger">*</span>
                    </label>

                    <input name="product_num" id="product_num"
                        type="text" class="form-control"
                        placeholder="Enter Product ID"
                        value="<?= htmlspecialchars($aproduct['fld_product_num'] ?? '') ?>"
                        required>

                    <div class="invalid-feedback">
                        Please enter a Product ID.
                    </div>
                </div>

                <div class="col-md-3">
                    <label for="product_name" class="form-label">
                        Product Name <span class="text-danger">*</span>
                    </label>

                    <input name="product_name" id="product_name"
                        type="text" class="form-control"
                        placeholder="Enter Product Name"
                        value="<?= htmlspecialchars($aproduct['fld_product_name'] ?? '') ?>"
                        required>

                    <div class="invalid-feedback">
                        Please enter a Product Name.
                    </div>
                </div>

                <div class="col-md-3">
                    <label for="product_price" class="form-label">
                        Price (RM) <span class="text-danger">*</span>
                    </label>

                    <input name="product_price" id="product_price"
                        type="number" class="form-control"
                        placeholder="Enter Price"
                        value="<?= htmlspecialchars($aproduct['fld_product_price'] ?? '') ?>"
                        required min="0" step="0.01">

                    <div class="invalid-feedback">
                        Please enter a valid price (RM 0 or above).
                    </div>
                </div>

                <div class="col-md-3">
                    <label for="product_brand" class="form-label">
                        Brand <span class="text-danger">*</span>
                    </label>

                    <select name="product_brand" id="product_brand"
                        class="form-select" required>

                        <option value="">Select Brand</option>

                        <?php foreach ($brands as $brand): ?>
                            <option value="<?= htmlspecialchars($brand) ?>"
                                <?= $selectedBrand === $brand ? 'selected' : '' ?>>
                                <?= htmlspecialchars($brand) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>

                    <div class="invalid-feedback">
                        Please select a brand.
                    </div>
                </div>

                <div class="col-md-3">
                    <label for="product_condition" class="form-label">
                        Condition <span class="text-danger">*</span>
                    </label>

                    <select name="product_condition" id="product_condition"
                        class="form-select" required>

                        <option value="">Select Condition</option>

                        <?php foreach ($conditions as $condition): ?>
                            <option value="<?= htmlspecialchars($condition) ?>"
                                <?= $selectedCondition === $condition ? 'selected' : '' ?>>
                                <?= htmlspecialchars($condition) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>

                    <div class="invalid-feedback">
                        Please select a condition.
                    </div>
                </div>

                <div class="col-md-3">
                    <label for="product_year" class="form-label">
                        Manufacturing Year <span class="text-danger">*</span>
                    </label>

                    <input name="product_year" id="product_year"
                        type="number" class="form-control"
                        placeholder="Enter Year"
                        value="<?= htmlspecialchars($aproduct['fld_product_year'] ?? '') ?>"
                        required min="1900" max="2100">

                    <div class="invalid-feedback">
                        Please enter a year between 1900 and 2100.
                    </div>
                </div>

                <div class="col-md-3">
                    <label for="product_quantity" class="form-label">
                        Quantity <span class="text-danger">*</span>
                    </label>

                    <input name="product_quantity" id="product_quantity"
                        type="number" class="form-control"
                        placeholder="Enter Quantity"
                        value="<?= htmlspecialchars($aproduct['fld_product_quantity'] ?? '') ?>"
                        required min="0">

                    <div class="invalid-feedback">
                        Please enter a valid quantity (0 or above).
                    </div>
                </div>

                <!-- Product Image Upload -->
                <div class="col-md-3">
                    <label for="product_image" class="form-label">
                        Product Image
                    </label>

                    <input name="product_image" id="product_image"
                        type="file" class="form-control"
                        accept="image/jpeg,image/png,image/gif,image/webp">

                    <div class="form-text">
                        Allowed formats: JPG, PNG, GIF and WEBP.
                    </div>

                    <?php if ($isEditing && !empty($aproduct['fld_product_image'])): ?>
                        <div class="mt-2">
                            <small class="text-muted">Current image:</small>
                            <br>

                            <img src="<?= BASE_URL ?>images/<?= htmlspecialchars($aproduct['fld_product_image']) ?>"
                                alt="Current product image"
                                class="img-thumbnail mt-1"
                                style="max-width: 120px;">
                        </div>
                    <?php endif; ?>
                </div>

            </div>

            <hr class="mt-4 mb-3">

            <div>
                <button type="submit"
                    name="<?= $isEditing ? 'update' : 'create' ?>"
                    class="btn btn-primary">

                    <i class="bi bi-save me-1"></i>
                    <?= $isEditing ? 'Update' : 'Create' ?>

                </button>

                <?php if ($isEditing): ?>

                    <a href="<?= BASE_URL ?>productcontroller/index"
                        class="btn btn-secondary">
                        <i class="bi bi-x-circle me-1"></i>
                        Cancel
                    </a>

                <?php else: ?>

                    <button type="reset" class="btn btn-secondary">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        Clear
                    </button>

                <?php endif; ?>
            </div>

        </form>
    </div>
</div>

<?php endif; ?>

<!-- Product List -->
<div class="card shadow-sm">
    <div class="card-body">

        <div class="row align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-table text-primary me-2"></i>
                    Product List
                </h5>

                <small class="text-muted">
                    View and manage all portable tire inflators in inventory
                </small>
            </div>

            <div class="col-auto">
                <span class="badge bg-success">
                    Total: <?= count($products) ?> items
                </span>
            </div>
        </div>

        <hr>

        <div class="table-responsive">
            <table id="productsTable" class="table table-striped table-hover">

                <thead class="table-dark">
                    <tr>
                        <th>Product ID</th>
                        <th>Name</th>
                        <th>Price (RM)</th>
                        <th>Brand</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($products)): ?>

                        <?php foreach ($products as $product): ?>

                            <tr>
                                <td>
                                    <?= htmlspecialchars($product['fld_product_num']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($product['fld_product_name']) ?>
                                </td>

                                <td>
                                    RM <?= number_format((float)$product['fld_product_price'], 2) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($product['fld_product_brand']) ?>
                                </td>

                                <td>

                                    <?php if ($isAdmin): ?>

                                        <a href="<?= BASE_URL ?>productcontroller/edit/<?= urlencode($product['fld_product_num']) ?>"
                                            class="btn btn-sm btn-warning"
                                            title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                    <?php endif; ?>

                                    <a href="#"
                                        class="btn btn-sm btn-info text-white"
                                        title="View Image"
                                        data-bs-toggle="modal"
                                        data-bs-target="#imageModal"
                                        data-image="<?= htmlspecialchars($product['fld_product_image'] ?? '') ?>"
                                        data-product="<?= htmlspecialchars($product['fld_product_num']) ?> - <?= htmlspecialchars($product['fld_product_name']) ?>">
                                        <i class="bi bi-image"></i>
                                    </a>

                                    <?php if ($isAdmin): ?>

                                        <a href="<?= BASE_URL ?>productcontroller/delete/<?= urlencode($product['fld_product_num']) ?>"
                                            class="btn btn-sm btn-danger"
                                            title="Delete"
                                            onclick="return confirm('Are you sure to delete?');">
                                            <i class="bi bi-trash"></i>
                                        </a>

                                    <?php endif; ?>

                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">
                                No products found in the database.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>
            </table>
        </div>

    </div>
</div>

<!-- Product Image Modal -->
<div class="modal fade"
     id="imageModal"
     tabindex="-1"
     aria-labelledby="imageModalLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered modal-lg">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title"
                    id="imageModalLabel">Product Image</h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>

            <div class="modal-body text-center">

                <img id="modalImage"
                     src=""
                     alt="Product image"
                     class="img-fluid rounded"
                     style="max-height: 70vh;">

                <p id="modalNoImage"
                   class="text-muted d-none mt-3">
                    No image available for this product.
                </p>

            </div>

            <div class="modal-footer">
                <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
                    Close
                </button>
            </div>

        </div>
    </div>
</div>

<!-- JavaScript for Product Image Modal -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const imageModal = document.getElementById('imageModal');
    if (!imageModal) return;

    imageModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const imageFile = button.getAttribute('data-image');
        const productLabel = button.getAttribute('data-product');

        const modalImage = document.getElementById('modalImage');
        const modalNoImage = document.getElementById('modalNoImage');
        const modalTitle = document.getElementById('imageModalLabel');

        modalTitle.textContent = productLabel || 'Product Image';

        if (imageFile && imageFile.trim() !== '') {
            modalImage.src = '<?= BASE_URL ?>images/' + imageFile;
            modalImage.classList.remove('d-none');
            modalNoImage.classList.add('d-none');
        } else {
            modalImage.src = '';
            modalImage.classList.add('d-none');
            modalNoImage.classList.remove('d-none');
        }
    });
});
</script>

<!-- Bootstrap Toast Notification -->
<?php if (!empty($flash)): ?>

    <div class="toast-container position-fixed bottom-0 end-0 p-3">

        <div id="productToast"
             class="toast align-items-center text-bg-<?= htmlspecialchars($flash['context']) ?> border-0"
             role="alert"
             aria-live="assertive"
             aria-atomic="true">

            <div class="d-flex">

                <div class="toast-body">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <?= htmlspecialchars($flash['message']) ?>
                </div>

                <button type="button"
                        class="btn-close btn-close-white me-2 m-auto"
                        data-bs-dismiss="toast"
                        aria-label="Close"></button>

            </div>
        </div>

    </div>

<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const toastEl = document.getElementById('productToast');

    if (toastEl) {

        const toast = new bootstrap.Toast(toastEl, {
            autohide: true,
            delay: 4000
        });

        toast.show();
    }

});
</script>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>
