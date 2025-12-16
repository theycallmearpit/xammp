<?php
session_start();
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../app/backend/Auth.php';
require_once __DIR__ . '/../../app/backend/Helpers.php';
require_once __DIR__ . '/../../app/backend/Database.php';

requireRole(ROLE_STUDENT);

$db = new Database();
$user = Auth::getCurrentUser();

// Fetch notices visible to students
$query = "SELECT n.*, u.first_name, u.last_name FROM notices n 
          JOIN users u ON n.posted_by = u.user_id 
          WHERE n.visibility IN ('students', 'all')
          ORDER BY n.is_urgent DESC, n.posted_at DESC";
$notices = $db->fetchAll($query, []);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notices - Student ERP</title>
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
        .notice-item {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            border-left: 4px solid #667eea;
            transition: all 0.3s ease;
        }
        .notice-item:hover {
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }
        .notice-item.urgent {
            border-left-color: #dc3545;
            background: linear-gradient(135deg, #fff5f5 0%, #fffbfb 100%);
        }
        .notice-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 12px;
        }
        .notice-title {
            font-size: 18px;
            font-weight: 700;
            color: #333;
            margin-bottom: 5px;
        }
        .notice-meta {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 10px;
        }
        .notice-meta-item {
            font-size: 13px;
            color: #666;
        }
        .notice-content {
            color: #555;
            line-height: 1.6;
            margin: 15px 0;
        }
        .badge-urgent {
            background: #dc3545;
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }
        .filter-section {
            background: white;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        .empty-state {
            text-align: center;
            padding: 40px 20px;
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
                <a href="marks.php" class="nav-link"><i class="bi bi-file-earmark-text"></i> Marks</a>
                <a href="notices.php" class="nav-link active"><i class="bi bi-bell"></i> Notices</a>
                <hr style="border-color: rgba(255, 255, 255, 0.2); margin: 20px 0;">
                <a href="../../logout.php" class="nav-link"><i class="bi bi-box-arrow-left"></i> Logout</a>
            </nav>
        </div>

        <div class="col-md-9">
            <div class="p-4">
                <h2 class="mb-4"><i class="bi bi-megaphone"></i> Notices & Announcements</h2>

                <?php if (!empty($notices)): ?>
                    <?php foreach ($notices as $notice): ?>
                        <div class="notice-item <?php echo $notice['is_urgent'] ? 'urgent' : ''; ?>">
                            <div class="notice-header">
                                <div>
                                    <div class="notice-title"><?php echo htmlspecialchars($notice['title']); ?></div>
                                    <div class="notice-meta">
                                        <span class="notice-meta-item">
                                            <i class="bi bi-person"></i> 
                                            <?php echo htmlspecialchars($notice['first_name'] . ' ' . $notice['last_name']); ?>
                                        </span>
                                        <span class="notice-meta-item">
                                            <i class="bi bi-calendar"></i> 
                                            <?php echo formatDate($notice['posted_at']); ?>
                                        </span>
                                        <span class="notice-meta-item">
                                            <i class="bi bi-clock"></i> 
                                            <?php echo timeAgo($notice['posted_at']); ?>
                                        </span>
                                    </div>
                                </div>
                                <?php if ($notice['is_urgent']): ?>
                                    <span class="badge-urgent">Urgent</span>
                                <?php endif; ?>
                            </div>
                            
                            <div class="notice-content">
                                <?php echo nl2br(htmlspecialchars($notice['content'])); ?>
                            </div>

                            <?php if ($notice['attachment_path']): ?>
                                <div>
                                    <a href="<?php echo htmlspecialchars($notice['attachment_path']); ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-download"></i> Download Attachment
                                    </a>
                                </div>
                            <?php endif; ?>

                            <?php if ($notice['expires_at']): ?>
                                <small class="text-muted d-block mt-3">
                                    <i class="bi bi-exclamation-circle"></i> 
                                    Expires: <?php echo formatDate($notice['expires_at']); ?>
                                </small>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="bi bi-inbox" style="font-size: 48px; color: #ccc;"></i>
                        <p class="text-muted mt-3">No notices at the moment</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
