<?php
require_once __DIR__ . '/../includes/db.php';

$student_id = $_GET['student_id'] ?? null;
$level = $_GET['level'] ?? null;
$semester = $_GET['semester'] ?? null;
$session = $_GET['session'] ?? null;

if (!$student_id || !$level || !$semester || !$session) {
    echo '<p class="alert alert-danger">Invalid parameters provided.</p>';
    exit;
}

// Check if results already exist for the given criteria
$stmt = $pdo->prepare("
    SELECT COUNT(*) 
    FROM results 
    WHERE student_id = ? AND level = ? AND semester = ? AND session = ?
");
$stmt->execute([$student_id, $level, $semester, $session]);
if ($stmt->fetchColumn() > 0) {
    echo '<p class="alert alert-warning">Results already exist for this student, level, semester, and session.</p>';
    exit;
}

// Fetch the student's current level
$stmt = $pdo->prepare("SELECT level FROM students WHERE id = ?");
$stmt->execute([$student_id]);
$student = $stmt->fetch();

if (!$student) {
    echo '<p class="alert alert-danger">Student not found.</p>';
    exit;
}

if ((int)$level > (int)$student['level']) {
    echo '<p class="alert alert-warning">The selected level is higher than the student\'s current level.</p>';
    exit;
}

// Fetch the student's department_id
$stmt = $pdo->prepare("SELECT department_id FROM students WHERE id = ?");
$stmt->execute([$student_id]);
$student = $stmt->fetch();

if (!$student) {
    echo '<p class="alert alert-danger">Student not found.</p>';
    exit;
}

$department_id = $student['department_id'];

// Fetch courses for the department and general courses
$stmt = $pdo->prepare("
    SELECT id, course_code, course_title, credit_load
    FROM courses 
    WHERE department_id = ? AND level = ? AND semester = ?
    ORDER BY course_title
");
$stmt->execute([$department_id, $level, $semester]);
$courses = $stmt->fetchAll();

if (empty($courses)) {
    echo '<p class="alert alert-warning">No courses found for the selected criteria.</p>';
    exit;
}
?>

<table class="table table-striped">
    <thead>
        <tr>
            <th>Course Code</th>
            <th>Title</th>
            <th>Unit</th>
            <th>Score (0-100)</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($courses as $course): ?>
            <tr>
                <td><?= htmlspecialchars($course['course_code']) ?></td>
                <td><?= htmlspecialchars($course['course_title']) ?></td>
                <td><?= $course['credit_load'] ?></td>
                <td>
                    <input type="number" name="scores[<?= $course['id'] ?>]" min="0" max="100" required>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
