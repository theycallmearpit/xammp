<?php
// public/admin/admin_create_teacher.php

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../app/backend/Auth.php';
require_once __DIR__ . '/../../app/backend/Database.php';

requireRole(ROLE_ADMIN);

$db = new Database();
$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email          = trim($_POST['email']);
    $password       = $_POST['password'];
    $firstName      = trim($_POST['first_name']);
    $lastName       = trim($_POST['last_name']);
    $phone          = trim($_POST['phone']);
    $employeeId     = trim($_POST['employee_id']);
    $department     = trim($_POST['department']);
    $specialization = trim($_POST['specialization']);
    $officeHours    = trim($_POST['office_hours']);

    // 1) create login user with role = teacher
    $result = Auth::register($email, $password, ROLE_TEACHER, $firstName, $lastName, $phone);

    if (!$result['success']) {
        $error = $result['message'];
    } else {
        $userId = $result['user_id'];

        // 2) create teacher profile
        $sql = "INSERT INTO teachers
                (user_id, employee_id, department, specialization, office_hours, created_at, updated_at)
                VALUES (?, ?, ?, ?, ?, NOW(), NOW())";

        $db->insert($sql, [$userId, $employeeId, $department, $specialization, $officeHours]);

        $success = "Teacher user created successfully!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Teacher | Admin</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container py-4">
    <a href="dashboard.php" class="btn btn-link">&larr; Back to Dashboard</a>

    <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">Create New Teacher</h4>
        </div>
        <div class="card-body">

            <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <form method="post" class="row g-3">
                <h5 class="mt-2">Login Details</h5>
                <div class="col-md-4">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Password</label>
                    <input type="text" name="password" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control">
                </div>

                <h5 class="mt-4">Personal Details</h5>
                <div class="col-md-4">
                    <label class="form-label">First Name</label>
                    <input type="text" name="first_name" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Last Name</label>
                    <input type="text" name="last_name" class="form-control" required>
                </div>

                <h5 class="mt-4">Academic / Job Details</h5>
                <div class="col-md-3">
                    <label class="form-label">Employee ID</label>
                    <input type="text" name="employee_id" class="form-control" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Department</label>
                    <input type="text" name="department" class="form-control" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Specialization</label>
                    <input type="text" name="specialization" class="form-control">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Office Hours</label>
                    <input type="text" name="office_hours" class="form-control" placeholder="9 AM - 4 PM">
                </div>

                <div class="col-12 text-end">
                    <button type="submit" class="btn btn-success">Create Teacher</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>