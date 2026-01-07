<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<?php
$role = $_SESSION['role'] ?? 'petugas';
$current = $_SERVER['REQUEST_URI'];

/** * Fungsi Helper untuk merender daftar menu agar konsisten 
 * antara sidebar desktop dan mobile offcanvas.
 */
function renderMenuItems($current, $role) {
    ?>
    <a href="/parkir_mall/index.php" class="menu-item <?= (strpos($current,'index.php') !== false && !strpos($current,'admin')) ? 'active' : '' ?>">
        <i class="bi bi-speedometer2 me-3"></i> Dashboard
    </a>
    <a href="/parkir_mall/kendaraan/masuk.php" class="menu-item <?= strpos($current,'masuk.php') !== false ? 'active' : '' ?>">
        <i class="bi bi-box-arrow-in-right me-3"></i> Kendaraan Masuk
    </a>
    <a href="/parkir_mall/kendaraan/keluar.php" class="menu-item <?= strpos($current,'keluar.php') !== false ? 'active' : '' ?>">
        <i class="bi bi-box-arrow-left me-3"></i> Kendaraan Keluar
    </a>
    <a href="/parkir_mall/laporan/index.php" class="menu-item <?= strpos($current,'laporan') !== false ? 'active' : '' ?>">
        <i class="bi bi-file-earmark-text me-3"></i> Laporan Parkir
    </a>

    <?php if($role == 'admin'): ?>
        <div class="admin-label">Admin Control</div>
        <a href="/parkir_mall/admin/index.php" class="menu-item <?= strpos($current,'admin/index') !== false ? 'active' : '' ?>">
            <i class="bi bi-cpu me-3"></i> Admin Panel
        </a>
        <a href="/parkir_mall/admin/tarif.php" class="menu-item <?= strpos($current,'tarif.php') !== false ? 'active' : '' ?>">
            <i class="bi bi-cash-stack me-3"></i> Tarif Parkir
        </a>
        <a href="/parkir_mall/admin/user.php" class="menu-item <?= strpos($current,'user.php') !== false ? 'active' : '' ?>">
            <i class="bi bi-people me-3"></i> Manajemen Petugas
        </a>
    <?php endif; ?>

    <div class="logout-section">
        <hr style="border-top: 1px solid rgba(255,255,255,0.1); margin: 15px 20px;">
        <a href="/parkir_mall/auth/logout.php" class="menu-item text-danger">
            <i class="bi bi-box-arrow-right me-3"></i> Logout
        </a>
    </div>
    <?php
}
?>

<style>
    /* KONFIGURASI SIDEBAR DESKTOP */
    .sidebar {
        width: 260px;
        height: 100vh;
        background-color: #1e1e2d;
        position: fixed;
        top: 0;
        left: 0;
        z-index: 1000;
        padding: 20px 0;
        transition: all 0.3s;
    }

    /* OFFCANVAS MOBILE CUSTOMIZATION */
    .offcanvas {
        background-color: #1e1e2d !important;
        width: 280px !important;
    }

    .brand-logo {
        padding: 10px 25px;
        margin-bottom: 30px;
        display: block;
        text-decoration: none;
    }

    .brand-logo h4 {
        color: #ffffff !important;
        font-weight: 800;
        margin: 0;
    }

    .menu-item {
        display: flex;
        align-items: center;
        padding: 12px 25px;
        margin: 4px 15px;
        color: #a2a3b7;
        text-decoration: none;
        border-radius: 12px;
        transition: 0.3s;
        font-size: 0.9rem;
    }

    .menu-item:hover {
        background: rgba(255, 255, 255, 0.05);
        color: #ffffff;
    }

    .menu-item.active {
        background: #343aeb !important;
        color: #ffffff !important;
        box-shadow: 0 4px 15px rgba(52, 58, 235, 0.3);
    }

    .admin-label {
        font-size: 0.7rem;
        text-transform: uppercase;
        color: #494b74;
        font-weight: 700;
        margin: 25px 0 10px 40px;
        letter-spacing: 1.5px;
    }

    /* Sembunyikan sidebar asli di layar kecil */
    @media (max-width: 992px) {
        .sidebar { display: none; }
    }
</style>

<div class="sidebar d-none d-lg-block">
    <a href="#" class="brand-logo">
        <h4>🚗 Parkly</h4>
        <small class="text-muted">Parking System</small>
    </a>
    <div class="menu-list">
        <?php renderMenuItems($current, $role); ?>
    </div>
</div>

<div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="sidebarMobile" aria-labelledby="sidebarMobileLabel">
    <div class="offcanvas-header border-bottom border-secondary">
        <h5 class="offcanvas-title text-white fw-bold" id="sidebarMobileLabel">🚗 Parkly Mall</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body px-0">
        <div class="menu-list">
            <?php renderMenuItems($current, $role); ?>
        </div>
    </div>
</div>