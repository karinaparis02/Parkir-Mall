<?php
include "auth.php";
include "../config/koneksi.php";
include "../assets/header.php";
include "../assets/sidebar.php";

/* ============================================================
   LOGIKA PENGAMBILAN DATA GRAFIK (7 HARI TERAKHIR)
   ============================================================ */
$label_tgl = [];
$data_pendapatan = [];

for ($i = 6; $i >= 0; $i--) {
    $tgl = date('Y-m-d', strtotime("-$i days"));
    $label_tgl[] = date('d M', strtotime($tgl));
    
    // Query: Menghitung total biaya dari kendaraan yang keluar pada tanggal tersebut
    $sql = "SELECT SUM(biaya) as total FROM parkir WHERE DATE(jam_keluar) = '$tgl'";
    $query_grafik = mysqli_query($koneksi, $sql);
    
    if ($query_grafik) {
        $res = mysqli_fetch_assoc($query_grafik);
        $data_pendapatan[] = (int)($res['total'] ?? 0);
    } else {
        $data_pendapatan[] = 0;
    }
}

/* ============================================================
   STATISTIK RINGKAS
   ============================================================ */
$jml_petugas = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM petugas"));
$jml_tarif = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tarif"));
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    .admin-card {
        border: none;
        border-radius: 20px;
        transition: all 0.3s ease;
        background: #ffffff;
    }
    .admin-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.08) !important;
    }
    .icon-circle {
        width: 50px;
        height: 50px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
</style>

<div class="main-content">
    <div class="container-fluid">
        
        <div class="mb-4">
            <h4 class="fw-bold mb-1">Admin Control Center</h4>
            <p class="text-muted small">Panel kendali pusat untuk manajemen sistem dan konfigurasi Parkly.</p>
        </div>

        <div class="card admin-card border-0 shadow-sm p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-graph-up text-primary me-2"></i>Tren Pendapatan (7 Hari Terakhir)
                </h6>
                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">
                    <i class="bi bi-arrow-repeat me-1"></i> Terupdate Otomatis
                </span>
            </div>
            <div style="height: 300px; width: 100%;">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card admin-card p-4 shadow-sm h-100">
                    <div class="icon-circle bg-primary-subtle text-primary mb-3">
                        <i class="bi bi-cash-stack fs-4"></i>
                    </div>
                    <h5 class="fw-bold">Tarif Parkir</h5>
                    <p class="text-muted small">Sesuaikan biaya parkir per jam untuk berbagai jenis kendaraan.</p>
                    <div class="mt-auto pt-3 border-top">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="small text-muted">Konfigurasi:</span>
                            <span class="badge bg-light text-dark"><?= $jml_tarif ?> Kategori</span>
                        </div>
                        <a href="tarif.php" class="btn btn-primary w-100 rounded-pill fw-bold shadow-sm">Buka Pengaturan</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card admin-card p-4 shadow-sm h-100">
                    <div class="icon-circle bg-warning-subtle text-warning mb-3">
                        <i class="bi bi-people fs-4"></i>
                    </div>
                    <h5 class="fw-bold">Data Petugas</h5>
                    <p class="text-muted small">Kelola hak akses dan akun petugas yang beroperasi di lapangan.</p>
                    <div class="mt-auto pt-3 border-top">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="small text-muted">Total Akun:</span>
                            <span class="badge bg-light text-dark"><?= $jml_petugas ?> Petugas</span>
                        </div>
                        <a href="user.php" class="btn btn-warning text-white w-100 rounded-pill fw-bold shadow-sm">Kelola Petugas</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card admin-card p-4 shadow-sm h-100">
                    <div class="icon-circle bg-dark-subtle text-dark mb-3">
                        <i class="bi bi-journal-text fs-4"></i>
                    </div>
                    <h5 class="fw-bold">Log Aktivitas</h5>
                    <p class="text-muted small">Monitor riwayat sistem dan perubahan data penting secara berkala.</p>
                    <div class="mt-auto pt-3 border-top">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="small text-muted">Status:</span>
                            <span class="text-success small fw-bold"><i class="bi bi-check-circle-fill"></i> Sistem Normal</span>
                        </div>
                        <a href="log.php" class="btn btn-dark w-100 rounded-pill fw-bold shadow-sm">Lihat Log</a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    const ctx = document.getElementById('revenueChart').getContext('2d');
    
    // Gradien untuk mempercantik grafik
    const gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(52, 58, 235, 0.2)');
    gradient.addColorStop(1, 'rgba(52, 58, 235, 0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode($label_tgl) ?>,
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: <?= json_encode($data_pendapatan) ?>,
                borderColor: '#343aeb',
                backgroundColor: gradient,
                fill: true,
                tension: 0.4,
                borderWidth: 3,
                pointRadius: 5,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#343aeb',
                pointBorderWidth: 2,
                pointHoverRadius: 7
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1e1e2f',
                    titleFont: { size: 14 },
                    bodyFont: { size: 13 },
                    padding: 12,
                    cornerRadius: 10,
                    displayColors: false,
                    callbacks: {
                        label: function(context) {
                            return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#f1f5f9' },
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + (value/1000) + 'k';
                        }
                    }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });
</script>

<?php include "../assets/footer.php"; ?>