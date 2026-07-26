/**
 * InvControl Frontend Application JavaScript
 */

document.addEventListener('DOMContentLoaded', () => {
    // 1. Sidebar Toggle Setup
    const sidebarToggleBtn = document.getElementById('sidebarToggle');
    const body = document.body;

    // Restore saved sidebar state
    const savedSidebarState = localStorage.getItem('inv_sidebar_collapsed');
    if (savedSidebarState === 'true') {
        body.classList.add('sidebar-collapsed');
    }

    if (sidebarToggleBtn) {
        sidebarToggleBtn.addEventListener('click', (e) => {
            e.preventDefault();
            body.classList.toggle('sidebar-collapsed');
            const isCollapsed = body.classList.contains('sidebar-collapsed');
            localStorage.setItem('inv_sidebar_collapsed', isCollapsed);
        });
    }

    // 2. Dark/Light Mode Theme Toggle Setup
    const themeToggleBtn = document.getElementById('themeToggle');
    const themeIcon = document.getElementById('themeToggleIcon');

    // Restore saved theme state
    const savedTheme = localStorage.getItem('inv_theme');
    if (savedTheme === 'dark') {
        body.classList.add('dark-mode');
        if (themeIcon) {
            themeIcon.classList.replace('bi-moon-stars-fill', 'bi-sun-fill');
        }
    }

    if (themeToggleBtn) {
        themeToggleBtn.addEventListener('click', (e) => {
            e.preventDefault();
            body.classList.toggle('dark-mode');
            const isDark = body.classList.contains('dark-mode');
            localStorage.setItem('inv_theme', isDark ? 'dark' : 'light');

            if (themeIcon) {
                if (isDark) {
                    themeIcon.classList.replace('bi-moon-stars-fill', 'bi-sun-fill');
                } else {
                    themeIcon.classList.replace('bi-sun-fill', 'bi-moon-stars-fill');
                }
            }
        });
    }
});
