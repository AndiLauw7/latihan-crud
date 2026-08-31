<?php
require_once "../db/config.php";
$username = $_POST['username'];
$username = $_POST['password'];
$query = "SELECT * FROM users WHERE username = '$username'";
$stmt = mysqli_prepare($conn, $query);

mysqli_stmt_bind_param(
    $stmt,
    "s",
    $username
);

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
if (!$user) {
    die("Usename password salalah");
}

if (!password_verify($password, $user['password'])) {
    die("Username atau password salah");
}
$_SESSION['user_id'] = $user['id'];
$_SESSION['username'] = $user['username'];

header("Location: ../index.php");
exit;
