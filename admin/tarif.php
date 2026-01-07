<?php
include "auth.php";
include "../config/koneksi.php";
include "../assets/header.php";
include "../assets/sidebar.php";

// Notifikasi Status
$status = $_GET['status'] ?? '';
?>

<style>
    /* CSS Tambahan Khusus Halaman Tarif */
    .card-soft {
        border-radius: 20px;
        border: none;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        background: #ffffff;
    }
    .table thead th {
        background-color: #f8fafc;
        color: #64748b;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        border-top: none;
        padding: 15px;
    }
    .modal-content {
        border-radius: 25px;
        border: none;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
    }
    .form-control {
        border-radius: 12px;
        padding: 12px 15px;
        border: 1px solid #e2e8f0;
        transition: 0.3s;
    }
    .form-control:focus {
        border-color: #343aeb;
        box-shadow: 0 0 0 4px rgba(52, 58, 235, 0.1);
    }
</style>

<div class="main-content">
    <div class="container-fluid">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">Pengaturan Tarif Parkir</h4>
                <p class="text-muted small">Kelola nominal biaya parkir per jam berdasarkan jenis kendaraan.</p>
            </div>
            <div class="bg-primary-subtle text-primary p-2 rounded-3">
                <i class="bi bi-gear-fill fs-4"></i>
            </div>
        </div>

        <?php if($status == 'success'): ?>
            <div class="alert alert-success alert-dismissible fade show border-0 rounded-4 mb-4 shadow-sm" role="alert">
                <div class="d-flex align-items-center">
                    <i class="bi bi-check-circle-fill fs-5 me-2"></i>
                    <span><strong>Berhasil!</strong> Data tarif parkir telah diperbarui secara sistem.</span>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="card card-soft p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th class="ps-3" style="width: 40%;">Jenis Kendaraan</th>
                            <th style="width: 40%;">Tarif / Jam</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $q = mysqli_query($koneksi, "SELECT * FROM tarif");
                        while($d = mysqli_fetch_assoc($q)){
                        ?>
                        <tr>
                            <td class="ps-3">
                                <div class="d-flex align-items-center">
                                    <div class="bg-light p-2 rounded-3 me-3 text-primary">
                                        <i class="bi <?= $d['jenis_kendaraan'] == 'Mobil' ? 'bi-car-front' : 'bi-bicycle' ?> fs-5"></i>
                                    </div>
                                    <span class="fw-bold text-dark"><?= $d['jenis_kendaraan'] ?></span>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill fs-6 fw-bold">
                                    Rp <?= number_format($d['biaya_per_jam'], 0, ',', '.') ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <button type="button" 
                                        class="btn btn-light rounded-pill px-4 fw-bold btn-edit shadow-sm border" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalEditTarif"
                                        data-id="<?= $d['id_tarif'] ?>"
                                        data-jenis="<?= $d['jenis_kendaraan'] ?>"
                                        data-biaya="<?= $d['biaya_per_jam'] ?>">
                                    <i class="bi bi-pencil-square me-1 text-primary"></i> Ubah
                                </button>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                <p class="small text-muted mb-0">* Perubahan tarif akan langsung berdampak pada perhitungan biaya kendaraan yang keluar setelah waktu update.</p>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEditTarif" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content overflow-hidden">
            <div class="modal-header border-0 pt-4 px-4 bg-light">
                <h5 class="fw-bold text-dark mb-0">Update Tarif Parkir</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="proses_tarif.php" method="POST">
                <div class="modal-body p-4">
                    <input type="hidden" name="id_tarif" id="edit-id">
                    
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted text-uppercase mb-2">Jenis Kendaraan</label>
                        <input type="text" class="form-control bg-light fw-bold border-0" id="edit-jenis" readonly>
                    </div>
                    
                    <div class="mb-2">
                        <label class="form-label small fw-bold text-muted text-uppercase mb-2">Biaya Per Jam (Rp)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 fw-bold">Rp</span>
                            <input type="number" name="biaya_per_jam" class="form-control border-start-0 ps-0 fw-bold" id="edit-biaya" required min="0">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4">
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-bold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="update" class="btn btn-primary rounded-pill px-4 shadow-sm fw-bold">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Logic sinkronisasi data ke Modal
document.querySelectorAll('.btn-edit').forEach(button => {
    button.addEventListener('click', function() {
        const id = this.getAttribute('data-id');
        const jenis = this.getAttribute('data-jenis');
        const biaya = this.getAttribute('data-biaya');

        document.getElementById('edit-id').value = id;
        document.getElementById('edit-jenis').value = jenis;
        document.getElementById('edit-biaya').value = biaya;
    });
});
</script>

<?php include "../assets/footer.php"; ?>