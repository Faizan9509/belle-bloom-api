
<?php

require_once __DIR__ . "/../guard.php";
require_once __DIR__ . "/../../config/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "message" => "Method not allowed."
    ]);
    exit;
}

try {
    $stmt = $pdo->prepare("
        SELECT
            id,
            name,
            email,
            phone,
            message,
            created_at
        FROM contacts
        ORDER BY created_at DESC
    ");

    $stmt->execute();

    $enquiries = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "success" => true,
        "count" => count($enquiries),
        "enquiries" => $enquiries
    ]);

} catch (PDOException $e) {
    error_log("Fetch Enquiries Error: " . $e->getMessage());

    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Unable to fetch customer enquiries."
    ]);
}
