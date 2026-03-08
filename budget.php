<?php
require_once 'config.php';

// Check login
checkLogin();

// Ambil user_id dari session
$user_id = $_SESSION['user_id'];
$message = '';

// Proses form submit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action']) && $_POST['action'] == 'update_budget') {
        $kategori = escape($_POST['kategori']);
        // Parse nominal dari format rupiah
        $batas_harian = parseRupiah($_POST['batas_harian']);
        $batas_bulanan = parseRupiah($_POST['batas_bulanan']);
        $reminder = isset($_POST['reminder']) ? 1 : 0;
        
        // Cek apakah sudah ada anggaran untuk kategori ini
        $check = "SELECT id FROM anggaran WHERE user_id = $user_id AND kategori = '$kategori'";
        $result_check = mysqli_query($conn, $check);
        
        if (mysqli_num_rows($result_check) > 0) {
            // Update
            $query = "UPDATE anggaran SET batas_harian = $batas_harian, batas_bulanan = $batas_bulanan, reminder = $reminder WHERE user_id = $user_id AND kategori = '$kategori'";
        } else {
            // Insert
            $query = "INSERT INTO anggaran (user_id, kategori, batas_harian, batas_bulanan, reminder) VALUES ($user_id, '$kategori', $batas_harian, $batas_bulanan, $reminder)";
        }
        
        if (mysqli_query($conn, $query)) {
            $message = 'Batas berhasil disimpan!';
        } else {
            $message = 'Gagal menyimpan anggaran';
        }
    } elseif (isset($_POST['action']) && $_POST['action'] == 'delete_budget') {
        $kategori = escape($_POST['kategori']);
        
        $query = "DELETE FROM anggaran WHERE user_id = $user_id AND kategori = '$kategori'";
        
        if (mysqli_query($conn, $query)) {
            $message = 'Batas berhasil dihapus!';
        } else {
            $message = 'Gagal menghapus batas';
        }
    }
}

// Ambil data user
$query_user = "SELECT * FROM users WHERE id = $user_id";
$result_user = mysqli_query($conn, $query_user);
$user = mysqli_fetch_assoc($result_user);

// Ambil anggaran yang sudah ada
$query_anggaran = "SELECT * FROM anggaran WHERE user_id = $user_id";
$result_anggaran = mysqli_query($conn, $query_anggaran);

// Ambil kategori
$query_kategori = "SELECT * FROM kategori WHERE jenis = 'pengeluaran' ORDER BY nama";
$result_kategori = mysqli_query($conn, $query_kategori);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Batas Harian &amp; Reminder - Pengelola Keuangan</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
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
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 min-h-screen">
<div class="flex h-screen overflow-hidden">
<?php require_once 'components/navigation.php'; renderSidebarNavigation('budget'); ?>

<main class="flex-1 flex flex-col h-full overflow-y-auto">
<?php renderTopNavbar(); ?>

<div class="p-6 space-y-6 max-w-[800px] mx-auto w-full pb-24">
<!-- Title & Description -->
<div class="mb-10">
<h1 class="text-slate-900 dark:text-slate-100 text-3xl md:text-4xl font-extrabold tracking-tight mb-3">Batas Harian &amp; Reminder</h1>
<p class="text-slate-500 dark:text-slate-400 text-lg max-w-2xl leading-relaxed">
    Kelola kontrol finansial Anda dengan menentukan batas pengeluaran harian dan aktifkan peringatan otomatis untuk menjaga kesehatan dompet Anda.
</p>
</div>

<?php if ($message): ?>
<div class="mb-6 p-4 rounded-lg bg-emerald-100 text-emerald-800 border border-emerald-200">
    <?php echo $message; ?>
</div>
<?php endif; ?>

<div class="space-y-6">
<!-- Batas yang sudah ada -->
<?php 
$anggaran_list = [];
while($anggaran = mysqli_fetch_assoc($result_anggaran)) {
    $anggaran_list[$anggaran['kategori']] = $anggaran;
}
?>

<!-- Form Tambah/Edit Batas -->
<div class="bg-white dark:bg-slate-900 rounded-xl p-6 border border-slate-200 dark:border-slate-800 shadow-sm">
<h3 class="text-lg font-bold mb-4">Atur Batas Per Kategori</h3>
<form method="POST" action="" class="space-y-4">
<input type="hidden" name="action" value="update_budget">

<div>
<label class="block text-sm font-semibold mb-2">Kategori</label>
<select name="kategori" required class="w-full px-4 py-2 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 focus:ring-2 focus:ring-primary">
    <option value="">Pilih Kategori</option>
    <?php 
    mysqli_data_seek($result_kategori, 0);
    while($kat = mysqli_fetch_assoc($result_kategori)): 
    ?>
    <option value="<?php echo htmlspecialchars($kat['nama']); ?>">
        <?php echo htmlspecialchars($kat['nama']); ?>
    </option>
    <?php endwhile; ?>
</select>
</div>

<div>
<label class="block text-sm font-bold mb-2 uppercase tracking-wider text-slate-700 dark:text-slate-300">Batas Harian (Rp)</label>
<div class="relative group">
<div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
<span class="text-lg font-bold text-slate-400">Rp</span>
</div>
<input type="text" name="batas_harian" class="batas-harian-input w-full pl-14 pr-5 py-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 focus:ring-2 focus:ring-primary text-slate-900 dark:text-white font-semibold" placeholder="0" required/>
</div>
</div>

