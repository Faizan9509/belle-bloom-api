
<?php

// CORS settings
header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

// Handle browser preflight request
if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(204);
    exit;
}

require_once __DIR__ . "/../config/db.php";

try {

    $stmt = $pdo->query("
        SELECT
            id,
            name,
            category,
            description,
            price,
            old_price AS oldPrice,
            image,
            tag
        FROM products
        ORDER BY id ASC
    ");

    $products = $stmt->fetchAll();

    echo json_encode([
        "success" => true,
        "count" => count($products),
        "products" => $products
    ]);

} catch (Throwable $e) {

    error_log("Products API Error: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to fetch products"
    ]);
}
