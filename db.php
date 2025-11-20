<?php
require_once __DIR__ . '/config.php';

function db_connect() {
    $mysqli = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($mysqli->connect_errno) {
        die('DB 연결 실패: ' . $mysqli->connect_error);
    }
    // PHP5 + MySQL: set charset explicitly
    if (!$mysqli->set_charset('utf8')) {
        // Fallback if utf8mb4 not available on very old MySQL
        $mysqli->set_charset('utf8');
    }
    return $mysqli;
}
