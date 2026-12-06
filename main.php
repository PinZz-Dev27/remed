<?php
require_once __DIR__ . '/koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Sekolah</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
        }
        .bingkai {
            width: 900px;
            border: 1px solid black;
            margin: 30px auto;
        }
        .banner {
            text-align: center;
            border-bottom: 1px solid black;
            padding: 12px;
            font-weight: bold;
        }
        .nav {
            border-bottom: 1px solid black;
            padding: 8px 15px;
            background-color: #f5f5f5;
        }
        .nav a {
            margin-right: 15px;
            text-decoration: none;
            color: #0000ee;
            font-weight: bold;
        }
        .nav a:hover {
            text-decoration: underline;
        }
        .isi {
            display: flex;
        }
        .menu-kiri {
            width: 190px;
            padding: 15px;
            border-right: 1px solid black;
            text-align: center;
        }
        .konten {
            padding: 15px;
            flex-grow: 1;
            overflow-x: auto;
        }
    </style>
</head>
<body>

<div class="bingkai">

    <div class="banner">
        DATA SISWA - UJIAN DEVIN
    </div>

    <div class="nav">
        <a href="main.php">Tampil Data</a>
        <a href="tambah_database.php">Tambah Data</a>
        <a href="tampil_modi_database.php">Kelola / Hapus Data</a>
    </div>

    <div class="isi">

        <div class="menu-kiri">
            <?php include __DIR__ . "/kel_kompetensi.php"; ?>
        </div>

        <div class="konten">
            <?php include __DIR__ . "/tampil_nama.php"; ?>
        </div>

    </div>

</div>

</body>
</html>
<?php
mysqli_close($link);
?>
