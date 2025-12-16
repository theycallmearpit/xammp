<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/backend/Database.php';
require_once __DIR__ . '/../app/backend/send_email.php';

$db = new Database();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);

    $user = $db->fetchOne("SELECT user_id FROM users WHERE email = ?", [$email]);

    if ($user) {
        // generate OTP
        $otp = rand(100000, 999999);
        $expires = date("Y-m-d H:i:s", time() + 300); // 5 minutes

        // store OTP
        $db->update(
            "UPDATE users SET reset_otp = ?, otp_expires_at = ? WHERE email = ?",
            [$otp, $expires, $email]
        );

        // send email
        sendMail($email, "Your OTP Code", "<h2>Your OTP is: $otp</h2>");

        header("Location: verify_otp.php?email=$email");
        exit;
    } else {
        $message = "Email not found";
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Forgot Password</title></head>
<body>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container d-flex justify-content-center align-items-center" style="min-height:100vh;">
    <div class="card shadow p-4" style="width: 400px;">
        <h3 class="text-center mb-4">Forgot Password</h3>

      

 


<?php if ($message): ?><p style="color:red;"><?= $message ?></p><?php endif; ?>

<form method="post">
    Email: <input type="email" name="email" required><br><br>
    <button type="submit">Send OTP</button>
</form>

    </div>
</div>
</body>
</html>