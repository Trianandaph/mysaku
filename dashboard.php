<?php
require_once 'config.php';

// Check login
checkLogin();

// Ambil user_id dari session
$user_id = $_SESSION['user_id'];

// Ambil data user
$query_user = "SELECT * FROM users WHERE id = $user_id";
$result_user = mysqli_query($conn, $query_user);
$user = mysqli_fetch_assoc($result_user);

// Hitung total pemasukan bulan ini
$query_pemasukan = "SELECT SUM(nominal) as total FROM transaksi WHERE user_id = $user_id AND jenis = 'pemasukan' AND MONTH(tanggal) = MONTH(CURRENT_DATE()) AND YEAR(tanggal) = YEAR(CURRENT_DATE())";
$result_pemasukan = mysqli_query($conn, $query_pemasukan);
$total_pemasukan = mysqli_fetch_assoc($result_pemasukan)['total'] ?? 0;

// Hitung total pengeluaran bulan ini
$query_pengeluaran = "SELECT SUM(nominal) as total FROM transaksi WHERE user_id = $user_id AND jenis = 'pengeluaran' AND MONTH(tanggal) = MONTH(CURRENT_DATE()) AND YEAR(tanggal) = YEAR(CURRENT_DATE())";
$result_pengeluaran = mysqli_query($conn, $query_pengeluaran);
$total_pengeluaran = mysqli_fetch_assoc($result_pengeluaran)['total'] ?? 0;

// Hitung saldo
$saldo = $total_pemasukan - $total_pengeluaran;

// Ambil transaksi terakhir
$query_transaksi = "SELECT * FROM transaksi WHERE user_id = $user_id ORDER BY tanggal DESC, created_at DESC LIMIT 10";
$result_transaksi = mysqli_query($conn, $query_transaksi);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Dashboard MySaku - Kelola Uang Jajanmu</title>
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
                    borderRadius: {
                        "DEFAULT": "0.5rem",
                        "lg": "1rem",
                        "xl": "1.5rem",
                        "full": "9999px"
                    },
                },
            },
        }
    </script>
<style>
        body {
            font-family: 'Manrope', sans-serif;
        }
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #e2e8f0;
            border-radius: 10px;
        }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 min-h-screen">
<div class="flex h-screen overflow-hidden">
<?php require_once 'components/navigation.php'; renderSidebarNavigation('dashboard'); ?>

<!-- Main Content Area -->
<main class="flex-1 flex flex-col h-full overflow-y-auto custom-scrollbar">
<!-- Top Navbar -->
<?php renderTopNavbar(); ?>

<!-- Dashboard Content -->
<div class="p-6 space-y-6 pb-24">
<!-- Budget Warnings -->
<?php
$budget_warnings = getBudgetReminderWarnings($user_id, null, date('Y-m-d'), 80);
?>

<?php if (!empty($budget_warnings)): ?>
<div class="bg-gradient-to-r from-amber-50 to-orange-50 dark:from-amber-900/20 dark:to-orange-900/20 border-l-4 border-amber-500 rounded-lg p-6 shadow-sm">
    <div class="flex items-start gap-4">
        <div class="flex-shrink-0">
            <div class="w-12 h-12 rounded-lg bg-amber-500 flex items-center justify-center">
                <span class="material-symbols-outlined text-white text-2xl">warning</span>
            </div>
        </div>
        <div class="flex-1">
            <h3 class="text-lg font-bold text-amber-900 dark:text-amber-100 mb-2">⚠️ Peringatan Batas Pengeluaran</h3>
            <p class="text-sm text-amber-800 dark:text-amber-200 mb-4">Beberapa kategori sudah mendekati atau melewati batas pengeluaran:</p>
            <div class="space-y-3">
                <?php foreach($budget_warnings as $warning): ?>
                <div class="bg-white/50 dark:bg-slate-800/50 rounded-lg p-4">
                    <div class="flex items-center justify-between mb-2">
                        <div>
                            <p class="font-bold text-amber-900 dark:text-amber-100"><?php echo htmlspecialchars($warning['kategori']); ?></p>
                            <p class="text-xs text-amber-700 dark:text-amber-300">Batas <?php echo $warning['type']; ?></p>
                        </div>
                        <span class="px-3 py-1 <?php echo $warning['status'] === 'melewati' ? 'bg-rose-100 dark:bg-rose-900/30 text-rose-700 dark:text-rose-400' : 'bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300'; ?> text-xs font-bold rounded-full">
                            <?php echo ucfirst($warning['status']); ?> (<?php echo number_format($warning['persentase'], 0); ?>%)
                        </span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-amber-700 dark:text-amber-300">Total: <span class="font-bold"><?php echo formatRupiah($warning['total']); ?></span></span>
                        <span class="text-amber-600 dark:text-amber-400">Batas: <?php echo formatRupiah($warning['batas']); ?></span>
                    </div>
                    <div class="mt-2 w-full bg-amber-200 dark:bg-amber-900/30 rounded-full h-2 overflow-hidden">
                        <div class="<?php echo $warning['status'] === 'melewati' ? 'bg-rose-500' : 'bg-amber-500'; ?> h-full rounded-full" style="width: <?php echo min($warning['persentase'], 100); ?>%"></div>
                    </div>
                    <p class="mt-2 text-xs text-amber-700 dark:text-amber-300"><?php echo htmlspecialchars($warning['message']); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
            <a href="budget.php" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-amber-700 dark:text-amber-300 hover:text-amber-900 dark:hover:text-amber-100">
                <span class="material-symbols-outlined text-lg">settings</span>
                Kelola Batas & Reminder
            </a>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Balance Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
