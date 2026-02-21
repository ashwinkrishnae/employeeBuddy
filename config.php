<?php
/*
|--------------------------------------------------------------------------
| Secure Configuration File
|--------------------------------------------------------------------------
| - Database Connection
| - Session Security
| - Global Settings
|--------------------------------------------------------------------------
*/

// Prevent direct access if needed
if (basename(__FILE__) == basename($_SERVER["SCRIPT_FILENAME"])) {
    exit("Access Denied.");
}

/* -----------------------------------------------------------
   ENVIRONMENT SETTINGS
----------------------------------------------------------- */

// Change to false in production
define("APP_DEBUG", true);

if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Set default timezone
date_default_timezone_set("Asia/Kolkata");

// Base URL (adjust if project inside folder)
define("BASE_URL", "http://localhost/employeeBuddy/");


/* -----------------------------------------------------------
   DATABASE CONNECTION
----------------------------------------------------------- */

define("DB_HOST", "localhost");
define("DB_USER", "root");
define("DB_PASS", "");
define("DB_NAME", "employee_task_manager");

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    if (APP_DEBUG) {
        die("Database Connection Failed: " . $conn->connect_error);
    } else {
        die("Database connection error.");
    }
}

// Set charset for security
$conn->set_charset("utf8mb4");


/* -----------------------------------------------------------
   SECURE SESSION CONFIGURATION
----------------------------------------------------------- */

// Only start session if not already started
if (session_status() === PHP_SESSION_NONE) {

    // Secure cookie parameters
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => false, // change to true if using HTTPS
        'httponly' => true,
        'samesite' => 'Strict'
    ]);

    session_start();
}

?>
