<?php

// ============================================
// OSMS AUTHENTICATION SYSTEM
// ============================================

// 1. Configure PHP Session Security

ini_set('session.use_strict_mode', '1');

ini_set('session.use_only_cookies', '1');


// 2. Configure Session Cookie

$isHttps = (
    !empty($_SERVER['HTTPS']) &&
    $_SERVER['HTTPS'] !== 'off'
);

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax'
]);


// 3. Start Session

if (session_status() === PHP_SESSION_NONE) {

    session_start();

}


// ============================================
// 4. Check Login Status
// ============================================

function isLoggedIn(): bool
{

    return isset($_SESSION['UserId']);

}


// ============================================
// 5. Protect Private Pages
// ============================================

function requireLogin(): void
{

    if (!isLoggedIn()) {

        header("Location: /OSMS_SQL_PHPCG/login.php");

        exit;

    }

}


// ============================================
// 6. Get Current User Information
// ============================================

function currentUser(): array
{

    return [

        'UserId' => $_SESSION['UserId'] ?? '',

        'UserName' => $_SESSION['UserName'] ?? '',

        'FullName' => $_SESSION['FullName'] ?? '',

        'UserRoll' => $_SESSION['UserRoll'] ?? ''

    ];

}


// ============================================
// 7. Check User Role
// ============================================

function requireRole(array $allowedRoles): void
{

    requireLogin();

    $userRole = $_SESSION['UserRoll'] ?? '';

    if (!in_array($userRole, $allowedRoles, true)) {

        http_response_code(403);

        exit("Access Denied: You do not have permission.");

    }

}


// ============================================
// 8. Generate CSRF Token
// ============================================

function csrfToken(): string
{

    if (empty($_SESSION['csrf_token'])) {

        $_SESSION['csrf_token'] = bin2hex(
            random_bytes(32)
        );

    }

    return $_SESSION['csrf_token'];

}


// ============================================
// 9. Verify CSRF Token
// ============================================

function verifyCsrfToken(): bool
{

    $token = $_POST['csrf_token'] ?? '';

    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);

}


// ============================================
// END AUTHENTICATION
// ============================================

?>
