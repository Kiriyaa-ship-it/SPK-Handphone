<?php
$adminCssVer = @filemtime(__DIR__ . '/../../../public/css/admin.css') ?: time();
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
    <title>Tambah Handphone - PhoneFit Admin</title>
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
                <h1>Tambah Handphone Baru</h1>
                <p>Masukkan spesifikasi dan foto smartphone untuk penilaian SAW</p>
            </div>
            <div class="breadcrumb">
                <a href="<?= url('admin/handphones') ?>">Data Handphone</a>
                <span>/</span>
                <span class="current">Tambah Baru</span>
            </div>
        </div>

        <?php
        $flash = getFlash();
        if ($flash):
            $flashType = htmlspecialchars($flash['type'] ?? 'info', ENT_QUOTES, 'UTF-8');
            $flashIcon = $flashType === 'success' ? 'circle-check' : 'circle-exclamation';
        ?>
        <div class="alert alert-<?= $flashType ?>" style="max-width: 720px; margin: 0 auto 20px;">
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

        <div class="form-card">
            <form method="POST" action="<?= url('admin/handphones/create') ?>" enctype="multipart/form-data">
                <?= csrfField() ?>

                <div class="form-group">
                    <label for="nama">Nama Handphone <span class="req">*</span></label>
                    <input type="text" id="nama" name="nama" placeholder="Contoh: Samsung Galaxy A55 5G" required>
                </div>

                <div class="form-group">
                    <label for="merk">Merk <span class="req">*</span></label>
                    <input type="text" id="merk" name="merk" placeholder="Contoh: Samsung, Xiaomi, Vivo" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="harga">Harga (Rp) <span class="req">*</span></label>
                        <input type="number" id="harga" name="harga" min="1" placeholder="Contoh: 4999000" required>
                    </div>

                    <div class="form-group">
                        <label for="chipset_skala">Chipset (Skala 1-5) <span class="req">*</span></label>
                        <select id="chipset_skala" name="chipset_skala" required>
                            <option value="">Pilih skala (1-5)</option>
                            <option value="1">1 - Sangat Rendah</option>
                            <option value="2">2 - Rendah</option>
                            <option value="3">3 - Sedang</option>
                            <option value="4">4 - Tinggi</option>
                            <option value="5">5 - Sangat Tinggi</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="ram_gb">RAM (GB) <span class="req">*</span></label>
                        <input type="number" id="ram_gb" name="ram_gb" min="1" placeholder="Contoh: 8" required>
                    </div>

                    <div class="form-group">
                        <label for="storage_gb">Storage (GB) <span class="req">*</span></label>
                        <input type="number" id="storage_gb" name="storage_gb" min="1" placeholder="Contoh: 256" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="kamera_skala">Kamera (Skala 1-5) <span class="req">*</span></label>
                    <select id="kamera_skala" name="kamera_skala" required>
                        <option value="">Pilih skala (1-5)</option>
                        <option value="1">1 - Sangat Rendah</option>
                        <option value="2">2 - Rendah</option>
                        <option value="3">3 - Sedang</option>
                        <option value="4">4 - Tinggi</option>
                        <option value="5">5 - Sangat Tinggi</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" placeholder="Masukkan deskripsi singkat spesifikasi dan fitur handphone..."></textarea>
                </div>

                <div class="form-group">
                    <label for="gambar">Gambar Handphone</label>
                    <div class="dropzone" id="dropzone">
                        <input type="file" id="gambar" name="gambar" accept="image/jpeg,image/jpg,image/png">
                        <div class="dropzone-icon"><i class="fas fa-cloud-arrow-up"></i></div>
                        <div class="dropzone-text">Tarik dan lepas gambar di sini, atau <span>klik untuk unggah</span></div>
                        <div class="dropzone-hint">Format: JPG, JPEG, PNG. Maksimal 2MB.</div>
                    </div>
                    <div class="preview-box" id="previewBox" style="display: none;">
                        <img id="previewImg" src="" alt="Preview gambar">
                        <div class="preview-meta">
                            <strong id="previewName">Gambar dipilih</strong>
                            <span id="previewSize"></span>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="<?= url('admin/handphones') ?>" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
    (function () {
        const input = document.getElementById('gambar');
        const dropzone = document.getElementById('dropzone');
        const previewBox = document.getElementById('previewBox');
        const previewImg = document.getElementById('previewImg');
        const previewName = document.getElementById('previewName');
        const previewSize = document.getElementById('previewSize');

        function showPreview(file) {
            if (!file || !file.type.startsWith('image/')) {
                previewBox.style.display = 'none';
                return;
            }
            const reader = new FileReader();
            reader.onload = function (e) {
                previewImg.src = e.target.result;
                previewName.textContent = file.name;
                previewSize.textContent = (file.size / 1024).toFixed(1) + ' KB';
                previewBox.style.display = 'flex';
            };
            reader.readAsDataURL(file);
        }

        input.addEventListener('change', function () {
            showPreview(this.files[0]);
        });

        ['dragenter', 'dragover'].forEach(function (evt) {
            dropzone.addEventListener(evt, function () {
                dropzone.classList.add('dragover');
            });
        });

        ['dragleave', 'drop'].forEach(function (evt) {
            dropzone.addEventListener(evt, function () {
                dropzone.classList.remove('dragover');
            });
        });
    })();
    </script>
    <script src="<?= asset('js/theme.js') ?>?v=<?= @filemtime(__DIR__ . '/../../../public/js/theme.js') ?: time() ?>"></script>
</body>
</html>
