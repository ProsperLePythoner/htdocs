<?php

// ========================================
// 1. START SESSION
// ========================================

session_start();


// ========================================
// 2. DATABASE CONNECTION
// ========================================

require_once __DIR__ . "/db/database.php";

$error = "";


// ========================================
// 3. PROCESS LOGIN SUBMISSION
// ========================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Retrieve submitted credentials

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";


    // ========================================
    // 4. VALIDATE INPUT
    // ========================================

    if ($email === "" || $password === "") {
        $error = "Please enter both email and password.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {

        try {
            // ========================================
            // 5. FIND REGISTERED USER
            // ========================================

            $sql = "SELECT id, first_name, last_name, email, password
                    FROM register
                    WHERE email = :email
                    LIMIT 1";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ":email" => $email
            ]);

            $user = $stmt->fetch();


            // ========================================
            // 6. VERIFY PASSWORD
            // ========================================

            if ($user && password_verify($password, $user["password"])) {
                // Regenerate session ID after authentication
                session_regenerate_id(true);


                // ========================================
                // 7. STORE USER SESSION
                // ========================================
                $_SESSION["user_id"] = $user["id"];
                $_SESSION["first_name"] = $user["first_name"];
                $_SESSION["last_name"] = $user["last_name"];
                $_SESSION["email"] = $user["email"];


                // ========================================
                // 8. REDIRECT TO DASHBOARD
                // ========================================
                header("Location: dashboard.php");

                exit;

            } else {
                $error = "Incorrect email or password.";
            }

        } catch (PDOException $e) {
            $error = "Login is temporarily unavailable. Please try again.";
        }
    }
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Welcome Back</title>

    <link rel="stylesheet" href="css/styles.css">

    <script src="js/validation.js" defer></script>
</head>

<body class="login-page">

    <main class="login-container">

        <section class="login-card">

            <div class="app-icon">
                <span>▦</span>
            </div>

            <h2>Welcome back</h2>

            <p class="login-description">
                Please enter your details to sign in to your account.
            </p>


            <!-- LOGIN ERROR MESSAGE -->
            <?php if ($error !== ""): ?>
                <div class="form-message error-message">

                    <?php echo htmlspecialchars(
                        $error,
                        ENT_QUOTES,
                        "UTF-8"
                    ); ?>

                </div>

            <?php endif; ?>


            <!-- LOGIN FORM -->
            <form action="login.php" method="POST"
                  class="login-form" novalidate>

                <div class="form-group">

                    <label for="email">Email</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="name@company.com"
                    >

                </div>


                <div class="form-group">

                    <div class="password-heading">

                        <label for="password">Password</label>

                        <a href="#">Forgot password?</a>

                    </div>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                    >

                </div>


                <button type="submit" class="login-button">
                    Sign in
                </button>

            </form>


            <p class="login-footer">
                Don't have an account?
                <a href="register.php">Sign up</a>
            </p>

        </section>
    </main>

</body>

</html>
