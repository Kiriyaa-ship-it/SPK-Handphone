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
            <a href="#keunggulan" class="btn btn-secondary btn-lg">
                <i class="fas fa-circle-info"></i> Pelajari Cara Kerja
            </a>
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
                    <div class="stat-mini-value">20+ Model</div>
                </div>
            </div>
            <div class="stat-mini-card">
                <div class="stat-mini-icon">
                    <i class="fas fa-sliders"></i>
                </div>
                <div class="stat-mini-info">
                    <div class="stat-mini-label">Kriteria Penilaian</div>
                    <div class="stat-mini-value">5 Kriteria SAW</div>
                </div>
            </div>
            <div class="stat-mini-card">
                <div class="stat-mini-icon">
                    <i class="fas fa-layer-group"></i>
                </div>
                <div class="stat-mini-info">
                    <div class="stat-mini-label">Profil Penggunaan</div>
                    <div class="stat-mini-value">3 Mode Pilihan</div>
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
