<?php
require_once __DIR__ . '/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "Akses tidak valid. Silakan isi form terlebih dahulu.<br>";
    echo "<a href='tambah_database.php'>Kembali ke Form Tambah Data</a>";
    mysqli_close($conn);
    exit;
}

$kompetensi_raw = isset($_POST['kompetensi']) ? trim($_POST['kompetensi']) : '';
$data_kompeten = explode("|", $kompetensi_raw);

$kode = trim($data_kompeten[0] ?? '');
$kompeten = trim($data_kompeten[1] ?? '');

$nis = trim($_POST['nis'] ?? '');
$nama = trim($_POST['nama'] ?? '');
$tahun_angkatan = trim($_POST['tahun_angkatan'] ?? '');

if ($kode === '' || $kompeten === '' || $nis === '' || $nama === '' || $tahun_angkatan === '') {
    echo "Semua field harus diisi.<br>";
    echo "<a href='tambah_database.php'>Kembali ke Form</a>";
    mysqli_close($conn);
    exit;
}

if (!isset($_FILES['file_foto']) || $_FILES['file_foto']['error'] !== UPLOAD_ERR_OK) {
    $err = $_FILES['file_foto']['error'] ?? 'tidak ada file';
    echo "Error upload: " . htmlspecialchars((string)$err) . "<br>";
    echo "<a href='tambah_database.php'>Kembali ke Form</a>";
    mysqli_close($conn);
    exit;
}

$original_name = basename($_FILES['file_foto']['name']);
$ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
$allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

if (!in_array($ext, $allowed_ext, true)) {
    echo "Format file tidak didukung. Gunakan JPG, JPEG, PNG, GIF, atau WEBP.<br>";
    echo "<a href='tambah_database.php'>Kembali ke Form</a>";
    mysqli_close($conn);
    exit;
}

$tmp = $_FILES['file_foto']['tmp_name'];
$folder = __DIR__ . "/uploads/";

if (!is_dir($folder)) {
    mkdir($folder, 0777, true);
}

if (!is_writable($folder)) {
    echo "Folder uploads tidak memiliki izin menulis.";
    mysqli_close($conn);
    exit;
}

$file_foto = $original_name;
if (file_exists($folder . $file_foto)) {
    $file_foto = time() . "_" . $original_name;
}

if (move_uploaded_file($tmp, $folder . $file_foto)) {
    $sql = "INSERT INTO `{$table}` (kode, kompeten, nis, nama, tahun_angkatan, file_foto) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ssssss", $kode, $kompeten, $nis, $nama, $tahun_angkatan, $file_foto);
        if (mysqli_stmt_execute($stmt)) {
            echo "Data sudah tersimpan.<br><br>";
            echo "<a href='main.php'>Lihat Data</a> | ";
            echo "<a href='tambah_database.php'>Tambah Data Lagi</a> | ";
            echo "<a href='tampil_modi_database.php'>Kelola / Hapus Data</a>";
        } else {
            echo "Gagal simpan: " . htmlspecialchars(mysqli_stmt_error($stmt));
        }
        mysqli_stmt_close($stmt);
    } else {
        echo "Gagal menyiapkan query: " . htmlspecialchars(mysqli_error($conn));
    }
} else {
    echo "Upload file gagal.";
}

mysqli_close($conn);
?>
