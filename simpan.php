<?php
require_once 'db/config.php';

$name = $_POST['name'];
$category = $_POST['category'];
$price = $_POST['price'];
$stock = $_POST['stock'];

$query = "INSERT INTO  products (name,category,price,stock) VALUES('$name','$category','$price','$stock')";
$result = mysqli_query($conn, $query);

if ($result) {
    header("Location: index.php");
    exit;
}
echo "Error: " . $query . "<br>" . $conn->error;
