/**
 * Theme Switcher - PhoneFit (Light / Dark Mode)
 * Persists user preference in localStorage under 'phonefit_theme'.
 */
(function () {
    const STORAGE_KEY = 'phonefit_theme';

    function getTheme() {
        return document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
    }

    function updateToggleButtons(theme) {
        const isDark = theme === 'dark';
        document.querySelectorAll('.theme-toggle').forEach(function (btn) {
            const icon = btn.querySelector('i');
            if (icon) {
                icon.className = isDark ? 'fas fa-sun' : 'fas fa-moon';
            }
            btn.setAttribute('aria-label', isDark ? 'Aktifkan Mode Terang' : 'Aktifkan Mode Gelap');
            btn.setAttribute('title', isDark ? 'Mode Terang' : 'Mode Gelap');
            btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
        });
    }

    function applyTheme(theme) {
        const normalized = theme === 'dark' ? 'dark' : 'light';
        document.documentElement.setAttribute('data-theme', normalized);
        try {
            localStorage.setItem(STORAGE_KEY, normalized);
        } catch (e) {}
        updateToggleButtons(normalized);
    }

    function init() {
        updateToggleButtons(getTheme());
        document.querySelectorAll('.theme-toggle').forEach(function (btn) {
            if (btn.dataset.themeBound === '1') return;
            btn.dataset.themeBound = '1';
            btn.addEventListener('click', function () {
                applyTheme(getTheme() === 'dark' ? 'light' : 'dark');
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
