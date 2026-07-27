<?php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../classes/User.php';

requireLogin();

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $userModel = new User();
    $users = $userModel->getAll();
    echo json_encode(['success' => true, 'data' => $users]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
