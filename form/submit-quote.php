<?php
ini_set('display_errors', '0');
error_reporting(E_ALL);
ini_set('log_errors', '1');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/PHPMailer/src/Exception.php';
require __DIR__ . '/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/PHPMailer/src/SMTP.php';

header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    exit();
}

// 1. CAPTCHA Verification
$userCaptcha = trim($_POST['captcha_ans'] ?? '');
if (empty($_SESSION['contact_captcha']) || $userCaptcha === '' || (int)$userCaptcha !== (int)$_SESSION['contact_captcha']) {
    unset($_SESSION['contact_captcha']);
    echo json_encode(['status' => 'error', 'message' => 'Invalid Security Check answer. Please refresh and solve the math question.']);
    exit();
}
unset($_SESSION['contact_captcha']);

$fullName    = trim($_POST['name'] ?? '');
$email       = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$countryCode = trim($_POST['countryCode'] ?? '+91');
$phone       = trim($_POST['phone'] ?? '');
$userOtp     = trim($_POST['whatsapp_otp'] ?? '');
$subject     = trim($_POST['subject'] ?? 'Custom Quote Request');
$message     = trim($_POST['message'] ?? '');
$pagename    = trim($_POST['vpage_name'] ?? 'Get A Quote Modal');
$pageurl     = trim($_SERVER['HTTP_REFERER'] ?? '');

if ($fullName === '' || $email === '' || $phone === '' || $message === '') {
    echo json_encode(['status' => 'error', 'message' => 'Please fill all required fields.']);
    exit();
}

// Format International Phone Number
$cleanCode  = preg_replace('/\D+/', '', $countryCode);
$cleanPhone = ltrim(preg_replace('/\D+/', '', $phone), '0');
if ($cleanPhone === '') {
    $userRecipientNumber = '';
} elseif (strlen($cleanPhone) === 10) {
    $userRecipientNumber = ($cleanCode !== '' ? $cleanCode : '91') . $cleanPhone;
} else {
    $userRecipientNumber = $cleanPhone;
}

// 2. WhatsApp OTP Verification
$savedOtp      = $_SESSION['oripole_contact_otp'] ?? '';
$savedOtpPhone = $_SESSION['oripole_contact_otp_phone'] ?? '';
$savedOtpExp   = (int)($_SESSION['oripole_contact_otp_exp'] ?? 0);

if (
    $userOtp === '' ||
    $savedOtp === '' ||
    time() > $savedOtpExp ||
    !hash_equals((string)$savedOtp, (string)$userOtp) ||
    $savedOtpPhone !== $userRecipientNumber
) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid or expired WhatsApp OTP. Please click Send OTP and enter the 6-digit code.']);
    exit();
}

unset($_SESSION['oripole_contact_otp'], $_SESSION['oripole_contact_otp_phone'], $_SESSION['oripole_contact_otp_exp']);

