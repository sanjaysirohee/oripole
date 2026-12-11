<?php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    exit;
}

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/PHPMailer/src/Exception.php';
require_once __DIR__ . '/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if (!isset($conn) || !($conn instanceof mysqli) || $conn->connect_error) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed.']);
    exit;
}

$email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$sourcePage = trim($_POST['source_page'] ?? $_SERVER['HTTP_REFERER'] ?? 'Website');

if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Please enter a valid email address.']);
    exit;
}

$createSql = "CREATE TABLE IF NOT EXISTS newsletter_subscribers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    source_page VARCHAR(255) DEFAULT 'Website',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (!$conn->query($createSql)) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database table error: ' . $conn->error]);
    exit;
}

$stmt = $conn->prepare("INSERT INTO newsletter_subscribers (email, source_page) VALUES (?, ?) ON DUPLICATE KEY UPDATE source_page = VALUES(source_page)");
if (!$stmt) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database prepare failed: ' . $conn->error]);
    exit;
}

$stmt->bind_param("ss", $email, $sourcePage);
if (!$stmt->execute()) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Failed to save subscription: ' . $stmt->error]);
    $stmt->close();
    exit;
}
$stmt->close();

$smtpHosts  = ['mail.oripole.com', '103.133.214.192'];
$smtpUser   = 'info@oripole.com';
$smtpPass   = 'IndiaOP@121';
$adminEmail = 'info@oripole.com';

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
                error_log("OriPole Newsletter SMTP failed ({$host}:{$t['port']}): " . $mailer->ErrorInfo);
            }
        }
    }
    return false;
};

// 1. Admin / Client ko mail
$adminBody = "
    <h3>New Newsletter Subscriber</h3>
    <p><b>Email:</b> " . htmlspecialchars($email) . "</p>
    <p><b>Source Page:</b> " . htmlspecialchars($sourcePage) . "</p>
    <p><b>Date:</b> " . htmlspecialchars(date('Y-m-d H:i:s')) . "</p>
";
$sendSmtpMail($adminEmail, 'OriPole Admin', 'New OriPole Newsletter Subscription', $adminBody, $email, $email);

// 2. Subscriber / Customer ko confirmation mail
$userBody = "
    <p>Dear Subscriber,</p>
    <p>Thank you for subscribing to <b>OriPole</b> updates on AI workflows, web engineering, and software automation.</p>
    <p>Best Regards,<br><b>OriPole Engineering &amp; Consulting</b></p>
";
$sendSmtpMail($email, $email, 'Thank you for subscribing to OriPole', $userBody, $adminEmail, 'OriPole');

echo json_encode([
    'status' => 'success',
    'message' => 'Thank you! Your message has been sent successfully. Check your mail for further information'
]);