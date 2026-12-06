<?php
$is_included = isset($link) || isset($conn);
require_once __DIR__ . '/koneksi.php';

$kode_aktif = isset($_GET['kode']) ? trim($_GET['kode']) : '';

echo "<table border='1' width='180' cellspacing='0' cellpadding='10'>";
echo "<tr>";
echo "<td align='center' style='vertical-align: middle;'>";
echo "<strong>Kompetensi</strong><br><br>";

$all_style = ($kode_aktif === '') ? "font-weight: bold; text-decoration: underline;" : "";
echo "<a href='main.php' style='{$all_style}'>Semua</a><br><br>";

$databaris = "SELECT no, kode, kompetensi FROM kategori_kelompok ORDER BY no ASC";
if ($result = mysqli_query($link, $databaris)) {
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $kode = htmlspecialchars($row['kode']);
            $kompetensi = htmlspecialchars($row['kompetensi']);
            $url = "main.php?kode=" . urlencode($row['kode']);
            $style = ($kode_aktif === $row['kode']) ? "font-weight: bold; text-decoration: underline;" : "";
            echo "<a href='{$url}' style='{$style}'>{$kompetensi}</a><br><br>";
        }
    } else {
        echo "Belum ada kategori.";
    }
    mysqli_free_result($result);
} else {
    echo "ERROR: " . htmlspecialchars(mysqli_error($link));
}

echo "</td>";
echo "</tr>";
echo "</table>";

if (!$is_included) {
    mysqli_close($link);
}
?>
