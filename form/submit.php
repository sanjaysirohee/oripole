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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 0. CAPTCHA Verification
    $userCaptcha = trim($_POST['captcha_ans'] ?? '');
    if (empty($_SESSION['contact_captcha']) || $userCaptcha === '' || (int)$userCaptcha !== (int)$_SESSION['contact_captcha']) {
        unset($_SESSION['contact_captcha']);
        header("Location: ../contact?captcha_error=1#contact-form-section");
        exit();
    }
    unset($_SESSION['contact_captcha']);

    $fullName    = trim($_POST['name'] ?? '');
    $email       = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $countryCode = trim($_POST['countryCode'] ?? '+91');
    $phone       = trim($_POST['phone'] ?? '');
    $userOtp     = trim($_POST['whatsapp_otp'] ?? '');
    $subject     = trim($_POST['subject'] ?? 'General Inquiry');
    $message     = trim($_POST['message'] ?? '');
    $pagename    = trim($_POST['vpage_name'] ?? 'Contact Us');
    $pageurl     = trim($_SERVER['HTTP_REFERER'] ?? '');

    if ($fullName === '' || $email === '' || $phone === '' || $message === '') {
        die("<script>alert('Please fill all required fields.'); history.back();</script>");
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

    // 0B. WhatsApp OTP Verification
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
        header("Location: ../contact?otp_error=1#contact-form-section");
        exit();
    }

    // Clear used OTP from session
    unset($_SESSION['oripole_contact_otp'], $_SESSION['oripole_contact_otp_phone'], $_SESSION['oripole_contact_otp_exp']);

    // 1. Database mein record save karein
    $stmt = $conn->prepare("INSERT INTO contact_table (full_name, email, countryCode, phone_number, subject, message, pagename, pageurl) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssss", $fullName, $email, $countryCode, $phone, $subject, $message, $pagename, $pageurl);

    if (!$stmt->execute()) {
        $error = $stmt->error;
        $stmt->close();
        $conn->close();
        die("Database Error: " . htmlspecialchars($error));
    }
    $stmt->close();
    $conn->close();

    // 2. PHPMailer Helper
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
                    error_log("OriPole SMTP failed ({$host}:{$t['port']}): " . $mailer->ErrorInfo);
                }
            }
        }
        return false;
    };

    // 2A. Admin ko Email Notification
    $adminBody = "
        <h3>" . htmlspecialchars($fullName) . " has a Query (WhatsApp Verified)</h3>
        <p><b>Name:</b> " . htmlspecialchars($fullName) . "</p>
        <p><b>Email:</b> " . htmlspecialchars($email) . "</p>
        <p><b>Phone:</b> " . htmlspecialchars($countryCode . ' ' . $phone) . "</p>
        <p><b>Service Required:</b> " . htmlspecialchars($subject) . "</p>
        <p><b>Source Page:</b> " . htmlspecialchars($pagename) . "</p>
        <p><b>Message from " . htmlspecialchars($fullName) . ":</b><br>" . nl2br(htmlspecialchars($message)) . "</p>
    ";
    $adminMailSent = $sendSmtpMail(
        $adminEmail,
        'OriPole Admin',
        "New OriPole Inquiry: " . $subject,
        $adminBody,
        $isValidEmail ? $email : '',
        $fullName
    );

    // 2B. Client ko Confirmation Email
    $userMailSent = true;
    if ($isValidEmail) {
        $userBody = "
            <p>Dear <b>" . htmlspecialchars($fullName) . "</b>,</p>
            <p>Thank you for reaching out to <b>OriPole</b> regarding <b>" . htmlspecialchars($subject) . "</b>. We have received your inquiry and our team will get back to you shortly.</p>
            <p><b>Your Inquiry Summary:</b><br>" . nl2br(htmlspecialchars($message)) . "</p>
            <p>Best Regards,<br><b>OriPole Engineering &amp; Consulting</b></p>
        ";
        $userMailSent = $sendSmtpMail(
            $email,
            $fullName,
            "Thank you for contacting OriPole",
            $userBody
        );
    }

    // 3. Flowpilot WhatsApp Delivery (Admin + Client)
    $adminRecipientNumber = '917292001010';

    $adminwhatsappText = "🚨 New OriPole Contact Inquiry (Verified):\n👤 Name: " . $fullName
        . "\n📧 Email: " . $email
        . "\n📱 Phone: " . $countryCode . " " . $phone
        . "\n📝 Service: " . $subject
        . "\n📄 Page: " . $pagename
        . "\n💬 Message: " . $message;

    $userwhatsappText = "Hi " . $fullName . ", thank you for contacting OriPole! We have received your inquiry regarding " . $subject . " and our team will get back to you soon.";

    $whatsappMessages = [
        ['recipient' => 'admin', 'to' => $adminRecipientNumber, 'text' => $adminwhatsappText],
        ['recipient' => 'user',  'to' => $userRecipientNumber,  'text' => $userwhatsappText]
    ];

    $apiKey = 'wsk_gwYsPspdthF4WmbECvnW0p8fdeC0YgGtnxQ93tpd';
    $url    = 'https://crm.flowpilot.in.net/api/v1/messages';
    $whatsappDeliveryFailed = false;

    if (function_exists('curl_init')) {
        foreach ($whatsappMessages as $whatsappMessage) {
            if ($whatsappMessage['to'] === '') {
                $whatsappDeliveryFailed = true;
                continue;
            }

            $payload = json_encode([
                'to'   => $whatsappMessage['to'],
                'type' => 'text',
                'text' => $whatsappMessage['text']
            ]);

            if ($payload === false) {
                $whatsappDeliveryFailed = true;
                continue;
            }

            $ch = curl_init($url);
            if ($ch === false) {
                $whatsappDeliveryFailed = true;
                continue;
            }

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

            if ($response === false || $httpCode < 200 || $httpCode >= 300) {
                $errorDetail = $response === false ? $curlError : 'HTTP ' . $httpCode . ' | ' . $response;
                error_log('OriPole Flowpilot WhatsApp failed for ' . $whatsappMessage['recipient'] . ': ' . $errorDetail);
                $whatsappDeliveryFailed = true;
            }
        }
    } else {
        error_log('OriPole Flowpilot WhatsApp failed: cURL not enabled.');
        $whatsappDeliveryFailed = true;
    }

    // 4. Success Redirect
    $mailFailedFlag = (!$adminMailSent || !$userMailSent) ? "&mail_error=1" : "";
    $waFailedFlag   = $whatsappDeliveryFailed ? "&wa_error=1" : "";
    header("Location: ../contact?submitted=1" . $mailFailedFlag . $waFailedFlag . "#contact-form-section");
    exit();
}
?>