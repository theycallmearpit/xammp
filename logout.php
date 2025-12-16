<?php
session_start();
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/app/backend/Auth.php';

Auth::logout();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout - Student ERP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="text-center">
            <h2 class="mb-3">You have been logged out</h2>
            <p class="text-muted mb-4">Thank you for using Student ERP Portal</p>
            <a href="<?php echo APP_URL . '/public/login.php'; ?>" class="btn btn-primary">Back to Login</a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
