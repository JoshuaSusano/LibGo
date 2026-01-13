<?php
// models/Student.php
class Student {
    private $pdo;
    public function __construct($pdo) { $this->pdo = $pdo; }

    public function findByEmail($email) {
        $stmt = $this->pdo->prepare("SELECT * FROM students WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function create($student_id, $first_name, $last_name, $email, $password_hash) {
        $stmt = $this->pdo->prepare("INSERT INTO students (student_id, first_name, last_name, email, password) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([$student_id, $first_name, $last_name, $email, $password_hash]);
    }

    public function readProfile($student_id) {
        $stmt = $this->pdo->prepare("SELECT student_id, first_name, last_name, email, created_at FROM students WHERE student_id = ?");
        $stmt->execute([$student_id]);
        return $stmt->fetch();
    }

    public function updateProfile($student_id, $first, $last, $email) {
        $stmt = $this->pdo->prepare("UPDATE students SET first_name = ?, last_name = ?, email = ? WHERE student_id = ?");
        return $stmt->execute([$first, $last, $email, $student_id]);
    }
}