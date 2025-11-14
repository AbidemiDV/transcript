<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/student_auth.php';
require_student_login();

$student_id = $_SESSION['student_id'];
$student_name = $_SESSION['student_name'] ?? 'Student';

// Fetch results grouped by level, semester, and session
$sql = "SELECT r.*, c.course_code, c.course_title, c.credit_load, d.name AS department, r.level, r.semester, r.session 
        FROM results r 
        JOIN courses c ON r.course_id = c.id 
        JOIN departments d ON c.department_id = d.id
        WHERE r.student_id = ? 
        ORDER BY r.level, r.session, r.semester";
$stmt = $pdo->prepare($sql);
$stmt->execute([$student_id]);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Group results by level, session, and semester
$grouped_results = [];
foreach ($results as $r) {
    $key = "{$r['level']} Level - {$r['session']} - {$r['semester']}";
    $grouped_results[$key][] = $r;
}

// Function to calculate GPA for a group of courses
function calculateGPA($courses) {
    $points = 0;
    $units = 0;
    foreach ($courses as $r) {
        $points += $r['gp'] * $r['credit_load'];
        $units += $r['credit_load'];
    }
    return $units > 0 ? round($points / $units, 2) : 0;
}

// Calculate CGPA
$total_points = 0;
$total_units = 0;
foreach ($results as $r) {
    $total_points += $r['gp'] * $r['credit_load'];
    $total_units += $r['credit_load'];
}
$cgpa = $total_units > 0 ? round($total_points / $total_units, 2) : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Transcript – Crescent University</title>
  <link rel="stylesheet" href="../css/style.css">
  <link rel="stylesheet" href="../css/dash.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    .main-content {
      margin-left: 220px; /* Add this line */
    }
    @media (max-width: 700px) {
      .main-content {
        margin-left: 0 !important; /* Add this line for mobile */
      }
    }
  </style>
</head>
<body class="dashboard-page">
  <?php include 'includes/sidebar.php'; ?>

  <main class="main-content">
    <header class="topbar">
      <h2><i class="fa-solid fa-book-open"></i> My Academic Transcript</h2>
    </header>

    <?php foreach ($grouped_results as $key => $courses): ?>
      <section class="card" style="margin-top: 2rem;">
        <h3>📘 <?= htmlspecialchars($key) ?></h3>
        <table class="transcript-table full-width">
          <thead>
            <tr>
              <th>Course Code</th>
              <th>Title</th>
              <th>Credit Load</th>
              <th>Score</th>
              <th>Grade</th>
              <th>Department</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($courses as $row): ?>
              <tr>
                <td><?= htmlspecialchars($row['course_code']) ?></td>
                <td><?= htmlspecialchars($row['course_title']) ?></td>
                <td><?= $row['credit_load'] ?></td>
                <td><?= $row['score'] ?></td>
                <td><?= $row['grade'] ?></td>
                <td><?= htmlspecialchars($row['department']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <p><strong>GPA:</strong> <?= calculateGPA($courses) ?></p>
      </section>
    <?php endforeach; ?>

    <section class="card" style="margin-top: 2rem;">
      <h3>🎓 Cumulative GPA (CGPA)</h3>
      <p><strong>CGPA:</strong> <?= $cgpa ?></p>
    </section>

    <!-- Add Print Transcript Button -->
    <section class="card" style="margin-top: 2rem; text-align: center;">
      <a href="../actions/generate_transcript.php" class="btn btn-signin" target="_blank">Print Transcript</a>
    </section>
  </main>
</body>
</html>
