<?php
require_once __DIR__ . '/koneksi.php';

$kategori_list = [];
$res_kat = mysqli_query($conn, "SELECT kode, kompetensi FROM kategori_kelompok ORDER BY no ASC");
if ($res_kat) {
    while ($row = mysqli_fetch_assoc($res_kat)) {
        $kategori_list[] = $row;
    }
    mysqli_free_result($res_kat);
}
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 14px; }
        .kotak { width: 480px; border: 1px solid black; margin: 30px auto; padding: 15px; }
        .nav { margin-bottom: 15px; padding-bottom: 10px; border-bottom: 1px solid #ccc; }
        .nav a { margin-right: 12px; text-decoration: none; color: #0000ee; font-weight: bold; }
        td { padding: 6px; }
    </style>
</head>
<body>
    <div class="kotak">
        <div class="nav">
            <a href="main.php">Beranda</a>
            <a href="tampil_modi_database.php">Kelola / Hapus Data</a>
        </div>
        <h3>Tambah Data Kelas</h3>
        <form action="proses_simpan.php" method="post" enctype="multipart/form-data">
            <table>
                <tr>
                    <td>Masukkan Kompetensi</td>
                    <td>
                        <select name="kompetensi" required>
                            <?php if (!empty($kategori_list)): ?>
                                <?php foreach ($kategori_list as $kat): ?>
                                    <option value="<?php echo htmlspecialchars($kat['kode'] . '|' . $kat['kompetensi']); ?>">
                                        <?php echo htmlspecialchars($kat['kompetensi']); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <option value="k01|SIJA">SIJA</option>
                                <option value="k02|TKJ">TKJ</option>
                                <option value="k03|RPL">RPL</option>
                                <option value="k04|DKV">DKV</option>
                            <?php endif; ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Masukkan NIS</td>
                    <td><input type="text" name="nis" required></td>
                </tr>
                <tr>
                    <td>Masukkan Nama</td>
                    <td><input type="text" name="nama" maxlength="20" required></td>
                </tr>
                <tr>
                    <td>Masukkan Tahun Angkatan</td>
                    <td><input type="text" name="tahun_angkatan" maxlength="10" required></td>
                </tr>
                <tr>
                    <td>Upload File Foto</td>
                    <td><input type="file" name="file_foto" accept="image/*" required></td>
                </tr>
            </table>
            <br>
            <input type="submit" value="Simpan">
        </form>
    </div>
</body>
</html>
