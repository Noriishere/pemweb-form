<?php
require "../conn/connection.php";

use conn\connect_db;

$db = (new connect_db())->connect();

if ($_SERVER['REQUEST_METHOD'] == "POST"){
    $username = $_POST['username'];
    $password = password_hash($_POST['password'],PASSWORD_DEFAULT);
    $email = $_POST['email'];

    try {
        $stmt = $db->prepare("INSERT INTO user (username, email, password) VALUES (?, ?, ?)");
        $stmt->execute([$username,$email,$password]);
        header("Location: ../index.php?status=success");
        exit();
    } catch (\Throwable $th) {
        header("Location: ../index.php?status=error");
        exit();
    }
};