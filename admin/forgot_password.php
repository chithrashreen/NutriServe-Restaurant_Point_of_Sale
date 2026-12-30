<?php
session_start();
include('config/config.php');

if (isset($_POST['reset'])) {
  $email = $_POST['email'];
  // You would ideally check if email exists, then send reset link
  // For demo, just show message
  $msg = "If this email is registered, a password reset link has been sent.";
}

require_once('partials/_head.php');
?>

<body class="login-body">
  <div class="login-wrapper">
    <div class="card p-4 shadow-lg">
      <h3 class="text-center mb-4">Forgot Password</h3>
      <?php if (isset($msg)): ?>
        <div class="alert alert-info">
          <?= htmlspecialchars($msg) ?>
        </div>
      <?php endif; ?>
      <form method="post">
        <div class="mb-3">
          <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
        </div>
        <div class="d-grid">
          <button type="submit" name="reset" class="btn btn-warning">Reset Password</button>
        </div>
        <div class="mt-3 text-center">
          <a href="index.php">Back to Login</a>
        </div>
      </form>
    </div>
  </div>
  <?php
 // require_once('partials/_footer.php');
  //require_once('partials/_scripts.php');
  ?>
</body>
</html>

<style>
/* reuse same styles as login page */
.login-body {
  min-height: 100vh;
  background: url('assets/img/login-background.jpg') center center / cover no-repeat;
  display: flex;
  align-items: center;
  justify-content: center;
}
</style>
