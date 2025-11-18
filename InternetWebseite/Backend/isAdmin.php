<?php
header("Content-Type: application/json");

// DEINE IPv4-Adresse aus ipconfig:
$adminIP = "192.168.188.185";

$clientIP = $_SERVER['REMOTE_ADDR'];

echo json_encode([
    "admin" => ($clientIP === $adminIP)
]);
