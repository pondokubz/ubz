<?php
require_once 'config/database.php';
require_once 'includes/timezone.php';

// Jika sudah login, redirect ke halaman sesuai role
if (isset($_SESSION['user_id']) && isset($_SESSION['user_type'])) {
    $user_type = $_SESSION['user_type'];
    if ($user_type === 'admin') {
        header("Location: admin/dashboard.php");
    } elseif ($user_type === 'santri') {
        header("Location: santri/dashboard.php");
    } elseif ($user_type === 'tamu') {
        header("Location: tamu/dashboard.php");
    }
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyUBZ Komputer - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #FFF8E8 0%, #F5F5DC 100%);
        }
        .card-login {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card-login:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        .bg-custom-green { background-color: #A7F3D0; }
        .text-custom-green { color: #10B981; }
        .bg-custom-green-dark { background-color: #10B981; }
        .border-custom-green { border-color: #10B981; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-4xl">
        <!-- Header -->
        <div class="text-center mb-10">
            <div class="bg-[#A7F3D0] w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-laptop text-[#10B981] text-3xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-[#10B981]">MyUBZ Komputer</h1>
            <p class="text-gray-600 mt-2">Sistem Manajemen Penggunaan Komputer Pondok Ubz</p>
            <p class="text-sm text-gray-500 mt-1">
                <i class="fas fa-clock mr-1"></i>
                <?php echo date('l, d F Y - H:i:s', time()); ?> WITA
            </p>
        </div>

        <!-- Card Login -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Card Santri -->
            <div class="card-login bg-white p-6 rounded-lg shadow-md text-center">
                <div class="bg-[#A7F3D0] w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-user-graduate text-[#10B981] text-2xl"></i>
                </div>
                <h2 class="text-xl font-semibold text-[#10B981] mb-2">Santri</h2>
                <p class="text-gray-600 text-sm mb-4">Masuk dengan NIS dan pilih komputer</p>
                <a href="santri/login.php" class="w-full bg-[#10B981] text-white py-2 px-4 rounded-md hover:bg-[#059669] transition">
                    <i class="fas fa-sign-in-alt mr-1"></i> Login Santri
                </a>
            </div>

            <!-- Card Tamu -->
            <div class="card-login bg-white p-6 rounded-lg shadow-md text-center">
                <div class="bg-[#A7F3D0] w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-user-friends text-[#10B981] text-2xl"></i>
                </div>
                <h2 class="text-xl font-semibold text-[#10B981] mb-2">Tamu</h2>
                <p class="text-gray-600 text-sm mb-4">Isi data diri dan pilih komputer</p>
                <a href="tamu/login.php" class="w-full bg-[#10B981] text-white py-2 px-4 rounded-md hover:bg-[#059669] transition">
                    <i class="fas fa-sign-in-alt mr-1"></i> Login Tamu
                </a>
            </div>

            <!-- Card Admin -->
            <div class="card-login bg-white p-6 rounded-lg shadow-md text-center">
                <div class="bg-[#A7F3D0] w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-user-shield text-[#10B981] text-2xl"></i>
                </div>
                <h2 class="text-xl font-semibold text-[#10B981] mb-2">Admin</h2>
                <p class="text-gray-600 text-sm mb-4">Masuk dengan username dan password</p>
                <a href="admin/login.php" class="w-full bg-[#10B981] text-white py-2 px-4 rounded-md hover:bg-[#059669] transition">
                    <i class="fas fa-sign-in-alt mr-1"></i> Login Admin
                </a>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center mt-8 text-sm text-gray-500">
            <p>&copy; <?php echo date('Y'); ?> MyUBZ Komputer. All rights reserved.</p>
        </div>
    </div>
</body>
</html>