<?php

// ==========================================
// OSMS DATABASE CONFIGURATION
// ==========================================

// 1. Database Server
$db_host = "localhost";

// 2. Database Name
$db_name = "osms_db";

// 3. Database Username
$db_user = "root";

// 4. Database Password
$db_pass = "";

// ==========================================
// PDO DATABASE CONNECTION
// ==========================================

try {

    // Create MySQL PDO Connection

    $dsn = "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4";

    $pdo = new PDO(
        $dsn,
        $db_user,
        $db_pass
    );

    // Set PDO Error Mode

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    // Return Database Records as Associative Arrays

    $pdo->setAttribute(
        PDO::ATTR_DEFAULT_FETCH_MODE,
        PDO::FETCH_ASSOC
    );

    // Disable Emulated Prepared Statements

    $pdo->setAttribute(
        PDO::ATTR_EMULATE_PREPARES,
        false
    );

} catch (PDOException $e) {

    // Database Connection Error

    error_log("OSMS Database Error: " . $e->getMessage());

    http_response_code(500);

    exit("Database connection failed. Please check the OSMS database configuration.");

}

?>
