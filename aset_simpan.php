<?php
require 'koneksi.php';

$id     = $_POST['id'] ?? '';
$nama   = $_POST['nama_aset'];
$jenis  = $_POST['jenis'];
$merek  = $_POST['merek'];
$id_dep = (int) $_POST['id_departemen'];
$status = $_POST['status'];

if ($id === '') {
    // CREATE
    $stmt = $conn->prepare(
        "INSERT INTO aset (nama_aset, jenis, merek, id_departemen, status) VALUES (?, ?, ?, ?, ?)"
    );
    $stmt->bind_param('sssis', $nama, $jenis, $merek, $id_dep, $status);
} else {
    // UPDATE
    $id = (int) $id;
    $stmt = $conn->prepare(
        "UPDATE aset SET nama_aset = ?, jenis = ?, merek = ?, id_departemen = ?, status = ? WHERE id = ?"
    );
    $stmt->bind_param('sssisi', $nama, $jenis, $merek, $id_dep, $status, $id);
}

if ($stmt->execute()) {
    header('Location: aset_list.php');
    exit;
} else {
    die('Gagal menyimpan: ' . $stmt->error);
}