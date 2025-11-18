<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header("Content-Type: application/json");
session_start();

/* -------------------------
   DB VERBINDUNG
------------------------- */
$servername = "localhost";
$port       = 3306;
$username   = "root";
$password   = "";
$dbname     = "REALWebseite";

$db = new mysqli($servername, $username, $password, $dbname, $port);

if ($db->connect_error) {
    echo json_encode(["status" => "error", "message" => "DB Verbindung fehlgeschlagen"]);
    exit;
}

/* -------------------------
   FORM-DATEN
------------------------- */
$email        = trim($_POST["email"] ?? "");
$vorname      = trim($_POST["vorname"] ?? "");
$nachname     = trim($_POST["nachname"] ?? "");
$passwortRaw  = trim($_POST["passwort"] ?? "");
$anzeigename  = trim($_POST["anzeigename"] ?? "");
$land         = trim($_POST["land"] ?? "");
$geburtsdatum = trim($_POST["geburtsdatum"] ?? "");

/* -------------------------
   VALIDIERUNG
------------------------- */
if (!$email || !$vorname || !$nachname || !$passwortRaw || !$anzeigename || !$land || !$geburtsdatum) {
    echo json_encode(["status" => "error", "message" => "Alle Felder müssen ausgefüllt sein"]);
    exit;
}

/* Passwort hash */
$passwort = password_hash($passwortRaw, PASSWORD_DEFAULT);

/* Geburtsdatum trennen */
$parts = explode("-", $geburtsdatum);
if (count($parts) !== 3) {
    echo json_encode(["status" => "error", "message" => "Ungültiges Geburtsdatum"]);
    exit;
}
list($jahr, $monat, $tag) = $parts;

/* -------------------------
   INSERT BENUTZER
------------------------- */
$stmt = $db->prepare("
    INSERT INTO benutzer
    (email, vorname, nachname, passwort, anzeigename, land, telefonnummer, twofa, eingeloggt, erstellt_am, geb_tag, geb_monat, geb_jahr)
    VALUES (?, ?, ?, ?, ?, ?, '', 'nein', 'Ja', NOW(), ?, ?, ?)
");

if (!$stmt) {
    echo json_encode(["status" => "error", "message" => "DB Fehler: " . $db->error]);
    exit;
}

$stmt->bind_param(
    "ssssssiii",
    $email,
    $vorname,
    $nachname,
    $passwort,
    $anzeigename,
    $land,
    $tag,
    $monat,
    $jahr
);

if ($stmt->execute()) {
    setcookie("real_login", $email, time() + 86400 * 30, "/");
    $_SESSION["user"] = $db->insert_id;

    echo json_encode(["status" => "ok"]);
} else {
    echo json_encode(["status" => "error", "message" => "Konto konnte nicht erstellt werden: " . $stmt->error]);
}

$stmt->close();
$db->close();
