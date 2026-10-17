<?php
$conn = new mysqli('localhost', 'root', '', 'helpdesk');

if ($conn->connect_error) {
    die('Koneksi gagal: ' . $conn->connect_error);
}