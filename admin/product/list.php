
<?php

require_once __DIR__ . "/../guard.php";
require_once __DIR__ . "/../../config/db.php";

try {
    $stmt = $pdo->query("
        SELECT id, name, category, description, price,
               old_price AS oldPrice, image, tag
        FROM products
        ORDER BY id DESC
    ");

    $products = $stmt->fetchAll();

    echo json_encode([
        "success" => true,
        "count" => count($products),
        "products" => $products
    ]);

} catch (PDOException $e) {
    error_log("Admin Product List Error: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to fetch products."
    ]);
}
