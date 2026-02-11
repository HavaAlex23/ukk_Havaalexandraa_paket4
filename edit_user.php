<?php
session_start();
include "config/database.php";

if ($_SESSION['role'] != 'admin') {
    header("Location: dashboard.php");
    exit;
}

$id = $_GET['id'];
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id='$id'"));

if (!$user) {
    echo "<script>
        alert('User tidak ditemukan!');
        window.location='dashboard_admin.php';
    </script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Anggota - Sistem Perpustakaan</title>
    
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
            border-top: 4px solid #3b82f6;
        }

        /* Header */
        .header {
            text-align: center;
            margin-bottom: 35px;
        }

        .header-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin: 0 auto 20px;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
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

        /* User Info Box */
        .user-info-box {
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            border-left: 4px solid #3b82f6;
            padding: 16px 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-avatar-large {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 20px;
            flex-shrink: 0;
        }

        .user-details {
            flex: 1;
        }

        .user-details p {
            color: #1e40af;
            font-size: 13px;
            margin-bottom: 4px;
        }

        .user-details strong {
            color: #1e293b;
            font-size: 16px;
        }

        /* Form */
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

        label .optional {
            color: #94a3b8;
            font-weight: 400;
            font-size: 12px;
            margin-left: 5px;
        }

        input[type="text"],
        input[type="password"] {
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
        input[type="password"]:focus {
            outline: none;
            border-color: #3b82f6;
            background-color: white;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        }

        input[type="text"]:hover,
        input[type="password"]:hover {
            border-color: #cbd5e1;
        }

        input::placeholder {
            color: #94a3b8;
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

        /* Info Text */
        .info-text {
            font-size: 13px;
            color: #64748b;
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* Button Group */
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
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .btn-primary {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(59, 130, 246, 0.4);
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

        /* Alert Box */
        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
        }

        .alert-warning {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            border-left: 4px solid #f59e0b;
            color: #92400e;
        }

        .alert .icon {
            font-size: 20px;
        }

        /* Password Toggle */
        .password-toggle {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #64748b;
            font-size: 18px;
            user-select: none;
        }

        .password-toggle:hover {
            color: #3b82f6;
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
            outline: 3px solid #3b82f6;
            outline-offset: 2px;
        }
    </style>
</head>
<body>

    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="header-icon">✏️</div>
            <h2>Edit Data Anggota</h2>
            <p>Perbarui informasi akun anggota perpustakaan</p>
        </div>

        <!-- User Info Box -->
        <div class="user-info-box">
            <div class="user-avatar-large">
                <?= strtoupper(substr($user['username'], 0, 1)) ?>
            </div>
            <div class="user-details">
                <p>Sedang mengedit:</p>
                <strong><?= htmlspecialchars($user['username']) ?></strong>
            </div>
        </div>

        <!-- Form -->
        <form action="update_user.php" method="post" id="editForm">
            <input type="hidden" name="id" value="<?= $user['id']; ?>">

            <div class="form-group">
                <label for="username">
                    Username <span class="required">*</span>
                </label>
                <div class="input-wrapper">
                    <span class="input-icon">👤</span>
                    <input 
                        type="text" 
                        name="username" 
                        id="username"
                        value="<?= htmlspecialchars($user['username']); ?>" 
                        required
                        autocomplete="off"
                        placeholder="Masukkan username"
                    >
                </div>
            </div>

            <div class="alert alert-warning">
                <span class="icon">⚠️</span>
                <span>Password baru hanya diisi jika ingin mengubah password</span>
            </div>

            <div class="form-group">
                <label for="password">
                    Password Baru
                    <span class="optional">(opsional)</span>
                </label>
                <div class="input-wrapper">
                    <span class="input-icon">🔒</span>
                    <input 
                        type="password" 
                        name="password" 
                        id="password"
                        placeholder="Kosongkan jika tidak ingin mengubah password"
                        autocomplete="new-password"
                    >
                    <span class="password-toggle" onclick="togglePassword()">👁️</span>
                </div>
                <div class="info-text">
                    <span>💡</span>
                    <span>Kosongkan jika tidak ingin mengubah password</span>
                </div>
            </div>

            <div class="button-group">
                <a href="dashboard_admin.php" class="btn btn-secondary">
                    <span>⬅</span>
                    <span>Batal</span>
                </a>
                <button type="submit" class="btn btn-primary">
                    <span>💾</span>
                    <span>Update Data</span>
                </button>
            </div>
        </form>
    </div>

    <script>
        // Toggle password visibility
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.querySelector('.password-toggle');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.textContent = '🙈';
            } else {
                passwordInput.type = 'password';
                toggleIcon.textContent = '👁️';
            }
        }

        // Form validation
        document.getElementById('editForm').addEventListener('submit', function(e) {
            const username = document.getElementById('username').value.trim();
            
            if (username.length < 3) {
                e.preventDefault();
                alert('Username minimal 3 karakter!');
                return false;
            }

            // Confirmation
            const confirmMsg = 'Apakah Anda yakin ingin mengupdate data user ini?';
            if (!confirm(confirmMsg)) {
                e.preventDefault();
                return false;
            }
        });

        // Auto-focus on first input
        window.addEventListener('load', function() {
            document.getElementById('username').focus();
        });
    </script>

</body>
</html>
