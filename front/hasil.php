<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form.php');
    exit;
}
require_valid_csrf();

$ids = [];
foreach (['processor_id', 'gpu_id', 'ram_id', 'storage_id'] as $field) {
    $value = filter_var($_POST[$field] ?? null, FILTER_VALIDATE_INT);
    if ($value === false || $value < 1) {
        header('Location: form.php?pesan=input');
        exit;
    }
    $ids[$field] = $value;
}

function get_component(mysqli $db, string $table, int $id): ?array
{
    // Table names are selected only from this fixed allowlist.
    $allowedTables = ['processor', 'gpu', 'ram', 'storage'];
    if (!in_array($table, $allowedTables, true)) {
        throw new InvalidArgumentException('Tabel komponen tidak valid.');
    }

    $stmt = $db->prepare("SELECT * FROM {$table} WHERE id = ? LIMIT 1");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $row ?: null;
}

$proc = get_component($koneksi, 'processor', $ids['processor_id']);
$gpu = get_component($koneksi, 'gpu', $ids['gpu_id']);
$ram = get_component($koneksi, 'ram', $ids['ram_id']);
$storage = get_component($koneksi, 'storage', $ids['storage_id']);

if (!$proc || !$gpu || !$ram || !$storage) {
    http_response_code(400);
    exit('Komponen yang dipilih tidak ditemukan. Kembali ke formulir dan pilih ulang.');
}

$total_skor = (int) $proc['skor'] + (int) $gpu['skor'] + (int) $ram['skor'] + (int) $storage['skor'];
$skor_normal = (int) round(($total_skor / 19) * 100);

if ($total_skor <= 7) {
    $kategori = 'Low-End';
    $tier_color = '#ef4444';
    $desc = 'Laptop entry-level untuk kebutuhan dasar: browsing, office, streaming.';
    $cocok = ['Browsing Web ✅', 'Microsoft Office ✅', 'Streaming Video ✅', 'Gaming ❌'];
} elseif ($total_skor <= 14) {
    $kategori = 'Mid-Range';
    $tier_color = '#f59e0b';
    $desc = 'Laptop seimbang untuk produktivitas harian dan gaming ringan.';
    $cocok = ['Office & Multitasking ✅', 'Gaming Casual ✅', 'Editing Foto ✅', 'Programming ✅'];
} else {
    $kategori = 'High-End';
    $tier_color = '#10b981';
    $desc = 'Laptop premium untuk gaming berat, rendering, dan tugas profesional.';
    $cocok = ['Gaming AAA ✅', 'Video Editing 4K ✅', '3D Rendering ✅', 'AI Development ✅'];
}

$nama_laptop = (string) $proc['nama_lengkap'] . ' + ' . (string) $gpu['nama'];
$insert = $koneksi->prepare(
    'INSERT INTO laptop (nama_laptop, processor_id, ram_id, storage_id, gpu_id, skor_total, kategori) VALUES (?, ?, ?, ?, ?, ?, ?)'
);
$insert->bind_param(
    'siiiiis',
    $nama_laptop,
    $ids['processor_id'],
    $ids['ram_id'],
    $ids['storage_id'],
    $ids['gpu_id'],
    $total_skor,
    $kategori
);
$insert->execute();
$insert->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Result Analysis - Speclitic</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <style>
        .result-card { background: var(--card-bg); border: 3px solid <?= h($tier_color) ?>; border-radius: 20px; padding: 2rem; text-align: center; }
        .tier-badge { display: inline-block; padding: 0.5rem 2rem; border-radius: 50px; font-weight: 700; font-size: 1.3rem; margin: 1rem 0; background: <?= h($tier_color) ?>; color: white; }
        .score-display { font-size: 5rem; font-weight: 800; color: <?= h($tier_color) ?>; line-height: 1; }
        .component-score { font-weight: 700; color: <?= h($tier_color) ?>; }
    </style>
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

    <section class="results-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="text-center mb-4">
                        <h1 class="archivo-black-regular" style="color: var(--purple-light); font-size: 2.5rem;">Result Analysis</h1>
                        <p class="montserrat text-white">Based on the specifications you chose</p>
                    </div>
                    <div class="result-card">
                        <div class="tier-badge"><?= h($kategori) ?></div>
                        <div class="score-display"><?= $skor_normal ?></div>
                        <div class="score-label">from 100 points</div>
                        <p class="mt-3 montserrat text-white"><?= h($desc) ?></p>
                        <div class="mt-4 text-white">
                            <?php foreach ($cocok as $item): ?>
                                <span class="recommendation-tag"><?= h($item) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="component-list text-white">
                        <h5 class="mb-3" style="color:var(--purple-light)">📋 Component Details</h5>
                        <div class="component-item"><span>🔲 Processor</span><span><strong><?= h($proc['nama_lengkap']) ?></strong><span class="component-score ms-2">+<?= (int) $proc['skor'] ?></span></span></div>
                        <div class="component-item"><span>🎨 GPU</span><span><strong><?= h($gpu['nama']) ?></strong><span class="component-score ms-2">+<?= (int) $gpu['skor'] ?></span></span></div>
                        <div class="component-item"><span>💾 RAM</span><span><strong><?= (int) $ram['kapasitas'] ?> GB</strong><span class="component-score ms-2">+<?= (int) $ram['skor'] ?></span></span></div>
                        <?php
                            $storageCapacity = (int) $storage['kapasitas'];
                            $storageLabel = $storageCapacity >= 1024 ? ($storageCapacity / 1024) . ' TB' : $storageCapacity . ' GB';
                        ?>
                        <div class="component-item"><span>💿 Storage</span><span><strong><?= h(strtoupper((string) $storage['jenis'])) ?> <?= h($storageLabel) ?></strong><span class="component-score ms-2">+<?= (int) $storage['skor'] ?></span></span></div>
                        <div class="component-item mt-3 pt-3 border-top border-secondary">
                            <span><strong>Total Skor</strong></span>
                            <span><strong style="color:<?= h($tier_color) ?>"><?= $total_skor ?>/19</strong></span>
                        </div>
                    </div>
                    <div class="spec-card mt-4">
                        <h5 class="mb-3" style="color:var(--purple-light)">📊 Explanation of Categories</h5>
                        <table class="table table-dark table-sm mb-0">
                            <thead><tr><th>Category</th><th>Score</th><th>Usage</th></tr></thead>
                            <tbody>
                                <tr class="<?= $kategori === 'Low-End' ? 'table-active' : '' ?>"><td>🔴 Low-End</td><td>1-7</td><td>Basic: Browsing + Office</td></tr>
                                <tr class="<?= $kategori === 'Mid-Range' ? 'table-active' : '' ?>"><td>🟡 Mid-Range</td><td>8-14</td><td>Productivity + light gaming</td></tr>
                                <tr class="<?= $kategori === 'High-End' ? 'table-active' : '' ?>"><td>🟢 High-End</td><td>15-19</td><td>Professional + heavy gaming</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="text-center mt-4">
                        <a href="form.php" class="btn-action">🔁 Analysis Retry</a>
                        <a href="admin.php" class="btn-action btn-secondary">🏠 Back to Dashboard</a>
                    </div>
                    <p class="text-center text-white small montserrat mt-4">Scores are calculated based on the internal benchmark database. Actual performance may vary.</p>
                </div>
            </div>
        </div>
    </section>
</body>
</html>
