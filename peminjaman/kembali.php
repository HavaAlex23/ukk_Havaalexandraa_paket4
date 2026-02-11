<?php
include "../config/database.php";

$id = $_GET['id'];

$data = mysqli_query($conn, "
SELECT buku_id FROM peminjaman WHERE id='$id'
");
$row = mysqli_fetch_assoc($data);
$buku_id = $row['buku_id'];

mysqli_query($conn, "
UPDATE peminjaman
SET status='dikembalikan'
WHERE id='$id'
");

mysqli_query($conn, "
UPDATE buku SET stok = stok + 1
WHERE id='$buku_id'
");

header("Location: index.php");
