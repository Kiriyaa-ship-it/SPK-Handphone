<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-content text-center">
            <div class="hero-small-badge">
                <i class="fas fa-check-circle"></i>
                <span><?php echo $hero_small ?? 'Metode Simple Additive Weighting'; ?></span>
            </div>
            <h1 class="hero-title"><?php echo $hero_title ?? 'Temukan Smartphone Terbaik Untukmu.'; ?></h1>
            <div class="hero-slogan"><?php echo $hero_slogan ?? 'Smart Choice. Better Experience.'; ?></div>
            <p class="hero-desc"><?php echo $hero_desc ?? 'Bingung memilih handphone yang sesuai kebutuhan dan budget? Temukan rekomendasi smartphone terbaik berdasarkan kebutuhan gaming, fotografi, maupun penggunaan harian secara akurat dan transparan.'; ?></p>
            <div class="hero-actions mt-4">
                <a href="<?php echo url('rekomendasi'); ?>" class="btn btn-primary btn-lg">
                    <i class="fas fa-search"></i> Mulai Cari Rekomendasi
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features mt-4">
    <div class="container">
        <div class="grid-3">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-bolt fa-2x mb-3"></i>
                    <h3>Cepat & Akurat</h3>
                    <p class="text-secondary">Hasil perhitungan muncul dalam sekejap dengan akurasi metode SAW.</p>
                </div>
            </div>
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-user-cog fa-2x mb-3"></i>
                    <h3>Sesuai Kebutuhan</h3>
                    <p class="text-secondary">Pilih profil kebutuhan Anda: Gaming, Fotografi, atau Penggunaan Harian.</p>
                </div>
            </div>
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-mobile-alt fa-2x mb-3"></i>
                    <h3>Data Terupdate</h3>
                    <p class="text-secondary">Membandingkan berbagai handphone terbaru di pasaran dengan spesifikasi lengkap.</p>
                </div>
            </div>
        </div>
    </div>
</section>
