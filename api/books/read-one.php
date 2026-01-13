<?php
// api/books/read-one.php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Book.php';

$id = $_GET['id'] ?? null;
if (!$id) { echo json_encode(['success'=>false,'message'=>'Missing id']); exit; }

$book = new Book($pdo);
$item = $book->readOne($id);
echo json_encode(['success' => (bool)$item, 'book' => $item]);