<?php
require 'koneksi.php';

// Default: mode tambah
$id = '';
$nama = '';
$jenis = '';
$merek = '';
$id_dep = '';
$status = '';

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    $stmt = $conn->prepare("SELECT * FROM aset WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();

    if (!$data) {
        die('Data aset tidak ditemukan.');
    }

    $nama   = $data['nama_aset'];
    $jenis  = $data['jenis'];
    $merek  = $data['merek'];
    $id_dep = $data['id_departemen'];
    $status = $data['status'];
}

$daftar_dep = $conn->query("SELECT id, nama_departemen FROM departemen ORDER BY nama_departemen");

$daftar_jenis  = ['PC', 'Laptop'];
$daftar_status = ['Aktif', 'Rusak', 'Perbaikan'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form Aset</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2><?= $id ? 'Edit Aset' : 'Tambah Aset' ?></h2>

    <form action="aset_simpan.php" method="post">
        <input type="hidden" name="id" value="<?= $id ?>">

        <div class="form-group">
            <label for="nama_aset">Nama Aset:</label>
            <input type="text" id="nama_aset" name="nama_aset"
                   value="<?= htmlspecialchars($nama) ?>" required>
        </div>

        <div class="form-group">
            <label for="jenis">Jenis:</label>
            <select id="jenis" name="jenis" required>
                <?php foreach ($daftar_jenis as $j) { ?>
                    <option value="<?= $j ?>" <?= $j === $jenis ? 'selected' : '' ?>><?= $j ?></option>
                <?php } ?>
            </select>
        </div>

        <div class="form-group">
            <label for="merek">Merek:</label>
            <input type="text" id="merek" name="merek"
                   value="<?= htmlspecialchars($merek) ?>" required>
        </div>

        <div class="form-group">
            <label for="id_departemen">Departemen:</label>
            <select id="id_departemen" name="id_departemen" required>
                <?php while ($d = $daftar_dep->fetch_assoc()) { ?>
                    <option value="<?= $d['id'] ?>" <?= $d['id'] == $id_dep ? 'selected' : '' ?>>
                        <?= htmlspecialchars($d['nama_departemen']) ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="form-group">
            <label for="status">Status:</label>
            <select id="status" name="status" required>
                <?php foreach ($daftar_status as $s) { ?>
                    <option value="<?= $s ?>" <?= $s === $status ? 'selected' : '' ?>><?= $s ?></option>
                <?php } ?>
            </select>
        </div>

        <button type="submit">Simpan</button>
        <a href="aset_list.php">Batal</a>
    </form>
</body>
</html>