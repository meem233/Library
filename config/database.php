<?php
function db_connect()
{
    if (!function_exists('mysqli_connect')) {
        return null;
    }

    if (function_exists('mysqli_report') && defined('MYSQLI_REPORT_OFF')) {
        mysqli_report(MYSQLI_REPORT_OFF);
    }

    $host = getenv('DB_HOST') ?: '127.0.0.1';
    $user = getenv('DB_USER') ?: 'root';
    $pass = getenv('DB_PASS') ?: '';
    $name = getenv('DB_NAME') ?: 'library_management';
    $port = (int) (getenv('DB_PORT') ?: 3306);

    $connection = @mysqli_connect($host, $user, $pass, $name, $port);

    if (!$connection) {
        return null;
    }

    if (function_exists('mysqli_set_charset')) {
        mysqli_set_charset($connection, 'utf8mb4');
    }

    return $connection;
}
