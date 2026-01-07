<?php
include "auth.php";
include "../config/koneksi.php";
include "../assets/header.php";
include "../assets/sidebar.php";
?>

<style>
    .card-soft {
        border-radius: 20px;
        background: #ffffff;
    }
    .table thead th {
        background-color: #f8fafc;
        color: #64748b;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        padding: 15px;
        border-top: none;
    }
    .log-time {
        font-family: 'Courier New', Courier, monospace;
        font-weight: bold;
    }
    /* Timeline effect */
    .table tbody tr {
        transition: all 0.2s;
    }
    .table tbody tr:hover {
        background-color: #f1f5f9 !important;
    }
</style>

<div class="main-content">
    <div class="container-fluid">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">Log Aktivitas Sistem</h4>
                <p class="text-muted small">Memantau riwayat aktivitas pengguna untuk keamanan dan audit data.</p>
            </div>
            <a href="proses_hapus_log.php" class="btn btn-outline-danger rounded-pill px-4 shadow-sm" 
               onclick="return confirm('Apakah Anda yakin ingin menghapus seluruh riwayat aktivitas? Tindakan ini tidak dapat dibatalkan.')">
                <i class="bi bi-trash3 me-2"></i>Bersihkan Log
            </a>
        </div>

        <div class="card card-soft border-0 shadow-sm p-4">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th class="ps-3">Waktu Terjadi</th>
                            <th>Pengguna</th>
                            <th>Detail Aktivitas</th>
                            <th class="text-center">Kategori</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    // Mengambil 50 aktivitas terbaru
                    $q = mysqli_query($koneksi, "SELECT * FROM log_aktivitas ORDER BY waktu DESC LIMIT 50");
                    
                    if(mysqli_num_rows($q) == 0) {
                        echo "<tr><td colspan='4' class='text-center py-5 text-muted'>
                                <i class='bi bi-inbox fs-1 d-block mb-2'></i>
                                Belum ada rekaman aktivitas sistem.
                              </td></tr>";
                    }

                    while($d = mysqli_fetch_assoc($q)){
                        // Logika Kategori Warna
                        $badge_class = 'bg-secondary';
                        switch($d['kategori']) {
                            case 'Parkir': $badge_class = 'bg-info-subtle text-info border-info'; break;
                            case 'Tarif':  $badge_class = 'bg-success-subtle text-success border-success'; break;
                            case 'User':   $badge_class = 'bg-primary-subtle text-primary border-primary'; break;
                            case 'Sistem': $badge_class = 'bg-danger-subtle text-danger border-danger'; break;
                        }
                    ?>
                    <tr>
                        <td class="ps-3">
                            <div class="fw-bold text-dark small mb-0"><?= date('d/m/Y', strtotime($d['waktu'])) ?></div>
                            <div class="log-time text-primary small" style="font-size: 11px;"><?= date('H:i:s', strtotime($d['waktu'])) ?></div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px;">
                                    <i class="bi bi-person-fill text-muted small"></i>
                                </div>
                                <span class="fw-semibold text-dark small"><?= $d['username'] ?></span>
                            </div>
                        </td>
                        <td>
                            <span class="text-muted d-block small" style="max-width: 400px; white-space: normal;">
                                <?= $d['aktivitas'] ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="badge rounded-pill <?= $badge_class ?> px-3 py-2 border opacity-75" style="font-size: 10px;">
                                <?= strtoupper($d['kategori']) ?>
                            </span>
                        </td>
                    </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
            
            <div class="mt-3 p-3 bg-light rounded-3">
                <small class="text-muted">
                    <i class="bi bi-info-circle me-1"></i> Menampilkan 50 riwayat aktivitas terbaru. Log yang lebih lama mungkin telah diarsipkan atau dibersihkan.
                </small>
            </div>
        </div>
    </div>
</div>

<?php include "../assets/footer.php"; ?>