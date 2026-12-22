<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/koneksi.php';

$user_login = (string) $_SESSION['username'];
$result = $koneksi->query('SELECT COUNT(id) AS total FROM laptop');
$data_riwayat = $result->fetch_assoc();
$jumlah_riwayat = (int) ($data_riwayat['total'] ?? 0);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Speclitic</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>
<body>
    <nav class="navbar-expand-lg navbar navbar-dark fixed-top">
        <div class="container archivo-black-regular">
            <a class="navbar-brand" href="admin.php">Speclitic</a>
            <div class="navbar-collapse collapse">
                <ul class="navbar-nav ms-auto flex-baris">
                    <li class="nav-item"><a class="nav-link active" href="admin.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="history.php">History</a></li>
                    <li class="nav-item"><a class="nav-link" href="form.php">Analyse</a></li>
                    <li class="nav-item">
                        <form action="../back/logout.php" method="POST" class="m-0">
                            <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                            <button type="submit" class="nav-link active border-0 bg-transparent">Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section id="hero" class="mt-5 pt-5">
        <div class="container d-flex justify-content-center">
            <div class="bg-dark border border-4 border-info rounded-5 p-5 d-flex align-items-center justify-content-between w-75 shadow-lg">
                <div class="text-center flex-grow-1">
                    <p class="text-info fw-bold mb-1" style="letter-spacing: 4px;">WELCOME BACK</p>
                    <h1 class="display-3 text-white fw-bolder"><?= h($user_login) ?>!</h1>
                </div>
                <div class="vr bg-info mx-5" style="width: 100px; height: 120px; opacity: 0.8;"></div>
                <div class="text-center flex-grow-1">
                    <p class="text-info fw-bold mb-1" style="letter-spacing: 4px;">TOTAL ANALYSIS</p>
                    <h1 class="display-3 text-white fw-bolder"><?= $jumlah_riwayat ?>
                        <small class="fs-4 text-secondary">Devices</small>
                    </h1>
                </div>
            </div>
        </div>
    </section>
</body>
</html>
