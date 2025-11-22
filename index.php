<?php
session_start();
require "conn/connection.php";
use conn\connect_db;
$db = (new connect_db())->connect();
$query = $db->query("SELECT * FROM user");
$data = $query->fetchAll();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
    table {
        border-collapse: collapse;
        width: 100%;
        margin-top: 30px;
        background: white;
    }
    table th,
    table td {
        padding: 10px;
        text-align: left;
        border: 1px solid #ddd;
    }

    table th {
        background: #4a90e2;
        color: white;
    }

    table tr:nth-child(even) {
        background: #f5f5f5;
    }
    </style>
</head>

<body>
    <h2 style="margin-top: 40px;">Data User</h2>
    <table border="1" cellpadding="10" cellspacing="0" style="width:100%; margin-top:15px;">
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Password (hash)</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($data as $row): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['username'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><?= $row['password'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <a href="logout.php" style="float:right;">Logout</a>
</body>

</html>