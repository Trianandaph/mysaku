<?php
require_once 'config.php';

// Check login
checkLogin();

// Ambil user_id dari session
$user_id = $_SESSION['user_id'];
$message = '';
$message_type = '';

// Proses form submit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $jenis = escape($_POST['transaction_type']);
    $kategori = escape($_POST['kategori']);
    // Parse nominal dari format rupiah
    $nominal = parseRupiah($_POST['nominal']);
    $keterangan = escape($_POST['keterangan']);
    $tanggal = escape($_POST['tanggal']);
    
    $query = "INSERT INTO transaksi (user_id, jenis, kategori, nominal, keterangan, tanggal) 
              VALUES ($user_id, '$jenis', '$kategori', $nominal, '$keterangan', '$tanggal')";
    
    if (mysqli_query($conn, $query)) {
        $message = 'Transaksi berhasil dicatat!';
        $message_type = 'success';
        
        // Cek batas pengeluaran jika transaksi adalah pengeluaran
        if ($jenis == 'pengeluaran') {
            $warnings = getBudgetReminderWarnings($user_id, $kategori, $tanggal, 80);

            if (!empty($warnings)) {
                $_SESSION['budget_warnings'] = $warnings;
                $message_type = 'warning';
            }
        }
    } else {
        $message = 'Gagal mencatat transaksi: ' . mysqli_error($conn);
        $message_type = 'error';
    }
}

