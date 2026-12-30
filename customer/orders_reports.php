
<?php
session_start();

include('config/config.php');
include('config/checklogin.php');

check_login();

if (empty($_SESSION['customer_id'])) {
    header('Location: index.php');
    exit;
}

$customer_id = $_SESSION['customer_id'];

// Fetch customer orders using a unique statement variable
$ordersStmt = $mysqli->prepare("
    SELECT *
    FROM rpos_orders
    WHERE customer_id = ?
    ORDER BY created_at DESC
");

if (!$ordersStmt) {
    die("Unable to retrieve order records.");
}

$ordersStmt->bind_param('s', $customer_id);
$ordersStmt->execute();

$ordersResult = $ordersStmt->get_result();

require_once('partials/_head.php');
?>

<body>

<?php require_once('partials/_sidebar.php'); ?>

<div class="main-content">

    <?php require_once('partials/_topnav.php'); ?>

    <style>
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

        .orders-wrapper {
            padding: 25px;
        }

        .orders-hero {
            background:
                linear-gradient(
                    110deg,
                    rgba(42,35,27,.88),
                    rgba(42,35,27,.55)
                ),
                url("../assets/img/background.png") center/cover no-repeat;
            border-radius: 16px;
            padding: 35px;
            margin-bottom: 28px;
        }

        .orders-hero h2 {
            color: #fff;
            font-size: 27px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .orders-hero p {
            color: rgba(255,255,255,.85);
            font-size: 14px;
            margin: 0;
        }

        .orders-card {
            background: #fff;
            border: 1px solid #F0F1F3;
            border-radius: 15px;
            box-shadow: 0 4px 16px rgba(0,0,0,.035);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .orders-card-header {
            padding: 22px 25px;
            border-bottom: 1px solid var(--ns-border);
        }

        .orders-card-header h3 {
            font-size: 17px;
            font-weight: 700;
            color: #30343B;
            margin: 0;
        }

        .orders-card-header p {
            color: var(--ns-muted);
            font-size: 12px;
            margin: 5px 0 0;
        }

        .orders-table {
            margin: 0;
        }

        .orders-table thead th {
            background: #FAFAFA;
            color: #747D88;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .4px;
            padding: 16px 15px;
            border-top: none;
            border-bottom: 1px solid var(--ns-border);
            white-space: nowrap;
        }

        .orders-table tbody td {
            padding: 16px 15px;
            vertical-align: middle;
            font-size: 12px;
            color: #535D68;
            border-top: 1px solid #F2F3F5;
            white-space: nowrap;
        }

        .orders-table tbody tr:hover {
            background: #FFFAF6;
        }

        .order-code {
            color: var(--ns-orange-dark);
            font-weight: 700;
        }

        .order-product {
            color: #343A40;
            font-weight: 600;
        }

        .order-total {
            color: var(--ns-orange-dark);
            font-weight: 700;
        }

        .status-paid {
            background: #EAF8F1;
            color: #218A60;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }

        .status-unpaid {
            background: #FFF0EB;
            color: #D45B42;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }

        .status-cancelled {
            background: #F1F1F1;
            color: #666;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }

        .empty-orders {
            text-align: center;
            padding: 55px 20px;
        }

        .empty-orders i {
            font-size: 40px;
            color: #D5D9DE;
            margin-bottom: 15px;
        }

        .empty-orders h4 {
            color: #343A40;
            font-size: 17px;
            font-weight: 700;
        }

        .empty-orders p {
            color: var(--ns-muted);
            font-size: 13px;
        }

        .ns-btn {
            background: var(--ns-orange);
            color: #fff !important;
            border-radius: 8px;
            padding: 10px 18px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
        }

        .ns-btn:hover {
            background: var(--ns-orange-dark);
        }

        @media (max-width: 767.98px) {
            .orders-wrapper {
                padding: 15px;
            }

            .orders-hero {
                padding: 25px 20px;
            }

            .orders-hero h2 {
                font-size: 22px;
            }

            .orders-card-header {
                padding: 18px;
            }
        }
    </style>

    <div class="orders-wrapper">

        <div class="orders-hero">
            <h2>My Orders</h2>
            <p>
                View your order history, payment status and order details.
            </p>
        </div>

        <div class="orders-card">

            <div class="orders-card-header">
                <h3>
                    <i class="fas fa-receipt mr-2"
                       style="color:#FF6F00;"></i>
                    Order Records
                </h3>

                <p>
                    Your previously placed orders are listed below.
                </p>
            </div>

            <div class="table-responsive">

                <table class="table orders-table">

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

                            $status = $order->order_status ?? '';

                            if ($status === 'Cancelled') {
                                $statusClass = 'status-cancelled';
                                $statusIcon = 'fa-times-circle';
                            } elseif ($status === 'Paid') {
                                $statusClass = 'status-paid';
                                $statusIcon = 'fa-check-circle';
                            } else {
                                $statusClass = 'status-unpaid';
                                $statusIcon = 'fa-clock';
                            }
                            ?>

                            <tr>

                                <td>
                                    <span class="order-code">
                                        <?php echo htmlspecialchars($order->order_code); ?>
                                    </span>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($order->customer_name); ?>
                                </td>

                                <td>
                                    <span class="order-product">
                                        <?php echo htmlspecialchars($order->prod_name); ?>
                                    </span>
                                </td>

                                <td>
                                    ₹<?php echo number_format((float)$order->prod_price, 2); ?>
                                </td>

                                <td>
                                    <?php echo (int)$order->prod_qty; ?>
                                </td>

                                <td>
                                    <span class="order-total">
                                        ₹<?php echo number_format($total, 2); ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="<?php echo $statusClass; ?>">
                                        <i class="fas <?php echo $statusIcon; ?> mr-1"></i>
                                        <?php echo htmlspecialchars($status !== '' ? $status : 'Not Paid'); ?>
                                    </span>
                                </td>

                                <td>
                                    <?php
                                    echo !empty($order->created_at)
                                        ? date(
                                            'd M Y, g:i A',
                                            strtotime($order->created_at)
                                        )
                                        : '-';
                                    ?>
                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="8">

                                <div class="empty-orders">

                                    <i class="fas fa-receipt"></i>

                                    <h4>No Orders Yet</h4>

                                    <p>
                                        You haven't placed any orders.
                                        Explore our products and place your first order.
                                    </p>

                                    <a href="orders.php" class="ns-btn">
                                        <i class="fas fa-utensils mr-1"></i>
                                        Explore Products
                                    </a>

                                </div>

                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>
        </div>

        <?php
        $ordersStmt->close();
        require_once('partials/_footer.php');
        ?>

    </div>

</div>

<?php require_once('partials/_scripts.php'); ?>

</body>
</html>
