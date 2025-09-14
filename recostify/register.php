<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/session.php';
require_once 'classes/User.php';

$error=''; $success='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    if ($_POST['password'] !== $_POST['confirm']) {
        $error = "Passwords do not match.";
    } else {
        $u = new User($db);
        if ($u->register($_POST['name'], $_POST['email'], $_POST['password'])) {
            $success = "Registration successful! <a href='login.php'>Login</a>";
        } else {
            $error = "Registration failed (email may already exist).";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register - Recostify</title>
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center" style="height:100vh;">
    <div class="card p-4" style="min-width:350px;">
        <h2 class="text-center">Register</h2>
        <?php if($error): ?><div class="alert alert-danger"><?=$error?></div><?php endif; ?>
        <?php if($success): ?><div class="alert alert-success"><?=$success?></div><?php endif; ?>
        <form method="POST">
            <input type="text" name="name" class="form-control mb-2" placeholder="Name" required>
            <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
            <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
            <input type="password" name="confirm" class="form-control mb-2" placeholder="Confirm Password" required>
            <button class="btn btn-primary w-100">Register</button>
            <div class="text-center mt-2"><a href="login.php">Already have an account?</a></div>
        </form>
    </div>
</body>
</html>
