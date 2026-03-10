<?php
$db_host = getenv('MYSQL_HOST') ?: 'db';
$db_user = getenv('MYSQL_USER') ?: 'honeypot';
$db_pass = getenv('MYSQL_PASSWORD') ?: 'honeypot123';
$db_name = getenv('MYSQL_DATABASE') ?: 'honeypot';

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
