<?php
// api/borrow/borrow-book.php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../middleware/student-auth.php';
require_once __DIR__ . '/../../models/Borrow.php';
require_once __DIR__ . '/../../models/Book.php';
require_once __DIR__ . '/../../models/Student.php';

header('Content-Type: application/json; charset=utf-8');

$data = json_decode(file_get_contents('php://input'), true) ?? [];
$book_id = $data['book_id'] ?? null;
$agreed = !empty($data['agreed']);
$borrow_date = $data['borrow_date'] ?? date('Y-m-d');

if (!$book_id) { http_response_code(400); echo json_encode(['success'=>false,'message'=>'Missing book_id']); exit; }
if (!$agreed) { http_response_code(400); echo json_encode(['success'=>false,'message'=>'You must agree to the terms']); exit; }

// validate borrow_date format (simple)
if (!DateTime::createFromFormat('Y-m-d', $borrow_date)) {
    http_response_code(400); echo json_encode(['success'=>false,'message'=>'Invalid borrow_date (use YYYY-MM-DD)']); exit;
}

$due_date = date('Y-m-d', strtotime($borrow_date . ' +7 days'));

// check student exists
$studentModel = new Student($pdo);
$stu = $studentModel->readProfile($student_id);
if (!$stu) { http_response_code(400); echo json_encode(['success'=>false,'message'=>'Student not found']); exit; }

$borrow = new Borrow($pdo);

// 1) Check overdue
if ($borrow->hasOverdue($student_id)) {
    echo json_encode(['success' => false, 'message' => 'You have overdue books. Please return them first.']);
    exit;
}

// 2) Check count >= max limit (3)
if ($borrow->activeCount($student_id) >= 3) {
    echo json_encode(['success' => false, 'message' => 'Borrowing denied: maximum borrow limit (3) reached.']);
    exit;
}

// 3) Check book availability
$bookModel = new Book($pdo);
$book = $bookModel->readOne($book_id);
if (!$book || $book['available_copies'] <= 0) {
    echo json_encode(['success' => false, 'message' => 'Book unavailable']);
    exit;
}

// 4) Proceed to borrow (set dates)
$pdo->beginTransaction();
try {
    $ok1 = $bookModel->decrementCopies($book_id);
    $ok2 = $borrow->borrowBook($student_id, $book_id, $borrow_date, $due_date);
    if (!$ok1 || !$ok2) throw new Exception('DB error while borrowing');
    $pdo->commit();
    echo json_encode(['success' => true, 'message' => 'Book borrowed successfully', 'due_date' => $due_date, 'student_id' => $student_id]);
} catch (Exception $e) {
    $pdo->rollBack();
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Borrow failed: ' . $e->getMessage()]);
}