<?php
session_start();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/backend/Auth.php';

// If already logged in, redirect to appropriate dashboard
if (Auth::isLoggedIn()) {
    $role = $_SESSION['role'];
    if ($role === ROLE_STUDENT) {
        header('Location: ' . APP_URL . '/public/student/dashboard.php');
    } elseif ($role === ROLE_TEACHER) {
        header('Location: ' . APP_URL . '/public/teacher/dashboard.php');
    } else {
        header('Location: ' . APP_URL . '/public/admin/dashboard.php');
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student ERP Portal - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        
        body::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 500px;
            height: 500px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            z-index: 0;
        }
        
        body::after {
            content: '';
            position: absolute;
            bottom: -20%;
            left: -5%;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            z-index: 0;
        }
        
        .container {
            position: relative;
            z-index: 1;
        }
        
        .hero-section {
            color: white;
            text-align: center;
            padding: 40px 20px;
        }
        
        .hero-section h1 {
            font-size: 48px;
            font-weight: 900;
            margin-bottom: 20px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }
        
        .hero-section p {
            font-size: 18px;
            margin-bottom: 40px;
            opacity: 0.95;
        }
        
        .hero-icon {
            font-size: 64px;
            margin-bottom: 20px;
            animation: bounce 2s infinite;
        }
        
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        .btn-hero {
            padding: 12px 40px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 50px;
            border: none;
            transition: all 0.3s ease;
            margin: 10px;
        }
        
        .btn-primary-hero {
            background: white;
            color: #667eea;
        }
        
        .btn-primary-hero:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            background: white;
        }
        
        .btn-outline-hero {
            background: transparent;
            color: white;
            border: 2px solid white;
        }
        
        .btn-outline-hero:hover {
            background: white;
            color: #667eea;
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }
        
        .features {
            background: white;
            border-radius: 20px;
            padding: 40px;
            margin-top: 60px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }
        
        .features h2 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 40px;
            color: #333;
        }
        
        .feature-item {
            text-align: center;
            padding: 20px;
            border-radius: 12px;
            transition: all 0.3s ease;
        }
        
        .feature-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .feature-icon {
            font-size: 48px;
            margin-bottom: 15px;
        }
        
        .feature-icon.student { color: #667eea; }
        .feature-icon.teacher { color: #f5576c; }
        .feature-icon.admin { color: #fa709a; }
        
        .feature-item h4 {
            font-weight: 700;
            margin-bottom: 10px;
            color: #333;
        }
        
        .feature-item p {
            color: #666;
            margin-bottom: 0;
            font-size: 14px;
        }
        
        .footer {
            background: rgba(0, 0, 0, 0.2);
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 40px;
            border-radius: 12px;
        }
        
        @media (max-width: 768px) {
            .hero-section h1 {
                font-size: 32px;
            }
            
            .features {
                padding: 20px;
            }
            
            .btn-hero {
                display: block;
                width: 100%;
                margin: 10px 0;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="hero-section">
            <div class="hero-icon">🎓</div>
            <h1><?php echo APP_NAME; ?></h1>
            <p>A comprehensive platform for managing academics, placements, and student success</p>
            <a href="login.php" class="btn btn-hero btn-primary-hero">
                <i class="bi bi-box-arrow-in-right"></i> Login
            </a>
            <a href="#features" class="btn btn-hero btn-outline-hero">
                <i class="bi bi-arrow-down"></i> Learn More
            </a>
        </div>
        
        <div class="features" id="features">
            <h2 class="text-center mb-5">Key Features</h2>
            <div class="row">
                <div class="col-md-4">
                    <div class="feature-item">
                        <div class="feature-icon student">👤</div>
                        <h4>For Students</h4>
                        <p>Manage profile, track attendance, view marks, apply for placements, and stay updated with notices</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-item">
                        <div class="feature-icon teacher">👨‍🏫</div>
                        <h4>For Teachers</h4>
                        <p>Mark attendance, upload marks, post notices, and manage student evaluations efficiently</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-item">
                        <div class="feature-icon admin">⚙️</div>
                        <h4>For Admin</h4>
                        <p>Manage users, subjects, placements, companies, and monitor system-wide analytics</p>
                    </div>
                </div>
            </div>
            
            <div class="row mt-5">
                <div class="col-md-6">
                    <h5 class="mb-3">📚 Academic Management</h5>
                    <ul style="list-style: none; color: #666;">
                        <li><i class="bi bi-check-circle text-success"></i> Attendance Tracking</li>
                        <li><i class="bi bi-check-circle text-success"></i> Marks Management</li>
                        <li><i class="bi bi-check-circle text-success"></i> GPA Calculation</li>
                        <li><i class="bi bi-check-circle text-success"></i> Grade Assignment</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h5 class="mb-3">💼 Placement Module</h5>
                    <ul style="list-style: none; color: #666;">
                        <li><i class="bi bi-check-circle text-success"></i> Job Listings</li>
                        <li><i class="bi bi-check-circle text-success"></i> Application Tracking</li>
                        <li><i class="bi bi-check-circle text-success"></i> Eligibility Checking</li>
                        <li><i class="bi bi-check-circle text-success"></i> Placement Status</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="footer">
            <p>&copy; 2025 <?php echo APP_NAME; ?>. All rights reserved. | Designed for College/Institute Management</p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
