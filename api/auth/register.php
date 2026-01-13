<?php
// api/auth/register.php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Student.php';
$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
    exit;
}

$student_id = trim($data['student_id'] ?? '');
$first = trim($data['first_name'] ?? '');
$last = trim($data['last_name'] ?? '');
$email = trim($data['email'] ?? '');
$password = $data['password'] ?? '';

if (!$student_id || !$first || !$last || !$email || !$password) {
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit;
}

$student = new Student($pdo);
if ($student->findByEmail($email)) {
    echo json_encode(['success' => false, 'message' => 'Email already exists']);
    exit;
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$created = $student->create($student_id, $first, $last, $email, $hash);
if ($created) {
    echo json_encode(['success' => true, 'message' => 'Registration successful. You may log in now.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Registration failed']);
}