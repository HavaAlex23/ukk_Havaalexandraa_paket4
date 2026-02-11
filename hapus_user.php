<?php
session_start();
include "config/database.php";

if ($_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM users WHERE id='$id' AND role='anggota'");

header("Location: dashboard_admin.php");
exit;
