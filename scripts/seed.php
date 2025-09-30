<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/db.php';

$pdo = get_pdo();

// Ensure an admin user with known credentials exists
$adminEmail = 'admin@example.com';
$adminPassword = 'admin123';

$pdo->exec("INSERT INTO users (name, email, password, role)
            VALUES ('Admin User', '{$adminEmail}', '', 'Admin')
            ON DUPLICATE KEY UPDATE name=VALUES(name)");

$stmt = $pdo->prepare('UPDATE users SET password=? WHERE email=?');
$stmt->execute([password_hash($adminPassword, PASSWORD_BCRYPT), $adminEmail]);

// Seed example project if none exists
$count = (int)$pdo->query('SELECT COUNT(*) FROM projects')->fetchColumn();
if ($count === 0) {
    $stmt = $pdo->prepare('INSERT INTO projects (project_name, description) VALUES (?, ?)');
    $stmt->execute(['Website Redesign', 'Revamp corporate website UI/UX']);
}

echo "Seed completed. Admin login: {$adminEmail} / {$adminPassword}\n";


