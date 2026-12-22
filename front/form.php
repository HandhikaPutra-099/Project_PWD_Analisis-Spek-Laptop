<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/koneksi.php';

$processors = $koneksi->query('SELECT id, nama_lengkap, skor FROM processor ORDER BY skor ASC, nama_lengkap ASC');
$gpus = $koneksi->query('SELECT id, nama, skor FROM gpu ORDER BY skor ASC, nama ASC');
$rams = $koneksi->query('SELECT id, kapasitas, skor FROM ram ORDER BY skor ASC');
$storages = $koneksi->query('SELECT id, jenis, kapasitas, skor FROM storage ORDER BY skor ASC, kapasitas ASC');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analyse - Speclitic</title>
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
            <a class="navbar-brand" href="index.php">Speclitic</a>
            <div class="navbar-collapse collapse">
                <ul class="navbar-nav ms-auto flex-baris">
                    <li class="nav-item"><a class="nav-link" href="index.php#hero">Home</a></li>
                    <li class="nav-item"><a class="nav-link active" href="form.php">Analyse</a></li>
                    <li class="nav-item"><a class="nav-link" href="history.php">History</a></li>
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

    <section class="form-section">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="text-center mb-5">
                        <h1 class="archivo-black-regular" style="color: var(--purple-light); font-size: 2.5rem;">Input Laptop Specifications</h1>
                        <p class="montserrat text-white">Choose components from the database for accurate analysis</p>
                    </div>
                    <form action="hasil.php" method="POST" class="spec-card">
                        <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                        <h4 class="spec-title">🔲 Processor</h4>
                        <div class="mb-3">
                            <label class="form-label" for="processor_id">Choose Processor</label>
                            <select id="processor_id" class="form-select" name="processor_id" required>
                                <option value="">-- Choose Processor --</option>
                                <?php while ($proc = $processors->fetch_assoc()): ?>
                                    <option value="<?= (int) $proc['id'] ?>"><?= h($proc['nama_lengkap']) ?> (Skor: <?= (int) $proc['skor'] ?>)</option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <h4 class="spec-title mt-4">🎨 Graphics (GPU)</h4>
                        <div class="mb-3">
                            <label class="form-label" for="gpu_id">Choose GPU</label>
                            <select id="gpu_id" class="form-select" name="gpu_id" required>
                                <option value="">-- Choose GPU --</option>
                                <?php while ($gpu = $gpus->fetch_assoc()): ?>
                                    <option value="<?= (int) $gpu['id'] ?>"><?= h($gpu['nama']) ?> (Skor: <?= (int) $gpu['skor'] ?>)</option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <h4 class="spec-title mt-4">💾 RAM</h4>
                        <div class="mb-3">
                            <label class="form-label" for="ram_id">Choose RAM Capacity</label>
                            <select id="ram_id" class="form-select" name="ram_id" required>
                                <option value="">-- Choose RAM --</option>
                                <?php while ($ram = $rams->fetch_assoc()): ?>
                                    <option value="<?= (int) $ram['id'] ?>"><?= (int) $ram['kapasitas'] ?> GB (Skor: <?= (int) $ram['skor'] ?>)</option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <h4 class="spec-title mt-4">💿 Storage</h4>
                        <div class="mb-4">
                            <label class="form-label" for="storage_id">Choose Storage</label>
                            <select id="storage_id" class="form-select" name="storage_id" required>
                                <option value="">-- Choose Storage --</option>
                                <?php while ($storage = $storages->fetch_assoc()):
                                    $jenis = strtoupper((string) $storage['jenis']);
                                    $kapasitas = (int) $storage['kapasitas'];
                                    $kap = $kapasitas >= 1024 ? ($kapasitas / 1024) . ' TB' : $kapasitas . ' GB';
                                ?>
                                    <option value="<?= (int) $storage['id'] ?>"><?= h($jenis) ?> <?= h($kap) ?> (Skor: <?= (int) $storage['skor'] ?>)</option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="text-center">
                            <button type="submit" class="btn-analyse">🔍 Analyze Now</button>
                            <p class="mt-3 montserrat text-muted small">Component data is fetched directly from the database</p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</body>
</html>
