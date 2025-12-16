<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/backend/Database.php';

$db = new Database();
$message = '';

$email = $_GET['email'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $otp = trim($_POST['otp']);
    $email = trim($_POST['email']);

    $user = $db->fetchOne("SELECT * FROM users WHERE email = ?", [$email]);

    if ($user && $user['reset_otp'] == $otp && strtotime($user['otp_expires_at']) > time()) {
        header("Location: reset_password.php?email=$email");
        exit;
    } else {
        $message = "Invalid or expired OTP";
    }
}
?>
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container d-flex justify-content-center align-items-center" style="min-height:100vh;">
    <div class="card shadow p-4" style="width: 400px;">
        <h3 class="text-center mb-4">Verify OTP</h3>


<?php if ($message): ?><p style="color:red;"><?= $message ?></p><?php endif; ?>

<form method="post">
    <input type="hidden" name="email" value="<?= $email ?>">
    Enter OTP: <input type="text" name="otp" required><br><br>
    <button type="submit">Verify</button>
</form>

<p>
    Didn’t receive code?
    <a href="resend_otp.php?email=<?= $email ?>">Resend OTP</a>
</p>
    </div>
</div>