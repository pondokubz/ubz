<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/timezone.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_type'])) {
    header("Location: ../login.php");
    exit();
}

// Simpan data user di variabel
$user_id = $_SESSION['user_id'];
$user_type = $_SESSION['user_type'];
$nama = $_SESSION['nama'] ?? '';
$username = $_SESSION['username'] ?? '';
$nis = $_SESSION['nis'] ?? '';
$computer_id = $_SESSION['computer_id'] ?? '';

// Cek apakah user sedang login di komputer
if ($user_type !== 'admin') {
    $query = "SELECT * FROM log_usage
              WHERE user_id = ? AND user_type = ? AND computer_id = ? AND status = 'Login'
              ORDER BY login_time DESC LIMIT 1";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("iss", $user_id, $user_type, $computer_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        // Jika tidak ada log login aktif, redirect ke login
        header("Location: ../login.php");
        exit();
    }
    $stmt->close();
}
?>