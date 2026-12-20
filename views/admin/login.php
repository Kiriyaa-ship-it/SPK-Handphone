<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - SPK Handphone</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo asset('css/admin.css'); ?>?v=<?= filemtime(__DIR__ . '/../../public/css/admin.css'); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body style="display: flex; align-items: center; justify-content: center; min-height: 100vh; background: var(--bg-primary);">
    <div style="width: 100%; max-width: 420px; padding: 1rem;">
        <?php 
        $flash = getFlash();
        if ($flash): 
        ?>
        <div style="background: var(--danger-bg); border: 1px solid #FECACA; color: var(--danger); padding: 10px 14px; border-radius: var(--radius-md); margin-bottom: 1rem; font-size: 0.9rem;">
            <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($flash['message']); ?>
        </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-body" style="padding: 2rem;">
                <div style="text-align: center; margin-bottom: 1.5rem;">
                    <div style="width: 54px; height: 54px; background: var(--primary-tint); color: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem auto; font-size: 1.5rem;">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h2 style="font-size: 1.5rem; font-weight: 700;">Admin Panel</h2>
                    <p style="color: var(--text-secondary); font-size: 0.9rem;">Silakan masuk untuk mengelola sistem.</p>
                </div>

                <form action="<?php echo url('admin/login'); ?>" method="POST" id="loginForm">
                    <?php echo csrfField(); ?>
                    
                    <div class="form-group">
                        <label for="username" class="form-label">Username</label>
                        <div style="position: relative;">
                            <i class="fas fa-user" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-secondary);"></i>
                            <input type="text" name="username" id="username" class="form-control" style="padding-left: 40px;" required autocomplete="username">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <div style="position: relative;">
                            <i class="fas fa-lock" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-secondary);"></i>
                            <input type="password" name="password" id="password" class="form-control" style="padding-left: 40px; padding-right: 40px;" required autocomplete="current-password">
                            <button type="button" id="togglePass" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: var(--text-secondary);">
                                <i class="fas fa-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-group" style="display: flex; align-items: center; gap: 8px;">
                        <input type="checkbox" id="rememberUser" style="width: 16px; height: 16px; accent-color: var(--primary); cursor: pointer;">
                        <label for="rememberUser" style="font-size: 0.9rem; color: var(--text-secondary); cursor: pointer; margin-bottom: 0;">Ingat username</label>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 12px; margin-top: 0.5rem;">
                        <i class="fas fa-sign-in-alt"></i> Masuk Dashboard
                    </button>
                </form>

                <div style="text-align: center; margin-top: 1.5rem;">
                    <a href="<?php echo url(); ?>" style="font-size: 0.9rem; color: var(--text-secondary);">
                        <i class="fas fa-arrow-left"></i> Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
    const usernameInput = document.getElementById('username');
    const rememberCheckbox = document.getElementById('rememberUser');
    const loginForm = document.getElementById('loginForm');
    const togglePass = document.getElementById('togglePass');
    const passwordInput = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');

    // Load saved username
    if (localStorage.getItem('saved_admin_username')) {
        usernameInput.value = localStorage.getItem('saved_admin_username');
        rememberCheckbox.checked = true;
    }

    loginForm.addEventListener('submit', function() {
        if (rememberCheckbox.checked) {
            localStorage.setItem('saved_admin_username', usernameInput.value);
        } else {
            localStorage.removeItem('saved_admin_username');
        }
    });

    togglePass.addEventListener('click', function() {
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.classList.remove('fa-eye');
            eyeIcon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            eyeIcon.classList.remove('fa-eye-slash');
            eyeIcon.classList.add('fa-eye');
        }
    });
    </script>
</body>
</html>
