<?php
session_start(); // Wajib untuk mengambil data user yang login
include "../config/koneksi.php";

if (isset($_POST['update'])) {
    $id = mysqli_real_escape_string($koneksi, $_POST['id_tarif']);
    $biaya = mysqli_real_escape_string($koneksi, $_POST['biaya_per_jam']);
    $user_login = $_SESSION['username'];

    // 1. Jalankan Update Tarif
    $query = mysqli_query($koneksi, "UPDATE tarif SET biaya_per_jam = '$biaya' WHERE id_tarif = '$id'");

    if ($query) {
        // 2. Ambil nama jenis kendaraan untuk keterangan log yang lebih jelas
        $q_jenis = mysqli_query($koneksi, "SELECT jenis_kendaraan FROM tarif WHERE id_tarif = '$id'");
        $d_jenis = mysqli_fetch_assoc($q_jenis);
        $jenis = $d_jenis['jenis_kendaraan'];

        // 3. Simpan Aktivitas ke Log
        $ket = "Mengubah tarif $jenis menjadi Rp " . number_format($biaya, 0, ',', '.');
        mysqli_query($koneksi, "INSERT INTO log_aktivitas (username, aktivitas, kategori) VALUES ('$user_login', '$ket', 'Tarif')");

        header("Location: tarif.php?status=success");
    } else {
        header("Location: tarif.php?status=failed");
    }
    exit;
}
?>