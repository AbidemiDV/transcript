<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/admin_auth.php';
require_admin_login();

// Fetch all students (with department name)
$students = $pdo->query("SELECT s.id, s.name, d.name AS department FROM students s LEFT JOIN departments d ON s.department_id = d.id ORDER BY s.name")->fetchAll();

function getGradeAndGP($score) {
    if ($score >= 70) return ['A', 5.00];
    if ($score >= 60) return ['B', 4.00];
    if ($score >= 50) return ['C', 3.00];
    if ($score >= 45) return ['D', 2.00];
    if ($score >= 40) return ['E', 1.00];
    return ['F', 0.00];
}

$message = '';
$session_error = '';

// Handle submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_result'])) {
    $student_id = $_POST['student_id'];
    $level = $_POST['level'];
    $semester = $_POST['semester'];
    $session = $_POST['session'];
    $scores_data = $_POST['scores'] ?? [];

    // Validate session format (e.g., 2023/2024)
    if (!preg_match('/^\d{4}\/\d{4}$/', $session)) {
        $session_error = "❌ Invalid session format. Use YYYY/YYYY.";
    } else {
        // Check for existing results
        $stmt = $pdo->prepare("
            SELECT COUNT(*) 
            FROM results 
            WHERE student_id = ? AND level = ? AND semester = ? AND session = ?
        ");
        $stmt->execute([$student_id, $level, $semester, $session]);
        $existing_count = $stmt->fetchColumn();

        if ($existing_count > 0) {
            $session_error = "❌ Results for this student, level, semester, and session already exist.";
        } else {
            foreach ($scores_data as $course_id => $score) {
                $score = (int)$score;
                [$grade, $gp] = getGradeAndGP($score);

                // Insert or update results
                $stmt = $pdo->prepare("
                    INSERT INTO results (student_id, course_id, score, level, semester, session, grade, gp)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                    ON DUPLICATE KEY UPDATE score = VALUES(score), grade = VALUES(grade), gp = VALUES(gp)
                ");
                $stmt->execute([$student_id, $course_id, $score, $level, $semester, $session, $grade, $gp]);
            }

            $message = "✅ Results entered successfully.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Enter Results – Crescent University</title>
  <link rel="stylesheet" href="../css/style.css">
  <script>
    async function loadCourses() {
      const studentId = document.getElementById('student_id').value;
      const level = document.getElementById('level').value;
      const semester = document.getElementById('semester').value;
      const session = document.getElementById('session').value;

      // Validate session format dynamically
      const sessionRegex = /^\d{4}\/\d{4}$/;
      if (!studentId || !level || !semester || !sessionRegex.test(session)) return;

      try {
        const res = await fetch(`/transcript-system/admin/load-courses.php?student_id=${studentId}&level=${level}&semester=${semester}&session=${session}`);
        if (!res.ok) {
          throw new Error(`Failed to load courses: ${res.statusText}`);
        }
        const data = await res.text();
        document.getElementById('course-area').innerHTML = data;
      } catch (error) {
        document.getElementById('course-area').innerHTML = `<p class="alert alert-danger">${error.message}</p>`;
      }
    }

    // Prevent selecting a level higher than the student's current level
    document.getElementById('level').addEventListener('change', async function () {
      const studentId = document.getElementById('student_id').value;
      const selectedLevel = this.value;

      if (!studentId || !selectedLevel) return;

      try {
        const res = await fetch(`/transcript-system/admin/check-student-level.php?student_id=${studentId}`);
        if (!res.ok) {
          throw new Error(`Failed to check student level: ${res.statusText}`);
        }
        const currentLevel = await res.text();
        if (parseInt(selectedLevel) > parseInt(currentLevel)) {
          alert(`The selected level (${selectedLevel}) is higher than the student's current level (${currentLevel}).`);
          this.value = ''; // Reset the level selection
        }
      } catch (error) {
        alert(error.message);
      }
    });
  </script>
</head>
<body class="dashboard-page">
  <?php include 'includes/sidebar.php'; ?>
  <style>
    .main-content { margin-left: 220px; }
    @media (max-width: 700px) { .main-content { margin-left: 0 !important; } }
  </style>
  <main class="main-content">
    <?php include 'includes/topbar.php'; ?>

    <h2>Enter Student Results</h2>

    <?php if (!empty($message)): ?>
      <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
    <?php elseif (!empty($session_error)): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($session_error) ?></div>
    <?php endif; ?>

    <form method="post" class="form-card">
      <label for="student_id">Select Student</label>
      <select name="student_id" id="student_id" onchange="loadCourses()" required>
        <option value="">-- Select Student --</option>
        <?php foreach ($students as $student): ?>
          <option value="<?= $student['id'] ?>">
            <?= htmlspecialchars($student['name']) ?> (<?= htmlspecialchars($student['department']) ?>)
          </option>
        <?php endforeach; ?>
      </select>

      <label for="level">Level</label>
      <select name="level" id="level" onchange="loadCourses()" required>
        <option value="">-- Select Level --</option>
        <option value="100">100</option>
        <option value="200">200</option>
        <option value="300">300</option>
        <option value="400">400</option>
      </select>

      <label for="semester">Semester</label>
      <select name="semester" id="semester" onchange="loadCourses()" required>
        <option value="">-- Select Semester --</option>
        <option value="First">First</option>
        <option value="Second">Second</option>
      </select>

      <label for="session">Session</label>
      <input type="text" id="session" name="session" placeholder="YYYY/YYYY" required pattern="\d{4}/\d{4}" title="Use format YYYY/YYYY" oninput="loadCourses()" />

      <div id="course-area" style="margin-top: 1.5rem;">
        <!-- Courses will load here dynamically -->
      </div>

      <button type="submit" name="submit_result" class="btn btn-signin" style="margin-top: 1.5rem;">
        Submit Results
      </button>
    </form>
  </main>
</body>
</html>
