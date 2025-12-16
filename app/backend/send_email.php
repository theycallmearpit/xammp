<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../../vendor/phpmailer/src/PHPMailer.php';
require_once __DIR__ . '/../../vendor/phpmailer/src/SMTP.php';
require_once __DIR__ . '/../../vendor/phpmailer/src/Exception.php';

function sendMail($to, $subject, $message) {
    $mail = new PHPMailer(true);

    try {
        // SMTP settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;

        // YOUR EMAIL + APP PASSWORD
        $mail->Username   = 'theycallmearpit43@gmail.com';
        $mail->Password   = 'ntlm jmqk uwps gugg';

        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Email details
        $mail->setFrom('theycallmearpit43@gmail.com', 'University ERP');
        $mail->addAddress($to);

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $message;

        return $mail->send();
    } catch (Exception $e) {
        return false;
    }
}