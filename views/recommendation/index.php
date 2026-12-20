<div class="container">
    <div class="card">
        <div class="card-header">
            <h1 class="card-title"><i class="fas fa-search"></i> Cari Rekomendasi Handphone</h1>
            <p>Masukkan anggaran dan pilih profil penggunaan untuk mendapatkan rekomendasi terbaik.</p>
        </div>
        <div class="card-body">
            <form action="<?php echo url('rekomendasi/proses'); ?>" method="POST">
                <?php echo csrfField(); ?>
                
                <div class="form-group">
                    <label for="budget" class="form-label">Anggaran Maksimal (Rp)</label>
                    <div class="input-with-icon">
                        <i class="fas fa-wallet"></i>
                        <input type="number" name="budget" id="budget" class="form-control" placeholder="Contoh: 5000000" min="1000000" required>
                    </div>
                    <small class="text-muted">Masukkan angka tanpa titik atau koma. Contoh: 5000000 untuk 5 Juta.</small>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Profil Kebutuhan</label>
                    <div class="profile-options">
                        <?php foreach ($profiles as $profile): ?>
                        <label class="profile-card">
                            <input type="radio" name="profile_id" value="<?php echo $profile['id']; ?>" required>
                            <div class="profile-card-content">
                                <div class="profile-icon">
                                    <?php 
                                    $icon = 'mobile-alt';
                                    if (stripos($profile['nama'], 'gaming') !== false) $icon = 'gamepad';
                                    elseif (stripos($profile['nama'], 'photo') !== false || stripos($profile['nama'], 'kamera') !== false) $icon = 'camera';
                                    elseif (stripos($profile['nama'], 'daily') !== false || stripos($profile['nama'], 'harian') !== false) $icon = 'tasks';
                                    ?>
                                    <i class="fas fa-<?php echo $icon; ?>"></i>
                                </div>
                                <h3><?php echo htmlspecialchars($profile['nama']); ?></h3>
                                <p><?php echo htmlspecialchars($profile['deskripsi']); ?></p>
                            </div>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="form-actions mt-4 text-center">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-calculator"></i> Hitung Rekomendasi
                    </button>
                    <a href="<?php echo url(); ?>" class="btn btn-secondary btn-lg">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
