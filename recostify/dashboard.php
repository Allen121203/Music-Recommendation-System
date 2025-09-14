<!-- dashboard.php -->
<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/session.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Recostify</title>
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body class="bg-light">

<div class="d-flex">
    <!-- Sidebar -->
    <div class="sidebar p-3 bg-dark text-white" style="min-height:100vh; width:250px;">
        <h3 class="mb-4">RECOSTIFY</h3>
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link text-white active" href="#" id="loadRecs">🎵 Recommended Songs</a></li>
            <li class="nav-item"><a class="nav-link text-white" href="#" id="loadLiked">❤️ Liked Songs</a></li>
            <li class="nav-item"><a class="nav-link text-white" href="#" id="loadPlaylists">📂 Recommended Playlists</a></li>
            <li class="nav-item"><a class="nav-link text-white" href="#" id="loadMine">📌 My Playlists</a></li>
            <li class="nav-item"><a class="nav-link text-white" href="logout.php" onclick="return confirm('Are you sure you want to logout?')">🚪 Logout</a></li>
        </ul>
    </div>

    <!-- Content -->
    <div class="flex-fill p-3">
        <!-- Page content (songs, playlists, etc.) -->
        <div id="contentWrapper" class="container-fluid">
            <div id="contentArea"></div>
        </div>
    </div>
</div>

<!-- Playlist Modal -->
<div class="modal fade" id="playlistModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content bg-dark text-white">
      <div class="modal-header">
        <h5 class="modal-title">Add to Playlist</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="userPlaylists">
        <!-- Playlists will load here -->
      </div>
    </div>
  </div>
</div>

<!-- Scripts -->
<script src="assets/js/dashboard.js"></script>
<script src="assets/js/like.js"></script>
<script src="assets/js/addToPlaylist.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
