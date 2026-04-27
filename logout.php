<?php
// 1. Initialize the session
session_start();

/** * 2. PREVENT BROWSER CACHING 
 * These headers tell the browser that the data on the previous pages is expired.
 * This prevents the "Back Button" from showing the dashboard after logout.
 */
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT"); // A date in the past

// 3. Unset all session variables
$_SESSION = array();

/**
 * 4. DESTROY THE SESSION COOKIE
 * This physically removes the "key" from the user's browser.
 */
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 5. Destroy the session on the server
session_destroy();

// 6. Redirect back to the login page
header("Location: login.php?success=You have been successfully signed out.");
exit();
?>