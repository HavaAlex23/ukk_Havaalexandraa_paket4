<?php 
session_start();
include "config/database.php";

// cek login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// cek role
if ($_SESSION['role'] != 'admin') {
    echo "<script>
        alert('Akses ditolak! Halaman khusus admin.');
        window.location='login.php';
    </script>";
    exit;
}

// ambil data user anggota
$users = mysqli_query($conn, "SELECT * FROM users WHERE role='anggota'");

// statistik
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
    <title>Dashboard Admin - Sistem Perpustakaan</title>
    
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

        /* Sidebar */
        .sidebar {
            width: 260px;
            height: 100vh;
            background: linear-gradient(180deg, #1e293b 0%, #334155 100%);
            color: #fff;
            position: fixed;
            padding: 0;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.15);
            z-index: 1000;
            overflow-y: auto;
        }

        .sidebar-header {
            padding: 30px 20px;
            background: rgba(0, 0, 0, 0.2);
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-header h2 {
            font-size: 24px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        .sidebar-header p {
            font-size: 12px;
            opacity: 0.8;
            margin: 0;
        }

        .sidebar-menu {
            padding: 20px 10px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #fff;
            text-decoration: none;
            padding: 14px 20px;
            margin-bottom: 8px;
            border-radius: 10px;
            transition: all 0.3s ease;
            font-weight: 500;
            position: relative;
            overflow: hidden;
        }

        .sidebar a::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 4px;
            background: #10b981;
            transform: scaleY(0);
            transition: transform 0.3s ease;
        }

        .sidebar a:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(5px);
        }

        .sidebar a:hover::before {
            transform: scaleY(1);
        }

        .sidebar a.active {
            background: rgba(16, 185, 129, 0.15);
            border-left: 3px solid #10b981;
        }

        .sidebar .logout {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            margin-top: 20px;
        }

        .sidebar .logout:hover {
            background: linear-gradient(135deg, #b91c1c 0%, #991b1b 100%);
            transform: translateX(0);
        }

        /* Content */
        .content {
            margin-left: 260px;
            padding: 30px;
            min-height: 100vh;
        }

        /* Welcome Card */
        .welcome-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            border-left: 4px solid #10b981;
        }

        .welcome-card h2 {
            font-size: 28px;
            color: #1e293b;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .welcome-card p {
            color: #475569;
            font-size: 15px;
            margin-bottom: 8px;
        }

        .welcome-card b {
            color: #10b981;
        }

        /* Statistics Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: #ffffff;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--card-color) 0%, var(--card-color-light) 100%);
        }

        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.12);
        }

        .stat-card:nth-child(1) {
            --card-color: #3b82f6;
            --card-color-light: #60a5fa;
        }

        .stat-card:nth-child(2) {
            --card-color: #10b981;
            --card-color-light: #34d399;
        }

        .stat-card:nth-child(3) {
            --card-color: #f59e0b;
            --card-color-light: #fbbf24;
        }

        .stat-card:nth-child(4) {
            --card-color: #8b5cf6;
            --card-color-light: #a78bfa;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 15px;
            background: linear-gradient(135deg, var(--card-color) 0%, var(--card-color-light) 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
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

        /* Card */
        .card {
            background: #ffffff;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
            border: 1px solid #e2e8f0;
        }

        .card h3 {
            color: #1e293b;
            margin-bottom: 20px;
            font-size: 20px;
            font-weight: 700;
            padding-bottom: 15px;
            border-bottom: 3px solid #e2e8f0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card ul {
            list-style: none;
            padding: 0;
        }

        .card ul li {
            padding: 12px 0;
            color: #475569;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 500;
        }

        .card ul li::before {
            content: '✓';
            width: 24px;
            height: 24px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: bold;
            flex-shrink: 0;
            box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3);
        }

        /* Table */
        .table-container {
            overflow-x: auto;
            border-radius: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        table thead {
            background: linear-gradient(135deg, #334155 0%, #475569 100%);
        }

        table th {
            padding: 16px;
            text-align: left;
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 0.5px;
            border: none;
        }

        table tbody tr {
            border-bottom: 1px solid #e2e8f0;
            transition: all 0.2s ease;
        }

        table tbody tr:hover {
            background-color: #f8fafc;
            transform: scale(1.005);
        }

        table tbody tr:last-child {
            border-bottom: none;
        }

        table td {
            padding: 16px;
            color: #475569;
            border: none;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .btn-action {
            padding: 8px 14px;
            text-decoration: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            border: none;
            cursor: pointer;
        }

        .edit {
            background: #dbeafe;
            color: #1e40af;
            border: 1px solid #bfdbfe;
        }

        .edit:hover {
            background: #3b82f6;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(59, 130, 246, 0.3);
        }

        .hapus {
            background: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        .hapus:hover {
            background: #ef4444;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(239, 68, 68, 0.3);
        }

        /* User Info in Table */
        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 14px;
        }

        /* Mobile Toggle Button */
        .mobile-toggle {
            display: none;
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 1001;
            background: linear-gradient(135deg, #334155 0%, #475569 100%);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .mobile-toggle:hover {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #64748b;
        }

        .empty-state .icon {
            font-size: 48px;
            margin-bottom: 15px;
            opacity: 0.5;
        }

        /* Responsive Design */
        @media screen and (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .content {
                margin-left: 0;
                padding: 20px;
            }

            .mobile-toggle {
                display: block;
            }

            .welcome-card {
                padding: 20px;
                margin-top: 60px;
            }

            .welcome-card h2 {
                font-size: 22px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            table {
                font-size: 14px;
            }

            table th, table td {
                padding: 12px 8px;
            }

            .action-buttons {
                flex-direction: column;
            }

            .btn-action {
                width: 100%;
                justify-content: center;
            }
        }

        /* Overlay for mobile */
        .overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
        }

        .overlay.active {
            display: block;
        }
    </style>
</head>
<body>

    <!-- Mobile Toggle Button -->
    <button class="mobile-toggle" onclick="toggleSidebar()">☰</button>

    <!-- Overlay -->
    <div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h2>📚 PERPUSTAKAAN</h2>
            <p>Admin Dashboard</p>
        </div>
        
        <div class="sidebar-menu">
            <a href="dashboard_admin.php" class="active">
                <span>🏠</span>
                <span>Dashboard</span>
            </a>
            <a href="buku/tambah.php">
                <span>📚</span>
                <span>Tambah Buku</span>
            </a>
            <a href="buku/index.php">
                <span>📖</span>
                <span>Data Buku</span>
            </a>
            <a href="peminjaman/admin_index.php">
                <span>📋</span>
                <span>Data Peminjaman</span>
            </a>
            <a href="logout.php" class="logout">
                <span>🚪</span>
                <span>Logout</span>
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="content">

        <!-- Welcome Card -->
        <div class="welcome-card">
            <h2>Selamat Datang, Admin! 👋</h2>
            <p>Username: <b><?= $_SESSION['username']; ?></b></p>
            <p>Role: <b><?= strtoupper($_SESSION['role']); ?></b></p>
        </div>

        <!-- Statistics Cards -->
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

        <!-- Menu Admin Card -->
        <div class="card">
            <h3>
                <span>🎯</span>
                <span>Menu Admin</span>
            </h3>
            <ul>
                <li>Mengelola data buku</li>
                <li>Melihat data peminjaman buku</li>
                <li>Mengelola pengguna</li>
            </ul>
        </div>

        <!-- Data User Table -->
        <div class="card">
            <h3>
                <span>👥</span>
                <span>Data User Anggota</span>
            </h3>

            <div class="table-container">
                <?php if (mysqli_num_rows($users) > 0) : ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        mysqli_data_seek($users, 0);
                        while ($u = mysqli_fetch_assoc($users)) : 
                        ?>
                        <tr>
                            <td><?= $u['id']; ?></td>
                            <td>
                                <div class="user-info">
                                    <div class="user-avatar">
                                        <?= strtoupper(substr($u['username'], 0, 1)) ?>
                                    </div>
                                    <span><?= htmlspecialchars($u['username']); ?></span>
                                </div>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a class="btn-action edit" href="edit_user.php?id=<?= $u['id']; ?>">
                                        <span>✏️</span>
                                        <span>Edit</span>
                                    </a>
                                    <a class="btn-action hapus"
                                       href="hapus_user.php?id=<?= $u['id']; ?>"
                                       onclick="return confirm('Yakin ingin menghapus user ini?')">
                                       <span>🗑️</span>
                                       <span>Hapus</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php else : ?>
                <div class="empty-state">
                    <div class="icon">📭</div>
                    <p>Belum ada data user anggota</p>
                </div>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');
            
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
        }

        // Close sidebar when clicking on a link (mobile)
        document.querySelectorAll('.sidebar a').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth <= 768) {
                    toggleSidebar();
                }
            });
        });
    </script>

</body>
</html>
