<?php
require_once 'config.php';

// Jika sudah login, redirect ke dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = escape($_POST['nama'] ?? '');
    $email = escape($_POST['email'] ?? '');
    $password = escape($_POST['password'] ?? '');
    $password_confirm = escape($_POST['password_confirm'] ?? '');
    
    // Validasi
    if (empty($nama) || empty($email) || empty($password) || empty($password_confirm)) {
        $error = 'Semua field harus diisi';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal harus 6 karakter';
    } elseif ($password !== $password_confirm) {
        $error = 'Password tidak cocok';
    } else {
        // Cek apakah email sudah terdaftar
        $query_check = "SELECT * FROM users WHERE email = '$email'";
        $result_check = mysqli_query($conn, $query_check);
        
        if (mysqli_num_rows($result_check) > 0) {
            $error = 'Email sudah terdaftar';
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert user baru
            $query_insert = "INSERT INTO users (nama, email, password, created_at) VALUES ('$nama', '$email', '$hashed_password', NOW())";
            
            if (mysqli_query($conn, $query_insert)) {
                // Set session dan redirect ke dashboard
                $user_id = mysqli_insert_id($conn);
                $_SESSION['user_id'] = $user_id;
                $_SESSION['user_name'] = $nama;
                $_SESSION['user_email'] = $email;
                
                // Redirect dengan delay
                header('Refresh: 2; url=dashboard.php');
                $success = 'Daftar berhasil! Mengalihkan ke dashboard...';
            } else {
                $error = 'Terjadi kesalahan saat mendaftar. Silakan coba lagi.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Daftar - Dashboard Saku</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#137fec",
                        "background-light": "#f6f7f8",
                        "background-dark": "#101922",
                    },
                    fontFamily: {
                        "display": ["Manrope", "sans-serif"]
                    },
                    borderRadius: { "DEFAULT": "0.5rem", "lg": "1rem", "xl": "1.5rem", "full": "9999px" },
                },
            },
        }
    </script>
    <style>
        body {
            font-family: 'Manrope', sans-serif;
        }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md px-6">
        <!-- Register Card -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-lg border border-slate-200 dark:border-slate-800 p-8">
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-primary/10 rounded-2xl mb-4">
                    <div class="bg-primary p-2 rounded-lg text-white flex items-center justify-center">
                        <span class="material-symbols-outlined text-3xl">account_balance_wallet</span>
                    </div>
                </div>
                <h1 class="text-3xl font-extrabold tracking-tight text-primary mb-2">MySaku</h1>
                <p class="text-slate-600 dark:text-slate-400 text-sm">Buat akun baru untuk memulai</p>
            </div>

            <!-- Error Message -->
            <?php if ($error): ?>
            <div class="mb-6 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-xl flex items-start gap-3">
                <span class="material-symbols-outlined text-red-500 flex-shrink-0 mt-0.5">error</span>
                <p class="text-red-600 dark:text-red-400 text-sm"><?php echo $error; ?></p>
            </div>
            <?php endif; ?>

            <!-- Success Message -->
            <?php if ($success): ?>
            <div class="mb-6 p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-xl flex items-start gap-3">
                <span class="material-symbols-outlined text-green-500 flex-shrink-0 mt-0.5">check_circle</span>
                <p class="text-green-600 dark:text-green-400 text-sm"><?php echo $success; ?></p>
            </div>
            <?php endif; ?>

            <!-- Register Form -->
            <form method="POST" class="space-y-4">
                <!-- Nama Input -->
                <div>
                    <label for="nama" class="block text-sm font-semibold text-slate-900 dark:text-slate-100 mb-2">Nama Lengkap</label>
                    <input 
                        type="text" 
                        id="nama" 
                        name="nama" 
                        placeholder="Masukkan nama lengkap"
                        value="<?php echo isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : ''; ?>"
                        class="w-full px-4 py-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-slate-100 placeholder-slate-500 dark:placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all"
                        required
                    />
                </div>

                <!-- Email Input -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-900 dark:text-slate-100 mb-2">Email</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        placeholder="nama@email.com"
                        value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                        class="w-full px-4 py-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-slate-100 placeholder-slate-500 dark:placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all"
                        required
                    />
                </div>

                <!-- Password Input -->
                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-900 dark:text-slate-100 mb-2">Password</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        placeholder="Minimal 6 karakter"
                        class="w-full px-4 py-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-slate-100 placeholder-slate-500 dark:placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all"
                        required
                    />
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Gunakan kombinasi huruf dan angka untuk keamanan</p>
                </div>

                <!-- Confirm Password Input -->
                <div>
                    <label for="password_confirm" class="block text-sm font-semibold text-slate-900 dark:text-slate-100 mb-2">Konfirmasi Password</label>
                    <input 
                        type="password" 
                        id="password_confirm" 
                        name="password_confirm" 
                        placeholder="Ketik ulang password"
                        class="w-full px-4 py-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-slate-100 placeholder-slate-500 dark:placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all"
                        required
                    />
                </div>

                <!-- Terms Checkbox -->
                <div class="flex items-start">
                    <input 
                        type="checkbox" 
                        id="terms" 
                        name="terms"
                        class="w-4 h-4 mt-1 accent-primary rounded border-slate-300 focus:ring-primary"
                        required
                    />
                    <label for="terms" class="ml-2 text-sm text-slate-600 dark:text-slate-400">
                        Saya setuju dengan <a href="#" class="text-primary hover:text-blue-600 font-semibold">syarat dan ketentuan</a>
                    </label>
                </div>

                <!-- Register Button -->
                <button 
                    type="submit"
                    class="w-full py-3 bg-primary hover:bg-blue-600 text-white font-semibold rounded-lg transition-all transform hover:scale-105 active:scale-95 flex items-center justify-center gap-2 mt-6"
                >
                    <span class="material-symbols-outlined text-xl">person_add</span>
                    Daftar
                </button>
            </form>

            <!-- Divider -->
            <div class="flex items-center my-6">
                <div class="flex-1 h-px bg-slate-200 dark:bg-slate-700"></div>
                <span class="px-3 text-xs text-slate-500 dark:text-slate-400">atau</span>
                <div class="flex-1 h-px bg-slate-200 dark:bg-slate-700"></div>
            </div>

            <!-- Footer -->
            <div class="text-center text-sm text-slate-600 dark:text-slate-400">
                <p>Sudah punya akun? <a href="login.php" class="font-semibold text-primary hover:text-blue-600 transition-colors">Masuk di sini</a></p>
            </div>
        </div>

        <!-- Floating Background Elements -->
        <div class="fixed -z-10 top-0 left-0 w-96 h-96 bg-primary/10 rounded-full blur-3xl opacity-50 -translate-x-1/2 -translate-y-1/2"></div>
        <div class="fixed -z-10 bottom-0 right-0 w-96 h-96 bg-primary/10 rounded-full blur-3xl opacity-50 translate-x-1/2 translate-y-1/2"></div>
    </div>
</body>
</html>
