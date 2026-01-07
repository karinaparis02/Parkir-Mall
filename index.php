<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: auth/login.php");
    exit;
}

include "config/koneksi.php";
include "assets/header.php";
include "assets/sidebar.php";

/* ==============================
    LOGIKA STATISTIK (Backend)
================================ */
$total_slot = 60;

// Kendaraan Aktif (Sedang Parkir)
$q_aktif = mysqli_query($koneksi,"SELECT COUNT(*) AS total FROM parkir WHERE jam_keluar IS NULL");
$d_aktif = mysqli_fetch_assoc($q_aktif);
$kendaraan_aktif = $d_aktif['total'] ?? 0;

// Slot Tersisa
$slot_tersisa = max(0, $total_slot - $kendaraan_aktif);
$slot_status = ($slot_tersisa <= 0) ? ['danger', '🚫 Slot Penuh'] : (($slot_tersisa <= 5) ? ['warning', '⚠️ Hampir Penuh'] : ['success', '🟢 Slot Tersedia']);

// Masuk Hari Ini
$q_masuk = mysqli_query($koneksi,"SELECT COUNT(*) AS total FROM parkir WHERE DATE(jam_masuk) = CURDATE()");
$kendaraan_masuk = mysqli_fetch_assoc($q_masuk)['total'] ?? 0;

// Pendapatan Hari Ini
$q_uang = mysqli_query($koneksi,"SELECT SUM(biaya) AS total FROM parkir WHERE DATE(jam_keluar) = CURDATE()");
$pendapatan = mysqli_fetch_assoc($q_uang)['total'] ?? 0;
?>

<div class="main-content">
    <div class="container-fluid">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1">Dashboard Overview</h3>
                <p class="text-muted small">Halo <b><?= $_SESSION['username'] ?></b>, pantau aktivitas parkir hari ini.</p>
            </div>
            <div class="bg-white px-4 py-2 rounded-4 shadow-sm border">
                <span class="me-3 fw-bold text-dark">🕒 <span id="jam"></span></span>
                <span class="text-primary fw-bold">| <?= date('d M Y') ?></span>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card card-soft p-4 border-start border-4 border-<?= $slot_status[0] ?>">
                    <small class="text-muted fw-bold text-uppercase" style="letter-spacing: 0.5px;">Slot Tersisa</small>
                    <div class="stat-number my-2"><?= $slot_tersisa ?></div>
                    <span class="badge bg-<?= $slot_status[0] ?>-subtle text-<?= $slot_status[0] ?> rounded-pill py-2"><?= $slot_status[1] ?></span>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-soft p-4 h-100">
                    <small class="text-muted fw-bold text-uppercase">Sedang Parkir</small>
                    <div class="stat-number my-2"><?= $kendaraan_aktif ?></div>
                    <small class="text-success fw-bold"><i class="bi bi-arrow-up-right"></i> Aktif di lokasi</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-soft p-4 h-100">
                    <small class="text-muted fw-bold text-uppercase">Masuk Hari Ini</small>
                    <div class="stat-number my-2"><?= $kendaraan_masuk ?></div>
                    <small class="text-muted">Total transaksi hari ini</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-soft p-4 h-100">
                    <small class="text-muted fw-bold text-uppercase">Pendapatan</small>
                    <div class="stat-number my-2 text-primary">Rp <?= number_format($pendapatan, 0, ',', '.') ?></div>
                    <small class="text-muted">Estimasi harian</small>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="card card-soft p-4 border-0 bg-primary text-white shadow-lg overflow-hidden position-relative">
                    <div class="position-relative" style="z-index: 2;">
                        <h5 class="fw-bold mb-2">Input Kendaraan Masuk</h5>
                        <p class="small mb-4 opacity-75">Gunakan tombol ini untuk mencetak karcis baru</p>
                        <a href="kendaraan/masuk.php" class="btn btn-light rounded-pill px-4 fw-bold text-primary <?= ($slot_tersisa == 0) ? 'disabled' : '' ?>">
                            🚀 Mulai Input
                        </a>
                    </div>
                    <i class="bi bi-box-arrow-in-right position-absolute opacity-25" style="font-size: 100px; right: -10px; bottom: -20px;"></i>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card card-soft p-4 border-0 bg-warning shadow-lg overflow-hidden position-relative text-dark">
                    <div class="position-relative" style="z-index: 2;">
                        <h5 class="fw-bold mb-2">Proses Kendaraan Keluar</h5>
                        <p class="small mb-4 opacity-75">Hitung biaya dan selesaikan pembayaran</p>
                        <a href="kendaraan/keluar.php" class="btn btn-dark rounded-pill px-4 fw-bold">
                            💳 Proses Keluar
                        </a>
                    </div>
                    <i class="bi bi-box-arrow-right position-absolute opacity-25" style="font-size: 100px; right: -10px; bottom: -20px;"></i>
                </div>
            </div>
        </div>

        <div class="card card-soft p-4 border-0">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0">🚦 Aktivitas Terakhir</h5>
                <a href="laporan/index.php" class="btn btn-sm btn-outline-primary rounded-pill px-3">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr class="text-muted small">
                            <th class="border-0 ps-3">NO POLISI</th>
                            <th class="border-0">JENIS KENDARAAN</th>
                            <th class="border-0">WAKTU MASUK</th>
                            <th class="border-0 text-end pe-3">STATUS</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $q = mysqli_query($koneksi,"SELECT k.nomor_polisi, k.jenis_kendaraan, p.jam_masuk 
                         FROM parkir p JOIN kendaraan k ON p.id_kendaraan = k.id_kendaraan 
                         ORDER BY p.jam_masuk DESC LIMIT 5");
                    
                    if(mysqli_num_rows($q) == 0): ?>
                        <tr><td colspan="4" class="text-center py-5 text-muted small">Belum ada aktivitas hari ini.</td></tr>
                    <?php endif;
                    
                    while($d = mysqli_fetch_assoc($q)): ?>
                        <tr>
                            <td class="ps-3 fw-bold text-dark fs-6"><?= strtoupper($d['nomor_polisi']) ?></td>
                            <td>
                                <span class="badge rounded-pill <?= $d['jenis_kendaraan']=='Mobil' ? 'bg-primary-subtle text-primary' : 'bg-warning-subtle text-warning-emphasis' ?> px-3 py-2">
                                    <?= $d['jenis_kendaraan'] ?>
                                </span>
                            </td>
                            <td>
                                <div class="d-flex flex-column">
                                    <span class="fw-bold text-dark small"><?= date('H:i', strtotime($d['jam_masuk'])) ?></span>
                                    <span class="text-muted" style="font-size: 10px;"><?= date('d M Y', strtotime($d['jam_masuk'])) ?></span>
                                </div>
                            </td>
                            <td class="text-end pe-3">
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">
                                    <i class="bi bi-check-circle-fill me-1"></i> Parked
                                </span>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    // Update jam secara realtime
    setInterval(() => {
        document.getElementById('jam').innerHTML = new Date().toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        });
    }, 1000);
</script>

<?php include "assets/footer.php"; ?>