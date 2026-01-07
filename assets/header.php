<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include_once __DIR__ . "/../config/base_url.php";
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Parkly - Parking System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        :root {
            --sidebar-width: 260px;
            --primary-blue: #343aeb;
            --dark-bg: #1e1e2f;
        }

        body {
            background-color: #f4f7fe;
            margin: 0;
            overflow-x: hidden;
        }

        /* SIDEBAR DESKTOP */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--dark-bg);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            overflow-y: auto;
            transition: all 0.3s;
        }

        /* AREA KONTEN UTAMA */
        .main-content {
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
            padding: 30px;
            min-height: 100vh;
            transition: all 0.3s;
        }

        /* RESPONSIVE ADJUSTMENTS */
        @media (max-width: 992px) {
            .sidebar { display: none; } /* Sembunyikan sidebar desktop di HP */
            .main-content { 
                margin-left: 0; 
                width: 100%;
                padding: 20px;
                padding-top: 80px; /* Ruang untuk tombol menu */
            }
        }

        /* UI ELEMENTS (Link Sidebar) */
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 20px;
            margin: 5px 15px;
            border-radius: 12px;
            color: #cfd3ec;
            text-decoration: none;
            transition: .3s;
        }

        .sidebar-link:hover, .sidebar-link.active {
            background: var(--primary-blue);
            color: #fff !important;
            box-shadow: 0 4px 12px rgba(52, 58, 235, 0.3);
        }

        .card-soft {
            border-radius: 20px;
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.04);
            background: #fff;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-light bg-white fixed-top d-lg-none shadow-sm px-3">
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMobile">
        <span class="navbar-toggler-icon"></span>
    </button>
    <span class="navbar-brand fw-bold mb-0">Parkly Mall</span>
</nav>