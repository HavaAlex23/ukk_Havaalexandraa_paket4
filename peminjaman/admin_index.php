<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

// statistik
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users"));
$buku = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM buku"));
$pinjam = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman"));

// data peminjaman
$data = mysqli_query($conn, "
SELECT peminjaman.*, buku.judul, users.username
FROM peminjaman
JOIN buku ON buku.id = peminjaman.buku_id
JOIN users ON users.id = peminjaman.user_id
ORDER BY peminjaman.id DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pengguna - Admin Dashboard</title>
    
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
            padding: 30px 20px;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
        }

        /* Page Header */
        .page-header {
            margin-bottom: 30px;
        }

        .page-header h1 {
            font-size: 32px;
            color: #1e293b;
            font-weight: 700;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .page-header p {
            color: #64748b;
            font-size: 15px;
        }

        /* Statistics Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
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
            top: -30px;
            right: -30px;
            width: 120px;
            height: 120px;
            background: var(--card-color);
            opacity: 0.08;
            border-radius: 50%;
        }

        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.12);
        }

        .stat-card.user {
            --card-color: #3b82f6;
        }

        .stat-card.buku {
            --card-color: #10b981;
        }

        .stat-card.pinjam {
            --card-color: #f59e0b;
        }

        .stat-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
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
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .stat-content h3 {
            font-size: 14px;
            color: #64748b;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        .stat-content h2 {
            font-size: 36px;
            color: #1e293b;
            font-weight: 700;
            margin: 0;
        }

        .stat-footer {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #e2e8f0;
            color: #64748b;
            font-size: 13px;
        }

        /* Section Header */
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .section-header h2 {
            font-size: 24px;
            color: #1e293b;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Table Card */
        .table-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            border: 1px solid #e2e8f0;
            margin-bottom: 30px;
        }

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        thead {
            background: linear-gradient(135deg, #334155 0%, #475569 100%);
        }

        th {
            padding: 16px;
            text-align: left;
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 0.5px;
            border: none;
        }

        tbody tr {
            border-bottom: 1px solid #e2e8f0;
            transition: all 0.2s ease;
        }

        tbody tr:hover {
            background-color: #f8fafc;
            transform: scale(1.002);
        }

        tbody tr:last-child {
            border-bottom: none;
        }

        td {
            padding: 16px;
            color: #475569;
            border: none;
            vertical-align: middle;
        }

        /* Number column */
        td:first-child {
            font-weight: 600;
            color: #64748b;
            width: 60px;
            text-align: center;
        }

        /* Username styling */
        .username {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 12px;
        }

        /* Book title */
        .book-title {
            font-weight: 600;
            color: #1e293b;
        }

        /* Date styling */
        .date {
            color: #64748b;
            font-size: 14px;
        }

        /* Status Badge */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: capitalize;
        }

        .status-dipinjam {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            color: #92400e;
            border: 1px solid #fbbf24;
        }

        .status-dikembalikan {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            color: #065f46;
            border: 1px solid #10b981;
        }

        .status-badge .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
        }

        .status-dipinjam .dot {
            background: #f59e0b;
            box-shadow: 0 0 6px rgba(245, 158, 11, 0.6);
            animation: pulse 2s infinite;
        }

        .status-dikembalikan .dot {
            background: #10b981;
        }

        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.5;
            }
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }

        .empty-state .icon {
            font-size: 64px;
            margin-bottom: 20px;
            opacity: 0.5;
        }

        .empty-state h3 {
            color: #475569;
            margin-bottom: 10px;
        }

        .empty-state p {
            color: #94a3b8;
            font-size: 14px;
        }

        /* Button */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            background: linear-gradient(135deg, #64748b 0%, #475569 100%);
            color: white;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(100, 116, 139, 0.25);
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(100, 116, 139, 0.35);
        }

        .footer-actions {
            display: flex;
            justify-content: center;
            padding-top: 10px;
        }

        /* Responsive */
        @media screen and (max-width: 768px) {
            body {
                padding: 20px 10px;
            }

            .page-header h1 {
                font-size: 26px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .section-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .section-header h2 {
                font-size: 20px;
            }

            table {
                font-size: 14px;
            }

            th, td {
                padding: 12px 8px;
            }

            .username {
                flex-direction: column;
                align-items: flex-start;
                gap: 5px;
            }

            .user-avatar {
                width: 28px;
                height: 28px;
                font-size: 11px;
            }
        }

        /* Animation */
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
            opacity: 0;
        }

        .stat-card:nth-child(1) { animation-delay: 0.1s; }
        .stat-card:nth-child(2) { animation-delay: 0.2s; }
        .stat-card:nth-child(3) { animation-delay: 0.3s; }

        .table-card {
            animation: fadeInUp 0.5s ease 0.4s forwards;
            opacity: 0;
        }
    </style>