// 3. Auto-create & sync columns in quote_requests table
$conn->query("CREATE TABLE IF NOT EXISTS quote_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    countryCode VARCHAR(15) NOT NULL DEFAULT '+91',
    phone_number VARCHAR(30) NOT NULL,
    email VARCHAR(150) NOT NULL,
    subject TEXT NOT NULL,
    message TEXT NOT NULL,
    pagename VARCHAR(255) DEFAULT '',
    pageurl VARCHAR(500) DEFAULT '',
    submitTime DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$requiredColumns = [
    'countryCode'  => "VARCHAR(15) NOT NULL DEFAULT '+91'",
    'phone_number' => "VARCHAR(30) NOT NULL DEFAULT ''",
    'subject'      => "TEXT NOT NULL",
    'pagename'     => "VARCHAR(255) DEFAULT ''",
    'pageurl'      => "VARCHAR(500) DEFAULT ''",
    'submitTime'   => "DATETIME DEFAULT CURRENT_TIMESTAMP"
];

foreach ($requiredColumns as $colName => $colDef) {
    $colCheck = $conn->query("SHOW COLUMNS FROM quote_requests LIKE '{$colName}'");
    if ($colCheck && $colCheck->num_rows === 0) {
        $conn->query("ALTER TABLE quote_requests ADD COLUMN {$colName} {$colDef}");
    }
}

$stmt = $conn->prepare("INSERT INTO quote_requests (full_name, email, countryCode, phone_number, subject, message, pagename, pageurl, submitTime) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
$stmt->bind_param("ssssssss", $fullName, $email, $countryCode, $phone, $subject, $message, $pagename, $pageurl);

if (!$stmt->execute()) {
    $err = $stmt->error;
    $stmt->close();
    $conn->close();
    error_log('OriPole Quote DB Error: ' . $err);
    echo json_encode(['status' => 'error', 'message' => 'Database error while saving quote request.']);
    exit();
}
$stmt->close();
$conn->close();

// 4. PHPMailer Helper
$smtpHosts    = ['mail.oripole.com', '103.133.214.192'];
$smtpUser     = 'info@oripole.com';
$smtpPass     = 'IndiaOP@121';
$adminEmail   = 'info@oripole.com';
$isValidEmail = filter_var($email, FILTER_VALIDATE_EMAIL);

$sendSmtpMail = function ($toEmail, $toName, $mailSubject, $mailBody, $replyToEmail = '', $replyToName = '') use ($smtpHosts, $smtpUser, $smtpPass) {
    $transports = [
        ['secure' => PHPMailer::ENCRYPTION_STARTTLS, 'port' => 587],
        ['secure' => PHPMailer::ENCRYPTION_SMTPS,    'port' => 465]
    ];

    foreach ($smtpHosts as $host) {
        foreach ($transports as $t) {
            $mailer = new PHPMailer(true);
            try {
                $mailer->isSMTP();
                $mailer->Host        = $host;
                $mailer->SMTPAuth    = true;
                $mailer->Username    = $smtpUser;
                $mailer->Password    = $smtpPass;
                $mailer->SMTPSecure  = $t['secure'];
                $mailer->Port        = $t['port'];
                $mailer->Timeout     = 10;
                $mailer->CharSet     = 'UTF-8';
                $mailer->SMTPOptions = [
                    'ssl' => [
                        'verify_peer'       => false,
                        'verify_peer_name'  => false,
                        'allow_self_signed' => true
                    ]
                ];

                $mailer->setFrom($smtpUser, 'OriPole');
                $mailer->addAddress($toEmail, $toName);
                if ($replyToEmail !== '') {
                    $mailer->addReplyTo($replyToEmail, $replyToName);
                }

                $mailer->isHTML(true);
                $mailer->Subject = $mailSubject;
                $mailer->Body    = $mailBody;
                $mailer->send();
                return true;
            } catch (Exception $e) {
                error_log("OriPole Quote SMTP failed ({$host}:{$t['port']}): " . $mailer->ErrorInfo);
            }
        }
    }
    return false;
};

// Admin Email
$adminBody = "
    <h3>New Quote Request from " . htmlspecialchars($fullName) . " (WhatsApp Verified)</h3>
    <p><b>Name:</b> " . htmlspecialchars($fullName) . "</p>
    <p><b>Email:</b> " . htmlspecialchars($email) . "</p>
    <p><b>Phone:</b> " . htmlspecialchars($countryCode . ' ' . $phone) . "</p>
    <p><b>Services Required:</b> " . htmlspecialchars($subject) . "</p>
    <p><b>Requested From Page:</b> " . htmlspecialchars($pagename) . "</p>
    <p><b>Project Scope:</b><br>" . nl2br(htmlspecialchars($message)) . "</p>
";
$sendSmtpMail($adminEmail, 'OriPole Admin', "New OriPole Quote Request: " . $subject, $adminBody, $isValidEmail ? $email : '', $fullName);

// Client Email
if ($isValidEmail) {
    $userBody = "
        <p>Dear <b>" . htmlspecialchars($fullName) . "</b>,</p>
        <p>Thank you for requesting a custom quote from <b>OriPole</b> for <b>" . htmlspecialchars($subject) . "</b>. Our solutions team is reviewing your scope and will share a proposal shortly.</p>
        <p><b>Your Request Summary:</b><br>" . nl2br(htmlspecialchars($message)) . "</p>
        <p>Best Regards,<br><b>OriPole Engineering &amp; Consulting</b></p>
    ";
    $sendSmtpMail($email, $fullName, "Your Quote Request — OriPole", $userBody);
}

// 5. Flowpilot WhatsApp Delivery (Admin + Client)
$adminRecipientNumber = '917292001010';
$adminwhatsappText = "💼 New OriPole QUOTE Request (Verified):\n👤 Name: " . $fullName
    . "\n📧 Email: " . $email
    . "\n📱 Phone: " . $countryCode . " " . $phone
    . "\n🛠 Services: " . $subject
    . "\n📄 Page: " . $pagename
    . "\n💬 Scope: " . $message;

$userwhatsappText = "Hi " . $fullName . ", thank you for requesting a quote from OriPole for " . $subject . "! Our engineering team will review your requirements and share a proposal soon.";

$apiKey = 'wsk_gwYsPspdthF4WmbECvnW0p8fdeC0YgGtnxQ93tpd';
$url    = 'https://crm.flowpilot.in.net/api/v1/messages';

if (function_exists('curl_init')) {
    foreach ([['to' => $adminRecipientNumber, 'text' => $adminwhatsappText], ['to' => $userRecipientNumber, 'text' => $userwhatsappText]] as $msg) {
        if ($msg['to'] === '') continue;
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode(['to' => $msg['to'], 'type' => 'text', 'text' => $msg['text']]),
            CURLOPT_HTTPHEADER     => ['Authorization: Bearer ' . $apiKey, 'Content-Type: application/json'],
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT        => 25
        ]);
        curl_exec($ch);
        curl_close($ch);
    }
}

echo json_encode([
    'status'  => 'success',
    'message' => 'Thank you! Your quote request has been submitted. Our team will reach out shortly.'
]);
exit();
?>