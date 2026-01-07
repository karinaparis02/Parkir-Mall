<?php
include "../config/koneksi.php";
include "../assets/header.php";
include "../assets/sidebar.php";

// Logika Pengecekan Slot
$q_aktif = mysqli_query($koneksi,"SELECT COUNT(*) AS total FROM parkir WHERE jam_keluar IS NULL");
$d_aktif = mysqli_fetch_assoc($q_aktif);
$kendaraan_aktif = $d_aktif['total'] ?? 0;
$total_slot = 60;
$sisa_slot = $total_slot - $kendaraan_aktif;
?>

<div class="main-content">
    <div class="container-fluid">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">Input Kendaraan Masuk</h4>
                <p class="text-muted small">Silakan masukkan data kendaraan untuk mencetak karcis masuk.</p>
            </div>
            <div class="bg-white px-4 py-2 rounded-4 shadow-sm border text-center">
                <small class="text-muted d-block fw-bold" style="font-size: 10px; letter-spacing: 1px;">SISA SLOT</small>
                <span class="fw-bold text-<?= ($sisa_slot <= 5) ? 'danger' : 'primary' ?> fs-5"><?= $sisa_slot ?> / <?= $total_slot ?></span>
            </div>
        </div>

        <?php if ($kendaraan_aktif >= $total_slot): ?>
            <div class="alert alert-danger border-0 shadow-sm rounded-4 p-4 d-flex align-items-center">
                <i class="bi bi-exclamation-octagon-fill fs-2 me-3"></i>
                <div>
                    <h5 class="fw-bold mb-1">Slot Parkir Penuh!</h5>
                    <p class="mb-0">Sistem tidak dapat menerima kendaraan baru sampai ada kendaraan yang keluar.</p>
                </div>
            </div>
        <?php else: ?>

            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card card-soft shadow-sm border-0 p-4 rounded-4">
                        <div class="text-center mb-4">
                            <div class="bg-primary-subtle text-primary d-inline-block p-3 rounded-circle mb-3">
                                <i class="bi bi-box-arrow-in-right fs-3"></i>
                            </div>
                            <h5 class="fw-bold">Pendaftaran Kendaraan</h5>
                        </div>

                        <form method="post" autocomplete="off">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nomor Polisi</label>
                                <input type="text" name="nopol" 
                                       class="form-control form-control-lg text-uppercase fw-bold text-center border-2" 
                                       placeholder="B 1234 ABC" 
                                       required 
                                       autofocus
                                       style="letter-spacing: 2px;">
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold">Jenis Kendaraan</label>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <input type="radio" class="btn-check" name="jenis" id="motor" value="Motor" required>
                                        <label class="btn btn-outline-primary w-100 py-3 rounded-3" for="motor">
                                            <i class="bi bi-bicycle d-block fs-4 mb-1"></i> Motor
                                        </label>
                                    </div>
                                    <div class="col-6">
                                        <input type="radio" class="btn-check" name="jenis" id="mobil" value="Mobil">
                                        <label class="btn btn-outline-primary w-100 py-3 rounded-3" for="mobil">
                                            <i class="bi bi-car-front d-block fs-4 mb-1"></i> Mobil
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid">
                                <button name="simpan" class="btn btn-primary btn-lg rounded-pill shadow-sm py-3 fw-bold">
                                    Simpan & Cetak Karcis
                                </button>
                            </div>
                        </form>

                        <?php
                        if(isset($_POST['simpan'])){
                            $nopol = strtoupper(mysqli_real_escape_string($koneksi, $_POST['nopol']));
                            $jenis = $_POST['jenis'];

                            // Simpan Data Kendaraan
                            mysqli_query($koneksi,"INSERT INTO kendaraan (nomor_polisi, jenis_kendaraan) VALUES ('$nopol','$jenis')");
                            $id_kendaraan = mysqli_insert_id($koneksi);

                            // Simpan Log Parkir
                            mysqli_query($koneksi,"INSERT INTO parkir (id_kendaraan, jam_masuk) VALUES ('$id_kendaraan', NOW())");

                            echo "
                            <div class='alert alert-success mt-4 border-0 shadow-sm rounded-3 py-3'>
                                <i class='bi bi-check-circle-fill me-2'></i> 
                                <strong>Berhasil!</strong> Kendaraan $nopol telah terdaftar.
                                <script>setTimeout(() => { window.location.href='masuk.php'; }, 2000);</script>
                            </div>";
                        }
                        ?>
                    </div>
                </div>
            </div>

        <?php endif; ?>
    </div>
</div>

<?php include "../assets/footer.php"; ?>