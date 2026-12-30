
<?php
session_start();
include('config/config.php');
include('config/checklogin.php');
check_login();

$customer_id = $_SESSION['customer_id'];
$success = '';
$err = '';

// Cancel Order Logic
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_order'])) {

    $order_id = trim($_POST['order_id'] ?? '');

    if ($order_id === '') {
        $err = "Invalid order selected.";
    } else {
        // Update only the logged-in customer's pending order
        $stmt = $mysqli->prepare("
            UPDATE rpos_orders
            SET order_status = 'Cancelled'
            WHERE order_id = ?
            AND customer_id = ?
            AND order_status = ''
        ");

        if ($stmt) {
            $stmt->bind_param('ss', $order_id, $customer_id);

            if ($stmt->execute() && $stmt->affected_rows > 0) {
                $stmt->close();

                header("Location: payments.php?cancelled=1");
                exit;
            } else {
                $err = "Unable to cancel this order. It may already be processed or cancelled.";
            }

            $stmt->close();
        } else {
            $err = "Something went wrong. Please try again.";
        }
    }
}

if (isset($_GET['cancelled'])) {
    $success = "Order cancelled successfully.";
}

require_once('partials/_head.php');
?>

<style>
    :root {
        --nutri-orange: #FF6F00;
        --nutri-orange-light: #FFF3E8;
        --nutri-dark: #343A40;
        --nutri-muted: #6C757D;
    }

    .payments-header {
        background: linear-gradient(120deg, #FF6F00, #FFA040);
        border-radius: 16px;
        padding: 28px;
        color: #fff;
        margin-bottom: 25px;
    }

    .payments-header h2 {
        color: #fff;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .payments-header p {
        margin-bottom: 0;
        color: #fff;
        opacity: .9;
    }

    .payment-card {
        border: none;
        border-radius: 14px;
        box-shadow: 0 5px 20px rgba(0,0,0,.06);
        overflow: hidden;
    }

    .payment-card .card-header {
        background: #fff;
        border-bottom: 1px solid #eee;
        padding: 20px;
    }

    .payment-card .card-header h3 {
        font-weight: 700;
        color: var(--nutri-dark);
        margin: 0;
    }

    .btn-nutri {
        background: var(--nutri-orange);
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 10px 16px;
        font-weight: 600;
    }

    .btn-nutri:hover {
        background: #E65F00;
        color: #fff;
    }

    .order-table th {
        color: #777;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .5px;
        border-top: none;
    }

    .order-table td {
        vertical-align: middle;
        color: #444;
    }

    .order-code {
        color: var(--nutri-orange);
        font-weight: 700;
    }

    .order-total {
        font-weight: 700;
        white-space: nowrap;
    }

    .btn-pay {
        background: #EAF7EF;
        color: #218838;
        border: 1px solid #C9E8D2;
        border-radius: 7px;
        font-weight: 600;
    }

    .btn-pay:hover {
        background: #218838;
        color: #fff;
    }

    .btn-cancel {
        background: #FFF0F0;
        color: #DC3545;
        border: 1px solid #F5CCCC;
        border-radius: 7px;
        font-weight: 600;
    }

    .btn-cancel:hover {
        background: #DC3545;
        color: #fff;
    }

    .empty-state {
        text-align: center;
        padding: 55px 20px;
    }

    .empty-state i {
        font-size: 48px;
        color: #FFB36B;
        margin-bottom: 15px;
    }

    .empty-state h4 {
        font-weight: 700;
        color: #343A40;
    }

    .empty-state p {
        color: #777;
    }

    @media (max-width: 767px) {
        .payments-header {
            padding: 22px;
        }

        .payment-actions {
            min-width: 150px;
        }

        .payment-actions .btn {
            margin-bottom: 5px;
        }
    }
</style>

<body>

<?php require_once('partials/_sidebar.php'); ?>

<div class="main-content">

    <?php require_once('partials/_topnav.php'); ?>

    <div class="container-fluid pt-4">

        <div class="payments-header">
            <h2><i class="fas fa-wallet mr-2"></i> Pending Payments</h2>
            <p>Review your orders and complete your payments.</p>
        </div>

        <?php if ($success !== ''): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle mr-2"></i>
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <?php if ($err !== ''): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <?php echo htmlspecialchars($err); ?>
            </div>
        <?php endif; ?>

        <div class="card payment-card">

            <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                <h3><i class="fas fa-receipt mr-2" style="color:#FF6F00;"></i> Your Pending Orders</h3>

                <a href="orders.php" class="btn btn-nutri mt-2 mt-md-0">
                    <i class="fas fa-plus mr-1"></i> Make a New Order
                </a>
            </div>

            <div class="card-body p-0">

                <?php
                $stmt = $mysqli->prepare("
                    SELECT *
                    FROM rpos_orders
                    WHERE order_status = ''
                    AND customer_id = ?
                    ORDER BY created_at DESC
                ");

                $stmt->bind_param('s', $customer_id);
                $stmt->execute();
                $res = $stmt->get_result();
                ?>

                <?php if ($res->num_rows > 0): ?>

                    <div class="table-responsive">
                        <table class="table order-table mb-0">
                            <thead>
                                <tr>
                                    <th>Order Code</th>
                                    <th>Customer</th>
                                    <th>Product</th>
                                    <th>Total Price</th>
                                    <th>Order Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>

                            <?php while ($order = $res->fetch_object()): ?>

                                <?php
                                $total = (float)$order->prod_price * (int)$order->prod_qty;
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
                                        <?php echo htmlspecialchars($order->prod_name); ?>
                                        <small class="text-muted d-block">
                                            Quantity: <?php echo (int)$order->prod_qty; ?>
                                        </small>
                                    </td>

                                    <td class="order-total">
                                        ₹ <?php echo number_format($total, 2); ?>
                                    </td>

                                    <td>
                                        <?php
                                        echo date(
                                            'd M Y, g:i A',
                                            strtotime($order->created_at)
                                        );
                                        ?>
                                    </td>

                                    <td class="payment-actions">

                                        <a href="pay_order.php?order_code=<?php echo urlencode($order->order_code); ?>&customer_id=<?php echo urlencode($order->customer_id); ?>&order_status=Paid"
                                           class="btn btn-sm btn-pay">
                                            <i class="fas fa-credit-card mr-1"></i>
                                            Pay Order
                                        </a>

                                        <form method="POST"
                                              action="payments.php"
                                              style="display:inline-block;"
                                              onsubmit="return confirm('Are you sure you want to cancel this order?');">

                                            <input type="hidden"
                                                   name="order_id"
                                                   value="<?php echo htmlspecialchars($order->order_id, ENT_QUOTES, 'UTF-8'); ?>">

                                            <button type="submit"
                                                    name="cancel_order"
                                                    value="1"
                                                    class="btn btn-sm btn-cancel">
                                                <i class="fas fa-times mr-1"></i>
                                                Cancel
                                            </button>

                                        </form>

                                    </td>
                                </tr>

                            <?php endwhile; ?>

                            </tbody>
                        </table>
                    </div>

                <?php else: ?>

                    <div class="empty-state">
                        <i class="fas fa-shopping-basket"></i>

                        <h4>No Pending Payments</h4>

                        <p>You don't have any unpaid orders at the moment.</p>

                        <a href="orders.php" class="btn btn-nutri">
                            <i class="fas fa-utensils mr-1"></i>
                            Explore Menu
                        </a>
                    </div>

                <?php endif; ?>

                <?php $stmt->close(); ?>

            </div>
        </div>

        <?php require_once('partials/_footer.php'); ?>

    </div>
</div>

<?php require_once('partials/_scripts.php'); ?>

</body>
</html>
