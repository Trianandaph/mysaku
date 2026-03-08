<?php
require_once 'config.php';

// Check login
checkLogin();

$user_id = $_SESSION['user_id'];

// Proses hapus transaksi
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['transaksi_id'])) {
    $transaksi_id = intval($_POST['transaksi_id']);
    
    // Cek apakah transaksi milik user yang login
    $query_cek = "SELECT * FROM transaksi WHERE id = $transaksi_id AND user_id = $user_id";
    $result_cek = mysqli_query($conn, $query_cek);
    
    if (mysqli_num_rows($result_cek) > 0) {
        // Hapus transaksi
        $query_delete = "DELETE FROM transaksi WHERE id = $transaksi_id AND user_id = $user_id";
        
        if (mysqli_query($conn, $query_delete)) {
            $_SESSION['message'] = 'Transaksi berhasil dihapus!';
            $_SESSION['message_type'] = 'success';
        } else {
            $_SESSION['message'] = 'Gagal menghapus transaksi: ' . mysqli_error($conn);
            $_SESSION['message_type'] = 'error';
        }
    } else {
        $_SESSION['message'] = 'Transaksi tidak ditemukan atau bukan milik Anda!';
        $_SESSION['message_type'] = 'error';
    }
    
    // Redirect kembali ke riwayat
    header('Location: riwayat.php');
    exit();
}

// Jika akses langsung, redirect ke riwayat
header('Location: riwayat.php');
exit();
