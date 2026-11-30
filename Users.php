<?php

// ==================================================
// OSMS USER MANAGEMENT
// File: modules/Users.php
// ==================================================


// 1. Load Database Configuration

require_once __DIR__ . "/../config.php";


// 2. Load Authentication Functions

require_once __DIR__ . "/../auth.php";


// ==================================================
// 3. Check Existing User Records
// ==================================================

$stmt = $pdo->query("SELECT COUNT(*) FROM users");

$totalUsers = (int)$stmt->fetchColumn();


// ==================================================
// 4. First Admin Setup
// ==================================================

$setupMode = ($totalUsers === 0);


// If users already exist, require Admin login.

if (!$setupMode) {

    requireRole(['Admin']);

}


// ==================================================
// 5. Initialize Variables
// ==================================================

$message = "";

$error = "";


// ==================================================
// 6. Generate User ID
// ==================================================

function generateUserId(PDO $pdo): string
{

    do {

        $userId = "US" . date("Y") . str_pad(
            (string)random_int(1, 999999),
            6,
            "0",
            STR_PAD_LEFT
        );

        $stmt = $pdo->prepare(
            "SELECT COUNT(*) FROM users WHERE UserId = ?"
        );

        $stmt->execute([$userId]);

        $exists = (int)$stmt->fetchColumn();

    } while ($exists > 0);


    return $userId;

}


// ==================================================
// 7. Process Form Submission
// ==================================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {


    // CSRF Validation

    if (!verifyCsrfToken()) {

        $error = "Invalid security token. Please refresh the page.";

    } else {


        // Get Form Values

        $username = trim($_POST["UserName"] ?? "");

        $password = $_POST["Password"] ?? "";

        $fullName = trim($_POST["FullName"] ?? "");

        $userRoll = $setupMode
            ? "Admin"
            : trim($_POST["UserRoll"] ?? "");

        $isActive = "Active";


        // Validate Username

        if (
            $username === "" ||
            !preg_match('/\A[a-zA-Z0-9_.-]{3,50}\z/', $username)
        ) {

            $error = "Username must contain 3-50 letters, numbers, dots, underscores or hyphens.";

        }


        // Validate Password

        elseif (strlen($password) < 12) {

            $error = "Password must contain at least 12 characters.";

        }


        // Validate Full Name

        elseif ($fullName === "") {

            $error = "Please enter the user's full name.";

        }


        // Validate User Role

        elseif (
            !$setupMode &&
            !in_array($userRoll, ['Admin', 'Manager', 'Staff', 'Viewer'], true)
        ) {

            $error = "Invalid user role.";

        }


        // Continue if Validation Passed

        else {


            try {


                // Check Duplicate Username

                $check = $pdo->prepare(
                    "SELECT COUNT(*) FROM users WHERE UserName = ?"
                );

                $check->execute([$username]);


                if ((int)$check->fetchColumn() > 0) {

                    $error = "This username already exists.";

                } else {


                    // =================================
                    // First Admin Setup Transaction
                    // =================================

                    if ($setupMode) {

                        $pdo->beginTransaction();

                        // Lock/check the user table before
                        // creating the first Admin account.

                        $check = $pdo->query(
                            "SELECT COUNT(*) FROM users FOR UPDATE"
                        );

                        if ((int)$check->fetchColumn() !== 0) {

                            throw new RuntimeException(
                                "An account has already been created. Refresh the page."
                            );

                        }

                    }


                    // Generate User ID

                    $userId = generateUserId($pdo);


                    // Create Secure Password Hash

                    $passwordHash = password_hash(
                        $password,
                        PASSWORD_DEFAULT
                    );


                    // Insert User Record

                    $sql = "

                        INSERT INTO users

                        (
                            UserId,
                            UserName,
                            PasswordHash,
                            FullName,
                            UserRoll,
                            IsActive,
                            CreatedDate,
                            ModifiedDate
                        )

                        VALUES

                        (
                            :UserId,
                            :UserName,
                            :PasswordHash,
                            :FullName,
                            :UserRoll,
                            :IsActive,
                            NOW(),
                            NOW()
                        )

                    ";


                    $stmt = $pdo->prepare($sql);


                    $stmt->execute([

                        ':UserId' => $userId,

                        ':UserName' => $username,

                        ':PasswordHash' => $passwordHash,

                        ':FullName' => $fullName,

                        ':UserRoll' => $userRoll,

                        ':IsActive' => $isActive

                    ]);


                    // Commit First Admin Transaction

                    if ($setupMode) {

                        $pdo->commit();

                    }


                    $message = $setupMode

                        ? "First Admin account created successfully. Please log in."

                        : "New user created successfully.";


                    // Clear Password Input

                    $password = "";


                    // Redirect after First Admin Creation

                    if ($setupMode) {

                        header(
                            "Location: ../login.php?setup=success"
                        );

                        exit;

                    }

                }


            } catch (Throwable $e) {


                if (
                    $setupMode &&
                    $pdo->inTransaction()
                ) {

                    $pdo->rollBack();

                }


                error_log(
                    "OSMS User Management Error: " . $e->getMessage()
                );


                $error = "Unable to create user. Please check the database configuration and try again.";

            }

        }

    }

}


