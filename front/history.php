<?php
include '../config/session.php';
include '../config/koneksi.php';

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM laptop WHERE id='$id'");
    header("Location: history.php");
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $laptop = $_POST['nama_laptop'];
    $skor = $_POST['skor_total'];
    $kategori = $_POST['kategori'];

    mysqli_query($koneksi, "UPDATE laptop SET 
        nama_laptop='$laptop', 
        skor_total='$skor', 
        kategori='$kategori' 
        WHERE id='$id'");
    header("Location: history.php");
}

$data_edit = null;
if (isset($_GET['edit'])) {
    $id_edit = $_GET['edit'];
    $result = mysqli_query($koneksi, "SELECT * FROM laptop WHERE id='$id_edit'");
    $data_edit = mysqli_fetch_array($result);
}

$query_tampil = mysqli_query($koneksi, "SELECT * FROM laptop");
$jumlah_data = mysqli_num_rows($query_tampil);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>History</title>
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
            <a class="navbar-brand" href="index.php">
                Speclitic
            </a>
            <div class="navbar-collapse collapse ">
                <ul class="navbar-nav ms-auto flex-baris">
                    <li class="nav-item">
                        <a class="nav-link active" href="../front/admin.php">Home</a>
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


<div class="container mt-5">
    <?php if ($jumlah_data > 0): ?>
    <h2 class="text-center mb-4 archivo-black-regular text-white">MANAGE <span class="text-white">ANALYSIS HISTORY</span></h2>
    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle shadow">
            <thead class="table-secondary text-dark">
                <tr>
                    <th class="ps-4">No</th>
                    <th>Specification</th>
                    <th>Score</th>
                    <th>Category</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $query = mysqli_query($koneksi, "SELECT * FROM laptop ORDER BY created_at DESC");
                while ($d = mysqli_fetch_array($query)) {
                ?>
                <tr>
                    <td class="ps-4 fw-bold text-cyan"><?php echo $no++; ?></td>
                    <td><?php echo $d['nama_laptop']; ?></td>
                    <td><span class="badge bg-info text-dark"><?php echo $d['skor_total']; ?></span></td>
                    <td><?php echo $d['kategori']; ?></td>
                    <td class="text-center">
                        <a href="edit.php?edit_id=<?php echo $d['id']; ?>" class="btn btn-sm btn-outline-info">Edit</a>
                        <a href="history.php?hapus=<?php echo $d['id']; ?>" 
                            class="btn btn-sm btn-outline-danger" 
                            onclick="return confirm('Yakin mau hapus data ini?')">Delete</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
       <div class="card bg-primary border-secondary text-center p-5">
            <div class="card-body">
                <h4 class="card-title text-white">No analysis history found.</h4>
            </div>
        </div>
        <?php endif; ?>
</div>
</body>
</html>