
<?php

header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(204);
    exit;
}

require_once __DIR__ . "/config.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Method not allowed"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$username = trim($data["username"] ?? "");
$password = $data["password"] ?? "";

if (
    $username === ADMIN_USERNAME &&
    password_verify($password, "$2y$12$6dDveKCV5hFz1rCa.n5eP.vsCGajxIxMWxW1JNPvoyk.oibnt2zO6")
) {
    session_regenerate_id(true);
    $_SESSION["admin_logged_in"] = true;

    echo json_encode([
        "success" => true,
        "message" => "Login successful"
    ]);
} else {
    http_response_code(401);

    echo json_encode([
        "success" => false,
        "message" => "Invalid username or password"
    ]);
}
