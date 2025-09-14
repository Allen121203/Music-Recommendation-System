<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/session.php';

$success = ''; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['password'] !== $_POST['confirm']) {
        $error = "Passwords do not match!";
    } else {
        $stmt = $db->prepare("UPDATE users SET password=? WHERE email=?");
        $res = $stmt->execute([hash('sha256', $_POST['password']), $_POST['email']]);
        if ($res && $stmt->rowCount()) {
            $success = "Password updated successfully! <a href='login.php'>Login</a>";
        } else {
            $error = "No account found with that email.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Change Password - Recostify</title>
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center" style="height:100vh;">
    <div class="card p-4" style="min-width:350px;">
        <h2 class="text-center">Change Password</h2>
        <?php if($error): ?><div class="alert alert-danger"><?=$error?></div><?php endif; ?>
        <?php if($success): ?><div class="alert alert-success"><?=$success?></div><?php endif; ?>
        <form method="POST">
            <input type="email" name="email" class="form-control mb-2" placeholder="Your Email" required>
            <input type="password" name="password" class="form-control mb-2" placeholder="New Password" required>
            <input type="password" name="confirm" class="form-control mb-2" placeholder="Confirm Password" required>
            <button class="btn btn-primary w-100">Update Password</button>
            <div class="text-center mt-2"><a href="login.php">Back to Login</a></div>
        </form>
    </div>
</body>
</html>
