<?php

include '../config/session.php';
include '../config/koneksi.php';


if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['processor_id']) || empty($_POST['gpu_id']) || empty($_POST['ram_id']) || empty($_POST['storage_id'])) {
    header('Location: form.php');
    exit;
}

$processor_id = (int) $_POST['processor_id'];
$gpu_id = (int) $_POST['gpu_id'];
$ram_id = (int) $_POST['ram_id'];
$storage_id = (int) $_POST['storage_id'];

$proc = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM processor WHERE id = $processor_id"));
$gpu = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM gpu WHERE id = $gpu_id"));
$ram = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM ram WHERE id = $ram_id"));
$storage = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM storage WHERE id = $storage_id"));

$total_skor = $proc['skor'] + $gpu['skor'] + $ram['skor'] + $storage['skor'];

$skor_normal = round(($total_skor / 19) * 100);

if ($total_skor <= 7) {
    $kategori = 'Low-End';
    $tier_class = 'low-end';
    $tier_color = '#ef4444'; 
    $desc = 'Laptop entry-level untuk kebutuhan dasar: browsing, office, streaming.';
    $cocok = ['Browsing Web ✅', 'Microsoft Office ✅', 'Streaming Video ✅', 'Gaming ❌'];
} elseif ($total_skor <= 14) {
    $kategori = 'Mid-Range';
    $tier_class = 'mid-range';
    $tier_color = '#f59e0b'; 
    $desc = 'Laptop seimbang untuk produktivitas harian dan gaming ringan.';
    $cocok = ['Office & Multitasking ✅', 'Gaming Casual ✅', 'Editing Foto ✅', 'Programming ✅'];
} else {
    $kategori = 'High-End';
    $tier_class = 'high-end';
    $tier_color = '#10b981'; 
    $desc = 'Laptop premium untuk gaming berat, rendering, dan tugas profesional.';
    $cocok = ['Gaming AAA ✅', 'Video Editing 4K ✅', '3D Rendering ✅', 'AI Development ✅'];
}

$nama_laptop = "{$proc['nama_lengkap']} + {$gpu['nama']}";
mysqli_query($koneksi, "INSERT INTO laptop (nama_laptop, processor_id, ram_id, storage_id, gpu_id, skor_total, kategori) 
                VALUES ('$nama_laptop', $processor_id, $ram_id, $storage_id, $gpu_id, $total_skor, '$kategori')");
mysqli_close($koneksi);
?>
<!DOCTYPE html>
<html lang="en">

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
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <style>
        .result-card { 
            background: var(--card-bg); 
            border: 3px solid <?= $tier_color ?>; 
            border-radius: 20px; 
            padding: 2rem; 
            text-align: center;
        }
        .tier-badge { 
            display: inline-block; 
            padding: 0.5rem 2rem; 
            border-radius: 50px; 
            font-weight: 700; 
            font-size: 1.3rem; 
            margin: 1rem 0;
            background: <?= $tier_color ?>;
            color: white;
        }
        .score-display { 
            font-size: 5rem; 
            font-weight: 800; 
            color: <?= $tier_color ?>; 
            line-height: 1;
        }
        
        .component-score { 
            font-weight: 700; 
            color: <?= $tier_color ?>;
        }
    </style>
</head>

<body>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <nav class="navbar-expand-lg navbar navbar-dark fixed-top">
        <div class="container archivo-black-regular">
            <a class="navbar-brand" href="index.php">Speclitic</a>
            <div class="navbar-collapse collapse">
                <ul class="navbar-nav ms-auto flex-baris">
                    <li class="nav-item"><a class="nav-link" href="index.php#hero">Home</a></li>
                    <li class="nav-item"><a class="nav-link active" href="form.php">Analyse</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#faq">FAQ</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#how">How it works?</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="results-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="text-center mb-4">
                        <h1 class="archivo-black-regular" style="color: var(--purple-light); font-size: 2.5rem;">
                            Result Analysis
                        </h1>
                        <p class="montserrat text-white">Based on the specifications you chose</p>
                    </div>
                    <div class="result-card">
                        <div class="tier-badge"><?= $kategori ?></div>
                        <div class="score-display"><?= $skor_normal ?></div>
                        <div class="score-label">from 100 points</div>
                        <p class="mt-3 montserrat text-white"><?= $desc ?></p>
                        <div class="mt-4 text-white">
                            <?php foreach($cocok as $item): ?>
                                <span class="recommendation-tag"><?= $item ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="component-list text-white">
                        <h5 class="mb-3" style="color:var(--purple-light)">📋 Component Details</h5>
                        <div class="component-item">
                            <span>🔲 Processor</span>
                            <span>
                                <strong><?= htmlspecialchars($proc['nama_lengkap']) ?></strong>
                                <span class="component-score ms-2">+<?= $proc['skor'] ?></span>
                            </span>
                        </div>
                        <div class="component-item">
                            <span>🎨 GPU</span>
                            <span>
                                <strong><?= htmlspecialchars($gpu['nama']) ?></strong>
                                <span class="component-score ms-2">+<?= $gpu['skor'] ?></span>
                            </span>
                        </div>
                        <div class="component-item">
                            <span>💾 RAM</span>
                            <span>
                                <strong><?= $ram['kapasitas'] ?> GB</strong>
                                <span class="component-score ms-2">+<?= $ram['skor'] ?></span>
                            </span>
                        </div>
                        <div class="component-item">
                            <span>💿 Storage</span>
                            <span>
                                <strong><?= strtoupper($storage['jenis']) ?> <?= $storage['kapasitas'] >= 1024 ? ($storage['kapasitas']/1024).' TB' : $storage['kapasitas'].' GB' ?></strong>
                                <span class="component-score ms-2">+<?= $storage['skor'] ?></span>
                            </span>
                        </div>
                        <div class="component-item mt-3 pt-3 border-top border-secondary">
                            <span><strong>Total Skor</strong></span>
                            <span><strong style="color:<?= $tier_color ?>"><?= $total_skor ?>/19</strong></span>
                        </div>
                    </div>
                    <div class="spec-card mt-4">
                        <h5 class="mb-3" style="color:var(--purple-light)">📊 Explanation of Categories</h5>
                        <table class="table table-dark table-sm mb-0">
                            <thead>
                                <tr>
                                    <th>Category</th>
                                    <th>Score</th>
                                    <th>Usage</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="<?= $kategori === 'Low-End' ? 'table-active' : '' ?>">
                                    <td>🔴 Low-End</td>
                                    <td>1-7</td>
                                    <td>Basic: Browsing + Office</td>
                                </tr>
                                <tr class="<?= $kategori === 'Mid-Range' ? 'table-active' : '' ?>">
                                    <td>🟡 Mid-Range</td>
                                    <td>8-14</td>
                                    <td>Productivity + light gaming</td>
                                </tr>
                                <tr class="<?= $kategori === 'High-End' ? 'table-active' : '' ?>">
                                    <td>🟢 High-End</td>
                                    <td>15-19</td>
                                    <td>Professional + heavy gaming</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="text-center mt-4">
                        <a href="form.php" class="btn-action">
                            🔁 Analysis Retry
                        </a>
                        <a href="index.php" class="btn-action btn-secondary">
                            🏠 Back to Home
                        </a>
                    </div>
                    <p class="text-center text-white small montserrat mt-4">
                        <i class="fas fa-info-circle me-1"></i>
                        Scores are calculated based on the internal benchmark database. Actual performance may vary.
                    </p>
                </div>
            </div>
        </div>
    </section>
</body>
</html>