// ==================================================
// 8. Retrieve User Records
// ==================================================

$users = [];


if (!$setupMode) {

    $sql = "

        SELECT

            UserId,
            UserName,
            FullName,
            UserRoll,
            IsActive,
            CreatedDate

        FROM users

        ORDER BY CreatedDate DESC

    ";

    $stmt = $pdo->query($sql);

    $users = $stmt->fetchAll();

}


// ==================================================
// 9. Output Escape Function
// ==================================================

function e($value): string
{

    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );

}

?>


<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>OSMS - User Management</title>


<style>

* {

    box-sizing: border-box;

}


body {

    margin: 0;

    padding: 25px;

    font-family: Arial, sans-serif;

    background: linear-gradient(135deg, #667eea, #764ba2);

    min-height: 100vh;

}


.container {

    max-width: 1150px;

    margin: auto;

    background: #f8fafc;

    padding: 25px;

    border-radius: 18px;

    box-shadow: 0 10px 30px rgba(0,0,0,0.15);

}


.header {

    display: flex;

    justify-content: space-between;

    align-items: center;

    flex-wrap: wrap;

    gap: 12px;

    margin-bottom: 25px;

}


.header h1 {

    color: #333;

    margin: 0;

}


.card {

    background: white;

    border-radius: 12px;

    padding: 22px;

    margin-bottom: 25px;

    box-shadow: 0 3px 12px rgba(0,0,0,0.05);

}


.form-grid {

    display: grid;

    grid-template-columns: repeat(2, 1fr);

    gap: 18px;

}


.form-group {

    margin-bottom: 15px;

}


label {

    display: block;

    font-weight: bold;

    margin-bottom: 8px;

    color: #444;

}


input, select {

    width: 100%;

    padding: 12px;

    border: 1px solid #ddd;

    border-radius: 8px;

    font-size: 14px;

}


button {

    border: none;

    padding: 12px 20px;

    border-radius: 8px;

    background: #764ba2;

    color: white;

    cursor: pointer;

    font-weight: bold;

}


button:hover {

    opacity: 0.9;

}


.success {

    background: #dff5e5;

    color: #176b35;

    padding: 12px;

    border-radius: 8px;

    margin-bottom: 15px;

}


.error {

    background: #ffe5e5;

    color: #b42318;

    padding: 12px;

    border-radius: 8px;

    margin-bottom: 15px;

}


.table-wrapper {

    overflow-x: auto;

}


table {

    width: 100%;

    border-collapse: collapse;

    min-width: 750px;

}


th, td {

    padding: 12px;

    border-bottom: 1px solid #eee;

    text-align: left;

}


th {

    background: #eeeaf8;

    color: #51347a;

}


.badge {

    display: inline-block;

    padding: 5px 10px;

    border-radius: 20px;

    background: #dff5e5;

    color: #176b35;

}


.setup-note {

    color: #666;

    line-height: 1.7;

    margin-bottom: 20px;

}


.footer {

    text-align: center;

    color: #888;

    margin-top: 25px;

    font-size: 12px;

}


@media(max-width:700px) {

    body {

        padding: 10px;

    }

    .container {

        padding: 15px;

    }

    .form-grid {

        grid-template-columns: 1fr;

    }

}


</style>

</head>


<body>


<div class="container">


    <div class="header">

        <h1>👤 OSMS User Management</h1>

        <?php if (!$setupMode): ?>

            <a href="../osms.php">Back to Dashboard</a>

        <?php endif; ?>

    </div>


    <?php if ($setupMode): ?>

        <div class="card">

            <h2>🔐 First Administrator Setup</h2>

            <div class="setup-note">

                <strong>English:</strong>

                No user accounts exist yet. Create the first

                Administrator account to begin using OSMS.

                <br><br>

                <strong>မြန်မာ:</strong>

                User Account များ မရှိသေးပါ။

                OSMS ကို စတင်အသုံးပြုနိုင်ရန်

                ပထမဆုံး Admin Account ကို ဖန်တီးပါ။

            </div>

    <?php else: ?>

        <div class="card">

            <h2>➕ Add New User</h2>

    <?php endif; ?>


        <?php if ($error !== ""): ?>

            <div class="error">

                <?= e($error) ?>

            </div>

        <?php endif; ?>


        <?php if ($message !== ""): ?>

            <div class="success">

                <?= e($message) ?>

            </div>

        <?php endif; ?>


        <form method="POST">


            <input

                type="hidden"

                name="csrf_token"

                value="<?= e(csrfToken()) ?>"

            >


            <div class="form-grid">


                <div class="form-group">

                    <label>Username</label>

                    <input

                        type="text"

                        name="UserName"

                        minlength="3"

                        maxlength="50"

                        autocomplete="username"

                        required

                    >

                </div>


                <div class="form-group">

                    <label>Password</label>

                    <input

                        type="password"

                        name="Password"

                        minlength="12"

                        autocomplete="new-password"

                        required

                    >

                </div>


                <div class="form-group">

                    <label>Full Name</label>

                    <input

                        type="text"

                        name="FullName"

                        maxlength="100"

                        required

                    >

                </div>


                <?php if ($setupMode): ?>

                    <div class="form-group">

                        <label>User Role</label>

                        <input

                            type="text"

                            value="Admin"

                            readonly

                        >

                        <small>

                            The first account is automatically assigned Admin.

                        </small>

                    </div>

                <?php else: ?>

                    <div class="form-group">

                        <label>User Role</label>

                        <select name="UserRoll" required>

                            <option value="">Select Role</option>

                            <option value="Admin">Admin</option>

                            <option value="Manager">Manager</option>

                            <option value="Staff">Staff</option>

                            <option value="Viewer">Viewer</option>

                        </select>

                    </div>

                <?php endif; ?>


            </div>


            <button type="submit">

                <?= $setupMode

                    ? "Create First Admin Account"

                    : "Save New User"

                ?>

            </button>


        </form>


    </div>


    <?php if (!$setupMode): ?>


        <div class="card">

            <h2>📋 User Records</h2>


            <div class="table-wrapper">


                <table>


                    <thead>

                        <tr>

                            <th>No.</th>

                            <th>User ID</th>

                            <th>Username</th>

                            <th>Full Name</th>

                            <th>User Role</th>

                            <th>Status</th>

                            <th>Created Date</th>

                        </tr>

                    </thead>


                    <tbody>


                        <?php foreach ($users as $index => $user): ?>


                            <tr>

                                <td>

                                    <?= $index + 1 ?>

                                </td>


                                <td>

                                    <?= e($user['UserId']) ?>

                                </td>


                                <td>

                                    <?= e($user['UserName']) ?>

                                </td>


                                <td>

                                    <?= e($user['FullName']) ?>

                                </td>


                                <td>

                                    <?= e($user['UserRoll']) ?>

                                </td>


                                <td>

                                    <span class="badge">

                                        <?= e($user['IsActive']) ?>

                                    </span>

                                </td>


                                <td>

                                    <?= e($user['CreatedDate']) ?>

                                </td>


                            </tr>


                        <?php endforeach; ?>


                    </tbody>


                </table>


            </div>


        </div>


        <div class="card">

            <form method="POST" action="../logout.php">

                <input

                    type="hidden"

                    name="csrf_token"

                    value="<?= e(csrfToken()) ?>"

                >

                <button type="submit">

                    Logout

                </button>

            </form>

        </div>


    <?php endif; ?>


    <div class="footer">

        OSMS v2.0 – User Management System

    </div>


</div>


</body>

</html>
