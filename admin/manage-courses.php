<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/admin_auth.php';
require_admin_login();

$success = '';
$error = '';

// Fetch departments for dropdown
$departments = $pdo->query("SELECT id, name FROM departments ORDER BY name")->fetchAll();

// Handle Course Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['delete_course']) && !isset($_POST['edit_course'])) {
    $code     = strtoupper(trim($_POST['course_code'] ?? ''));
    $title    = trim($_POST['course_title'] ?? '');
    $unit     = (int) ($_POST['credit_load'] ?? 0);
    $level    = (int) ($_POST['level'] ?? 0);
    $semester = trim($_POST['semester'] ?? '');
    $dept_id  = trim($_POST['department_id'] ?? '');

    if (!$code || !$title || !$unit || !$level || !$semester || !$dept_id) {
        $error = "All fields are required.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO courses (course_code, course_title, credit_load, level, semester, department_id) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$code, $title, $unit, $level, $semester, $dept_id]);
            $success = "Course added successfully.";
        } catch (PDOException $e) {
            $error = "Course code already exists.";
        }
    }
}

// Handle Course Deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_course'])) {
    $course_id = (int)$_POST['course_id'];
    try {
        $stmt = $pdo->prepare("DELETE FROM courses WHERE id = ?");
        $stmt->execute([$course_id]);
        $success = "Course deleted successfully.";
    } catch (PDOException $e) {
        $error = "Failed to delete the course.";
    }
}

// Handle Course Editing
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_course'])) {
    $course_id = (int)$_POST['course_id'];
    $code      = strtoupper(trim($_POST['course_code'] ?? ''));
    $title     = trim($_POST['course_title'] ?? '');
    $unit      = (int)($_POST['credit_load'] ?? 0);
    $level     = (int)($_POST['level'] ?? 0);
    $semester  = trim($_POST['semester'] ?? '');
    $dept_id   = trim($_POST['department_id'] ?? '');

    if (!$code || !$title || !$unit || !$level || !$semester || !$dept_id) {
        $error = "All fields are required for editing.";
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE courses SET course_code = ?, course_title = ?, credit_load = ?, level = ?, semester = ?, department_id = ? WHERE id = ?");
            $stmt->execute([$code, $title, $unit, $level, $semester, $dept_id, $course_id]);
            $success = "Course updated successfully.";
        } catch (PDOException $e) {
            $error = "Failed to update the course.";
        }
    }
}

// Fetch All Courses (with department name)
$courses = $pdo->query("SELECT c.*, d.name AS department_name FROM courses c LEFT JOIN departments d ON c.department_id = d.id ORDER BY c.level, c.semester, c.course_code")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Manage Courses – Crescent University</title>
  <link rel="stylesheet" href="../css/another.css" />
  <link rel="stylesheet" href="../css/style.css" />
</head>
<body class="dashboard-page">
  <?php include __DIR__ . '/includes/sidebar.php'; ?>
  <style>
    .main-content { margin-left: 220px; }
    @media (max-width: 700px) { .main-content { margin-left: 0 !important; } }
  </style>
  <main class="main-content">
    <?php include __DIR__ . '/includes/topbar.php'; ?>

    <?php if ($success): ?>
      <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php elseif ($error): ?>
      <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form class="form-card" method="post">
      <label for="course_code">Course Code</label>
      <input type="text" id="course_code" name="course_code" required />

      <label for="course_title">Course Title</label>
      <input type="text" id="course_title" name="course_title" required />

      <label for="credit_load">Credit Load</label>
      <input type="number" id="credit_load" name="credit_load" min="1" required />

      <label for="level">Level</label>
      <select id="level" name="level" required>
        <option value="">Select Level</option>
        <option value="100">100</option>
        <option value="200">200</option>
        <option value="300">300</option>
        <option value="400">400</option>
      </select>

      <label for="semester">Semester</label>
      <select id="semester" name="semester" required>
        <option value="">Select Semester</option>
        <option value="First">First</option>
        <option value="Second">Second</option>
      </select>

      <label for="department">Department</label>
      <select id="department" name="department_id" required>
        <option value="">Select Department</option>
        <?php foreach ($departments as $dept): ?>
          <option value="<?= $dept['id'] ?>"><?= htmlspecialchars($dept['name']) ?></option>
        <?php endforeach; ?>
      </select>

      <button type="submit" class="btn btn-signin">Add Course</button>
    </form>

    <h2 style="margin-top: 2rem;">All Courses</h2>
    <table class="data-table">
      <thead>
        <tr>
          <th>Code</th>
          <th>Title</th>
          <th>Unit</th>
          <th>Level</th>
          <th>Semester</th>
          <th>Department</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($courses as $course): ?>
          <tr>
            <td><?= htmlspecialchars($course['course_code']) ?></td>
            <td><?= htmlspecialchars($course['course_title']) ?></td>
            <td><?= $course['credit_load'] ?></td>
            <td><?= $course['level'] ?></td>
            <td><?= $course['semester'] ?></td>
            <td><?= htmlspecialchars($course['department_name']) ?></td>
            <td>
              <form method="post" style="display:inline;">
                <input type="hidden" name="course_id" value="<?= $course['id'] ?>" />
                <button type="submit" name="delete_course" class="btn btn-outline">Delete</button>
              </form>
              <form method="post" style="display:inline;">
                <input type="hidden" name="course_id" value="<?= $course['id'] ?>" />
                <input type="hidden" name="course_code" value="<?= htmlspecialchars($course['course_code']) ?>" />
                <input type="hidden" name="course_title" value="<?= htmlspecialchars($course['course_title']) ?>" />
                <input type="hidden" name="credit_load" value="<?= $course['credit_load'] ?>" />
                <input type="hidden" name="level" value="<?= $course['level'] ?>" />
                <input type="hidden" name="semester" value="<?= $course['semester'] ?>" />
                <input type="hidden" name="department_id" value="<?= $course['department_id'] ?>" />
                <button type="submit" name="edit_course" class="btn btn-outline">Edit</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </main>
</body>
</html>
