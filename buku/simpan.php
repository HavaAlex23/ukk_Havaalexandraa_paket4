<?php
include "../config/database.php";

$judul = $_POST['judul'];
$penulis = $_POST['penulis'];
$penerbit = $_POST['penerbit'];
$tahun = $_POST['tahun'];
$stok = $_POST['stok'];

mysqli_query($conn, "
INSERT INTO buku (judul, penulis, penerbit, tahun, stok)
VALUES ('$judul','$penulis','$penerbit','$tahun','$stok')
");

header("Location: index.php");
