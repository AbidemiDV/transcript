<?php
require_once __DIR__ . '/includes/db.php';
session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['matric']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("
        SELECT
            s.*,         -- Select all columns from the students table
            d.name AS department_name -- Select the 'name' column from departments and alias it as 'department_name'
        FROM
            students s
        JOIN
            departments d ON s.department_id = d.id
        WHERE
            s.matric_no = ?
    ");
    $stmt->execute([$username]);
    $student = $stmt->fetch();

    if ($student && password_verify($password, $student['password'])) {
        $_SESSION['student_id'] = $student['id'];
        $_SESSION['student_name'] = $student['name'];
        $_SESSION['student_department'] = $student['department_name']; 
        $_SESSION['student_email'] = $student['email'];           
        $_SESSION['student_matric'] = $student['matric_no'];      
        header("Location: student/dashboard.php");
        exit;
    } else {
        $error = "Invalid Matric/Application Number or Password.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Login Error – CUAB</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="login-error">
  <div class="form-container">
    <h2>Login Error</h2>
    <p><?= htmlspecialchars($error) ?></p>
    <a href="index.php" class="btn btn-signin">Try Again</a>
  </div>
</body>
</html>
