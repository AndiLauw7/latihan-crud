<?php
require_once 'auth/auth-check.php';
require_once 'db/config.php';

$query = "SELECT * FROM products ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>tambah products</h1>
    <a href="tambah.php">tambah</a>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        <tbody>
            <?php while ($product = mysqli_fetch_assoc($result)): ?>
                <tr>

                    <td><?= $product['id']; ?></td>


                    <td>
                        <?= htmlspecialchars($product['name']); ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($product['category']); ?>
                    </td>

                    <td>
                        Rp <?= number_format($product['price'], 0, ',', '.'); ?>
                    </td>

                    <td>
                        <?= $product['stock']; ?>
                    </td>
                    <td>
                        <a href="edit.php?id=<?= $product['id']; ?>">
                            Edit
                        </a>

                        |

                        <a
                            href="hapus.php?id=<?= $product['id']; ?>"
                            onclick="return confirm('Yakin ingin menghapus data ini?')">
                            Hapus
                        </a>
                    </td>
                <?php endwhile; ?>
        </tbody>
        </thead>
    </table>
</body>

</html>