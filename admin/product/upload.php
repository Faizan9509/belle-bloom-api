
<?php

require_once __DIR__ . "/../guard.php";

$uploadDir = __DIR__ . "/../../uploads/products/";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "message" => "Only POST requests are allowed."
    ]);
    exit;
}

if (!isset($_FILES["image"])) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Please select an image."
    ]);
    exit;
}

$file = $_FILES["image"];

if ($file["error"] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Image upload failed."
    ]);
    exit;
}

// Maximum file size: 5 MB
if ($file["size"] > 5 * 1024 * 1024) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Image must be smaller than 5 MB."
    ]);
    exit;
}

// Verify actual image type
$imageInfo = getimagesize($file["tmp_name"]);

if ($imageInfo === false) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Please upload a valid image."
    ]);
    exit;
}

$allowedTypes = [
    IMAGETYPE_JPEG => "jpg",
    IMAGETYPE_PNG => "png",
    IMAGETYPE_WEBP => "webp"
];

$imageType = $imageInfo[2];

if (!isset($allowedTypes[$imageType])) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Only JPG, PNG and WEBP images are allowed."
    ]);
    exit;
}

// Generate a unique filename
$extension = $allowedTypes[$imageType];
$fileName = bin2hex(random_bytes(16)) . "." . $extension;

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

$destination = $uploadDir . $fileName;

if (!move_uploaded_file($file["tmp_name"], $destination)) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Could not save the uploaded image."
    ]);
    exit;
}

echo json_encode([
    "success" => true,
    "message" => "Image uploaded successfully.",
    "image" => "uploads/products/" . $fileName
]);

?>
