<?php
require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/../config/koneksi.php';

app_start_session();

if (!empty($_SESSION['username']) && ($_SESSION['status'] ?? '') === 'login') {
    header('Location: ../front/admin.php');
    exit;
}

$errorMessage = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
        $errorMessage = 'Sesi formulir tidak valid. Muat ulang halaman dan coba lagi.';
    } else {
        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if ($username === '' || $password === '' || strlen($username) > 100 || strlen($password) > 4096) {
            $errorMessage = 'Username atau password salah.';
        } else {
            $stmt = $koneksi->prepare('SELECT username, password FROM users WHERE username = ? LIMIT 1');
            $stmt->bind_param('s', $username);
            $stmt->execute();
            $user = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            $authenticated = false;
            $legacyPassword = false;

            if ($user && is_string($user['password'])) {
                $storedPassword = $user['password'];
                $authenticated = password_verify($password, $storedPassword);

                // Support older installations that stored plain-text passwords.
                // On successful legacy login, upgrade the value to a password hash.
                if (!$authenticated && hash_equals($storedPassword, $password)) {
                    $authenticated = true;
                    $legacyPassword = true;
                }
            }

            if ($authenticated) {
                if ($legacyPassword) {
                    try {
                        $newHash = password_hash($password, PASSWORD_DEFAULT);
                        $upgrade = $koneksi->prepare('UPDATE users SET password = ? WHERE username = ?');
                        $upgrade->bind_param('ss', $newHash, $username);
                        $upgrade->execute();
                        $upgrade->close();
                    } catch (Throwable $error) {
                        // Authentication can continue, but the schema should allow VARCHAR(255).
                        error_log('Speclitic password hash upgrade failed: ' . $error->getMessage());
                    }
                }

                session_regenerate_id(true);
                $_SESSION['username'] = $user['username'];
                $_SESSION['status'] = 'login';
                $_SESSION['last_activity'] = time();
                unset($_SESSION['csrf_token']);

                header('Location: ../front/admin.php');
                exit;
            }

            $errorMessage = 'Username atau password salah.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Speclitic</title>
    <link rel="stylesheet" href="../front/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&display=swap" rel="stylesheet">
</head>
<body>
    <div class="register-container">
        <div class="register-card archivo-black-regular">
            <center><strong style="color: white;">Login Admin Speclitic</strong></center>
            <?php if ($errorMessage !== ''): ?>
                <div class="alert alert-danger mt-3" role="alert"><?= h($errorMessage) ?></div>
            <?php elseif (($_GET['pesan'] ?? '') === 'sesi'): ?>
                <div class="alert alert-warning mt-3" role="alert">Sesi kamu berakhir. Silakan login kembali.</div>
            <?php endif; ?>
            <form action="" method="POST" autocomplete="on">
                <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                <div class="mb-3 mt-2">
                    <label for="username" class="form-label fw-semibold" style="color: white;">Username</label>
                    <input id="username" type="text" name="username" placeholder="Username" class="form-control"
                        maxlength="100" autocomplete="username" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold" style="color: white;">Password</label>
                    <input id="password" type="password" name="password" placeholder="Password" class="form-control"
                        autocomplete="current-password" required>
                </div>
                <button type="submit" class="btn btn-register mb-4">Login</button>
            </form>
        </div>
    </div>
</body>
</html>
