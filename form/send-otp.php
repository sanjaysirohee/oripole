<?php
ini_set('display_errors', '0');
error_reporting(E_ALL);
ini_set('log_errors', '1');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    exit();
}

$countryCode = trim($_POST['countryCode'] ?? '+91');
$phone       = trim($_POST['phone'] ?? '');
$name        = trim($_POST['name'] ?? 'User');

$cleanCode  = preg_replace('/\D+/', '', $countryCode);
$cleanPhone = ltrim(preg_replace('/\D+/', '', $phone), '0');

if ($cleanPhone === '' || strlen($cleanPhone) < 7 || strlen($cleanPhone) > 15) {
    echo json_encode(['status' => 'error', 'message' => 'Please enter a valid phone number first.']);
    exit();
}

if (strlen($cleanPhone) === 10) {
    $recipientNumber = ($cleanCode !== '' ? $cleanCode : '91') . $cleanPhone;
} else {
    $recipientNumber = $cleanPhone;
}

// 30-second cooldown check
if (!empty($_SESSION['oripole_otp_last_sent']) && (time() - (int)$_SESSION['oripole_otp_last_sent']) < 30) {
    $wait = 30 - (time() - (int)$_SESSION['oripole_otp_last_sent']);
    echo json_encode(['status' => 'error', 'message' => "Please wait {$wait} seconds before requesting a new OTP."]);
    exit();
}

// 6-digit OTP generate & save in session (valid for 10 minutes)
$otp = (string)random_int(100000, 999999);
$_SESSION['oripole_contact_otp']      = $otp;
$_SESSION['oripole_contact_otp_phone'] = $recipientNumber;
$_SESSION['oripole_contact_otp_exp']  = time() + 600;
$_SESSION['oripole_otp_last_sent']    = time();

$otpText = "🔐 OriPole Verification Code: *" . $otp . "*\nHi " . ($name !== '' ? $name : 'there') . ", use this OTP to verify your contact inquiry. Valid for 10 minutes.";

$apiKey = 'wsk_gwYsPspdthF4WmbECvnW0p8fdeC0YgGtnxQ93tpd';
$url    = 'https://crm.flowpilot.in.net/api/v1/messages';

if (!function_exists('curl_init')) {
    echo json_encode(['status' => 'error', 'message' => 'Server cURL is not enabled.']);
    exit();
}

$payload = json_encode([
    'to'   => $recipientNumber,
    'type' => 'text',
    'text' => $otpText
]);

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => $payload,
    CURLOPT_HTTPHEADER     => [
        'Authorization: Bearer ' . $apiKey,
        'Content-Type: application/json'
    ],
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_CONNECTTIMEOUT => 10,
    CURLOPT_TIMEOUT        => 25
]);

$response  = curl_exec($ch);
$httpCode  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);
curl_close($ch);

if ($response !== false && $httpCode >= 200 && $httpCode < 300) {
    echo json_encode([
        'status'  => 'success',
        'message' => 'OTP sent to your WhatsApp (+' . $recipientNumber . ').'
    ]);
} else {
    $detail = $response === false ? $curlError : 'HTTP ' . $httpCode . ' | ' . $response;
    error_log('OriPole OTP WhatsApp failed: ' . $detail);
    echo json_encode([
        'status'  => 'error',
        'message' => 'Failed to send WhatsApp OTP. Please check the number and try again.'
    ]);
}
?>