<?php

require_once 'db/config.php';
$id = $_POST['id'];
$name = $_POST['name'];
$category = $_POST['category'];
$price = $_POST['price'];
$stock = $_POST['stock'];

$query = "UPDATE products SET name = '$name', category = '$category', price = '$price', stock = '$stock' WHERE id = '$id'";
$result = mysqli_query($conn, $query);
if ($result) {
    header("Location: index.php");
    exit;
}
echo "Gagal mengupdate data";
