
<?php

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(200);
    exit;
}

require_once __DIR__ . "/../config/db.php";

function sendResponse($status, $message, $code = 200) {
    http_response_code($code);

    echo json_encode([
        "success" => $status,
        "message" => $message
    ]);

    exit;
}

// Only allow POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    sendResponse(false, "Invalid request method.", 405);
}

// Read JSON input
$data = json_decode(file_get_contents("php://input"), true);

if (!is_array($data)) {
    sendResponse(false, "Invalid request data.", 400);
}

// Get form values
$name = trim($data["name"] ?? "");
$email = strtolower(trim($data["email"] ?? ""));
$password = $data["password"] ?? "";

// Validate required fields
if ($name === "" || $email === "" || $password === "") {
    sendResponse(false, "Please fill in all required fields.", 400);
}

// Validate name
if (strlen($name) > 150) {
    sendResponse(false, "Name must not exceed 150 characters.", 400);
}

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    sendResponse(false, "Please enter a valid email address.", 400);
}

// Validate password
if (!is_string($password) || strlen($password) < 8) {
    sendResponse(false, "Password must contain at least 8 characters.", 400);
}

if (strlen($password) > 72) {
    sendResponse(false, "Password is too long.", 400);
}

try {
    // Check whether email already exists
    $check = $pdo->prepare(
        "SELECT id FROM customers WHERE email = :email LIMIT 1"
    );

    $check->execute([
        ":email" => $email
    ]);

    if ($check->fetch(PDO::FETCH_ASSOC)) {
        sendResponse(false, "An account with this email already exists.", 409);
    }

    // Hash password securely
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    // Insert customer
    $stmt = $pdo->prepare(
        "INSERT INTO customers (name, email, password_hash)
         VALUES (:name, :email, :password_hash)"
    );

    $stmt->execute([
        ":name" => $name,
        ":email" => $email,
        ":password_hash" => $passwordHash
    ]);

    sendResponse(true, "Registration successful. You can now log in.", 201);

} catch (PDOException $e) {

    // Handle duplicate email safely
    if ($e->getCode() === "23000") {
        sendResponse(false, "An account with this email already exists.", 409);
    }

    error_log("Customer registration error: " . $e->getMessage());

    sendResponse(false, "Registration failed. Please try again later.", 500);
}
