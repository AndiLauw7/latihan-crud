<?php
require_once "../db/config.php";
$username = "super admin";
$password = "admin123";

$hashed = password_hash($password, PASSWORD_DEFAULT);
$query = "INSERT INTO users (username, password)
          VALUES (?, ?)";

$stmt = mysqli_prepare($conn, $query);

mysqli_stmt_bind_param(
    $stmt,
    "ss",
    $username,
    $hashed
);

if (mysqli_stmt_execute($stmt)) {
    echo "User berhasil dibuat";
} else {
    echo "Gagal membuat user";
}
