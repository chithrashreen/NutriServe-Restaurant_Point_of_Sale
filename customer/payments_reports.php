
<?php
session_start();

include('config/config.php');
include('config/checklogin.php');

check_login();

$customer_id = $_SESSION['customer_id'];

// Fetch customer payment records
$stmt = $mysqli->prepare("
    SELECT *
    FROM rpos_payments
    WHERE customer_id = ?
    ORDER BY created_at DESC
");

$stmt->bind_param('s', $customer_id);
$stmt->execute();

$res = $stmt->get_result();

$payments = [];
$total_paid = 0;

while ($payment = $res->fetch_object()) {
    $payments[] = $payment;
    $total_paid += (float)$payment->pay_amt;
}

$total_payments = count($payments);

$stmt->close();

require_once('partials/_head.php');
?>

<style>
    :root {
        --nutri-orange: #FF6F00;
        --nutri-orange-light: #FFF3E8;
        --nutri-dark: #343A40;
    }

    .reports-header {
        background: linear-gradient(120deg, #FF6F00, #FFA040);
        padding: 28px;
        border-radius: 15px;
        color: #fff;
        margin-bottom: 25px;
    }

    .reports-header h2 {
        color: #fff;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .reports-header p {
        margin: 0;
        color: #fff;
        opacity: .9;
    }

    .summary-card {
        background: #fff;
        border: none;
        border-radius: 14px;
        box-shadow: 0 5px 20px rgba(0,0,0,.05);
        padding: 22px;
        height: 100%;
    }

    .summary-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: var(--nutri-orange-light);
        color: var(--nutri-orange);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        margin-bottom: 15px;
    }

    .summary-card h6 {
        color: #777;
        font-size: 13px;
        margin-bottom: 8px;
    }

    .summary-card h3 {
        color: var(--nutri-dark);
        font-weight: 700;
        margin: 0;
    }

    .report-card {
        border: none;
        border-radius: 14px;
        box-shadow: 0 5px 20px rgba(0,0,0,.05);
        overflow: hidden;
    }

    .report-card .card-header {
        background: #fff;
        padding: 20px;
        border-bottom: 1px solid #eee;
    }

    .report-card .card-header h3 {
        font-weight: 700;
        color: var(--nutri-dark);
        margin: 0;
    }

    .payment-table th {
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .5px;
        color: #777;
        border-top: none;
        white-space: nowrap;
    }

    .payment-table td {
        vertical-align: middle;
        color: #444;
    }

    .payment-code {
        color: var(--nutri-orange);
        font-weight: 700;
    }

    .payment-amount {
        font-weight: 700;
        color: #218838;
        white-space: nowrap;
    }

    .payment-badge {
        background: #EAF7EF;
        color: #218838;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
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
        color: var(--nutri-dark);
    }

    .empty-state p {
        color: #777;
    }

    .btn-nutri {
        background: var(--nutri-orange);
        color: #fff;
        border-radius: 8px;
        padding: 10px 18px;
        font-weight: 600;
    }

    .btn-nutri:hover {
        background: #E65F00;
        color: #fff;
    }
</style>

<body>

<?php require_once('partials/_sidebar.php'); ?>

<div class="main-content">

    <?php require_once('partials/_topnav.php'); ?>

    <div class="container-fluid pt-4">

        <!-- Page Header -->
        <div class="reports-header">
            <h2>
                <i class="fas fa-file-invoice-dollar mr-2"></i>
                Payment Reports
            </h2>
            <p>View and track your completed payments.</p>
        </div>

        <!-- Summary Cards -->
        <div class="row mb-4">

            <div class="col-xl-6 col-md-6 mb-3">
                <div class="summary-card">
                    <div class="summary-icon">
                        <i class="fas fa-wallet"></i>
                    </div>

                    <h6>Total Amount Paid</h6>

                    <h3>
                        ₹ <?php echo number_format($total_paid, 2); ?>
                    </h3>
                </div>
            </div>

            <div class="col-xl-6 col-md-6 mb-3">
                <div class="summary-card">
                    <div class="summary-icon">
                        <i class="fas fa-receipt"></i>
                    </div>

                    <h6>Total Payments</h6>

                    <h3>
                        <?php echo $total_payments; ?>
                    </h3>
                </div>
            </div>

        </div>

        <!-- Payment Records -->
        <div class="card report-card mb-4">

            <div class="card-header">
                <h3>
                    <i class="fas fa-history mr-2"
                       style="color:#FF6F00;"></i>
                    Payment History
                </h3>
            </div>

            <?php if ($total_payments > 0): ?>

                <div class="table-responsive">
                    <table class="table payment-table table-hover mb-0">

                        <thead class="thead-light">
                            <tr>
                                <th>Payment Code</th>
                                <th>Payment Method</th>
                                <th>Order Code</th>
                                <th>Amount Paid</th>
                                <th>Date Paid</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($payments as $payment): ?>

                                <tr>

                                    <td>
                                        <span class="payment-code">
                                            <?php
                                            echo htmlspecialchars(
                                                $payment->pay_code ?: $payment->pay_id,
                                                ENT_QUOTES,
                                                'UTF-8'
                                            );
                                            ?>
                                        </span>
                                    </td>

                                    <td>
                                        <i class="fas fa-credit-card mr-1 text-muted"></i>

                                        <?php
                                        echo htmlspecialchars(
                                            $payment->pay_method,
                                            ENT_QUOTES,
                                            'UTF-8'
                                        );
                                        ?>
                                    </td>

                                    <td>
                                        <?php
                                        echo htmlspecialchars(
                                            $payment->order_code,
                                            ENT_QUOTES,
                                            'UTF-8'
                                        );
                                        ?>
                                    </td>

                                    <td class="payment-amount">
                                        ₹ <?php
                                        echo number_format(
                                            (float)$payment->pay_amt,
                                            2
                                        );
                                        ?>
                                    </td>

                                    <td>
                                        <?php
                                        echo $payment->created_at
                                            ? date(
                                                'd M Y, g:i A',
                                                strtotime($payment->created_at)
                                            )
                                            : '-';
                                        ?>
                                    </td>

                                    <td>
                                        <span class="payment-badge">
                                            <i class="fas fa-check-circle mr-1"></i>
                                            Paid
                                        </span>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>
                </div>

            <?php else: ?>

                <div class="empty-state">

                    <i class="fas fa-file-invoice"></i>

                    <h4>No Payment Records Yet</h4>

                    <p>
                        Your completed payments will appear here.
                    </p>

                    <a href="payments.php" class="btn btn-nutri">
                        <i class="fas fa-wallet mr-1"></i>
                        View Pending Payments
                    </a>

                </div>

            <?php endif; ?>

        </div>

        <?php require_once('partials/_footer.php'); ?>

    </div>
</div>

<?php require_once('partials/_scripts.php'); ?>

</body>
</html>
