<?php
// public/change_password.php

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/backend/Auth.php';
require_once __DIR__ . '/../app/backend/Database.php';

// any logged-in user (admin / student / teacher)
requireLogin();

$db = new Database();
$success = '';
$error = '';

// Figure out where to send "Back to dashboard" based on role
$role = $_SESSION['role'] ?? null;
$backUrl = 'login.php';

if ($role === ROLE_ADMIN) {
    $backUrl = 'admin/dashboard.php';
} elseif ($role === ROLE_STUDENT) {
    $backUrl = 'student/dashboard.php';
} elseif ($role === ROLE_TEACHER) {
    $backUrl = 'teacher/dashboard.php';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current  = $_POST['current_password'] ?? '';
    $new      = $_POST['new_password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if (strlen($new) < 6) {
        $error = "New password must be at least 6 characters.";
    } elseif ($new !== $confirm) {
        $error = "New password and confirm password do not match.";
    } else {
        $userId = $_SESSION['user_id'];

        // Get current password hash from DB
        $user = $db->fetchOne("SELECT password FROM users WHERE user_id = ?", [$userId]);

        if (!$user) {
            $error = "User not found.";
        } elseif (!Auth::verifyPassword($current, $user['password'])) {
            $error = "Current password is incorrect.";
        } else {
            // All good → update password
            $newHash = Auth::hashPassword($new);
            $db->update("UPDATE users SET password = ? WHERE user_id = ?", [$newHash, $userId]);

            $success = "Password changed successfully.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Change Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="card shadow-sm p-4" style="width: 420px;">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">Change Password</h4>
            <a href="<?= htmlspecialchars($backUrl) ?>" class="btn btn-sm btn-outline-secondary">
                Back
            </a>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success py-2"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="post" class="mt-2">

            <div class="mb-3">
                <label class="form-label">Current Password</label>
                <input type="password" name="current_password" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">New Password</label>
                <input type="password" name="new_password" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Confirm New Password</label>
                <input type="password" name="confirm_password" class="form-control" required>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary">Update Password</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>