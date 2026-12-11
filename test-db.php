<?php

try {
    $pdo = new PDO(
        "mysql:unix_socket=/tmp/mysql.sock;dbname=belle_bloom;charset=utf8mb4",
        "belle_api",
        "BloomAPI#2026Secure!"
    );

    echo "SUCCESS: PHP connected to MySQL!";

} catch (PDOException $e) {
    echo "ERROR: " . $e->getMessage();
}
