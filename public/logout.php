<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/auth.php';

logout();
header('Location: /bug_tracker/public/login.php');
exit;


