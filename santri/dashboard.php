<?php
require_once '../config/database.php';
require_once '../includes/auth_check.php';
require_once '../includes/timezone.php';

// Ambil data santri
$query = "SELECT id_santri, nis, nama, kelas, asrama FROM santri WHERE id_santri = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$santri = $result->fetch_assoc();
$stmt->close();

// Ambil log penggunaan aktif
$query_log = "SELECT login_time, computer_id FROM log_usage
              WHERE user_id = ? AND user_type = 'santri' AND status = 'Login'
              ORDER BY login_time DESC LIMIT 1";
$stmt_log = $conn->prepare($query_log);
$stmt_log->bind_param("i", $user_id);
$stmt_log->execute();
$result_log = $stmt_log->get_result();
$log = $result_log->fetch_assoc();
$stmt_log->close();

$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Santri - MyUBZ Komputer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .bg-custom { background-color: #FFF8E8; }
        .text-custom-green { color: #10B981; }
        .bg-custom-green { background-color: #10B981; }
    </style>
</head>
<body class="bg-custom min-h-screen">
    <div class="p-6">
        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-[#10B981]">Dashboard Santri</h1>
                <p class="text-gray-600">Selamat datang, <?php echo htmlspecialchars($santri['nama']); ?>!</p>
            </div>
            <a href="logout.php" class="bg-red-500 text-white px-4 py-2 rounded-md hover:bg-red-600 transition">
                <i class="fas fa-sign-out-alt mr-1"></i> Logout
            </a>
        </div>

        <!-- Card Profil -->
        <div class="bg-white p-6 rounded-lg shadow-md mb-6">
            <h2 class="text-xl font-semibold text-[#10B981] mb-4">Profil Santri</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-gray-600 mb-1"><i class="fas fa-id-card mr-1"></i> NIS</p>
                    <p class="font-medium"><?php echo htmlspecialchars($santri['nis']); ?></p>
                </div>
                <div>
                    <p class="text-gray-600 mb-1"><i class="fas fa-user mr-1"></i> Nama</p>
                    <p class="font-medium"><?php echo htmlspecialchars($santri['nama']); ?></p>
                </div>
                <div>
                    <p class="text-gray-600 mb-1"><i class="fas fa-chalkboard mr-1"></i> Kelas</p>
                    <p class="font-medium"><?php echo htmlspecialchars($santri['kelas']); ?></p>
                </div>
                <div>
                    <p class="text-gray-600 mb-1"><i class="fas fa-home mr-1"></i> Asrama</p>
                    <p class="font-medium"><?php echo htmlspecialchars($santri['asrama']); ?></p>
                </div>
            </div>
        </div>

        <!-- Card Penggunaan Komputer -->
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-semibold text-[#10B981] mb-4">Penggunaan Komputer</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-gray-600 mb-1"><i class="fas fa-computer mr-1"></i> Komputer</p>
                    <p class="font-medium"><?php echo htmlspecialchars($computer_id); ?></p>
                </div>
                <div>
                    <p class="text-gray-600 mb-1"><i class="fas fa-clock mr-1"></i> Waktu Login</p>
                    <p class="font-medium">
                        <?php echo date('Y-m-d H:i:s', strtotime($log['login_time'] ?? time())); ?> WITA
                    </p>
                </div>
                <div>
                    <p class="text-gray-600 mb-1"><i class="fas fa-hourglass-half mr-1"></i> Durasi</p>
                    <p class="font-medium">
                        <?php
                        $login_time = new DateTime($log['login_time'] ?? 'now', new DateTimeZone('Asia/Makassar'));
                        $now = new DateTime('now', new DateTimeZone('Asia/Makassar'));
                        $duration = $login_time->diff($now);
                        echo $duration->format('%h jam %i menit');
                        ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>