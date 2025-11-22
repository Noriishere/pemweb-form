<?php
session_start();
require "conn/connection.php";
use conn\connect_db;
$db = (new connect_db())->connect();
$query = $db->query("SELECT * FROM user");
$data = $query->fetchAll();
if (isset($_GET['status']) && $_GET['status'] === "success") {
    echo "<script>
    alert('Data berhasil ditambahkan');
    if (history.replaceState) {
        history.replaceState(null, '', 'index.php');
    }
    </script>";
} elseif (isset($_GET['status']) && $_GET['status'] === "error") {
    echo "<script>
    alert('Data gagal ditambahkan');
    if (history.replaceState) {
        history.replaceState(null, '', 'index.php');
    }
    </script>";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FORM REGISTRASI</title>
    <link rel="stylesheet" href="asset/style.css">
</head>

<body>
    <form action="proses/proses.php" method="post">
        <div class="form-control">
            <h1>Form registrasi</h1>
            <label for="username">Username: </label>
            <input type="text" id="username" name="username">
            <div id="username-msg" class="msg"></div>
        </div>

        <div class="form-control">
            <label for="email">Email: </label>
            <input type="email" id="email" name="email">
            <div id="email-msg" class="msg"></div>
        </div>

        <div class="form-control">
            <label for="password">Password: </label>
            <input type="password" id="password" name="password">
            <button id="reveal" type="button">Reveal</button>
        </div>

        <input type="submit" value="submit">
    </form>
</body>

</html>

<script>
document.getElementById("reveal").addEventListener('click', function(e) {
    e.preventDefault();
    const pw = document.getElementById("password");

    pw.type = pw.type === "password" ? "text" : "password";
});

document.getElementById("username").addEventListener("input", function() {
    let username = this.value;
    let msg = document.getElementById("username-msg");

    fetch("cek.php?username=" + encodeURIComponent(username))
        .then(res => res.json())
        .then(data => {
            if (data.exists) {
                this.style.borderColor = "red";
                msg.textContent = "Username sudah dipakai!";
                msg.className = "msg error";
            } else {
                this.style.borderColor = "";
                msg.textContent = "Username tersedia ✓";
                msg.className = "msg success";
            }
        });
});


document.getElementById("email").addEventListener("input", function() {
    let email = this.value;
    let msg = document.getElementById("email-msg");

    fetch("cek.php?email=" + encodeURIComponent(email))
        .then(res => res.json())
        .then(data => {
            if (data.exists) {
                this.style.borderColor = "red";
                msg.textContent = "Email sudah terdaftar!";
                msg.className = "msg error";
            } else {
                this.style.borderColor = "";
                msg.textContent = "Email tersedia ✓";
                msg.className = "msg success";
            }
        });
});
</script>