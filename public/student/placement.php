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

// Fetch student details for eligibility
$studentQuery = "SELECT cgpa FROM students WHERE student_id = ?";
$student = $db->fetchOne($studentQuery, [$studentId]);

// Fetch companies
$companiesQuery = "SELECT * FROM companies WHERE is_active = 1 ORDER BY created_at DESC";
$companies = $db->fetchAll($companiesQuery, []);

// Fetch applications by current student
$applicationsQuery = "SELECT p.*, c.company_name, c.minimum_cgpa, c.salary_package FROM placements p 
                      JOIN companies c ON p.company_id = c.company_id 
                      WHERE p.student_id = ?
                      ORDER BY p.application_date DESC";
$applications = $db->fetchAll($applicationsQuery, [$studentId]);

// Handle application
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['apply'])) {
    $companyId = (int)$_POST['company_id'];
    
    // Check if already applied
    $checkQuery = "SELECT placement_id FROM placements WHERE student_id = ? AND company_id = ?";
    $existing = $db->fetchOne($checkQuery, [$studentId, $companyId]);
    
    if ($existing) {
        $error = "You have already applied to this company";
    } else {
        // Check eligibility
        $companyQuery = "SELECT minimum_cgpa FROM companies WHERE company_id = ?";
        $company = $db->fetchOne($companyQuery, [$companyId]);
        
        if ($student['cgpa'] < $company['minimum_cgpa']) {
            $error = "Your CGPA is below the minimum requirement (" . $company['minimum_cgpa'] . ")";
        } else {
            $insertQuery = "INSERT INTO placements (student_id, company_id, status) VALUES (?, ?, 'Applied')";
            $db->insert($insertQuery, [$studentId, $companyId]);
            redirect(APP_URL . '/public/student/placement.php', 'Application submitted successfully!', 'success');
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Placements - Student ERP</title>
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
        .company-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            border-left: 4px solid #667eea;
        }
        .company-name {
            font-size: 18px;
            font-weight: 700;
            color: #333;
            margin-bottom: 10px;
        }
        .company-info {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin: 15px 0;
            padding: 15px 0;
            border-top: 1px solid #eee;
            border-bottom: 1px solid #eee;
        }
        .info-item {
            text-align: center;
        }
        .info-label {
            font-size: 12px;
            color: #666;
            text-transform: uppercase;
            font-weight: 600;
        }
        .info-value {
            font-size: 16px;
            font-weight: 700;
            color: #667eea;
            margin-top: 5px;
        }
        .application-status {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            border-left: 4px solid #43e97b;
        }
        .status-badge {
            display: inline-block;
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 12px;
        }
        .status-Applied { background: #cfe2ff; color: #084298; }
        .status-Shortlisted { background: #d1ecf1; color: #0c5460; }
        .status-Offer { background: #d4edda; color: #155724; }
        .status-Accepted { background: #d4edda; color: #155724; }
        .status-Rejected { background: #f8d7da; color: #842029; }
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
                <a href="notices.php" class="nav-link"><i class="bi bi-bell"></i> Notices</a>
                <a href="placement.php" class="nav-link active"><i class="bi bi-briefcase"></i> Placements</a>
                <hr style="border-color: rgba(255, 255, 255, 0.2); margin: 20px 0;">
                <a href="../../logout.php" class="nav-link"><i class="bi bi-box-arrow-left"></i> Logout</a>
            </nav>
        </div>

        <div class="col-md-9">
            <div class="p-4">
                <h2 class="mb-4"><i class="bi bi-briefcase"></i> Placements</h2>

                <?php displayFlashMessage(); ?>
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <!-- Your Applications -->
                <?php if (!empty($applications)): ?>
                    <h4 class="mb-3">Your Applications</h4>
                    <?php foreach ($applications as $app): ?>
                        <div class="application-status">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h5><?php echo htmlspecialchars($app['company_name']); ?></h5>
                                    <p class="mb-2">
                                        Package: <strong><?php echo formatCurrency($app['salary_package'] ?? 0); ?></strong>
                                    </p>
                                    <p class="mb-0 small text-muted">Applied: <?php echo formatDate($app['application_date']); ?></p>
                                </div>
                                <span class="status-badge status-<?php echo str_replace(' ', '', $app['status']); ?>">
                                    <?php echo htmlspecialchars($app['status']); ?>
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <hr>
                <?php endif; ?>

                <!-- Available Companies -->
                <h4 class="mb-3">Available Companies</h4>
                <div class="alert alert-info">
                    <strong>Your CGPA:</strong> <?php echo number_format($student['cgpa'], 2); ?>
                </div>

                <?php if (!empty($companies)): ?>
                    <?php foreach ($companies as $company): ?>
                        <?php 
                            $isEligible = $student['cgpa'] >= $company['minimum_cgpa'];
                            $alreadyApplied = in_array($company['company_id'], array_column($applications, 'company_id'));
                        ?>
                        <div class="company-card">
                            <div class="company-name"><?php echo htmlspecialchars($company['company_name']); ?></div>
                            
                            <div class="company-info">
                                <div class="info-item">
                                    <div class="info-label">Package</div>
                                    <div class="info-value"><?php echo formatCurrency($company['salary_package'] ?? 0); ?></div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label">Min CGPA</div>
                                    <div class="info-value"><?php echo number_format($company['minimum_cgpa'], 2); ?></div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label">Deadline</div>
                                    <div class="info-value"><?php echo formatDate($company['application_deadline'] ?? date('Y-m-d')); ?></div>
                                </div>
                            </div>

                            <p class="mb-3"><?php echo htmlspecialchars(substr($company['job_description'] ?? '', 0, 150)); ?>...</p>

                            <?php if ($alreadyApplied): ?>
                                <button class="btn btn-secondary" disabled>Already Applied</button>
                            <?php elseif (!$isEligible): ?>
                                <button class="btn btn-danger" disabled>
                                    <i class="bi bi-exclamation-circle"></i> Not Eligible
                                </button>
                            <?php else: ?>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="company_id" value="<?php echo $company['company_id']; ?>">
                                    <button type="submit" name="apply" class="btn btn-primary">
                                        <i class="bi bi-send"></i> Apply Now
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> No companies available at the moment
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
