
<?php
session_start();

include('config/config.php');
include('config/checklogin.php');

check_login();

if (empty($_SESSION['customer_id'])) {
    header('Location: index.php');
    exit;
}

$customer_id = $_SESSION['customer_id'];

$success = '';
$err = '';

// =====================================
// UPDATE CUSTOMER PROFILE
// =====================================

if (isset($_POST['ChangeProfile'])) {

    $customer_name = trim($_POST['customer_name'] ?? '');
    $customer_phoneno = trim($_POST['customer_phoneno'] ?? '');
    $customer_email = trim($_POST['customer_email'] ?? '');

    if (
        $customer_name === '' ||
        $customer_phoneno === '' ||
        $customer_email === ''
    ) {
        $err = "Please fill in all profile fields.";

    } elseif (!filter_var($customer_email, FILTER_VALIDATE_EMAIL)) {
        $err = "Please enter a valid email address.";

    } else {

        $postStmt = $mysqli->prepare(
            "UPDATE rpos_customers
             SET customer_name = ?,
                 customer_phoneno = ?,
                 customer_email = ?
             WHERE customer_id = ?"
        );

        if ($postStmt) {

            $postStmt->bind_param(
                'ssss',
                $customer_name,
                $customer_phoneno,
                $customer_email,
                $customer_id
            );

            if ($postStmt->execute()) {
                $success = "Your profile has been updated successfully.";
            } else {
                $err = "Unable to update your profile. Please try again.";
            }

            $postStmt->close();

        } else {
            $err = "Something went wrong. Please try again later.";
        }
    }
}

// =====================================
// CHANGE CUSTOMER PASSWORD
// =====================================

if (isset($_POST['changePassword'])) {

    $old_password = $_POST['old_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (
        $old_password === '' ||
        $new_password === '' ||
        $confirm_password === ''
    ) {
        $err = "Please fill in all password fields.";

    } elseif (strlen($new_password) < 8) {
        $err = "New password must contain at least 8 characters.";

    } elseif ($new_password !== $confirm_password) {
        $err = "New password and confirmation password do not match.";

    } elseif ($old_password === $new_password) {
        $err = "New password must be different from the old password.";

    } else {

        // Retain the existing project's password hashing format.
        $old_password_hash = sha1(md5($old_password));
        $new_password_hash = sha1(md5($new_password));

        $checkStmt = $mysqli->prepare(
            "SELECT customer_password
             FROM rpos_customers
             WHERE customer_id = ?"
        );

        if ($checkStmt) {

            $checkStmt->bind_param('s', $customer_id);
            $checkStmt->execute();

            $checkStmt->bind_result($stored_password);
            $passwordFound = $checkStmt->fetch();

            $checkStmt->close();

            if (!$passwordFound || $old_password_hash !== $stored_password) {

                $err = "Your current password is incorrect.";

            } else {

                $updateStmt = $mysqli->prepare(
                    "UPDATE rpos_customers
                     SET customer_password = ?
                     WHERE customer_id = ?"
                );

                if ($updateStmt) {

                    $updateStmt->bind_param(
                        'ss',
                        $new_password_hash,
                        $customer_id
                    );

                    if ($updateStmt->execute()) {
                        $success = "Your password has been changed successfully.";
                    } else {
                        $err = "Unable to change your password. Please try again.";
                    }

                    $updateStmt->close();

                } else {
                    $err = "Something went wrong. Please try again later.";
                }
            }

        } else {
            $err = "Unable to verify your current password.";
        }
    }
}

// =====================================
// FETCH CUSTOMER DETAILS
// =====================================

$profileStmt = $mysqli->prepare(
    "SELECT customer_name, customer_email, customer_phoneno
     FROM rpos_customers
     WHERE customer_id = ?"
);

if (!$profileStmt) {
    die("Prepare failed: " . $mysqli->error);
}

$profileStmt->bind_param('s', $customer_id);

if (!$profileStmt->execute()) {
    die("Execute failed: " . $profileStmt->error);
}

$profileResult = $profileStmt->get_result();
$profileCustomer = $profileResult->fetch_object();

