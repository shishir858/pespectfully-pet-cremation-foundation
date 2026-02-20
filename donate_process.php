<?php
// Load PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'assets/phpmailer/Exception.php';
require 'assets/phpmailer/PHPMailer.php';
require 'assets/phpmailer/SMTP.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars(trim($_POST['donor_name'] ?? ''));
    $phone = htmlspecialchars(trim($_POST['donor_phone'] ?? ''));
    $amount = htmlspecialchars(trim($_POST['donation_amount'] ?? ''));
    $to = 'shishir4.ssp@gmail.com';

    // File upload
    $screenshotPath = '';
    $screenshotName = '';
    if (isset($_FILES['payment_screenshot']) && $_FILES['payment_screenshot']['error'] === UPLOAD_ERR_OK) {
        $tmpName = $_FILES['payment_screenshot']['tmp_name'];
        $screenshotName = basename($_FILES['payment_screenshot']['name']);
        $screenshotPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . uniqid('donate_', true) . '_' . $screenshotName;
        move_uploaded_file($tmpName, $screenshotPath);
    }

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.hostinger.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'enquiry01@sspsoftproindia.com';
        $mail->Password = '?2ML!FZciI';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('enquiry01@sspsoftproindia.com', 'Donation Form');
        $mail->addAddress($to);
        if ($screenshotPath && file_exists($screenshotPath)) {
            $mail->addAttachment($screenshotPath, $screenshotName);
        }

        $mail->isHTML(true);
        $mail->Subject = 'New Donation Received';
        $mail->Body = '<h3>New Donation Details</h3>' .
            '<p><strong>Name:</strong> ' . $name . '</p>' .
            '<p><strong>Phone:</strong> ' . $phone . '</p>' .
            '<p><strong>Amount:</strong> ₹' . $amount . '</p>';

        $mail->send();
        if ($screenshotPath && file_exists($screenshotPath)) {
            unlink($screenshotPath);
        }
        // Success
        header('Location: donate.php?status=success');
        exit;
    } catch (Exception $e) {
        if ($screenshotPath && file_exists($screenshotPath)) {
            unlink($screenshotPath);
        }
        // Error
        header('Location: donate.php?status=error');
        exit;
    }
} else {
    header('Location: donate.php');
    exit;
}
