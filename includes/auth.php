<?php
require_once __DIR__ . '/db.php';

function sessionStart(): void {
    if (session_status() === PHP_SESSION_NONE) session_start();
}

function login(string $username, string $password): bool {
    $db   = getDB();
    $stmt = $db->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        sessionStart();
        $_SESSION['user'] = $user;
        return true;
    }
    return false;
}

function logout(): void {
    sessionStart();
    session_destroy();
    header('Location: index.php');
    exit;
}

function currentUser(): ?array {
    sessionStart();
    return $_SESSION['user'] ?? null;
}

function requireLogin(): array {
    $user = currentUser();
    if (!$user) { header('Location: index.php'); exit; }
    return $user;
}

function requireAdmin(): array {
    $user = requireLogin();
    if ($user['role'] !== 'admin') { header('Location: accueil.php'); exit; }
    return $user;
}

function isAdmin(): bool {
    $u = currentUser();
    return $u && $u['role'] === 'admin';
}

function formatDuree(?int $min): string {
    if ($min === null) return '—';
    if ($min < 60)     return $min . ' min';
    $h = intdiv($min, 60); $m = $min % 60;
    return $h . 'h' . ($m ? str_pad($m,2,'0',STR_PAD_LEFT) : '00');
}
