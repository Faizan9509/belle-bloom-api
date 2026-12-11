
<?php

header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Credentials: true");
header("Content-Type: application/json");

require_once __DIR__ . "/config.php";

if (!empty($_SESSION["admin_logged_in"])) {
    echo json_encode([
        "success" => true,
        "authenticated" => true
    ]);
} else {
    http_response_code(401);

    echo json_encode([
        "success" => false,
        "authenticated" => false
    ]);
}
