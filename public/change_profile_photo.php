<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/backend/Auth.php';
require_once __DIR__ . '/../app/backend/Database.php';

requireLogin(); // any logged-in user

$db = new Database();
$error = '';
$success = '';

// Decide "Back" button based on role
$role = $_SESSION['role'] ?? null;
$backUrl = 'login.php';

if ($role === ROLE_ADMIN) {
    $backUrl = 'admin/dashboard.php';
} elseif ($role === ROLE_STUDENT) {
    $backUrl = 'student/dashboard.php';
} elseif ($role === ROLE_TEACHER) {
    $backUrl = 'teacher/dashboard.php';
}

$userId = $_SESSION['user_id'];

// Get current photo (if any)
$user = $db->fetchOne("SELECT profile_photo FROM users WHERE user_id = ?", [$userId]);
$currentPhoto = $user && $user['profile_photo'] ? $user['profile_photo'] : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_FILES['profile_photo']) || $_FILES['profile_photo']['error'] !== UPLOAD_ERR_OK) {
        $error = "Please select a valid image file.";
    } else {
        $file = $_FILES['profile_photo'];
        $tmpName = $file['tmp_name'];
        $name = $file['name'];

        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($ext, $allowed)) {
            $error = "Only JPG, JPEG, PNG, GIF files are allowed.";
        } else {
            // Unique filename
            $newName = 'user_' . $userId . '_' . time() . '.' . $ext;
            $targetPath = PROFILE_UPLOAD_DIR . $newName;

            if (move_uploaded_file($tmpName, $targetPath)) {
                // Store relative path like: profiles/filename.jpg
                $relativePath = 'profiles/' . $newName;

                $db->update(
                    "UPDATE users SET profile_photo = ? WHERE user_id = ?",
                    [$relativePath, $userId]
                );

                $success = "Profile photo updated successfully.";
                $currentPhoto = $relativePath;
            } else {
                $error = "Failed to upload file.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Change Profile Photo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="card shadow-sm p-4" style="width: 420px;">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">Change Profile Photo</h4>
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

        <?php if ($currentPhoto): ?>
            <div class="text-center mb-3">
                <img src="<?= APP_URL . '/public/uploads/' . htmlspecialchars($currentPhoto) ?>"
                     class="rounded-circle"
                     style="width: 120px; height: 120px; object-fit: cover;"
                     alt="Current Profile Photo">
            </div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Select Image</label>
                <input type="file" name="profile_photo" class="form-control" accept="image/*" required>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary">Upload Photo</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>