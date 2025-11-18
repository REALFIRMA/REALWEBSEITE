<?php
header("Content-Type: application/json");
session_start();

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "REALWebseite";
$port       = 3306;

$db = new mysqli($servername, $username, $password, $dbname, $port);
if ($db->connect_error) {
    echo json_encode(["logged" => false]);
    exit;
}

// Cookie prüfen
if (!isset($_COOKIE["real_login"])) {
    echo json_encode(["logged" => false]);
    exit;
}

$email = $_COOKIE["real_login"];

$stmt = $db->prepare("SELECT anzeigename FROM benutzer WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows == 0) {
    echo json_encode(["logged" => false]);
    exit;
}

$stmt->bind_result($anzeigename);
$stmt->fetch();

echo json_encode([
    "logged" => true,
    "anzeigename" => $anzeigename
]);
