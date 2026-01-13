<?php
// middleware/student-auth.php
require_once __DIR__ . '/../config/config.php';
if (!isset($_SESSION['student_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized. Please log in.']);
    exit;
}
$student_id = $_SESSION['student_id'];