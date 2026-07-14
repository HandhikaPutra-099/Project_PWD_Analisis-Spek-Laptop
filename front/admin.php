<?php
include '../config/koneksi.php';
include '../config/session.php';

$user_login = $_SESSION['username'];


$query_riwayat = mysqli_query($koneksi, "SELECT COUNT(id) as total FROM laptop");

$data_riwayat = mysqli_fetch_assoc($query_riwayat);
$jumlah_riwayat = $data_riwayat['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../front/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
</head>
<body>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <div class="navbar-expand-lg navbar navbar-dark fixed-top">
        <div class="container archivo-black-regular">
            <a class="navbar-brand">
                Speclitic
            </a>
            <div class="navbar-collapse collapse ">
                <ul class="navbar-nav ms-auto flex-baris">
                    <li class="nav-item">
                        <a class="nav-link active" href="#hero">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="../front/history.php">History</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="../back/login.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <section id="hero" class="mt-5 pt-5">
    <div class="container d-flex justify-content-center">
        <div class="bg-dark border border-4 border-info rounded-5 p-5 d-flex align-items-center justify-content-between w-75 shadow-lg">
            <div class="text-center flex-grow-1">
                <p class="text-info fw-bold mb-1" style="letter-spacing: 4px;">WELCOME BACK</p>
                <h1 class="display-3 text-white fw-bolder"><?php echo $user_login; ?>!</h1>
            </div>
            <div class="vr bg-info mx-5" style="width: 100px; height: 120px; opacity: 0.8;"></div>
            <div class="text-center flex-grow-1">
                <p class="text-info fw-bold mb-1" style="letter-spacing: 4px;">TOTAL ANALYSIS</p>
                <h1 class="display-3 text-white fw-bolder">
                    <?php echo $jumlah_riwayat; ?> 
                    <small class="fs-4 text-secondary">Devices</small>
                </h1>
            </div>

        </div>
    </div>
</section>
</body>
</html>