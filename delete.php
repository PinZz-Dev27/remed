<?php
require_once __DIR__ . '/koneksi.php';

if (isset($_GET['pilno']) && is_numeric($_GET['pilno'])) {
    $pilno = (int) $_GET['pilno'];

    $sql = "DELETE FROM `{$table}` WHERE no = ?";
    $stmt = mysqli_prepare($link, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $pilno);
        if (mysqli_stmt_execute($stmt)) {
            if (mysqli_stmt_affected_rows($stmt) > 0) {
                echo "Nice! Data Berhasil Dihapus";
            } else {
                echo "Data dengan nomor " . htmlspecialchars((string)$pilno) . " tidak ditemukan.";
            }
        } else {
            echo "ERROR: " . htmlspecialchars(mysqli_stmt_error($stmt));
        }
        mysqli_stmt_close($stmt);
    } else {
        echo "ERROR: " . htmlspecialchars(mysqli_error($link));
    }
} else {
    echo "Nomor data tidak ditemukan";
}

echo "<br><br><a href='tampil_modi_database.php'>Kembali ke Kelola Data</a> | <a href='main.php'>Kembali ke Beranda</a>";

mysqli_close($link);
?>
