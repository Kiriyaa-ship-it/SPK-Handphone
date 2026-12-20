<?php
$adminCssVer = @filemtime(__DIR__ . '/../../public/css/admin.css') ?: time();
$authUser = getAuthUser();
$namaAdmin = htmlspecialchars((string)($authUser['nama_lengkap'] ?? 'Administrator'), ENT_QUOTES, 'UTF-8');
$totalHp = (int)($totalHandphones ?? 0);
$totalKrit = (int)($totalCriterias ?? 0);
$totalProf = (int)($totalProfiles ?? 0);
$totalImg = (int)($totalWithImages ?? 0);
$latestList = is_array($latestHandphones ?? null) ? $latestHandphones : [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <script>
    (function () {
        try {
            if (localStorage.getItem('phonefit_theme') === 'dark') {
                document.documentElement.setAttribute('data-theme', 'dark');
            }
        } catch (e) {}
    })();
    </script>
    <title>Dashboard - PhoneFit Admin</title>
    <link rel="icon" type="image/svg+xml" href="<?= asset('images/favicon.svg') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= asset('css/admin.css') ?>?v=<?= $adminCssVer ?>">
</head>
<body>
    <?php require_once __DIR__ . '/partials/navbar.php'; ?>

    <div class="container">
        <div class="page-header">
            <div>
                <h1>Dashboard Admin</h1>
                <p>Selamat datang, <?= $namaAdmin ?></p>
            </div>
        </div>

        <?php
        $flash = getFlash();
        if ($flash):
            $flashType = htmlspecialchars($flash['type'] ?? 'info', ENT_QUOTES, 'UTF-8');
            $flashIcon = $flashType === 'success' ? 'circle-check' : 'circle-exclamation';
        ?>
        <div class="alert alert-<?= $flashType ?>">
            <i class="fas fa-<?= $flashIcon ?>" style="margin-top: 2px;"></i>
            <div>
                <?php if (is_array($flash['message'])): ?>
                    <ul>
                        <?php foreach ($flash['message'] as $msg): ?>
                            <li><?= htmlspecialchars((string)$msg, ENT_QUOTES, 'UTF-8') ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <?= htmlspecialchars((string)$flash['message'], ENT_QUOTES, 'UTF-8') ?>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-content">
                    <div class="stat-label">Total Handphone</div>
                    <div class="stat-value"><?= $totalHp ?></div>
                    <div class="stat-sub">Data smartphone terdaftar</div>
                </div>
                <div class="stat-icon"><i class="fas fa-mobile-screen-button"></i></div>
            </div>

            <div class="stat-card">
                <div class="stat-content">
                    <div class="stat-label">Total Kriteria</div>
                    <div class="stat-value"><?= $totalKrit ?></div>
                    <div class="stat-sub">Kriteria penilaian SAW</div>
                </div>
                <div class="stat-icon"><i class="fas fa-sliders"></i></div>
            </div>

            <div class="stat-card">
                <div class="stat-content">
                    <div class="stat-label">Total Profil</div>
                    <div class="stat-value"><?= $totalProf ?></div>
                    <div class="stat-sub">Profil kebutuhan aktif</div>
                </div>
                <div class="stat-icon"><i class="fas fa-users-gear"></i></div>
            </div>

            <div class="stat-card">
                <div class="stat-content">
                    <div class="stat-label">Foto Terpasang</div>
                    <div class="stat-value"><?= $totalImg ?> / <?= $totalHp ?></div>
                    <div class="stat-sub">Smartphone memiliki gambar</div>
                </div>
                <div class="stat-icon green"><i class="fas fa-image"></i></div>
            </div>
        </div>

        <h2 class="section-title">Menu Cepat</h2>
        <div class="action-grid">
            <a href="<?= url('admin/handphones') ?>" class="action-card">
                <div class="action-left">
                    <div class="action-icon"><i class="fas fa-pen-to-square"></i></div>
                    <div>
                        <div class="action-title">Kelola Handphone</div>
                        <div class="action-desc">Tambah, edit, hapus data handphone</div>
                    </div>
                </div>
                <span class="action-link">Buka &rarr;</span>
            </a>

            <a href="<?= url() ?>" class="action-card" target="_blank" rel="noopener">
                <div class="action-left">
                    <div class="action-icon"><i class="fas fa-globe"></i></div>
                    <div>
                        <div class="action-title">Lihat Website</div>
                        <div class="action-desc">Buka halaman publik PhoneFit</div>
                    </div>
                </div>
                <span class="action-link">Kunjungi &nearr;</span>
            </a>
        </div>

        <div class="table-container">
            <div class="table-header">
                <div>
                    <h2>Handphone Terbaru</h2>
                    <div class="table-subtitle">5 data smartphone terakhir yang ditambahkan</div>
                </div>
                <a href="<?= url('admin/handphones') ?>" class="btn btn-outline-primary btn-sm">Lihat Semua</a>
            </div>

            <?php if (empty($latestList)): ?>
                <div class="empty-state">
                    <i class="fas fa-mobile-screen"></i>
                    <p>Belum ada data handphone.</p>
                    <a href="<?= url('admin/handphones/create') ?>" class="btn btn-primary btn-sm">+ Tambah Handphone</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Foto</th>
                                <th>Nama</th>
                                <th>Merk</th>
                                <th>Harga</th>
                                <th>Spek Ringkas</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($latestList as $hp):
                                $imgSrc = !empty($hp['gambar'])
                                    ? asset('images/handphones/' . rawurlencode(basename($hp['gambar'])))
                                    : asset('images/placeholder.svg');
                            ?>
                            <tr>
                                <td>
                                    <img src="<?= $imgSrc ?>" alt="<?= htmlspecialchars($hp['nama'], ENT_QUOTES, 'UTF-8') ?>" class="hp-thumb">
                                </td>
                                <td style="font-weight: 600;"><?= htmlspecialchars($hp['nama'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><span class="badge-brand"><?= htmlspecialchars($hp['merk'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td class="tabular-nums"><?= formatRupiah($hp['harga']) ?></td>
                                <td style="color: var(--text-muted);"><?= (int)$hp['ram_gb'] ?> GB / <?= (int)$hp['storage_gb'] ?> GB</td>
                                <td>
                                    <a href="<?= url('admin/handphones/edit/' . (int)$hp['id']) ?>" class="btn btn-outline-primary btn-sm">Edit</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <script src="<?= asset('js/theme.js') ?>?v=<?= @filemtime(__DIR__ . '/../../public/js/theme.js') ?: time() ?>"></script>
</body>
</html>
