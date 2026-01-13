<?php
// api/borrow/return-book.php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../middleware/student-auth.php';
require_once __DIR__ . '/../../models/Borrow.php';
require_once __DIR__ . '/../../models/Book.php';

$data = json_decode(file_get_contents('php://input'), true);
$borrow_id = $data['borrow_id'] ?? null;
$book_id = $data['book_id'] ?? null;
if (!$borrow_id || !$book_id) { echo json_encode(['success'=>false,'message'=>'Missing data']); exit; }

$pdo->beginTransaction();
try {
    $borrow = new Borrow($pdo);
    $book = new Book($pdo);

    $ok1 = $borrow->returnBook($borrow_id);
    $ok2 = $book->incrementCopies($book_id);

    if (!$ok1 || !$ok2) throw new Exception('DB error while returning');
    $pdo->commit();
    echo json_encode(['success' => true, 'message' => 'Book returned successfully']);
} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => 'Return failed: ' . $e->getMessage()]);
}