<?php
session_start();
include('config/config.php');

// Admin login
if (isset($_POST['login'])) {
    $admin_email = $_POST['admin_email'];
    $admin_password = sha1(md5($_POST['admin_password']));
    $stmt = $mysqli->prepare("SELECT admin_email, admin_password, admin_id FROM rpos_admin WHERE admin_email = ? AND admin_password = ?");
    $stmt->bind_param('ss', $admin_email, $admin_password);
    $stmt->execute();
    $stmt->bind_result($db_email, $db_password, $admin_id);
    $rs = $stmt->fetch();
    $_SESSION['admin_id'] = $admin_id;
    if ($rs) {
        header("Location: dashboard.php");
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
    <title>Admin Login</title>

    <!-- Bootstrap & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        .login-body {
            min-height: 100vh;
            background: url('assets/img/adminback.png') center center / cover no-repeat;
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

        .btn-outline-dark {
            font-weight: 600;
        }

        .object-fit-cover {
            object-fit: cover;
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

        @media screen and (max-width: 576px) {
            .login-card {
                margin: 10px;
            }
        }
    </style>
</head>
<body class="login-body">

<div class="login-wrapper">
    <div class="login-card shadow-lg">
        <div class="row g-0">

            <!-- Left Carousel -->
            <div class="col-md-6 d-none d-md-block">
                <div id="loginCarousel" class="carousel slide h-100" data-bs-ride="carousel" data-bs-interval="3000">
                    <div class="carousel-inner h-100">
                        <div class="carousel-item active h-100">
                            <img src="assets/img/admin.jpg" class="d-block w-100 h-100 object-fit-cover" alt="Admin 1">
                        </div>
                        <div class="carousel-item h-100">
                            <img src="assets/img/admin1.jpg" class="d-block w-100 h-100 object-fit-cover" alt="Admin 2">
                        </div>
                        <div class="carousel-item h-100">
                            <img src="assets/img/admin2.jpg" class="d-block w-100 h-100 object-fit-cover" alt="Admin 3">
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#loginCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#loginCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    </button>
                </div>
            </div>

            <!-- Right Form -->
            <div class="col-md-6 p-5">
                <div class="text-center mb-4">
                    <h2 class="fw-bold">Admin Login</h2>
                </div>

                <?php if (isset($err)): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($err) ?></div>
                <?php endif; ?>

                <form method="post">
                    <div class="mb-3">
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                            <input type="email" name="admin_email" class="form-control" placeholder="Email" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input type="password" name="admin_password" class="form-control" placeholder="Password" required>
                        </div>
                    </div>

                    <div class="mb-3 text-end">
                        <a href="forgot_password.php">Forgot Password?</a>
                    </div>

                    <div class="d-grid mb-3">
                        <button type="submit" name="login" class="btn btn-primary">Log In</button>
                    </div>

                    <div class="text-center mb-3">or continue with</div>

                    <div class="login-icons mb-4">
                        <a href="#" class="btn btn-outline-danger"><i class="fab fa-google"></i> Google</a>
                        <a href="#" class="btn btn-outline-dark"><i class="fas fa-envelope"></i> Email</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>
