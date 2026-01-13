<?php
// api/auth/login.php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $input = json_decode(file_get_contents('php://input'), true) ?? [];
    if (empty($input) && !empty($_POST)) $input = $_POST;

    $student_id = trim((string)($input['student_id'] ?? ''));
    $password = $input['password'] ?? '';

    if (!$student_id || !$password) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Student ID and password are required']);
        exit;
    }

    $stmt = $pdo->prepare("SELECT * FROM students WHERE student_id = ?");
    $stmt->execute([$student_id]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['student_id'] = $user['student_id'];
        echo json_encode(['success' => true, 'message' => 'Login successful', 'student' => ['student_id' => $user['student_id'], 'first_name' => $user['first_name'], 'last_name' => $user['last_name']]]);
    } else {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Invalid credentials']);
    }
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Server error: '.$e->getMessage()]);
}