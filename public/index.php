<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/session.php';
if (current_user()) {
    header('Location: /bug_tracker/public/dashboard.php');
} else {
    header('Location: /bug_tracker/public/login.php');
}
exit;


