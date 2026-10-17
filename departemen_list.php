<?php
require 'koneksi.php';
 
$hasil = $conn->query("SELECT * FROM departemen ORDER BY id");
$no = 1;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Departemen</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Data Departemen</h2>
 
    <p class="toolbar">
        <a href="departemen_form.php">+ Tambah Departemen</a>
    </p>
 
    <table class="tabel">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Departemen</th>
                <th>Lokasi</th>
                <th>Penanggung Jawab</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($d = $hasil->fetch_assoc()) { ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($d['nama_departemen']) ?></td>
                <td><?= htmlspecialchars($d['lokasi']) ?></td>
                <td><?= htmlspecialchars($d['penanggung_jawab']) ?></td>
                <td>
                    <a href="departemen_form.php?id=<?= $d['id'] ?>">Edit</a> |
                    <a href="departemen_hapus.php?id=<?= $d['id'] ?>"
                       onclick="return confirm('Yakin ingin menghapus departemen ini?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>