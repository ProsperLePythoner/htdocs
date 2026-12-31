<?php

// ========================================
// 1. START SESSION
// ========================================

session_start();


// ========================================
// 2. CHECK AUTHENTICATION
// ========================================

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard</title>

    <link rel="stylesheet" href="css/styles.css">

</head>

<body class="login-page">

    <main class="login-container">
        <section class="login-card">

            <div class="app-icon">
                <span>▦</span>
            </div>

            <h2>
                Welcome,
                <?php echo htmlspecialchars(
                    $_SESSION["first_name"],
                    ENT_QUOTES,
                    "UTF-8"
                ); ?>!
            </h2>

            <p class="login-description">
                You have successfully signed in to your account.
            </p>

            <div class="dashboard-info">

                <p>
                    <strong>Name:</strong>

                    <?php echo htmlspecialchars(
                        $_SESSION["first_name"] . " " .
                        $_SESSION["last_name"],
                        ENT_QUOTES,
                        "UTF-8"
                    ); ?>
                </p>

                <p>
                    <strong>Email:</strong>

                    <?php echo htmlspecialchars(
                        $_SESSION["email"],
                        ENT_QUOTES,
                        "UTF-8"
                    ); ?>
                </p>

            </div>

            <form action="logout.php" method="POST">
                <button type="submit" class="login-button">
                    Log out
                </button>
            </form>

        </section>
    </main>

</body>

</html>
