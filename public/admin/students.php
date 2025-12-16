<?php
session_start();
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../app/backend/Auth.php';
require_once __DIR__ . '/../../app/backend/Helpers.php';
require_once __DIR__ . '/../../app/backend/Database.php';

requireRole(ROLE_ADMIN);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students - Admin Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { background: #f8f9fa; }
        .sidebar { 
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); 
            color: white; min-height: 100vh; padding: 20px; position: sticky; top: 0;
        }
        .nav-link { color: rgba(255, 255, 255, 0.8); margin-bottom: 10px; border-radius: 8px; padding: 10px 15px; }
        .nav-link.active { background: rgba(255, 255, 255, 0.2); color: white; }
    </style>
</head>
<body>
    <div class="d-flex">
        <div class="sidebar col-md-3">
            <h5>⚙️ Admin Portal</h5>
            <nav class="nav flex-column">
                <a href="dashboard.php" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a>
                <a href="students.php" class="nav-link active"><i class="bi bi-people"></i> Students</a>
                <a href="teachers.php" class="nav-link"><i class="bi bi-person-workspace"></i> Teachers</a>
                <a href="subjects.php" class="nav-link"><i class="bi bi-book"></i> Subjects</a>
                <a href="notices.php" class="nav-link"><i class="bi bi-megaphone"></i> Notices</a>
                <a href="placements.php" class="nav-link"><i class="bi bi-briefcase"></i> Placements</a>
                <a href="reports.php" class="nav-link"><i class="bi bi-graph-up"></i> Reports</a>
                <hr style="border-color: rgba(255, 255, 255, 0.2); margin: 20px 0;">
                <a href="../../logout.php" class="nav-link"><i class="bi bi-box-arrow-left"></i> Logout</a>
            </nav>
        </div>

        <div class="col-md-9 p-4">
            <h2 class="mb-4"><i class="bi bi-people"></i> Student Management</h2>
            <div class="alert alert-info">
                <p class="mb-0"><strong>Module Under Development</strong><br>
                This module will allow you to manage all student accounts and data.</p>
            </div>
            <div class="card">
                <div class="card-body">
                    <p>Coming soon with features:</p>
                    <ul>
                        <li>View all students with filters</li>
                        <li>Add new student accounts</li>
                        <li>Edit student information</li>
                        <li>Assign branches and semesters</li>
                        <li>Delete/Deactivate accounts</li>
                        <li>Export student list</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
