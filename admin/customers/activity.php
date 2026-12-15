
<?php

header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/../guard.php";
require_once __DIR__ . "/../../config/db.php";

try {

    // Fetch customer activity with customer details
    $stmt = $pdo->query("
        SELECT
            ca.id,
            ca.customer_id,
            c.name,
            c.email,
            ca.activity_type,
            ca.created_at
        FROM customer_activity ca
        INNER JOIN customers c
            ON ca.customer_id = c.id
        ORDER BY ca.created_at DESC, ca.id DESC
    ");

    $activities = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Total registered customers
    $customerStmt = $pdo->query("
        SELECT COUNT(*) FROM customers
    ");

    $totalCustomers = (int) $customerStmt->fetchColumn();

    // Total registrations
    $registrationStmt = $pdo->query("
        SELECT COUNT(*)
        FROM customer_activity
        WHERE activity_type = 'registration'
    ");

    $totalRegistrations = (int) $registrationStmt->fetchColumn();

    // Total login activities
    $loginStmt = $pdo->query("
        SELECT COUNT(*)
        FROM customer_activity
        WHERE activity_type = 'login'
    ");

    $totalLogins = (int) $loginStmt->fetchColumn();

    // Send response
    echo json_encode([
        "success" => true,
        "totalCustomers" => $totalCustomers,
        "totalRegistrations" => $totalRegistrations,
        "totalLogins" => $totalLogins,
        "count" => count($activities),
        "activities" => $activities
    ]);

} catch (PDOException $e) {

    error_log("Customer Activity API Error: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to fetch customer activity."
    ]);
}
