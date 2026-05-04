<?php
require_once '../config/database.php';
require_once '../includes/auth_check.php';

// Ambil statistik
$query_total_santri = "SELECT COUNT(*) AS total FROM santri";
$result_total_santri = $conn->query($query_total_santri);
$total_santri = $result_total_santri->fetch_assoc()['total'];

$query_total_tamu = "SELECT COUNT(*) AS total FROM tamu";
$result_total_tamu = $conn->query($query_total_tamu);
$total_tamu = $result_total_tamu->fetch_assoc()['total'];

$query_total_admin = "SELECT COUNT(*) AS total FROM admin";
$result_total_admin = $conn->query($query_total_admin);
$total_admin = $result_total_admin->fetch_assoc()['total'];

// Ambil data penggunaan komputer hari ini
$query_today_usage = "SELECT
                        computer_id,
                        COUNT(*) AS total_usage,
                        SUM(duration) AS total_duration
                     FROM log_usage
                     WHERE DATE(login_time) = CURDATE()
                     GROUP BY computer_id";
$result_today_usage = $conn->query($query_today_usage);

// Ambil riwayat penggunaan terbaru
$query_recent_logs = "SELECT
                        l.id_log,
                        l.computer_id,
                        l.login_time,
                        l.logout_time,
                        l.duration,
                        CASE
                            WHEN l.user_type = 'santri' THEN s.nama
                            WHEN l.user_type = 'tamu' THEN t.nama
                            WHEN l.user_type = 'admin' THEN a.nama
                        END AS user_name,
                        l.user_type
                     FROM log_usage l
                     LEFT JOIN santri s ON l.user_id = s.id_santri AND l.user_type = 'santri'
                     LEFT JOIN tamu t ON l.user_id = t.id_tamu AND l.user_type = 'tamu'
                     LEFT JOIN admin a ON l.user_id = a.id_admin AND l.user_type = 'admin'
                     ORDER BY l.login_time DESC
                     LIMIT 5";
$result_recent_logs = $conn->query($query_recent_logs);

$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - MyUBZ Komputer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-gray-100">
    <?php include '../includes/sidebar.php'; ?>

    <div class="ml-64 p-6">
        <?php include '../includes/header.php'; ?>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <div class="bg-white p-6 rounded-lg shadow">
                <div class="flex items-center">
                    <div class="bg-blue-500 p-3 rounded-full mr-4">
                        <i class="fas fa-users text-white"></i>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold"><?php echo $total_santri; ?></h3>
                        <p class="text-gray-600">Total Santri</p>
                    </div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-lg shadow">
                <div class="flex items-center">
                    <div class="bg-green-500 p-3 rounded-full mr-4">
                        <i class="fas fa-user-friends text-white"></i>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold"><?php echo $total_tamu; ?></h3>
                        <p class="text-gray-600">Total Tamu</p>
                    </div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-lg shadow">
                <div class="flex items-center">
                    <div class="bg-red-500 p-3 rounded-full mr-4">
                        <i class="fas fa-user-shield text-white"></i>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold"><?php echo $total_admin; ?></h3>
                        <p class="text-gray-600">Total Admin</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Today's Usage -->
        <div class="bg-white p-6 rounded-lg shadow mb-6">
            <h2 class="text-xl font-semibold mb-4">Penggunaan Komputer Hari Ini</h2>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b">
                            <th class="text-left py-3">Komputer</th>
                            <th class="text-left py-3">Jumlah Pengguna</th>
                            <th class="text-left py-3">Total Durasi (Menit)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result_today_usage->fetch_assoc()): ?>
                            <tr class="border-b">
                                <td class="py-3"><?php echo htmlspecialchars($row['computer_id']); ?></td>
                                <td class="py-3"><?php echo $row['total_usage']; ?></td>
                                <td class="py-3"><?php echo $row['total_duration']; ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Logs -->
        <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-xl font-semibold mb-4">Riwayat Penggunaan Terbaru</h2>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b">
                            <th class="text-left py-3">User</th>
                            <th class="text-left py-3">Tipe</th>
                            <th class="text-left py-3">Komputer</th>
                            <th class="text-left py-3">Login</th>
                            <th class="text-left py-3">Logout</th>
                            <th class="text-left py-3">Durasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result_recent_logs->fetch_assoc()): ?>
                            <tr class="border-b">
                                <td class="py-3"><?php echo htmlspecialchars($row['user_name']); ?></td>
                                <td class="py-3"><?php echo htmlspecialchars($row['user_type']); ?></td>
                                <td class="py-3"><?php echo htmlspecialchars($row['computer_id']); ?></td>
                                <td class="py-3"><?php echo date('H:i', strtotime($row['login_time'])); ?></td>
                                <td class="py-3">
                                    <?php echo $row['logout_time'] ? date('H:i', strtotime($row['logout_time'])) : '-'; ?>
                                </td>
                                <td class="py-3">
                                    <?php echo $row['duration'] ? $row['duration'] . ' menit' : '-'; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>