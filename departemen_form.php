<?php
require 'koneksi.php';
 
// Default: mode tambah (data kosong)
$id = '';
$nama = '';
$lokasi = '';
$pj = '';
 
// Kalau ada ?id=... berarti mode edit, ambil data lama dari database
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
 
    $stmt = $conn->prepare("SELECT * FROM departemen WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();
 
    if (!$data) {
        die('Data departemen tidak ditemukan.');
    }
 
    $nama   = $data['nama_departemen'];
    $lokasi = $data['lokasi'];
    $pj     = $data['penanggung_jawab'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Departemen</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2><?= $id ? 'Edit Departemen' : 'Tambah Departemen' ?></h2>
 
    <form action="departemen_simpan.php" method="post">
        <!-- id disimpan tersembunyi; kosong = tambah, terisi = edit -->
        <input type="hidden" name="id" value="<?= $id ?>">
 
        <div class="form-group">
            <label for="nama_departemen">Nama Departemen:</label>
            <input type="text" id="nama_departemen" name="nama_departemen"
                   value="<?= htmlspecialchars($nama) ?>" required>
        </div>
 
        <div class="form-group">
            <label for="lokasi">Lokasi:</label>
            <input type="text" id="lokasi" name="lokasi"
                   value="<?= htmlspecialchars($lokasi) ?>" required>
        </div>
 
        <div class="form-group">
            <label for="penanggung_jawab">Penanggung Jawab:</label>
            <input type="text" id="penanggung_jawab" name="penanggung_jawab"
                   value="<?= htmlspecialchars($pj) ?>" required>
        </div>
 
        <button type="submit">Simpan</button>
        <a href="departemen_list.php">Batal</a>
    </form>
</body>
</html>