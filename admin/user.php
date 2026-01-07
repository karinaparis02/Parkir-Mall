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
    }
    .avatar-circle {
        width: 35px;
        height: 35px;
        background-color: #e2e8f0;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        color: #64748b;
    }
</style>

<div class="main-content">
    <div class="container-fluid">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">Manajemen Petugas</h4>
                <p class="text-muted small">Kelola akun administrator dan petugas operasional lapangan.</p>
            </div>
            <button class="btn btn-primary rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahPetugas">
                <i class="bi bi-person-plus me-2"></i>Tambah Petugas
            </button>
        </div>

        <div class="card card-soft border-0 shadow-sm p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th class="border-0 ps-3">User</th>
                            <th class="border-0">Username</th>
                            <th class="border-0">Role / Hak Akses</th>
                            <th class="border-0 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    // Query data petugas
                    $q = mysqli_query($koneksi, "SELECT id_petugas, username, role FROM petugas");
                    
                    if(mysqli_num_rows($q) == 0) {
                        echo "<tr><td colspan='4' class='text-center text-muted py-5'>Belum ada data petugas yang terdaftar.</td></tr>";
                    }

                    while($d = mysqli_fetch_assoc($q)){
                        $initial = strtoupper(substr($d['username'], 0, 1));
                    ?>
                    <tr>
                        <td class="ps-3">
                            <div class="avatar-circle"><?= $initial ?></div>
                        </td>
                        <td class="fw-bold text-dark"><?= $d['username'] ?></td>
                        <td>
                            <span class="badge rounded-pill <?= $d['role'] == 'admin' ? 'bg-primary-subtle text-primary' : 'bg-info-subtle text-info' ?> px-3 py-2">
                                <i class="bi <?= $d['role'] == 'admin' ? 'bi-shield-lock' : 'bi-person' ?> me-1"></i>
                                <?= ucfirst($d['role']) ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="btn-group">
                                <a href="proses_hapus_petugas.php?id=<?= $d['id_petugas'] ?>" 
                                   class="btn btn-sm btn-outline-danger border-0" 
                                   onclick="return confirm('Apakah Anda yakin ingin menghapus petugas <?= $d['username'] ?>?')">
                                    <i class="bi bi-trash fs-5"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambahPetugas" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="fw-bold">Tambah Petugas Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="proses_petugas.php" method="POST">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">USERNAME</label>
                        <input type="text" name="username" class="form-control rounded-3" placeholder="Masukkan username" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">PASSWORD</label>
                        <input type="password" name="password" class="form-control rounded-3" placeholder="********" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">ROLE</label>
                        <select name="role" class="form-select rounded-3" required>
                            <option value="petugas">Petugas Lapangan</option>
                            <option value="admin">Administrator</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 pb-4 px-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="tambah" class="btn btn-primary rounded-pill px-4 shadow-sm">Simpan Akun</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include "../assets/footer.php"; ?>