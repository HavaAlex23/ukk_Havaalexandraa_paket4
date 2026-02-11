<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

$data = mysqli_query($conn, "SELECT * FROM buku");

$dashboard = ($_SESSION['role'] == 'admin')
    ? "../dashboard_admin.php"
    : "../dashboard.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku - Sistem Perpustakaan</title>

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

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }

        h2 {
            font-size: 28px;
            color: #1e293b;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .button-group {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .btn-dashboard {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);
        }

        .btn-dashboard:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.35);
        }

        .btn-add {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.25);
        }

        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(59, 130, 246, 0.35);
        }

        /* Table Card */
        .table-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            border: 1px solid #e2e8f0;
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
            transform: scale(1.005);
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

        /* Stock badge */
        .stock-badge {
            display: inline-block;
            padding: 6px 12px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            box-shadow: 0 2px 6px rgba(16, 185, 129, 0.2);
        }

        /* Action buttons */
        .action-buttons {
            display: flex;
            gap: 8px;
            align-items: center;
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

        /* Empty state */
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

        /* Info box */
        .info-box {
            background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
            border-left: 4px solid #10b981;
            padding: 16px 20px;
            border-radius: 8px;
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
            color: #065f46;
            font-size: 14px;
            font-weight: 500;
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

            h2 {
                font-size: 24px;
            }

            .button-group {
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

            .action-buttons {
                flex-direction: column;
                gap: 5px;
            }

            .btn-action {
                width: 100%;
                justify-content: center;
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
    </style>
</head>
<body>

    <div class="container">
        <div class="header">
            <h2>
                <span>📚</span>
                Data Buku
            </h2>

            <div class="button-group">
                <a href="<?= $dashboard ?>" class="btn btn-dashboard">
                    <span>←</span>
                    <span>Dashboard</span>
                </a>

                <?php if ($_SESSION['role'] == 'admin') : ?>
                    <a href="tambah.php" class="btn btn-add">
                        <span>+</span>
                        <span>Tambah Buku</span>
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($_SESSION['role'] == 'admin') : ?>
        <div class="info-box">
            <span class="icon">ℹ️</span>
            <p>Anda dapat mengelola data buku dengan menambah, mengedit, atau menghapus data</p>
        </div>
        <?php endif; ?>

        <div class="table-card">
            <div class="table-container">
                <?php if (mysqli_num_rows($data) > 0) : ?>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Penerbit</th>
                            <th>Tahun</th>
                            <th>Stok</th>

                            <?php if ($_SESSION['role'] == 'admin') : ?>
                                <th>Aksi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>

                    <tbody>
                        <?php 
                        $no = 1; 
                        mysqli_data_seek($data, 0); // Reset pointer
                        while($row = mysqli_fetch_assoc($data)) : 
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><strong><?= htmlspecialchars($row['judul']) ?></strong></td>
                            <td><?= htmlspecialchars($row['penulis']) ?></td>
                            <td><?= htmlspecialchars($row['penerbit']) ?></td>
                            <td><?= $row['tahun'] ?></td>
                            <td>
                                <span class="stock-badge"><?= $row['stok'] ?></span>
                            </td>

                            <?php if ($_SESSION['role'] == 'admin') : ?>
                            <td>
                                <div class="action-buttons">
                                    <a class="btn-action edit" href="edit.php?id=<?= $row['id'] ?>">
                                        <span>✏️</span>
                                        <span>Edit</span>
                                    </a>
                                    <a class="btn-action hapus" href="hapus.php?id=<?= $row['id'] ?>"
                                       onclick="return confirm('Yakin ingin menghapus buku ini?')">
                                        <span>🗑️</span>
                                        <span>Hapus</span>
                                    </a>
                                </div>
                            </td>
                            <?php endif; ?>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php else : ?>
                <div class="empty-state">
                    <div class="icon">📭</div>
                    <h3>Belum Ada Data Buku</h3>
                    <p>Data buku masih kosong. Silakan tambahkan buku terlebih dahulu.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</body>
</html>
