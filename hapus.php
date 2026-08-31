<?php
require_once 'db/config.php';

$id = $_GET['id'];
$query = "DELETE FROM products WHERE id = $id";
$result = mysqli_query($conn, $query);

if ($result) {
    header("Location: index.php");
    exit;
}
echo "Gagal menghapus data";
