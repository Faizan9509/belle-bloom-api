
<?php

require_once __DIR__ . "/../guard.php";
require_once __DIR__ . "/../../config/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "PUT") {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "message" => "Method not allowed."
    ]);
    exit;
}

$input = json_decode(file_get_contents("php://input"), true);

if (!is_array($input)) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Invalid request data."
    ]);
    exit;
}

$id = filter_var($input["id"] ?? null, FILTER_VALIDATE_INT);
$name = trim($input["name"] ?? "");
$category = trim($input["category"] ?? "");
$description = trim($input["description"] ?? "");
$price = $input["price"] ?? null;
$oldPrice = $input["oldPrice"] ?? null;
$image = trim($input["image"] ?? "");
$tag = trim($input["tag"] ?? "");

if (
    !$id ||
    $name === "" ||
    $category === "" ||
    !is_numeric($price)
) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Please provide valid product details."
    ]);
    exit;
}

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

if ($oldPrice !== null && $oldPrice !== "") {
    if (!is_numeric($oldPrice) || (float)$oldPrice < 0) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "message" => "Old price must be valid."
        ]);
        exit;
    }
} else {
    $oldPrice = null;
}

try {
    $stmt = $pdo->prepare("
        UPDATE products
        SET
            name = :name,
            category = :category,
            description = :description,
            price = :price,
            old_price = :old_price,
            image = :image,
            tag = :tag
        WHERE id = :id
    ");

    $stmt->execute([
        ":name" => $name,
        ":category" => $category,
        ":description" => $description,
        ":price" => $price,
        ":old_price" => $oldPrice,
        ":image" => $image,
        ":tag" => $tag,
        ":id" => $id
    ]);

    if ($stmt->rowCount() === 0) {
        $check = $pdo->prepare("SELECT id FROM products WHERE id = ?");
        $check->execute([$id]);

        if (!$check->fetch()) {
            http_response_code(404);
            echo json_encode([
                "success" => false,
                "message" => "Product not found."
            ]);
            exit;
        }
    }

    echo json_encode([
        "success" => true,
        "message" => "Product updated successfully."
    ]);

} catch (PDOException $e) {
    error_log("Update Product Error: " . $e->getMessage());

    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Unable to update product."
    ]);
}
