<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/session.php';
requireLogin();
if ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'superadmin') {
    header("Location: login.php"); 
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Recostify</title>
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
<div class="d-flex">
    <!-- Sidebar -->
    <div class="sidebar p-3 bg-dark text-white">
        <h3 class="text-white">ADMIN</h3>
        <ul class="nav flex-column mt-3">
            <li><a class="nav-link text-white active" href="#" id="tabSongs">🎵 Manage Songs</a></li>
            <li><a class="nav-link text-white" href="#" id="tabPlaylists">📂 Manage Playlists</a></li>
            <li><a class="nav-link text-white" href="logout.php" onclick="return confirm('Logout?')">🚪 Logout</a></li>
        </ul>
    </div>

    <!-- Content -->
    <div class="flex-fill p-3">
        <div id="contentArea" class="container-fluid">
            <h4>Welcome, <?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?></h4>
            <p>Select a tab to manage content.</p>
        </div>
    </div>
</div>

<!-- Modals -->
<div class="modal fade" id="adminModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content bg-dark text-white">
            <!-- Content will be loaded dynamically -->
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/admin.js"></script>

</body>
</html>
