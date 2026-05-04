<?php
session_start();
require_once '../config/database.php';
require_once '../includes/timezone.php';

// Jika sudah login, redirect ke dashboard
if (isset($_SESSION['user_id']) && $_SESSION['user_type'] === 'tamu') {
    header("Location: dashboard.php");
    exit();
}

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $no_hp = trim($_POST['no_hp'] ?? '');
    $instansi = trim($_POST['instansi'] ?? '');
    $tujuan = trim($_POST['tujuan'] ?? '');
    $computer_id = trim($_POST['computer_id'] ?? '');

    // Simpan data tamu
    $query_tamu = "INSERT INTO tamu (nama, no_hp, instansi, tujuan, waktu_kunjungan, status)
                   VALUES (?, ?, ?, ?, NOW(), 'Masih di Lokasi')";
    $stmt_tamu = $conn->prepare($query_tamu);
    $stmt_tamu->bind_param("ssss", $nama, $no_hp, $instansi, $tujuan);

    if ($stmt_tamu->execute()) {
        $id_tamu = $stmt_tamu->insert_id;

        // Simpan session
        $_SESSION['user_id'] = $id_tamu;
        $_SESSION['user_type'] = 'tamu';
        $_SESSION['nama'] = $nama;
        $_SESSION['no_hp'] = $no_hp;
        $_SESSION['computer_id'] = $computer_id;

        // Catat login ke log_usage (waktu otomatis WITA)
        $login_time = date('Y-m-d H:i:s');
        $query_log = "INSERT INTO log_usage (user_id, user_type, computer_id, login_time, status)
                      VALUES (?, 'tamu', ?, ?, 'Login')";
        $stmt_log = $conn->prepare($query_log);
        $stmt_log->bind_param("is", $id_tamu, $computer_id, $login_time);
        $stmt_log->execute();
        $stmt_log->close();

        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Gagal menyimpan data tamu: " . $stmt_tamu->error;
    }
    $stmt_tamu->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Tamu - MyUBZ Komputer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .bg-custom { background-color: #FFF8E8; }
        .text-custom-green { color: #10B981; }
        .bg-custom-green { background-color: #10B981; }
    </style>
</head>
<body class="bg-custom min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="bg-white p-8 rounded-lg shadow-lg">
            <!-- Header -->
            <div class="text-center mb-6">
                <div class="bg-[#A7F3D0] w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-user-friends text-[#10B981] text-2xl"></i>
                </div>
                <h2 class="text-2xl font-bold text-[#10B981]">Login Tamu</h2>
                <p class="text-gray-600">Isi data diri dan pilih komputer</p>
                <p class="text-sm text-gray-500 mt-2">
                    <i class="fas fa-clock mr-1"></i>
                    <?php echo date('l, d F Y - H:i:s', time()); ?> WITA
                </p>
            </div>

            <!-- Error Message -->
            <?php if (!empty($error)): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-md mb-4">
                    <i class="fas fa-exclamation-circle mr-2"></i> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <!-- Form Login -->
            <form method="POST" action="login.php" class="space-y-4">
                <div>
                    <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fas fa-user mr-1"></i> Nama Lengkap
                    </label>
                    <input type="text" id="nama" name="nama"
                           class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-[#10B981] focus:border-transparent"
                           placeholder="Masukkan nama lengkap" required>
                </div>

                <div>
                    <label for="no_hp" class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fas fa-phone mr-1"></i> No. HP
                    </label>
                    <input type="text" id="no_hp" name="no_hp"
                           class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-[#10B981] focus:border-transparent"
                           placeholder="Masukkan no. HP">
                </div>

                <div>
                    <label for="instansi" class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fas fa-building mr-1"></i> Instansi
                    </label>
                    <input type="text" id="instansi" name="instansi"
                           class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-[#10B981] focus:border-transparent"
                           placeholder="Masukkan instansi">
                </div>

                <div>
                    <label for="tujuan" class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fas fa-bullseye mr-1"></i> Tujuan
                    </label>
                    <input type="text" id="tujuan" name="tujuan"
                           class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-[#10B981] focus:border-transparent"
                           placeholder="Masukkan tujuan">
                </div>

                <div>
                    <label for="computer_id" class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fas fa-computer mr-1"></i> Komputer
                    </label>
                    <select id="computer_id" name="computer_id"
                            class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-[#10B981] focus:border-transparent"
                            required>
                        <option value="" disabled selected>Pilih Komputer</option>
                        <?php
                        $komputer = ['PC-01', 'PC-02', 'PC-03', 'PC-04', 'PC-05'];
                        foreach ($komputer as $pc) {
                            echo "<option value='$pc'>$pc</option>";
                        }
                        ?>
                    </select>
                </div>

                <!-- Waktu login (tidak bisa diubah, hanya display) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fas fa-clock mr-1"></i> Waktu Login
                    </label>
                    <input type="text" class="w-full px-4 py-2 border border-gray-300 rounded-md bg-gray-100 cursor-not-allowed"
                           value="<?php echo date('Y-m-d H:i:s', time()); ?> WITA" readonly>
                </div>

                <button type="submit" class="w-full bg-custom-green text-white py-2 rounded-md hover:bg-[#059669] transition">
                    <i class="fas fa-sign-in-alt mr-1"></i> Login
                </button>
            </form>

            <!-- Link Kembali -->
            <div class="text-center mt-4">
                <a href="../login.php" class="text-[#10B981] hover:underline text-sm">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali ke Halaman Utama
                </a>
            </div>
        </div>
    </div>
</body>
</html>