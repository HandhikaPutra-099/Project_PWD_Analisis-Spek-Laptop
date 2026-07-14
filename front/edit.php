<?php
include '../config/koneksi.php';
include '../config/session.php';


if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama_laptop = $_POST['nama_laptop'];
    $skor = $_POST['skor_total'];
    $kategori = $_POST['kategori'];


$query_update = "UPDATE laptop SET 
                    nama_laptop = '$nama_laptop', 
                    skor_total = '$skor', 
                    kategori = '$kategori' 
                    WHERE id = '$id'";
    
    mysqli_query($koneksi, $query_update);
    header("Location: edit.php"); 
    exit();
}


if (isset($_GET['hapus'])) {
    $id_hapus = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM laptop WHERE id = '$id_hapus'");
    header("Location: edit.php");
    exit();
}

$data_edit = null;
if (isset($_GET['edit_id'])) {
    $id_target = $_GET['edit_id'];
    $result = mysqli_query($koneksi, "SELECT * FROM laptop WHERE id = '$id_target'");
    $data_edit = mysqli_fetch_assoc($result);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
    <div class="container">
        <?php if ($data_edit): ?>
        <div class="d-flex justify-content-center mb-5">
        <div class="card card-edit shadow-lg">
            <div class="card-header border-bottom border-info p-3 text-center">
                <h4 class="text-cyan mb-0">EDIT DATA #<?php echo $data_edit['id']; ?></h4>
            </div>
            <div class="card-body p-4">
                <form action="edit.php" method="POST">
                    <input type="hidden" name="id" value="<?php echo $data_edit['id']; ?>">
                    
                    <div class="mb-3">
                        <label class="form-label text-info small fw-bold">LAPTOP SPECIFICATION</label>
                        <input type="text" name="nama_laptop" class="form-control bg-dark text-white border-secondary" 
                               value="<?php echo $data_edit['nama_laptop']; ?>" required>
                    </div>

                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label text-info small fw-bold">TOTAL SCORE</label>
                            <input type="number" name="skor_total" class="form-control bg-dark text-white border-secondary" 
                                   value="<?php echo $data_edit['skor_total']; ?>" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label text-info small fw-bold">CATEGORY</label>
                            <select name="kategori" class="form-select bg-dark text-white border-secondary">
                                <option value="Entry-Level" <?php echo ($data_edit['kategori'] == 'Entry-Level') ? 'selected' : ''; ?>>Entry-Level</option>
                                <option value="Mid-Range" <?php echo ($data_edit['kategori'] == 'Mid-Range') ? 'selected' : ''; ?>>Mid-Range</option>
                                <option value="High-End" <?php echo ($data_edit['kategori'] == 'High-End') ? 'selected' : ''; ?>>High-End</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-grid gap-2 mt-3">
                        <a href="history.php" class="btn btn-info fw-bold">Save Changes</a>
                        <a href="history.php" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>
</body>
</html>