// Ambil kategori dari database
$query_kategori = "SELECT * FROM kategori ORDER BY jenis, nama";
$result_kategori = mysqli_query($conn, $query_kategori);
$kategori_list = [];
while($row = mysqli_fetch_assoc($result_kategori)) {
    $kategori_list[$row['jenis']][] = $row;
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
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&amp;display=swap" rel="stylesheet"/>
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
<title>Catat Transaksi - SakuMahasiswa</title>
</head>
<body class="bg-background-light dark:bg-background-dark font-display text-slate-900 dark:text-slate-100 antialiased">
<div class="flex h-screen overflow-hidden">
<?php require_once 'components/navigation.php'; renderSidebarNavigation('catat_transaksi'); ?>

<main class="flex-1 flex flex-col h-full overflow-y-auto">
<?php renderTopNavbar(); ?>

<div class="p-6 flex-1 flex items-start justify-center pb-24">
<div class="max-w-3xl w-full">
<?php if ($message): ?>
<div class="mb-6 p-4 rounded-lg <?php echo $message_type == 'success' ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : ($message_type == 'warning' ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-rose-100 text-rose-800 border border-rose-200'); ?>">
    <?php echo $message; ?>
</div>
<?php endif; ?>

<?php if (isset($_SESSION['budget_warnings']) && !empty($_SESSION['budget_warnings'])): ?>
<div class="mb-6 p-4 rounded-lg bg-amber-100 text-amber-800 border border-amber-200">
    <div class="flex items-start gap-3">
        <span class="material-symbols-outlined text-amber-600 flex-shrink-0 mt-0.5">warning</span>
        <div class="flex-1">
            <p class="font-bold mb-2">⚠️ Peringatan Batas Pengeluaran!</p>
            <ul class="list-disc list-inside space-y-1">
                <?php foreach($_SESSION['budget_warnings'] as $warning): ?>
                <li class="text-sm"><?php echo htmlspecialchars($warning['message']); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>
<?php 
    unset($_SESSION['budget_warnings']);
endif; 
?>

<div class="mb-8 text-center md:text-left">
<h1 class="text-3xl md:text-4xl font-extrabold tracking-tight text-slate-900 dark:text-white mb-2">Catat Transaksi</h1>
<p class="text-slate-500 dark:text-slate-400">Kelola keuanganmu dengan mudah dan cepat agar tetap hemat.</p>
</div>

<!-- Form Card -->
<div class="bg-white dark:bg-slate-900 rounded-xl shadow-sm border border-slate-200 dark:border-slate-800 overflow-hidden">
<form method="POST" action="" class="p-6 md:p-8 space-y-8">
<!-- Toggle Pengeluaran / Pemasukan -->
<div class="space-y-3">
<label class="text-sm font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">Jenis Transaksi</label>
<div class="flex p-1.5 bg-slate-100 dark:bg-slate-800 rounded-xl">
<label class="flex-1 relative cursor-pointer group">
<input checked class="peer sr-only" name="transaction_type" type="radio" value="pengeluaran" onchange="updateKategori()"/>
<div class="flex items-center justify-center gap-2 py-3 rounded-lg text-slate-500 dark:text-slate-400 font-bold peer-checked:bg-white dark:peer-checked:bg-slate-700 peer-checked:text-primary peer-checked:shadow-sm transition-all duration-200">
<span class="material-symbols-outlined text-xl">remove_circle</span>
<span>Pengeluaran</span>
</div>
</label>
<label class="flex-1 relative cursor-pointer group">
<input class="peer sr-only" name="transaction_type" type="radio" value="pemasukan" onchange="updateKategori()"/>
<div class="flex items-center justify-center gap-2 py-3 rounded-lg text-slate-500 dark:text-slate-400 font-bold peer-checked:bg-white dark:peer-checked:bg-slate-700 peer-checked:text-emerald-500 peer-checked:shadow-sm transition-all duration-200">
<span class="material-symbols-outlined text-xl">add_circle</span>
<span>Pemasukan</span>
</div>
</label>
</div>
</div>

<!-- Input Nominal -->
<div class="space-y-3">
<label class="text-sm font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">Nominal</label>
<div class="relative group">
<div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
<span class="text-2xl font-bold text-slate-400">Rp</span>
</div>
<input name="nominal" id="nominal" class="w-full pl-16 pr-5 py-5 bg-slate-50 dark:bg-slate-800 border-none rounded-xl text-3xl font-bold focus:ring-4 focus:ring-primary/20 text-slate-900 dark:text-white placeholder:text-slate-300 transition-all outline-none" placeholder="0" required type="text"/>
</div>
</div>

<!-- Input Kategori -->
<div class="space-y-3">
<label class="text-sm font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">Kategori</label>
<select name="kategori" id="kategori_select" required class="w-full px-5 py-4 bg-slate-50 dark:bg-slate-800 border-none rounded-xl text-base font-semibold focus:ring-4 focus:ring-primary/20 text-slate-900 dark:text-white transition-all outline-none">
<option value="">Pilih Kategori</option>
<?php foreach($kategori_list['pengeluaran'] as $kat): ?>
<option value="<?php echo htmlspecialchars($kat['nama']); ?>" data-jenis="pengeluaran">
    <?php echo htmlspecialchars($kat['nama']); ?>
</option>
<?php endforeach; ?>
</select>
</div>

<!-- Input Tanggal -->
<div class="space-y-3">
<label class="text-sm font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">Tanggal</label>
<input name="tanggal" value="<?php echo date('Y-m-d'); ?>" required type="date" class="w-full px-5 py-4 bg-slate-50 dark:bg-slate-800 border-none rounded-xl text-base font-semibold focus:ring-4 focus:ring-primary/20 text-slate-900 dark:text-white transition-all outline-none"/>
</div>

<!-- Input Keterangan -->
<div class="space-y-3">
<label class="text-sm font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">Keterangan (Opsional)</label>
<textarea name="keterangan" rows="4" placeholder="Tambahkan catatan..." class="w-full px-5 py-4 bg-slate-50 dark:bg-slate-800 border-none rounded-xl text-base font-medium focus:ring-4 focus:ring-primary/20 text-slate-900 dark:text-white placeholder:text-slate-400 transition-all outline-none resize-none"></textarea>
</div>

<!-- Submit Button -->
<div class="flex gap-3 pt-4">
<a href="dashboard.php" class="flex-1 py-4 px-6 rounded-xl border-2 border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 font-bold text-center hover:bg-slate-50 dark:hover:bg-slate-800 transition-all">
    Batal
</a>
<button type="submit" class="flex-1 py-4 px-6 rounded-xl bg-primary text-white font-bold hover:bg-primary/90 transition-all shadow-lg shadow-primary/30">
    Simpan Transaksi
</button>
</div>
</form>
</div>
</div>
</div>
</main>

<script>
// Format rupiah pada input nominal
const nominalInput = document.getElementById('nominal');

// Format saat user mengetik
nominalInput.addEventListener('keyup', function() {
    let value = this.value.replace(/\D/g, ''); // Hapus semua karakter non-digit
    
    if (value === '') {
        this.value = '';
    } else {
        // Format dengan pemisah ribuan
        this.value = new Intl.NumberFormat('id-ID').format(value);
    }
});

// Prevent non-numeric input (except for navigation keys)
nominalInput.addEventListener('keypress', function(e) {
    const char = String.fromCharCode(e.which);
    if (!/[0-9]/.test(char)) {
        e.preventDefault();
    }
});

// Data kategori dari PHP
const kategoriData = {
    pengeluaran: <?php echo json_encode($kategori_list['pengeluaran']); ?>,
    pemasukan: <?php echo json_encode($kategori_list['pemasukan']); ?>
};

function updateKategori() {
    const jenis = document.querySelector('input[name="transaction_type"]:checked').value;
    const select = document.getElementById('kategori_select');
    
    // Clear existing options
    select.innerHTML = '<option value="">Pilih Kategori</option>';
    
    // Add options based on selected jenis
    kategoriData[jenis].forEach(function(kat) {
        const option = document.createElement('option');
        option.value = kat.nama;
        option.textContent = kat.nama;
        select.appendChild(option);
    });
}
</script>

<?php renderMobileNavigation('catat_transaksi'); ?>
</div>

</body>
</html>
