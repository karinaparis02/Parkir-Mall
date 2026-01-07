<?php
include "../config/koneksi.php";
$id = $_GET['id'];
$q = mysqli_query($koneksi, "SELECT p.*, k.nomor_polisi, k.jenis_kendaraan FROM parkir p 
                             JOIN kendaraan k ON p.id_kendaraan = k.id_kendaraan 
                             WHERE p.id_parkir = '$id'");
$d = mysqli_fetch_assoc($q);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Struk Parkir - <?= $d['nomor_polisi'] ?></title>
    <style>
        body { font-family: 'Courier New', monospace; width: 300px; padding: 20px; }
        .divider { border-top: 1px dashed #000; margin: 10px 0; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">
    <div class="text-center">
        <strong>PARKLY SYSTEM</strong><br>
        Mall Center Jakarta<br>
        <small><?= date('d/m/Y H:i:s') ?></small>
    </div>
    
    <div class="divider"></div>
    
    <table>
        <tr><td>Nopol</td><td>: <?= strtoupper($d['nomor_polisi']) ?></td></tr>
        <tr><td>Jenis</td><td>: <?= $d['jenis_kendaraan'] ?></td></tr>
        <tr><td>Masuk</td><td>: <?= date('H:i', strtotime($d['jam_masuk'])) ?></td></tr>
        <tr><td>Keluar</td><td>: <?= date('H:i', strtotime($d['jam_keluar'])) ?></td></tr>
    </table>
    
    <div class="divider"></div>
    
    <div class="text-right">
        <strong>TOTAL : Rp <?= number_format($d['biaya'], 0, ',', '.') ?></strong>
    </div>
    
    <div class="divider"></div>
    <div class="text-center">
        <small>Terima Kasih Atas Kunjungan Anda<br>Simpan struk sebagai bukti pembayaran</small>
    </div>

    <div class="no-print" style="margin-top: 20px;">
        <a href="keluar.php"><button style="width: 100%; padding: 10px; cursor: pointer;">Kembali ke Dashboard</button></a>
    </div>
</body>
</html>