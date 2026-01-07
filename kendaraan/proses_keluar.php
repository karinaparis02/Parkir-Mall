<?php
include "../config/koneksi.php";

/* 1. VALIDASI ID */
if(!isset($_GET['id'])){
    header("Location: keluar.php");
    exit;
}

$id = mysqli_real_escape_string($koneksi, $_GET['id']);

/* 2. AMBIL DATA PARKIR & TARIF (JOIN 3 TABEL SEKALIGUS) */
// Catatan: Saya menyesuaikan nama kolom biaya_per_jam/tarif_per_jam sesuai revisi tarif sebelumnya
$q = mysqli_query($koneksi,"
    SELECT p.id_parkir, p.jam_masuk, k.nomor_polisi, k.jenis_kendaraan, t.biaya_per_jam
    FROM parkir p
    JOIN kendaraan k ON p.id_kendaraan = k.id_kendaraan
    JOIN tarif t ON k.jenis_kendaraan = t.jenis_kendaraan
    WHERE p.id_parkir = '$id'
");

if(mysqli_num_rows($q) == 0){
    header("Location: keluar.php?status=error_data_tidak_ditemukan");
    exit;
}

$d = mysqli_fetch_assoc($q);

/* 3. HITUNG DURASI & BIAYA */
$awal  = strtotime($d['jam_masuk']);
$akhir = time(); // Waktu sekarang
$diff  = $akhir - $awal;

// Menggunakan ceil agar 1 jam 1 menit tetap dihitung 2 jam (Standar Mall)
$lama_jam = ceil($diff / 3600);
if($lama_jam < 1) $lama_jam = 1;

$biaya = $lama_jam * $d['biaya_per_jam'];

/* 4. UPDATE DATA PARKIR */
$update = mysqli_query($koneksi,"
    UPDATE parkir 
    SET jam_keluar = NOW(), 
        biaya = '$biaya' 
    WHERE id_parkir = '$id'
");

/* 5. REDIRECT DENGAN STRUK (PENYELESAIAN MANIS) */
if($update) {
    // Kita arahkan ke halaman struk sebelum kembali ke daftar
    header("Location: struk_pembayaran.php?id=$id");
} else {
    header("Location: keluar.php?status=gagal_update");
}
exit;