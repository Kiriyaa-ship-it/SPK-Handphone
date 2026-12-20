<div class="container">
    <div class="rec-card card">
        <div class="rec-header card-header">
            <div class="rec-header-icon">
                <i class="fas fa-sliders"></i>
            </div>
            <div>
                <h1 class="rec-title">Cari Rekomendasi Handphone</h1>
                <p class="rec-subtitle">Tentukan anggaran maksimal dan pilih profil penggunaan untuk mendapatkan peringkat terbaik.</p>
            </div>
        </div>

        <div class="card-body rec-body">
            <form action="<?php echo url('rekomendasi/proses'); ?>" method="POST" id="rekomendasiForm">
                <?php echo csrfField(); ?>

                <div class="form-group">
                    <div class="form-label-row">
                        <label for="budget" class="form-label">Anggaran Maksimal (Rp)</label>
                        <span class="budget-preview" id="budgetPreview">Belum diisi</span>
                    </div>
                    <div class="input-with-icon">
                        <i class="fas fa-wallet"></i>
                        <input
                            type="number"
                            name="budget"
                            id="budget"
                            class="form-control"
                            placeholder="Contoh: 5000000"
                            min="1000000"
                            step="100000"
                            required
                        >
                    </div>
                    <div class="budget-chips" aria-label="Pilih cepat anggaran">
                        <button type="button" class="budget-chip" data-budget="2000000">Rp 2 Jt</button>
                        <button type="button" class="budget-chip" data-budget="3000000">Rp 3 Jt</button>
                        <button type="button" class="budget-chip" data-budget="5000000">Rp 5 Jt</button>
                        <button type="button" class="budget-chip" data-budget="8000000">Rp 8 Jt</button>
                        <button type="button" class="budget-chip" data-budget="10000000">Rp 10 Jt</button>
                    </div>
                    <small class="text-muted">Masukkan angka tanpa titik atau koma (minimal Rp 1.000.000).</small>
                </div>

                <div class="form-group mt-4">
                    <label class="form-label">Profil Kebutuhan</label>
                    <div class="profile-options">
                        <?php foreach ($profiles as $profile): ?>
                        <?php
                        $icon = 'mobile-screen-button';
                        if (stripos($profile['nama'], 'gaming') !== false) {
                            $icon = 'gamepad';
                        } elseif (stripos($profile['nama'], 'photo') !== false || stripos($profile['nama'], 'kamera') !== false) {
                            $icon = 'camera';
                        } elseif (stripos($profile['nama'], 'daily') !== false || stripos($profile['nama'], 'harian') !== false) {
                            $icon = 'list-check';
                        }
                        ?>
                        <label class="profile-card">
                            <input type="radio" name="profile_id" value="<?php echo (int)$profile['id']; ?>" required>
                            <div class="profile-card-content">
                                <span class="profile-check" aria-hidden="true">
                                    <i class="fas fa-check"></i>
                                </span>
                                <div class="profile-card-top">
                                    <div class="profile-icon">
                                        <i class="fas fa-<?php echo $icon; ?>"></i>
                                    </div>
                                    <h3><?php echo htmlspecialchars($profile['nama'], ENT_QUOTES, 'UTF-8'); ?></h3>
                                </div>
                                <p><?php echo htmlspecialchars($profile['deskripsi'], ENT_QUOTES, 'UTF-8'); ?></p>
                            </div>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="rec-actions">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-calculator"></i> Hitung Rekomendasi
                    </button>
                    <a href="<?php echo url(); ?>" class="btn btn-secondary btn-lg">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(function () {
    const budgetInput = document.getElementById('budget');
    const preview = document.getElementById('budgetPreview');
    const chips = document.querySelectorAll('.budget-chip');
    if (!budgetInput) return;

    function formatRupiah(val) {
        const num = parseInt(val, 10);
        if (!num || isNaN(num)) return 'Belum diisi';
        return 'Rp ' + num.toLocaleString('id-ID');
    }

    function syncUI() {
        const val = budgetInput.value.trim();
        if (preview) {
            preview.textContent = formatRupiah(val);
            preview.classList.toggle('has-value', Boolean(parseInt(val, 10)));
        }
        chips.forEach(function (chip) {
            chip.classList.toggle('active', chip.dataset.budget === val);
        });
    }

    chips.forEach(function (chip) {
        chip.addEventListener('click', function () {
            budgetInput.value = chip.dataset.budget;
            syncUI();
            budgetInput.focus();
        });
    });

    budgetInput.addEventListener('input', syncUI);
    syncUI();
})();
</script>
