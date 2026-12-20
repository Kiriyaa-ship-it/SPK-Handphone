<?php
$adminCssVer = @filemtime(__DIR__ . '/../../../public/css/admin.css') ?: time();
$q = htmlspecialchars((string)($searchQuery ?? ''), ENT_QUOTES, 'UTF-8');
$rawQ = (string)($searchQuery ?? '');
$page = (int)($currentPage ?? 1);
$pages = (int)($totalPages ?? 1);
$total = (int)($totalFiltered ?? count($handphones ?? []));
$start = (int)($startRow ?? 0);
$end = (int)($endRow ?? 0);

function buildHandphonePageUrl($targetPage, $search) {
    $params = ['page' => (int)$targetPage];
    if ($search !== '') {
        $params['q'] = $search;
    }
    return url('admin/handphones') . '?' . http_build_query($params);
}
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
    <title>Data Handphone - PhoneFit Admin</title>
    <link rel="icon" type="image/svg+xml" href="<?= asset('images/favicon.svg') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= asset('css/admin.css') ?>?v=<?= $adminCssVer ?>">
</head>
<body>
    <?php require_once __DIR__ . '/../partials/navbar.php'; ?>

    <div class="container">
        <div class="page-header">
            <div>
                <h1>Data Handphone</h1>
                <p>Kelola data smartphone untuk rekomendasi PhoneFit</p>
            </div>
            <a href="<?= url('admin/handphones/create') ?>" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Handphone
            </a>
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

        <div class="table-container">
            <div class="table-toolbar">
                <form method="GET" action="<?= url('admin/handphones') ?>" class="search-bar">
                    <div class="search-input-wrap">
                        <i class="fas fa-search"></i>
                        <input type="text" name="q" value="<?= $q ?>" placeholder="Cari nama atau merk smartphone...">
                    </div>
                    <button type="submit" class="btn btn-secondary">Cari</button>
                    <?php if ($rawQ !== ''): ?>
                        <a href="<?= url('admin/handphones') ?>" class="btn btn-outline-primary">Reset</a>
                    <?php endif; ?>
                </form>

                <div style="font-size: 13px; color: var(--text-muted);">
                    Total: <strong style="color: var(--text);"><?= $total ?></strong> data
                </div>
            </div>

            <?php if (empty($handphones)): ?>
                <div class="empty-state">
                    <i class="fas fa-magnifying-glass"></i>
                    <p><?= $rawQ !== '' ? 'Tidak ada smartphone yang cocok dengan "' . $q . '".' : 'Belum ada data handphone.' ?></p>
                    <?php if ($rawQ !== ''): ?>
                        <a href="<?= url('admin/handphones') ?>" class="btn btn-secondary btn-sm">Tampilkan Semua</a>
                    <?php else: ?>
                        <a href="<?= url('admin/handphones/create') ?>" class="btn btn-primary btn-sm">+ Tambah Handphone Pertama</a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Foto</th>
                                <th>Nama</th>
                                <th>Merk</th>
                                <th>Harga</th>
                                <th>Chipset</th>
                                <th>RAM</th>
                                <th>Storage</th>
                                <th>Kamera</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($handphones as $hp):
                                $imgSrc = !empty($hp['gambar'])
                                    ? asset('images/handphones/' . rawurlencode(basename($hp['gambar'])))
                                    : asset('images/placeholder.svg');
                            ?>
                            <tr>
                                <td class="tabular-nums" style="color: var(--text-muted);">#<?= (int)$hp['id'] ?></td>
                                <td>
                                    <img src="<?= $imgSrc ?>" alt="<?= htmlspecialchars($hp['nama'], ENT_QUOTES, 'UTF-8') ?>" class="hp-thumb">
                                </td>
                                <td style="font-weight: 600;"><?= htmlspecialchars($hp['nama'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><span class="badge-brand"><?= htmlspecialchars($hp['merk'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td class="tabular-nums"><?= formatRupiah($hp['harga']) ?></td>
                                <td><span class="badge-scale"><?= (int)$hp['chipset_skala'] ?>/5</span></td>
                                <td class="tabular-nums"><?= (int)$hp['ram_gb'] ?> GB</td>
                                <td class="tabular-nums"><?= (int)$hp['storage_gb'] ?> GB</td>
                                <td><span class="badge-scale"><?= (int)$hp['kamera_skala'] ?>/5</span></td>
                                <td>
                                    <div class="table-actions">
                                        <a href="<?= url('admin/handphones/edit/' . (int)$hp['id']) ?>" class="btn btn-outline-primary btn-sm">Edit</a>
                                        <form method="POST" action="<?= url('admin/handphones/delete/' . (int)$hp['id']) ?>" style="display: inline;" onsubmit="return confirm('Yakin hapus handphone ini?')">
                                            <?= csrfField() ?>
                                            <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="table-footer">
                    <div>
                        Menampilkan <strong style="color: var(--text);"><?= $start ?>&ndash;<?= $end ?></strong> dari <strong style="color: var(--text);"><?= $total ?></strong> data
                    </div>

                    <?php if ($pages > 1): ?>
                    <nav class="pagination" aria-label="Pagination data handphone">
                        <a href="<?= buildHandphonePageUrl(max(1, $page - 1), $rawQ) ?>" class="page-link <?= $page <= 1 ? 'disabled' : '' ?>">Sebelumnya</a>
                        <?php for ($i = 1; $i <= $pages; $i++): ?>
                            <a href="<?= buildHandphonePageUrl($i, $rawQ) ?>" class="page-link <?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
                        <?php endfor; ?>
                        <a href="<?= buildHandphonePageUrl(min($pages, $page + 1), $rawQ) ?>" class="page-link <?= $page >= $pages ? 'disabled' : '' ?>">Berikutnya</a>
                    </nav>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <script src="<?= asset('js/theme.js') ?>?v=<?= @filemtime(__DIR__ . '/../../../public/js/theme.js') ?: time() ?>"></script>
</body>
</html>
