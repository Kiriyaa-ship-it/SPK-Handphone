<!-- Hero Section -->
<section class="hero">
    <div class="hero-content text-center">
        <div class="hero-small-badge">
            <i class="fas fa-check-circle"></i>
            <span><?php echo htmlspecialchars($hero_small ?? 'SELAMAT DATANG DI PHONEFIT', ENT_QUOTES, 'UTF-8'); ?></span>
        </div>
        <h1 class="hero-title"><?php echo htmlspecialchars($hero_title ?? 'TEMUKAN SMARTPHONE TERBAIK UNTUKMU.', ENT_QUOTES, 'UTF-8'); ?></h1>
        <div class="hero-slogan"><?php echo htmlspecialchars($hero_slogan ?? 'Smart Choice. Better Experience.', ENT_QUOTES, 'UTF-8'); ?></div>
        <p class="hero-desc"><?php echo htmlspecialchars($hero_desc ?? 'Bingung memilih handphone yang sesuai kebutuhan dan budget? Temukan rekomendasi smartphone terbaik berdasarkan kebutuhan gaming, fotografi, maupun penggunaan harian menggunakan metode SAW.', ENT_QUOTES, 'UTF-8'); ?></p>
        <div class="hero-actions">
            <a href="<?php echo url('rekomendasi'); ?>" class="btn btn-primary btn-lg">
                <i class="fas fa-search"></i> Mulai Cari Rekomendasi
            </a>
            <button type="button" class="btn btn-secondary btn-lg" id="openHowItWorks">
                <i class="fas fa-circle-info"></i> Pelajari Cara Kerja
            </button>
        </div>
    </div>
</section>

<!-- Quick Stats Strip (Admin-Dashboard Style) -->
<section class="home-section">
    <div class="container">
        <div class="stats-strip">
            <div class="stat-mini-card">
                <div class="stat-mini-icon">
                    <i class="fas fa-mobile-screen-button"></i>
                </div>
                <div class="stat-mini-info">
                    <div class="stat-mini-label">Data Smartphone</div>
                    <div class="stat-mini-value"><?php echo (int)($total_handphones ?? 0); ?> Model</div>
                </div>
            </div>
            <div class="stat-mini-card">
                <div class="stat-mini-icon">
                    <i class="fas fa-sliders"></i>
                </div>
                <div class="stat-mini-info">
                    <div class="stat-mini-label">Kriteria Penilaian</div>
                    <div class="stat-mini-value"><?php echo (int)($total_criterias ?? 0); ?> Kriteria SAW</div>
                </div>
            </div>
            <div class="stat-mini-card">
                <div class="stat-mini-icon">
                    <i class="fas fa-layer-group"></i>
                </div>
                <div class="stat-mini-info">
                    <div class="stat-mini-label">Profil Penggunaan</div>
                    <div class="stat-mini-value"><?php echo (int)($total_profiles ?? 0); ?> Mode Pilihan</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section (Horizontal Icon-Chip Cards) -->
<section class="home-section" id="keunggulan">
    <div class="container">
        <div class="grid-3">
            <div class="feature-card-h">
                <div class="feature-icon-box">
                    <i class="fas fa-bolt"></i>
                </div>
                <div class="feature-text">
                    <h3>Cepat &amp; Akurat</h3>
                    <p>Hasil perankingan muncul dalam sekejap dengan perhitungan normalisasi metode SAW yang objektif.</p>
                </div>
            </div>
            <div class="feature-card-h">
                <div class="feature-icon-box">
                    <i class="fas fa-user-cog"></i>
                </div>
                <div class="feature-text">
                    <h3>Sesuai Kebutuhan</h3>
                    <p>Pilih profil penggunaanmu—Gaming, Fotografi, atau Harian—lengkap dengan batas anggaran.</p>
                </div>
            </div>
            <div class="feature-card-h">
                <div class="feature-icon-box">
                    <i class="fas fa-chart-bar"></i>
                </div>
                <div class="feature-text">
                    <h3>Transparan</h3>
                    <p>Setiap rekomendasi disertai skor akhir serta rincian matriks perhitungan SAW yang bisa dicek.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal Cara Kerja SAW -->
<div class="pf-modal-backdrop" id="howItWorksModal" role="dialog" aria-modal="true" aria-labelledby="howItWorksTitle" hidden>
    <div class="pf-modal-card">
        <div class="pf-modal-header">
            <div class="pf-modal-title-wrap">
                <span class="pf-modal-icon"><i class="fas fa-circle-info"></i></span>
                <div>
                    <h2 id="howItWorksTitle">Cara Kerja PhoneFit</h2>
                    <p>Metode Simple Additive Weighting (SAW) dalam 3 langkah ringkas</p>
                </div>
            </div>
            <button type="button" class="pf-modal-close" id="closeHowItWorks" aria-label="Tutup">
                <i class="fas fa-xmark"></i>
            </button>
        </div>

        <div class="pf-modal-body">
            <div class="pf-step-list">
                <div class="pf-step-item">
                    <div class="pf-step-badge">1</div>
                    <div class="pf-step-content">
                        <h3>Tentukan Anggaran Maksimal</h3>
                        <p>Masukkan batas budget kamu. Sistem otomatis menyaring smartphone dengan harga yang masuk ke dalam anggaran.</p>
                    </div>
                </div>
                <div class="pf-step-item">
                    <div class="pf-step-badge">2</div>
                    <div class="pf-step-content">
                        <h3>Pilih Profil Kebutuhan</h3>
                        <p>Tersedia mode <strong>Daily</strong>, <strong>Gaming</strong>, dan <strong>Photography</strong>—masing-masing memiliki bobot prioritas kriteria yang berbeda.</p>
                    </div>
                </div>
                <div class="pf-step-item">
                    <div class="pf-step-badge">3</div>
                    <div class="pf-step-content">
                        <h3>Normalisasi &amp; Perankingan SAW</h3>
                        <p>PhoneFit menghitung normalisasi kriteria <em>Cost</em> (Harga) dan <em>Benefit</em> (RAM, Memori, Kamera, Baterai/Performa), lalu mengurutkan HP dengan skor tertinggi beserta matriks lengkapnya.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="pf-modal-footer">
            <button type="button" class="btn btn-secondary" id="dismissHowItWorks">Tutup</button>
            <a href="<?php echo url('rekomendasi'); ?>" class="btn btn-primary">
                <i class="fas fa-search"></i> Mulai Cari Rekomendasi
            </a>
        </div>
    </div>
</div>

<script>
(function () {
    const modal = document.getElementById('howItWorksModal');
    const openBtn = document.getElementById('openHowItWorks');
    const closeBtn = document.getElementById('closeHowItWorks');
    const dismissBtn = document.getElementById('dismissHowItWorks');
    if (!modal || !openBtn) return;

    function openModal() {
        modal.hidden = false;
        requestAnimationFrame(function () {
            modal.classList.add('is-open');
        });
        document.body.style.overflow = 'hidden';
        if (closeBtn) closeBtn.focus();
    }

    function closeModal() {
        modal.classList.remove('is-open');
        document.body.style.overflow = '';
        setTimeout(function () {
            modal.hidden = true;
        }, 180);
        openBtn.focus();
    }

    openBtn.addEventListener('click', openModal);
    if (closeBtn) closeBtn.addEventListener('click', closeModal);
    if (dismissBtn) dismissBtn.addEventListener('click', closeModal);
    modal.addEventListener('click', function (e) {
        if (e.target === modal) closeModal();
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !modal.hidden) closeModal();
    });
})();
</script>
