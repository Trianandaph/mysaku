<?php
require_once 'config.php';

// Check login
checkLogin();

// Ambil user_id dari session
$user_id = $_SESSION['user_id'];
$message = '';

// Proses update profil
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'update_profile') {
    $nama = escape($_POST['nama']);
    $email = escape($_POST['email']);
    $kelas = escape($_POST['kelas']);
    $sekolah = escape($_POST['sekolah']);
    
    $query = "UPDATE users SET nama = '$nama', email = '$email', kelas = '$kelas', sekolah = '$sekolah' WHERE id = $user_id";
    
    if (mysqli_query($conn, $query)) {
        $message = 'Profil berhasil diperbarui!';
    } else {
        $message = 'Gagal memperbarui profil';
    }
}

// Ambil data user
$query_user = "SELECT * FROM users WHERE id = $user_id";
$result_user = mysqli_query($conn, $query_user);
$user = mysqli_fetch_assoc($result_user);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Profil Siswa</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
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
                    borderRadius: {"DEFAULT": "0.5rem", "lg": "1rem", "xl": "1.5rem", "full": "9999px"},
                },
            },
        }
    </script>
<style>
        body { font-family: 'Manrope', sans-serif; }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 min-h-screen">
<div class="flex h-screen overflow-hidden">
<?php require_once 'components/navigation.php'; renderSidebarNavigation('profile'); ?>

<main class="flex-1 flex flex-col h-full overflow-y-auto">
<?php renderTopNavbar(); ?>

<div class="p-6 space-y-6 pb-24">
<?php if ($message): ?>
<div class="mb-6 p-4 rounded-lg bg-emerald-100 text-emerald-800 border border-emerald-200">
    <?php echo $message; ?>
</div>
<?php endif; ?>

<!-- Profile Content -->
<div class="max-w-2xl mx-auto">
<div class="bg-white dark:bg-slate-900 rounded-xl shadow-sm border border-slate-200 dark:border-slate-800">
<!-- Profile Header -->
<div class="p-8 border-b border-slate-200 dark:border-slate-800 text-center">
<div class="relative inline-block group mb-4">
<div class="w-24 h-24 rounded-full ring-4 ring-primary/10 overflow-hidden bg-slate-100 dark:bg-slate-800 flex items-center justify-center">
    <span class="text-4xl font-bold text-primary"><?php echo strtoupper(substr($user['nama'], 0, 1)); ?></span>
</div>
</div>
<h2 class="text-2xl font-bold"><?php echo htmlspecialchars($user['nama']); ?></h2>
<p class="text-slate-500 dark:text-slate-400 text-sm mt-1"><?php echo htmlspecialchars($user['kelas']); ?></p>
<p class="text-slate-400 dark:text-slate-500 text-xs"><?php echo htmlspecialchars($user['sekolah']); ?></p>
</div>

<!-- Profile Form -->
<div class="p-8">
<h3 class="text-lg font-bold mb-6">Edit Informasi Profil</h3>
<form method="POST" action="" class="space-y-6">
<input type="hidden" name="action" value="update_profile">

<div>
<label class="block text-sm font-semibold mb-2">Nama Lengkap</label>
<input type="text" name="nama" value="<?php echo htmlspecialchars($user['nama']); ?>" required class="w-full px-4 py-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 focus:ring-2 focus:ring-primary">
</div>

<div>
<label class="block text-sm font-semibold mb-2">Email</label>
<input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required class="w-full px-4 py-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 focus:ring-2 focus:ring-primary">
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<div>
    <label class="block text-sm font-semibold mb-2">Kelas</label>
    <input type="text" name="kelas" value="<?php echo htmlspecialchars($user['kelas']); ?>" class="w-full px-4 py-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 focus:ring-2 focus:ring-primary">
</div>

<div>
    <label class="block text-sm font-semibold mb-2">Sekolah</label>
    <input type="text" name="sekolah" value="<?php echo htmlspecialchars($user['sekolah']); ?>" class="w-full px-4 py-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 focus:ring-2 focus:ring-primary">
</div>
</div>

<div class="flex gap-4 pt-4">
<button type="submit" class="flex-1 py-3 bg-primary text-white font-bold rounded-lg hover:bg-primary/90 transition-all">
    Simpan Perubahan
</button>
<a href="dashboard.php" class="flex-1 py-3 text-center border-2 border-slate-200 dark:border-slate-700 font-bold rounded-lg hover:bg-slate-50 dark:hover:bg-slate-800 transition-all">
    Batal
</a>
</div>
</form>
</div>
</div>
</div>
</div>
</div>
</main>

<?php renderMobileNavigation('profile'); ?>
</div>

</body>
</html>
