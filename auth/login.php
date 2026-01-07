<?php
session_start();
include "../config/koneksi.php"; 

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    $query = mysqli_query($koneksi, "SELECT * FROM petugas WHERE username='$username' AND password='$password'");
    
    if (mysqli_num_rows($query) === 1) {
        $data = mysqli_fetch_assoc($query);
        
        $_SESSION['login'] = true;
        $_SESSION['username'] = $data['username'];
        $_SESSION['role'] = $data['role'];

        // Gunakan JavaScript sebagai alternatif jika header PHP gagal redirect
        if ($data['role'] == 'admin') {
            echo "<script>window.location.href='../admin/index.php';</script>";
        } else {
            echo "<script>window.location.href='../index.php';</script>";
        }
        exit;
    } else {
        echo "<script>alert('Username atau Password Salah!'); window.location.href='login.php';</script>";
    }
}
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Parkly</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { background: #f4f7f6; font-family: 'Inter', sans-serif; }
        .login-card { border: none; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .btn-primary { background: #343aeb; border: none; padding: 12px; border-radius: 12px; font-weight: 600; }
        .form-control { border-radius: 12px; padding: 12px; background: #f8f9fa; border: 1px solid #eee; }
    </style>
</head>
<body class="d-flex justify-content-center align-items-center vh-100">

<div class="card login-card p-5" style="width:400px">
    <div class="text-center mb-4">
        <h3 class="fw-bold text-primary">Parkly.</h3>
        <p class="text-muted">Sistem Manajemen Parkir Mall</p>
    </div>

    <?php if(isset($error)): ?>
        <div class="alert alert-danger py-2 small text-center">Username atau password salah!</div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <label class="form-label small fw-bold">Username</label>
            <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autofocus>
        </div>
        <div class="mb-4">
            <label class="form-label small fw-bold">Password</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>
        <button name="login" type="submit" class="btn btn-primary w-100 mb-3">Login ke Sistem</button>
    </form>
</div>

</body>
</html>