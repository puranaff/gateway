<?php
/**
 * pages/dbInfo.php — Database connection helper
 * Credentials loaded from .env via config/env.php
 */
error_reporting(0);

if (!defined('ENV_LOADED')) {
    require_once __DIR__ . '/../config/env.php';
}

date_default_timezone_set(getenv('APP_TIMEZONE') ?: 'Asia/Kolkata');

function connect_database() {
    $dbHost = getenv('DB_HOST');
    $dbLogin = getenv('DB_USERNAME');
    $dbPwd = getenv('DB_PASSWORD');
    $dbName = getenv('DB_NAME');
    $con = mysqli_connect($dbHost, $dbLogin, $dbPwd, $dbName);
    if (!$con) {
        error_log('DB Connection Error: ' . mysqli_connect_errno());
        http_response_code(500);
        exit('Service temporarily unavailable.');
    }
    return ($con);
}
?>