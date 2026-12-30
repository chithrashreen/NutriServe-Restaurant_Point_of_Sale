<?php
session_start();
include('config/config.php');

// Login logic
if (isset($_POST['login'])) {
    $customer_email = $_POST['customer_email'];
    $customer_password = sha1(md5($_POST['customer_password']));
    $stmt = $mysqli->prepare("SELECT customer_email, customer_password, customer_id FROM rpos_customers WHERE customer_email = ? AND customer_password = ?");
    $stmt->bind_param('ss', $customer_email, $customer_password);
    $stmt->execute();
    $stmt->bind_result($db_email, $db_password, $customer_id);
    $rs = $stmt->fetch();
    $_SESSION['customer_id'] = $customer_id;
    if ($rs) {
        header("Location: home.php");
        exit;
    } else {
        $err = "Incorrect Authentication Credentials";
    }
}

require_once('partials/_head.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer Login</title>

    <!-- External Links -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        .login-body {
            min-height: 100vh;
            background-color: #0c0b0bff;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-wrapper {
            width: 90%;
            max-width: 900px;
            margin: auto;
        }

        .login-card {
            background: rgba(255,255,255,0.95);
            border: none;
            overflow: hidden;
        }

        .input-group-text {
            background-color: #f0f0f0;
        }

        .btn-primary {
            background-color: #0069d9;
            border: none;
        }

        .btn-primary:hover {
            background-color: #0056b3;
        }

        .btn-success {
            background-color: #28a745;
            border: none;
        }

        .btn-success:hover {
            background-color: #218838;
        }

        .btn-outline-dark {
            font-weight: 600;
        }

        .object-fit-cover {
            object-fit: cover;
        }

        @media screen and (max-width: 576px) {
            .login-card {
                margin: 10px;
            }
        }

        .carousel-control-prev-icon,
        .carousel-control-next-icon {
            background-color: rgba(0, 0, 0, 0.5);
            border-radius: 50%;
        }

        .login-icons {
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        .login-icons a {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 15px;
            font-size: 15px;
        }
    </style>
</head>
<body class="login-body">

<div class="login-wrapper">
    <div class="login-card shadow-lg">
        <div class="row g-0">

            <!-- Carousel Side -->
            <div class="col-md-6 d-none d-md-block">
                <div id="customerLoginCarousel" class="carousel slide h-100" data-bs-ride="carousel" data-bs-interval="3000">
                    <div class="carousel-inner h-100">
                        <div class="carousel-item active h-100">
                            <img src="assets/img/c1.jpg" class="d-block w-100 h-100 object-fit-cover" alt="Image 1">
                        </div>
                        <div class="carousel-item h-100">
                            <img src="assets/img/c2.jpg" class="d-block w-100 h-100 object-fit-cover" alt="Image 2">
                        </div>
                        <div class="carousel-item h-100">
                            <img src="assets/img/c3.jpg" class="d-block w-100 h-100 object-fit-cover" alt="Image 3">
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#customerLoginCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#customerLoginCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    </button>
                </div>
            </div>

            <!-- Form Side -->
            <div class="col-md-6 p-5">
                <div class="text-center mb-4">
                    <h2 class="fw-bold">Customer Login</h2>
                </div>

                <?php if (isset($err)): ?>
                    <div class="alert alert-danger">
                        <?= htmlspecialchars($err) ?>
                    </div>
                <?php endif; ?>

                <form method="post">
                    <div class="mb-3">
                        <div class="input-group input-group-alternative">
                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                            <input type="email" name="customer_email" class="form-control" placeholder="Email" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="input-group input-group-alternative">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input type="password" name="customer_password" class="form-control" placeholder="Password" required>
                        </div>
                    </div>

                    <div class="mb-3 text-end">
                        <a href="forgot_password.php">Forgot Password?</a>
                    </div>

                    <div class="d-grid mb-3">
                        <button type="submit" name="login" class="btn btn-primary">Log In</button>
                    </div>

                    <div class="text-center my-3">
                        <small class="text-muted">Or continue with</small>
                    </div>

                    <div class="login-icons mb-4">
                        <a href="#" class="btn btn-outline-danger"><i class="fab fa-google"></i> Google</a>
                        <a href="#" class="btn btn-outline-dark"><i class="fas fa-envelope"></i> Email</a>
                    </div>

                    <div class="text-center mb-2">Don't have an account?</div>

                    <div class="d-grid">
                        <a href="create_account.php" class="btn btn-success">Create Account</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>
