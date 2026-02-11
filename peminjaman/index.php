<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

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
    <title>Data Peminjaman - Sistem Perpustakaan</title>
    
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

        /* Header Section */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .header h2 {
            font-size: 28px;
            color: #1e293b;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .header-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .btn-pinjam {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.25);
        }

        .btn-pinjam:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(59, 130, 246, 0.35);
        }

        .btn-dashboard {
            background: linear-gradient(135deg, #64748b 0%, #475569 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(100, 116, 139, 0.25);
        }

        .btn-dashboard:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(100, 116, 139, 0.35);
        }

        .btn-kembali {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            padding: 8px 14px;
            font-size: 13px;
            box-shadow: 0 2px 6px rgba(16, 185, 129, 0.25);
        }

        .btn-kembali:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(16, 185, 129, 0.35);
        }

        /* Info Box */
        .info-box {
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            border-left: 4px solid #3b82f6;
            padding: 16px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .info-box .icon {
            font-size: 24px;
        }

        .info-box p {
            margin: 0;
            color: #1e40af;
            font-size: 14px;
            font-weight: 500;
        }

        /* Table Card */
        .table-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            border: 1px solid #e2e8f0;
            margin-bottom: 20px;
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

        /* Username column */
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

        /* Footer Actions */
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

            .header {
                flex-direction: column;
                align-items: flex-start;
            }

            .header h2 {
                font-size: 24px;
            }

            .header-actions {
                width: 100%;
            }

            .btn {
                flex: 1;
                justify-content: center;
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

            /* Stack table on very small screens */
            @media screen and (max-width: 600px) {
                .table-container {
                    font-size: 13px;
                }
            }
        }

        /* Animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .table-card {
            animation: fadeIn 0.4s ease;
        }

        /* Date styling */
        .date {
            color: #64748b;
            font-size: 14px;
        }
    </style>
</head>
<body>

    <div class="container">
        <!-- Header -->
        <div class="header">
            <h2>
                <span>📋</span>
                Data Peminjaman
            </h2>

            <div class="header-actions">
                <?php if ($_SESSION['role'] == 'anggota') : ?>
                    <a class="btn btn-pinjam" href="pilih_buku.php">
                        <span>+</span>
                        <span>Pinjam Buku</span>
                    </a>
                <?php endif; ?>
                
                <a class="btn btn-dashboard" href="../dashboard.php">
                    <span>←</span>
                    <span>Dashboard</span>
                </a>
            </div>
        </div>

        <!-- Info Box -->
        <?php if ($_SESSION['role'] == 'anggota') : ?>
        <div class="info-box">
            <span class="icon">💡</span>
            <p>Klik tombol "Pinjam Buku" untuk meminjam buku baru, dan "Kembalikan" untuk mengembalikan buku yang dipinjam</p>
        </div>
        <?php endif; ?>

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
                            <th>Aksi</th>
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
                            <td>
                                <?php if ($row['status'] == 'dipinjam' && $_SESSION['role'] == 'anggota') : ?>
                                    <a class="btn btn-kembali" href="kembali.php?id=<?= $row['id'] ?>">
                                        <span>✓</span>
                                        <span>Kembalikan</span>
                                    </a>
                                <?php else : ?>
                                    <span style="color: #94a3b8; font-size: 13px;">-</span>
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
    </div>

</body>
</html>
