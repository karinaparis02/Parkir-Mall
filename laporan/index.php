<?php
include "../config/koneksi.php";
include "../assets/header.php";
include "../assets/sidebar.php";
?>

<div class="main-content">
    <div class="container-fluid">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">Laporan Parkir</h4>
                <p class="text-muted small">Data riwayat kendaraan masuk dan keluar secara real-time.</p>
            </div>
            <button onclick="window.print()" class="btn btn-white shadow-sm border rounded-pill px-4">
                <i class="bi bi-printer me-2"></i> Cetak Laporan
            </button>
        </div>

        <div class="card card-soft shadow-sm p-4">
            <h5 class="fw-bold mb-4">Riwayat Parkir Kendaraan</h5>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">No</th>
                            <th>No Polisi</th>
                            <th>Jenis</th>
                            <th>Jam Masuk</th>
                            <th>Jam Keluar</th>
                            <th class="text-end pe-3">Biaya</th>
                        </tr>
                    </thead>
                    <tbody>

                    <?php
                    $no = 1;
                    $q = mysqli_query($koneksi,"
                        SELECT k.nomor_polisi,
                               k.jenis_kendaraan,
                               p.jam_masuk,
                               p.jam_keluar,
                               p.biaya
                        FROM parkir p
                        JOIN kendaraan k ON p.id_kendaraan = k.id_kendaraan
                        ORDER BY p.jam_masuk DESC
                    ");

                    if(mysqli_num_rows($q) == 0){
                        echo "<tr><td colspan='6' class='text-center py-5 text-muted'>Data laporan belum tersedia</td></tr>";
                    }

                    while($d = mysqli_fetch_assoc($q)){
                    ?>
                        <tr>
                            <td class="ps-3"><?= $no++ ?></td>
                            <td><span class="fw-bold text-dark"><?= strtoupper($d['nomor_polisi']) ?></span></td>
                            <td>
                                <span class="badge rounded-pill <?= $d['jenis_kendaraan']=='Mobil' ? 'bg-primary-subtle text-primary' : 'bg-warning-subtle text-warning-emphasis' ?> px-3">
                                    <?= $d['jenis_kendaraan'] ?>
                                </span>
                            </td>
                            <td class="small"><?= date('d/m/Y H:i', strtotime($d['jam_masuk'])) ?></td>
                            <td class="small text-muted">
                                <?= $d['jam_keluar'] ? date('d/m/Y H:i', strtotime($d['jam_keluar'])) : '<span class="badge bg-light text-secondary">Masih Parkir</span>' ?>
                            </td>
                            <td class="text-end pe-3 fw-bold text-primary">
                                <?= $d['biaya'] ? 'Rp '.number_format($d['biaya'], 0, ',', '.') : '-' ?>
                            </td>
                        </tr>
                    <?php } ?>

                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<?php include "../assets/footer.php"; ?>