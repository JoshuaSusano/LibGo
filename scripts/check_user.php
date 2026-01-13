<?php
require_once __DIR__ . '/../config/database.php';
$identifier = $argv[1] ?? null;
$password   = $argv[2] ?? null;
if (!$identifier || !$password) { echo "Usage: php check_user.php identifier password\n"; exit; }
$stmt = (strpos($identifier, '@') !== false)
  ? $pdo->prepare("SELECT * FROM students WHERE LOWER(email)=LOWER(?)")
  : $pdo->prepare("SELECT * FROM students WHERE student_id=?");
$stmt->execute([$identifier]);
$user = $stmt->fetch();
if (!$user) { echo "User not found\n"; exit; }
echo "Found: {$user['student_id']} ({$user['email']})\n";
echo "Password verify: " . (password_verify($password, $user['password']) ? "OK\n" : "FAIL\n");