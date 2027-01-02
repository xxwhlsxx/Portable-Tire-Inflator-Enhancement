
<?php
ob_start();

$bestSellingProducts = $bestSellingProducts ?? [];
$staffPerformance = $staffPerformance ?? [];
$aiAnalysis = $aiAnalysis ?? 'AI analysis has not been generated yet.';

// Calculate dashboard statistics from actual database results
$totalProducts = count($bestSellingProducts);
$totalUnitsSold = 0;
$topProductQuantity = 0;
$totalStaff = count($staffPerformance);
$totalOrdersHandled = 0;

foreach ($bestSellingProducts as $product) {
    $quantity = (int)($product['total_quantity_sold'] ?? 0);
    $totalUnitsSold += $quantity;
    $topProductQuantity = max($topProductQuantity, $quantity);
}

foreach ($staffPerformance as $staff) {
    $totalOrdersHandled += (int)($staff['total_orders_handled'] ?? 0);
}

// Separate Gemini's response into three short insights
$insightCards = [];

$insightSections = [
    'PRODUCT HIGHLIGHT' => [
        'title' => 'Product Highlight',
        'icon' => 'bi-trophy',
        'color' => '#f97316'
    ],
    'STAFF OVERVIEW' => [
        'title' => 'Staff Overview',
        'icon' => 'bi-people',
        'color' => '#60a5fa'
    ],
    'BUSINESS ATTENTION' => [
        'title' => 'Business Attention',
        'icon' => 'bi-lightbulb',
        'color' => '#fbbf24'
    ]
];

foreach ($insightSections as $heading => $details) {

    $pattern = '/' . preg_quote($heading, '/') .
               ':\s*(.*?)(?=(?:PRODUCT HIGHLIGHT|STAFF OVERVIEW|BUSINESS ATTENTION):|$)/si';

    if (preg_match($pattern, $aiAnalysis, $matches)) {

        $insightCards[] = [
            'title' => $details['title'],
            'icon' => $details['icon'],
            'color' => $details['color'],
            'text' => trim($matches[1])
        ];
    }
}
?>

<!-- Automotive Hero Section -->
<div class="card border-0 shadow-lg overflow-hidden mb-4"
     style="background:#17191c; border-radius:16px;">

    <div class="row g-0 align-items-center">

        <div class="col-lg-7 p-4 p-lg-5 text-white">

            <span class="badge rounded-pill px-3 py-2 mb-3"
                  style="background:#f97316; color:white;">
                PORTABLE TIRE INFLATOR COLLECTION
            </span>

            <h1 class="fw-bold display-5 mb-3">
                Power Up Your
                <span style="color:#f97316;">Journey.</span>
            </h1>

            <p class="text-white-50 mb-4">
                Your central platform for managing portable tire
                inflators, product inventory, customers and sales
                transactions.
            </p>

            <a href="<?= BASE_URL ?>productcontroller/index"
               class="btn w-100 text-white mt-2"
               style="background:#f97316; border:0;">
                Explore Products
                <i class="bi bi-arrow-right ms-2"></i>
            </a>

        </div>

        <div class="col-lg-5 text-center p-4">
            <img src="<?= BASE_URL ?>images/p1.jpg"
                 alt="Portable Tire Inflator"
                 class="img-fluid"
                 style="max-height:280px; object-fit:contain;"
                 onerror="this.style.display='none';">
        </div>

    </div>
</div>


<!-- Section Heading -->
<div class="d-flex justify-content-between align-items-center mb-3">

    <div>
        <h4 class="fw-bold mb-1">Business Operations</h4>
        <p class="text-muted mb-0">
            Manage your portable tire inflator business.
        </p>
    </div>

    <span class="badge rounded-pill text-dark px-3 py-2"
          style="background:#ffedd5;">
        <i class="bi bi-circle-fill me-1"
           style="color:#f97316; font-size:8px;"></i>
        Management Portal
    </span>

</div>


