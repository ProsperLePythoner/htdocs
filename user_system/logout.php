<?php

session_start();


// Only process logout requests submitted through POST

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit;
}


// Remove all session variables

$_SESSION = [];


// Delete the session cookie

if (ini_get("session.use_cookies")) {

    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        "",
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );

}


// Destroy the session

session_destroy();


// Redirect to login
header("Location: login.php");
exit;

?>
