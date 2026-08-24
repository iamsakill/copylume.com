<?php
ob_start();

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/copylume-auth.php';

$authMode = 'signup';

include __DIR__ . '/includes/copylume-auth-page.php';

ob_end_flush();
