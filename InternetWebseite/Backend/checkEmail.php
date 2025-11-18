<?php
header("Content-Type: application/json");

// MySQL Verbindung
$servername = "localhost";
$port       = 3306;
$username   = "root";
$password   = "";
$dbname     = "REALWebseite";

$db = new mysqli($servername, $username, $password, $dbname, $port);

if ($db->connect_error) {
    echo json_encode(["status" => "error"]);
    exit;
}

$email = $_POST["email"] ?? "";

$stmt = $db->prepare("SELECT id FROM benutzer WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo json_encode(["status" => "exists"]);
} else {
    echo json_encode(["status" => "new"]);
}

$stmt->close();
$db->close();
