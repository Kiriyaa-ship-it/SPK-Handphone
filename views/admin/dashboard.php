<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo asset('css/admin.css'); ?>?v=<?= filemtime(__DIR__ . '/../../public/css/admin.css'); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'partials/navbar.php'; ?>
    <div class="admin-content">
        <div class="stats-grid">
            <div class="stat-card"><div class="stat-icon"><i class="fas fa-mobile-alt"></i></div><div class="stat-info"><h3>Total HP</h3><div class="stat-value"><?= $stats['totalHandphones'] ?></div></div></div>
            <div class="stat-card"><div class="stat-icon"><i class="fas fa-list"></i></div><div class="stat-info"><h3>Kriteria</h3><div class="stat-value"><?= $stats['totalCriterias'] ?></div></div></div>
            <div class="stat-card"><div class="stat-icon"><i class="fas fa-user-tag"></i></div><div class="stat-info"><h3>Profil</h3><div class="stat-value"><?= $stats['totalProfiles'] ?></div></div></div>
            <div class="stat-card"><div class="stat-icon"><i class="fas fa-image"></i></div><div class="stat-info"><h3>Foto Terpasang</h3><div class="stat-value"><?= $stats['totalWithImages'] ?> / <?= $stats['totalHandphones'] ?></div></div></div>
        </div>

        <div class="card">
            <div class="card-header"><h3 class="card-title">Handphone Terbaru</h3></div>
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>Foto</th><th>Nama</th><th>Merk</th><th>Harga</th><th>Aksi</th></tr></thead>
                    <tbody>
                        <?php foreach($latest as $hp): ?>
                        <tr>
                            <td><img src="<?= !empty($hp['gambar']) ? asset('images/handphones/'.$hp['gambar']) : asset('images/placeholder.svg') ?>" class="hp-thumb"></td>
                            <td><?= htmlspecialchars($hp['nama']) ?></td>
                            <td><span class="badge badge-primary"><?= htmlspecialchars($hp['merk']) ?></span></td>
                            <td><?= formatRupiah($hp['harga']) ?></td>
                            <td><a href="<?= url('admin/handphones/edit?id='.$hp['id']) ?>" class="btn btn-secondary btn-sm">Edit</a></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
