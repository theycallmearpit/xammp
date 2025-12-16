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

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $phone = sanitize($_POST['phone'] ?? '');
    $address = sanitize($_POST['address'] ?? '');
    $dob = $_POST['dob'] ?? '';

    $updateQuery = "UPDATE students SET phone = ?, address = ?, dob = ? WHERE student_id = ?";
    $db->update($updateQuery, [$phone, $address, $dob, $studentId]);

    $updateUserQuery = "UPDATE users SET phone = ? WHERE user_id = ?";
    $db->update($updateUserQuery, [$phone, $user['user_id']]);

    redirect(APP_URL . '/public/student/profile.php', 'Profile updated successfully!', 'success');
}

// Handle resume upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_resume'])) {
    if (isset($_FILES['resume']) && $_FILES['resume']['error'] === UPLOAD_ERR_OK) {
        $validation = validateFileUpload($_FILES['resume'], ALLOWED_RESUME_EXTENSIONS);

        if ($validation['success']) {
            $filename = generateUniqueFilename($_FILES['resume']['name']);
            $uploadPath = RESUME_UPLOAD_DIR . $filename;

            if (!is_dir(RESUME_UPLOAD_DIR)) {
                mkdir(RESUME_UPLOAD_DIR, 0755, true);
            }

            if (move_uploaded_file($_FILES['resume']['tmp_name'], $uploadPath)) {
                $updateQuery = "UPDATE students SET resume_path = ? WHERE student_id = ?";
                $db->update($updateQuery, ['uploads/resumes/' . $filename, $studentId]);
                redirect(APP_URL . '/public/student/profile.php', 'Resume uploaded successfully!', 'success');
            } else {
                $error = 'Failed to upload file';
            }
        } else {
            $error = $validation['message'];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Student ERP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../../public/assets/css/style.css">
    <style>
        body { background: #f8f9fa; }
        .sidebar { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
            color: white; 
            min-height: 100vh; 
            padding: 20px; 
            position: sticky; 
            top: 0;
        }
        .nav-link { 
            color: rgba(255, 255, 255, 0.8); 
            margin-bottom: 10px; 
            border-radius: 8px; 
            padding: 10px 15px;
        }
        .nav-link.active { 
            background: rgba(255, 255, 255, 0.2); 
            color: white;
        }
        .profile-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px 20px;
            border-radius: 12px;
            margin-bottom: 30px;
        }
        .profile-avatar {
            width: 100px;
            height: 100px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            color: #667eea;
            margin-bottom: 20px;
        }
        .form-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        .form-card h5 {
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f8f9fa;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-label {
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
        }
        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 10px 30px;
            border-radius: 8px;
            font-weight: 600;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .info-label {
            font-weight: 600;
            color: #666;
        }
        .info-value {
            color: #333;
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar col-md-3">
            <h5>📚 Student Portal</h5>
            <nav class="nav flex-column">
                <a href="dashboard.php" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a>
                <a href="profile.php" class="nav-link active"><i class="bi bi-person"></i> My Profile</a>
                <a href="attendance.php" class="nav-link"><i class="bi bi-calendar-check"></i> Attendance</a>
                <a href="marks.php" class="nav-link"><i class="bi bi-file-earmark-text"></i> Marks</a>
                <a href="notices.php" class="nav-link"><i class="bi bi-bell"></i> Notices</a>
                <hr style="border-color: rgba(255, 255, 255, 0.2); margin: 20px 0;">
                <a href="../../logout.php" class="nav-link"><i class="bi bi-box-arrow-left"></i> Logout</a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="col-md-9">
            <div class="p-4">
                <h2 class="mb-4">My Profile</h2>
                <?php displayFlashMessage(); ?>
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <!-- Profile Header -->
                <div class="profile-header">
                    <div class="profile-avatar">👤</div>
                    <h3><?php echo htmlspecialchars(getUserFullName($student['first_name'], $student['last_name'])); ?></h3>
                    <p class="mb-0"><?php echo htmlspecialchars($student['email']); ?> | Roll No: <?php echo htmlspecialchars($student['roll_no']); ?></p>
                </div>

                <!-- Personal Information -->
                <div class="form-card">
                    <h5>📋 Personal Information</h5>
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">First Name</label>
                                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($student['first_name']); ?>" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Last Name</label>
                                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($student['last_name']); ?>" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" value="<?php echo htmlspecialchars($student['email']); ?>" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Phone <span class="text-danger">*</span></label>
                                    <input type="tel" class="form-control" name="phone" value="<?php echo htmlspecialchars($student['phone'] ?? ''); ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Date of Birth</label>
                                    <input type="date" class="form-control" name="dob" value="<?php echo $student['dob'] ?? ''; ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Address</label>
                                    <input type="text" class="form-control" name="address" value="<?php echo htmlspecialchars($student['address'] ?? ''); ?>">
                                </div>
                            </div>
                        </div>

                        <button type="submit" name="update_profile" class="btn btn-submit">💾 Update Profile</button>
                        <a href="../change_profile_photo.php" class="btn btn-primary btn-sm">Change Profile Photo</a>
                    </form>
                </div>

                <!-- Academic Information -->
                <div class="form-card">
                    <h5>🎓 Academic Information</h5>
                    <div class="info-row">
                        <span class="info-label">Roll Number:</span>
                        <span class="info-value"><?php echo htmlspecialchars($student['roll_no']); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Branch:</span>
                        <span class="info-value"><?php echo htmlspecialchars($student['branch']); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Current Semester:</span>
                        <span class="info-value"><?php echo $student['semester']; ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">CGPA:</span>
                        <span class="info-value"><strong><?php echo number_format($student['cgpa'], 2); ?></strong></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Admission Year:</span>
                        <span class="info-value"><?php echo $student['admission_year']; ?></span>
                    </div>
                </div>

                <!-- Resume Upload -->
                <div class="form-card">
                    <h5>📄 Resume</h5>
                    <form method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label class="form-label">Upload Resume (PDF, DOC, DOCX)</label>
                            <input type="file" class="form-control" name="resume" accept=".pdf,.doc,.docx" required>
                            <small class="text-muted">Maximum file size: 5MB</small>
                        </div>
                        <button type="submit" name="upload_resume" class="btn btn-submit">📤 Upload Resume</button>
                    </form>
                    <?php if ($student['resume_path']): ?>
                        <div class="alert alert-info mt-3">
                            <i class="bi bi-check-circle"></i> Resume uploaded: 
                            <a href="<?php echo htmlspecialchars($student['resume_path']); ?>" target="_blank">View</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