</head>
<body>

    <div class="container">
        <!-- Page Header -->
        <div class="page-header">
            <h1>
                <span>📊</span>
                Data Pengguna & Peminjaman
            </h1>
            <p>Statistik dan informasi lengkap pengguna dan peminjaman buku</p>
        </div>

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <!-- Total User Card -->
            <div class="stat-card user">
                <div class="stat-header">
                    <div class="stat-icon">👥</div>
                    <div class="stat-content">
                        <h3>Total User</h3>
                        <h2><?= $user['total']; ?></h2>
                    </div>
                </div>
                <div class="stat-footer">
                    Total pengguna terdaftar
                </div>
            </div>

            <!-- Total Buku Card -->
            <div class="stat-card buku">
                <div class="stat-header">
                    <div class="stat-icon">📚</div>
                    <div class="stat-content">
                        <h3>Total Buku</h3>
                        <h2><?= $buku['total']; ?></h2>
                    </div>
                </div>
                <div class="stat-footer">
                    Total koleksi buku perpustakaan
                </div>
            </div>

            <!-- Total Peminjaman Card -->
            <div class="stat-card pinjam">
                <div class="stat-header">
                    <div class="stat-icon">📋</div>
                    <div class="stat-content">
                        <h3>Total Peminjaman</h3>
                        <h2><?= $pinjam['total']; ?></h2>
                    </div>
                </div>
                <div class="stat-footer">
                    Total transaksi peminjaman
                </div>
            </div>
        </div>

        <!-- Section Header -->
        <div class="section-header">
            <h2>
                <span>📄</span>
                Data Peminjaman
            </h2>
        </div>

        <!-- Table -->
        <div class="table-card">
            <div class="table-container">
                <?php if (mysqli_num_rows($data) > 0) : ?>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>User</th>
                            <th>Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php 
                        $no = 1;
                        mysqli_data_seek($data, 0);
                        while($row = mysqli_fetch_assoc($data)) : 
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>
                                <div class="username">
                                    <div class="user-avatar">
                                        <?= strtoupper(substr($row['username'], 0, 1)) ?>
                                    </div>
                                    <span><?= htmlspecialchars($row['username']) ?></span>
                                </div>
                            </td>
                            <td>
                                <span class="book-title"><?= htmlspecialchars($row['judul']) ?></span>
                            </td>
                            <td>
                                <span class="date"><?= date('d M Y', strtotime($row['tanggal_pinjam'])) ?></span>
                            </td>
                            <td>
                                <?php if ($row['status'] == 'dipinjam') : ?>
                                    <span class="status-badge status-dipinjam">
                                        <span class="dot"></span>
                                        <span>Dipinjam</span>
                                    </span>
                                <?php else : ?>
                                    <span class="status-badge status-dikembalikan">
                                        <span class="dot"></span>
                                        <span>Dikembalikan</span>
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php else : ?>
                <div class="empty-state">
                    <div class="icon">📭</div>
                    <h3>Belum Ada Data Peminjaman</h3>
                    <p>Belum ada transaksi peminjaman buku yang tercatat</p>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Footer Actions -->
        <div class="footer-actions">
            <a class="btn" href="../dashboard_admin.php">
                <span>←</span>
                <span>Kembali ke Dashboard</span>
            </a>
        </div>
    </div>

</body>
</html>