<div>
<label class="block text-sm font-bold mb-2 uppercase tracking-wider text-slate-700 dark:text-slate-300">Batas Bulanan (Rp)</label>
<div class="relative group">
<div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
<span class="text-lg font-bold text-slate-400">Rp</span>
</div>
<input type="text" name="batas_bulanan" class="batas-bulanan-input w-full pl-14 pr-5 py-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 focus:ring-2 focus:ring-primary text-slate-900 dark:text-white font-semibold" placeholder="0" required/>
</div>
</div>

<div class="flex items-center gap-2">
<input type="checkbox" name="reminder" id="reminder" checked class="w-4 h-4 text-primary">
<label for="reminder" class="text-sm font-medium">Aktifkan reminder saat mendekati batas</label>
</div>

<button type="submit" class="w-full py-3 bg-primary text-white font-bold rounded-lg hover:bg-primary/90 transition-all">
    Simpan Batas
</button>
</form>
</div>

<!-- Daftar Batas -->
<div class="bg-white dark:bg-slate-900 rounded-xl p-6 border border-slate-200 dark:border-slate-800 shadow-sm">
<h3 class="text-lg font-bold mb-4">Batas Aktif</h3>
<?php if (count($anggaran_list) > 0): ?>
<div class="space-y-4">
    <?php foreach($anggaran_list as $kategori => $anggaran): ?>
    <div class="p-4 rounded-lg bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700">
        <div class="flex items-center justify-between mb-2">
            <h4 class="font-bold"><?php echo htmlspecialchars($kategori); ?></h4>
            <?php if ($anggaran['reminder']): ?>
            <span class="text-xs text-emerald-600 dark:text-emerald-400 flex items-center gap-1">
                <span class="material-symbols-outlined text-sm">notifications_active</span>
                Reminder Aktif
            </span>
            <?php endif; ?>
        </div>
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-slate-500 text-xs">Batas Harian</p>
                <p class="font-bold text-primary"><?php echo formatRupiah($anggaran['batas_harian']); ?></p>
            </div>
            <div>
                <p class="text-slate-500 text-xs">Batas Bulanan</p>
                <p class="font-bold text-primary"><?php echo formatRupiah($anggaran['batas_bulanan']); ?></p>
            </div>
        </div>
        <button
            type="button"
            onclick="openDeleteModal('<?php echo htmlspecialchars(addslashes($kategori)); ?>')"
            class="mt-3 w-full py-2 px-4 rounded-lg bg-rose-100 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 font-semibold hover:bg-rose-200 dark:hover:bg-rose-900/50 transition-colors flex items-center justify-center gap-2"
        >
            <span class="material-symbols-outlined text-lg">delete</span>
            Hapus Batas
        </button>
    </div>
    <?php endforeach; ?>
</div>
<?php else: ?>
<p class="text-center text-slate-400 py-8">Belum ada anggaran yang diatur</p>
<?php endif; ?>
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
                <h3 class="font-bold text-lg text-slate-900 dark:text-slate-100">Hapus Batas</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400">Tindakan ini tidak dapat dibatalkan</p>
            </div>
        </div>

        <!-- Content -->
        <div class="mb-6 p-4 bg-slate-50 dark:bg-slate-800 rounded-lg">
            <p class="text-sm text-slate-600 dark:text-slate-300">Kategori: <span id="deleteKategori" class="font-bold"></span></p>
        </div>

        <p class="text-sm text-slate-600 dark:text-slate-400 mb-6">
            Apakah Anda yakin ingin menghapus batas untuk kategori ini?
        </p>

        <!-- Action Buttons -->
        <div class="flex gap-3">
            <button
                onclick="closeDeleteModal()"
                class="flex-1 py-2 px-4 rounded-lg border-2 border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 font-bold hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors"
            >
                Batal
            </button>
            <form id="deleteForm" method="POST" action="" class="flex-1">
                <input type="hidden" name="action" value="delete_budget">
                <input type="hidden" name="kategori" id="deleteKategoriInput" value="">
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
// Modal delete batas
function openDeleteModal(kategori) {
    document.getElementById('deleteModal').classList.remove('opacity-0', 'invisible');
    document.getElementById('deleteModal').classList.add('opacity-100', 'visible');
    document.querySelector('#deleteModal > div').classList.remove('scale-95');
    document.querySelector('#deleteModal > div').classList.add('scale-100');
    
    document.getElementById('deleteKategori').textContent = kategori;
    document.getElementById('deleteKategoriInput').value = kategori;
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

// Format rupiah untuk input batas
document.querySelectorAll('.batas-harian-input, .batas-bulanan-input').forEach(function(input) {
    input.addEventListener('keyup', function() {
        let value = this.value.replace(/\D/g, ''); // Hapus semua karakter non-digit
        
        if (value === '') {
            this.value = '';
        } else {
            // Format dengan pemisah ribuan
            this.value = new Intl.NumberFormat('id-ID').format(value);
        }
    });

    // Prevent non-numeric input
    input.addEventListener('keypress', function(e) {
        const char = String.fromCharCode(e.which);
        if (!/[0-9]/.test(char)) {
            e.preventDefault();
        }
    });
});
</script>

<?php renderMobileNavigation('budget'); ?>
</div>

</body>
</html>
