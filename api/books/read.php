<?php
// api/books/read.php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Book.php';

header('Content-Type: application/json; charset=utf-8');

$q = trim((string)($_GET['q'] ?? ''));

$book = new Book($pdo);
if ($q !== '') {
    $books = $book->search($q);
} else {
    $books = $book->readAll();
}

echo json_encode(['success' => true, 'books' => $books]);