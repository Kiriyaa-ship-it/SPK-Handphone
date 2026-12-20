    </main>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3><i class="fas fa-mobile-alt"></i> PhoneFit</h3>
                    <p>Sistem Pendukung Keputusan Pemilihan Handphone menggunakan metode SAW yang akurat dan transparan.</p>
                </div>
                <div class="footer-section">
                    <h3><i class="fas fa-link"></i> Menu</h3>
                    <ul>
                        <li><a href="<?php echo url(); ?>">Home</a></li>
                        <li><a href="<?php echo url('rekomendasi'); ?>">Cari Rekomendasi</a></li>
                        <li><a href="<?php echo url('admin/login'); ?>">Admin Panel</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3><i class="fas fa-info-circle"></i> Info</h3>
                    <ul>
                        <li>Tugas Akhir Teamwork Building</li>
                        <li>&copy; <?php echo date('Y'); ?> PhoneFit</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>Designed with <i class="fas fa-heart text-danger"></i> for better decision making.</p>
            </div>
        </div>
    </footer>
    
    <!-- Theme & Main JavaScript -->
    <script src="<?php echo asset('js/theme.js'); ?>?v=<?php echo @filemtime(__DIR__ . '/../../public/js/theme.js') ?: time(); ?>"></script>
    <script src="<?php echo asset('js/script.js'); ?>"></script>
</body>
</html>
