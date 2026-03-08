<?php
require_once 'config.php';

// Check login
checkLogin();

// Ambil user_id dari session
$user_id = $_SESSION['user_id'];

// Ambil pesan dari session jika ada
$message = isset($_SESSION['message']) ? $_SESSION['message'] : '';
$message_type = isset($_SESSION['message_type']) ? $_SESSION['message_type'] : '';

// Hapus pesan dari session setelah ditampilkan
if ($message) {
    unset($_SESSION['message']);
    unset($_SESSION['message_type']);
}

// Ambil data user
$query_user = "SELECT * FROM users WHERE id = $user_id";
$result_user = mysqli_query($conn, $query_user);
$user = mysqli_fetch_assoc($result_user);

// Filter
$kategori_filter = isset($_GET['kategori']) ? escape($_GET['kategori']) : '';
$jenis_filter = isset($_GET['jenis']) ? escape($_GET['jenis']) : '';

// Query transaksi dengan filter
$query = "SELECT * FROM transaksi WHERE user_id = $user_id";
if ($kategori_filter) {
    $query .= " AND kategori = '$kategori_filter'";
}
if ($jenis_filter) {
    $query .= " AND jenis = '$jenis_filter'";
}
$query .= " ORDER BY tanggal DESC, created_at DESC";

$result_transaksi = mysqli_query($conn, $query);

// Hitung total
$query_total_pemasukan = "SELECT SUM(nominal) as total FROM transaksi WHERE user_id = $user_id AND jenis = 'pemasukan'";
$total_pemasukan = mysqli_fetch_assoc(mysqli_query($conn, $query_total_pemasukan))['total'] ?? 0;

$query_total_pengeluaran = "SELECT SUM(nominal) as total FROM transaksi WHERE user_id = $user_id AND jenis = 'pengeluaran'";
$total_pengeluaran = mysqli_fetch_assoc(mysqli_query($conn, $query_total_pengeluaran))['total'] ?? 0;

$saldo = $total_pemasukan - $total_pengeluaran;

// Ambil kategori untuk filter
$query_kategori = "SELECT DISTINCT kategori FROM transaksi WHERE user_id = $user_id ORDER BY kategori";
$result_kategori_filter = mysqli_query($conn, $query_kategori);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Riwayat Keuangan - Dashboard</title>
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
<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 min-h-screen">
<div class="flex h-screen overflow-hidden">
<?php require_once 'components/navigation.php'; renderSidebarNavigation('riwayat'); ?>

<main class="flex-1 flex flex-col h-full overflow-y-auto">
<?php renderTopNavbar(); ?>

<div class="p-6 space-y-6 pb-24">
<!-- Success/Error Message -->
<?php if ($message): ?>
<div class="mb-6 p-4 rounded-lg border flex items-start gap-3 <?php echo $message_type == 'success' ? 'bg-emerald-50 dark:bg-emerald-900/20 border-emerald-200 dark:border-emerald-800' : 'bg-rose-50 dark:bg-rose-900/20 border-rose-200 dark:border-rose-800'; ?>">
    <span class="material-symbols-outlined <?php echo $message_type == 'success' ? 'text-emerald-500' : 'text-rose-500'; ?> flex-shrink-0 mt-0.5">
        <?php echo $message_type == 'success' ? 'check_circle' : 'error'; ?>
    </span>
    <p class="<?php echo $message_type == 'success' ? 'text-emerald-700 dark:text-emerald-400' : 'text-rose-700 dark:text-rose-400'; ?> text-sm">
        <?php echo $message; ?>
    </p>
</div>
<?php endif; ?>

<!-- Summary Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
<div class="bg-white dark:bg-slate-900 p-6 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm">
<div class="flex items-center justify-between mb-4">
<span class="p-2 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 rounded-lg material-symbols-outlined">trending_up</span>
</div>
<p class="text-slate-500 dark:text-slate-400 text-sm font-medium">Total Pemasukan</p>
<h3 class="text-2xl font-extrabold mt-1"><?php echo formatRupiah($total_pemasukan); ?></h3>
</div>
<div class="bg-white dark:bg-slate-900 p-6 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm">
<div class="flex items-center justify-between mb-4">
<span class="p-2 bg-rose-100 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 rounded-lg material-symbols-outlined">trending_down</span>
</div>
<p class="text-slate-500 dark:text-slate-400 text-sm font-medium">Total Pengeluaran</p>
<h3 class="text-2xl font-extrabold mt-1"><?php echo formatRupiah($total_pengeluaran); ?></h3>
</div>
<div class="bg-white dark:bg-slate-900 p-6 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm">
<div class="flex items-center justify-between mb-4">
<span class="p-2 bg-primary/10 text-primary rounded-lg material-symbols-outlined">account_balance</span>
</div>
<p class="text-slate-500 dark:text-slate-400 text-sm font-medium">Saldo Saat Ini</p>
<h3 class="text-2xl font-extrabold mt-1 text-primary"><?php echo formatRupiah($saldo); ?></h3>
</div>
<div class="bg-white dark:bg-slate-900 p-6 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm flex flex-col justify-center items-center gap-2 border-dashed">
<a href="catat_transaksi.php" class="w-full h-full flex flex-col items-center justify-center gap-2 text-primary hover:bg-primary/5 transition-colors rounded-lg">
<span class="material-symbols-outlined text-3xl">add_circle</span>
<span class="font-bold text-sm">Tambah Transaksi</span>
</a>
</div>
</div>

