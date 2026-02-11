<?php
include "config/database.php";

$id = $_POST['id'];
$username = $_POST['username'];
$password = $_POST['password'];

if (!empty($password)) {
    mysqli_query($conn, "
        UPDATE users 
        SET username='$username', password='$password'
        WHERE id='$id'
    ");
} else {
    mysqli_query($conn, "
        UPDATE users 
        SET username='$username'
        WHERE id='$id'
    ");
}

header("Location: dashboard_admin.php");
