
<?php
session_start();

include('config/config.php');
include('config/checklogin.php');
include('config/code-generator.php');

check_login();

$err = '';
$success = '';

if (empty($_SESSION['customer_id'])) {
    header('Location: index.php');
    exit;
}

$customer_id = $_SESSION['customer_id'];

// =====================================
// FETCH CUSTOMER DETAILS
// =====================================

$customerStmt = $mysqli->prepare(
    "SELECT customer_name
     FROM rpos_customers
     WHERE customer_id = ?"
);

if (!$customerStmt) {
    die("Unable to prepare customer query: " . $mysqli->error);
}

$customerStmt->bind_param('s', $customer_id);
$customerStmt->execute();
$customerStmt->bind_result($customer_name);

$customerFound = $customerStmt->fetch();
$customerStmt->close();

if (!$customerFound) {
    die("Customer account not found.");
}

// =====================================
// FETCH SELECTED PRODUCT
// =====================================

$prod_id = $_POST['prod_id'] ?? $_GET['prod_id'] ?? '';

$prod_name = '';
$prod_price = 0;

if ($prod_id === '') {
    die("No product selected. Please select a product first.");
}

$productStmt = $mysqli->prepare(
    "SELECT prod_name, prod_price
     FROM rpos_products
     WHERE prod_id = ?"
);

if (!$productStmt) {
    die("Unable to prepare product query: " . $mysqli->error);
}

$productStmt->bind_param('s', $prod_id);
$productStmt->execute();

$productStmt->bind_result($prod_name, $prod_price);
$productFound = $productStmt->fetch();

$productStmt->close();

if (!$productFound) {
    die("Invalid product selected.");
}

// =====================================
// GENERATE ORDER DETAILS
// =====================================

$orderid = strtoupper(uniqid());
$order_code = $alpha . '-' . $beta;

// =====================================
// SUBMIT ORDER
// =====================================

