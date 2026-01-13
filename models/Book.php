<?php
// models/Book.php
class Book {
    private $pdo;
    public function __construct($pdo) { $this->pdo = $pdo; }

    public function readAll() {
        $stmt = $this->pdo->query("SELECT * FROM books");
        return $stmt->fetchAll();
    }

    public function readOne($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM books WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // search by title, author, or isbn (safe prepared statement)
    public function search($q) {
        $pattern = '%' . $q . '%';
        $stmt = $this->pdo->prepare("SELECT * FROM books WHERE title LIKE ? OR author LIKE ? OR isbn LIKE ?");
        $stmt->execute([$pattern, $pattern, $pattern]);
        return $stmt->fetchAll();
    }

    public function decrementCopies($id) {
        $stmt = $this->pdo->prepare("UPDATE books SET available_copies = available_copies - 1 WHERE id = ? AND available_copies > 0");
        return $stmt->execute([$id]);
    }

    public function incrementCopies($id) {
        $stmt = $this->pdo->prepare("UPDATE books SET available_copies = available_copies + 1 WHERE id = ?");
        return $stmt->execute([$id]);
    }
}