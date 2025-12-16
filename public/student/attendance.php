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

// Get attendance summary by subject
$query = "SELECT 
            sub.subject_id,
            sub.subject_name,
            sub.subject_code,
            COUNT(CASE WHEN a.status = 'Present' THEN 1 END) as present,
            COUNT(CASE WHEN a.status = 'Absent' THEN 1 END) as absent,
            COUNT(CASE WHEN a.status = 'Leave' THEN 1 END) as leave,
            COUNT(*) as total
          FROM subjects sub
          LEFT JOIN attendance a ON sub.subject_id = a.subject_id AND a.student_id = ?
          LEFT JOIN enrollments e ON sub.subject_id = e.subject_id AND e.student_id = ?
          WHERE e.enrollment_id IS NOT NULL
          GROUP BY sub.subject_id, sub.subject_name, sub.subject_code
          ORDER BY sub.subject_name";

$subjects = $db->fetchAll($query, [$studentId, $studentId]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance - Student ERP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../../public/assets/css/style.css">
    <style>
        body { background: #f8f9fa; }
        .sidebar { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
            color: white; min-height: 100vh; padding: 20px; position: sticky; top: 0;
        }
        .nav-link { color: rgba(255, 255, 255, 0.8); margin-bottom: 10px; border-radius: 8px; padding: 10px 15px; }
        .nav-link.active { background: rgba(255, 255, 255, 0.2); color: white; }
        .attendance-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            border-left: 4px solid #667eea;
        }
        .attendance-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        .attendance-stats {
            display: flex;
            gap: 20px;
            margin-bottom: 15px;
        }
        .stat {
            text-align: center;
        }
        .stat-label {
            font-size: 12px;
            color: #666;
            text-transform: uppercase;
            font-weight: 600;
        }
        .stat-value {
            font-size: 24px;
            font-weight: 700;
            color: #333;
        }
        .stat-value.present {
            color: #43e97b;
        }
        .stat-value.absent {
            color: #f5576c;
        }
        .stat-value.leave {
            color: #ffa502;
        }
        .progress-section {
            margin-bottom: 15px;
        }
        .percentage-badge {
            display: inline-block;
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14px;
        }
        .percentage-badge.good {
            background: #d4edda;
            color: #155724;
        }
        .percentage-badge.warning {
            background: #fff3cd;
            color: #856404;
        }
        .percentage-badge.danger {
            background: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <div class="sidebar col-md-3">
            <h5>📚 Student Portal</h5>
            <nav class="nav flex-column">
                <a href="dashboard.php" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a>
                <a href="profile.php" class="nav-link"><i class="bi bi-person"></i> My Profile</a>
                <a href="attendance.php" class="nav-link active"><i class="bi bi-calendar-check"></i> Attendance</a>
                <a href="marks.php" class="nav-link"><i class="bi bi-file-earmark-text"></i> Marks</a>
                <a href="notices.php" class="nav-link"><i class="bi bi-bell"></i> Notices</a>
                <hr style="border-color: rgba(255, 255, 255, 0.2); margin: 20px 0;">
                <a href="../../logout.php" class="nav-link"><i class="bi bi-box-arrow-left"></i> Logout</a>
            </nav>
        </div>

        <div class="col-md-9">
            <div class="p-4">
                <h2 class="mb-4"><i class="bi bi-calendar-check"></i> Attendance</h2>
                
                <?php if (!empty($subjects)): ?>
                    <?php foreach ($subjects as $subject): ?>
                        <?php 
                            $total = $subject['total'] ?? 0;
                            $percentage = $total > 0 ? round(($subject['present'] / $total) * 100, 2) : 0;
                            $percentageClass = $percentage >= 75 ? 'good' : ($percentage >= 60 ? 'warning' : 'danger');
                        ?>
                        <div class="attendance-card">
                            <div class="attendance-header">
                                <div>
                                    <h5><?php echo htmlspecialchars($subject['subject_name']); ?></h5>
                                    <small class="text-muted"><?php echo htmlspecialchars($subject['subject_code']); ?></small>
                                </div>
                                <span class="percentage-badge <?php echo $percentageClass; ?>"><?php echo $percentage; ?>%</span>
                            </div>

                            <div class="attendance-stats">
                                <div class="stat">
                                    <div class="stat-label">Present</div>
                                    <div class="stat-value present"><?php echo $subject['present'] ?? 0; ?></div>
                                </div>
                                <div class="stat">
                                    <div class="stat-label">Absent</div>
                                    <div class="stat-value absent"><?php echo $subject['absent'] ?? 0; ?></div>
                                </div>
                                <div class="stat">
                                    <div class="stat-label">Leave</div>
                                    <div class="stat-value leave"><?php echo $subject['leave'] ?? 0; ?></div>
                                </div>
                                <div class="stat">
                                    <div class="stat-label">Total Classes</div>
                                    <div class="stat-value"><?php echo $subject['total'] ?? 0; ?></div>
                                </div>
                            </div>

                            <div class="progress-section">
                                <div class="progress" style="height: 25px;">
                                    <div class="progress-bar bg-success" style="width: <?php echo ($subject['present'] / $total * 100); ?>%;" role="progressbar">
                                        <?php echo htmlspecialchars($subject['subject_name']); ?>
                                    </div>
                                </div>
                            </div>

                            <?php if ($percentage < 75): ?>
                                <div class="alert alert-warning mb-0">
                                    <i class="bi bi-exclamation-triangle"></i> Your attendance is below 75%. Please improve your attendance.
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> No attendance records available yet.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
