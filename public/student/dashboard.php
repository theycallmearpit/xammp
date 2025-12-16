<?php
session_start();
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../app/backend/Auth.php';
require_once __DIR__ . '/../../app/backend/Helpers.php';
require_once __DIR__ . '/../../app/backend/Database.php';

requireRole(ROLE_STUDENT);

$db = new Database();
$user = Auth::getCurrentUser();
$studentId = $user['student_id'];

// Fetch student details
$studentQuery = "SELECT s.*, u.* FROM students s 
                 JOIN users u ON s.user_id = u.user_id 
                 WHERE s.student_id = ?";
$student = $db->fetchOne($studentQuery, [$studentId]);

// Fetch latest marks
$marksQuery = "SELECT m.*, sub.subject_name FROM marks m 
               JOIN subjects sub ON m.subject_id = sub.subject_id 
               WHERE m.student_id = ? 
               ORDER BY m.created_at DESC LIMIT 5";
$marks = $db->fetchAll($marksQuery, [$studentId]);

// Fetch attendance summary
$attendanceQuery = "SELECT sub.subject_name,
                    COUNT(CASE WHEN a.status = 'Present' THEN 1 END) as present,
                    COUNT(*) as total
                    FROM attendance a
                    JOIN subjects sub ON a.subject_id = sub.subject_id
                    WHERE a.student_id = ?
                    GROUP BY a.subject_id, sub.subject_name
                    LIMIT 5";
$attendance = $db->fetchAll($attendanceQuery, [$studentId]);

// Fetch recent notices
$noticesQuery = "SELECT * FROM notices 
                 WHERE visibility IN ('students', 'all') 
                 ORDER BY posted_at DESC LIMIT 3";
$notices = $db->fetchAll($noticesQuery, []);

// Calculate statistics
$totalSubjects = $db->fetchOne(
    "SELECT COUNT(DISTINCT subject_id) as count FROM enrollments WHERE student_id = ?",
    [$studentId]
)['count'] ?? 0;

