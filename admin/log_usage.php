<?php
require_once '../config/database.php';
require_once '../includes/auth_check.php';

// Ambil data log_usage
$query = "SELECT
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
            l.user_type,
            CASE
                WHEN l.user_type = 'santri' THEN s.nis
                WHEN l.user_type = 'tamu' THEN t.no_hp
                WHEN l.user_type = 'admin' THEN a.username
            END AS user_identifier
          FROM log_usage l
          LEFT JOIN santri s ON l.user_id = s.id_santri AND l.user_type = 'santri'
          LEFT JOIN tamu t ON l.user_id = t.id_tamu AND l.user_type = 'tamu'
          LEFT JOIN admin a ON l.user_id = a.id_admin AND l.user_type = 'admin'
          ORDER BY l.login_time DESC";
$result = $conn->query($query);

$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Penggunaan - MyUBZ Komputer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-gray-100">
    <?php include '../includes/sidebar.php'; ?>

    <div class="ml-64 p-6">
        <?php include '../includes/header.php'; ?>

        <div class="bg-white p-6 rounded-lg shadow">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-semibold">Riwayat Penggunaan Komputer</h2>
                <a href="export_log.php" class="bg-green-500 text-white px-4 py-2 rounded-md hover:bg-green-600">
                    <i class="fas fa-file-export mr-1"></i> Export ke Excel
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b bg-gray-50">
                            <th class="text-left py-3 px-4">No</th>
                            <th class="text-left py-3 px-4">User</th>
                            <th class="text-left py-3 px-4">Tipe</th>
                            <th class="text-left py-3 px-4">Identifier</th>
                            <th class="text-left py-3 px-4">Komputer</th>
                            <th class="text-left py-3 px-4">Login</th>
                            <th class="text-left py-3 px-4">Logout</th>
                            <th class="text-left py-3 px-4">Durasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        while ($row = $result->fetch_assoc()):
                            $duration = $row['duration'] ? $row['duration'] . ' menit' : '-';
                        ?>
                            <tr class="border-b hover:bg-gray-50">
                                <td class="py-3 px-4"><?php echo $no++; ?></td>
                                <td class="py-3 px-4"><?php echo htmlspecialchars($row['user_name']); ?></td>
                                <td class="py-3 px-4">
                                    <span class="px-2 py-1 rounded-full text-xs
                                        <?php
                                        if ($row['user_type'] === 'santri') echo 'bg-blue-100 text-blue-800';
                                        elseif ($row['user_type'] === 'tamu') echo 'bg-green-100 text-green-800';
                                        else echo 'bg-red-100 text-red-800';
                                        ?>">
                                        <?php echo htmlspecialchars($row['user_type']); ?>
                                    </span>
                                </td>
                                <td class="py-3 px-4"><?php echo htmlspecialchars($row['user_identifier'] ?? '-'); ?></td>
                                <td class="py-3 px-4"><?php echo htmlspecialchars($row['computer_id']); ?></td>
                                <td class="py-3 px-4"><?php echo date('Y-m-d H:i', strtotime($row['login_time'])); ?></td>
                                <td class="py-3 px-4">
                                    <?php echo $row['logout_time'] ? date('Y-m-d H:i', strtotime($row['logout_time'])) : '-'; ?>
                                </td>
                                <td class="py-3 px-4"><?php echo $duration; ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>