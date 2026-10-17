<?php
require 'koneksi.php';

if (!isset($_GET['id'])) {
    die('ID tidak ditemukan.');
}

$id = (int) $_GET['id'];

$stmt = $conn->prepare("DELETE FROM aset WHERE id = ?");
$stmt->bind_param('i', $id);

if ($stmt->execute()) {
    header('Location: aset_list.php');
    exit;
} else {
    die('Gagal menghapus: ' . $stmt->error);
}