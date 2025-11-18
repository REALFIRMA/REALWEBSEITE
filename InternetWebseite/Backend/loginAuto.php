<?php
header("Content-Type: application/json");

// DB Verbindung
$servername = "localhost";
$port       = 3306;
$username   = "root";
$password   = "";
$dbname     = "REALWebseite";

$db = new mysqli($servername, $username, $password, $dbname, $port);

$email = $_POST["email"] ?? "";

$stmt = $db->prepare("SELECT id FROM benutzer WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->bind_result($userid);
$stmt->fetch();

if ($userid) {

    // LOGIN COOKIE setzen (30 Tage gültig)
    setcookie("real_login", $userid, time() + 60*60*24*30, "/");

    echo json_encode(["status" => "ok"]);
} 
else {
    echo json_encode(["status" => "fail"]);
}
