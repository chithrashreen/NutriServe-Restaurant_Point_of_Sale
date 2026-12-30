<?php

$customer_id = $_SESSION['customer_id'];

// Fetch customer details securely
$stmt = $mysqli->prepare(
    "SELECT * FROM rpos_customers WHERE customer_id = ?"
);

$stmt->bind_param('s', $customer_id);
$stmt->execute();

$res = $stmt->get_result();
$customer = $res->fetch_object();

$stmt->close();

// Identify current page
$currentPage = basename($_SERVER['PHP_SELF']);

?>

<style>

/* =====================================
   NUTRISERVE CUSTOMER SIDEBAR
===================================== */

#sidenav-main {
    background: #ffffff;
    border-right: 1px solid #f0f0f0;
    box-shadow: 3px 0 15px rgba(0, 0, 0, 0.035);
}

/* Logo */

#sidenav-main .navbar-brand {
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 12px 5px 20px;
    margin-bottom: 15px;
}

#sidenav-main .navbar-brand-img {
    width: 220px;
    max-width: 100%;
    height: auto;
    max-height: none;
    object-fit: contain;
}

/* Navigation links */

#sidenav-main .navbar-nav .nav-link {
    display: flex;
    align-items: center;
    padding: 12px 16px;
    margin: 4px 12px;
    border-radius: 9px;
    color: #686868;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.2s ease;
}

/* Navigation icons */

#sidenav-main .navbar-nav .nav-link i {
    width: 25px;
    margin-right: 10px;
    font-size: 16px;
    color: #929292;
    transition: all 0.2s ease;
}

/* Hover */

#sidenav-main .navbar-nav .nav-link:hover {
    background-color: #fff3e9;
    color: #f36b00;
    transform: translateX(3px);
}

#sidenav-main .navbar-nav .nav-link:hover i {
    color: #f36b00 !important;
}

/* Active menu */

#sidenav-main .navbar-nav .nav-link.active {
    background-color: #fff0e4;
    color: #e86600;
    font-weight: 700;
    border-left: 3px solid #ff6f00;
}

#sidenav-main .navbar-nav .nav-link.active i {
    color: #ff6f00 !important;
}

/* Section headings */

#sidenav-main .navbar-heading {
    padding: 0 16px;
    margin: 18px 12px 10px;
    color: #a0a0a0 !important;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
}

/* Divider */

#sidenav-main hr {
    margin: 18px 24px;
    border-color: #eeeeee;
}

/* Logout */

#sidenav-main .logout-link {
    color: #e05252 !important;
}

#sidenav-main .logout-link i {
    color: #e05252 !important;
}

#sidenav-main .logout-link:hover {
    background-color: #fff0f0 !important;
    color: #d63031 !important;
}

/* Mobile logo */

#sidenav-main .collapse-brand img {
    width: 175px;
    max-width: 100%;
    height: auto;
}

/* Mobile navigation */

@media (max-width: 767.98px) {

    #sidenav-main .navbar-brand-img {
        width: 180px;
    }

    #sidenav-main .navbar-nav .nav-link {
        margin-left: 8px;
        margin-right: 8px;
    }

}

</style>

<nav
    class="navbar navbar-vertical fixed-left navbar-expand-md navbar-light bg-white"
    id="sidenav-main"
