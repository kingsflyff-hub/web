<?php
session_start();
require_once __DIR__ . '/database/config.php';
require_once __DIR__ . '/database/functions.php';

header('Content-Type: application/json');
$response = ['success' => false, 'message' => ''];

// Ensure POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $response['message'] = "Invalid request method.";
    echo json_encode($response);
    exit;
}

// Collect and normalize form data
$username          = trim($_POST['username'] ?? '');
$email             = strtolower(trim($_POST['email'] ?? '')); // normalize email
$password          = trim($_POST['password'] ?? '');
$confirm_password  = trim($_POST['confirm_password'] ?? '');

// --- Validation checks ---
if (!preg_match('/^[a-zA-Z0-9]{4,16}$/', $username)) {
    $response['message'] = "Username must be 4–16 characters and contain only letters and numbers.";
} elseif (!preg_match('/^[a-zA-Z0-9]{6,20}$/', $password)) {
    $response['message'] = "Password must be 6–20 characters and contain only letters and numbers.";
} elseif ($password !== $confirm_password) {
    $response['message'] = "Passwords do not match.";
} elseif (usernameExists($username)) {
    $response['message'] = "Username already exists. Please choose another.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $response['message'] = "Please enter a valid email address.";
} elseif (strlen(explode('@', $email)[0]) < 3) {
    $response['message'] = "The part before the '@' in your email must be at least 3 characters long.";
} elseif (emailExists($email)) {
    $response['message'] = "This email is already in use.";
} else {
    // --- Create account ---
    if (createAccount($username, $password, $email)) { 
        // Note: createAccount() hashes password internally
        $response['success'] = true;
        $response['message'] = "Registration successful! You can now log in.";
    } else {
        $response['message'] = "An error occurred while creating your account. Please try again later.";
    }
}

// Return JSON response
echo json_encode($response);
exit;
