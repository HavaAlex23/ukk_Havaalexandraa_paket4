<?php
session_start();
include "config/database.php";

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$jml_buku = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM buku"));
$jml_user = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM users"));
$jml_pinjam = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM peminjaman WHERE status='dipinjam'"));
$jml_kembali = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM peminjaman WHERE status='dikembalikan'"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Perpustakaan</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
        }

        /* LOADER */
        #loader {
            position: fixed;
            background: white;
            width: 100%;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            gap: 20px;
        }

        .spinner {
            width: 60px;
            height: 60px;
            border: 5px solid #e0e7ff;
            border-top: 5px solid #10b981;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        .loader-text {
            color: #64748b;
            font-weight: 600;
        }

        @keyframes spin {
            100% { transform: rotate(360deg); }
        }

        /* NAVBAR */
        .navbar {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            padding: 0 25px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 70px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 20px;
            font-weight: 700;
        }

        .navbar-brand .icon {
            font-size: 28px;
        }

        .navbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 16px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 20px;
        }

        .user-avatar {
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        }

        .navbar a:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
        }

        /* HAMBURGER MENU */
        .menu-toggle {
            display: none;
            flex-direction: column;
            cursor: pointer;
            gap: 5px;
            padding: 5px;
        }

        .menu-toggle span {
            width: 25px;
            height: 3px;
            background: white;
            border-radius: 3px;
            transition: all 0.3s ease;
        }

        .menu-toggle.active span:nth-child(1) {
            transform: rotate(45deg) translate(7px, 7px);
        }

        .menu-toggle.active span:nth-child(2) {
            opacity: 0;
        }

        .menu-toggle.active span:nth-child(3) {
            transform: rotate(-45deg) translate(7px, -7px);
        }

        /* CONTAINER */
        .container {
            padding: 30px 25px;
            max-width: 1400px;
            margin: 0 auto;
        }

        /* HEADER */
        .page-header {
            margin-bottom: 30px;
        }

        .page-header h2 {
            font-size: 32px;
            color: #1e293b;
            margin-bottom: 8px;
            font-weight: 700;
        }

        .page-header p {
            color: #64748b;
            font-size: 15px;
        }

        .role-badge {
            display: inline-block;
            padding: 4px 12px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            text-transform: capitalize;
        }

        /* STATISTICS CARDS */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            border-left: 4px solid var(--card-color);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100px;
            height: 100px;
            background: var(--card-color);
            opacity: 0.05;
            border-radius: 50%;
            transform: translate(30%, -30%);
        }

        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.12);
        }

        .stat-card:nth-child(1) {
            --card-color: #3b82f6;
        }

        .stat-card:nth-child(2) {
            --card-color: #10b981;
        }

        .stat-card:nth-child(3) {
            --card-color: #f59e0b;
        }

        .stat-card:nth-child(4) {
            --card-color: #8b5cf6;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            background: var(--card-color);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .stat-card h2 {
            margin: 0;
            font-size: 36px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 8px;
        }

        .stat-card p {
            margin: 0;
            color: #64748b;
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* MENU CARD */
        .menu-card {
            background: white;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
            border-top: 4px solid #10b981;
        }

        .menu-card h3 {
            color: #1e293b;
            margin-bottom: 20px;
            font-size: 22px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .menu-list {
            list-style: none;
            padding: 0;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
        }

        .menu-item {
            margin: 0;
        }

        .menu-item a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px 20px;
            text-decoration: none;
            color: #334155;
            background: #f8fafc;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .menu-item a:hover {
            background: #10b981;
            color: white;
            transform: translateX(8px);
            border-color: #059669;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        .menu-item .icon {
            font-size: 24px;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
            border-radius: 10px;
        }

        .menu-item a:hover .icon {
            background: rgba(255, 255, 255, 0.2);
        }

        /* MOBILE MENU */
        .mobile-menu {
            display: none;
            position: fixed;
            top: 70px;
            left: 0;
            right: 0;
            background: white;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
            padding: 20px;
            z-index: 99;
            transform: translateY(-100%);
            transition: transform 0.3s ease;
        }

        .mobile-menu.active {
            transform: translateY(0);
        }

        .mobile-menu .user-info {
            background: #f8fafc;
            color: #1e293b;
            padding: 16px;
            border-radius: 12px;
            margin-bottom: 15px;
        }

        .mobile-menu .user-avatar {
            width: 40px;
            height: 40px;
        }

        .mobile-menu a {
            display: block;
            padding: 12px 16px;
            color: white;
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            text-align: center;
        }

        /* RESPONSIVE */
        @media screen and (max-width: 768px) {
            .navbar-right {
                display: none;
            }

            .menu-toggle {
                display: flex;
            }

            .mobile-menu {
                display: block;
            }

            .container {
                padding: 20px 15px;
            }

            .page-header h2 {
                font-size: 26px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .menu-list {
                grid-template-columns: 1fr;
            }

            .menu-item a:hover {
                transform: translateX(0);
            }
        }

        /* ANIMATION */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .stat-card {
            animation: fadeInUp 0.5s ease forwards;
        }

        .stat-card:nth-child(1) { animation-delay: 0.1s; }
        .stat-card:nth-child(2) { animation-delay: 0.2s; }
        .stat-card:nth-child(3) { animation-delay: 0.3s; }
        .stat-card:nth-child(4) { animation-delay: 0.4s; }

        .menu-card {
            animation: fadeInUp 0.5s ease 0.5s forwards;
            opacity: 0;
        }
    </style>
</head>
<body>

<!-- LOADING SCREEN -->
<div id="loader">
    <div class="spinner"></div>
    <div class="loader-text">Memuat Dashboard...</div>
</div>

<!-- NAVBAR -->
<div class="navbar">
    <div class="navbar-brand">
        <span class="icon">📚</span>
        <span>Sistem Perpustakaan</span>
    </div>

    <div class="navbar-right">
        <div class="user-info">
            <div class="user-avatar">
                <?= strtoupper(substr($_SESSION['username'], 0, 1)) ?>
            </div>
            <span>Halo, <strong><?= $_SESSION['username']; ?></strong></span>
        </div>
        <a href="logout.php">Logout</a>
    </div>

    <div class="menu-toggle" onclick="toggleMobileMenu()">
        <span></span>
        <span></span>
        <span></span>
    </div>
</div>

<!-- MOBILE MENU -->
<div class="mobile-menu" id="mobileMenu">
    <div class="user-info">
        <div class="user-avatar">
            <?= strtoupper(substr($_SESSION['username'], 0, 1)) ?>
        </div>
        <span>Halo, <strong><?= $_SESSION['username']; ?></strong></span>
    </div>
    <a href="logout.php">Logout</a>
</div>

<!-- CONTAINER -->
<div class="container">
    <div class="page-header">
        <h2>Dashboard</h2>
        <p>Role: <span class="role-badge"><?= $_SESSION['role']; ?></span></p>
    </div>

    <!-- STATISTICS CARDS -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">📚</div>
            <h2><?= $jml_buku ?></h2>
            <p>Total Buku</p>
        </div>

        <div class="stat-card">
            <div class="stat-icon">👥</div>
            <h2><?= $jml_user ?></h2>
            <p>Total User</p>
        </div>

        <div class="stat-card">
            <div class="stat-icon">📤</div>
            <h2><?= $jml_pinjam ?></h2>
            <p>Sedang Dipinjam</p>
        </div>

        <div class="stat-card">
            <div class="stat-icon">✅</div>
            <h2><?= $jml_kembali ?></h2>
            <p>Sudah Dikembalikan</p>
        </div>
    </div>

    <!-- MENU CARD -->
    <div class="menu-card">
        <h3>
            <span>🎯</span>
            <span>Menu Utama</span>
        </h3>
        <ul class="menu-list">
            <li class="menu-item">
                <a href="buku/index.php">
                    <span class="icon">📘</span>
                    <span>Data Buku</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="peminjaman/index.php">
                    <span class="icon">📄</span>
                    <span>Peminjaman</span>
                </a>
            </li>

            <?php if ($_SESSION['role'] == 'admin') : ?>
                <li class="menu-item">
                    <a href="user/index.php">
                        <span class="icon">👤</span>
                        <span>Data User</span>
                    </a>
                </li>
            <?php endif; ?>
        </ul>
    </div>
</div>

<script>
// Hide loader when page loads
window.addEventListener("load", function() {
    setTimeout(function() {
        document.getElementById("loader").style.display = "none";
    }, 500);
});

// Toggle mobile menu
function toggleMobileMenu() {
    const mobileMenu = document.getElementById('mobileMenu');
    const menuToggle = document.querySelector('.menu-toggle');
    
    mobileMenu.classList.toggle('active');
    menuToggle.classList.toggle('active');
}

// Close mobile menu when clicking outside
document.addEventListener('click', function(event) {
    const mobileMenu = document.getElementById('mobileMenu');
    const menuToggle = document.querySelector('.menu-toggle');
    
    if (!event.target.closest('.navbar') && mobileMenu.classList.contains('active')) {
        mobileMenu.classList.remove('active');
        menuToggle.classList.remove('active');
    }
});
</script>

</body>
</html>
