<?php
header('Content-Type: application/json; charset=utf-8');

// DB-Verbindungsdaten
$servername = "localhost"; // MySQL-Host
$port       = 3306;        // MySQL-Port (falls geändert)
$username   = "root";
$password   = "";
$dbname     = "REALWebseite";

// Verbindung herstellen
$conn = new mysqli($servername, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode([
        'status' => 'ERROR',
        'message' => 'Datenbank-Verbindung fehlgeschlagen'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// Status abfragen (nur erster Eintrag)
$sql = "SELECT wartung FROM status ORDER BY id ASC LIMIT 1";
$result = $conn->query($sql);

$status = 'ONLINE'; // Default, falls leer
if ($result && $row = $result->fetch_assoc()) {
    $status = $row['wartung'];
}

// JSON zurückgeben
echo json_encode([
    'status' => $status
], JSON_UNESCAPED_UNICODE);

$conn->close();
?>
