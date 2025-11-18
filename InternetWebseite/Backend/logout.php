<?php
header("Content-Type: application/json");
session_start();

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "REALWebseite";
$port       = 3306;

$db = new mysqli($servername, $username, $password, $dbname, $port);

// Wenn kein Cookie → trotzdem Erfolg ausgeben
if (!isset($_COOKIE["real_login"])) {
    echo json_encode(["ok" => true]);
    exit;
}

$email = $_COOKIE["real_login"];

// eingeloggt auf "Nein" setzen
$stmt = $db->prepare("UPDATE benutzer SET eingeloggt = 'Nein' WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();

// Cookie löschen
setcookie("real_login", "", time() - 3600, "/");

echo json_encode(["ok" => true]);