<div class="bg-gradient-to-br from-primary to-blue-600 rounded-xl p-6 text-white shadow-lg">
<p class="text-white/80 text-sm font-medium mb-2">Saldo Saat Ini</p>
<h2 class="text-3xl font-extrabold mb-1"><?php echo formatRupiah($saldo); ?></h2>
<p class="text-white/60 text-xs">Diperbarui hari ini</p>
</div>
<div class="bg-white dark:bg-slate-900 rounded-xl p-6 border border-slate-200 dark:border-slate-800">
<div class="flex items-center justify-between mb-2">
<p class="text-slate-500 text-sm font-medium">Total Pemasukan</p>
<span class="material-symbols-outlined text-emerald-500">trending_up</span>
</div>
<h2 class="text-2xl font-extrabold text-emerald-600"><?php echo formatRupiah($total_pemasukan); ?></h2>
<p class="text-slate-400 text-xs mt-1">Bulan ini</p>
</div>
<div class="bg-white dark:bg-slate-900 rounded-xl p-6 border border-slate-200 dark:border-slate-800">
<div class="flex items-center justify-between mb-2">
<p class="text-slate-500 text-sm font-medium">Total Pengeluaran</p>
<span class="material-symbols-outlined text-rose-500">trending_down</span>
</div>
<h2 class="text-2xl font-extrabold text-rose-600"><?php echo formatRupiah($total_pengeluaran); ?></h2>
<p class="text-slate-400 text-xs mt-1">Bulan ini</p>
</div>
</div>

<!-- Quick Actions -->
<div class="bg-white dark:bg-slate-900 rounded-xl p-6 border border-slate-200 dark:border-slate-800">
<h3 class="text-lg font-bold mb-4">Aksi Cepat</h3>
<div class="grid grid-cols-2 md:grid-cols-4 gap-3">
<a href="catat_transaksi.php" class="flex flex-col items-center gap-2 p-4 rounded-lg bg-primary/5 hover:bg-primary/10 transition-colors">
<span class="material-symbols-outlined text-primary text-3xl">add_circle</span>
<span class="text-sm font-semibold">Catat Transaksi</span>
</a>
<a href="riwayat.php" class="flex flex-col items-center gap-2 p-4 rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">
<span class="material-symbols-outlined text-slate-600 dark:text-slate-300 text-3xl">history</span>
<span class="text-sm font-semibold">Lihat Riwayat</span>
</a>
<a href="analytics.php" class="flex flex-col items-center gap-2 p-4 rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">
<span class="material-symbols-outlined text-slate-600 dark:text-slate-300 text-3xl">analytics</span>
<span class="text-sm font-semibold">Analitik</span>
</a>
<a href="budget.php" class="flex flex-col items-center gap-2 p-4 rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">
<span class="material-symbols-outlined text-slate-600 dark:text-slate-300 text-3xl">savings</span>
<span class="text-sm font-semibold">Batas &amp; Reminder</span>
</a>
</div>
</div>

