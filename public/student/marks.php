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

// Get marks for all subjects
$query = "SELECT 
            m.mark_id,
            m.assignment_marks,
            m.midterm_marks,
            m.practical_marks,
            m.endterm_marks,
            m.total_marks,
            m.grade,
            m.semester,
            m.academic_year,
            sub.subject_name,
            sub.subject_code
          FROM marks m
          JOIN subjects sub ON m.subject_id = sub.subject_id
          WHERE m.student_id = ?
          ORDER BY m.academic_year DESC, m.semester DESC, sub.subject_name";

$marks = $db->fetchAll($query, [$studentId]);

// Calculate overall CGPA
$cgpaQuery = "SELECT AVG(total_marks) as avg_marks FROM marks WHERE student_id = ?";
$cgpaResult = $db->fetchOne($cgpaQuery, [$studentId]);
$avgMarks = $cgpaResult['avg_marks'] ?? 0;
$overallGPA = calculateGPA($avgMarks);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marks & Results - Student ERP</title>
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
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            border-left: 4px solid #667eea;
            text-align: center;
        }
        .stat-card h6 { color: #666; font-size: 12px; text-transform: uppercase; margin-bottom: 10px; }
        .stat-card .number { font-size: 32px; font-weight: 700; color: #667eea; }
        .marks-table {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }
        .table { margin-bottom: 0; }
        .table thead { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
        .table tbody tr:hover { background: #f8f9fa; }
        .badge { padding: 8px 12px; border-radius: 20px; font-weight: 600; }
        .grade-A { background: #d4edda; color: #155724; }
        .grade-B { background: #cfe2ff; color: #084298; }
        .grade-C { background: #fff3cd; color: #664d03; }
        .grade-F { background: #f8d7da; color: #842029; }
        .semester-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 20px;
            margin-top: 20px;
            margin-bottom: 0;
            border-radius: 12px 12px 0 0;
            font-weight: 600;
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
                <a href="attendance.php" class="nav-link"><i class="bi bi-calendar-check"></i> Attendance</a>
                <a href="marks.php" class="nav-link active"><i class="bi bi-file-earmark-text"></i> Marks</a>
                <a href="notices.php" class="nav-link"><i class="bi bi-bell"></i> Notices</a>
                <hr style="border-color: rgba(255, 255, 255, 0.2); margin: 20px 0;">
                <a href="../../logout.php" class="nav-link"><i class="bi bi-box-arrow-left"></i> Logout</a>
            </nav>
        </div>

        <div class="col-md-9">
            <div class="p-4">
                <h2 class="mb-4"><i class="bi bi-file-earmark-text"></i> Marks & Results</h2>

                <!-- Overall Statistics -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="stat-card">
                            <h6>Average Marks</h6>
                            <div class="number"><?php echo number_format($avgMarks, 1); ?></div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <h6>Overall GPA</h6>
                            <div class="number"><?php echo number_format($overallGPA, 2); ?>/4.0</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <h6>Overall Grade</h6>
                            <div class="number"><?php echo calculateGrade($avgMarks); ?></div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <h6>Total Subjects</h6>
                            <div class="number"><?php echo count(array_unique(array_map(function($m) { return $m['subject_code']; }, $marks))); ?></div>
                        </div>
                    </div>
                </div>

                <!-- Detailed Marks -->
                <?php if (!empty($marks)): ?>
                    <?php 
                    // Group by year and semester
                    $grouped = [];
                    foreach ($marks as $mark) {
                        $key = $mark['academic_year'] . '-' . $mark['semester'];
                        if (!isset($grouped[$key])) {
                            $grouped[$key] = ['year' => $mark['academic_year'], 'sem' => $mark['semester'], 'marks' => []];
                        }
                        $grouped[$key]['marks'][] = $mark;
                    }
                    krsort($grouped);
                    ?>

                    <?php foreach ($grouped as $group): ?>
                        <div class="semester-header">
                            Year: <?php echo $group['year']; ?> | Semester: <?php echo $group['sem']; ?>
                        </div>
                        <div class="marks-table">
                            <table class="table">
                                <thead>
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
                                    <?php foreach ($group['marks'] as $mark): ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo htmlspecialchars($mark['subject_name']); ?></strong><br>
                                                <small class="text-muted"><?php echo htmlspecialchars($mark['subject_code']); ?></small>
                                            </td>
                                            <td><?php echo number_format($mark['assignment_marks'], 1); ?></td>
                                            <td><?php echo number_format($mark['midterm_marks'], 1); ?></td>
                                            <td><?php echo number_format($mark['practical_marks'], 1); ?></td>
                                            <td><?php echo number_format($mark['endterm_marks'], 1); ?></td>
                                            <td><strong><?php echo number_format($mark['total_marks'], 2); ?></strong></td>
                                            <td>
                                                <?php $gradeClass = 'grade-' . $mark['grade']; ?>
                                                <span class="badge <?php echo $gradeClass; ?>"><?php echo htmlspecialchars($mark['grade']); ?></span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> No marks available yet. Your marks will appear here once your teachers upload them.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
