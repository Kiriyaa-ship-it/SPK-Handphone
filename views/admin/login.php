<!DOCTYPE html>
<html lang="id">
<head>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo asset('css/admin.css'); ?>?v=<?= filemtime(__DIR__ . '/../../public/css/admin.css'); ?>">
</head>
<body style="display:flex; align-items:center; justify-content:center; height:100vh; background:#F7F8FA;">
    <div class="card" style="width:100%; max-width:420px;">
        <h2 style="text-align:center; margin-bottom:1.5rem;">Login Admin</h2>
        <form action="<?php echo url('admin/login'); ?>" method="POST">
            <?php echo csrfField(); ?>
            <div class="form-group"><label>Username</label><input type="text" name="username" class="form-control" required></div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" id="pass" class="form-control" required>
                <input type="checkbox" onclick="document.getElementById('pass').type = this.checked ? 'text' : 'password'"> Tampilkan Password
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;">Login</button>
        </form>
    </div>
</body>
</html>
