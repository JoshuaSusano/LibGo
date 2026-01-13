<?php
// api/borrow/my-borrowed.php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../middleware/student-auth.php';
require_once __DIR__ . '/../../models/Borrow.php';

$borrow = new Borrow($pdo);
$active = $borrow->listActive($student_id);
$history = $borrow->listHistory($student_id);
echo json_encode(['success'=>true,'active'=>$active,'history'=>$history]);