<!-- Management Cards -->
<div class="row g-3 mb-4">

    <!-- Products -->
    <div class="col-md-6 col-xl-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">

                <div class="rounded-3 d-inline-flex p-3 mb-3"
                     style="background:#fff1e6; color:#f97316;">
                    <i class="bi bi-box-seam fs-2"></i>
                </div>

                <h5 class="fw-bold">Product Inventory</h5>

                <p class="text-muted small">
                    Manage portable air compressors, tire inflators,
                    product brands, prices and stock quantities.
                </p>

                <a href="<?= BASE_URL ?>productcontroller/index"
                   class="btn btn-outline-warning w-100 mt-2">
                    Manage Inventory
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>

            </div>
        </div>
    </div>

    <!-- Customers -->
    <div class="col-md-6 col-xl-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">

                <div class="rounded-3 d-inline-flex p-3 mb-3"
                     style="background:#e8f1ff; color:#2563eb;">
                    <i class="bi bi-people fs-2"></i>
                </div>

                <h5 class="fw-bold">Customer Records</h5>

                <p class="text-muted small">
                    Maintain customer profiles, contact details
                    and registration information.
                </p>

                <a href="<?= BASE_URL ?>customercontroller/index"
                   class="btn btn-outline-primary w-100 mt-2">
                    Manage Customers
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>

            </div>
        </div>
    </div>

    <!-- Staff -->
    <div class="col-md-6 col-xl-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">

                <div class="rounded-3 d-inline-flex p-3 mb-3"
                     style="background:#e9f7ef; color:#198754;">
                    <i class="bi bi-person-badge fs-2"></i>
                </div>

                <h5 class="fw-bold">Staff Management</h5>

                <p class="text-muted small">
                    Organise employee information, phone numbers
                    and staff contact details.
                </p>

                <a href="<?= BASE_URL ?>staffcontroller/index"
                   class="btn btn-outline-success w-100 mt-2">
                    Manage Staffs
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>

            </div>
        </div>
    </div>

    <!-- Orders -->
    <div class="col-md-6 col-xl-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">

                <div class="rounded-3 d-inline-flex p-3 mb-3"
                     style="background:#fff4df; color:#d97706;">
                    <i class="bi bi-cart-check fs-2"></i>
                </div>

                <h5 class="fw-bold">Customer Orders</h5>

                <p class="text-muted small">
                    Create and manage customer purchases,
                    order dates and assigned staff.
                </p>

                <a href="<?= BASE_URL ?>ordercontroller/index"
                   class="btn btn-outline-secondary w-100 mt-2">
                    Manage Orders
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>

            </div>
        </div>
    </div>

    <!-- Invoices -->
    <div class="col-md-6 col-xl-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">

                <div class="rounded-3 d-inline-flex p-3 mb-3"
                     style="background:#e5f5f5; color:#0f766e;">
                    <i class="bi bi-file-earmark-text fs-2"></i>
                </div>

                <h5 class="fw-bold">Sales Invoices</h5>

                <p class="text-muted small">
                    Access order invoices, review purchase
                    information and print sales records.
                </p>

                <a href="<?= BASE_URL ?>ordercontroller/index"
                   class="btn btn-outline-dark w-100 mt-2">
                    View Invoices
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>

            </div>
        </div>
    </div>

</div>


<!-- ========================================= -->
<!-- AUTOMOTIVE ANALYTICS DASHBOARD -->
<!-- ========================================= -->

