Phase 3: Core Layout, Routing & Frontend Assets
Objective: Build the master AdminLTE-style dashboard layout (sidebar, top navbar) and the complete front-controller router.
Files to Create/Modify:
[MODIFY] index.php (Full router)
[NEW] views/layout.php
[NEW] public/css/style.css
[NEW] public/css/bootstrap-overrides.css
[NEW] public/js/app.js (Basic setup)
Detailed Instructions for AI:
index.php: Expand the router. Include config/session.php and call requireLogin(). Parse $_GET['page']. Route to: dashboard, items, categories, activity_log, batches, users, reports. Default to dashboard. Include views/layout.php and pass the $page variable.
views/layout.php:
Sidebar: Dark charcoal (#1e2330). Logo, user avatar/name/role badge. Nav links with Bootstrap Icons. Highlight active link with a teal (#20c9a6) left border.
Top Navbar: White, sticky. Hamburger menu to toggle sidebar, quick search bar, notification bell (static badge for now), dark/light mode toggle button, user dropdown (logout).
Main Content: A <main> wrapper that includes the specific view file based on $page (e.g., include "views/{$page}.php";).
CSS Files: Define CSS variables for the exact color palette (Teal, Green, Amber, Red gradients for cards). Set base font to 'Inter'. Style the sidebar collapse animation and metric card gradients.
public/js/app.js: Write the vanilla JS for the sidebar hamburger toggle (adding/removing a .sidebar-collapsed class on the body).
Verification Milestone:
Log in. The dashboard layout should render perfectly. Clicking the hamburger menu should smoothly collapse/expand the sidebar.
