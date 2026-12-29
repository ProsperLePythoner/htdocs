<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Welcome Back</title>

    <link rel="stylesheet" href="css/styles.css">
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

            <form action="login.php" method="POST" class="login-form">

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
