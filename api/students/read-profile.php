<?php
// api/students/read-profile.php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../middleware/student-auth.php';
require_once __DIR__ . '/../../models/Student.php';

$student = new Student($pdo);
$profile = $student->readProfile($student_id);
echo json_encode(['success' => (bool)$profile, 'profile' => $profile]);