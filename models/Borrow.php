<?php
// models/Borrow.php
class Borrow {
    private $pdo;
    public function __construct($pdo) { $this->pdo = $pdo; }

    // Returns true if student has at least one overdue (not returned, due_date < today)
    public function hasOverdue($student_id) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) as c FROM borrowed_books WHERE student_id = ? AND return_date IS NULL AND due_date < CURDATE()");
        $stmt->execute([$student_id]);
        $row = $stmt->fetch();
        return $row && $row['c'] > 0;
    }

    // Count active borrowed (not returned)
    public function activeCount($student_id) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) as c FROM borrowed_books WHERE student_id = ? AND return_date IS NULL");
        $stmt->execute([$student_id]);
        $row = $stmt->fetch();
        return $row ? intval($row['c']) : 0;
    }

    public function borrowBook($student_id, $book_id) {
        $borrow_date = date('Y-m-d');
        $due_date = date('Y-m-d', strtotime('+7 days'));
        $stmt = $this->pdo->prepare("INSERT INTO borrowed_books (student_id, book_id, borrow_date, due_date, status) VALUES (?, ?, ?, ?, 'borrowed')");
        return $stmt->execute([$student_id, $book_id, $borrow_date, $due_date]);
    }

    public function returnBook($borrow_id) {
        $return_date = date('Y-m-d');
        // Update status to returned
        $stmt = $this->pdo->prepare("UPDATE borrowed_books SET return_date = ?, status = 'returned' WHERE id = ?");
        return $stmt->execute([$return_date, $borrow_id]);
    }

    public function listActive($student_id) {
        $stmt = $this->pdo->prepare("SELECT b.id as borrow_id, bk.* , b.borrow_date, b.due_date, b.return_date, b.status
            FROM borrowed_books b
            JOIN books bk ON b.book_id = bk.id
            WHERE b.student_id = ? AND b.return_date IS NULL");
        $stmt->execute([$student_id]);
        return $stmt->fetchAll();
    }

    public function listHistory($student_id) {
        $stmt = $this->pdo->prepare("SELECT b.id as borrow_id, bk.* , b.borrow_date, b.due_date, b.return_date, b.status
            FROM borrowed_books b
            JOIN books bk ON b.book_id = bk.id
            WHERE b.student_id = ? AND b.return_date IS NOT NULL");
        $stmt->execute([$student_id]);
        return $stmt->fetchAll();
    }
}