<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/session.php';

function find_user_by_email(string $email): ?array {
    $pdo = get_pdo();
    $stmt = $pdo->prepare('SELECT user_id, name, email, password, role FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function verify_password(string $password, string $hash): bool {
    // Support both password_hash() and legacy md5 for development convenience
    if (password_get_info($hash)['algo'] !== 0) {
        return password_verify($password, $hash);
    }
    return hash_equals($hash, md5($password));
}

function login(string $email, string $password): bool {
    $user = find_user_by_email($email);
    if (!$user) {
        return false;
    }
    if (!verify_password($password, $user['password'])) {
        return false;
    }
    $_SESSION['user'] = [
        'user_id' => (int)$user['user_id'],
        'name' => $user['name'],
        'email' => $user['email'],
        'role' => $user['role'],
    ];
    return true;
}

function logout(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}

?>


