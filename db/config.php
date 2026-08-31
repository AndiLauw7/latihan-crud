<?php

$host = "localhost";
$db = "latihan_crud";
$username = 'root';
$password = "";

$conn = new mysqli($host, $username, $password, $db);

if (!$conn) {
    die("Koneksi gagal: " . $conn->connect_error);
}
