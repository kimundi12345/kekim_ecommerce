<?php
require_once '../vendor/autoload.php'; // If using PHPMailer via Composer

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

function sendEmail($to, $subject, $message, $isHTML = true) {
    $mail = new PHPMailer(true);
    
    try {
        // Server settings
        $mail->SMTPDebug = SMTP::DEBUG_OFF; // Change to DEBUG_SERVER for testing
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com'; // Your SMTP server
        $mail->SMTPAuth   = true;
        $mail->Username   = 'jkimundi2001@gmail.com'; // Your email
        $mail->Password   = 'ksvdvvepwfizazsu'; // App password, not regular password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        
        // Recipients
        $mail->setFrom('jkimundi2001@gmail.com', 'Kekim sales');
        $mail->addAddress($to);
        
        // Content
        $mail->isHTML($isHTML);
        $mail->Subject = $subject;
        
        // Clean and encode message to avoid SMTP errors
        $mail->Body = cleanEmailContent($message);
        $mail->AltBody = strip_tags($message);
        
        // Add charset to avoid encoding issues
        $mail->CharSet = 'UTF-8';
        
        $mail->send();
        return ['success' => true, 'message' => 'Email sent successfully'];
        
    } catch (Exception $e) {
        return ['success' => false, 'message' => "Email failed: {$mail->ErrorInfo}"];
    }
}

function cleanEmailContent($content) {
    // Remove any invalid characters
    $content = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $content);
    
    // Ensure proper line endings
    $content = str_replace(["\r\n", "\r"], "\n", $content);
    
    // Remove any NULL bytes
    $content = str_replace("\0", '', $content);
    
    // Ensure valid UTF-8
    $content = mb_convert_encoding($content, 'UTF-8', 'UTF-8');
    
    return $content;
}

// Alternative: Use PHP's native mail function as fallback
function sendEmailNative($to, $subject, $message, $from = "noreply@kekim.com") {
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: " . $from . "\r\n";
    
    // Clean the message
    $message = cleanEmailContent($message);
    
    return mail($to, $subject, $message, $headers);
}
?>