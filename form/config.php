<?php
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';

if ($host === 'localhost' || $host === '127.0.0.1') {
    $servername = "localhost";
    $username   = "root";
    $password   = "";
    $dbname     = "oripole_bodb";
} else {
    $servername = "localhost";
    $username   = "oripole_bodb";
    $password   = "vRuZABw3pLFbWU2FkBW2";
    $dbname     = "oripole_bodb";
}

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>