$avgMarks = $db->fetchOne(
    "SELECT AVG(total_marks) as avg FROM marks WHERE student_id = ?",
    [$studentId]
)['avg'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - Student ERP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../../public/assets/css/style.css">
    <style>
        body {
            background: #f8f9fa;
        }
        .sidebar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
            border-left: 4px solid #667eea;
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
            color: #667eea;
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
        .table {
            margin-bottom: 0;
        }
        .table td {
            padding: 12px;
            vertical-align: middle;
        }
        .table-hover tbody tr:hover {
            background-color: #f8f9fa;
        }
        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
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
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
        }
        .notice-item {
            padding: 15px;
            border-left: 3px solid #667eea;
            background: #f8f9fa;
            margin-bottom: 10px;
            border-radius: 4px;
        }
        .notice-item.urgent {
            border-left-color: #dc3545;
            background: #ffe5e5;
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar col-md-3">
            <h5>📚 Student Portal</h5>
            <nav class="nav flex-column">
                <a href="dashboard.php" class="nav-link active"><i class="bi bi-speedometer2"></i> Dashboard</a>
                <a href="profile.php" class="nav-link"><i class="bi bi-person"></i> My Profile</a>
                <a href="../change_password.php" class="nav-link"><i class="bi bi-person"></i>change password</a>
                <a href="attendance.php" class="nav-link"><i class="bi bi-calendar-check"></i> Attendance</a>
                <a href="marks.php" class="nav-link"><i class="bi bi-file-earmark-text"></i> Marks & Results</a>
                <a href="notices.php" class="nav-link"><i class="bi bi-bell"></i> Notices</a>
                <a href="placement.php" class="nav-link"><i class="bi bi-briefcase"></i> Placements</a>
                <hr style="border-color: rgba(255, 255, 255, 0.2); margin: 20px 0;">
                <a href="../../logout.php" class="nav-link"><i class="bi bi-box-arrow-left"></i> Logout</a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="col-md-9">
            <div class="topbar">
                <h4>Welcome back, <?php echo htmlspecialchars($student['first_name']); ?>! 👋</h4>
                <div class="user-menu">
                    <span><?php echo htmlspecialchars($student['email']); ?></span>
                    <a href="../../logout.php"><i class="bi bi-box-arrow-right"></i></a>
                </div>
            </div>

            <div class="p-4">
                <?php displayFlashMessage(); ?>

                <!-- Statistics Cards -->
                <div class="row">
                    <div class="col-md-3">
                        <div class="stat-card">
                            <h6>Roll Number</h6>
                            <div class="number"><?php echo htmlspecialchars($student['roll_no']); ?></div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <h6>Current CGPA</h6>
                            <div class="number"><?php echo number_format($student['cgpa'], 2); ?></div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <h6>Semester</h6>
                            <div class="number"><?php echo $student['semester']; ?></div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <h6>Average Marks</h6>
                            <div class="number"><?php echo number_format($avgMarks, 1); ?></div>
                        </div>
                    </div>
                </div>

                <!-- Recent Marks -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-file-earmark"></i> Recent Marks</h5>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead style="background: #f8f9fa;">
                                <tr>
                                    <th>Subject</th>
                                    <th>Assignment</th>
                                    <th>Midterm</th>
                                    <th>Practical</th>
                                    <th>Endterm</th>
                                    <th>Total</th>
                                    <th>Grade</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($marks)): ?>
                                    <?php foreach ($marks as $mark): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($mark['subject_name']); ?></td>
                                            <td><?php echo $mark['assignment_marks']; ?></td>
                                            <td><?php echo $mark['midterm_marks']; ?></td>
                                            <td><?php echo $mark['practical_marks']; ?></td>
                                            <td><?php echo $mark['endterm_marks']; ?></td>
                                            <td><strong><?php echo number_format($mark['total_marks'], 2); ?></strong></td>
                                            <td><span class="badge bg-success"><?php echo calculateGrade($mark['total_marks']); ?></span></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">No marks available yet</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Attendance Summary -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-calendar-check"></i> Attendance Summary</h5>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead style="background: #f8f9fa;">
                                <tr>
                                    <th>Subject</th>
                                    <th>Present</th>
                                    <th>Total Classes</th>
                                    <th>Percentage</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($attendance)): ?>
                                    <?php foreach ($attendance as $att): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($att['subject_name']); ?></td>
                                            <td><?php echo $att['present']; ?></td>
                                            <td><?php echo $att['total']; ?></td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div style="flex: 1;">
                                                        <?php 
                                                            $percentage = calculateAttendancePercentage($att['present'], $att['total']);
                                                            $color = $percentage >= 75 ? 'success' : ($percentage >= 60 ? 'warning' : 'danger');
                                                        ?>
                                                        <div class="progress" style="height: 20px;">
                                                            <div class="progress-bar bg-<?php echo $color; ?>" style="width: <?php echo $percentage; ?>%">
                                                                <?php echo number_format($percentage, 1); ?>%
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">No attendance data available</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Recent Notices -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-bell"></i> Recent Notices</h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($notices)): ?>
                            <?php foreach ($notices as $notice): ?>
                                <div class="notice-item <?php echo $notice['is_urgent'] ? 'urgent' : ''; ?>">
                                    <h6><?php echo htmlspecialchars($notice['title']); ?>
                                        <?php if ($notice['is_urgent']): ?>
                                            <span class="badge bg-danger">Urgent</span>
                                        <?php endif; ?>
                                    </h6>
                                    <p class="mb-1"><?php echo substr(htmlspecialchars($notice['content']), 0, 100); ?>...</p>
                                    <small class="text-muted"><?php echo timeAgo($notice['posted_at']); ?></small>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted mb-0">No notices at the moment</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
