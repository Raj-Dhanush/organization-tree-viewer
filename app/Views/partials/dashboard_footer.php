<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const themeKey = 'eltriveTheme';
    const root = document.documentElement;
    const themeToggle = document.getElementById('themeToggle');
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');

    const setThemeIcon = (button, theme) => {
        if (!button) return;
        button.innerHTML = theme === 'dark'
            ? '<i class="bi bi-sun-fill" aria-hidden="true"></i>'
            : '<i class="bi bi-moon-stars-fill" aria-hidden="true"></i>';
        button.setAttribute('aria-label', theme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode');
    };

    const applyTheme = (theme) => {
        root.dataset.theme = theme;
        localStorage.setItem(themeKey, theme);
        setThemeIcon(themeToggle, theme);
    };

    const savedTheme = localStorage.getItem(themeKey);
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    applyTheme(savedTheme || (prefersDark ? 'dark' : 'light'));

    if (themeToggle) {
        themeToggle.addEventListener('click', () => {
            applyTheme(root.dataset.theme === 'dark' ? 'light' : 'dark');
        });
    }

    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
            const isCollapsed = sidebar.classList.contains('collapsed');
            sidebarToggle.setAttribute('aria-expanded', String(!isCollapsed));
        });
    }

    document.querySelectorAll('.toggle-btn').forEach((button) => {
        button.addEventListener('click', () => {
            const targetId = button.getAttribute('data-target');
            const target = document.getElementById('hierarchy-' + targetId);
            if (!target) {
                return;
            }

            const isHidden = target.style.display === 'none';
            target.style.display = isHidden ? 'flex' : 'none';
            button.textContent = isHidden ? 'Collapse' : 'Expand';
        });
    });
</script>
</body>
</html>
