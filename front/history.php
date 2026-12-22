<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    require_valid_csrf();
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
    if ($id !== false && $id > 0) {
        $delete = $koneksi->prepare('DELETE FROM laptop WHERE id = ?');
        $delete->bind_param('i', $id);
        $delete->execute();
        $delete->close();
    }
    header('Location: history.php');
    exit;
}

$query = $koneksi->query('SELECT id, nama_laptop, skor_total, kategori FROM laptop ORDER BY created_at DESC, id DESC');
$jumlah_data = $query->num_rows;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>History - Speclitic</title>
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
                    <li class="nav-item"><a class="nav-link" href="admin.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link active" href="history.php">History</a></li>
                    <li class="nav-item"><a class="nav-link" href="form.php">Analyse</a></li>
                    <li class="nav-item">
                        <form action="../back/logout.php" method="POST" class="m-0">
                            <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                            <button type="submit" class="nav-link border-0 bg-transparent">Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5 pt-5">
        <h2 class="text-center mb-4 archivo-black-regular text-white">MANAGE <span class="text-white">ANALYSIS HISTORY</span></h2>
        <?php if ($jumlah_data > 0): ?>
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle shadow">
                    <thead class="table-secondary text-dark">
                        <tr><th class="ps-4">No</th><th>Specification</th><th>Score</th><th>Category</th><th class="text-center">Action</th></tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while ($d = $query->fetch_assoc()): ?>
                            <tr>
                                <td class="ps-4 fw-bold text-cyan"><?= $no++ ?></td>
                                <td><?= h($d['nama_laptop']) ?></td>
                                <td><span class="badge bg-info text-dark"><?= (int) $d['skor_total'] ?></span></td>
                                <td><?= h($d['kategori']) ?></td>
                                <td class="text-center">
                                    <a href="edit.php?edit_id=<?= (int) $d['id'] ?>" class="btn btn-sm btn-outline-info">Edit</a>
                                    <form action="history.php" method="POST" class="d-inline" onsubmit="return confirm('Yakin mau hapus data ini?')">
                                        <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                                        <input type="hidden" name="id" value="<?= (int) $d['id'] ?>">
                                        <button type="submit" name="delete" value="1" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="card bg-primary border-secondary text-center p-5">
                <div class="card-body"><h4 class="card-title text-white">No analysis history found.</h4></div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
