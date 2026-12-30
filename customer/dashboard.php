<?php
session_start();

include('config/config.php');
include('config/checklogin.php');

check_login();

require_once('partials/_head.php');
require_once('partials/_analytics.php');

$customer_id = $_SESSION['customer_id'];

// =====================================
// FETCH RECENT ORDERS
// =====================================

$orderStmt = $mysqli->prepare(
    "SELECT *
     FROM rpos_orders
     WHERE customer_id = ?
     ORDER BY created_at DESC
     LIMIT 10"
);

$orderStmt->bind_param('s', $customer_id);
$orderStmt->execute();
$ordersResult = $orderStmt->get_result();

// =====================================
// FETCH RECENT PAYMENTS
// =====================================

$paymentStmt = $mysqli->prepare(
    "SELECT *
     FROM rpos_payments
     WHERE customer_id = ?
     ORDER BY created_at DESC
     LIMIT 10"
);

$paymentStmt->bind_param('s', $customer_id);
$paymentStmt->execute();
$paymentsResult = $paymentStmt->get_result();

?>

<body>

    <?php require_once('partials/_sidebar.php'); ?>

    <div class="main-content">

        <?php require_once('partials/_topnav.php'); ?>

        <style>

            /* =====================================
               NUTRISERVE DASHBOARD DESIGN
            ===================================== */

            :root {
                --ns-orange: #FF6F00;
                --ns-orange-dark: #E66300;
                --ns-orange-light: #FFF1E6;
                --ns-background: #F8F9FB;
                --ns-text: #343A40;
                --ns-muted: #89939E;
                --ns-border: #EDF0F3;
            }

            body {
                background: var(--ns-background);
                color: var(--ns-text);
            }

            .dashboard-wrapper {
                padding: 25px 25px 35px;
            }

            /* Welcome Header */

            .dashboard-hero {
                position: relative;
                min-height: 210px;
                padding: 35px 35px;
                border-radius: 18px;
                overflow: hidden;
                background:
                    linear-gradient(
                        110deg,
                        rgba(42, 35, 27, 0.88),
                        rgba(42, 35, 27, 0.55)
                    ),
                    url("../assets/img/background.png")
                    center/cover no-repeat;
                display: flex;
                align-items: center;
                margin-bottom: 28px;
            }

            .dashboard-hero-content {
                position: relative;
                z-index: 2;
                color: #fff;
            }

            .dashboard-hero h2 {
                color: #fff;
                font-size: 27px;
                font-weight: 700;
                margin-bottom: 10px;
            }

            .dashboard-hero p {
                color: rgba(255,255,255,0.88);
                font-size: 15px;
                margin-bottom: 0;
            }

            .dashboard-hero-label {
                display: inline-block;
                color: #FFD4B0;
                font-size: 11px;
                font-weight: 700;
                letter-spacing: 1.5px;
                text-transform: uppercase;
                margin-bottom: 12px;
            }

            /* Summary Cards */

            .summary-card {
                background: #fff;
                border: 1px solid #F0F1F3;
                border-radius: 15px;
                padding: 23px;
                height: 100%;
                display: flex;
                align-items: center;
                justify-content: space-between;
                box-shadow: 0 4px 16px rgba(0,0,0,0.035);
                transition: all 0.25s ease;
            }

            .summary-card:hover {
                transform: translateY(-4px);
                box-shadow: 0 10px 25px rgba(0,0,0,0.07);
            }

            .summary-card-content {
                min-width: 0;
            }

            .summary-label {
                color: var(--ns-muted);
                font-size: 11px;
                font-weight: 700;
                letter-spacing: .8px;
                text-transform: uppercase;
                margin-bottom: 10px;
            }

            .summary-value {
                color: #30343B;
                font-size: 27px;
                font-weight: 750;
                margin: 0;
            }

            .summary-icon {
                width: 52px;
                height: 52px;
                border-radius: 15px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 20px;
                flex-shrink: 0;
            }

            .summary-icon.orange {
                color: #F07818;
                background: #FFF0E3;
            }

            .summary-icon.red {
                color: #E96B48;
                background: #FFF0EB;
            }

            .summary-icon.green {
                color: #25A875;
                background: #EAF8F1;
            }

            .summary-link {
                text-decoration: none !important;
                display: block;
                height: 100%;
            }

            /* Dashboard Sections */

            .dashboard-section {
                background: #fff;
                border: 1px solid #F0F1F3;
                border-radius: 15px;
                box-shadow: 0 4px 16px rgba(0,0,0,0.035);
                overflow: hidden;
                margin-bottom: 25px;
            }

            .section-header {
                padding: 21px 24px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                border-bottom: 1px solid var(--ns-border);
            }

            .section-title {
                color: #30343B;
                font-size: 17px;
                font-weight: 700;
                margin: 0;
            }

            .section-subtitle {
                color: var(--ns-muted);
                font-size: 12px;
                margin-top: 5px;
                margin-bottom: 0;
            }

            /* Buttons */

            .ns-btn {
                background: var(--ns-orange);
                color: #fff !important;
                border: none;
                border-radius: 8px;
                padding: 9px 17px;
                font-size: 12px;
                font-weight: 600;
                text-decoration: none !important;
                transition: all .2s ease;
            }

            .ns-btn:hover {
                background: var(--ns-orange-dark);
                color: #fff !important;
                transform: translateY(-1px);
            }

            /* Tables */

            .ns-table {
                width: 100%;
                margin-bottom: 0;
                border-collapse: collapse;
            }

            .ns-table thead th {
                background: #FFF8F2;
                color: #9A6847;
                font-size: 10px;
                font-weight: 700;
                letter-spacing: .7px;
                text-transform: uppercase;
                padding: 15px 18px;
                border: none;
                white-space: nowrap;
            }

            .ns-table tbody td,
            .ns-table tbody th {
                color: #59616B;
                font-size: 12px;
                padding: 16px 18px;
                border-top: 1px solid #F1F2F4;
                vertical-align: middle;
                white-space: nowrap;
            }

            .ns-table tbody tr:hover {
                background: #FFFCF9;
            }

            .order-code {
                color: var(--ns-orange) !important;
                font-weight: 700;
            }

            .product-name {
                color: #343A40 !important;
                font-weight: 600;
            }

            .amount-value {
                color: #30343B !important;
                font-weight: 700;
            }

            /* Status Badges */

            .ns-status {
                display: inline-block;
                padding: 6px 11px;
                border-radius: 20px;
                font-size: 10px;
                font-weight: 700;
            }

            .ns-status.unpaid {
                color: #D45B42;
                background: #FFF0EB;
            }

            .ns-status.paid {
                color: #218A60;
                background: #EAF8F1;
            }

            /* Empty State */

            .empty-state {
                text-align: center;
                padding: 35px 15px;
                color: var(--ns-muted);
            }

            .empty-state i {
                display: block;
                font-size: 28px;
                color: #D9DDE2;
                margin-bottom: 12px;
            }

            .empty-state p {
                font-size: 13px;
                margin-bottom: 0;
            }

            /* Responsive */

            @media (max-width: 767.98px) {

                .dashboard-wrapper {
                    padding: 15px;
                }

                .dashboard-hero {
                    min-height: 180px;
                    padding: 25px 22px;
                }

                .dashboard-hero h2 {
                    font-size: 22px;
                }

                .summary-card {
                    padding: 18px;
                }

                .summary-value {
                    font-size: 23px;
                }

                .section-header {
                    padding: 17px;
                }

            }

        </style>

        <!-- DASHBOARD CONTENT -->

        <div class="dashboard-wrapper">

            <!-- WELCOME HEADER -->

            <div class="dashboard-hero">

                <div class="dashboard-hero-content">

                    <span class="dashboard-hero-label">
                        NUTRISERVE CUSTOMER DASHBOARD
                    </span>

                    <h2>
                        Welcome to NutriServe!
                    </h2>

                    <p>
                        Track your orders, manage payments and explore your food choices.
                    </p>

                </div>

            </div>

            <!-- SUMMARY CARDS -->

            <div class="row mb-4">

                <!-- AVAILABLE ITEMS -->

                <div class="col-xl-4 col-md-6 mb-3">

                    <a href="home.php" class="summary-link">

                        <div class="summary-card">

                            <div class="summary-card-content">

                                <div class="summary-label">
                                    Available Items
                                </div>

                                <h3 class="summary-value">
                                    <?php echo (int)$products; ?>
                                </h3>

                            </div>

                            <div class="summary-icon orange">
                                <i class="fas fa-utensils"></i>
                            </div>

                        </div>

                    </a>

                </div>

                <!-- TOTAL ORDERS -->

                <div class="col-xl-4 col-md-6 mb-3">

                    <a href="orders_reports.php" class="summary-link">

                        <div class="summary-card">

                            <div class="summary-card-content">

                                <div class="summary-label">
                                    Total Orders
                                </div>

                                <h3 class="summary-value">
                                    <?php echo (int)$orders; ?>
                                </h3>

                            </div>

                            <div class="summary-icon red">
                                <i class="fas fa-shopping-cart"></i>
                            </div>

                        </div>

                    </a>

                </div>

                <!-- TOTAL MONEY SPENT -->

                <div class="col-xl-4 col-md-6 mb-3">

                    <a href="payments_reports.php" class="summary-link">

                        <div class="summary-card">

                            <div class="summary-card-content">

                                <div class="summary-label">
                                    Total Money Spent
                                </div>

                                <h3 class="summary-value">
                                    ₹<?php echo htmlspecialchars($sales); ?>
                                </h3>

                            </div>

                            <div class="summary-icon green">
                                <i class="fas fa-wallet"></i>
                            </div>

                        </div>

                    </a>

                </div>

            </div>

            <!-- RECENT ORDERS -->

            <div class="dashboard-section">

                <div class="section-header">

                    <div>

                        <h3 class="section-title">
                            <i class="fas fa-shopping-bag mr-2"
                               style="color:#FF6F00;"></i>
                            Recent Orders
                        </h3>

                        <p class="section-subtitle">
                            Your latest food orders
                        </p>

                    </div>

                    <a href="orders_reports.php" class="ns-btn">
                        View All
                        <i class="fas fa-arrow-right ml-1"></i>
                    </a>

                </div>

                <div class="table-responsive">

                    <table class="ns-table">

                        <thead>

                            <tr>
                                <th>Order Code</th>
                                <th>Customer</th>
                                <th>Product</th>
                                <th>Unit Price</th>
                                <th>Quantity</th>
                                <th>Total Price</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php if ($ordersResult->num_rows > 0): ?>

                                <?php while ($order = $ordersResult->fetch_object()): ?>

                                    <?php
                                    $total = (float)$order->prod_price *
                                             (int)$order->prod_qty;

                                    $isPaid = !empty($order->order_status);
                                    ?>

                                    <tr>

                                        <th class="order-code">
                                            <?php echo htmlspecialchars($order->order_code); ?>
                                        </th>

                                        <td>
                                            <?php echo htmlspecialchars($order->customer_name); ?>
                                        </td>

                                        <td class="product-name">
                                            <?php echo htmlspecialchars($order->prod_name); ?>
                                        </td>

                                        <td>
                                            ₹<?php echo number_format((float)$order->prod_price, 2); ?>
                                        </td>

                                        <td>
                                            <?php echo (int)$order->prod_qty; ?>
                                        </td>

                                        <td class="amount-value">
                                            ₹<?php echo number_format($total, 2); ?>
                                        </td>

                                        <td>

                                            <?php if (!$isPaid): ?>

                                                <span class="ns-status unpaid">
                                                    Not Paid
                                                </span>

                                            <?php else: ?>

                                                <span class="ns-status paid">
                                                    <?php echo htmlspecialchars($order->order_status); ?>
                                                </span>

                                            <?php endif; ?>

                                        </td>

                                        <td>
                                            <?php
                                            echo date(
                                                'd M Y, g:i A',
                                                strtotime($order->created_at)
                                            );
                                            ?>
                                        </td>

                                    </tr>

                                <?php endwhile; ?>

                            <?php else: ?>

                                <tr>

                                    <td colspan="8">

                                        <div class="empty-state">

                                            <i class="fas fa-shopping-bag"></i>

                                            <p>
                                                You haven't placed any orders yet.
                                            </p>

                                        </div>

                                    </td>

                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

            <!-- RECENT PAYMENTS -->

            <div class="dashboard-section">

                <div class="section-header">

                    <div>

                        <h3 class="section-title">
                            <i class="fas fa-wallet mr-2"
                               style="color:#FF6F00;"></i>
                            My Recent Payments
                        </h3>

                        <p class="section-subtitle">
                            Your latest payment transactions
                        </p>

                    </div>

                    <a href="payments_reports.php" class="ns-btn">
                        View All
                        <i class="fas fa-arrow-right ml-1"></i>
                    </a>

                </div>

                <div class="table-responsive">

                    <table class="ns-table">

                        <thead>

                            <tr>
                                <th>Payment Code</th>
                                <th>Amount</th>
                                <th>Order Code</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php if ($paymentsResult->num_rows > 0): ?>

                                <?php while ($payment = $paymentsResult->fetch_object()): ?>

                                    <tr>

                                        <th class="order-code">
                                            <?php echo htmlspecialchars($payment->pay_code); ?>
                                        </th>

                                        <td class="amount-value">
                                            ₹<?php echo number_format((float)$payment->pay_amt, 2); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($payment->order_code); ?>
                                        </td>

                                    </tr>

                                <?php endwhile; ?>

                            <?php else: ?>

                                <tr>

                                    <td colspan="3">

                                        <div class="empty-state">

                                            <i class="fas fa-wallet"></i>

                                            <p>
                                                No payment transactions available yet.
                                            </p>

                                        </div>

                                    </td>

                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

            <!-- FOOTER -->

            <?php require_once('partials/_footer.php'); ?>

        </div>

    </div>

    <?php require_once('partials/_scripts.php'); ?>

</body>
</html>

<?php
$orderStmt->close();
$paymentStmt->close();
?>