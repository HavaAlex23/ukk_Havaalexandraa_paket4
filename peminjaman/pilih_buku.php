<?php
include "../config/database.php";

$buku = mysqli_query($conn, "SELECT * FROM buku WHERE stok > 0");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Buku - Sistem Perpustakaan</title>
    <style>
        /* Reset & Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #2EB62C 0%, #057a55 100%);
            min-height: 100vh;
            padding: 20px;
        }

        /* Container */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            padding: 30px;
        }

        /* Header Section */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 15px;
            padding-bottom: 20px;
            border-bottom: 3px solid #2EB62C;
        }

        .header h2 {
            font-size: 28px;
            color: #057a55;
            font-weight: 600;
        }

        /* Search Box Styles */
        .search-container {
            width: 100%;
            margin-bottom: 25px;
            position: relative;
        }

        .search-wrapper {
            position: relative;
            max-width: 500px;
            margin: 0 auto;
        }

        #searchInput {
            width: 100%;
            padding: 14px 50px 14px 20px;
            font-size: 16px;
            border: 2px solid #d1fae5;
            border-radius: 50px;
            outline: none;
            transition: all 0.3s ease;
            background-color: #f8fffe;
        }

        #searchInput:focus {
            border-color: #22c55e;
            box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.1);
            background-color: white;
        }

        #searchInput::placeholder {
            color: #9ca3af;
        }

        .search-icon {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #22c55e;
            font-size: 20px;
            pointer-events: none;
        }

        .search-results-info {
            text-align: center;
            margin-top: 10px;
            color: #6b7280;
            font-size: 14px;
        }

        /* Button Styles */
        .btn-back {
            display: inline-block;
            padding: 10px 20px;
            background-color: #10b981;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-back:hover {
            background-color: #059669;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(16, 185, 129, 0.3);
        }

        .btn-pinjam {
            display: inline-block;
            padding: 8px 16px;
            background-color: #22c55e;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-pinjam:hover {
            background-color: #16a34a;
            transform: scale(1.05);
            box-shadow: 0 3px 6px rgba(34, 197, 94, 0.4);
        }

        /* Table Wrapper */
        .table-wrapper {
            overflow-x: auto;
            border-radius: 8px;
        }

        /* Table Styles */
        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        thead {
            background: linear-gradient(135deg, #2EB62C 0%, #16a34a 100%);
            color: white;
        }

        th {
            padding: 16px;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 14px;
            letter-spacing: 0.5px;
        }

        tbody tr {
            border-bottom: 1px solid #e0e0e0;
            transition: all 0.3s ease;
        }

        tbody tr:hover {
            background-color: #f0fdf4;
            transform: scale(1.01);
        }

        tbody tr:last-child {
            border-bottom: none;
        }

        tbody tr.hidden {
            display: none;
        }

        td {
            padding: 14px 16px;
            color: #374151;
        }

        /* Stock Badge */
        .stock-badge {
            display: inline-block;
            padding: 4px 12px;
            background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
            color: white;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            box-shadow: 0 2px 4px rgba(34, 197, 94, 0.2);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #6b7280;
        }

        .empty-state p {
            font-size: 16px;
            margin-bottom: 10px;
        }

        .no-results {
            display: none;
            text-align: center;
            padding: 40px 20px;
            color: #6b7280;
        }

        .no-results.show {
            display: block;
        }

        /* Highlight search term */
        .highlight {
            background-color: #fef08a;
            padding: 2px 4px;
            border-radius: 3px;
            font-weight: 600;
        }

        /* Responsive Design */
        @media screen and (max-width: 768px) {
            .container {
                padding: 20px;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
            }

            .header h2 {
                font-size: 24px;
            }

            .btn-back {
                width: 100%;
                text-align: center;
            }

            .search-wrapper {
                max-width: 100%;
            }

            #searchInput {
                font-size: 14px;
                padding: 12px 45px 12px 15px;
            }

            table {
                font-size: 14px;
            }

            th, td {
                padding: 12px 10px;
            }

            /* Stack table on mobile */
            thead {
                display: none;
            }

            tbody tr {
                display: block;
                margin-bottom: 15px;
                border: 2px solid #d1fae5;
                border-radius: 8px;
                padding: 10px;
                background: white;
            }

            tbody tr:hover {
                border-color: #22c55e;
                box-shadow: 0 2px 8px rgba(34, 197, 94, 0.2);
            }

            tbody tr.hidden {
                display: none;
            }

            tbody td {
                display: block;
                text-align: right;
                padding: 8px;
                border-bottom: 1px solid #f0f0f0;
            }

            tbody td:last-child {
                border-bottom: none;
            }

            tbody td::before {
                content: attr(data-label);
                float: left;
                font-weight: 600;
                color: #057a55;
            }

            .btn-pinjam {
                width: 100%;
                text-align: center;
            }
        }

        @media screen and (max-width: 480px) {
            body {
                padding: 10px;
            }

            .container {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>📚 Pilih Buku</h2>
            <a href="../dashboard.php" class="btn-back">← Kembali</a>
        </div>

        <!-- Search Box -->
        <div class="search-container">
            <div class="search-wrapper">
                <input 
                    type="text" 
                    id="searchInput" 
                    placeholder="🔍 Cari judul buku atau nama penulis..."
                    autocomplete="off"
                >
                <span class="search-icon">🔍</span>
            </div>
            <div class="search-results-info" id="resultsInfo"></div>
        </div>

        <!-- No Results Message -->
        <div class="no-results" id="noResults">
            <p>📭 Tidak ada buku yang cocok dengan pencarian Anda</p>
            <p style="font-size: 14px; margin-top: 5px;">Coba kata kunci lain</p>
        </div>

        <div class="table-wrapper">
            <table id="bukuTable">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="bukuTableBody">
                    <?php if(mysqli_num_rows($buku) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($buku)) : ?>
                        <tr>
                            <td data-label="Judul"><?= htmlspecialchars($row['judul']) ?></td>
                            <td data-label="Penulis"><?= htmlspecialchars($row['penulis']) ?></td>
                            <td data-label="Stok"><span class="stock-badge"><?= $row['stok'] ?></span></td>
                            <td data-label="Aksi">
                                <a href="pinjam.php?id=<?= $row['id'] ?>" class="btn-pinjam">Pinjam</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="empty-state">
                                <p>📭 Tidak ada buku yang tersedia saat ini</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // Real-time Search Functionality
        const searchInput = document.getElementById('searchInput');
        const tableBody = document.getElementById('bukuTableBody');
        const noResults = document.getElementById('noResults');
        const resultsInfo = document.getElementById('resultsInfo');
        const allRows = tableBody.getElementsByTagName('tr');

        // Search function with debouncing for better performance
        let searchTimeout;
        searchInput.addEventListener('keyup', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(performSearch, 150);
        });

        function performSearch() {
            const searchTerm = searchInput.value.toLowerCase().trim();
            let visibleCount = 0;
            
            // Loop through all table rows
            for (let i = 0; i < allRows.length; i++) {
                const row = allRows[i];
                
                // Skip if it's empty state row
                if (row.querySelector('.empty-state')) {
                    continue;
                }
                
                // Get text content from judul and penulis columns
                const judul = row.cells[0].textContent.toLowerCase();
                const penulis = row.cells[1].textContent.toLowerCase();
                
                // Check if search term exists in judul or penulis
                if (judul.indexOf(searchTerm) > -1 || penulis.indexOf(searchTerm) > -1) {
                    row.classList.remove('hidden');
                    visibleCount++;
                } else {
                    row.classList.add('hidden');
                }
            }
            
            // Show/hide no results message
            if (visibleCount === 0 && searchTerm !== '') {
                noResults.classList.add('show');
                resultsInfo.textContent = '';
            } else {
                noResults.classList.remove('show');
                
                // Update results info
                if (searchTerm !== '') {
                    resultsInfo.textContent = `Menampilkan ${visibleCount} buku`;
                } else {
                    resultsInfo.textContent = '';
                }
            }
        }

        // Optional: Clear search on Escape key
        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                searchInput.value = '';
                performSearch();
                searchInput.blur();
            }
        });

        // Optional: Focus search on "/" key press
        document.addEventListener('keydown', function(e) {
            if (e.key === '/' && document.activeElement !== searchInput) {
                e.preventDefault();
                searchInput.focus();
            }
        });
    </script>
</body>
</html>
