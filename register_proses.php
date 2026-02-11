<?php
include "config/database.php";

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');
$role     = $_POST['role'] ?? '';

if ($username === '' || $password === '' || $role === '') {
    echo "<script>
        alert('Semua field wajib diisi!');
        window.location='register.php';
    </script>";
    exit;
}

// cek username
$cek = mysqli_prepare($conn, "SELECT id FROM users WHERE username = ?");
mysqli_stmt_bind_param($cek, "s", $username);
mysqli_stmt_execute($cek);
$result = mysqli_stmt_get_result($cek);

if (mysqli_num_rows($result) > 0) {
    echo "<script>
        alert('Username sudah digunakan!');
        window.location='register.php';
    </script>";
    exit;
}

// hash password
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// simpan user + role
$stmt = mysqli_prepare($conn, "
    INSERT INTO users (username, password, role)
    VALUES (?, ?, ?)
");
mysqli_stmt_bind_param($stmt, "sss", $username, $password_hash, $role);
mysqli_stmt_execute($stmt);

echo "<script>
    alert('Registrasi berhasil! Silakan login.');
    window.location='login.php';
</script>";
