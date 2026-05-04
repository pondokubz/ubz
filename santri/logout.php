<?php
session_start();
require_once '../config/database.php';

// Cek apakah user adalah santri
if (isset($_SESSION['user_id']) && $_SESSION['user_type'] === 'santri') {
    $user_id = $_SESSION['user_id'];
    $computer_id = $_SESSION['computer_id'] ?? 'Unknown';

    // Update logout_time dan duration di log_usage
    $query = "UPDATE log_usage
              SET logout_time = NOW(),
                  duration = TIMESTAMPDIFF(MINUTE, login_time, NOW()),
                  status = 'Logout'
              WHERE user_id = ? AND user_type = 'santri' AND computer_id = ? AND status = 'Login'
              ORDER BY login_time DESC
              LIMIT 1";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("is", $user_id, $computer_id);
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