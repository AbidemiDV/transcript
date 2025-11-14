<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/admin_auth.php';
require_admin_login();

// Fetch departments for dropdown
$departments = $pdo->query("SELECT id, name FROM departments ORDER BY name")->fetchAll();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matric_no = trim($_POST['matric_no'] ?? '');
    $name      = trim($_POST['name'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $dept_id   = trim($_POST['department_id'] ?? '');
    $level     = trim($_POST['level'] ?? '');
    $password  = password_hash(trim($_POST['password'] ?? ''), PASSWORD_DEFAULT);

    if (!$matric_no || !$name || !$email || !$dept_id || !$level || !$password) {
        $error = 'All fields are required.';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO students (matric_no, name, email, department_id, level, password) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$matric_no, $name, $email, $dept_id, $level, $password]);
            $success = 'Student registered successfully.';
        } catch (PDOException $e) {
            $error = 'Matric number or email already exists.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Register Student – Crescent University</title>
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
      <label for="matric_no">Matric Number</label>
      <input type="text" id="matric_no" name="matric_no" required />

      <label for="name">Full Name</label>
      <input type="text" id="name" name="name" required />

      <label for="email">Email</label>
      <input type="email" id="email" name="email" required />

      <label for="department">Department</label>
      <select id="department" name="department_id" required>
        <option value="">Select Department</option>
        <?php foreach ($departments as $dept): ?>
          <option value="<?= $dept['id'] ?>"><?= htmlspecialchars($dept['name']) ?></option>
        <?php endforeach; ?>
      </select>

      <label for="level">Level</label>
      <select id="level" name="level" required>
        <option value="">Select Level</option>
        <option value="100">100</option>
        <option value="200">200</option>
        <option value="300">300</option>
        <option value="400">400</option>
      </select>

      <label for="password">Password</label>
      <input type="password" id="password" name="password" required />

      <button type="submit" class="btn btn-signin">Register Student</button>
    </form>
  </main>
</body>
</html>
