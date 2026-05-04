<?php
require_once '../config/database.php';
require_once '../includes/auth_check.php';

// Set header untuk download file Excel
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=riwayat_penggunaan_komputer_' . date('Y-m-d') . '.csv');

$output = fopen('php://output', 'w');

// Header CSV
fputcsv($output, [
    'No', 'User', 'Tipe', 'Identifier', 'Komputer', 'Login', 'Logout', 'Durasi (Menit)'
]);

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

$no = 1;
while ($row = $result->fetch_assoc()) {
    $duration = $row['duration'] ? $row['duration'] : '-';
    $logout_time = $row['logout_time'] ? date('Y-m-d H:i:s', strtotime($row['logout_time'])) : '-';

    fputcsv($output, [
        $no++,
        $row['user_name'],
        $row['user_type'],
        $row['user_identifier'] ?? '-',
        $row['computer_id'],
        date('Y-m-d H:i:s', strtotime($row['login_time'])),
        $logout_time,
        $duration
    ]);
}

fclose($output);
exit();
?>