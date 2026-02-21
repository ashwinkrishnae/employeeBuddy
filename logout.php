<?php
session_start();
require_once "config.php"; // mysqli connection ($conn)

// Only if user is logged in
if (isset($_SESSION["user_id"])) {

    $userId = $_SESSION["user_id"];

    // Update logout time in database
    $stmt = $conn->prepare("UPDATE users SET last_logout = NOW() WHERE id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $stmt->close();
}

// Unset all session variables
$_SESSION = [];

// Delete session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Destroy the session
session_destroy();

// Regenerate new clean session
session_start();
session_regenerate_id(true);

// Prevent back button caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

// Redirect to login page with message
header("Location: login.php?logout=success");
exit();
?>