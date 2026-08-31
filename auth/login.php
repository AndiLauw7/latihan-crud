<?php

session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="proses-login.php" method="POST">
        <div>
            <label for="username">Username:</label>
            <br>
            <input type="text" id="username" name="username" required>
        </div>
        <div>
            <label for="username">Password:</label>
            <br>
            <input type="text" id="password" name="password" required>
        </div>
        <br>

        <button type="submit">
            Login
        </button>
    </form>
</body>

</html>