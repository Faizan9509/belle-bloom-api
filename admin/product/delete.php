
<?php

require_once __DIR__ . "/../guard.php";
require_once __DIR__ . "/../../config/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "DELETE") {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "message" => "Method not allowed."
    ]);
    exit;
}

$input = json_decode(file_get_contents("php://input"), true);

$id = filter_var(
    $input["id"] ?? null,
    FILTER_VALIDATE_INT
);

if (!$id || $id <= 0) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Valid product ID is required."
    ]);
    exit;
}

try {
    $stmt = $pdo->prepare(
        "DELETE FROM products WHERE id = :id"
    );

    $stmt->execute([":id" => $id]);

    if ($stmt->rowCount() === 0) {
        http_response_code(404);
        echo json_encode([
            "success" => false,
            "message" => "Product not found."
        ]);
        exit;
    }

    echo json_encode([
        "success" => true,
        "message" => "Product deleted successfully."
    ]);

} catch (PDOException $e) {
    error_log("Delete Product Error: " . $e->getMessage());

    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Unable to delete product."
    ]);
}
