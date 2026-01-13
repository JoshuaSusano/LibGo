<?php
// api/status/check-overdue.php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../middleware/student-auth.php';
require_once __DIR__ . '/../../models/Borrow.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $borrow = new Borrow($pdo);
    $blocked = $borrow->hasOverdue($student_id);
    echo json_encode(['success' => true, 'blocked' => $blocked]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
}