<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/copylume-auth.php';

$redirect = copylume_auth_safe_path(
  (string)($_GET['redirect'] ?? '/'),
  '/'
);

copylume_auth_logout($redirect);
