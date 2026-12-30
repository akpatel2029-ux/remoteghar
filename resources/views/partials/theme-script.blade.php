<script>
    (function () {
        function syncThemeUI(theme) {
            var isDark = theme === 'dark';
            var meta = document.querySelector('meta[name="theme-color"]');
            if (meta) {
                meta.setAttribute('content', isDark ? '#05070c' : '#0b1f3a');
            }

            document.querySelectorAll('[data-rg-theme-icon="moon"]').forEach(function (el) {
                el.classList.toggle('hidden', isDark);
            });
            document.querySelectorAll('[data-rg-theme-icon="sun"]').forEach(function (el) {
                el.classList.toggle('hidden', !isDark);
            });
            document.querySelectorAll('[data-rg-theme-label]').forEach(function (el) {
                el.textContent = isDark ? 'Dark Mode' : 'Navy Mode';
            });
            document.querySelectorAll('.rg-theme-toggle-btn').forEach(function (btn) {
                btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
                btn.setAttribute('title', isDark ? 'Switch to Navy Mode' : 'Switch to Dark Mode');
            });
        }

        window.applyRgTheme = function (theme) {
            var isDark = theme === 'dark';
            if (isDark) {
                document.documentElement.setAttribute('data-theme', 'dark');
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.removeAttribute('data-theme');
                document.documentElement.classList.remove('dark');
            }
            try {
                localStorage.setItem('rg_theme', isDark ? 'dark' : 'navy');
            } catch (e) {}
            syncThemeUI(isDark ? 'dark' : 'navy');
        };

        window.toggleRgTheme = function () {
            var isDark = document.documentElement.getAttribute('data-theme') === 'dark';
            window.applyRgTheme(isDark ? 'navy' : 'dark');
        };

        var current = document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'navy';
        syncThemeUI(current);
    })();
</script>
