<?php
$is_included = isset($link) || isset($conn);
require_once __DIR__ . '/koneksi.php';

$filter_kode = isset($_GET['kode']) ? trim($_GET['kode']) : '';
$filter_kompeten = '';
if (isset($kompeten) && $kompeten !== '') {
    $filter_kompeten = trim($kompeten);
} elseif (isset($_GET['kompeten']) && $_GET['kompeten'] !== '') {
    $filter_kompeten = trim($_GET['kompeten']);
}

if ($filter_kode !== '') {
    $sql = "SELECT no, kode, kompeten, nis, nama, tahun_angkatan, file_foto FROM `{$table}` WHERE kode = ? ORDER BY no ASC";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "s", $filter_kode);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} elseif ($filter_kompeten !== '') {
    $sql = "SELECT no, kode, kompeten, nis, nama, tahun_angkatan, file_foto FROM `{$table}` WHERE kompeten = ? ORDER BY no ASC";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "s", $filter_kompeten);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $sql = "SELECT no, kode, kompeten, nis, nama, tahun_angkatan, file_foto FROM `{$table}` ORDER BY no ASC";
    $stmt = null;
    $result = mysqli_query($link, $sql);
}

if ($result) {
    if (mysqli_num_rows($result) > 0) {
        echo "<table border='1' cellpadding='8' cellspacing='0' width='100%'>";
        echo "<tr>";
        echo "<th>No</th>";
        echo "<th>Kode</th>";
        echo "<th>Kompetensi</th>";
        echo "<th>NIS</th>";
        echo "<th>Nama</th>";
        echo "<th>Tahun Angkatan</th>";
        echo "<th>Foto</th>";
        echo "</tr>";

        while ($row = mysqli_fetch_assoc($result)) {
            $foto_file = trim($row['file_foto']);
            $foto_path = __DIR__ . "/uploads/" . $foto_file;

            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['no']) . "</td>";
            echo "<td>" . htmlspecialchars($row['kode']) . "</td>";
            echo "<td>" . htmlspecialchars($row['kompeten']) . "</td>";
            echo "<td>" . htmlspecialchars($row['nis']) . "</td>";
            echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
            echo "<td>" . htmlspecialchars($row['tahun_angkatan']) . "</td>";
            if ($foto_file !== '' && file_exists($foto_path)) {
                echo "<td><img src='uploads/" . rawurlencode($foto_file) . "' width='100' height='100' alt='Foto' style='object-fit: cover;'></td>";
            } else {
                echo "<td>-</td>";
            }
            echo "</tr>";
        }

        echo "</table>";
    } else {
        if ($filter_kode !== '') {
            echo "Data dengan kode " . htmlspecialchars($filter_kode) . " tidak ditemukan.";
        } elseif ($filter_kompeten !== '') {
            echo "Data kompetensi " . htmlspecialchars($filter_kompeten) . " tidak ditemukan.";
        } else {
            echo "Data tidak ditemukan.";
        }
    }
    mysqli_free_result($result);
} else {
    echo "ERROR: " . htmlspecialchars(mysqli_error($link));
}

if (isset($stmt) && $stmt instanceof mysqli_stmt) {
    mysqli_stmt_close($stmt);
}

if (!$is_included) {
    mysqli_close($link);
}
?>
