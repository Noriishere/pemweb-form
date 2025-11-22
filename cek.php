<?php

require "conn/connection.php";

use conn\connect_db;

header("Content-Type: application/json");

$db = (new connect_db())->connect();

$username = $_GET['username'] ?? '';
$email = $_GET['email'] ?? '';

$response = ["exists" => false];

if ($username !== "") {
    $stmt = $db->prepare("SELECT * FROM user WHERE username = ?");
    $stmt->execute([$username]);

    if ($stmt->rowCount() > 0) {
        $response["exists"] = true;
        $response["field"] = "username";
    }
}

if ($email !== "") {
    $stmt = $db->prepare("SELECT * FROM user WHERE email = ?");
    $stmt->execute([$email]);

    if ($stmt->rowCount() > 0) {
        $response["exists"] = true;
        $response["field"] = "email";
    }
}

echo json_encode($response);
