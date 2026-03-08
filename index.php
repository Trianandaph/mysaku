<?php
require_once 'config.php';

// Jika sudah login, redirect ke dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Keuangan - Kelola Keuanganmu dengan Mudah</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        "primary": "#137fec",
                    },
                    fontFamily: {
                        "display": ["Manrope", "sans-serif"]
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Manrope', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen">
    <div class="container mx-auto px-4 py-16">
        <div class="max-w-4xl mx-auto text-center">
            <!-- Logo & Title -->
            <div class="mb-8">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-primary rounded-2xl shadow-lg mb-6">
                    <span class="material-symbols-outlined text-white text-4xl">account_balance_wallet</span>
                </div>
                <h1 class="text-5xl font-extrabold text-gray-900 mb-4">Aplikasi Keuangan Pintar</h1>
                <p class="text-xl text-gray-600">Kelola keuanganmu dengan mudah, catat setiap transaksi, dan raih tujuan finansialmu!</p>
            </div>

            <!-- Features Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
                <div class="bg-white rounded-xl p-6 shadow-md hover:shadow-xl transition-all">
                    <div class="flex justify-center mb-4">
                        <span class="material-symbols-outlined text-primary text-5xl">add_circle</span>
                    </div>
                    <h3 class="text-lg font-bold mb-2">Catat Transaksi</h3>
                    <p class="text-gray-600 text-sm">Mencatat pemasukan dan pengeluaran dengan cepat dan mudah</p>
                </div>

                <div class="bg-white rounded-xl p-6 shadow-md hover:shadow-xl transition-all">
                    <div class="flex justify-center mb-4">
                        <span class="material-symbols-outlined text-primary text-5xl">analytics</span>
                    </div>
                    <h3 class="text-lg font-bold mb-2">Analitik & Laporan</h3>
                    <p class="text-gray-600 text-sm">Pantau pola pengeluaran dengan grafik dan statistik</p>
                </div>

                <div class="bg-white rounded-xl p-6 shadow-md hover:shadow-xl transition-all">
                    <div class="flex justify-center mb-4">
                        <span class="material-symbols-outlined text-primary text-5xl">notifications_active</span>
                    </div>
                    <h3 class="text-lg font-bold mb-2">Batas &amp; Reminder</h3>
                    <p class="text-gray-600 text-sm">Tetapkan batas pengeluaran dan aktifkan reminder agar keuangan tetap terkontrol</p>
                </div>
            </div>

            <!-- CTA Button -->
            <div class="space-y-4">
                <a href="login.php" class="inline-block px-12 py-4 bg-primary text-white font-bold text-lg rounded-xl shadow-lg hover:bg-blue-600 transition-all transform hover:scale-105">
                    Mulai Sekarang
                    <span class="material-symbols-outlined inline-block ml-2 align-middle">arrow_forward</span>
                </a>
            </div>
        </div>
    </div>
</body>
</html>
