<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit;
}

if ($_SESSION['role'] != 'admin') {
    echo "<script>
        alert('Hanya admin yang bisa menambahkan buku!');
        window.location='../dashboard.php';
    </script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku - Sistem Perpustakaan</title>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            min-height: 100vh;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            width: 100%;
            max-width: 600px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            padding: 40px;
            border-top: 4px solid #10b981;
        }

        .header {
            text-align: center;
            margin-bottom: 35px;
        }

        .header h2 {
            font-size: 28px;
            color: #1e293b;
            margin-bottom: 8px;
            font-weight: 700;
        }

        .header p {
            color: #64748b;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 24px;
        }

        label {
            display: block;
            font-weight: 600;
            color: #334155;
            margin-bottom: 8px;
            font-size: 14px;
        }

        label .required {
            color: #ef4444;
            margin-left: 2px;
        }

        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 15px;
            color: #1e293b;
            transition: all 0.3s ease;
            background-color: #f8fafc;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        input[type="text"]:focus,
        input[type="number"]:focus {
            outline: none;
            border-color: #10b981;
            background-color: white;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
        }

        input[type="text"]:hover,
        input[type="number"]:hover {
            border-color: #cbd5e1;
        }

        input::placeholder {
            color: #94a3b8;
        }

        .button-group {
            display: flex;
            gap: 12px;
            margin-top: 32px;
        }

        .btn {
            flex: 1;
            padding: 14px 24px;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .btn-primary {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.4);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .btn-secondary {
            background: #f1f5f9;
            color: #475569;
            border: 2px solid #e2e8f0;
        }

        .btn-secondary:hover {
            background: #e2e8f0;
            border-color: #cbd5e1;
        }

        .form-info {
            background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
            border-left: 4px solid #10b981;
            padding: 16px;
            border-radius: 8px;
            margin-bottom: 24px;
        }

        .form-info p {
            color: #065f46;
            font-size: 14px;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-info .icon {
            font-size: 18px;
        }

        /* Input dengan icon */
        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            font-size: 18px;
        }

        .input-wrapper input {
            padding-left: 45px;
        }

        /* Styling untuk number input */
        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            opacity: 1;
        }

        /* Responsive */
        @media screen and (max-width: 600px) {
            .container {
                padding: 30px 20px;
            }

            .header h2 {
                font-size: 24px;
            }

            .button-group {
                flex-direction: column-reverse;
            }

            .btn {
                width: 100%;
            }
        }

        /* Animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .container {
            animation: fadeIn 0.5s ease;
        }

        /* Focus visible untuk accessibility */
        .btn:focus-visible {
            outline: 3px solid #10b981;
            outline-offset: 2px;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="header">
            <h2>📚 Tambah Buku Baru</h2>
            <p>Lengkapi formulir di bawah ini untuk menambahkan buku ke perpustakaan</p>
        </div>

        <div class="form-info">
            <p>
                <span class="icon">ℹ️</span>
                <span>Semua field wajib diisi dengan lengkap dan benar</span>
            </p>
        </div>

        <form action="simpan.php" method="post">
            
            <div class="form-group">
                <label for="judul">
                    Judul Buku <span class="required">*</span>
                </label>
                <div class="input-wrapper">
                    <span class="input-icon">📖</span>
                    <input 
                        type="text" 
                        name="judul" 
                        id="judul"
                        placeholder="Masukkan judul buku"
                        required
                        autocomplete="off"
                    >
                </div>
            </div>

            <div class="form-group">
                <label for="penulis">
                    Nama Penulis <span class="required">*</span>
                </label>
                <div class="input-wrapper">
                    <span class="input-icon">✍️</span>
                    <input 
                        type="text" 
                        name="penulis" 
                        id="penulis"
                        placeholder="Masukkan nama penulis"
                        required
                        autocomplete="off"
                    >
                </div>
            </div>

            <div class="form-group">
                <label for="penerbit">
                    Penerbit <span class="required">*</span>
                </label>
                <div class="input-wrapper">
                    <span class="input-icon">🏢</span>
                    <input 
                        type="text" 
                        name="penerbit" 
                        id="penerbit"
                        placeholder="Masukkan nama penerbit"
                        required
                        autocomplete="off"
                    >
                </div>
            </div>

            <div class="form-group">
                <label for="tahun">
                    Tahun Terbit <span class="required">*</span>
                </label>
                <div class="input-wrapper">
                    <span class="input-icon">📅</span>
                    <input 
                        type="number" 
                        name="tahun" 
                        id="tahun"
                        placeholder="Contoh: 2024"
                        required
                        min="1900"
                        max="2026"
                    >
                </div>
            </div>

            <div class="form-group">
                <label for="stok">
                    Jumlah Stok <span class="required">*</span>
                </label>
                <div class="input-wrapper">
                    <span class="input-icon">📦</span>
                    <input 
                        type="number" 
                        name="stok" 
                        id="stok"
                        placeholder="Masukkan jumlah stok"
                        required
                        min="1"
                    >
                </div>
            </div>

            <div class="button-group">
                <a href="../dashboard_admin.php" class="btn btn-secondary">
                    ⬅ Kembali
                </a>
                <button type="submit" class="btn btn-primary">
                    💾 Simpan Buku
                </button>
            </div>

        </form>
    </div>

</body>
</html>
