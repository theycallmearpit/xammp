<?php
session_start();
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../app/backend/Auth.php';
require_once __DIR__ . '/../../app/backend/Helpers.php';
require_once __DIR__ . '/../../app/backend/Database.php';

requireRole(ROLE_ADMIN);

$db = new Database();
$user = Auth::getCurrentUser();

// Fetch statistics
$totalStudents = $db->fetchOne("SELECT COUNT(*) as count FROM students")['count'] ?? 0;
$totalTeachers = $db->fetchOne("SELECT COUNT(*) as count FROM teachers")['count'] ?? 0;
$totalSubjects = $db->fetchOne("SELECT COUNT(*) as count FROM subjects")['count'] ?? 0;
$activeNotices = $db->fetchOne("SELECT COUNT(*) as count FROM notices WHERE expires_at > NOW() OR expires_at IS NULL")['count'] ?? 0;

// Fetch recent registrations
$recentUsersQuery = "SELECT u.*, s.roll_no, t.teacher_id FROM users u 
                     LEFT JOIN students s ON u.user_id = s.user_id 
                     LEFT JOIN teachers t ON u.user_id = t.user_id 
                     ORDER BY u.created_at DESC LIMIT 5";
$recentUsers = $db->fetchAll($recentUsersQuery, []);

// Fetch all notices
$noticesQuery = "SELECT n.*, u.first_name, u.last_name FROM notices n 
                 JOIN users u ON n.posted_by = u.user_id 
                 ORDER BY n.posted_at DESC LIMIT 3";
$notices = $db->fetchAll($noticesQuery, []);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Student ERP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../../public/assets/css/style.css">
    <style>
        body {
            background: #f8f9fa;
        }
        .sidebar {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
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
            border-left: 4px solid;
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
        }
        .stat-card:nth-child(1) {
            border-left-color: #667eea;
        }
        .stat-card:nth-child(1) .number {
            color: #667eea;
        }
        .stat-card:nth-child(2) {
            border-left-color: #f5576c;
        }
        .stat-card:nth-child(2) .number {
            color: #f5576c;
        }
        .stat-card:nth-child(3) {
            border-left-color: #4facfe;
        }
        .stat-card:nth-child(3) .number {
            color: #4facfe;
        }
        .stat-card:nth-child(4) {
            border-left-color: #43e97b;
        }
        .stat-card:nth-child(4) .number {
            color: #43e97b;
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
            color: #fa709a;
            text-decoration: none;
            font-weight: 500;
        }
        .btn-action {
            gap: 5px;
            font-size: 14px;
            padding: 8px 15px;
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar col-md-3">
            <h5>⚙️ Admin Portal</h5>
            <nav class="nav flex-column">
                <a href="dashboard.php" class="nav-link active"><i class="bi bi-speedometer2"></i> Dashboard</a>
                <a href="student.php" class="nav-link"><i class="bi bi-people"></i> Students</a>
               
                <a href="teachers.php" class="nav-link"><i class="bi bi-person-workspace"></i> Teachers</a>
               
                <a href="subjects.php" class="nav-link"><i class="bi bi-book"></i> Subjects</a>
                <a href="notices.php" class="nav-link"><i class="bi bi-megaphone"></i> Notices</a>
                <a href="placements.php" class="nav-link"><i class="bi bi-briefcase"></i> Placements</a>
                <a href="reports.php" class="nav-link"><i class="bi bi-graph-up"></i> Reports</a>
                <hr style="border-color: rgba(255, 255, 255, 0.2); margin: 20px 0;">
                <a href="../../logout.php" class="nav-link"><i class="bi bi-box-arrow-left"></i> Logout</a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="col-md-9">
            <div class="topbar">
                <h4>Dashboard - <?php echo APP_NAME; ?> 📊</h4>
                <div class="user-menu">
                    <span><?php echo htmlspecialchars($user['email']); ?></span>
                    <a href="../../logout.php"><i class="bi bi-box-arrow-right"></i></a>
                </div>
            </div>

            <div class="p-4">
                <?php displayFlashMessage(); ?>

                <!-- Statistics Cards -->
                <div class="row">
                    <div class="col-md-3">
                        <div class="stat-card">
                            <h6>Total Students</h6>
                            <div class="number"><?php echo $totalStudents; ?></div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <h6>Total Teachers</h6>
                            <div class="number"><?php echo $totalTeachers; ?></div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <h6>Total Subjects</h6>
                            <div class="number"><?php echo $totalSubjects; ?></div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <h6>Active Notices</h6>
                            <div class="number"><?php echo $activeNotices; ?></div>
                        </div>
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
                                <a href="admin_create_student.php" class="btn btn-outline-primary btn-action w-100">
                                    <i class="bi bi-person-plus"></i> Add Student
                                </a>
                            </div>
                            <div class="col-md-4">
                                <a href="admin_create_teacher.php" class="btn btn-outline-danger btn-action w-100">
                                    <i class="bi bi-person-plus"></i> Add Teacher
                                </a>
                            </div>
                            <div class="col-md-4">
                                <a href="subjects.php?action=add" class="btn btn-outline-success btn-action w-100">
                                    <i class="bi bi-plus-circle"></i> Add Subject
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Registrations -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-person-check"></i> Recent Registrations</h5>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead style="background: #f8f9fa;">
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Registered</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($recentUsers)): ?>
                                    <?php foreach ($recentUsers as $u): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars(getUserFullName($u['first_name'], $u['last_name'])); ?></td>
                                            <td><?php echo htmlspecialchars($u['email']); ?></td>
                                            <td><span class="badge bg-info"><?php echo ucfirst($u['role']); ?></span></td>
                                            <td><?php echo $u['is_active'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>'; ?></td>
                                            <td><?php echo formatDate($u['created_at']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">No users registered yet</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Recent Notices -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-megaphone"></i> Recent Notices</h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($notices)): ?>
                            <div class="list-group list-group-flush">
                                <?php foreach ($notices as $notice): ?>
                                    <div class="list-group-item">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6><?php echo htmlspecialchars($notice['title']); ?></h6>
                                                <p class="mb-1 small"><?php echo substr(htmlspecialchars($notice['content']), 0, 80); ?>...</p>
                                                <small class="text-muted">By <?php echo htmlspecialchars($notice['first_name'] . ' ' . $notice['last_name']); ?> • <?php echo timeAgo($notice['posted_at']); ?></small>
                                            </div>
                                            <?php if ($notice['is_urgent']): ?>
                                                <span class="badge bg-danger">Urgent</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p class="text-muted mb-0">No notices posted yet</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
