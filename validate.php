<?php
require_once __DIR__ . '/database/config.php';
require_once __DIR__ . '/database/functions.php';

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$response = ['success' => false, 'available' => false];

if (!empty($input['type'])) {
    if ($input['type'] === 'username' && !empty($input['username'])) {
        $username = trim($input['username']);
        $response['success'] = true;
        $response['available'] = !usernameExists($username);
    } elseif ($input['type'] === 'email' && !empty($input['email'])) {
        $email = strtolower(trim($input['email']));
        $response['success'] = true;
        $response['available'] = !emailExists($email);
    }
}

echo json_encode($response);
exit;
