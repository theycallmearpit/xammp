<?php
/**
 * Authentication Helper Functions
 */

require_once __DIR__ . '/Database.php';

class Auth {
    private static $db;

    public function __construct() {
        self::$db = new Database();
    }

    /**
     * Hash password securely
     */
    public static function hashPassword($password) {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    }

    /**
     * Verify password
     */
    public static function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }

    /**
     * Login user and create session
     */
    public static function login($email, $password) {
        $db = new Database();
        $query = "SELECT u.*, s.student_id, t.teacher_id 
                  FROM users u 
                  LEFT JOIN students s ON u.user_id = s.user_id 
                  LEFT JOIN teachers t ON u.user_id = t.user_id 
                  WHERE u.email = ? AND u.is_active = 1";
        
        $user = $db->fetchOne($query, [$email]);
        
        if ($user && self::verifyPassword($password, $user['password'])) {
            // Create session
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['first_name'] = $user['first_name'];
            $_SESSION['last_name'] = $user['last_name'];
            $_SESSION['logged_in'] = true;
            $_SESSION['login_time'] = time();

            if ($user['role'] === ROLE_STUDENT && $user['student_id']) {
                $_SESSION['student_id'] = $user['student_id'];
            }
            if ($user['role'] === ROLE_TEACHER && $user['teacher_id']) {
                $_SESSION['teacher_id'] = $user['teacher_id'];
            }

            return true;
        }
        return false;
    }

    /**
     * Logout user
     */
    public static function logout() {
        session_destroy();
        return true;
    }

    /**
     * Check if user is logged in
     */
    public static function isLoggedIn() {
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }

    /**
     * Check if user has required role
     */
    public static function hasRole($role) {
        if (!self::isLoggedIn()) return false;
        
        if (is_array($role)) {
            return in_array($_SESSION['role'], $role);
        }
        return $_SESSION['role'] === $role;
    }

    /**
     * Check session timeout
     */
    public static function checkSessionTimeout() {
        if (self::isLoggedIn()) {
            if (time() - $_SESSION['login_time'] > SESSION_TIMEOUT) {
                self::logout();
                return false;
            }
            $_SESSION['login_time'] = time();
            return true;
        }
        return false;
    }

    /**
     * Get current logged-in user
     */
    public static function getCurrentUser() {
        if (self::isLoggedIn()) {
            return [
                'user_id' => $_SESSION['user_id'],
                'email' => $_SESSION['email'],
                'role' => $_SESSION['role'],
                'first_name' => $_SESSION['first_name'],
                'last_name' => $_SESSION['last_name'],
                'student_id' => $_SESSION['student_id'] ?? null,
                'teacher_id' => $_SESSION['teacher_id'] ?? null
            ];
        }
        return null;
    }

    /**
     * Register new user (only admin)
     */
    public static function register($email, $password, $role, $firstName, $lastName, $phone = '') {
        $db = new Database();
        
        // Check if email exists
        $existing = $db->fetchOne("SELECT user_id FROM users WHERE email = ?", [$email]);
        if ($existing) {
            return ['success' => false, 'message' => 'Email already exists'];
        }

        $hashedPassword = self::hashPassword($password);
        $query = "INSERT INTO users (email, password, role, first_name, last_name, phone,is_active) 
                  VALUES (?, ?, ?, ?, ?, ?,1)";
        
        $db->insert($query, [$email, $hashedPassword, $role, $firstName, $lastName, $phone]);
        $userId = $db->lastInsertId();

        return ['success' => true, 'user_id' => $userId, 'message' => 'User registered successfully'];
    }
}

// Middleware: Redirect if not logged in
function requireLogin() {
    if (!Auth::isLoggedIn() || !Auth::checkSessionTimeout()) {
        header('Location: ' . APP_URL . '/public/login.php');
        exit;
    }
}

// Middleware: Check role
function requireRole($role) {
    requireLogin();
    if (!Auth::hasRole($role)) {
        header('Location: ' . APP_URL . '/public/unauthorized.php');
        exit;
    }
}
