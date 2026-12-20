<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Handphone</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo asset('css/admin.css'); ?>?v=<?= filemtime(__DIR__ . '/../../../public/css/admin.css'); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include __DIR__ . '/../partials/navbar.php'; ?>
    <div class="admin-content">
        <div style="display:flex; justify-content:space-between; margin-bottom:1rem;">
            <h2>Data Handphone</h2>
            <a href="<?= url('admin/handphones/create') ?>" class="btn btn-primary">+ Tambah HP</a>
        </div>

        <form method="GET" class="search-bar">
            <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Cari nama atau merk..." class="form-control">
            <button type="submit" class="btn btn-secondary">Cari</button>
        </form>

        <div class="card">
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>Foto</th><th>Nama</th><th>Merk</th><th>Harga</th><th>Aksi</th></tr></thead>
                    <tbody>
                        <?php foreach($handphones as $hp): ?>
                        <tr>
                            <td><img src="<?= !empty($hp['gambar']) ? asset('images/handphones/'.$hp['gambar']) : asset('images/placeholder.svg') ?>" class="hp-thumb"></td>
                            <td><?= htmlspecialchars($hp['nama']) ?></td>
                            <td><span class="badge badge-primary"><?= htmlspecialchars($hp['merk']) ?></span></td>
                            <td><?= formatRupiah($hp['harga']) ?></td>
                            <td>
                                <a href="<?= url('admin/handphones/edit?id='.$hp['id']) ?>" class="btn btn-secondary btn-sm">Edit</a>
                                <form action="<?= url('admin/handphones/delete') ?>" method="POST" style="display:inline;">
                                    <?= csrfField(); ?>
                                    <input type="hidden" name="id" value="<?= $hp['id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="pagination">
            <?php 
            $totalPages = ceil($total / $limit);
            for($i=1; $i<=$totalPages; $i++): 
            ?>
                <a href="?page=<?= $i ?>&q=<?= urlencode($search) ?>" class="<?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
            <?php endfor; ?>
        </div>
    </div>
</body>
</html>