>

    <div class="container-fluid">

        <!-- Mobile Toggler -->

        <button
            class="navbar-toggler"
            type="button"
            data-toggle="collapse"
            data-target="#sidenav-collapse-main"
            aria-controls="sidenav-main"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Brand Logo -->

        <a class="navbar-brand pt-0" href="home.php">

            <img
                src="../admin/assets/img/brand/nutriserve-logo.png"
                class="navbar-brand-img"
                alt="NutriServe"
            >

        </a>

        <!-- Mobile User Menu -->

        <ul class="nav align-items-center d-md-none">

            <li class="nav-item dropdown">

                <a
                    class="nav-link"
                    href="#"
                    role="button"
                    data-toggle="dropdown"
                    aria-haspopup="true"
                    aria-expanded="false"
                >

                    <div class="media align-items-center">

                        <span class="avatar avatar-sm rounded-circle">

                            <img
                                alt="NutriServe"
                                src="../admin/assets/img/brand/nutriserve-logo.png"
                            >

                        </span>

                    </div>

                </a>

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

        <!-- Sidebar Navigation -->

        <div class="collapse navbar-collapse" id="sidenav-collapse-main">

            <!-- Mobile Collapse Header -->

            <div class="navbar-collapse-header d-md-none">

                <div class="row">

                    <div class="col-6 collapse-brand">

                        <a href="home.php">

                            <img
                                src="../admin/assets/img/brand/nutriserve-logo.png"
                                alt="NutriServe"
                            >

                        </a>

                    </div>

                    <div class="col-6 collapse-close">

                        <button
                            type="button"
                            class="navbar-toggler"
                            data-toggle="collapse"
                            data-target="#sidenav-collapse-main"
                            aria-controls="sidenav-main"
                            aria-expanded="false"
                            aria-label="Toggle sidenav"
                        >

                            <span></span>
                            <span></span>

                        </button>

                    </div>

                </div>

            </div>

            <!-- Main Navigation -->

            <ul class="navbar-nav">

                <li class="nav-item">

                    <a
                        class="nav-link <?php echo $currentPage === 'home.php' ? 'active' : ''; ?>"
                        href="home.php"
                    >

                        <i class="ni ni-shop"></i>
                        Home

                    </a>

                </li>

                <li class="nav-item">

                    <a
                        class="nav-link <?php echo $currentPage === 'dashboard.php' ? 'active' : ''; ?>"
                        href="dashboard.php"
                    >

                        <i class="ni ni-tv-2"></i>
                        Dashboard

                    </a>

                </li>

                <li class="nav-item">

                    <a
                        class="nav-link <?php echo $currentPage === 'change_profile.php' ? 'active' : ''; ?>"
                        href="change_profile.php"
                    >

                        <i class="fas fa-user"></i>
                        My Profile

                    </a>

                </li>

                <li class="nav-item">

                    <a
                        class="nav-link <?php echo $currentPage === 'orders.php' ? 'active' : ''; ?>"
                        href="orders.php"
                    >

                        <i class="ni ni-cart"></i>
                        Make Order

                    </a>

                </li>

                <li class="nav-item">

                    <a
                        class="nav-link <?php echo $currentPage === 'diet_plan.php' ? 'active' : ''; ?>"
                        href="diet_plan.php"
                    >

                        <i class="fas fa-utensils"></i>
                        Diet Plan

                    </a>

                </li>

                <li class="nav-item">

                    <a
                        class="nav-link <?php echo $currentPage === 'payments.php' ? 'active' : ''; ?>"
                        href="payments.php"
                    >

                        <i class="ni ni-credit-card"></i>
                        Payments

                    </a>

                </li>

            </ul>

            <!-- Reporting Section -->

            <hr>

            <h6 class="navbar-heading">
                Reporting
            </h6>

            <ul class="navbar-nav mb-md-3">

                <li class="nav-item">

                    <a
                        class="nav-link <?php echo $currentPage === 'orders_reports.php' ? 'active' : ''; ?>"
                        href="orders_reports.php"
                    >

                        <i class="fas fa-shopping-basket"></i>
                        My Orders

                    </a>

                </li>

                <li class="nav-item">

                    <a
                        class="nav-link <?php echo $currentPage === 'payments_reports.php' ? 'active' : ''; ?>"
                        href="payments_reports.php"
                    >

                        <i class="fas fa-file-invoice-dollar"></i>
                        My Payments

                    </a>

                </li>

            </ul>

            <!-- Logout Section -->

            <hr>

            <ul class="navbar-nav mb-md-3">

                <li class="nav-item">

                    <a
                        class="nav-link logout-link"
                        href="logout.php"
                    >

                        <i class="fas fa-sign-out-alt"></i>
                        Log Out

                    </a>

                </li>

            </ul>

        </div>

    </div>

</nav>