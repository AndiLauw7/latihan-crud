<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="simpan.php" method="POST">
        <div>
            <label for="name">Nama</label>
            <br>
            <input type="text" name="name" id="name" required>
        </div>
        <div>
            <label for="name">Kategori</label>
            <br>
            <input type="text" name="category" id="category" required>
        </div>
        <div class="">
            <label>
                harga
            </label>
            <br>
            <input type="number" name="price" required>
        </div>
        <div>
            <label>Stok</label>
            <br>
            <input type="number" name="stock" required>
        </div>
        <br>

        <button type="submit">
            Simpan
        </button>

        <a href="index.php">
            Kembali
        </a>
    </form>

</body>

</html>