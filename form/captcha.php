<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$num1 = rand(1, 9);
$num2 = rand(1, 9);
$_SESSION['contact_captcha'] = $num1 + $num2;

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
echo json_encode(['question' => "$num1 + $num2 = ?"]);