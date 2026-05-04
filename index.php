<?php
session_start();
require_once 'config/database.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_type'])) {
    header("Location: login.php");
    exit();
}

// Redirect berdasarkan user_type
$user_type = $_SESSION['user_type'];
if ($user_type === 'admin') {
    header("Location: admin/dashboard.php");
} elseif ($user_type === 'santri') {
    header("Location: santri/dashboard.php");
} elseif ($user_type === 'tamu') {
    header("Location: tamu/dashboard.php");
} else {
    header("Location: login.php");
}
exit();
?>