<!-- Recent Transactions & Savings Goals -->
<div class="grid grid-cols-1 gap-6">
<!-- Recent Transactions -->
<div class="bg-white dark:bg-slate-900 rounded-xl p-6 border border-slate-200 dark:border-slate-800">
<div class="flex items-center justify-between mb-4">
<h3 class="text-lg font-bold">Transaksi Terakhir</h3>
<a href="riwayat.php" class="text-primary text-sm font-semibold hover:underline">Lihat Semua</a>
</div>
<div class="space-y-3">
<?php 
if (mysqli_num_rows($result_transaksi) > 0) {
    while($transaksi = mysqli_fetch_assoc($result_transaksi)) {
        $is_pengeluaran = $transaksi['jenis'] == 'pengeluaran';
        $color = $is_pengeluaran ? 'rose' : 'emerald';
        $icon = $is_pengeluaran ? 'remove_circle' : 'add_circle';
        ?>
        <div class="flex items-center justify-between p-3 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">
            <div class="flex items-center gap-3">
                <div class="p-2 rounded-lg bg-<?php echo $color; ?>-100 dark:bg-<?php echo $color; ?>-900/30">
                    <span class="material-symbols-outlined text-<?php echo $color; ?>-600 dark:text-<?php echo $color; ?>-400 text-xl"><?php echo $icon; ?></span>
                </div>
                <div>
                    <p class="text-sm font-semibold"><?php echo htmlspecialchars($transaksi['kategori']); ?></p>
                    <p class="text-xs text-slate-400"><?php echo tanggalIndo($transaksi['tanggal']); ?></p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <p class="text-sm font-bold text-<?php echo $color; ?>-600">
                    <?php echo $is_pengeluaran ? '-' : '+'; ?><?php echo formatRupiah($transaksi['nominal']); ?>
                </p>
                <button 
                    onclick="openDeleteModal(<?php echo $transaksi['id']; ?>, '<?php echo htmlspecialchars(addslashes($transaksi['kategori'])); ?>', '<?php echo formatRupiah($transaksi['nominal']); ?>')"
                    class="p-1 text-slate-400 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-900/20 rounded transition-colors"
                    title="Hapus transaksi"
                >
                    <span class="material-symbols-outlined text-lg">close</span>
                </button>
            </div>
        </div>
        <?php
    }
} else {
    echo '<p class="text-center text-slate-400 py-8">Belum ada transaksi</p>';
}
?>
</div>
</div>
</div>
</main>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 bg-black/50 opacity-0 invisible transition-all duration-200 flex items-center justify-center z-50">
    <div class="bg-white dark:bg-slate-900 rounded-xl shadow-lg border border-slate-200 dark:border-slate-800 p-6 max-w-sm w-full mx-4 transform scale-95 transition-transform duration-200">
        <!-- Header -->
        <div class="flex items-center gap-3 mb-4">
            <div class="w-12 h-12 rounded-lg bg-rose-100 dark:bg-rose-900/30 flex items-center justify-center">
                <span class="material-symbols-outlined text-rose-600 dark:text-rose-400">warning</span>
            </div>
            <div>
                <h3 class="font-bold text-lg text-slate-900 dark:text-slate-100">Hapus Transaksi</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400">Tindakan ini tidak dapat dibatalkan</p>
            </div>
        </div>

        <!-- Content -->
        <div class="mb-6 p-4 bg-slate-50 dark:bg-slate-800 rounded-lg">
            <p class="text-sm text-slate-600 dark:text-slate-300 mb-2">Kategori: <span id="deleteKategori" class="font-bold"></span></p>
            <p class="text-sm text-slate-600 dark:text-slate-300">Nominal: <span id="deleteNominal" class="font-bold text-rose-600"></span></p>
        </div>

        <p class="text-sm text-slate-600 dark:text-slate-400 mb-6">
            Apakah Anda yakin ingin menghapus transaksi ini?
        </p>

        <!-- Action Buttons -->
        <div class="flex gap-3">
            <button 
                onclick="closeDeleteModal()"
                class="flex-1 py-2 px-4 rounded-lg border-2 border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 font-bold hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors"
            >
                Batal
            </button>
            <form id="deleteForm" method="POST" action="delete_transaksi.php" class="flex-1">
                <input type="hidden" name="transaksi_id" id="deleteTransaksiId" value="">
                <button 
                    type="submit"
                    class="w-full py-2 px-4 rounded-lg bg-rose-600 hover:bg-rose-700 text-white font-bold transition-colors"
                >
                    Hapus
                </button>
            </form>
        </div>
    </div>
</div>

<?php require_once 'components/navigation.php'; renderMobileNavigation('dashboard'); ?>
</div>

<script>
// Modal delete transaksi
function openDeleteModal(transaksiId, kategori, nominal) {
    document.getElementById('deleteModal').classList.remove('opacity-0', 'invisible');
    document.getElementById('deleteModal').classList.add('opacity-100', 'visible');
    document.querySelector('#deleteModal > div').classList.remove('scale-95');
    document.querySelector('#deleteModal > div').classList.add('scale-100');
    
    document.getElementById('deleteTransaksiId').value = transaksiId;
    document.getElementById('deleteKategori').textContent = kategori;
    document.getElementById('deleteNominal').textContent = nominal;
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('opacity-0', 'invisible');
    document.getElementById('deleteModal').classList.remove('opacity-100', 'visible');
    document.querySelector('#deleteModal > div').classList.add('scale-95');
    document.querySelector('#deleteModal > div').classList.remove('scale-100');
}

// Close modal jika klik luar
document.getElementById('deleteModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeDeleteModal();
    }
});
</script>
</body>
</html>
