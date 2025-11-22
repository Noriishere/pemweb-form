<?php
session_start();
require "conn/connection.php";
use conn\connect_db;

$db = (new connect_db())->connect();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $db->prepare("SELECT * FROM user WHERE email = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user['email'];
        header("Location: index.php");
        exit();
    } else {
        $error = "Username atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="asset/style.css">
</head>
<body>

<form action="" method="post" style="max-width:400px; margin:auto;">
    <h1 style="text-align:center; margin-bottom:20px;">Login</h1>

    <?php if (!empty($error)): ?>
        <div class="msg error" style="text-align:center; margin-bottom:10px;">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <div class="form-control">
        <label for="username">Username:</label>
        <input type="text" id="username" name="email" required>
    </div>

    <div class="form-control">
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>
    </div>

    <input type="submit" value="Login" style="margin-top:10px;">
</form>

</body>
</html>
