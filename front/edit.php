<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/koneksi.php';

$errorMessage = '';
$data_edit = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    require_valid_csrf();

    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
    $nama_laptop = trim((string) ($_POST['nama_laptop'] ?? ''));
    $skor = filter_var($_POST['skor_total'] ?? null, FILTER_VALIDATE_INT);
    $kategori = (string) ($_POST['kategori'] ?? '');
    $allowedCategories = ['Low-End', 'Mid-Range', 'High-End'];

    if ($id === false || $id < 1 || $nama_laptop === '' || strlen($nama_laptop) > 255
        || $skor === false || $skor < 0 || $skor > 19 || !in_array($kategori, $allowedCategories, true)) {
        $errorMessage = 'Data tidak valid. Periksa kembali nama laptop, skor, dan kategori.';
    } else {
        $update = $koneksi->prepare('UPDATE laptop SET nama_laptop = ?, skor_total = ?, kategori = ? WHERE id = ?');
        $update->bind_param('sisi', $nama_laptop, $skor, $kategori, $id);
        $update->execute();
        $update->close();
        header('Location: history.php?pesan=updated');
        exit;
    }
}

$id_target = filter_var($_GET['edit_id'] ?? ($_POST['id'] ?? null), FILTER_VALIDATE_INT);
if ($id_target !== false && $id_target !== null && $id_target > 0) {
    $select = $koneksi->prepare('SELECT id, nama_laptop, skor_total, kategori FROM laptop WHERE id = ? LIMIT 1');
    $select->bind_param('i', $id_target);
    $select->execute();
    $data_edit = $select->get_result()->fetch_assoc();
    $select->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data - Speclitic</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&display=swap" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark fixed-top">
        <div class="container archivo-black-regular">
            <a class="navbar-brand" href="admin.php">Speclitic</a>
            <a class="nav-link text-white" href="history.php">Back to History</a>
        </div>
    </nav>
    <div class="container pt-5 mt-5">
        <?php if ($errorMessage !== ''): ?>
            <div class="alert alert-danger" role="alert"><?= h($errorMessage) ?></div>
        <?php endif; ?>
        <?php if ($data_edit): ?>
            <div class="d-flex justify-content-center mb-5">
                <div class="card card-edit shadow-lg">
                    <div class="card-header border-bottom border-info p-3 text-center">
                        <h4 class="text-cyan mb-0">EDIT DATA #<?= (int) $data_edit['id'] ?></h4>
                    </div>
                    <div class="card-body p-4">
                        <form action="edit.php?edit_id=<?= (int) $data_edit['id'] ?>" method="POST">
                            <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                            <input type="hidden" name="id" value="<?= (int) $data_edit['id'] ?>">
                            <div class="mb-3">
                                <label for="nama_laptop" class="form-label text-info small fw-bold">LAPTOP SPECIFICATION</label>
                                <input id="nama_laptop" type="text" name="nama_laptop" maxlength="255" class="form-control bg-dark text-white border-secondary"
                                    value="<?= h($data_edit['nama_laptop']) ?>" required>
                            </div>
                            <div class="row">
                                <div class="col-6 mb-3">
                                    <label for="skor_total" class="form-label text-info small fw-bold">TOTAL SCORE</label>
                                    <input id="skor_total" type="number" name="skor_total" min="0" max="19" class="form-control bg-dark text-white border-secondary"
                                        value="<?= (int) $data_edit['skor_total'] ?>" required>
                                </div>
                                <div class="col-6 mb-3">
                                    <label for="kategori" class="form-label text-info small fw-bold">CATEGORY</label>
                                    <select id="kategori" name="kategori" class="form-select bg-dark text-white border-secondary" required>
                                        <?php foreach (['Low-End', 'Mid-Range', 'High-End'] as $option): ?>
                                            <option value="<?= h($option) ?>" <?= $data_edit['kategori'] === $option ? 'selected' : '' ?>><?= h($option) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="d-grid gap-2 mt-3">
                                <button type="submit" name="update" value="1" class="btn btn-info fw-bold">Save Changes</button>
                                <a href="history.php" class="btn btn-outline-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-warning text-center">Data tidak ditemukan. <a href="history.php">Kembali ke riwayat</a>.</div>
        <?php endif; ?>
    </div>
</body>
</html>