if (isset($_POST['make'])) {

    $prod_qty = filter_var(
        $_POST['prod_qty'] ?? '',
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    if ($prod_qty === false) {

        $err = "Please enter a valid quantity.";

    } else {

        $order_id = $_POST['order_id'] ?? '';
        $submitted_order_code = $_POST['order_code'] ?? '';

        if ($order_id === '' || $submitted_order_code === '') {

            $err = "Invalid order details. Please try again.";

        } else {

            $postQuery = "
                INSERT INTO rpos_orders
                (
                    prod_qty,
                    order_id,
                    order_code,
                    customer_id,
                    customer_name,
                    prod_id,
                    prod_name,
                    prod_price
                )
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ";

            $postStmt = $mysqli->prepare($postQuery);

            if ($postStmt) {

                $postStmt->bind_param(
                    'issssssd',
                    $prod_qty,
                    $order_id,
                    $submitted_order_code,
                    $customer_id,
                    $customer_name,
                    $prod_id,
                    $prod_name,
                    $prod_price
                );

                if ($postStmt->execute()) {

                    $postStmt->close();

                    header("Location: payments.php");
                    exit;

                } else {

                    $err = "Unable to submit your order. Please try again.";

                    $postStmt->close();
                }

            } else {

                $err = "Something went wrong. Please try again later.";
            }
        }
    }
}

$total_amount = (float)$prod_price;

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
        }

        body {
            background: var(--ns-background);
            color: var(--ns-text);
        }

        .order-wrapper {
            padding: 25px;
        }

        .order-hero {
            background:
                linear-gradient(
                    110deg,
                    rgba(42,35,27,.88),
                    rgba(42,35,27,.55)
                ),
                url("../assets/img/background.png")
                center/cover no-repeat;

            border-radius: 16px;
            padding: 35px;
            margin-bottom: 28px;
        }

        .order-hero h2 {
            color: #fff;
            font-size: 27px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .order-hero p {
            color: rgba(255,255,255,.85);
            font-size: 14px;
            margin: 0;
        }

        .ns-card {
            background: #fff;
            border: 1px solid #F0F1F3;
            border-radius: 15px;
            box-shadow: 0 4px 16px rgba(0,0,0,.035);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .ns-card-header {
            padding: 22px 25px;
            border-bottom: 1px solid #EDF0F3;
        }

        .ns-card-header h3 {
            font-size: 17px;
            font-weight: 700;
            color: #30343B;
            margin: 0;
        }

        .ns-card-header p {
            font-size: 12px;
            color: var(--ns-muted);
            margin: 5px 0 0;
        }

        .ns-card-body {
            padding: 25px;
        }

        .ns-label {
            color: #59616B;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .ns-input {
            height: 46px;
            border: 1px solid #E5E8EC;
            border-radius: 9px;
            padding: 10px 14px;
            font-size: 13px;
            color: #343A40;
            box-shadow: none !important;
        }

        .ns-input:focus {
            border-color: #FF9B50;
            box-shadow: 0 0 0 3px rgba(255,111,0,.08) !important;
        }

        .ns-input[readonly] {
            background: #FAFAFA;
            color: #59616B;
        }

        .section-title {
            font-size: 13px;
            font-weight: 700;
            color: #343A40;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 1px solid #F0F1F3;
        }

        .product-summary {
            background: #FFFAF6;
            border: 1px solid #FFE6D2;
            border-radius: 12px;
            padding: 18px;
            margin-top: 20px;
        }

        .product-summary-label {
            color: var(--ns-muted);
            font-size: 11px;
            margin-bottom: 5px;
        }

        .product-summary-value {
            color: #30343B;
            font-size: 15px;
            font-weight: 700;
        }

        .total-box {
            background: var(--ns-orange-light);
            border-radius: 10px;
            padding: 15px;
            margin-top: 18px;
        }

        .total-box span {
            color: #6D5848;
            font-size: 13px;
            font-weight: 600;
        }

        .total-box strong {
            color: var(--ns-orange-dark);
            font-size: 21px;
        }

        .ns-btn {
            background: var(--ns-orange);
            color: #fff !important;
            border: none;
            border-radius: 8px;
            padding: 12px 22px;
            font-size: 13px;
            font-weight: 600;
            transition: all .2s ease;
        }

        .ns-btn:hover {
            background: var(--ns-orange-dark);
            transform: translateY(-1px);
        }

        .ns-alert {
            border: none;
            border-radius: 10px;
            padding: 14px 18px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .ns-alert-danger {
            background: #FFF0EB;
            color: #D45B42;
        }

        @media (max-width: 767.98px) {
            .order-wrapper {
                padding: 15px;
            }

            .order-hero {
                padding: 25px 20px;
            }

            .order-hero h2 {
                font-size: 22px;
            }

            .ns-card-body {
                padding: 18px;
            }
        }

    </style>

    <div class="order-wrapper">

        <!-- HEADER -->

        <div class="order-hero">
            <h2>Confirm Your Order</h2>
            <p>
                Review your selected product and enter the required quantity.
            </p>
        </div>

        <!-- ORDER FORM -->

        <div class="ns-card">

            <div class="ns-card-header">

                <h3>
                    <i class="fas fa-shopping-cart mr-2"
                       style="color:#FF6F00;"></i>
                    Order Details
                </h3>

                <p>
                    Please review your details before confirming your order.
                </p>

            </div>

            <div class="ns-card-body">

                <?php if ($err !== ''): ?>

                    <div class="ns-alert ns-alert-danger">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <?php echo htmlspecialchars($err); ?>
                    </div>

                <?php endif; ?>

                <form method="POST" action="">

                    <input
                        type="hidden"
                        name="order_id"
                        value="<?php echo htmlspecialchars($orderid); ?>"
                    >

                    <input
                        type="hidden"
                        name="order_code"
                        value="<?php echo htmlspecialchars($order_code); ?>"
                    >

                    <input
                        type="hidden"
                        name="prod_id"
                        value="<?php echo htmlspecialchars($prod_id); ?>"
                    >

                    <div class="section-title">
                        CUSTOMER INFORMATION
                    </div>

                    <div class="form-row">

                        <div class="col-md-6 mb-3">

                            <label class="ns-label">
                                Customer Name
                            </label>

                            <input
                                type="text"
                                class="form-control ns-input"
                                readonly
                                value="<?php echo htmlspecialchars($customer_name); ?>"
                            >

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="ns-label">
                                Order Code
                            </label>

                            <input
                                type="text"
                                class="form-control ns-input"
                                readonly
                                value="<?php echo htmlspecialchars($order_code); ?>"
                            >

                        </div>

                    </div>

                    <div class="section-title mt-4">
                        PRODUCT INFORMATION
                    </div>

                    <div class="form-row">

                        <div class="col-md-6 mb-3">

                            <label class="ns-label">
                                Product Name
                            </label>

                            <input
                                type="text"
                                class="form-control ns-input"
                                readonly
                                value="<?php echo htmlspecialchars($prod_name); ?>"
                            >

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="ns-label">
                                Product Price
                            </label>

                            <input
                                type="text"
                                class="form-control ns-input"
                                readonly
                                value="₹ <?php echo number_format((float)$prod_price, 2); ?>"
                            >

                        </div>

                    </div>

                    <div class="form-group mt-3">

                        <label class="ns-label">
                            Quantity
                        </label>

                        <input
                            type="number"
                            name="prod_qty"
                            id="prod_qty"
                            class="form-control ns-input"
                            value="<?php echo htmlspecialchars($_POST['prod_qty'] ?? '1'); ?>"
                            min="1"
                            step="1"
                            required
                        >

                    </div>

                    <div class="product-summary">

                        <div class="product-summary-label">
                            Selected Product
                        </div>

                        <div class="product-summary-value">
                            <?php echo htmlspecialchars($prod_name); ?>
                        </div>

                        <div class="total-box d-flex justify-content-between align-items-center">

                            <span>
                                Price per item
                            </span>

                            <strong>
                                ₹ <?php echo number_format((float)$prod_price, 2); ?>
                            </strong>

                        </div>

                    </div>

                    <div class="text-right mt-4">

                        <button
                            type="submit"
                            name="make"
                            class="btn ns-btn"
                        >
                            <i class="fas fa-check-circle mr-1"></i>
                            Confirm Order
                        </button>

                    </div>

                </form>

            </div>

        </div>

        <?php require_once('partials/_footer.php'); ?>

    </div>

</div>

<?php require_once('partials/_scripts.php'); ?>

</body>
</html>
