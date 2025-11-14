<?php
/**
 * Enforce that a student is logged in.
 * If not, redirect to the login page.
 */
function require_student_login(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (empty($_SESSION['student_id'])) {
        header('Location: ../index.php');
        exit;
    }
}

/**
 * Log the student out (destroy session).
 */
function log_student_out(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        setcookie(session_name(), '', time() - 42000);
    }
    session_destroy();
}
