<?php
require 'koneksi.php';

// JOIN supaya yang tampil nama departemen, bukan angka id_departemen
$hasil = $conn->query(
    "SELECT aset.*, departemen.nama_departemen
     FROM aset
     JOIN departemen ON aset.id_departemen = departemen.id
     ORDER BY aset.id"
);
$no = 1;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Aset</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Data Aset PC / Laptop</h2>

    <p class="toolbar">
        <a href="aset_form.php">+ Tambah Aset</a>
    </p>

    <table class="tabel">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Aset</th>
                <th>Jenis</th>
                <th>Merek</th>
                <th>Departemen</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($a = $hasil->fetch_assoc()) { ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($a['nama_aset']) ?></td>
                <td><?= htmlspecialchars($a['jenis']) ?></td>
                <td><?= htmlspecialchars($a['merek']) ?></td>
                <td><?= htmlspecialchars($a['nama_departemen']) ?></td>
                <td><?= htmlspecialchars($a['status']) ?></td>
                <td>
                    <a href="aset_form.php?id=<?= $a['id'] ?>">Edit</a> |
                    <a href="aset_hapus.php?id=<?= $a['id'] ?>"
                       onclick="return confirm('Yakin ingin menghapus aset ini?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>