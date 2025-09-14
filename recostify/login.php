<!-- login.php -->
<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/session.php';
require_once 'classes/User.php';

//this code runs when the user logs in
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = new User($db); //This creates a new object $user of a class User.
    if ($user->login($_POST['email'], $_POST['password'])) { //gets the email and password
        if ($_SESSION['role'] === 'admin') header('Location: admin.php');
        elseif ($_SESSION['role'] === 'superadmin') header('Location: superadmin.php');
        else header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Invalid email or password.';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Recostify</title>
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center" style="height:100vh;">
    <div class="card p-4" style="min-width:350px;">
        <h2 class="text-center">Login</h2>
        <?php if($error): ?><div class="alert alert-danger"><?=$error?></div><?php endif; ?>
        <form method="POST">
            <div class="mb-3">
                <input type="email" name="email" class="form-control" placeholder="Email" required>
            </div>
            <div class="mb-3">
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
            <button class="btn btn-primary w-100">Login</button>
            <div class="text-center mt-2">
                <a href="register.php">Create Account</a> | 
                <a href="change_password.php">Change Password</a>
            </div>
        </form>
    </div>
</body>
</html>
