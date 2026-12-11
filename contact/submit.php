
<?php

header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(204);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "message" => "Only POST requests are allowed"
    ]);
    exit;
}

require_once __DIR__ . "/../config/db.php";

try {
    $data = json_decode(file_get_contents("php://input"), true);

    if (!is_array($data)) {
        throw new InvalidArgumentException("Invalid request data");
    }

    $name = trim($data["name"] ?? "");
    $email = trim($data["email"] ?? "");
    $subject = trim($data["subject"] ?? "");
    $message = trim($data["message"] ?? "");

    if ($name === "" || $email === "" ||
        $subject === "" || $message === "") {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "message" => "Please fill in all fields"
        ]);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "message" => "Invalid email address"
        ]);
        exit;
    }

    // Store subject and message together in the existing message column.
    $combinedMessage = "Subject: " . $subject .
                       "\n\nMessage:\n" . $message;

    $stmt = $pdo->prepare("
        INSERT INTO contacts (name, email, message)
        VALUES (:name, :email, :message)
    ");

    $stmt->execute([
        ":name" => $name,
        ":email" => $email,
        ":message" => $combinedMessage
    ]);

    echo json_encode([
        "success" => true,
        "message" => "Contact details saved successfully",
        "contactId" => $pdo->lastInsertId()
    ]);

} catch (InvalidArgumentException $e) {
    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);

} catch (Throwable $e) {
    error_log("Contact API Error: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to save your contact details"
    ]);
}
