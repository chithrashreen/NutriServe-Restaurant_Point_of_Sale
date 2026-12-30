
<?php
$customer_id = $_SESSION['customer_id'] ?? '';

$stmt = $mysqli->prepare("
    SELECT customer_name
    FROM rpos_customers
    WHERE customer_id = ?
");

$stmt->bind_param('s', $customer_id);
$stmt->execute();

$res = $stmt->get_result();
$customer = $res->fetch_object();

$stmt->close();
?>

<?php if ($customer): ?>

<nav class="navbar navbar-top navbar-expand-md navbar-dark" id="navbar-main">

    <div class="container-fluid">

        <!-- Customer Dashboard -->
        <a class="h4 mb-0 text-white text-uppercase d-none d-lg-inline-block"
           href="dashboard.php">

            <?php echo htmlspecialchars($customer->customer_name, ENT_QUOTES, 'UTF-8'); ?>
            Dashboard

        </a>

        <!-- User Profile Dropdown -->
        <ul class="navbar-nav align-items-center d-none d-md-flex">

            <li class="nav-item dropdown">

                <a class="nav-link pr-0"
                   href="#"
                   role="button"
                   data-toggle="dropdown"
                   aria-haspopup="true"
                   aria-expanded="false">

                    <div class="media align-items-center">

                        <span class="avatar avatar-sm rounded-circle">

                            <img
                                alt="Profile"
                                src="../admin/assets/img/theme/user-a-min.png"
                            >

                        </span>

                        <div class="media-body ml-2 d-none d-lg-block">

                            <span class="mb-0 text-sm font-weight-bold">

                                <?php echo htmlspecialchars($customer->customer_name, ENT_QUOTES, 'UTF-8'); ?>

                            </span>

                        </div>

                    </div>

                </a>

                <!-- Dropdown Menu -->
                <div class="dropdown-menu dropdown-menu-arrow dropdown-menu-right">

                    <div class="dropdown-header noti-title">

                        <h6 class="text-overflow m-0">
                            Welcome!
                        </h6>

                    </div>

                    <a href="change_profile.php" class="dropdown-item">

                        <i class="ni ni-single-02"></i>

                        <span>My Profile</span>

                    </a>

                    <div class="dropdown-divider"></div>

                    <a href="logout.php" class="dropdown-item">

                        <i class="ni ni-user-run"></i>

                        <span>Logout</span>

                    </a>

                </div>

            </li>

        </ul>

    </div>

</nav>

<?php endif; ?>
