<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Student ERP Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-container {
            max-width: 450px;
            width: 100%;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        }
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px 15px 0 0 !important;
            padding: 30px;
            text-align: center;
        }
        .card-header h3 {
            margin: 0;
            font-weight: 700;
        }
        .card-header p {
            margin: 5px 0 0 0;
            font-size: 14px;
            opacity: 0.9;
        }
        .form-control {
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #ddd;
            margin-bottom: 15px;
            transition: all 0.3s;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-login {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 8px;
            color: white;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }
        .links {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        .links a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
        }
        .links a:hover {
            text-decoration: underline;
        }
        .alert {
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .demo-credentials {
            background: #f0f4ff;
            border-left: 4px solid #667eea;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            font-size: 12px;
        }
        .demo-credentials strong {
            color: #667eea;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="card">
            <div class="card-header">
                <h3>🎓 Student ERP</h3>
                <p>Smart Management & Placement Portal</p>
            </div>
            <div class="card-body p-4">
                <?php
                session_start();
                require_once __DIR__ . '/../config/config.php';
                require_once __DIR__ . '/../app/backend/Auth.php';
                require_once __DIR__ . '/../app/backend/Helpers.php';

                // Display flash messages
                displayFlashMessage();

                // Handle login
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $email = sanitize($_POST['email'] ?? '');
                    $password = $_POST['password'] ?? '';

                    if (empty($email) || empty($password)) {
                        echo '<div class="alert alert-warning">Please fill in all fields</div>';
                    } elseif (!isValidEmail($email)) {
                        echo '<div class="alert alert-warning">Invalid email format</div>';
                    } else {
                        if (Auth::login($email, $password)) {
                            // Redirect based on role
                            $role = $_SESSION['role'];
                            if ($role === ROLE_STUDENT) {
                                redirect(APP_URL . '/public/student/dashboard.php', 'Login successful! Welcome back.', 'success');
                            } elseif ($role === ROLE_TEACHER) {
                                redirect(APP_URL . '/public/teacher/dashboard.php', 'Login successful! Welcome back.', 'success');
                            } else {
                                redirect(APP_URL . '/public/admin/dashboard.php', 'Login successful! Welcome back.', 'success');
                            }
                        } else {
                            echo '<div class="alert alert-danger">Invalid email or password</div>';
                        }
                    }
                }
                ?>

                <form method="POST">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>

                    <button type="submit" class="btn btn-login">Sign In</button>

                    <div class="demo-credentials">
                        <strong>Demo Credentials:</strong><br>
                        <strong>Admin:</strong> admin@erp.com / admin123<br>
                        <strong>Student:</strong> student@erp.com / student123<br>
                        <strong>Teacher:</strong> teacher@erp.com / teacher123
                    </div>

                    <div class="links">
                       <p><a href="forgot_password.php">Forgot Password?</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
