<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Handphone</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo asset('css/admin.css'); ?>?v=<?= filemtime(__DIR__ . '/../../../public/css/admin.css'); ?>">
</head>
<body>
    <?php include __DIR__ . '/../partials/navbar.php'; ?>
    <div class="admin-content" style="max-width: 800px;">
        <h2>Edit Handphone</h2>
        <div class="card" style="margin-top: 1rem;">
            <div class="card-body">
                <form action="<?= url('admin/handphones/update') ?>" method="POST" enctype="multipart/form-data">
                    <?= csrfField(); ?>
                    <input type="hidden" name="id" value="<?= $hp['id'] ?>">
                    <div class="form-group"><label class="form-label">Nama HP</label><input type="text" name="nama" value="<?= htmlspecialchars($hp['nama']) ?>" class="form-control" required></div>
                    <div class="form-group"><label class="form-label">Merk</label><input type="text" name="merk" value="<?= htmlspecialchars($hp['merk']) ?>" class="form-control" required></div>
                    <div class="form-group"><label class="form-label">Harga (Rp)</label><input type="number" name="harga" value="<?= $hp['harga'] ?>" class="form-control" required></div>
                    <div class="form-group"><label class="form-label">Skala Chipset (1-5)</label><input type="number" name="chipset_skala" value="<?= $hp['chipset_skala'] ?>" min="1" max="5" class="form-control" required></div>
                    <div class="form-group"><label class="form-label">RAM (GB)</label><input type="number" name="ram_gb" value="<?= $hp['ram_gb'] ?>" class="form-control" required></div>
                    <div class="form-group"><label class="form-label">Storage (GB)</label><input type="number" name="storage_gb" value="<?= $hp['storage_gb'] ?>" class="form-control" required></div>
                    <div class="form-group"><label class="form-label">Skala Kamera (1-5)</label><input type="number" name="kamera_skala" value="<?= $hp['kamera_skala'] ?>" min="1" max="5" class="form-control" required></div>
                    
                    <div class="form-group">
                        <label class="form-label">Gambar Handphone</label>
                        <div class="dropzone" onclick="document.getElementById('fileInput').click()">
                            <p>Klik untuk ganti gambar</p>
                            <input type="file" name="gambar" id="fileInput" style="display:none;" accept="image/*" onchange="previewImage(event)">
                            <img id="preview" src="<?= !empty($hp['gambar']) ? asset('images/handphones/'.$hp['gambar']) : asset('images/placeholder.svg') ?>" style="display:block;">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Update Handphone</button>
                </form>
            </div>
        </div>
    </div>
    <script>
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function(){
            const output = document.getElementById('preview');
            output.src = reader.result;
        };
        reader.readAsDataURL(event.target.files[0]);
    }
    </script>
</body>
</html>
