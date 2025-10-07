<?php
// --- Session Hardening ---
ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);
ini_set('session.use_only_cookies', 1);
if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
    ini_set('session.cookie_secure', 1);
}

session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/Database/config.php';
require_once __DIR__ . '/Database/functions.php';

// Ensure POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
    exit;
}

// Get form data
$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

if (empty($username) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Please enter both username and password.']);
    exit;
}

// Hash password with MD5 + salt (needed for FlyFF server)
$hashedPassword = hashPassword($password);

try {
    $stmt = $accountDB->prepare("
        SELECT COUNT(*) 
        FROM ACCOUNT_TBL 
        WHERE account = :username AND password = :password
    ");
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':password', $hashedPassword);
    $stmt->execute();

    if ($stmt->fetchColumn() > 0) {
        // Successful login
        session_regenerate_id(true); // ?? prevents session fixation
        $_SESSION['username'] = $username;

        echo json_encode([
            'success' => true,
            'message' => 'Login successful! Redirecting...'
        ]);
        exit;
    } else {
        // Generic error message (prevents username enumeration)
        echo json_encode([
            'success' => false,
            'message' => 'Invalid username or password.'
        ]);
        exit;
    }
} catch (PDOException $e) {
    error_log("Login error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Server error. Please try again later.'
    ]);
    exit;
}
?>
