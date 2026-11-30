<?php

// ============================================
// OSMS LOGOUT SYSTEM
// ============================================

require_once __DIR__ . "/auth.php";


// ============================================
// 1. Allow POST Requests Only
// ============================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    http_response_code(405);

    exit("Method Not Allowed.");

}


// ============================================
// 2. Verify CSRF Token
// ============================================

if (!verifyCsrfToken()) {

    http_response_code(403);

    exit("Invalid security token.");

}


// ============================================
// 3. Clear Session Data
// ============================================

$_SESSION = [];


// ============================================
// 4. Delete Session Cookie
// ============================================

if (ini_get("session.use_cookies")) {

    $params = session_get_cookie_params();

    setcookie(

        session_name(),

        '',

        time() - 42000,

        $params['path'],

        $params['domain'],

        $params['secure'],

        $params['httponly']

    );

}


// ============================================
// 5. Destroy Session
// ============================================

session_destroy();


// ============================================
// 6. Redirect to Login
// ============================================

header("Location: login.php");

exit;

?>
