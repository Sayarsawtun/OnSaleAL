<?php

// ============================================
// OSMS LOGIN SYSTEM
// ============================================

require_once __DIR__ . "/config.php";

require_once __DIR__ . "/auth.php";


// ============================================
// 1. Redirect Already Logged-in Users
// ============================================

if (isLoggedIn()) {

    header("Location: osms.php");

    exit;

}


// ============================================
// 2. Initialize Variables
// ============================================

$error = "";

$username = "";


// ============================================
// 3. Process Login Form
// ============================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {


    // Verify CSRF Token

    if (!verifyCsrfToken()) {

        $error = "Invalid request. Please refresh the page.";

    } else {


        // Get Form Data

        $username = trim($_POST["username"] ?? "");

        $password = $_POST["password"] ?? "";


        // Validate Empty Fields

        if ($username === "" || $password === "") {

            $error = "Please enter username and password.";

        } else {


            try {


                // =================================
                // 4. Find User in MySQL Database
                // =================================

                $sql = "
                    SELECT
                        UserId,
                        UserName,
                        PasswordHash,
                        FullName,
                        UserRoll,
                        IsActive

                    FROM users

                    WHERE UserName = :username

                    LIMIT 1
                ";

                $stmt = $pdo->prepare($sql);

                $stmt->execute([

                    ':username' => $username

                ]);

                $user = $stmt->fetch();


                // =================================
                // 5. Verify Password and Account
                // =================================

                if (

                    $user &&

                    $user['IsActive'] === 'Active' &&

                    password_verify(
                        $password,
                        $user['PasswordHash']
                    )

                ) {


                    // =================================
                    // 6. Regenerate Session ID
                    // =================================

                    session_regenerate_id(true);


                    // =================================
                    // 7. Store User Information
                    // =================================

                    $_SESSION['UserId'] = $user['UserId'];

                    $_SESSION['UserName'] = $user['UserName'];

                    $_SESSION['FullName'] = $user['FullName'];

                    $_SESSION['UserRoll'] = $user['UserRoll'];


                    // Create a new CSRF token

                    $_SESSION['csrf_token'] = bin2hex(
                        random_bytes(32)
                    );


                    // =================================
                    // 8. Redirect to Dashboard
                    // =================================

                    header("Location: osms.php");

                    exit;


                } else {


                    // Generic Error Message

                    $error = "Invalid username or password, or inactive account.";

                }


            } catch (PDOException $e) {


                error_log(
                    "OSMS Login Error: " . $e->getMessage()
                );

                $error = "Unable to process login. Please try again.";

            }

        }

    }

}

?>


<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>OSMS Login</title>


<style>

* {

    box-sizing: border-box;

}


body {

    margin: 0;

    padding: 0;

    font-family: Arial, sans-serif;

    background: linear-gradient(135deg, #667eea, #764ba2);

    min-height: 100vh;

    display: flex;

    justify-content: center;

    align-items: center;

}


.login-container {

    width: 100%;

    max-width: 420px;

    padding: 20px;

}


.login-card {

    background: #ffffff;

    padding: 35px;

    border-radius: 18px;

    box-shadow: 0 10px 35px rgba(0,0,0,0.18);

}


.logo {

    text-align: center;

    font-size: 42px;

    margin-bottom: 10px;

}


h2 {

    text-align: center;

    color: #333;

    margin-bottom: 8px;

}


.subtitle {

    text-align: center;

    color: #777;

    margin-bottom: 30px;

}


label {

    display: block;

    margin-bottom: 8px;

    font-weight: bold;

    color: #444;

}


input {

    width: 100%;

    padding: 13px;

    margin-bottom: 18px;

    border: 1px solid #ddd;

    border-radius: 8px;

    font-size: 15px;

}


input:focus {

    outline: none;

    border-color: #764ba2;

    box-shadow: 0 0 4px rgba(118,75,162,0.3);

}


.password-wrapper {

    position: relative;

}


.password-wrapper input {

    padding-right: 65px;

}


.show-password {

    position: absolute;

    right: 10px;

    top: 13px;

    border: none;

    background: none;

    color: #764ba2;

    cursor: pointer;

    font-weight: bold;

}


.login-button {

    width: 100%;

    padding: 14px;

    border: none;

    border-radius: 8px;

    background: linear-gradient(135deg, #667eea, #764ba2);

    color: white;

    font-size: 16px;

    font-weight: bold;

    cursor: pointer;

}


.login-button:hover {

    opacity: 0.9;

}


.error-message {

    background: #ffe5e5;

    color: #c62828;

    padding: 12px;

    border-radius: 8px;

    margin-bottom: 20px;

    text-align: center;

}


.footer {

    text-align: center;

    color: #888;

    font-size: 12px;

    margin-top: 25px;

}


</style>

</head>


<body>


<div class="login-container">


    <div class="login-card">


        <div class="logo">📊</div>


        <h2>OSMS Login</h2>


        <div class="subtitle">

            Online Sale Management System

        </div>



        <?php if ($error !== ""): ?>

            <div class="error-message">

                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>

            </div>

        <?php endif; ?>



        <form method="POST" action="login.php">


            <!-- CSRF Token -->

            <input

                type="hidden"

                name="csrf_token"

                value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>"

            >



            <!-- Username -->

            <label>Username</label>

            <input

                type="text"

                name="username"

                placeholder="Enter Username"

                value="<?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>"

                maxlength="50"

                autocomplete="username"

                required

            >



            <!-- Password -->

            <label>Password</label>


            <div class="password-wrapper">


                <input

                    type="password"

                    id="password"

                    name="password"

                    placeholder="Enter Password"

                    autocomplete="current-password"

                    required

                >


                <button

                    type="button"

                    class="show-password"

                    onclick="togglePassword()"

                >

                    Show

                </button>


            </div>



            <!-- Login Button -->

            <button

                type="submit"

                class="login-button"

            >

                Login

            </button>


        </form>



        <div class="footer">

            OSMS v2.0<br>

            Secure User Authentication

        </div>


    </div>


</div>



<script>

function togglePassword() {


    const passwordInput = document.getElementById("password");

    const button = document.querySelector(".show-password");


    if (passwordInput.type === "password") {

        passwordInput.type = "text";

        button.textContent = "Hide";

    } else {

        passwordInput.type = "password";

        button.textContent = "Show";

    }

}

</script>


</body>

</html>
