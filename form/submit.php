<?php
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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

    $stmt = $conn->prepare("INSERT INTO contact_table (full_name, email, countryCode, phone_number, subject, message, pagename, pageurl) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssss", $fullName, $email, $countryCode, $phone, $subject, $message, $pagename, $pageurl);

    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        // Agar aapke project mein clean URL (/contact) chalta hai toh ../contact?submitted=1#contact-form-section rakhein
        header("Location: ../contact.html?submitted=1#contact-form-section");
        exit();
    } else {
        $error = $stmt->error;
        $stmt->close();
        $conn->close();
        die("Database Error: " . htmlspecialchars($error));
    }
}
?>