<div class="card border-0 shadow-lg mb-4 overflow-hidden"
     style="background:#17191c; border-radius:16px;">

    <!-- Dashboard Header -->
    <div class="p-4 p-lg-5"
         style="background:linear-gradient(120deg,#222529,#17191c);">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

            <div>
                <span class="badge rounded-pill px-3 py-2 mb-3"
                      style="background:#f97316;">
                    <i class="bi bi-activity me-1"></i>
                    BUSINESS INTELLIGENCE
                </span>

                <h3 class="text-white fw-bold mb-2">
                    Automotive Analytics
                </h3>

                <p class="text-white-50 mb-0">
                    Business performance overview powered by Gemini AI.
                </p>
            </div>

            <div class="text-white-50">
                <i class="bi bi-speedometer2"
                   style="font-size:55px; color:#f97316;"></i>
            </div>

        </div>

    </div>


    <!-- KPI Statistics -->
    <div class="px-4 px-lg-5 pb-4">

        <div class="row g-3">

            <!-- Total Products -->
            <div class="col-6 col-xl-3">
                <div class="rounded-3 p-3 h-100"
                     style="background:#262a2f; border-bottom:3px solid #f97316;">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-white-50 small">Total Products</span>
                        <i class="bi bi-box-seam" style="color:#f97316;"></i>
                    </div>

                    <h2 class="text-white fw-bold mb-0">
                        <?= number_format($totalProducts) ?>
                    </h2>

                    <small class="text-white-50">Product records</small>

                </div>
            </div>

            <!-- Units Sold -->
            <div class="col-6 col-xl-3">
                <div class="rounded-3 p-3 h-100"
                     style="background:#262a2f; border-bottom:3px solid #f97316;">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-white-50 small">Units Sold</span>
                        <i class="bi bi-cart-check" style="color:#f97316;"></i>
                    </div>

                    <h2 class="text-white fw-bold mb-0">
                        <?= number_format($totalUnitsSold) ?>
                    </h2>

                    <small class="text-white-50">Recorded quantities</small>

                </div>
            </div>

            <!-- Total Staff -->
            <div class="col-6 col-xl-3">
                <div class="rounded-3 p-3 h-100"
                     style="background:#262a2f; border-bottom:3px solid #f97316;">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-white-50 small">Total Staff</span>
                        <i class="bi bi-people" style="color:#f97316;"></i>
                    </div>

                    <h2 class="text-white fw-bold mb-0">
                        <?= number_format($totalStaff) ?>
                    </h2>

                    <small class="text-white-50">Staff records</small>

                </div>
            </div>

            <!-- Orders Handled -->
            <div class="col-6 col-xl-3">
                <div class="rounded-3 p-3 h-100"
                     style="background:#262a2f; border-bottom:3px solid #f97316;">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-white-50 small">Orders Handled</span>
                        <i class="bi bi-clipboard-check" style="color:#f97316;"></i>
                    </div>

                    <h2 class="text-white fw-bold mb-0">
                        <?= number_format($totalOrdersHandled) ?>
                    </h2>

                    <small class="text-white-50">Recorded orders</small>

                </div>
            </div>

        </div>

    </div>


    <!-- Analytics Content -->
    <div class="px-4 px-lg-5 pb-5">

        <div class="row g-4">

            <!-- Best-Selling Products -->
            <div class="col-12 col-xl-7">

                <div class="rounded-3 p-3 p-lg-4 h-100"
                     style="background:#262a2f;">

                    <div class="d-flex justify-content-between align-items-center mb-4">

                        <div>
                            <h5 class="text-white fw-bold mb-1">
                                <i class="bi bi-trophy me-2" style="color:#f97316;"></i>
                                Best-Selling Products
                            </h5>

                            <small class="text-white-50">
                                Product performance by quantity sold
                            </small>
                        </div>

                        <span class="badge rounded-pill"
                              style="background:#49301f; color:#fb923c;">
                            PRODUCT
                        </span>

                    </div>

                    <?php if (!empty($bestSellingProducts)): ?>

                        <div class="table-responsive">

                            <table class="table table-dark table-borderless align-middle mb-0"
                                   style="--bs-table-bg:transparent;">

                                <thead>
                                    <tr style="border-bottom:1px solid #41464d;">
                                        <th class="text-white-50 small">PRODUCT</th>
                                        <th class="text-end text-white-50 small">SOLD</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php foreach ($bestSellingProducts as $index => $product): ?>

                                        <?php
                                        $quantity = (int)($product['total_quantity_sold'] ?? 0);

                                        $barWidth = $topProductQuantity > 0
                                            ? ($quantity / $topProductQuantity) * 100
                                            : 0;
                                        ?>

                                        <tr>
                                            <td style="min-width:180px;">

                                                <div class="d-flex align-items-center gap-2 mb-2">

                                                    <span class="badge rounded-2"
                                                          style="background:#3a3e43; color:#f97316;">
                                                        <?= $index + 1 ?>
                                                    </span>

                                                    <div>
                                                        <div class="text-white fw-semibold small">
                                                            <?= htmlspecialchars($product['fld_product_name']) ?>
                                                        </div>

                                                        <small class="text-white-50">
                                                            <?= htmlspecialchars($product['fld_product_num']) ?>
                                                        </small>
                                                    </div>

                                                </div>

                                                <div class="progress"
                                                     style="height:6px; background:#41464d;">

                                                    <div class="progress-bar"
                                                         role="progressbar"
                                                         style="width:<?= $barWidth ?>%; background:#f97316;"
                                                         aria-valuenow="<?= $quantity ?>"
                                                         aria-valuemin="0"
                                                         aria-valuemax="<?= $topProductQuantity ?>">
                                                    </div>

                                                </div>

                                            </td>

                                            <td class="text-end">
                                                <span class="fw-bold" style="color:#fb923c;">
                                                    <?= number_format($quantity) ?>
                                                </span>
                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                </tbody>

                            </table>

                        </div>

                    <?php else: ?>

                        <p class="text-white-50 text-center py-4 mb-0">
                            No product records found.
                        </p>

                    <?php endif; ?>

                </div>

            </div>


            <!-- Staff Performance -->
            <div class="col-12 col-xl-5">

                <div class="rounded-3 p-3 p-lg-4 h-100"
                     style="background:#262a2f;">

                    <div class="d-flex justify-content-between align-items-center mb-4">

                        <div>
                            <h5 class="text-white fw-bold mb-1">
                                <i class="bi bi-people me-2" style="color:#f97316;"></i>
                                Staff Performance
                            </h5>

                            <small class="text-white-50">
                                Orders processed by staff
                            </small>
                        </div>

                        <span class="badge rounded-pill"
                              style="background:#49301f; color:#fb923c;">
                            STAFF
                        </span>

                    </div>

                    <?php if (!empty($staffPerformance)): ?>

                        <div class="table-responsive">

                            <table class="table table-dark table-borderless align-middle mb-0"
                                   style="--bs-table-bg:transparent;">

                                <thead>
                                    <tr style="border-bottom:1px solid #41464d;">
                                        <th class="text-white-50 small">STAFF MEMBER</th>
                                        <th class="text-end text-white-50 small">ORDERS</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php foreach ($staffPerformance as $index => $staff): ?>

                                        <tr style="border-bottom:1px solid #34383d;">

                                            <td>
                                                <div class="d-flex align-items-center gap-2">

                                                    <div class="rounded-circle d-flex justify-content-center align-items-center"
                                                         style="width:35px; height:35px; background:#49301f; color:#fb923c; flex-shrink:0;">
                                                        <i class="bi bi-person-fill"></i>
                                                    </div>

                                                    <div>
                                                        <div class="text-white fw-semibold small">
                                                            <?= htmlspecialchars($staff['fld_staff_name']) ?>
                                                        </div>

                                                        <small class="text-white-50">
                                                            <?= htmlspecialchars($staff['fld_staff_num']) ?>
                                                        </small>
                                                    </div>

                                                </div>
                                            </td>

                                            <td class="text-end">
                                                <span class="badge rounded-pill px-3 py-2"
                                                      style="background:#49301f; color:#fb923c;">
                                                    <?= number_format((int)$staff['total_orders_handled']) ?>
                                                </span>
                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                </tbody>

                            </table>

                        </div>

                    <?php else: ?>

                        <p class="text-white-50 text-center py-4 mb-0">
                            No staff records found.
                        </p>

                    <?php endif; ?>

                </div>

            </div>

        </div>


        <!-- ========================================= -->
        <!-- GEMINI AI INSIGHTS -->
        <!-- ========================================= -->

        <div class="rounded-3 mt-4 overflow-hidden"
             style="background:linear-gradient(120deg,#30251e,#262a2f); border:1px solid #59402e;">

            <div class="p-3 p-lg-4">

                <!-- Header -->
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

                    <div class="d-flex align-items-center gap-3">

                        <div class="rounded-3 d-flex align-items-center justify-content-center"
                             style="width:48px; height:48px; background:#49301f; color:#fb923c;">

                            <i class="bi bi-robot fs-3"></i>

                        </div>

                        <div>
                            <h5 class="text-white fw-bold mb-1">
                                Gemini AI Insights
                            </h5>

                            <small class="text-white-50">
                                Three key observations from your business data
                            </small>
                        </div>

                    </div>

                    <span class="badge rounded-pill px-3 py-2"
                          style="background:#49301f; color:#fb923c;">
                        <i class="bi bi-stars me-1"></i>
                        AI POWERED
                    </span>

                </div>


                <!-- Three Insight Cards -->
                <?php if (count($insightCards) === 3): ?>

                    <div class="row g-3">

                        <?php foreach ($insightCards as $insight): ?>

                            <div class="col-12 col-md-4">

                                <div class="rounded-3 p-3 h-100"
                                     style="background:#1d2024; border:1px solid #41464d;">

                                    <div class="d-flex align-items-center gap-2 mb-3">

                                        <div class="rounded-2 d-flex align-items-center justify-content-center"
                                             style="width:38px; height:38px; background:#30251e; color:<?= htmlspecialchars($insight['color']) ?>;">

                                            <i class="bi <?= htmlspecialchars($insight['icon']) ?> fs-5"></i>

                                        </div>

                                        <h6 class="text-white fw-bold mb-0">
                                            <?= htmlspecialchars($insight['title']) ?>
                                        </h6>

                                    </div>

                                    <p class="text-white-50 small mb-0"
                                       style="line-height:1.7;">

                                        <?= htmlspecialchars($insight['text']) ?>

                                    </p>

                                </div>

                            </div>

                        <?php endforeach; ?>

                    </div>

                <?php else: ?>

                    <!-- Fallback if Gemini returns an unexpected response -->
                    <div class="rounded-3 p-3"
                         style="background:#1d2024;">

                        <p class="text-white-50 small mb-0"
                           style="line-height:1.8; white-space:pre-line;">

                            <?= htmlspecialchars($aiAnalysis) ?>

                        </p>

                    </div>

                <?php endif; ?>


                <!-- Footer and Refresh -->
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-4">

                    <small class="text-white-50">
                        <i class="bi bi-database me-1"></i>
                        Generated using actual database records
                    </small>

                    <a href="<?= BASE_URL ?>homecontroller/refreshAnalysis"
                       class="btn text-white px-4"
                       style="background:#f97316; border:0;">

                        <i class="bi bi-arrow-clockwise me-2"></i>
                        Refresh AI Analysis

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>


<!-- Automotive Information Section -->
<div class="card border-0 shadow-sm mb-3"
     style="background:#222529; border-radius:12px;">

    <div class="card-body p-4 text-white">

        <div class="row align-items-center">

            <div class="col-md-8">

                <h5 class="fw-bold mb-2">
                    <i class="bi bi-speedometer2 me-2"
                       style="color:#f97316;"></i>
                    Ready for Every Journey
                </h5>

                <p class="text-white-50 small mb-0">
                    Portable tire inflator products provide convenient
                    tyre inflation solutions for everyday driving,
                    road trips and emergency situations.
                </p>

            </div>

            <div class="col-md-4 text-md-end mt-3 mt-md-0">

                <a href="<?= BASE_URL ?>productcontroller/index"
                   class="btn btn-sm text-white px-4"
                   style="background:#f97316;">
                    Browse Inventory
                </a>

            </div>

        </div>

    </div>
</div>


<?php
$content = ob_get_clean();
require_once __DIR__ . '/layout.php';
?>
