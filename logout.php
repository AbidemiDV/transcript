<?php
require_once __DIR__ . '/includes/admin_auth.php';
log_admin_out();
header('Location: admin-login.php');
exit;
