<?php

$host = getenv('DB_HOST') ?: 'localhost';
$dbname = getenv('DB_NAME') ?: 'your_request';
$username = getenv('DB_USER') ?: 'helpdesk';
$password = getenv('DB_PASSWORD') ?: '2024@LIThelp';

try {
    $bdd = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
    $GLOBALS['bdd'] = $bdd;
} catch (PDOException $e) {
    $bdd = null;
    $GLOBALS['bdd'] = null;
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
