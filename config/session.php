<?php
require_once __DIR__ . '/helpers.php';

app_start_session();

// End idle sessions after 30 minutes.
$idleLimit = 1800;
if (isset($_SESSION['last_activity']) && (time() - (int) $_SESSION['last_activity']) > $idleLimit) {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $params['path'],
            'domain' => $params['domain'],
            'secure' => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' => $params['samesite'] ?? 'Lax',
        ]);
    }
    session_destroy();
    header('Location: ../back/login.php?pesan=sesi');
    exit;
}

if (empty($_SESSION['username']) || ($_SESSION['status'] ?? '') !== 'login') {
    header('Location: ../back/login.php');
    exit;
}

$_SESSION['last_activity'] = time();
