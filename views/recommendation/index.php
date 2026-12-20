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

<style>
.card {
    background: linear-gradient(135deg, rgba(5, 11, 20, 0.95) 0%, rgba(13, 27, 42, 0.92) 100%);
    border: 1px solid rgba(0, 212, 255, 0.3);
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.75), 0 0 35px rgba(0, 212, 255, 0.12);
    border-radius: var(--radius-lg);
}

.card:hover {
    transform: none;
    border-color: rgba(0, 212, 255, 0.45);
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.8), 0 0 40px rgba(0, 212, 255, 0.18);
}

.card-header {
    background: linear-gradient(135deg, rgba(0, 212, 255, 0.1) 0%, rgba(30, 64, 175, 0.15) 60%, rgba(220, 20, 60, 0.08) 100%);
    border-bottom: 1px solid rgba(0, 212, 255, 0.3);
}

.card-header p {
    color: #94a3b8;
    margin-bottom: 0;
}

.card-title {
    color: #e5e7eb;
}

.card-title i {
    color: #00d4ff;
    filter: drop-shadow(0 0 8px rgba(0, 212, 255, 0.6));
}

.form-label {
    color: #e5e7eb;
    font-weight: 600;
    letter-spacing: 0.3px;
}

.input-with-icon {
    position: relative;
}

.input-with-icon i {
    position: absolute;
    left: 16px;
    top: 50%;
    transform: translateY(-50%);
    color: #00d4ff;
    filter: drop-shadow(0 0 6px rgba(0, 212, 255, 0.6));
    pointer-events: none;
}

.input-with-icon .form-control {
    padding-left: 46px;
    background: rgba(5, 11, 20, 0.9);
    border: 1px solid rgba(0, 212, 255, 0.3);
    color: #e5e7eb;
    border-radius: var(--radius-md);
}

.input-with-icon .form-control::placeholder {
    color: #64748b;
}

.input-with-icon .form-control:focus {
    outline: none;
    background: rgba(13, 27, 42, 0.95);
    border-color: #00d4ff;
    box-shadow: 0 0 15px rgba(0, 212, 255, 0.55), 0 0 30px rgba(30, 64, 175, 0.35);
}

.form-group .text-muted {
    color: #94a3b8;
}

.profile-options {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: var(--spacing-md);
    margin-top: var(--spacing-sm);
}

.profile-card {
    cursor: pointer;
    display: block;
}

.profile-card input {
    display: none;
}

.profile-card-content {
    background: rgba(13, 27, 42, 0.88);
    border: 1px solid rgba(0, 212, 255, 0.3);
    border-radius: var(--radius-lg);
    padding: var(--spacing-md);
    text-align: center;
    transition: all 0.25s ease;
    height: 100%;
    position: relative;
}

.profile-card:hover .profile-card-content {
    border-color: #00d4ff;
    background: rgba(17, 34, 64, 0.95);
    box-shadow: 0 0 20px rgba(0, 212, 255, 0.45), inset 0 0 15px rgba(0, 212, 255, 0.08);
    transform: translateY(-4px);
}

.profile-card input:checked + .profile-card-content {
    border: 2px solid #00d4ff;
    background: linear-gradient(135deg, rgba(0, 212, 255, 0.16) 0%, rgba(30, 64, 175, 0.28) 100%);
    box-shadow: 0 0 24px rgba(0, 212, 255, 0.65), 0 0 42px rgba(30, 64, 175, 0.4), inset 0 0 20px rgba(0, 212, 255, 0.12);
}

.profile-card input:checked + .profile-card-content h3 {
    color: #00d4ff;
    text-shadow: 0 0 10px rgba(0, 212, 255, 0.55);
}

.profile-card input:checked + .profile-card-content .profile-icon {
    color: #00d4ff;
    filter: drop-shadow(0 0 12px rgba(0, 212, 255, 0.9));
    transform: scale(1.08);
}

.profile-icon {
    font-size: 2.5rem;
    color: #00d4ff;
    margin-bottom: var(--spacing-sm);
    filter: drop-shadow(0 0 8px rgba(0, 212, 255, 0.5));
    transition: all 0.25s ease;
}

.profile-card h3 {
    margin-bottom: var(--spacing-xs);
    font-size: 1.25rem;
    color: #e5e7eb;
    transition: color 0.25s ease;
}

.profile-card p {
    font-size: 0.875rem;
    color: #94a3b8;
    line-height: 1.5;
    margin-bottom: 0;
}

.form-actions {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 12px;
}

@media (max-width: 768px) {
    .profile-options {
        grid-template-columns: 1fr;
    }
    .form-actions {
        flex-direction: column;
    }
    .form-actions .btn {
        width: 100%;
        justify-content: center;
    }
}
</style>
