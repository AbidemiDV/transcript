<?php
// includes/admin_auth.php

/**
 * Verify admin credentials against the `admins` table.
 *
 * @param PDO    $pdo
 * @param string $username
 * @param string $password
 * @return array|null Returns admin row (id, name, username) or null on failure.
 */
function verify_admin(PDO $pdo, string $username, string $password): ?array {
    $sql = 'SELECT id, username, name, password_hash
            FROM admins
            WHERE username = :username
            LIMIT 1';
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['username' => $username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password_hash'])) {
        return [
            'id'       => $admin['id'],
            'username' => $admin['username'],
            'name'     => $admin['name'],
        ];
    }
    return null;
}

/**
 * Enforce that an admin is logged in.
 * If not, redirect to admin-login.php.
 */
function require_admin_login(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (empty($_SESSION['admin_id'])) {
        header('Location: /admin-login.php');
        exit;
    }
}

/**
 * Log the admin in by setting session variables.
 *
 * @param array $adminRow  ['id'=>..., 'username'=>..., 'name'=>...]
 */
function log_admin_in(array $adminRow): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION['admin_id']   = $adminRow['id'];
    $_SESSION['admin_user'] = $adminRow['username'];
    $_SESSION['admin_name'] = $adminRow['name'];
}

/**
 * Log the admin out (destroy session).
 */
function log_admin_out(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        setcookie(session_name(), '', time() - 42000);
    }
    session_destroy();
}
