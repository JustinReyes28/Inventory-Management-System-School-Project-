<?php
// Master Layout Template for InvControl System
require_once __DIR__ . '/../config/session.php';

// Page Title Mapping
$pageTitles = [
    'dashboard'    => 'Dashboard Overview',
    'items'        => 'Inventory Items',
    'categories'   => 'Category Management',
    'batches'      => 'Batch & Expiry Tracking',
    'activity_log' => 'System Activity Logs',
    'users'        => 'User Management',
    'reports'      => 'Analytics & Reports',
];

$currentTitle = $pageTitles[$page] ?? 'Dashboard Overview';
$userName = $_SESSION['full_name'] ?? $_SESSION['username'] ?? 'User';
$userRole = $_SESSION['role'] ?? 'Employee';
$isAdmin = strtolower($userRole) === 'admin';

// Initials for avatar
$nameParts = explode(' ', trim($userName));
$initials = strtoupper(substr($nameParts[0], 0, 1) . (isset($nameParts[1]) ? substr($nameParts[1], 0, 1) : ''));

$pageTitle = $currentTitle . ' - InvControl';
include __DIR__ . '/header.php';
?>

<div id="wrapper">
    <!-- Sidebar Navigation -->
    <nav id="sidebar">
        <!-- Sidebar Brand -->
        <div class="sidebar-header">
            <a href="index.php?page=dashboard" class="sidebar-brand">
                <div class="sidebar-brand-icon">
                    <i class="bi bi-box-seam-fill"></i>
                </div>
                <span class="sidebar-brand-text">InvControl</span>
            </a>
        </div>

        <!-- User Profile Section -->
        <div class="user-profile-section">
            <div class="avatar-circle"><?= htmlspecialchars($initials) ?></div>
            <div class="user-info">
                <p class="user-name mb-0"><?= htmlspecialchars($userName) ?></p>
                <span class="user-role-badge"><?= htmlspecialchars($userRole) ?></span>
            </div>
        </div>

        <!-- Navigation Links -->
        <ul class="sidebar-menu">
            <li class="nav-item">
                <a href="index.php?page=dashboard" class="nav-link-custom <?= $page === 'dashboard' ? 'active' : '' ?>">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="index.php?page=items" class="nav-link-custom <?= $page === 'items' ? 'active' : '' ?>">
                    <i class="bi bi-box-fill"></i>
                    <span class="nav-text">Items</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="index.php?page=categories" class="nav-link-custom <?= $page === 'categories' ? 'active' : '' ?>">
                    <i class="bi bi-tags-fill"></i>
                    <span class="nav-text">Categories</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="index.php?page=batches" class="nav-link-custom <?= $page === 'batches' ? 'active' : '' ?>">
                    <i class="bi bi-layers-fill"></i>
                    <span class="nav-text">Batches</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="index.php?page=activity_log" class="nav-link-custom <?= $page === 'activity_log' ? 'active' : '' ?>">
                    <i class="bi bi-journal-text"></i>
                    <span class="nav-text">Activity Log</span>
                </a>
            </li>
            
            <?php if ($isAdmin): ?>
                <li class="nav-item">
                    <a href="index.php?page=users" class="nav-link-custom <?= $page === 'users' ? 'active' : '' ?>">
                        <i class="bi bi-people-fill"></i>
                        <span class="nav-text">Users</span>
                    </a>
                </li>
            <?php endif; ?>

            <li class="nav-item">
                <a href="index.php?page=reports" class="nav-link-custom <?= $page === 'reports' ? 'active' : '' ?>">
                    <i class="bi bi-bar-chart-line-fill"></i>
                    <span class="nav-text">Reports</span>
                </a>
            </li>
        </ul>
    </nav>

    <!-- Main Content Wrapper -->
    <div id="content-wrapper">
        <!-- Top Navbar -->
        <header class="top-navbar">
            <div class="d-flex align-items-center gap-3">
                <button type="button" id="sidebarToggle" class="toggle-sidebar-btn" title="Toggle Sidebar">
                    <i class="bi bi-list"></i>
                </button>
                <h5 class="mb-0 fw-semibold d-none d-sm-block"><?= htmlspecialchars($currentTitle) ?></h5>
            </div>

            <div class="d-flex align-items-center gap-3">
                <!-- Search input (Static UI) -->
                <div class="search-input-group d-none d-md-block" style="width: 220px;">
                    <input type="text" class="form-control form-control-sm" placeholder="Search inventory...">
                </div>

                <!-- Notifications Badge (Static) -->
                <div class="position-relative">
                    <button class="btn btn-link text-body p-1" type="button" title="Notifications">
                        <i class="bi bi-bell fs-5"></i>
                        <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle">
                            <span class="visually-hidden">New alerts</span>
                        </span>
                    </button>
                </div>

                <!-- Theme Toggle Button -->
                <button type="button" id="themeToggle" class="btn btn-link text-body p-1" title="Toggle Dark/Light Mode">
                    <i id="themeToggleIcon" class="bi bi-moon-stars-fill fs-5"></i>
                </button>

                <!-- User Dropdown Menu -->
                <div class="dropdown">
                    <button class="btn btn-link text-decoration-none p-0 d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="avatar-circle" style="width: 34px; height: 34px; font-size: 0.85rem;">
                            <?= htmlspecialchars($initials) ?>
                        </div>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li class="dropdown-header">
                            <strong><?= htmlspecialchars($userName) ?></strong><br>
                            <small class="text-muted"><?= htmlspecialchars($userRole) ?></small>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item text-danger d-flex align-items-center gap-2" href="index.php?action=logout">
                                <i class="bi bi-box-arrow-right"></i> Sign Out
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Main View Content Inclusion -->
        <main class="main-content">
            <?php
            $viewPath = __DIR__ . '/' . $page . '.php';
            if (file_exists($viewPath)) {
                include $viewPath;
            } else {
                echo '<div class="alert alert-warning">View file not found.</div>';
            }
            ?>
        </main>
    </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>
