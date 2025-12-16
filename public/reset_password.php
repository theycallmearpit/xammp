<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/backend/Database.php';
require_once __DIR__ . '/../app/backend/Auth.php';

$db = new Database();
$message = '';
$email = $_GET['email'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $hash = Auth::hashPassword($pass);

    $db->update("UPDATE users SET password = ?, reset_otp = NULL, otp_expires_at = NULL WHERE email = ?", 
        [$hash, $email]);

    $message = "Password reset successful! <a href='login.php'>Login here</a>";
}
?>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container d-flex justify-content-center align-items-center" style="min-height:100vh;">
    <div class="card shadow p-4" style="width: 400px;">
        <h3 class="text-center mb-4">Reset Password</h3>


<?php if ($message): ?><p style="color:green;"><?= $message ?></p><?php endif; ?>

<form method="post">
    <input type="hidden" name="email" value="<?= $email ?>">
    New Password: <input type="password" name="password" required><br><br>
    <button type="submit">Reset Password</button>
</form>

    </div>
</div>