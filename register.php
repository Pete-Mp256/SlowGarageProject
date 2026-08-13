<?php
require_once 'includes/db_connect.php';
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$errors = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $phone     = trim($_POST['phone'] ?? '');
    $password  = $_POST['password'] ?? '';
    $confirm   = $_POST['confirm_password'] ?? '';

    // ---- Server-side validation (backup to JS validation) ----
    if ($full_name === '') $errors[] = "Full name is required.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "A valid email is required.";
    if (!preg_match('/^[0-9+ ]{7,15}$/', $phone)) $errors[] = "A valid phone number is required.";
    if (strlen($password) < 6) $errors[] = "Password must be at least 6 characters.";
    if ($password !== $confirm) $errors[] = "Passwords do not match.";

    if (empty($errors)) {
        // check for duplicate email
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $errors[] = "An account with that email already exists.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $insert = $conn->prepare("INSERT INTO users (full_name, email, phone, password) VALUES (?, ?, ?, ?)");
            $insert->bind_param("ssss", $full_name, $email, $phone, $hashed);

            if ($insert->execute()) {
                $success = "Account created successfully. You can now log in.";
            } else {
                $errors[] = "Something went wrong. Please try again.";
            }
            $insert->close();
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Create Account — TORQUE Garage</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="auth-wrap">

    <aside class="auth-brand">
        <div class="auth-brand-top">
            <div class="logo">TOR<span>QUE</span></div>
        </div>
        <div class="auth-brand-mid">
            <h1>Book your bay.<br>Track your service.</h1>
            <p>Create an account to schedule appointments, track the status of your vehicle, and keep a full service history in one place.</p>
        </div>
        <div class="auth-brand-bottom">
            <div class="auth-stat"><span class="num">12+</span><span class="label">Service Types</span></div>
            <div class="auth-stat"><span class="num">24/7</span><span class="label">Online Booking</span></div>
            <div class="auth-stat"><span class="num">4.8★</span><span class="label">Customer Rating</span></div>
        </div>
    </aside>

    <section class="auth-form-side">
        <div class="auth-card">
            <p class="eyebrow">New Customer</p>
            <h2>Create your account</h2>
            <p class="sub">Fill in your details to register with the garage.</p>

            <?php if ($success): ?>
                <div class="alert alert-success">✓ <?= htmlspecialchars($success) ?> <a href="login.php" style="margin-left:auto;font-weight:600;">Log in →</a></div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">⚠ <?= htmlspecialchars(implode(" ", $errors)) ?></div>
            <?php endif; ?>

            <form id="registerForm" action="register.php" method="POST" novalidate>
                <div class="field" id="field-full_name">
                    <label for="full_name">Full Name</label>
                    <input type="text" id="full_name" name="full_name" placeholder="e.g. Petero Kariuki" value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>">
                    <span class="error-msg"></span>
                </div>

                <div class="field" id="field-email">
                    <label for="email">Email Address</label>
                    <input type="text" id="email" name="email" placeholder="you@example.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                    <span class="error-msg"></span>
                </div>

                <div class="field" id="field-phone">
                    <label for="phone">Phone Number</label>
                    <input type="text" id="phone" name="phone" placeholder="07XXXXXXXX" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                    <span class="error-msg"></span>
                </div>

                <div class="field password-wrap" id="field-password">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="At least 6 characters">
                    <button type="button" class="password-toggle" data-target="password">Show</button>
                    <div class="strength-meter"><span></span><span></span><span></span><span></span></div>
                    <span class="error-msg"></span>
                </div>

                <div class="field password-wrap" id="field-confirm_password">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter password">
                    <button type="button" class="password-toggle" data-target="confirm_password">Show</button>
                    <span class="error-msg"></span>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Create Account</button>
            </form>

            <p class="auth-switch">Already have an account? <a href="login.php">Log in</a></p>
        </div>
    </section>
</div>

<div id="toast"></div>
<script src="js/script.js"></script>
</body>
</html>
