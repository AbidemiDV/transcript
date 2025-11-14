<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/admin_auth.php';
require_admin_login();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard – Crescent University</title>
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
    .dashboard-cards {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 28px;
      margin-top: 38px;
    }
    .card {
      background: #f8fafc;
      border-radius: 16px;
      box-shadow: 0 2px 12px rgba(99,102,241,0.06);
      padding: 38px 24px 32px 24px;
      display: flex;
      flex-direction: column;
      align-items: flex-start;
      transition: box-shadow 0.2s, transform 0.2s;
      border: 1.5px solid #e0e7ff;
      min-height: 170px;
      position: relative;
      overflow: hidden;
    }
    .card:hover {
      box-shadow: 0 8px 32px rgba(99,102,241,0.13);
      transform: translateY(-4px) scale(1.02);
      border-color: #6366f1;
    }
    .card .card-icon {
      font-size: 2.4rem;
      color: #6366f1;
      margin-bottom: 18px;
      background: #e0e7ff;
      border-radius: 50%;
      padding: 18px;
      box-shadow: 0 2px 8px rgba(99,102,241,0.08);
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .card h2 {
      margin: 0 0 10px 0;
      font-size: 1.25rem;
      font-weight: 600;
      color: #3730a3;
    }
    .card p {
      margin: 0 0 18px 0;
      color: #4b5563;
      font-size: 1rem;
    }
    .btn-outline {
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
    .btn-outline:hover {
      background: linear-gradient(90deg, #818cf8 0%, #6366f1 100%);
      box-shadow: 0 4px 16px rgba(99,102,241,0.18);
      color: #fff;
    }
    @media (max-width: 700px) {
      .main-content { 
        padding: 0 4vw;
        margin-left: 0; /* Add this line for mobile */
      }
      .dashboard-cards { grid-template-columns: 1fr; gap: 18px; }
    }
  </style>
</head>
<body class="dashboard-page">

  <?php include __DIR__ . '/includes/sidebar.php'; ?>
  <main class="main-content">
    <?php include __DIR__ . '/includes/topbar.php'; ?>

    <!-- <header class="topbar">
      <h2>Welcome, Admin</h2>
      <span></span>
    </header> -->

    <section class="dashboard-cards">
      <div class="card">
        <div class="card-icon"><i class="fa-solid fa-user-plus"></i></div>
        <h2>Register Student</h2>
        <p>Add new student records.</p>
        <a href="register-student.php" class="btn-outline">Go</a>
      </div>

      <div class="card">
        <div class="card-icon"><i class="fa-solid fa-book"></i></div>
        <h2>Manage Courses</h2>
        <p>Add or update course details.</p>
        <a href="manage-courses.php" class="btn-outline">Go</a>
      </div>

      <div class="card">
        <div class="card-icon"><i class="fa-solid fa-pen-to-square"></i></div>
        <h2>Enter Results</h2>
        <p>Record student academic results.</p>
        <a href="enter-results.php" class="btn-outline">Go</a>
      </div>

      <div class="card">
        <div class="card-icon"><i class="fa-solid fa-file-lines"></i></div>
        <h2>View Transcripts</h2>
        <p>Generate official transcripts.</p>
        <a href="view-transcripts.php" class="btn-outline">Go</a>
      </div>
    </section>
  </main>

</body>
</html>
