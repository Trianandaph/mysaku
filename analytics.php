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

// Hitung statistik bulan ini
$bulan_ini = date('Y-m');
$query_stats = "
    SELECT 
        SUM(CASE WHEN jenis = 'pengeluaran' THEN nominal ELSE 0 END) as total_pengeluaran,
        SUM(CASE WHEN jenis = 'pemasukan' THEN nominal ELSE 0 END) as total_pemasukan,
        AVG(CASE WHEN jenis = 'pengeluaran' THEN nominal ELSE NULL END) as rata_rata_harian
    FROM transaksi 
    WHERE user_id = $user_id 
    AND DATE_FORMAT(tanggal, '%Y-%m') = '$bulan_ini'
";
$result_stats = mysqli_query($conn, $query_stats);
$stats = mysqli_fetch_assoc($result_stats);

// Ambil data pengeluaran per kategori
$query_kategori = "
    SELECT kategori, SUM(nominal) as total 
    FROM transaksi 
    WHERE user_id = $user_id 
    AND jenis = 'pengeluaran' 
    AND DATE_FORMAT(tanggal, '%Y-%m') = '$bulan_ini'
    GROUP BY kategori 
    ORDER BY total DESC 
    LIMIT 5
";
$result_kategori = mysqli_query($conn, $query_kategori);

// Ambil data transaksi terbesar
$query_terbesar = "
    SELECT * FROM transaksi 
    WHERE user_id = $user_id 
    AND jenis = 'pengeluaran'
    ORDER BY nominal DESC 
    LIMIT 5
";
$result_terbesar = mysqli_query($conn, $query_terbesar);

// Ambil anggaran
$query_anggaran = "SELECT SUM(batas_bulanan) as total_anggaran FROM anggaran WHERE user_id = $user_id";
$total_anggaran = mysqli_fetch_assoc(mysqli_query($conn, $query_anggaran))['total_anggaran'] ?? 0;
$sisa_anggaran = $total_anggaran - $stats['total_pengeluaran'];

// Ambil data grafik pemasukan vs pengeluaran (harian bulan ini)
$query_grafik = "
    SELECT
        DAY(tanggal) as hari,
        SUM(CASE WHEN jenis = 'pemasukan' THEN nominal ELSE 0 END) as total_pemasukan,
        SUM(CASE WHEN jenis = 'pengeluaran' THEN nominal ELSE 0 END) as total_pengeluaran
    FROM transaksi
    WHERE user_id = $user_id
    AND DATE_FORMAT(tanggal, '%Y-%m') = '$bulan_ini'
    GROUP BY DAY(tanggal)
    ORDER BY DAY(tanggal) ASC
";
$result_grafik = mysqli_query($conn, $query_grafik);

$jumlah_hari = (int) date('t');
$chart_labels = [];
$chart_pemasukan = array_fill(0, $jumlah_hari, 0);
$chart_pengeluaran = array_fill(0, $jumlah_hari, 0);

for ($hari = 1; $hari <= $jumlah_hari; $hari++) {
    $chart_labels[] = (string) $hari;
}

