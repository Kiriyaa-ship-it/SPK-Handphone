<nav class="navbar-admin">
    <div class="brand"><strong>SPK Admin</strong></div>
    <div class="menu">
        <a href="<?php echo url('admin/dashboard'); ?>">Dashboard</a>
        <a href="<?php echo url('admin/handphones'); ?>">Data Handphone</a>
        <a href="<?php echo url(); ?>" target="_blank">Lihat Website</a>
        <form action="<?php echo url('admin/logout'); ?>" method="POST" style="display:inline;">
            <?php echo csrfField(); ?>
            <button type="submit" class="btn btn-secondary">Logout</button>
        </form>
    </div>
</nav>
