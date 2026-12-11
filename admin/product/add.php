
<?php

require_once __DIR__ . "/../guard.php";
require_once __DIR__ . "/../../config/db.php";

// Allow only POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);

    echo json_encode([
        "success" => false,
        "message" => "Method not allowed."
    ]);

    exit;
}

// Read JSON input
$input = json_decode(file_get_contents("php://input"), true);

// Validate JSON
if (!is_array($input)) {
    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "Invalid request data."
    ]);

    exit;
}

// Get product details
$name = trim($input["name"] ?? "");
$category = trim($input["category"] ?? "");
$description = trim($input["description"] ?? "");
$price = $input["price"] ?? null;
$oldPrice = $input["oldPrice"] ?? null;
$image = trim($input["image"] ?? "");
$tag = trim($input["tag"] ?? "");

// Validate required fields
if ($name === "" || $category === "" || !is_numeric($price)) {
    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "Product name, category and valid price are required."
    ]);

    exit;
}

// Validate field lengths and prices
if (
    strlen($name) > 150 ||
    strlen($category) > 100 ||
    strlen($image) > 500 ||
    strlen($tag) > 50 ||
    (float)$price < 0
) {
    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "One or more product fields are invalid."
    ]);

    exit;
}

// Validate optional old price
if ($oldPrice !== null && $oldPrice !== "") {
    if (!is_numeric($oldPrice) || (float)$oldPrice < 0) {
        http_response_code(400);

        echo json_encode([
            "success" => false,
            "message" => "Old price must be a valid non-negative number."
        ]);

        exit;
    }
} else {
    $oldPrice = null;
}

try {

    // Insert product into database
    $stmt = $pdo->prepare("
        INSERT INTO products
        (name, category, description, price, old_price, image, tag)
        VALUES
        (:name, :category, :description, :price, :old_price, :image, :tag)
    ");

    $stmt->execute([
        ":name" => $name,
        ":category" => $category,
        ":description" => $description,
        ":price" => $price,
        ":old_price" => $oldPrice,
        ":image" => $image,
        ":tag" => $tag
    ]);

    // Return success response
    http_response_code(201);

    echo json_encode([
        "success" => true,
        "message" => "Product added successfully.",
        "productId" => $pdo->lastInsertId()
    ]);

} catch (PDOException $e) {

    error_log("Add Product Error: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to add product. Please try again."
    ]);
}
