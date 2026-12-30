<?php
session_start();
include('config/config.php');
include('config/checklogin.php');
check_login();

// Stats
$stmt = $mysqli->prepare("SELECT COUNT(*) FROM rpos_customers");
$stmt->execute();
$stmt->bind_result($customers);
$stmt->fetch();
$stmt->close();

$stmt = $mysqli->prepare("SELECT COUNT(*) FROM rpos_products");
$stmt->execute();
$stmt->bind_result($products);
$stmt->fetch();
$stmt->close();

$stmt = $mysqli->prepare("SELECT COUNT(*) FROM rpos_orders");
$stmt->execute();
$stmt->bind_result($orders);
$stmt->fetch();
$stmt->close();

$stmt = $mysqli->prepare("SELECT IFNULL(SUM(pay_amt),0) FROM rpos_payments");
$stmt->execute();
$stmt->bind_result($sales);
$stmt->fetch();
$stmt->close();

$current_month = date('Y-m');
$stmt = $mysqli->prepare("
  SELECT IFNULL(SUM(pay_amt),0)
  FROM rpos_payments
  WHERE DATE_FORMAT(created_at, '%Y-%m') = ?
");
$stmt->bind_param('s', $current_month);
$stmt->execute();
$stmt->bind_result($monthly_sales);
$stmt->fetch();
$stmt->close();

// Recent orders & payments
$stmt = $mysqli->prepare("SELECT * FROM rpos_orders ORDER BY created_at DESC LIMIT 7");
$stmt->execute();
$recent_orders = $stmt->get_result();
$stmt->close();

$stmt = $mysqli->prepare("SELECT * FROM rpos_payments ORDER BY created_at DESC LIMIT 7");
$stmt->execute();
$recent_payments = $stmt->get_result();
$stmt->close();

require_once('partials/_head.php');
require_once('partials/_analytics.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="css/dashboard.css">
  <style>
    :root {
      --bg-page: #f9f9f9;
      --card-bg: #ffffff;
      --text-primary: #2c3e50;
      --text-secondary: #7f8c8d;
      --accent: #3498db;
      --table-header-bg: #ecf0f1;
      --table-row-even: #f4f6f8;
    }
    body {
      background-color: var(--bg-page);
      color: var(--text-primary);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .header-dashboard {
  background: url("assets/img/admindash.jpeg") no-repeat center center;
  background-size: cover;
  position: relative;
  padding: 100px 0;
  color: #ffffff; /* ensures white text */
  text-align: center;
}

    .header-dashboard::before {
      content: "";
      position: absolute;
      top: 0; left: 0; right: 0; bottom: 0;
      background-color: rgba(44, 62, 80, 0.5);
      z-index: 0;
    }
    .header-content {
      position: relative;
      z-index: 1;
    }
    .stat-card {
      border: none;
      border-radius: 10px;
      background-color: var(--card-bg);
      box-shadow: 0 1px 5px rgba(0,0,0,0.1);
      transition: transform 0.2s;
      text-align: center;
    }
    .stat-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    .stat-card .card-body {
      padding: 30px 20px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
    }
    .stat-icon {
      font-size: 2.5rem;
      color: var(--accent);
      margin-bottom: 10px;
    }
    .stat-label {
      font-size: 0.9rem;
      font-weight: 600;
      text-transform: uppercase;
      color: var(--text-secondary);
    }
    .stat-value {
      font-size: 2rem;
      font-weight: 700;
      color: var(--accent);
    }
    .table thead th {
      background-color: var(--table-header-bg);
      color: var(--text-primary);
      border-bottom: none;
    }
    .table-striped tbody tr:nth-of-type(even) {
      background-color: var(--table-row-even);
    }
    .btn-primary {
      background-color: var(--accent);
      border-color: var(--accent);
    }
    .btn-primary:hover {
      background-color: #2b86c2;
      border-color: #2b86c2;
    }
  </style>
</head>
<body>
  <?php require_once('partials/_sidebar.php'); ?>
  <div class="main-content">
    <?php require_once('partials/_topnav.php'); ?>

    <!-- Header Section -->
    <div class="header-dashboard">
      <div class="container header-content text-center">
        <h1 class="display-4" style="color: white;">Dashboard</h1>

        <p class="lead">Overview of your restaurant operations</p>
        <div class="row mt-5 justify-content-center g-4">
          <!-- Customers -->
          <div class="col-lg-3 col-md-6 d-flex align-items-stretch">
            <a href="customes.php" class="text-decoration-none w-100">
              <div class="card stat-card h-100">
                <div class="card-body">
                  <div class="stat-icon"><i class="fas fa-user-friends"></i></div>
                  <div class="stat-label">Customers</div>
                  <div class="stat-value"><?php echo $customers; ?></div>
                </div>
              </div>
            </a>
          </div>

          <!-- Products -->
          <div class="col-lg-3 col-md-6 d-flex align-items-stretch">
            <a href="products.php" class="text-decoration-none w-100">
              <div class="card stat-card h-100">
                <div class="card-body">
                  <div class="stat-icon"><i class="fas fa-concierge-bell"></i></div>
                  <div class="stat-label">Products</div>
                  <div class="stat-value"><?php echo $products; ?></div>
                </div>
              </div>
            </a>
          </div>

          <!-- Orders -->
          <div class="col-lg-3 col-md-6 d-flex align-items-stretch">
            <a href="orders_reports.php" class="text-decoration-none w-100">
              <div class="card stat-card h-100">
                <div class="card-body">
                  <div class="stat-icon"><i class="fas fa-truck-loading"></i></div>
                  <div class="stat-label">Orders</div>
                  <div class="stat-value"><?php echo $orders; ?></div>
                </div>
              </div>
            </a>
          </div>

          <!-- Sales -->
          <div class="col-lg-3 col-md-6 d-flex align-items-stretch">
            <a href="payments_reports.php" class="text-decoration-none w-100">
              <div class="card stat-card h-100">
                <div class="card-body">
                  <div class="stat-icon"><i class="fas fa-coins"></i></div>
                  <div class="stat-label">Total Sales</div>
                  <div class="stat-value">₹<?php echo number_format($sales, 2); ?></div>
                  <div><small class="text-secondary">This Month: ₹<?php echo number_format($monthly_sales, 2); ?></small></div>
                </div>
              </div>
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- Recent Orders -->
    <div class="container-fluid mt-5">
      <div class="card mb-5 shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
          <span style="font-weight:600; color: var(--accent);">Recent Orders</span>
          <a href="orders_reports.php" class="btn btn-sm btn-primary">See All</a>
        </div>
        <div class="table-responsive">
          <table class="table table-striped table-hover mb-0">
            <thead>
              <tr>
                <th>Order Code</th>
                <th>Customer</th>
                <th>Product</th>
                <th>Unit Price</th>
                <th>Qty</th>
                <th>Total</th>
                <th>Status</th>
                <th>Date</th>
              </tr>
            </thead>
            <tbody>
              <?php while($ord = $recent_orders->fetch_object()): 
                $total_amt = $ord->prod_price * $ord->prod_qty;
              ?>
              <tr>
                <td><?php echo htmlspecialchars($ord->order_code); ?></td>
                <td><?php echo htmlspecialchars($ord->customer_name); ?></td>
                <td><?php echo htmlspecialchars($ord->prod_name); ?></td>
                <td>₹<?php echo number_format($ord->prod_price, 2); ?></td>
                <td><?php echo intval($ord->prod_qty); ?></td>
                <td>₹<?php echo number_format($total_amt, 2); ?></td>
                <td>
                  <?php 
                    if (empty($ord->order_status)) {
                      echo "<span class='badge bg-danger'>Not Paid</span>";
                    } else {
                      echo "<span class='badge bg-success'>" . htmlspecialchars($ord->order_status) . "</span>";
                    }
                  ?>
                </td>
                <td><?php echo date("d/M/Y h:i A", strtotime($ord->created_at)); ?></td>
              </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Recent Payments -->
      <div class="card mb-5 shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
          <span style="font-weight:600; color: var(--accent);">Recent Payments</span>
          <a href="payments_reports.php" class="btn btn-sm btn-primary">See All</a>
        </div>
        <div class="table-responsive">
          <table class="table table-striped table-hover mb-0">
            <thead>
              <tr>
                <th>Payment Code</th>
                <th>Amount</th>
                <th>Order Code</th>
                <th>Date</th>
              </tr>
            </thead>
            <tbody>
              <?php while($p = $recent_payments->fetch_object()): ?>
              <tr>
                <td><?php echo htmlspecialchars($p->pay_code); ?></td>
                <td>₹<?php echo number_format($p->pay_amt, 2); ?></td>
                <td><?php echo htmlspecialchars($p->order_code); ?></td>
                <td><?php echo date("d/M/Y h:i A", strtotime($p->created_at)); ?></td>
              </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <?php require_once('partials/_footer.php'); ?>
  </div>
  <?php require_once('partials/_scripts.php'); ?>
</body>
</html>
