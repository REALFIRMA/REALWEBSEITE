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
    echo json_encode(["status" => "error", "message" => "DB Fehler"]);
    exit;
}

$email = $_POST["email"] ?? "";
$code  = $_POST["code"]  ?? "";

if (!$email || !$code) {
    echo json_encode(["status" => "error", "message" => "Keine Daten"]);
    exit;
}

/* ---------------------------------------
   BENUTZER + SECRET LADEN
---------------------------------------- */
$stmt = $db->prepare("SELECT id, twofa, twofa_secret FROM benutzer WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows == 0) {
    echo json_encode(["status" => "error", "message" => "Unbekannt"]);
    exit;
}

$stmt->bind_result($id, $enabled, $secret);
$stmt->fetch();

if ($enabled !== "Ja") {
    echo json_encode(["status" => "error", "message" => "2FA nicht aktiviert"]);
    exit;
}

/* ---------------------------------------
   TOTP BERECHNEN
---------------------------------------- */

function base32_decode_custom($b32) {
    $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
    $b32      = strtoupper($b32);
    $bits     = "";

    foreach (str_split($b32) as $char) {
        $value = strpos($alphabet, $char);
        if ($value === false) continue;
        $bits .= str_pad(decbin($value), 5, "0", STR_PAD_LEFT);
    }

    $binary = "";
    foreach (str_split($bits, 8) as $byte) {
        if (strlen($byte) === 8) {
            $binary .= chr(bindec($byte));
        }
    }
    return $binary;
}

function generate_totp($secret, $timeSlice = null) {
    if ($timeSlice === null) $timeSlice = floor(time() / 30);

    $secretKey = base32_decode_custom($secret);
    $time      = pack("N*", 0) . pack("N*", $timeSlice);

    $hash = hash_hmac("sha1", $time, $secretKey, true);
    $offset = ord(substr($hash, -1)) & 0x0F;

    $truncatedHash = (ord($hash[$offset]) & 0x7F) << 24 |
                     (ord($hash[$offset+1]) & 0xFF) << 16 |
                     (ord($hash[$offset+2]) & 0xFF) << 8  |
                     (ord($hash[$offset+3]) & 0xFF);

    $code = $truncatedHash % 1000000;
    return str_pad($code, 6, "0", STR_PAD_LEFT);
}

$valid = false;
for ($i = -1; $i <= 1; $i++) {
    if (generate_totp($secret, floor(time() / 30) + $i) === $code) {
        $valid = true;
        break;
    }
}

if (!$valid) {
    echo json_encode(["status" => "wrong"]);
    exit;
}

/* ---------------------------------------
   2FA OK → JETZT EINLOGGEN
---------------------------------------- */
$db->query("UPDATE benutzer SET eingeloggt = 'Ja' WHERE id = $id");

setcookie("real_login", $email, time() + 86400 * 30, "/");
$_SESSION["user"] = $id;

echo json_encode(["status" => "ok"]);
?>
