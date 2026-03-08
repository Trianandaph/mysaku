<?php
// Konfigurasi Database
define('DB_HOST', 'localhost');
define('DB_USER', 'webuser');
define('DB_PASS', '12345');
define('DB_NAME', 'keuangan_db');

// Membuat koneksi
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Cek koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Set charset UTF-8
mysqli_set_charset($conn, "utf8");

// Fungsi untuk mencegah SQL Injection
function escape($data) {
    global $conn;
    return mysqli_real_escape_string($conn, trim($data));
}

// Fungsi untuk format rupiah
function formatRupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

// Fungsi untuk parse rupiah (menghapus format)
function parseRupiah($rupiah) {
    // Hapus "Rp " jika ada
    $rupiah = str_replace('Rp ', '', $rupiah);
    // Hapus titik dan koma, konversi koma ke titik untuk decimal
    $rupiah = str_replace(['.', ','], ['', '.'], $rupiah);
    return floatval($rupiah);
}

// Fungsi untuk menghitung reminder batas anggaran (mendekati / melewati)
function getBudgetReminderWarnings($userId, $kategoriFilter = null, $tanggalReferensi = null, $thresholdPersen = 80) {
    global $conn;

    $warnings = [];
    $tanggalReferensi = $tanggalReferensi ?: date('Y-m-d');

    $kategoriSql = '';
    if (!empty($kategoriFilter)) {
        $kategoriAman = escape($kategoriFilter);
        $kategoriSql = " AND kategori = '$kategoriAman'";
    }

    $queryBatas = "SELECT * FROM anggaran WHERE user_id = $userId AND reminder = 1" . $kategoriSql;
    $resultBatas = mysqli_query($conn, $queryBatas);

    while ($batas = mysqli_fetch_assoc($resultBatas)) {
        $kategori = escape($batas['kategori']);

        $queryHarian = "
            SELECT SUM(nominal) as total
            FROM transaksi
            WHERE user_id = $userId
            AND kategori = '$kategori'
            AND jenis = 'pengeluaran'
            AND DATE(tanggal) = '$tanggalReferensi'
        ";
        $totalHarian = mysqli_fetch_assoc(mysqli_query($conn, $queryHarian))['total'] ?? 0;

        $queryBulanan = "
            SELECT SUM(nominal) as total
            FROM transaksi
            WHERE user_id = $userId
            AND kategori = '$kategori'
            AND jenis = 'pengeluaran'
            AND DATE_FORMAT(tanggal, '%Y-%m') = DATE_FORMAT('$tanggalReferensi', '%Y-%m')
        ";
        $totalBulanan = mysqli_fetch_assoc(mysqli_query($conn, $queryBulanan))['total'] ?? 0;

        $aturan = [
            [
                'type' => 'harian',
                'batas' => (float) $batas['batas_harian'],
                'total' => (float) $totalHarian,
            ],
            [
                'type' => 'bulanan',
                'batas' => (float) $batas['batas_bulanan'],
                'total' => (float) $totalBulanan,
            ],
        ];

        foreach ($aturan as $aturanBatas) {
            $nilaiBatas = $aturanBatas['batas'];
            $nilaiTotal = $aturanBatas['total'];

            if ($nilaiBatas <= 0) {
                continue;
            }

            $persentase = ($nilaiTotal / $nilaiBatas) * 100;
            $status = null;

            if ($persentase >= 100) {
                $status = 'melewati';
            } elseif ($persentase >= $thresholdPersen) {
                $status = 'mendekati';
            }

            if (!$status) {
                continue;
            }

            $namaKategori = $batas['kategori'];
            $jenisBatas = $aturanBatas['type'];

            if ($status === 'melewati') {
                $pesan = "Pengeluaran $jenisBatas kategori '$namaKategori' telah melewati batas " . formatRupiah($nilaiBatas) . ". Total saat ini: " . formatRupiah($nilaiTotal) . ".";
            } else {
                $pesan = "Pengeluaran $jenisBatas kategori '$namaKategori' sudah mencapai " . number_format($persentase, 0) . "% dari batas " . formatRupiah($nilaiBatas) . ". Total saat ini: " . formatRupiah($nilaiTotal) . ".";
            }

            $warnings[] = [
                'type' => $jenisBatas,
                'kategori' => $namaKategori,
                'batas' => $nilaiBatas,
                'total' => $nilaiTotal,
                'persentase' => $persentase,
                'status' => $status,
                'message' => $pesan,
            ];
        }
    }

    return $warnings;
}

// Fungsi untuk mendapatkan tanggal Indonesia
function tanggalIndo($tanggal) {
    $bulan = array(
        1 => 'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    );
    $pecahkan = explode('-', $tanggal);
    return $pecahkan[2] . ' ' . $bulan[(int)$pecahkan[1]] . ' ' . $pecahkan[0];
}

// Session start
session_start();

// Fungsi untuk check login
function checkLogin() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit();
    }
}
if (!session_id()) {
    session_start();
}
?>
