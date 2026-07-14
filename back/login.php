<?php
session_start(); 
include "../config/koneksi.php";

if (isset($_POST['username']) && isset($_POST['password'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    
    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
    
    if (mysqli_num_rows($query) === 1) {
        $data = mysqli_fetch_assoc($query);

    
        if ($password === $data['password']) {
            
        
            $_SESSION['username'] = $data['username'];
            $_SESSION['status']   = "login";

            header("location: ../front/admin.php");
            exit;
        } else {
            
            header("location:login.php?pesan=gagal");
        }
    } 
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <link rel="stylesheet" href="../front/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&display=swap" rel="stylesheet">
</head>
<body>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <div class="register-container">
        <div class="register-card archivo-black-regular">
            <center>
                <strong style="color: white;"> Login Admin Speclitic </strong>
            </center>
            <form action="" method="POST">
                <div class="mb-3 mt-2">
                    <label class="form-label fw-semibold" style="color: white;">Username</label>
                    <div class="input-group">
                        <input type="text" name="username" placeholder="Username" class="form-control" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold" style="color: white;">Password</label>
                    <div class="input-group">
                        <input type="password" name="password" placeholder="Password" class="form-control" required>
                    </div>
                </div>
                 <button type="submit" class="btn btn-register mb-4"> Login </button>
            </form>
        </div>
    </div>
</body>
</html>