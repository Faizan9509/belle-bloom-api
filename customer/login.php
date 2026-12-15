
<?php

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Credentials: true");
header("Cache-Control: no-store");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(200);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "message" => "Invalid request method."
    ]);
    exit;
}

require_once __DIR__ . "/../config/db.php";

// Customer session
session_name("BELLE_BLOOM_CUSTOMER_SESSION");

session_set_cookie_params([
    "lifetime" => 0,
    "path" => "/",
    "secure" => false,
    "httponly" => true,
    "samesite" => "Lax"
]);

session_start();

function sendResponse($success, $message, $code = 200, $customer = null) {
    http_response_code($code);

    $response = [
        "success" => $success,
        "message" => $message
    ];

    if ($customer !== null) {
        $response["customer"] = $customer;
    }

    echo json_encode($response);
    exit;
}

// Read JSON input
$data = json_decode(file_get_contents("php://input"), true);

if (!is_array($data)) {
    sendResponse(false, "Invalid request data.", 400);
}

// Login details
$email = strtolower(trim($data["email"] ?? ""));
$password = $data["password"] ?? "";

// Validate fields
if ($email === "" || $password === "") {
    sendResponse(false, "Please enter your email and password.", 400);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    sendResponse(false, "Please enter a valid email address.", 400);
}

try {

    // Find customer
    $stmt = $pdo->prepare(
        "SELECT id, name, email, password_hash
         FROM customers
         WHERE email = :email
         LIMIT 1"
    );

    $stmt->execute([
        ":email" => $email
    ]);

    $customer = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verify password
    if (!$customer || !password_verify($password, $customer["password_hash"])) {
        sendResponse(false, "Invalid email or password.", 401);
    }

    // Prevent session fixation
    session_regenerate_id(true);

    // Store customer details in session
    $_SESSION["customer_logged_in"] = true;
    $_SESSION["customer_id"] = $customer["id"];
    $_SESSION["customer_name"] = $customer["name"];
    $_SESSION["customer_email"] = $customer["email"];

    // Record successful login activity
    $activity = $pdo->prepare(
        "INSERT INTO customer_activity (customer_id, activity_type)
         VALUES (:customer_id, :activity_type)"
    );

    $activity->execute([
        ":customer_id" => $customer["id"],
        ":activity_type" => "login"
    ]);

    // Return customer details without password hash
    sendResponse(
        true,
        "Login successful.",
        200,
        [
            "id" => $customer["id"],
            "name" => $customer["name"],
            "email" => $customer["email"]
        ]
    );

} catch (PDOException $e) {

    error_log("Customer login error: " . $e->getMessage());

    sendResponse(false, "Login failed. Please try again later.", 500);
}