<!-- Filter Bar -->
<div class="bg-white dark:bg-slate-900 p-4 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm mb-6">
<form method="GET" class="flex flex-wrap items-end gap-4">
<div class="flex-1 min-w-[200px]">
<label class="text-[10px] uppercase tracking-widest font-bold text-slate-400 block mb-1 ml-1">Jenis Transaksi</label>
<select name="jenis" class="w-full px-4 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg text-sm">
<option value="">Semua Jenis</option>
<option value="pemasukan" <?php echo $jenis_filter == 'pemasukan' ? 'selected' : ''; ?>>Pemasukan</option>
<option value="pengeluaran" <?php echo $jenis_filter == 'pengeluaran' ? 'selected' : ''; ?>>Pengeluaran</option>
</select>
</div>
<div class="flex-1 min-w-[200px]">
<label class="text-[10px] uppercase tracking-widest font-bold text-slate-400 block mb-1 ml-1">Kategori</label>
<select name="kategori" class="w-full px-4 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg text-sm">
<option value="">Semua Kategori</option>
<?php while($kat = mysqli_fetch_assoc($result_kategori_filter)): ?>
<option value="<?php echo htmlspecialchars($kat['kategori']); ?>" <?php echo $kategori_filter == $kat['kategori'] ? 'selected' : ''; ?>>
    <?php echo htmlspecialchars($kat['kategori']); ?>
</option>
<?php endwhile; ?>
</select>
</div>
<div class="flex gap-2">
<button type="submit" class="px-6 py-2.5 bg-primary text-white font-bold rounded-lg hover:bg-primary/90 transition-all text-sm">
    Filter
</button>
<a href="riwayat.php" class="px-6 py-2.5 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 font-bold rounded-lg hover:bg-slate-200 dark:hover:bg-slate-700 transition-all text-sm">
    Reset
</a>
</div>
</form>
</div>

<!-- Transaction Table -->
<div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden">
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-slate-50 dark:bg-slate-800/50 border-b border-slate-200 dark:border-slate-800">
<th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Transaksi</th>
<th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Kategori</th>
<th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Tanggal</th>
<th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest text-right">Jumlah</th>
<th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest text-center">Aksi</th>
</tr>
</thead>
<tbody class="divide-y divide-slate-100 dark:divide-slate-800">
<?php 
if (mysqli_num_rows($result_transaksi) > 0) {
    while($transaksi = mysqli_fetch_assoc($result_transaksi)) {
        $is_pengeluaran = $transaksi['jenis'] == 'pengeluaran';
        $color = $is_pengeluaran ? 'rose' : 'emerald';
        $icon = $is_pengeluaran ? 'remove_circle' : 'add_circle';
        ?>
        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/30 transition-colors">
            <td class="px-6 py-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-<?php echo $color; ?>-100 dark:bg-<?php echo $color; ?>-900/30 text-<?php echo $color; ?>-600 flex items-center justify-center">
                        <span class="material-symbols-outlined"><?php echo $icon; ?></span>
                    </div>
                    <div>
                        <p class="font-bold text-sm"><?php echo htmlspecialchars($transaksi['kategori']); ?></p>
                        <p class="text-xs text-slate-500"><?php echo htmlspecialchars($transaksi['keterangan'] ?: 'Tidak ada keterangan'); ?></p>
                    </div>
                </div>
            </td>
            <td class="px-6 py-4">
                <span class="px-2 py-1 bg-slate-100 dark:bg-slate-800 rounded text-[11px] font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider">
                    <?php echo htmlspecialchars($transaksi['kategori']); ?>
                </span>
            </td>
            <td class="px-6 py-4">
                <p class="text-sm font-medium"><?php echo tanggalIndo($transaksi['tanggal']); ?></p>
            </td>
            <td class="px-6 py-4 text-right">
                <p class="font-bold text-<?php echo $color; ?>-600">
                    <?php echo $is_pengeluaran ? '-' : '+'; ?> <?php echo formatRupiah($transaksi['nominal']); ?>
                </p>
            </td>
            <td class="px-6 py-4 text-center">
                <button 
                    onclick="openDeleteModal(<?php echo $transaksi['id']; ?>, '<?php echo htmlspecialchars(addslashes($transaksi['kategori'])); ?>', '<?php echo formatRupiah($transaksi['nominal']); ?>')"
                    class="px-3 py-1 text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-900/20 rounded-lg transition-colors text-sm font-medium"
                    title="Hapus transaksi"
                >
                    <span class="material-symbols-outlined text-lg">delete</span>
                </button>
            </td>
        </tr>
        <?php
    }
} else {
    echo '<tr><td colspan="4" class="px-6 py-12 text-center text-slate-400">Tidak ada transaksi ditemukan</td></tr>';
}
?>
</tbody>
</table>
</div>
</div>
</main>

<!-- Mobile Navigation -->
<?php renderMobileNavigation('riwayat'); ?>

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
</div>

</body>
</html>
