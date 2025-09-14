<?php
// File: includes/functions.php

// Sanitize input
function clean($str) {
    return htmlspecialchars(trim($str), ENT_QUOTES, 'UTF-8');
}

// Handle file upload for album photo
function uploadPhoto($file) {
    if (!empty($file['name'])) {
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $newName = uniqid() . "." . $ext;
        $target = UPLOAD_DIR . $newName;
        if (move_uploaded_file($file['tmp_name'], $target)) {
            return $newName;
        }
    }
    return 'default1.jpg';
}
