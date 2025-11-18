<?php
header("Content-Type: application/json");

// Richtiger absoluter Serverpfad zu deinem Bilderordner
$folderPath = __DIR__ . "/../../InternetWebseiteBilder/";

// URL-Pfad für den Zugriff
$baseUrl = "https://192.168.188.185:91/InternetWebseiteBilder/";

if (!is_dir($folderPath)) {
    echo json_encode(["error" => "Bilderordner nicht gefunden"]);
    exit;
}

$files = array_diff(scandir($folderPath), ['.', '..']);
$images = [];

foreach ($files as $file) {
    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    if (in_array($ext, ["jpg", "jpeg", "png", "gif", "webp"])) {
        $images[] = $baseUrl . $file;
    }
}

echo json_encode($images);
?>
