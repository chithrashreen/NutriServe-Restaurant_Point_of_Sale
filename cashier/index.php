<?php
session_start();
include('config/config.php');
//login 
if (isset($_POST['login'])) {
  $staff_email = $_POST['staff_email'];
  $staff_password = sha1(md5($_POST['staff_password'])); //double encrypt to increase security
  $stmt = $mysqli->prepare("SELECT staff_email, staff_password, staff_id  FROM   rpos_staff WHERE (staff_email =? AND staff_password =?)"); //sql to log in user
  $stmt->bind_param('ss',  $staff_email, $staff_password); //bind fetched parameters
  $stmt->execute(); //execute bind 
  $stmt->bind_result($staff_email, $staff_password, $staff_id); //bind result
  $rs = $stmt->fetch();
  $_SESSION['staff_id'] = $staff_id;
  if ($rs) {
    //if its sucessfull
    header("location:dashboard.php");
  } else {
    $err = "Incorrect Authentication Credentials ";
  }
}
require_once('partials/_head.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cashier Login</title>

    <!-- Bootstrap & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        .login-body {
            min-height: 100vh;
            background: url('../assets/img/adminback.png') center center / cover no-repeat;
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
                            <img src="../assets/img/cashier1.jpg" class="d-block w-100 h-100 object-fit-cover" alt="Admin 1">
                        </div>
                        <div class="carousel-item h-100">
                            <img src="../assets/img/cashier2.jpg" class="d-block w-100 h-100 object-fit-cover" alt="Admin 2">
                        </div>
                        <div class="carousel-item h-100">
                            <img src="../assets/img/csh1.jpg" class="d-block w-100 h-100 object-fit-cover" alt="Admin 3">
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
                    <h2 class="fw-bold">Cashier Login</h2>
                </div>

                <?php if (isset($err)): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($err) ?></div>
                <?php endif; ?>

                <form method="post">
                    <div class="mb-3">
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                            <input type="email" name="staff_email" class="form-control" placeholder="Email" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input type="password" name="staff_password" class="form-control" placeholder="Password" required>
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
