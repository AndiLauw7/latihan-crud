<?php

require_once 'db/config.php';
$id = $_GET['id'];
$query = "SELECT * FROM products WHERE id = $id";
$result = mysqli_query($conn, $query);
$product = mysqli_fetch_assoc($result);
if (!$product) {
    die("Produk Tidak Ditemukan");
};
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Edit Produk</h1>
    <form action="update.php" method="POST">
        <input
            type="hidden"
            name="id"
            value="<?= $product['id']; ?>">
        <div>
            <label>Nama Produk</label>
            <br>

            <input
                type="text"
                name="name"
                value="<?= htmlspecialchars($product['name']); ?>"
                required>
        </div>
        <br>

        <div>
            <label>Kategori</label>
            <br>

            <input
                type="text"
                name="category"
                value="<?= htmlspecialchars($product['category']); ?>"
                required>
        </div>
        <br>

        <div>
            <label>Harga</label>
            <br>

            <input
                type="number"
                name="price"
                value="<?= $product['price']; ?>"
                required>
        </div>
        <br>

        <div>
            <label>Stok</label>
            <br>

            <input
                type="number"
                name="stock"
                value="<?= $product['stock']; ?>"
                required>
        </div>

        <br>

        <button type="submit">
            Update
        </button>

        <a href="index.php">
            Kembali
        </a>

    </form>
</body>

</html>