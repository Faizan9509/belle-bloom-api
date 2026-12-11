
<?php

$dbname = "belle_bloom";
$username = "belle_api";
$password = "BloomAPI#2026Secure!";

try {
    $pdo = new PDO(
        "mysql:host=127.0.0.1;port=3306;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    error_log("Belle & Bloom DB Error: " . $e->getMessage());

    http_response_code(500);

    header("Content-Type: application/json");

    die(json_encode([
        "success" => false,
        "message" => "Database connection failed"
    ]));
}
