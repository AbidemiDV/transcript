<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/admin_auth.php';
require_admin_login();

// Fetch distinct departments and levels
$departments = $pdo->query("SELECT id, name FROM departments ORDER BY name")->fetchAll();
$levels = ['100', '200', '300', '400'];

$students = [];
$transcript = [];
$cgpa = 0.0;
$total_units = 0;
$total_weighted_gp = 0.0;

$selected_dept = $_POST['department_id'] ?? '';
$selected_level = $_POST['level'] ?? '';
$selected_student = $_POST['student_id'] ?? '';

if ($selected_dept && $selected_level) {
    $stmt = $pdo->prepare("SELECT id, name FROM students WHERE department_id = ? AND level = ?");
    $stmt->execute([$selected_dept, $selected_level]);
    $students = $stmt->fetchAll();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $selected_student) {
    $stmt = $pdo->prepare("
        SELECT 
            r.level, r.semester, c.course_code, c.course_title, c.credit_load, r.score, r.grade, r.gp
        FROM 
            results r
        JOIN 
            courses c ON r.course_id = c.id
        WHERE 
            r.student_id = ?
        ORDER BY 
            r.level, r.semester, c.course_code
    ");
    $stmt->execute([$selected_student]);
    $results = $stmt->fetchAll();

    foreach ($results as $row) {
        $key = "{$row['level']} - {$row['semester']}";
        $transcript[$key][] = $row;

        $total_units += $row['credit_load'];
        $total_weighted_gp += $row['credit_load'] * $row['gp'];
    }

    $cgpa = $total_units > 0 ? round($total_weighted_gp / $total_units, 2) : 0.0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Transcript – Crescent University</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<style>
.table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 1.5rem;
  font-weight: bold;
  background-color: #fff;
  box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}

.table th,
.table td {
  border: 1px solid #ccc;
  padding: 0.75rem 1rem;
  text-align: left;
}

.table th {
  background-color: #f0f0f0;
  color: #333;
  font-size: 0.95rem;
  text-transform: uppercase;
}

.table tr:nth-child(even) {
  background-color: #f9f9f9;
}

.table tr:hover {
  background-color: #eef;
}


.form-filter {
  display: flex;
  flex-wrap: wrap;
  gap: 1rem;
  margin-bottom: 1.5rem;
  background: #fff;
  padding: 1rem;
  border-radius: 8px;
  box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}

.form-filter select,
.form-filter input {
  flex: 1 1 200px;
  padding: 0.6rem;
  border: 1px solid #ccc;
  border-radius: 6px;
  font-size: 1rem;
  background: #f9f9f9;
  transition: border-color 0.3s ease;
}

.form-filter select:focus,
.form-filter input:focus {
  border-color: #0077cc;
  outline: none;
  background: #fff;
}

.form-filter button {
  padding: 0.6rem 1.2rem;
  background-color: #0077cc;
  color: #fff;
  border: none;
  border-radius: 6px;
  font-size: 1rem;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

.form-filter button:hover {
  background-color: #005fa3;
}

.main-content { margin-left: 220px; }
@media (max-width: 700px) { .main-content { margin-left: 0 !important; } }
</style>
<body class="dashboard-page">
    <?php include 'includes/sidebar.php'; ?>
    <main class="main-content">
        <?php include 'includes/topbar.php'; ?>

        <h2>View Student Transcript</h2>

        <form method="post" class="form-card">
            <label for="department">Department</label>
            <select name="department_id" id="department" required onchange="this.form.submit()">
                <option value="">-- Select Department --</option>
                <?php foreach ($departments as $dept): ?>
                    <option value="<?= $dept['id'] ?>" <?= $dept['id'] == $selected_dept ? 'selected' : '' ?>>
                        <?= htmlspecialchars($dept['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="level">Level</label>
            <select name="level" id="level" required onchange="this.form.submit()">
                <option value="">-- Select Level --</option>
                <?php foreach ($levels as $lvl): ?>
                    <option value="<?= $lvl ?>" <?= $lvl === $selected_level ? 'selected' : '' ?>>
                        <?= $lvl ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="student_id">Student</label>
            <select name="student_id" id="student_id" required>
                <option value="">-- Select Student --</option>
                <?php foreach ($students as $stu): ?>
                    <option value="<?= $stu['id'] ?>" <?= $stu['id'] == $selected_student ? 'selected' : '' ?>>
                        <?= htmlspecialchars($stu['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="btn btn-signin" style="margin-top: 1rem;">View Transcript</button>
        </form>

        <?php if (!empty($transcript)): ?>
            <h3>Academic Transcript</h3>
            <?php foreach ($transcript as $term => $courses): ?>
                <h4><?= htmlspecialchars($term) ?></h4>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Course Code</th>
                            <th>Title</th>
                            <th>Credit</th>
                            <th>Score</th>
                            <th>Grade</th>
                            <th>GP</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sem_units = 0;
                        $sem_gp = 0;
                        foreach ($courses as $course):
                            $sem_units += $course['credit_load'];
                            $sem_gp += $course['gp'] * $course['credit_load'];
                        ?>
                            <tr>
                                <td><?= $course['course_code'] ?></td>
                                <td><?= $course['course_title'] ?></td>
                                <td><?= $course['credit_load'] ?></td>
                                <td><?= $course['score'] ?></td>
                                <td><?= $course['grade'] ?></td>
                                <td><?= $course['gp'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <p><strong>GPA:</strong> <?= round($sem_gp / $sem_units, 2) ?></p>
            <?php endforeach; ?>

            <hr>
            <p><strong>Cumulative GPA (CGPA):</strong> <?= $cgpa ?></p>
        <?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
            <p class="alert alert-warning">No results found for the selected student.</p>
        <?php endif; ?>
    </main>
</body>
</html>
