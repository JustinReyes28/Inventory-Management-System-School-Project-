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

    // 2. User Dropdown Toggle (replaces Bootstrap data-bs-toggle="dropdown")
    const userDropdownBtn = document.getElementById('userDropdownToggle');
    const userDropdownMenu = document.getElementById('userDropdownMenu');

    if (userDropdownBtn && userDropdownMenu) {
        userDropdownBtn.addEventListener('click', (e) => {
            e.preventDefault();
            userDropdownMenu.classList.toggle('hidden');
            userDropdownMenu.classList.toggle('block');
        });

        document.addEventListener('click', (e) => {
            if (!userDropdownBtn.contains(e.target) && !userDropdownMenu.contains(e.target)) {
                userDropdownMenu.classList.add('hidden');
                userDropdownMenu.classList.remove('block');
            }
        });
    }

    // 3. Dismissible Alert (replaces data-bs-dismiss="alert")
    const alertCloseBtn = document.getElementById('alertCloseBtn');
    if (alertCloseBtn) {
        alertCloseBtn.addEventListener('click', () => {
            const alert = alertCloseBtn.closest('.alert-container');
            if (alert) {
                alert.remove();
            }
        });
    }
});
