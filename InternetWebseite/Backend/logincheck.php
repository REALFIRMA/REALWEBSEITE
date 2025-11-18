<?php
header("Content-Type: application/json");
session_start();

/* -------------------------
   DB VERBINDUNG
-------------------------- */
$servername = "localhost";
$port       = 3306;
$username   = "root";
$password   = "";
$dbname     = "REALWebseite";

$db = new mysqli($servername, $username, $password, $dbname, $port);

if ($db->connect_error) {
    echo json_encode(["status" => "error", "message" => "DB Fehler"]);
    exit;
}

/* -------------------------
   POST-DATEN
-------------------------- */
$email    = $_POST["email"]    ?? "";
$passwort = $_POST["passwort"] ?? "";

/* -------------------------
   BENUTZER LADEN
-------------------------- */
$stmt = $db->prepare("SELECT id, passwort, twofa FROM benutzer WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows == 0) {
    echo json_encode(["status" => "wrong"]);
    exit;
}

$stmt->bind_result($id, $dbPw, $twofa);
$stmt->fetch();

/* -------------------------
   PASSWORT PRÜFEN
-------------------------- */
if (!password_verify($passwort, $dbPw)) {
    echo json_encode(["status" => "wrong"]);
    exit;
}

/* -------------------------
   2FA CHECK
-------------------------- */
if ($twofa === "Ja") {
    echo json_encode([
        "status"  => "ok",
        "uses2fa" => "yes"
    ]);
    exit;
}

/* -------------------------
   LOGIN OHNE 2FA
-------------------------- */
$db->query("UPDATE benutzer SET eingeloggt = 'Ja' WHERE id = $id");

setcookie("real_login", $email, time() + 86400 * 30, "/");
$_SESSION["user"] = $id;

echo json_encode([
    "status"  => "ok",
    "uses2fa" => "no"
]);

$stmt->close();
$db->close();
?>
