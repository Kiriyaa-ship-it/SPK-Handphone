<?php
$currentRoute = strtok($_SERVER['REQUEST_URI'] ?? '', '?');
$isDashboard = strpos($currentRoute, '/admin/dashboard') !== false || preg_match('#/admin/?$#', $currentRoute);
$isHandphones = strpos($currentRoute, '/admin/handphones') !== false;
?>
<nav class="admin-navbar">
    <div class="nav-container">
        <div class="nav-brand">
            <a href="<?= url('admin/dashboard') ?>">
                <span class="nav-brand-icon"><i class="fas fa-mobile-screen-button"></i></span>
                <span>PhoneFit Admin</span>
            </a>
        </div>

        <ul class="nav-menu">
            <li>
                <a href="<?= url('admin/dashboard') ?>" class="<?= $isDashboard ? 'active' : '' ?>">
                    <i class="fas fa-chart-pie"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="<?= url('admin/handphones') ?>" class="<?= $isHandphones ? 'active' : '' ?>">
                    <i class="fas fa-list"></i> Data Handphone
                </a>
            </li>
            <li>
                <a href="<?= url() ?>" target="_blank" rel="noopener">
                    <i class="fas fa-arrow-up-right-from-square"></i> Lihat Website
                </a>
            </li>
            <li>
                <button type="button" class="theme-toggle" aria-label="Aktifkan Mode Gelap" title="Mode Gelap">
                    <i class="fas fa-moon"></i>
                </button>
            </li>
            <li>
                <form method="POST" action="<?= url('admin/logout') ?>" class="logout-form">
                    <?= csrfField() ?>
                    <button type="submit" class="logout-btn">
                        <i class="fas fa-right-from-bracket"></i> Logout
                    </button>
                </form>
            </li>
        </ul>
    </div>
</nav>
