<nav class="admin-navbar">
    <div class="nav-container">
        <div class="nav-brand">
            <a href="<?= url('admin/dashboard') ?>">SPK Admin</a>
        </div>
        
        <ul class="nav-menu">
            <li><a href="<?= url('admin/dashboard') ?>">Dashboard</a></li>
            <li><a href="<?= url('admin/handphones') ?>">Data Handphone</a></li>
            <li><a href="<?= url() ?>" target="_blank">Lihat Website</a></li>
            <li>
                <form method="POST" action="<?= url('admin/logout') ?>" style="display: inline;">
                    <?= csrfField() ?>
                    <button type="submit" class="logout-link logout-btn">Logout</button>
                </form>
            </li>
        </ul>
    </div>
</nav>