while ($row = mysqli_fetch_assoc($result_grafik)) {
    $index = ((int) $row['hari']) - 1;
    if ($index >= 0 && $index < $jumlah_hari) {
        $chart_pemasukan[$index] = (float) $row['total_pemasukan'];
        $chart_pengeluaran[$index] = (float) $row['total_pengeluaran'];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Analitik &amp; Grafik - Dashboard Pengeluaran</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        body {
            font-family: 'Manrope', sans-serif;
        }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 min-h-screen">
<div class="flex h-screen overflow-hidden">
<?php require_once 'components/navigation.php'; renderSidebarNavigation('analytics'); ?>

<main class="flex-1 flex flex-col h-full overflow-y-auto">
<?php renderTopNavbar(); ?>

<div class="p-6 space-y-6 pb-24">
<!-- Page Header -->
<div class="flex flex-wrap items-end justify-between gap-4 mb-8">
<div class="flex flex-col gap-1">
<h1 class="text-slate-900 dark:text-slate-100 text-3xl font-extrabold leading-tight tracking-tight">Analitik &amp; Grafik</h1>
<p class="text-slate-500 dark:text-slate-400 text-base font-medium">Pantau dan kelola kebiasaan belanja Anda untuk keuangan yang lebih sehat.</p>
</div>
</div>

<!-- Metrics Overview -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
<div class="flex flex-col gap-2 rounded-xl p-6 bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 shadow-sm">
<div class="flex items-center justify-between">
<p class="text-slate-500 dark:text-slate-400 text-sm font-semibold uppercase tracking-wider">Total Pengeluaran</p>
<span class="material-symbols-outlined text-primary bg-primary/10 p-1.5 rounded-lg text-[20px]">payments</span>
</div>
<p class="text-slate-900 dark:text-slate-100 text-2xl font-extrabold"><?php echo formatRupiah($stats['total_pengeluaran']); ?></p>
<div class="flex items-center gap-1.5 mt-1">
<span class="text-slate-400 text-xs font-medium">Bulan ini</span>
</div>
</div>

<div class="flex flex-col gap-2 rounded-xl p-6 bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 shadow-sm">
<div class="flex items-center justify-between">
<p class="text-slate-500 dark:text-slate-400 text-sm font-semibold uppercase tracking-wider">Rata-rata Harian</p>
<span class="material-symbols-outlined text-amber-500 bg-amber-500/10 p-1.5 rounded-lg text-[20px]">calendar_month</span>
</div>
<p class="text-slate-900 dark:text-slate-100 text-2xl font-extrabold"><?php echo formatRupiah($stats['rata_rata_harian']); ?></p>
</div>

<div class="flex flex-col gap-2 rounded-xl p-6 bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 shadow-sm">
<div class="flex items-center justify-between">
<p class="text-slate-500 dark:text-slate-400 text-sm font-semibold uppercase tracking-wider">Sisa Anggaran</p>
<span class="material-symbols-outlined text-emerald-500 bg-emerald-500/10 p-1.5 rounded-lg text-[20px]">account_balance_wallet</span>
</div>
<p class="text-slate-900 dark:text-slate-100 text-2xl font-extrabold"><?php echo formatRupiah($sisa_anggaran); ?></p>
<div class="w-full bg-slate-100 dark:bg-slate-800 h-2 rounded-full mt-2 overflow-hidden">
<?php $persentase = $total_anggaran > 0 ? ($sisa_anggaran / $total_anggaran) * 100 : 0; ?>
<div class="bg-emerald-500 h-full rounded-full" style="width: <?php echo $persentase; ?>%"></div>
</div>
</div>

<div class="flex flex-col gap-2 rounded-xl p-6 bg-primary text-white shadow-lg shadow-primary/30">
<div class="flex items-center justify-between">
<p class="text-white/70 text-sm font-semibold uppercase tracking-wider">Total Pemasukan</p>
<span class="material-symbols-outlined text-white bg-white/20 p-1.5 rounded-lg text-[20px]">trending_up</span>
</div>
<p class="text-white text-2xl font-extrabold"><?php echo formatRupiah($stats['total_pemasukan']); ?></p>
</div>
</div>

<!-- Charts & Category Breakdown -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
<!-- Category Breakdown -->
<div class="flex flex-col gap-6 rounded-xl p-8 bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 shadow-sm">
<div class="flex flex-col gap-1">
<h3 class="text-slate-900 dark:text-slate-100 text-lg font-bold">Kategori Terbesar</h3>
<p class="text-slate-500 dark:text-slate-400 text-xs font-medium">Distribusi pengeluaran bulan ini</p>
</div>
<div class="flex flex-col gap-3">
<?php 
$total_kategori = 0;
$kategori_data = [];
while($kat = mysqli_fetch_assoc($result_kategori)) {
    $kategori_data[] = $kat;
    $total_kategori += $kat['total'];
}

$colors = ['primary', 'amber-400', 'indigo-400', 'emerald-400', 'rose-400'];
foreach($kategori_data as $index => $kat) {
    $persentase = $total_kategori > 0 ? ($kat['total'] / $total_kategori) * 100 : 0;
    $color = $colors[$index % count($colors)];
    ?>
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="size-3 rounded-full bg-<?php echo $color; ?>"></div>
            <span class="text-sm font-semibold text-slate-700 dark:text-slate-300"><?php echo htmlspecialchars($kat['kategori']); ?></span>
        </div>
        <span class="text-sm font-bold text-slate-900 dark:text-slate-100"><?php echo number_format($persentase, 1); ?>%</span>
    </div>
    <?php
}
?>
</div>
</div>

<!-- Tips Hemat -->
<div class="flex flex-col gap-6 rounded-xl p-8 bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 shadow-sm">
<div class="flex items-center gap-3">
<div class="flex size-10 items-center justify-center rounded-xl bg-amber-500/10 text-amber-500">
<span class="material-symbols-outlined">lightbulb</span>
</div>
<div class="flex flex-col">
<h3 class="text-slate-900 dark:text-slate-100 text-lg font-bold">Tips Hemat Hari Ini</h3>
<p class="text-slate-500 dark:text-slate-400 text-xs font-medium">Berdasarkan pola belanja Anda</p>
</div>
</div>
<div class="flex flex-col gap-4">
<div class="p-4 rounded-lg bg-background-light dark:bg-slate-800 border-l-4 border-amber-500">
<p class="text-sm text-slate-700 dark:text-slate-300 font-medium">
    <span class="font-bold">Hemat Pengeluaran:</span> Atur anggaran harian untuk mengontrol pengeluaran dengan lebih baik.
</p>
</div>
<div class="p-4 rounded-lg bg-background-light dark:bg-slate-800 border-l-4 border-primary">
<p class="text-sm text-slate-700 dark:text-slate-300 font-medium">
    <span class="font-bold">Catat Setiap Transaksi:</span> Mencatat setiap transaksi membantu Anda memahami pola pengeluaran.
</p>
</div>
<div class="p-4 rounded-lg bg-background-light dark:bg-slate-800 border-l-4 border-emerald-500">
<p class="text-sm text-slate-700 dark:text-slate-300 font-medium">
    <span class="font-bold">Batas &amp; Reminder:</span> Tetapkan batas pengeluaran bulanan dan aktifkan reminder untuk menjaga keuangan Anda tetap aman.
</p>
</div>
</div>
</div>
</div>

<!-- Grafik Pemasukan vs Pengeluaran -->
<div class="rounded-xl p-8 bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 shadow-sm mb-8">
<div class="flex flex-col gap-1 mb-6">
<h3 class="text-slate-900 dark:text-slate-100 text-lg font-bold">Grafik Pemasukan &amp; Pengeluaran</h3>
<p class="text-slate-500 dark:text-slate-400 text-xs font-medium">Perbandingan harian selama bulan ini</p>
</div>
<div class="h-80">
<canvas id="incomeExpenseChart"></canvas>
</div>
</div>

<!-- Transaksi Terbesar -->
<div class="flex flex-col gap-6 rounded-xl p-8 bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 shadow-sm">
<div class="flex items-center justify-between">
<h3 class="text-slate-900 dark:text-slate-100 text-lg font-bold">Transaksi Terbesar</h3>
<a class="text-primary text-xs font-bold hover:underline" href="riwayat.php">Lihat Semua</a>
</div>
<div class="overflow-x-auto">
<table class="w-full text-left">
<thead>
<tr class="border-b border-slate-100 dark:border-slate-800">
<th class="pb-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Detail Transaksi</th>
<th class="pb-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Kategori</th>
<th class="pb-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest text-right">Jumlah</th>
</tr>
</thead>
<tbody class="divide-y divide-slate-100 dark:divide-slate-800">
<?php 
if (mysqli_num_rows($result_terbesar) > 0) {
    while($transaksi = mysqli_fetch_assoc($result_terbesar)) {
        ?>
        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
            <td class="py-4">
                <div class="flex items-center gap-3">
                    <div class="size-10 flex items-center justify-center rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300">
                        <span class="material-symbols-outlined">receipt_long</span>
                    </div>
                    <div class="flex flex-col">
                        <p class="text-sm font-bold text-slate-900 dark:text-slate-100"><?php echo htmlspecialchars($transaksi['kategori']); ?></p>
                        <p class="text-[11px] text-slate-400 font-medium"><?php echo tanggalIndo($transaksi['tanggal']); ?></p>
                    </div>
                </div>
            </td>
            <td class="py-4">
                <span class="px-2.5 py-1 rounded-full bg-rose-50 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 text-[10px] font-bold uppercase"><?php echo htmlspecialchars($transaksi['kategori']); ?></span>
            </td>
            <td class="py-4 text-right">
                <p class="text-sm font-black text-slate-900 dark:text-slate-100">-<?php echo formatRupiah($transaksi['nominal']); ?></p>
            </td>
        </tr>
        <?php
    }
} else {
    echo '<tr><td colspan="3" class="py-8 text-center text-slate-400">Belum ada transaksi</td></tr>';
}
?>
</tbody>
</table>
</div>
</div>
</div>
</main>

<?php renderMobileNavigation('analytics'); ?>
</div>

<script>
const chartLabels = <?php echo json_encode($chart_labels); ?>;
const chartPemasukan = <?php echo json_encode($chart_pemasukan); ?>;
const chartPengeluaran = <?php echo json_encode($chart_pengeluaran); ?>;

const chartCanvas = document.getElementById('incomeExpenseChart');
if (chartCanvas) {
    const isDark = document.documentElement.classList.contains('dark');
    const textColor = isDark ? '#cbd5e1' : '#475569';
    const gridColor = isDark ? 'rgba(148, 163, 184, 0.2)' : 'rgba(148, 163, 184, 0.25)';

    new Chart(chartCanvas, {
        type: 'line',
        data: {
            labels: chartLabels,
            datasets: [
                {
                    label: 'Pemasukan',
                    data: chartPemasukan,
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.15)',
                    fill: true,
                    tension: 0.35,
                    borderWidth: 2,
                    pointRadius: 2,
                    pointHoverRadius: 4,
                },
                {
                    label: 'Pengeluaran',
                    data: chartPengeluaran,
                    borderColor: '#ef4444',
                    backgroundColor: 'rgba(239, 68, 68, 0.12)',
                    fill: true,
                    tension: 0.35,
                    borderWidth: 2,
                    pointRadius: 2,
                    pointHoverRadius: 4,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        color: textColor,
                        usePointStyle: true,
                        boxWidth: 8,
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const value = context.raw || 0;
                            return context.dataset.label + ': Rp ' + Number(value).toLocaleString('id-ID');
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: {
                        color: gridColor,
                    },
                    ticks: {
                        color: textColor,
                    },
                    title: {
                        display: true,
                        text: 'Tanggal',
                        color: textColor,
                    }
                },
                y: {
                    beginAtZero: true,
                    grid: {
                        color: gridColor,
                    },
                    ticks: {
                        color: textColor,
                        callback: function(value) {
                            return 'Rp ' + Number(value).toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });
}
</script>

</body>
</html>
