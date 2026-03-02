
<?php

define('BASE_URL', 	   'http://localhost/payroll/');
define('REG_URL', 	   'http://localhost/payroll/registration/');
define('COMPANY_NAME', 'Payroll Management System');

// MySQL Database Details - Use environment variables in production
define('DB_USER', getenv('DB_USER') ?: 'minexx');
define('DB_PASSWORD', getenv('DB_PASSWORD') ?: 'Minexx2024$');
define('DB_NAME', getenv('DB_NAME') ?: 'btestPos');
define('DB_PREFIX', 'wy_');

// GCP Cloud SQL configuration
$connectionName = getenv('CLOUD_SQL_CONNECTION_NAME') ?: "minexx-dashboard:us-central1:minexx-database";
$publicIP = getenv('DB_HOST') ?: "34.44.186.153";

// Email Constant
define("PHPMAILER_SMTPSECURE", 	 "ssl");
define("PHPMAILER_HOST", 		     "WEB");
define("PHPMAILER_PORT", 		     "PORT_NUMBER");
define("PHPMAILER_USERNAME", 	   "EMAIL_ADDR");
define("PHPMAILER_PASSWORD", 	   "PASSWORD");
define("PHPMAILER_FROM", 		     "EMAIL_ADDR");
define("PHPMAILER_FROMNAME", 	   "Payroll Management System");
define("PHPMAILER_WORDWRAP", 	   "50");

ini_set("display_errors", 0);

date_default_timezone_set("Asia/Kolkata");

// Check if running on GCP (App Engine or Compute Engine)
$isGCP = (getenv('GAE_INSTANCE') !== false) || file_exists('/cloudsql/' . $connectionName);

if ($isGCP) {
    // Running on GCP - Use Unix socket connection
    $host = "localhost";
    $socket = "/cloudsql/" . $connectionName;
    
    $db = mysqli_connect($host, DB_USER, DB_PASSWORD, DB_NAME, null, $socket);
    $connectionType = "GCP Unix Socket";
} else {
    // Running locally or external server - Use public IP connection
    $host = $publicIP;
    
    $db = mysqli_connect($host, DB_USER, DB_PASSWORD, DB_NAME);
    $connectionType = "Public IP: " . $host;
}

// Check connection
if (mysqli_connect_errno()) {
    die("Failed to connect to MySQL: " . mysqli_connect_error() . "<br>Attempted connection type: " . $connectionType);
}

// Set character set for proper UTF-8 support
mysqli_set_charset($db, "utf8mb4");

// Optional: Log connection info to a file instead of echoing
// error_log("Connected to database: " . DB_NAME . " via " . $connectionType);

session_start();


// *** FOR PDF, please get the mpdf60 folder and paste it under project directory and uncomment the below 2 lines of code ***

// include(dirname(__FILE__) . '/mpdf60/mpdf.php');
// $mpdf = new mPDF();


include(dirname(__FILE__) . '/functions.php');

if ( isset($_SESSION['Admin_ID']) && isset($_SESSION['Login_Type']) )
  $userData = GetDataByIDAndType($_SESSION['Admin_ID'], $_SESSION['Login_Type']);
else
  $userData = array();

?>
