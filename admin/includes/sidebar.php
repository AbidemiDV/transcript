<!-- admin/includes/sidebar.php -->
<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside class="sidebar" style="background: #6366f1; color: #fff; min-height: 100vh; width: 220px; display: flex; flex-direction: column; align-items: center; padding: 32px 0; box-shadow: 2px 0 16px rgba(99,102,241,0.07); position: fixed; left: 0; top: 0;">
  <div class="brand" style="display: flex; flex-direction: column; align-items: center; margin-bottom: 48px;">
    <img src="/transcript-system/assets/crescent_logo.png" alt="Logo" class="logo-small" style="width: 60px; height: 60px; border-radius: 12px; margin-bottom: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); background: #fff;">
    <h2 style="font-size: 1.3rem; font-weight: 700; letter-spacing: 1px; color: #fff; margin: 0;">CrescentAdmin</h2>
  </div>
  <nav style="width: 100%;">
    <a href="/transcript-system/admin/dashboard.php" class="<?= $current_page === 'dashboard.php' ? 'active' : '' ?>" style="display: flex; align-items: center; gap: 12px; padding: 12px 32px; color: #fff; text-decoration: none; font-weight: 500; font-size: 1.08rem; border-left: 4px solid transparent; transition: background 0.18s, border-color 0.18s;">
      <i class="fas fa-home"></i> Dashboard
    </a>
    <a href="/transcript-system/admin/register-student.php" class="<?= $current_page === 'register-student.php' ? 'active' : '' ?>" style="display: flex; align-items: center; gap: 12px; padding: 12px 32px; color: #fff; text-decoration: none; font-weight: 500; font-size: 1.08rem; border-left: 4px solid transparent; transition: background 0.18s, border-color 0.18s;">
      <i class="fas fa-user-plus"></i> Register Student
    </a>
    <a href="/transcript-system/admin/manage-courses.php" class="<?= $current_page === 'manage-courses.php' ? 'active' : '' ?>" style="display: flex; align-items: center; gap: 12px; padding: 12px 32px; color: #fff; text-decoration: none; font-weight: 500; font-size: 1.08rem; border-left: 4px solid transparent; transition: background 0.18s, border-color 0.18s;">
      <i class="fas fa-book"></i> Manage Courses
    </a>
    <a href="/transcript-system/admin/enter-results.php" class="<?= $current_page === 'enter-results.php' ? 'active' : '' ?>" style="display: flex; align-items: center; gap: 12px; padding: 12px 32px; color: #fff; text-decoration: none; font-weight: 500; font-size: 1.08rem; border-left: 4px solid transparent; transition: background 0.18s, border-color 0.18s;">
      <i class="fas fa-pen-to-square"></i> Enter Results
    </a>
    <a href="/transcript-system/admin/view-transcripts.php" class="<?= $current_page === 'view-transcripts.php' ? 'active' : '' ?>" style="display: flex; align-items: center; gap: 12px; padding: 12px 32px; color: #fff; text-decoration: none; font-weight: 500; font-size: 1.08rem; border-left: 4px solid transparent; transition: background 0.18s, border-color 0.18s;">
      <i class="fas fa-file-lines"></i> View Transcripts
    </a>
    <a href="/transcript-system/logout.php" style="display: flex; align-items: center; gap: 12px; padding: 12px 32px; color: #fca5a5; text-decoration: none; font-weight: 500; font-size: 1.08rem; border-left: 4px solid transparent; transition: background 0.18s, border-color 0.18s; margin-top: 32px;">
      <i class="fas fa-sign-out-alt"></i> Logout
    </a>
  </nav>
  <style>
    .sidebar nav a {
      margin-bottom: 6px;
      border-radius: 0 18px 18px 0;
    }
    .sidebar nav a:hover, .sidebar nav a.active {
      background: rgba(255,255,255,0.10);
      border-left: 4px solid #fff;
      color: #fff;
    }
    .sidebar nav a:last-child {
      color: #fca5a5 !important;
    }
    @media (max-width: 700px) {
      .sidebar {
        position: static;
        width: 100vw;
        flex-direction: row;
        height: auto;
        min-height: unset;
        padding: 10px 0;
        box-shadow: none;
      }
      .sidebar .brand {
        margin-bottom: 0;
        margin-right: 18px;
      }
      .sidebar nav {
        display: flex;
        flex-direction: row;
        width: auto;
      }
      .sidebar nav a {
        padding: 10px 14px;
        font-size: 1rem;
        border-left: none;
        border-bottom: 3px solid transparent;
        border-radius: 10px 10px 0 0;
        margin-bottom: 0;
      }
      .sidebar nav a:hover, .sidebar nav a.active {
        background: rgba(255,255,255,0.10);
        border-bottom: 3px solid #fff;
        border-left: none;
      }
    }
  </style>
</aside>
