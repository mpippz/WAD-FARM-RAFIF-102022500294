<?php
require 'koneksi.php';

$id     = $_POST['id'] ?? '';
$nama   = $_POST['nama_departemen'];
$lokasi = $_POST['lokasi'];
$pj     = $_POST['penanggung_jawab'];

if ($id === '') {
    
    $stmt = $conn->prepare(
        "INSERT INTO departemen (nama_departemen, lokasi, penanggung_jawab) VALUES (?, ?, ?)"
    );
    $stmt->bind_param('sss', $nama, $lokasi, $pj);
} else {
    
    $id = (int) $id;
    $stmt = $conn->prepare(
        "UPDATE departemen SET nama_departemen = ?, lokasi = ?, penanggung_jawab = ? WHERE id = ?"
    );
    $stmt->bind_param('sssi', $nama, $lokasi, $pj, $id);
}

if ($stmt->execute()) {
    header('Location: departemen_list.php');
    exit;
} else {
    die('Gagal menyimpan: ' . $stmt->error);
}