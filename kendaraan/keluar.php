<?php
include "../config/koneksi.php";
include "../assets/header.php";
include "../assets/sidebar.php";
?>

<div class="main-content">
    <div class="container-fluid">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">Kendaraan Keluar</h4>
                <p class="text-muted small">Daftar kendaraan yang saat ini masih berada di area parkir.</p>
            </div>
            <div class="search-box">
                <div class="input-group shadow-sm">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" id="cariNopol" class="form-control border-start-0" placeholder="Cari No. Polisi...">
                </div>
            </div>
        </div>

        <div class="card card-soft shadow-sm border-0 p-4 rounded-4">
            <div class="d-flex align-items-center mb-4">
                <div class="bg-warning-subtle text-warning p-2 rounded-3 me-3">
                    <i class="bi bi-car-front-fill fs-4"></i>
                </div>
                <h5 class="fw-bold mb-0">Daftar Kendaraan Aktif</h5>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle" id="tabelParkir">
                    <thead class="table-light">
                        <tr class="small text-muted text-uppercase" style="letter-spacing: 0.5px;">
                            <th class="ps-3">No</th>
                            <th>No Polisi</th>
                            <th>Jenis</th>
                            <th>Waktu Masuk</th>
                            <th>Durasi Parkir</th>
                            <th class="text-center pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>

                    <?php
                    $no = 1;
                    $q = mysqli_query($koneksi,"
                        SELECT p.id_parkir,
                               k.nomor_polisi,
                               k.jenis_kendaraan,
                               p.jam_masuk
                        FROM parkir p
                        JOIN kendaraan k ON p.id_kendaraan = k.id_kendaraan
                        WHERE p.jam_keluar IS NULL
                        ORDER BY p.jam_masuk ASC
                    ");

                    if(mysqli_num_rows($q) == 0){
                        echo "<tr><td colspan='6' class='text-center py-5 text-muted'>Tidak ada kendaraan yang sedang parkir.</td></tr>";
                    }

                    while($d = mysqli_fetch_assoc($q)){
                        // Hitung Durasi (Logika UI sederhana)
                        $awal  = new DateTime($d['jam_masuk']);
                        $akhir = new DateTime(); // Jam sekarang
                        $diff  = $awal->diff($akhir);
                        $durasi = $diff->h . " jam, " . $diff->i . " menit";
                    ?>
                        <tr>
                            <td class="ps-3 text-muted"><?= $no++ ?></td>
                            <td><span class="fw-bold text-dark fs-6"><?= strtoupper($d['nomor_polisi']) ?></span></td>
                            <td>
                                <span class="badge rounded-pill <?= $d['jenis_kendaraan']=='Mobil' ? 'bg-primary-subtle text-primary' : 'bg-warning-subtle text-warning-emphasis' ?> px-3 py-2">
                                    <i class="bi <?= $d['jenis_kendaraan']=='Mobil' ? 'bi-car-front' : 'bi-bicycle' ?> me-1"></i>
                                    <?= $d['jenis_kendaraan'] ?>
                                </span>
                            </td>
                            <td>
                                <div class="small fw-bold text-dark"><?= date('H:i', strtotime($d['jam_masuk'])) ?></div>
                                <div class="text-muted" style="font-size: 11px;"><?= date('d M Y', strtotime($d['jam_masuk'])) ?></div>
                            </td>
                            <td><small class="text-muted"><i class="bi bi-clock-history me-1"></i> <?= $durasi ?></small></td>
                            <td class="text-center">
                                <a href="proses_keluar.php?id=<?= $d['id_parkir'] ?>" 
                                   class="btn btn-warning rounded-pill px-3 fw-bold btn-sm shadow-sm"
                                   onclick="return confirm('Konfirmasi: Proses pembayaran untuk kendaraan <?= $d['nomor_polisi'] ?>?')">
                                    💰 Proses Keluar
                                </a>
                            </td>
                        </tr>
                    <?php } ?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    // Fitur filter sederhana untuk pencarian no polisi
    document.getElementById('cariNopol').addEventListener('keyup', function() {
        let filter = this.value.toUpperCase();
        let rows = document.querySelector("#tabelParkir tbody").rows;
        
        for (let i = 0; i < rows.length; i++) {
            let nopol = rows[i].cells[1].textContent;
            if (nopol.toUpperCase().indexOf(filter) > -1) {
                rows[i].style.display = "";
            } else {
                rows[i].style.display = "none";
            }      
        }
    });
</script>

<?php include "../assets/footer.php"; ?>