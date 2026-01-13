<?php
// api/students/update-profile.php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../middleware/student-auth.php';
require_once __DIR__ . '/../../models/Student.php';

$data = json_decode(file_get_contents('php://input'), true);
$first = trim($data['first_name'] ?? '');
$last = trim($data['last_name'] ?? '');
$email = trim($data['email'] ?? '');

if (!$first || !$last || !$email) {
    echo json_encode(['success'=>false,'message'=>'All fields required']);
    exit;
}
$student = new Student($pdo);
$ok = $student->updateProfile($student_id, $first, $last, $email);
echo json_encode(['success'=>$ok,'message'=>$ok ? 'Profile updated' : 'Update failed']);