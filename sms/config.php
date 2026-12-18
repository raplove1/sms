<?php
session_start();

$conn = new mysqli("localhost", "root", "", "db_name");
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

function e($s) {
    return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
}

function require_login() {
    if (empty($_SESSION['admin'])) {
        header("Location: /sms/core files/login.php");
        exit;
    }
}