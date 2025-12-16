<?php
session_start();
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../app/backend/Auth.php';
require_once __DIR__ . '/../../app/backend/Helpers.php';
require_once __DIR__ . '/../../app/backend/Database.php';

requireRole(ROLE_TEACHER);

$db = new Database();
$user = Auth::getCurrentUser();
$teacherId = $user['teacher_id'];

// Fetch teacher details
$teacherQuery = "SELECT t.*, u.* FROM teachers t 
                 JOIN users u ON t.user_id = u.user_id 
                 WHERE t.teacher_id = ?";
$teacher = $db->fetchOne($teacherQuery, [$teacherId]);

// Fetch subjects taught by this teacher
$subjectsQuery = "SELECT * FROM subjects WHERE teacher_id = ? ORDER BY subject_name";
$subjects = $db->fetchAll($subjectsQuery, [$teacherId]);

// Fetch total students
$totalStudents = $db->fetchOne(
    "SELECT COUNT(DISTINCT s.student_id) as count FROM enrollments e 
     JOIN students s ON e.student_id = s.student_id 
     JOIN subjects sub ON e.subject_id = sub.subject_id 
     WHERE sub.teacher_id = ?",
    [$teacherId]
)['count'] ?? 0;

// Fetch recent notices posted by this teacher
$noticesQuery = "SELECT * FROM notices 
                 WHERE posted_by = ? AND posted_role = 'teacher'
                 ORDER BY posted_at DESC LIMIT 3";
$notices = $db->fetchAll($noticesQuery, [$user['user_id']]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard - Student ERP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../../public/assets/css/style.css">
    <style>
        body {
            background: #f8f9fa;
        }
        .sidebar {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            min-height: 100vh;
            padding: 20px;
            position: sticky;
            top: 0;
        }
        .sidebar h5 {
            margin-bottom: 30px;
            font-weight: 700;
        }
        .nav-link {
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 10px;
            border-radius: 8px;
            padding: 10px 15px;
            transition: all 0.3s;
        }
        .nav-link:hover,
        .nav-link.active {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            border-left: 4px solid #f5576c;
        }
        .stat-card h6 {
            color: #666;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 10px;
        }
        .stat-card .number {
            font-size: 28px;
            font-weight: 700;
            color: #f5576c;
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }
        .card-header {
            background: white;
            border-bottom: 1px solid #eee;
            padding: 20px;
            border-radius: 12px 12px 0 0 !important;
        }
        .topbar {
            background: white;
            padding: 15px 20px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .user-menu {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .user-menu a {
            color: #f5576c;
            text-decoration: none;
            font-weight: 500;
        }
        .subject-card {
            background: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 10px;
            border-left: 4px solid #f5576c;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .subject-card h6 {
            margin-bottom: 5px;
        }
        .subject-card small {
            color: #666;
        }
        .subject-card a {
            color: #f5576c;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar col-md-3">
            <h5>👨‍🏫 Teacher Portal</h5>
            <nav class="nav flex-column">
                <a href="dashboard.php" class="nav-link active"><i class="bi bi-speedometer2"></i> Dashboard</a>
                <a href="profile.php" class="nav-link"><i class="bi bi-person"></i> My Profile</a>
                 <a href="../change_password.php" class="nav-link"><i class="bi bi-person"></i>change password</a>
                <a href="attendance.php" class="nav-link"><i class="bi bi-calendar-check"></i> Attendance</a>
                <a href="marks.php" class="nav-link"><i class="bi bi-file-earmark-text"></i> Marks</a>
                <a href="notices.php" class="nav-link"><i class="bi bi-bell"></i> Notices</a>
                <hr style="border-color: rgba(255, 255, 255, 0.2); margin: 20px 0;">
                <a href="../../logout.php" class="nav-link"><i class="bi bi-box-arrow-left"></i> Logout</a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="col-md-9">
            <div class="topbar">
                <h4>Welcome, <?php echo htmlspecialchars($teacher['first_name']); ?>! 👋</h4>
                <div class="user-menu">
                    <span><?php echo htmlspecialchars($teacher['email']); ?></span>
                    <a href="../../logout.php"><i class="bi bi-box-arrow-right"></i></a>
                </div>
            </div>

            <div class="p-4">
                <?php displayFlashMessage(); ?>

                <!-- Statistics Cards -->
                <div class="row">
                    <div class="col-md-3">
                        <div class="stat-card">
                            <h6>Subjects Teaching</h6>
                            <div class="number"><?php echo count($subjects); ?></div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <h6>Total Students</h6>
                            <div class="number"><?php echo $totalStudents; ?></div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <h6>Department</h6>
                            <div class="number" style="font-size: 16px;"><?php echo htmlspecialchars(substr($teacher['department'], 0, 10)); ?></div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <h6>Notices Posted</h6>
                            <div class="number"><?php echo count($notices); ?></div>
                        </div>
                    </div>
                </div>

                <!-- Subjects Taught -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-book"></i> Subjects Taught</h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($subjects)): ?>
                            <?php foreach ($subjects as $subject): ?>
                                <div class="subject-card">
                                    <div>
                                        <h6><?php echo htmlspecialchars($subject['subject_name']); ?></h6>
                                        <small><?php echo htmlspecialchars($subject['subject_code']); ?> | Sem <?php echo $subject['semester']; ?> | Credits: <?php echo $subject['credits']; ?></small>
                                    </div>
                                    <div>
                                        <a href="attendance.php?subject_id=<?php echo $subject['subject_id']; ?>">Mark Attendance</a> | 
                                        <a href="marks.php?subject_id=<?php echo $subject['subject_id']; ?>">Enter Marks</a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted mb-0">No subjects assigned yet</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-lightning"></i> Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <a href="attendance.php" class="btn btn-outline-danger w-100 mb-2">
                                    <i class="bi bi-calendar-check"></i> Mark Attendance
                                </a>
                            </div>
                            <div class="col-md-4">
                                <a href="marks.php" class="btn btn-outline-danger w-100 mb-2">
                                    <i class="bi bi-file-earmark"></i> Upload Marks
                                </a>
                            </div>
                            <div class="col-md-4">
                                <a href="notices.php" class="btn btn-outline-danger w-100 mb-2">
                                    <i class="bi bi-plus-circle"></i> Post Notice
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Notices -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-megaphone"></i> Your Recent Notices</h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($notices)): ?>
                            <div class="list-group list-group-flush">
                                <?php foreach ($notices as $notice): ?>
                                    <div class="list-group-item">
                                        <h6><?php echo htmlspecialchars($notice['title']); ?></h6>
                                        <p class="mb-1"><?php echo substr(htmlspecialchars($notice['content']), 0, 100); ?>...</p>
                                        <small class="text-muted"><?php echo timeAgo($notice['posted_at']); ?></small>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p class="text-muted mb-0">No notices posted yet. <a href="notices.php">Post one now</a></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
