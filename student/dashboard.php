<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/student_auth.php';
require_student_login();
$student_name = $_SESSION['student_name'] ?? 'Student';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Student Dashboard – Crescent University</title>
  <!-- Google Fonts for modern look -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <!-- Inline modern CSS for demonstration -->
  <style>
    body.dashboard-page {
      margin: 0;
      padding: 0;
      min-height: 100vh;
      font-family: 'Inter', Arial, sans-serif;
      background: linear-gradient(120deg, #f8fafc 0%, #e0e7ff 100%);
      color: #22223b;
    }
    .main-content {
      max-width: 900px;
      margin: 40px auto 0 auto;
      padding: 0 24px 40px 24px;
      background: #fff;
      border-radius: 22px;
      box-shadow: 0 8px 32px rgba(60,60,120,0.10), 0 1.5px 6px rgba(60,60,120,0.05);
      margin-left: 220px; /* Add this line */
    }
    .topbar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 32px 0 18px 0;
      border-bottom: 1px solid #e0e7ff;
    }
    .topbar h2 {
      font-weight: 600;
      font-size: 2rem;
      margin: 0;
      color: #3a3a6a;
      letter-spacing: -1px;
    }
    .search-bar {
      padding: 10px 16px;
      border-radius: 18px;
      border: 1px solid #d1d5db;
      background: #f3f4f6;
      font-size: 1rem;
      outline: none;
      transition: border 0.2s;
      width: 210px;
    }
    .search-bar:focus {
      border: 1.5px solid #6366f1;
      background: #fff;
    }
    .profile-card {
      display: flex;
      align-items: center;
      justify-content: space-between;
      background: linear-gradient(90deg, #e0e7ff 0%, #f8fafc 100%);
      border-radius: 18px;
      box-shadow: 0 2px 12px rgba(99,102,241,0.07);
      padding: 28px 32px;
      margin: 32px 0 32px 0;
      gap: 32px;
    }
    .profile-left {
      display: flex;
      align-items: center;
      gap: 22px;
    }
    .avatar {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      border: 3px solid #6366f1;
      box-shadow: 0 2px 8px rgba(99,102,241,0.08);
      object-fit: cover;
      background: #fff;
    }
    .profile-left h3 {
      margin: 0 0 6px 0;
      font-size: 1.3rem;
      font-weight: 600;
      color: #3730a3;
    }
    .profile-left p {
      margin: 0;
      color: #6366f1;
      font-weight: 500;
      font-size: 1rem;
    }
    .profile-right {
      text-align: right;
      font-size: 1rem;
      color: #22223b;
    }
    .profile-right p {
      margin: 0 0 4px 0;
      font-weight: 500;
    }
    .dashboard-widgets {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 28px;
      margin-top: 18px;
    }
    .card {
      background: #f8fafc;
      border-radius: 16px;
      box-shadow: 0 2px 12px rgba(99,102,241,0.06);
      padding: 32px 24px 28px 24px;
      display: flex;
      flex-direction: column;
      align-items: flex-start;
      transition: box-shadow 0.2s, transform 0.2s;
      border: 1.5px solid #e0e7ff;
      min-height: 170px;
    }
    .card:hover {
      box-shadow: 0 8px 32px rgba(99,102,241,0.13);
      transform: translateY(-4px) scale(1.02);
      border-color: #6366f1;
    }
    .card h4 {
      margin: 0 0 12px 0;
      font-size: 1.15rem;
      font-weight: 600;
      color: #3730a3;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .card p {
      margin: 0 0 18px 0;
      color: #4b5563;
      font-size: 1rem;
    }
    .btn {
      display: inline-block;
      padding: 10px 22px;
      background: linear-gradient(90deg, #6366f1 0%, #818cf8 100%);
      color: #fff;
      border: none;
      border-radius: 12px;
      font-weight: 600;
      font-size: 1rem;
      text-decoration: none;
      box-shadow: 0 2px 8px rgba(99,102,241,0.10);
      transition: background 0.2s, box-shadow 0.2s;
      margin-top: auto;
    }
    .btn:hover {
      background: linear-gradient(90deg, #818cf8 0%, #6366f1 100%);
      box-shadow: 0 4px 16px rgba(99,102,241,0.18);
    }
    @media (max-width: 700px) {
      .main-content { 
        padding: 0 4vw;
        margin-left: 0; /* Add this line for mobile */
      }
      .profile-card { flex-direction: column; align-items: flex-start; gap: 18px; }
      .profile-right { text-align: left; }
      .dashboard-widgets { grid-template-columns: 1fr; gap: 18px; }
    }
  </style>
</head>
<body class="dashboard-page">

  <?php include 'includes/sidebar.php'; ?>

  <main class="main-content">
    <header class="topbar">
      <h2>Welcome, <?= htmlspecialchars($student_name) ?></h2>
      <input type="search" placeholder="Search..." class="search-bar"/>
    </header>

    <section class="profile-card">
      <div class="profile-left">
        <img src="../assets/avatar.png" alt="Student Avatar" class="avatar">
        <div>
          <h3><?= htmlspecialchars($student_name) ?></h3>
          <p>Department: <?= $_SESSION['student_department'] ?? 'Your Dept' ?></p>
        </div>
      </div>
      <div class="profile-right">
        <p><strong>Email:</strong> <?= $_SESSION['student_email'] ?? 'you@example.com' ?></p>
        <p><strong>Matric No:</strong> <?= $_SESSION['student_matric'] ?? 'MAT123456' ?></p>
      </div>
    </section>

    <section class="dashboard-widgets">
      <div class="card">
        <h4><i class="fa-solid fa-book"></i> View Transcript</h4>
        <p>Access your full academic transcript.</p>
        <a href="view_transcript.php" class="btn">Open</a>
      </div>
      <div class="card">
        <h4><i class="fa-solid fa-chart-line"></i> GPA Summary</h4>
        <p>Review your CGPA and semester performance.</p>
        <a href="gpa_summary.php" class="btn">Check</a>
      </div>
    </section>

  </main>

</body>
</html>
