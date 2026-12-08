<?php
session_start();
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
    $subject     = trim($_POST['subject'] ?? 'General Inquiry');
    $message     = trim($_POST['message'] ?? '');
    $pagename    = trim($_POST['vpage_name'] ?? 'Contact Us');
    $pageurl     = trim($_SERVER['HTTP_REFERER'] ?? '');

    if ($fullName === '' || $email === '' || $phone === '' || $message === '') {
        die("<script>alert('Please fill all required fields.'); history.back();</script>");
    }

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

    // 2. PHPMailer Settings
    $smtpHost     = 'mail.oripole.com';
    $smtpUser     = 'emails@oripole.com';
    $smtpPass     = 'IndiaOP@121';
    $adminEmail   = 'info@oripole.com';
    $isValidEmail = filter_var($email, FILTER_VALIDATE_EMAIL);

    // 2A. Admin ko Email Notification
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = $smtpHost;
        $mail->SMTPAuth   = true;
        $mail->Username   = $smtpUser;
        $mail->Password   = $smtpPass;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->Timeout    = 15;

        $mail->setFrom($smtpUser, 'OriPole Website');
        $mail->addAddress($adminEmail, 'OriPole Admin');
        if ($isValidEmail) {
            $mail->addReplyTo($email, $fullName);
        }

        $mail->isHTML(true);
        $mail->Subject = "New OriPole Inquiry: " . $subject;
        $mail->Body    = "
            <h3>" . htmlspecialchars($fullName) . " has a Query</h3>
            <p><b>Name:</b> " . htmlspecialchars($fullName) . "</p>
            <p><b>Email:</b> " . htmlspecialchars($email) . "</p>
            <p><b>Phone:</b> " . htmlspecialchars($countryCode . ' ' . $phone) . "</p>
            <p><b>Service Required:</b> " . htmlspecialchars($subject) . "</p>
            <p><b>Source Page:</b> " . htmlspecialchars($pagename) . "</p>
            <p><b>Message from " . htmlspecialchars($fullName) . ":</b><br>" . nl2br(htmlspecialchars($message)) . "</p>
        ";
        $mail->send();
    } catch (Exception $e) {
        error_log("OriPole Admin Mailer Error: " . $mail->ErrorInfo);
    }

    // 2B. User ko Confirmation Email
    if ($isValidEmail) {
        $userMail = new PHPMailer(true);
        try {
            $userMail->isSMTP();
            $userMail->Host       = $smtpHost;
            $userMail->SMTPAuth   = true;
            $userMail->Username   = $smtpUser;
            $userMail->Password   = $smtpPass;
            $userMail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $userMail->Port       = 587;
            $userMail->Timeout    = 15;

            $userMail->setFrom($smtpUser, 'OriPole');
            $userMail->addAddress($email, $fullName);

            $userMail->isHTML(true);
            $userMail->Subject = "Thank you for contacting OriPole";
            $userMail->Body    = "
                <p>Dear <b>" . htmlspecialchars($fullName) . "</b>,</p>
                <p>Thank you for reaching out to <b>OriPole</b> regarding <b>" . htmlspecialchars($subject) . "</b>. We have received your inquiry and our team will get back to you shortly.</p>
                <p>Best Regards,<br><b>OriPole Engineering &amp; Consulting</b></p>
            ";
            $userMail->send();
        } catch (Exception $e) {
            error_log("OriPole User Mailer Error: " . $userMail->ErrorInfo);
        }
    }

    // 3. Flowpilot WhatsApp Delivery
    $adminRecipientNumber = '917292001010';
    $userRecipientNumber  = ltrim(preg_replace('/\D+/', '', $phone), '0');
    if (strlen($userRecipientNumber) === 10) {
        $userRecipientNumber = '91' . $userRecipientNumber;
    }

    $adminwhatsappText = "🚨 New OriPole Contact Inquiry:\n👤 Name: " . $fullName
        . "\n📧 Email: " . $email
        . "\n📱 Phone: " . $countryCode . " " . $phone
        . "\n📝 Service: " . $subject
        . "\n💬 Message: " . $message;

    $userwhatsappText = "Hi " . $fullName . ", thank you for contacting OriPole! We have received your inquiry regarding " . $subject . " and will get back to you soon.";

    $whatsappMessages = [
        ['recipient' => 'admin', 'to' => $adminRecipientNumber, 'text' => $adminwhatsappText],
        ['recipient' => 'user',  'to' => $userRecipientNumber,  'text' => $userwhatsappText]
    ];

    $apiKey = getenv('FLOWPILOT_API_KEY') ?: 'wsk_SCGPhnWyBZvwgZ0IxBO9z4PEJpPbHKs4Ayfi7Vad';
    $url    = 'https://crm.flowpilot.in.net/api/v1/messages';

    if ($apiKey !== '' && function_exists('curl_init')) {
        foreach ($whatsappMessages as $whatsappMessage) {
            if ($whatsappMessage['to'] === '') {
                continue;
            }

            $payload = json_encode([
                'to'   => $whatsappMessage['to'],
                'type' => 'text',
                'text' => $whatsappMessage['text']
            ]);

            if ($payload === false) {
                continue;
            }

            $ch = curl_init($url);
            if ($ch === false) {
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
                $errorDetail = $response === false ? $curlError : 'HTTP ' . $httpCode;
                error_log('Flowpilot WhatsApp delivery failed for ' . $whatsappMessage['recipient'] . ': ' . $errorDetail);
            }
        }
    }

    // 4. Success Redirect
    header("Location: ../contact?submitted=1#contact-form-section");
    exit();
}
?>