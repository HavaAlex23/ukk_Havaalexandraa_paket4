<?php
include "config/database.php";

$username = $_POST['username'];
$password = $_POST['password'];

$cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");

if (mysqli_num_rows($cek) > 0) {

    mysqli_query($conn, "
        UPDATE users 
        SET password='$password' 
        WHERE username='$username'
    ");

    echo "<script>
        alert('Password berhasil direset!');
        window.location='login.php';
    </script>";

} else {
    echo "<script>
        alert('Username tidak ditemukan!');
        window.location='lupa_password.php';
    </script>";
}
