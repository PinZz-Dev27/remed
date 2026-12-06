<?php
require_once __DIR__ . '/koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Data Kelas</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 14px; margin: 20px; }
        .nav { margin-bottom: 15px; }
        .nav a { margin-right: 15px; text-decoration: none; color: #0000ee; font-weight: bold; }
        table { border-collapse: collapse; width: 100%; max-width: 900px; }
        th, td { padding: 8px; text-align: left; }
    </style>
</head>
<body>

<div class="nav">
    <a href="main.php">Beranda</a>
    <a href="tambah_database.php">Tambah Data</a>
</div>

<table border="1">
<tr>
    <th>No</th>
    <th>Kode</th>
    <th>Kompetensi</th>
    <th>NIS</th>
    <th>Nama</th>
    <th>Tahun Angkatan</th>
    <th>File Foto</th>
    <th>Modify</th>
</tr>

<?php
$query = "SELECT no, kode, kompeten, nis, nama, tahun_angkatan, file_foto FROM `{$table}` ORDER BY no ASC";
$datres = mysqli_query($conn, $query);

if ($datres) {
    if (mysqli_num_rows($datres) > 0) {
        while ($datarr = mysqli_fetch_assoc($datres)) {
            $foto_file = trim($datarr['file_foto']);
            $foto_path = __DIR__ . "/uploads/" . $foto_file;
            $no_val = (int)$datarr['no'];

            echo "<tr>";
            echo "<td>" . htmlspecialchars($datarr['no']) . "</td>";
            echo "<td>" . htmlspecialchars($datarr['kode']) . "</td>";
            echo "<td>" . htmlspecialchars($datarr['kompeten']) . "</td>";
            echo "<td>" . htmlspecialchars($datarr['nis']) . "</td>";
            echo "<td>" . htmlspecialchars($datarr['nama']) . "</td>";
            echo "<td>" . htmlspecialchars($datarr['tahun_angkatan']) . "</td>";
            if ($foto_file !== '' && file_exists($foto_path)) {
                echo "<td><img src='uploads/" . rawurlencode($foto_file) . "' width='50' height='50' alt='Foto' style='object-fit: cover;'></td>";
            } else {
                echo "<td>-</td>";
            }
            echo "<td><a href='delete.php?pilno=" . urlencode((string)$no_val) . "' onclick=\"return confirm('Yakin ingin menghapus data ini?');\">delete</a></td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='8'>Data baris kosong</td></tr>";
    }
    mysqli_free_result($datres);
} else {
    echo "<tr><td colspan='8'>Database dan connection error: " . htmlspecialchars(mysqli_error($conn)) . "</td></tr>";
}

mysqli_close($conn);
?>

</table>

</body>
</html>
