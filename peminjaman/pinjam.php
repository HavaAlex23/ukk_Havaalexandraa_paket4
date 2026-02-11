<?php
session_start();
include "../config/database.php";

$id_buku = $_GET['id'];
$id_user = $_SESSION['id'];

mysqli_query($conn, "
INSERT INTO peminjaman (user_id, buku_id, tanggal_pinjam, status)
VALUES ('$id_user','$id_buku',NOW(),'dipinjam')
");

mysqli_query($conn, "
UPDATE buku SET stok = stok - 1
WHERE id='$id_buku'
");

header("Location: index.php");
