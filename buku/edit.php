<?php
session_start();
include "../config/database.php";

/* hanya admin */
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: ../dashboard.php");
    exit;
}

$id = $_GET['id'] ?? 0;
$query = mysqli_query($conn, "SELECT * FROM buku WHERE id='$id'");
$buku = mysqli_fetch_assoc($query);

if (!$buku) {
    echo "Data buku tidak ditemukan!";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Buku</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #eef1f5;
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            width: 420px;
        }

        .card {
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.1);
        }

        h2 {
            margin-top: 0;
            text-align: center;
            color: #333;
        }

        label {
            font-size: 14px;
            font-weight: bold;
            color: #555;
        }

        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            margin-top: 5px;
            margin-bottom: 15px;
            transition: 0.2s;
        }

        input:focus {
            border-color: #4e73df;
            outline: none;
            box-shadow: 0 0 3px rgba(78,115,223,0.4);
        }

        .btn {
            width: 100%;
            padding: 11px;
            border: none;
            border-radius: 6px;
            background: #4e73df;
            color: white;
            font-size: 15px;
            cursor: pointer;
        }

        .btn:hover {
            background: #2e59d9;
        }

        .back {
            display: inline-block;
            margin-bottom: 15px;
            text-decoration: none;
            color: #28a745;
            font-weight: bold;
        }

        .back:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <a href="index.php" class="back">← Kembali</a>

    <div class="card">
        <h2>Edit Buku</h2>

        <form action="update.php" method="post">
            <input type="hidden" name="id" value="<?= $buku['id'] ?>">

            <label>Judul</label>
            <input type="text" name="judul" value="<?= $buku['judul'] ?>" required>

            <label>Penulis</label>
            <input type="text" name="penulis" value="<?= $buku['penulis'] ?>">

            <label>Penerbit</label>
            <input type="text" name="penerbit" value="<?= $buku['penerbit'] ?>">

            <label>Tahun</label>
            <input type="number" name="tahun" value="<?= $buku['tahun'] ?>">

            <label>Stok</label>
            <input type="number" name="stok" value="<?= $buku['stok'] ?>" required>

            <button class="btn" type="submit">Update Buku</button>
        </form>
    </div>
</div>

</body>
</html>