$profileStmt->close();

if (!$profileCustomer) {
    die("Customer profile not found.");
}

$customerInitial = strtoupper(
    substr(trim($profileCustomer->customer_name), 0, 1)
);

require_once('partials/_head.php');
require_once('partials/_analytics.php');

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
                --ns-border: #EDF0F3;
            }

            body {
                background: var(--ns-background);
                color: var(--ns-text);
            }

            .profile-wrapper {
                padding: 25px;
            }

            .profile-hero {
                background:
                    linear-gradient(
                        110deg,
                        rgba(42, 35, 27, .88),
                        rgba(42, 35, 27, .55)
                    ),
                    url("../assets/img/background.png")
                    center/cover no-repeat;

                border-radius: 16px;
                padding: 35px;
                margin-bottom: 28px;
            }

            .profile-hero h2 {
                color: #fff;
                font-size: 27px;
                font-weight: 700;
                margin-bottom: 8px;
            }

            .profile-hero p {
                color: rgba(255,255,255,.85);
                font-size: 14px;
                margin-bottom: 0;
            }

            .ns-alert {
                border: none;
                border-radius: 10px;
                padding: 14px 18px;
                font-size: 13px;
                margin-bottom: 20px;
            }

            .ns-alert-success {
                background: #EAF8F1;
                color: #218A60;
            }

            .ns-alert-danger {
                background: #FFF0EB;
                color: #D45B42;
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
                padding: 21px 24px;
                border-bottom: 1px solid var(--ns-border);
            }

            .ns-card-header h3 {
                font-size: 17px;
                font-weight: 700;
                color: #30343B;
                margin: 0;
            }

            .ns-card-header p {
                color: var(--ns-muted);
                font-size: 12px;
                margin: 5px 0 0;
            }

            .ns-card-body {
                padding: 25px;
            }

            .profile-summary {
                text-align: center;
                padding: 30px 20px;
            }

            .profile-avatar {
                width: 95px;
                height: 95px;
                margin: 0 auto 18px;
                border-radius: 50%;
                background: linear-gradient(
                    135deg,
                    #FF8A26,
                    #E66300
                );
                color: #fff;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 37px;
                font-weight: 700;
                box-shadow: 0 8px 20px rgba(255,111,0,.2);
            }

            .profile-summary h3 {
                color: #30343B;
                font-size: 20px;
                font-weight: 700;
                margin-bottom: 7px;
                word-break: break-word;
            }

            .profile-summary .profile-label {
                display: inline-block;
                background: var(--ns-orange-light);
                color: var(--ns-orange-dark);
                padding: 5px 12px;
                border-radius: 20px;
                font-size: 10px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: .6px;
                margin-bottom: 20px;
            }

            .profile-detail {
                display: flex;
                align-items: center;
                text-align: left;
                padding: 12px;
                background: #FAFAFA;
                border-radius: 9px;
                margin-top: 10px;
                font-size: 12px;
                color: #606873;
                word-break: break-word;
            }

            .profile-detail i {
                color: var(--ns-orange);
                width: 25px;
                font-size: 15px;
                flex-shrink: 0;
            }

            .ns-form-label {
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
                background: #fff;
                box-shadow: none !important;
            }

            .ns-input:focus {
                border-color: #FF9B50;
                box-shadow: 0 0 0 3px rgba(255,111,0,.08) !important;
            }

            .ns-input::placeholder {
                color: #B0B6BE;
            }

            .ns-btn {
                background: var(--ns-orange);
                color: #fff !important;
                border: none;
                border-radius: 8px;
                padding: 11px 20px;
                font-size: 12px;
                font-weight: 600;
                transition: all .2s ease;
            }

            .ns-btn:hover {
                background: var(--ns-orange-dark);
                color: #fff !important;
                transform: translateY(-1px);
            }

            .password-wrapper {
                position: relative;
            }

            .password-wrapper .ns-input {
                padding-right: 45px;
            }

            .toggle-password {
                position: absolute;
                right: 12px;
                top: 50%;
                transform: translateY(-50%);
                border: none;
                background: transparent;
                color: #9299A1;
                cursor: pointer;
                padding: 5px;
            }

            .toggle-password:hover {
                color: var(--ns-orange);
            }

            .form-section-title {
                color: #343A40;
                font-size: 13px;
                font-weight: 700;
                margin-bottom: 20px;
                padding-bottom: 12px;
                border-bottom: 1px solid #F0F1F3;
            }

            .password-help {
                font-size: 11px;
                color: var(--ns-muted);
                margin-top: 6px;
            }

            @media (max-width: 767.98px) {
                .profile-wrapper {
                    padding: 15px;
                }

                .profile-hero {
                    padding: 25px 20px;
                }

                .profile-hero h2 {
                    font-size: 22px;
                }

                .ns-card-body {
                    padding: 18px;
                }
            }
        </style>

        <!-- PROFILE CONTENT -->

        <div class="profile-wrapper">

            <!-- HEADER -->

            <div class="profile-hero">
                <h2>My Profile</h2>
                <p>
                    Manage your personal information and account security.
                </p>
            </div>

            <!-- ALERT MESSAGES -->

            <?php if ($success !== ''): ?>
                <div class="ns-alert ns-alert-success">
                    <i class="fas fa-check-circle mr-2"></i>
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <?php if ($err !== ''): ?>
                <div class="ns-alert ns-alert-danger">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    <?php echo htmlspecialchars($err); ?>
                </div>
            <?php endif; ?>

            <div class="row">

                <!-- PROFILE SUMMARY -->

                <div class="col-xl-4 col-lg-5">

                    <div class="ns-card">

                        <div class="profile-summary">

                            <div class="profile-avatar">
                                <?php echo htmlspecialchars($customerInitial); ?>
                            </div>

                            <h3>
                                <?php echo htmlspecialchars($profileCustomer->customer_name); ?>
                            </h3>

                            <span class="profile-label">
                                NutriServe Customer
                            </span>

                            <div class="profile-detail">
                                <i class="fas fa-envelope"></i>
                                <span>
                                    <?php echo htmlspecialchars($profileCustomer->customer_email); ?>
                                </span>
                            </div>

                            <div class="profile-detail">
                                <i class="fas fa-phone"></i>
                                <span>
                                    <?php echo htmlspecialchars($profileCustomer->customer_phoneno); ?>
                                </span>
                            </div>

                        </div>

                    </div>

                </div>

                <!-- ACCOUNT SETTINGS -->

                <div class="col-xl-8 col-lg-7">

                    <!-- PERSONAL INFORMATION -->

                    <div class="ns-card">

                        <div class="ns-card-header">

                            <h3>
                                <i class="fas fa-user-edit mr-2"
                                   style="color:#FF6F00;"></i>
                                Personal Information
                            </h3>

                            <p>
                                Update your name and contact information.
                            </p>

                        </div>

                        <div class="ns-card-body">

                            <form method="POST" action="">

                                <div class="form-section-title">
                                    ACCOUNT DETAILS
                                </div>

                                <div class="row">

                                    <div class="col-md-6">

                                        <div class="form-group">

                                            <label class="ns-form-label">
                                                Full Name
                                            </label>

                                            <input
                                                type="text"
                                                name="customer_name"
                                                class="form-control ns-input"
                                                value="<?php echo htmlspecialchars($profileCustomer->customer_name); ?>"
                                                placeholder="Enter your full name"
                                                maxlength="200"
                                                required
                                            >

                                        </div>

                                    </div>

                                    <div class="col-md-6">

                                        <div class="form-group">

                                            <label class="ns-form-label">
                                                Phone Number
                                            </label>

                                            <input
                                                type="tel"
                                                name="customer_phoneno"
                                                class="form-control ns-input"
                                                value="<?php echo htmlspecialchars($profileCustomer->customer_phoneno); ?>"
                                                placeholder="Enter your phone number"
                                                maxlength="30"
                                                required
                                            >

                                        </div>

                                    </div>

                                    <div class="col-12">

                                        <div class="form-group">

                                            <label class="ns-form-label">
                                                Email Address
                                            </label>

                                            <input
                                                type="email"
                                                name="customer_email"
                                                class="form-control ns-input"
                                                value="<?php echo htmlspecialchars($profileCustomer->customer_email); ?>"
                                                placeholder="Enter your email address"
                                                maxlength="200"
                                                required
                                            >

                                        </div>

                                    </div>

                                </div>

                                <div class="text-right">

                                    <button
                                        type="submit"
                                        name="ChangeProfile"
                                        class="btn ns-btn"
                                    >
                                        <i class="fas fa-save mr-1"></i>
                                        Save Changes
                                    </button>

                                </div>

                            </form>

                        </div>

                    </div>

                    <!-- CHANGE PASSWORD -->

                    <div class="ns-card">

                        <div class="ns-card-header">

                            <h3>
                                <i class="fas fa-lock mr-2"
                                   style="color:#FF6F00;"></i>
                                Change Password
                            </h3>

                            <p>
                                Update your password to keep your account secure.
                            </p>

                        </div>

                        <div class="ns-card-body">

                            <form method="POST" action="">

                                <div class="form-section-title">
                                    PASSWORD SETTINGS
                                </div>

                                <!-- CURRENT PASSWORD -->

                                <div class="form-group">

                                    <label class="ns-form-label">
                                        Current Password
                                    </label>

                                    <div class="password-wrapper">

                                        <input
                                            type="password"
                                            name="old_password"
                                            id="old_password"
                                            class="form-control ns-input"
                                            placeholder="Enter current password"
                                            required
                                        >

                                        <button
                                            type="button"
                                            class="toggle-password"
                                            data-target="old_password"
                                            aria-label="Show password"
                                        >
                                            <i class="fas fa-eye"></i>
                                        </button>

                                    </div>

                                </div>

                                <!-- NEW PASSWORD -->

                                <div class="form-group">

                                    <label class="ns-form-label">
                                        New Password
                                    </label>

                                    <div class="password-wrapper">

                                        <input
                                            type="password"
                                            name="new_password"
                                            id="new_password"
                                            class="form-control ns-input"
                                            placeholder="Enter new password"
                                            minlength="8"
                                            required
                                        >

                                        <button
                                            type="button"
                                            class="toggle-password"
                                            data-target="new_password"
                                            aria-label="Show password"
                                        >
                                            <i class="fas fa-eye"></i>
                                        </button>

                                    </div>

                                    <div class="password-help">
                                        Password must contain at least 8 characters.
                                    </div>

                                </div>

                                <!-- CONFIRM PASSWORD -->

                                <div class="form-group">

                                    <label class="ns-form-label">
                                        Confirm New Password
                                    </label>

                                    <div class="password-wrapper">

                                        <input
                                            type="password"
                                            name="confirm_password"
                                            id="confirm_password"
                                            class="form-control ns-input"
                                            placeholder="Confirm new password"
                                            minlength="8"
                                            required
                                        >

                                        <button
                                            type="button"
                                            class="toggle-password"
                                            data-target="confirm_password"
                                            aria-label="Show password"
                                        >
                                            <i class="fas fa-eye"></i>
                                        </button>

                                    </div>

                                </div>

                                <div class="text-right">

                                    <button
                                        type="submit"
                                        name="changePassword"
                                        class="btn ns-btn"
                                    >
                                        <i class="fas fa-key mr-1"></i>
                                        Update Password
                                    </button>

                                </div>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

            <?php require_once('partials/_footer.php'); ?>

        </div>

    </div>

    <?php require_once('partials/_scripts.php'); ?>

    <script>
        // SHOW / HIDE PASSWORD

        document.querySelectorAll('.toggle-password').forEach(function(button) {

            button.addEventListener('click', function() {

                const targetId = this.getAttribute('data-target');
                const passwordInput = document.getElementById(targetId);
                const icon = this.querySelector('i');

                if (passwordInput.type === 'password') {

                    passwordInput.type = 'text';

                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');

                    this.setAttribute('aria-label', 'Hide password');

                } else {

                    passwordInput.type = 'password';

                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');

                    this.setAttribute('aria-label', 'Show password');
                }

            });

        });
    </script>

</body>
</html>
