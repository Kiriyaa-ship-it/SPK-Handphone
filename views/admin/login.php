<?php
$adminCssVer = @filemtime(__DIR__ . '/../../public/css/admin.css') ?: time();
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
    <title>Login - PhoneFit Admin</title>
    <link rel="icon" type="image/svg+xml" href="<?= asset('images/favicon.svg') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= asset('css/admin.css') ?>?v=<?= $adminCssVer ?>">
</head>
<body class="login-page">
    <button type="button" class="theme-toggle login-theme-toggle" aria-label="Aktifkan Mode Gelap" title="Mode Gelap">
        <i class="fas fa-moon"></i>
    </button>
    <div class="login-wrapper">
        <div class="login-card">
            <div class="login-header">
                <div class="login-badge">
                    <i class="fas fa-shield-halved"></i>
                </div>
                <h1>Admin Login</h1>
                <p>Sistem Pendukung Keputusan Pemilihan Handphone</p>
            </div>

            <?php
            $flash = getFlash();
            if ($flash):
                $flashType = htmlspecialchars($flash['type'] ?? 'info', ENT_QUOTES, 'UTF-8');
                $flashIcon = $flashType === 'success' ? 'circle-check' : 'circle-exclamation';
            ?>
            <div class="alert alert-<?= $flashType ?>">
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

            <form method="POST" action="<?= url('admin/login') ?>" id="loginForm">
                <?= csrfField() ?>

                <div class="form-group">
                    <label for="username">Username</label>
                    <div class="input-icon-wrap">
                        <i class="fas fa-user field-icon"></i>
                        <input type="text" id="username" name="username" placeholder="Masukkan username Anda" required autofocus autocomplete="username">
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-icon-wrap has-toggle">
                        <i class="fas fa-lock field-icon"></i>
                        <input type="password" id="password" name="password" placeholder="Masukkan password" required autocomplete="current-password">
                        <button type="button" class="password-toggle" id="togglePassword" aria-label="Tampilkan atau sembunyikan password" title="Tampilkan password">
                            <i class="fas fa-eye" id="togglePasswordIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="login-options">
                    <label class="checkbox-label">
                        <input type="checkbox" id="rememberUsername">
                        <span>Ingat username</span>
                    </label>
                </div>

                <button type="submit" class="btn btn-primary btn-full">
                    <i class="fas fa-right-to-bracket"></i> Masuk Dashboard
                </button>
            </form>

            <div class="login-back">
                <a href="<?= url() ?>">
                    <i class="fas fa-arrow-left"></i> Kembali ke Beranda
                </a>
            </div>

            <div class="login-foot">
                PhoneFit &copy; <?= date('Y') ?> &bull; Simple Additive Weighting
            </div>
        </div>
    </div>

    <script>
    (function () {
        const storageKey = 'spk_admin_remember_username';
        const usernameInput = document.getElementById('username');
        const passwordInput = document.getElementById('password');
        const rememberCheckbox = document.getElementById('rememberUsername');
        const toggleBtn = document.getElementById('togglePassword');
        const toggleIcon = document.getElementById('togglePasswordIcon');
        const loginForm = document.getElementById('loginForm');

        try {
            const savedUsername = localStorage.getItem(storageKey);
            if (savedUsername) {
                usernameInput.value = savedUsername;
                rememberCheckbox.checked = true;
                passwordInput.focus();
            }
        } catch (e) {}

        toggleBtn.addEventListener('click', function () {
            const isHidden = passwordInput.type === 'password';
            passwordInput.type = isHidden ? 'text' : 'password';
            toggleIcon.className = isHidden ? 'fas fa-eye-slash' : 'fas fa-eye';
            toggleBtn.title = isHidden ? 'Sembunyikan password' : 'Tampilkan password';
        });

        loginForm.addEventListener('submit', function () {
            try {
                if (rememberCheckbox.checked && usernameInput.value.trim() !== '') {
                    localStorage.setItem(storageKey, usernameInput.value.trim());
                } else {
                    localStorage.removeItem(storageKey);
                }
            } catch (e) {}
        });
    })();
    </script>
    <script src="<?= asset('js/theme.js') ?>?v=<?= @filemtime(__DIR__ . '/../../public/js/theme.js') ?: time() ?>"></script>
</body>
</html>
