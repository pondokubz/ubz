<?php
session_start();
require_once 'config/database.php';

// Cek apakah user adalah admin
if (isset($_SESSION['user_id']) && $_SESSION['user_type'] === 'admin') {
    $user_id = $_SESSION['user_id'];

    // Catat logout (opsional)
    $query = "INSERT INTO log_usage (user_id, user_type, computer_id, login_time, logout_time, status)
              VALUES (?, 'admin', 'Admin Panel', NOW(), NOW(), 'Logout')";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->close();
}

// Hapus session
session_unset();
session_destroy();

// Redirect ke halaman login
header("Location: login.php");
exit();
?>