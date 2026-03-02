<?php

define('BASE_URL', 	   'https://btech-testp-426415920655.us-central1.run.app/');
define('REG_URL', 	   'https://btech-testp-426415920655.us-central1.run.app/');
define('COMPANY_NAME', 'Payroll Management System');

// MySQL Database Details - Use environment variables in production
define('DB_USER', getenv('DB_USER') ?: 'minexx'); 
define('DB_PASSWORD', getenv('DB_PASSWORD') ?: 'Minexx2024$');
define('DB_NAME', getenv('DB_NAME') ?: 'PBtech_test');
define('DB_PREFIX', 'wy_');

// GCP Cloud SQL configuration
$connectionName = getenv('CLOUD_SQL_CONNECTION_NAME') ?: "minexx-dashboard:us-central1:minexx-database";
$publicIP = getenv('DB_HOST') ?: "34.44.186.153";

// Email Configuration
define("PHPMAILER_SMTPSECURE", 	 "ssl");
define("PHPMAILER_HOST", 		     "WEB");
define("PHPMAILER_PORT", 		     "PORT_NUMBER");
define("PHPMAILER_USERNAME", 	   "EMAIL_ADDR");
define("PHPMAILER_PASSWORD", 	   "PASSWORD");
define("PHPMAILER_FROM", 		     "EMAIL_ADDR");
define("PHPMAILER_FROMNAME", 	   "Payroll Management System");
define("PHPMAILER_WORDWRAP", 	   "50");

// Error logging setup (important for debugging)
ini_set("display_errors", 0);
ini_set("log_errors", 1);
ini_set("error_log", "/tmp/php-error.log");

date_default_timezone_set("Asia/Kolkata");

// Determine environment and connect to database
$isGCP = (getenv('GAE_INSTANCE') !== false) || (getenv('K_SERVICE') !== false);

$db = null;
$connectionType = "";

if ($isGCP) {
    // Running on GCP Cloud Run/App Engine - Use Unix socket
    $socketPath = "/cloudsql/" . $connectionName;
    
    // Cloud SQL connection via Unix socket
    $db = mysqli_init();
    mysqli_real_connect(
        $db,
        null,              // hostname (null for socket)
        DB_USER,
        DB_PASSWORD,
        DB_NAME,
        null,              // port (null for socket)
        $socketPath,       // socket path
        MYSQLI_CLIENT_SSL_DONT_VERIFY_SERVER_CERT
    );
    
    $connectionType = "GCP Unix Socket: " . $socketPath;
    
    // If socket connection fails, try TCP with public IP
    if (mysqli_connect_errno()) {
        error_log("Unix socket connection failed, trying TCP: " . mysqli_connect_error());
        
        $db = mysqli_connect($publicIP, DB_USER, DB_PASSWORD, DB_NAME, 3306);
        $connectionType = "GCP TCP: " . $publicIP;
    }
} else {
    // Running locally - Use localhost connection
    $host = "localhost";
    $username = "root";
    $password = "Password";
    $database = "payroll_mdb";
    
    $db = mysqli_connect($host, $username, $password, $database);
    $connectionType = "Local Development: " . $host;
}

// Check connection
if (!$db || mysqli_connect_errno()) {
    $error = "Failed to connect to MySQL: " . mysqli_connect_error() . 
             "<br>Attempted connection type: " . $connectionType .
             "<br>Connection Name: " . $connectionName .
             "<br>Public IP: " . $publicIP;
    
    error_log($error);
    die($error);
}

// Set character set for proper UTF-8 support
mysqli_set_charset($db, "utf8mb4");

// Start session with proper configuration for Cloud Run
if (session_status() === PHP_SESSION_NONE) {
    // Configure session for Cloud Run (stateless environment)
    ini_set('session.save_handler', 'files');
    ini_set('session.save_path', '/tmp');
    ini_set('session.gc_probability', 1);
    ini_set('session.gc_divisor', 100);
    
    session_start();
}

include(dirname(__FILE__) . '/functions.php');

// Include language configuration for multi-language support
include(dirname(__FILE__) . '/language-config.php');

if (isset($_SESSION['Admin_ID']) && isset($_SESSION['Login_Type'])) {
    $userData = GetDataByIDAndType($_SESSION['Admin_ID'], $_SESSION['Login_Type']);
} else {
    $userData = array();
}
 
?>