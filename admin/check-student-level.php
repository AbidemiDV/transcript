<?php
require_once __DIR__ . '/../includes/db.php';

$student_id = $_GET['student_id'] ?? null;

if (!$student_id) {
    http_response_code(400);
    echo 'Invalid student ID.';
    exit;
}

// Fetch the student's current level
$stmt = $pdo->prepare("SELECT level FROM students WHERE id = ?");
$stmt->execute([$student_id]);
$student = $stmt->fetch();

if (!$student) {
    http_response_code(404);
    echo 'Student not found.';
    exit;
}

echo $student['level'];
