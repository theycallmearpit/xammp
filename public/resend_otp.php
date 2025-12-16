<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/backend/Database.php';
require_once __DIR__ . '/../app/backend/send_email.php';

$db = new Database();

$email = $_GET['email'] ?? '';

if ($email) {
    $otp = rand(100000, 999999);
    $expires = date("Y-m-d H:i:s", time() + 300);

    $db->update(
        "UPDATE users SET reset_otp = ?, otp_expires_at = ? WHERE email = ?",
        [$otp, $expires, $email]
    );

    sendMail($email, "Your New OTP Code", "<h2>Your OTP is: $otp</h2>");

    header("Location: verify_otp.php?email=$email&resent=1");
    exit;
}
?>