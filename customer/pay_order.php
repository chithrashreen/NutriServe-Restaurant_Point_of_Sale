
<?php
session_start();

include('config/config.php');
include('config/checklogin.php');
include('config/code-generator.php');

check_login();

$customer_id = $_SESSION['customer_id'];
$order_code = trim($_GET['order_code'] ?? '');

$err = '';
$success = '';
$order = null;
$total = 0;

// Validate order code
if ($order_code === '') {
    $err = "Invalid order reference.";
} else {

    // Fetch only the logged-in customer's pending order
    $stmt = $mysqli->prepare("
        SELECT *
        FROM rpos_orders
        WHERE order_code = ?
        AND customer_id = ?
        AND order_status = ''
        LIMIT 1
    ");

    $stmt->bind_param('ss', $order_code, $customer_id);
    $stmt->execute();

    $res = $stmt->get_result();
    $order = $res->fetch_object();

    $stmt->close();

    if (!$order) {
        $err = "Order not found, already paid, or no longer available for payment.";
    } else {
        $total = (float)$order->prod_price * (int)$order->prod_qty;
    }
}

// Payment logic
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pay'])) {

    if (!$order) {
        $err = "This order is not available for payment.";
    } else {

        $pay_method = trim($_POST['pay_method'] ?? '');
        $pay_code = trim($_POST['pay_code'] ?? '');

        // Validate payment method
        $allowed_methods = ['Cash', 'Paypal'];

        if (!in_array($pay_method, $allowed_methods, true)) {
            $err = "Please select a valid payment method.";
        } else {

            // Use server-generated payment ID
            $pay_id = $payid;
            $pay_amt = $total;
            $order_status = 'Paid';

            try {

                // Start database transaction
                $mysqli->begin_transaction();

                // Lock and verify the order before payment
                $checkStmt = $mysqli->prepare("
                    SELECT order_id
                    FROM rpos_orders
                    WHERE order_code = ?
                    AND customer_id = ?
                    AND order_status = ''
                    LIMIT 1
                    FOR UPDATE
                ");

                $checkStmt->bind_param('ss', $order_code, $customer_id);
                $checkStmt->execute();

                $checkResult = $checkStmt->get_result();
                $validOrder = $checkResult->fetch_assoc();

                $checkStmt->close();

                if (!$validOrder) {
                    throw new Exception(
                        "This order has already been paid, cancelled, or is unavailable."
                    );
                }

                // Prevent duplicate payment records
                $duplicateStmt = $mysqli->prepare("
                    SELECT pay_id
                    FROM rpos_payments
                    WHERE order_code = ?
                    AND customer_id = ?
                    LIMIT 1
                ");

                $duplicateStmt->bind_param('ss', $order_code, $customer_id);
                $duplicateStmt->execute();

                $duplicateResult = $duplicateStmt->get_result();
                $duplicatePayment = $duplicateResult->fetch_assoc();

                $duplicateStmt->close();

                if ($duplicatePayment) {
                    throw new Exception("A payment record already exists for this order.");
                }

                // Insert payment
                $postStmt = $mysqli->prepare("
                    INSERT INTO rpos_payments
                    (
                        pay_id,
                        pay_code,
                        order_code,
                        customer_id,
                        pay_amt,
                        pay_method
                    )
                    VALUES (?, ?, ?, ?, ?, ?)
                ");

                if (!$postStmt) {
                    throw new Exception("Unable to prepare payment.");
                }

                $postStmt->bind_param(
                    'ssssds',
                    $pay_id,
                    $pay_code,
                    $order_code,
                    $customer_id,
                    $pay_amt,
                    $pay_method
                );

                if (!$postStmt->execute()) {
                    throw new Exception("Unable to save payment.");
                }

                $postStmt->close();

                // Update only this customer's pending order
                $upStmt = $mysqli->prepare("
                    UPDATE rpos_orders
                    SET order_status = ?
                    WHERE order_code = ?
                    AND customer_id = ?
                    AND order_status = ''
                ");

                if (!$upStmt) {
                    throw new Exception("Unable to update order status.");
                }

                $upStmt->bind_param(
                    'sss',
                    $order_status,
                    $order_code,
                    $customer_id
                );

                if (!$upStmt->execute() || $upStmt->affected_rows === 0) {
                    throw new Exception("Unable to update order status.");
                }

                $upStmt->close();

                // Commit both operations
                $mysqli->commit();

                header("Location: payments_reports.php?payment=success");
                exit;

            } catch (Exception $e) {

                // Undo payment insertion if order update fails
                $mysqli->rollback();

                $err = $e->getMessage();
            }
        }
    }
}

require_once('partials/_head.php');
?>

<style>
    :root {
        --nutri-orange: #FF6F00;
        --nutri-orange-light: #FFF3E8;
        --nutri-dark: #343A40;
    }

    .payment-header {
        background: linear-gradient(120deg, #FF6F00, #FFA040);
        padding: 28px;
        border-radius: 15px;
        color: #fff;
        margin-bottom: 25px;
    }

    .payment-header h2 {
        color: #fff;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .payment-header p {
        color: #fff;
        margin: 0;
        opacity: .9;
    }

    .payment-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,.06);
        overflow: hidden;
    }

    .payment-card .card-header {
        background: #fff;
        padding: 20px;
        border-bottom: 1px solid #eee;
    }

    .payment-card .card-header h3 {
        font-weight: 700;
        color: var(--nutri-dark);
        margin: 0;
    }

    .section-title {
        font-weight: 700;
        color: var(--nutri-dark);
        margin-bottom: 15px;
    }

    .order-summary {
        background: var(--nutri-orange-light);
        border: 1px solid #FFE0C2;
        border-radius: 12px;
        padding: 22px;
        margin-bottom: 25px;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 12px;
        color: #555;
    }

    .summary-row:last-child {
        margin-bottom: 0;
    }

    .summary-total {
        border-top: 1px solid #FFD2A8;
        padding-top: 15px;
        margin-top: 15px;
        font-size: 20px;
        font-weight: 700;
        color: var(--nutri-orange);
    }

    .form-control {
        border-radius: 8px;
        min-height: 44px;
    }

    .btn-nutri {
        background: var(--nutri-orange);
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 11px 22px;
        font-weight: 600;
    }

    .btn-nutri:hover {
        background: #E65F00;
        color: #fff;
    }

    .btn-back {
        border-radius: 8px;
        padding: 11px 20px;
    }

    .payment-note {
        color: #777;
        font-size: 13px;
        margin-top: 8px;
    }
</style>

<body>

<?php require_once('partials/_sidebar.php'); ?>

<div class="main-content">

    <?php require_once('partials/_topnav.php'); ?>

    <div class="container-fluid pt-4">

        <div class="payment-header">
            <h2>
                <i class="fas fa-wallet mr-2"></i>
                Complete Payment
            </h2>
            <p>Review your order details and complete your payment.</p>
        </div>

        <?php if ($err !== ''): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <?php echo htmlspecialchars($err); ?>
            </div>
        <?php endif; ?>

        <?php if ($order): ?>

            <div class="row">
                <div class="col-xl-8 col-lg-10 mx-auto">

                    <div class="card payment-card">

                        <div class="card-header">
                            <h3>
                                <i class="fas fa-receipt mr-2"
                                   style="color:#FF6F00;"></i>
                                Order Summary
                            </h3>
                        </div>

                        <div class="card-body p-4">

                            <div class="order-summary">

                                <div class="summary-row">
                                    <span>Order Code</span>
                                    <strong>
                                        <?php echo htmlspecialchars($order->order_code); ?>
                                    </strong>
                                </div>

                                <div class="summary-row">
                                    <span>Product</span>
                                    <strong>
                                        <?php echo htmlspecialchars($order->prod_name); ?>
                                    </strong>
                                </div>

                                <div class="summary-row">
                                    <span>Unit Price</span>
                                    <strong>
                                        ₹ <?php echo number_format((float)$order->prod_price, 2); ?>
                                    </strong>
                                </div>

                                <div class="summary-row">
                                    <span>Quantity</span>
                                    <strong>
                                        <?php echo (int)$order->prod_qty; ?>
                                    </strong>
                                </div>

                                <div class="summary-row summary-total">
                                    <span>Total Amount</span>
                                    <span>
                                        ₹ <?php echo number_format($total, 2); ?>
                                    </span>
                                </div>

                            </div>

                            <h4 class="section-title">
                                Payment Details
                            </h4>

                            <form method="POST" action="pay_order.php?order_code=<?php echo urlencode($order_code); ?>">

                                <div class="form-group">
                                    <label for="pay_method">
                                        Payment Method
                                    </label>

                                    <select
                                        class="form-control"
                                        id="pay_method"
                                        name="pay_method"
                                        required
                                    >
                                        <option value="">Select Payment Method</option>
                                        <option value="Cash">Cash</option>
                                        <option value="Paypal">PayPal</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="pay_code">
                                        Transaction Code (Optional)
                                    </label>

                                    <input
                                        type="text"
                                        class="form-control"
                                        id="pay_code"
                                        name="pay_code"
                                        maxlength="100"
                                        placeholder="Enter transaction reference if available"
                                    >

                                    <small class="payment-note">
                                        Enter the transaction reference for wallet or PayPal payments, if applicable.
                                    </small>
                                </div>

                                <div class="form-group">
                                    <label>Payment Amount</label>

                                    <input
                                        type="text"
                                        class="form-control"
                                        readonly
                                        value="₹ <?php echo number_format($total, 2); ?>"
                                    >

                                    <small class="payment-note">
                                        The payable amount is calculated securely from your order details.
                                    </small>
                                </div>

                                <div class="mt-4">

                                    <button
                                        type="submit"
                                        name="pay"
                                        value="1"
                                        class="btn btn-nutri"
                                        onclick="return confirm('Confirm that you want to proceed with this payment?');"
                                    >
                                        <i class="fas fa-credit-card mr-1"></i>
                                        Pay Now
                                    </button>

                                    <a href="payments.php"
                                       class="btn btn-secondary btn-back ml-2">
                                        <i class="fas fa-arrow-left mr-1"></i>
                                        Back
                                    </a>

                                </div>

                            </form>

                        </div>
                    </div>

                </div>
            </div>

        <?php else: ?>

            <div class="card payment-card">
                <div class="card-body text-center py-5">

                    <i class="fas fa-exclamation-circle fa-3x mb-3"
                       style="color:#FF6F00;"></i>

                    <h3>Order Unavailable</h3>

                    <p class="text-muted">
                        This order cannot be paid. It may already be processed,
                        cancelled, or unavailable.
                    </p>

                    <a href="payments.php" class="btn btn-nutri">
                        <i class="fas fa-arrow-left mr-1"></i>
                        Back to Payments
                    </a>

                </div>
            </div>

        <?php endif; ?>

        <?php require_once('partials/_footer.php'); ?>

    </div>
</div>

<?php require_once('partials/_scripts.php'); ?>

</body>
</html>
