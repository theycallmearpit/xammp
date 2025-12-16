<?php
/**
 * General Utility Functions
 */

/**
 * Sanitize input
 */
function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate email
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Validate password strength
 */
function isStrongPassword($password) {
    return strlen($password) >= 8 && 
           preg_match('/[A-Z]/', $password) && 
           preg_match('/[a-z]/', $password) && 
           preg_match('/[0-9]/', $password);
}

/**
 * Format currency
 */
function formatCurrency($amount) {
    return '₹' . number_format($amount, 2);
}

/**
 * Format percentage
 */
function formatPercentage($value, $total) {
    return $total > 0 ? round(($value / $total) * 100, 2) : 0;
}

/**
 * Calculate grade based on marks
 */
function calculateGrade($marks) {
    if ($marks >= 90) return 'A+';
    if ($marks >= 80) return 'A';
    if ($marks >= 70) return 'B+';
    if ($marks >= 60) return 'B';
    if ($marks >= 50) return 'C';
    if ($marks >= 40) return 'D';
    return 'F';
}

/**
 * Calculate GPA (Assuming 4.0 scale)
 */
function calculateGPA($marks) {
    if ($marks >= 90) return 4.0;
    if ($marks >= 80) return 3.7;
    if ($marks >= 70) return 3.3;
    if ($marks >= 60) return 3.0;
    if ($marks >= 50) return 2.5;
    if ($marks >= 40) return 2.0;
    return 0.0;
}

/**
 * Calculate attendance percentage
 */
function calculateAttendancePercentage($present, $total) {
    return $total > 0 ? round(($present / $total) * 100, 2) : 0;
}

/**
 * Format date
 */
function formatDate($date, $format = 'd M Y') {
    return date($format, strtotime($date));
}

/**
 * Format time
 */
function formatTime($time, $format = 'h:i A') {
    return date($format, strtotime($time));
}

/**
 * Time ago (e.g., "2 hours ago")
 */
function timeAgo($datetime) {
    $time = strtotime($datetime);
    $diff = time() - $time;

    if ($diff < 60) return $diff . ' seconds ago';
    if ($diff < 3600) return round($diff / 60) . ' minutes ago';
    if ($diff < 86400) return round($diff / 3600) . ' hours ago';
    if ($diff < 2592000) return round($diff / 86400) . ' days ago';
    if ($diff < 31536000) return round($diff / 2592000) . ' months ago';
    return round($diff / 31536000) . ' years ago';
}

/**
 * Redirect with message
 */
function redirect($url, $message = '', $type = 'success') {
    if ($message) {
        $_SESSION['message'] = $message;
        $_SESSION['message_type'] = $type;
    }
    header('Location: ' . $url);
    exit;
}

/**
 * Display flash message
 */
function displayFlashMessage() {
    if (isset($_SESSION['message'])) {
        $message = $_SESSION['message'];
        $type = $_SESSION['message_type'] ?? 'success';
        unset($_SESSION['message']);
        unset($_SESSION['message_type']);
        
        $class = $type === 'success' ? 'alert-success' : 'alert-danger';
        echo '<div class="alert ' . $class . ' alert-dismissible fade show" role="alert">';
        echo $message;
        echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
        echo '</div>';
    }
}

/**
 * Generate random string
 */
function generateRandomString($length = 10) {
    return substr(bin2hex(random_bytes($length / 2)), 0, $length);
}

/**
 * Validate file upload
 */
function validateFileUpload($file, $allowedExtensions = [], $maxSize = null) {
    if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
        return ['success' => false, 'message' => 'No file selected'];
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'File upload error: ' . $file['error']];
    }

    $maxSize = $maxSize ?? MAX_FILE_SIZE;
    if ($file['size'] > $maxSize) {
        return ['success' => false, 'message' => 'File size exceeds maximum limit'];
    }

    if (!empty($allowedExtensions)) {
        $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($fileExt, $allowedExtensions)) {
            return ['success' => false, 'message' => 'File type not allowed'];
        }
    }

    return ['success' => true, 'message' => 'File is valid'];
}

/**
 * Get file extension
 */
function getFileExtension($filename) {
    return strtolower(pathinfo($filename, PATHINFO_EXTENSION));
}

/**
 * Generate unique filename
 */
function generateUniqueFilename($originalName) {
    $ext = getFileExtension($originalName);
    return time() . '_' . uniqid() . '.' . $ext;
}

/**
 * Check if string is numeric or integer
 */
function isNumeric($value) {
    return is_numeric($value);
}

/**
 * Get user full name
 */
function getUserFullName($firstName, $lastName) {
    return trim($firstName . ' ' . $lastName);
}
