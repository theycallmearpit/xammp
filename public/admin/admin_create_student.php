<?php
// public/admin/admin_create_student.php

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../app/backend/Auth.php';
require_once __DIR__ . '/../../app/backend/Database.php';

// only admin can access
requireRole(ROLE_ADMIN);

$db = new Database();
$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email          = trim($_POST['email']);
    $password       = $_POST['password'];
    $firstName      = trim($_POST['first_name']);
    $lastName       = trim($_POST['last_name']);
    $phone          = trim($_POST['phone']);
    $rollNo         = trim($_POST['roll_no']);
    $branch         = trim($_POST['branch']);
    $semester       = (int) $_POST['semester'];
    $admissionYear  = (int) $_POST['admission_year'];
    $dob            = $_POST['dob'];      // YYYY-MM-DD
    $address        = trim($_POST['address']);

    // 1) create login user with role = student
    $result = Auth::register($email, $password, ROLE_STUDENT, $firstName, $lastName, $phone);

    if (!$result['success']) {
        $error = $result['message']; // e.g. Email already exists
    } else {
        $userId = $result['user_id'];

        // 2) create student profile
        $sql = "INSERT INTO students 
                (user_id, roll_no, branch, semester, admission_year, cgpa, dob, address, resume_path, created_at, updated_at)
                VALUES (?, ?, ?, ?, ?, 0.0, ?, ?, NULL, NOW(), NOW())";

        $db->insert($sql, [$userId, $rollNo, $branch, $semester, $admissionYear, $dob, $address]);

        $success = "Student user created successfully!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Student | Admin</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container py-4">
    <a href="dashboard.php" class="btn btn-link">&larr; Back to Dashboard</a>

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Create New Student</h4>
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

                <div class="col-md-4">
                    <label class="form-label">Date of Birth</label>
                    <input type="date" name="dob" class="form-control">
                </div>

                <div class="col-12">
                    <label class="form-label">Address</label>
                    <textarea name="address" class="form-control" rows="2"></textarea>
                </div>

                <h5 class="mt-4">Academic Details</h5>
                <div class="col-md-3">
                    <label class="form-label">Roll No</label>
                    <input type="text" name="roll_no" class="form-control" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Branch</label>
                    <input type="text" name="branch" class="form-control" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Semester</label>
                    <input type="number" name="semester" class="form-control" value="1" min="1" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Admission Year</label>
                    <input type="number" name="admission_year" class="form-control" value="2025" required>
                </div>

                <div class="col-12 text-end">
                    <button type="submit" class="btn btn-primary">Create Student</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>