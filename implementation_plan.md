# Dashboard UI — High-Fidelity Bootstrap Implementation Plan

## Background

The project is a PHP/MySQL Inventory Management System running on XAMPP. The database schema is fully defined (`inventory_system.sql`) with tables: `users`, `roles`, `items`, `categories`, `batches`, and `activity_log`. All PHP files are currently **empty stubs** — the entire application needs to be built from scratch.

This plan covers building the full **working UI** of the system: a real, fully-functional, high-fidelity AdminLTE-style Bootstrap 5 dashboard with backend PHP/MySQL integration, not just a static mockup.

---

## User Review Required

> [!IMPORTANT]
> **Scope Decision**: The request asks for a "web application UI screenshot" — but since the project already has a PHP/MySQL backend schema and stub files, this plan builds a **fully functional live application** (not just a static HTML mockup). The dashboard will pull real data from MySQL and render it server-side via PHP. Please confirm if you want: **(A) Fully functional PHP/MySQL app** (recommended) or **(B) Static high-fidelity HTML mockup only**.

> [!WARNING]
> **Empty Stubs**: All PHP files (`index.php`, `views/`, `controllers/`, `classes/`, `ajax/`) are currently empty. This implementation will build them all from the ground up.

> [!IMPORTANT]
> **Database**: The plan assumes XAMPP is running with the `inventory_system` database imported from `inventory_system.sql`. A `config/db.php` will be created. Please confirm your MySQL credentials (default: `root` / no password).

---

## Open Questions

1. **MySQL credentials**: Are the defaults (`root`, empty password, `127.0.0.1`, port `3306`) correct for your XAMPP setup?
2. **Expiry Batches view**: Should this be a separate page (`/views/batches.php`) or a tab within the Dashboard?
3. **Chart library**: Should stock/category charts use **Chart.js** (CDN) or **ApexCharts**? Chart.js is lighter and more common with Bootstrap.
4. **Dark mode**: Should the dark/light theme toggle persist via `localStorage` or a PHP session?

---

## Proposed Changes

### 1. Configuration Layer

#### [NEW] [db.php](file:///c:/xampp/htdocs/1st_term_proj_js/config/db.php)

- PDO connection singleton
- Database credentials, error mode, charset

---

### 2. Model Classes (MVC Models)

#### [MODIFY] [User.php](file:///c:/xampp/htdocs/1st_term_proj_js/classes/User.php)

- `login($username, $password)` — verify bcrypt hash, return user array
- `getAllUsers()`, `createUser()`, `updateUser()`, `deleteUser()`
- `getUserById($id)`

#### [MODIFY] [Item.php](file:///c:/xampp/htdocs/1st_term_proj_js/classes/Item.php)

- `getAll()`, `getById()`, `create()`, `update()`, `softDelete()`
- `getLowStockItems()` — items where `quantity <= low_stock_threshold`
- `getTotalValue()` — `SUM(price * quantity)`
- `getStockByCategory()` — GROUP BY category for chart data

#### [MODIFY] [Category.php](file:///c:/xampp/htdocs/1st_term_proj_js/classes/Category.php)

- `getAll()`, `create()`, `update()`, `delete()`

#### [MODIFY] [ActivityLog.php](file:///c:/xampp/htdocs/1st_term_proj_js/classes/ActivityLog.php)

- `log($user_id, $item_id, $action_type, $old_qty, $new_qty, $desc)`
- `getRecent($limit = 10)` — JOIN with users & items for display
- `getAll()` with pagination

#### [NEW] [Batch.php](file:///c:/xampp/htdocs/1st_term_proj_js/classes/Batch.php)

- `getNearExpiry($days = 30)` — batches expiring within N days
- `getAll()`, `create()`, `update()`, `delete()`
- `getLowStockBatches()` — batches with low remaining quantity

---

### 3. Session & Authentication Middleware

#### [NEW] [config/session.php](file:///c:/xampp/htdocs/1st_term_proj_js/config/session.php)

- Start session securely
- `requireLogin()` redirect guard
- `requireAdmin()` role guard
- CSRF token generation/validation helper

---

### 4. Controllers (Request Handlers)

#### [MODIFY] [ItemController.php](file:///c:/xampp/htdocs/1st_term_proj_js/controllers/ItemController.php)

- Routes GET/POST for items CRUD
- Validates input, calls `Item` model, logs to `ActivityLog`

#### [MODIFY] [CategoryController.php](file:///c:/xampp/htdocs/1st_term_proj_js/controllers/CategoryController.php)

- Routes GET/POST for categories CRUD

#### [MODIFY] [UserController.php](file:///c:/xampp/htdocs/1st_term_proj_js/controllers/UserController.php)

- Handles user management (Admin only)
- Login/logout flow

#### [MODIFY] [ActivityLogController.php](file:///c:/xampp/htdocs/1st_term_proj_js/controllers/ActivityLogController.php)

- Read-only log rendering with pagination

#### [NEW] [controllers/BatchController.php](file:///c:/xampp/htdocs/1st_term_proj_js/controllers/BatchController.php)

- CRUD for batch/expiry records

---

### 5. AJAX Endpoints

#### [MODIFY] [ajax/auth.php](file:///c:/xampp/htdocs/1st_term_proj_js/ajax/auth.php)

- `POST`: login/logout, returns JSON `{success, message, role}`

#### [MODIFY] [ajax/items.php](file:///c:/xampp/htdocs/1st_term_proj_js/ajax/items.php)

- `GET`: list/search items with optional category filter
- `POST`: create/update/delete item (CSRF verified)

#### [MODIFY] [ajax/categories.php](file:///c:/xampp/htdocs/1st_term_proj_js/ajax/categories.php)

- CRUD categories, returns JSON

#### [MODIFY] [ajax/users.php](file:///c:/xampp/htdocs/1st_term_proj_js/ajax/users.php)

- CRUD users (Admin only), returns JSON

#### [MODIFY] [ajax/activity_log.php](file:///c:/xampp/htdocs/1st_term_proj_js/ajax/activity_log.php)

- `GET`: return recent logs as JSON for live-refresh widget

#### [NEW] [ajax/batches.php](file:///c:/xampp/htdocs/1st_term_proj_js/ajax/batches.php)

- `GET`: batch list with expiry filter
- `POST`: create/update/delete batch

#### [NEW] [ajax/dashboard.php](file:///c:/xampp/htdocs/1st_term_proj_js/ajax/dashboard.php)

- `GET`: returns aggregated metrics JSON (total products, total value, low stock count, near-expiry count, category stock chart data)

---

### 6. Views (PHP Templates)

#### [MODIFY] [views/layout.php](file:///c:/xampp/htdocs/1st_term_proj_js/views/layout.php)

Master layout with:

- `<head>`: Bootstrap 5 CDN, Bootstrap Icons CDN, Chart.js CDN, Google Font (Inter), custom CSS links
- **Sidebar** (dark charcoal `#1e2330`):
  - Logo + "InvControl System" title
  - User avatar + name + role badge
  - Nav links: Dashboard, Product Management, Categories, Activity Logs, Expiry & Batch Tracking, User Management, Reports
  - Active state highlighting
- **Top Navbar** (white, sticky):
  - Hamburger sidebar toggle
  - Quick search bar (SKU / Item Name)
  - Notification bell with red badge (low stock + near-expiry count)
  - Dark/Light theme toggle button
  - User dropdown (profile, logout)
- `<main>` content slot
- Footer
- `<script>` section: Bootstrap JS, Chart.js init, AJAX calls

#### [MODIFY] [views/header.php](file:///c:/xampp/htdocs/1st_term_proj_js/views/header.php)

- Standalone `<head>` partial (for the login page)

#### [MODIFY] [views/footer.php](file:///c:/xampp/htdocs/1st_term_proj_js/views/footer.php)

- Footer partial + closing scripts

#### [MODIFY] [views/dashboard.php](file:///c:/xampp/htdocs/1st_term_proj_js/views/dashboard.php)

The main dashboard content:

- **Page Header**: "Dashboard & Inventory Overview" + breadcrumb "Home / Dashboard"
- **4 Metric Cards** (top row):
  - 🟦 Teal — Total Products (`COUNT(items)`)
  - 🟩 Green — Total Inventory Value (`SUM(price*qty)`)
  - 🟨 Amber — Low Stock Alert count
  - 🟥 Red — Near Expiry Alert count (batches expiring ≤30 days)
- **Two-column section**:
  - Left: Bar chart — Stock Levels by Category (Chart.js, pulled via AJAX from `ajax/dashboard.php`)
  - Right: Recent Inventory Activity Log table (Time, User, Action, Item, Qty Before→After, AJAX status badges, auto-refreshes every 30s)
- **Bottom**: Batch & Expiry Watchlist DataTable (SKU, Item, Batch No., Expiry Date, Qty Remaining, Status Badge) with inline search + category filter

#### [NEW] [views/login.php](file:///c:/xampp/htdocs/1st_term_proj_js/views/login.php)

- Standalone centered login card (not using sidebar layout)
- Username/password fields, CSRF token, submit button
- Error flash messages

#### [MODIFY] [views/items.php](file:///c:/xampp/htdocs/1st_term_proj_js/views/items.php)

- Product Management CRUD page
- Bootstrap table with search/filter, Add/Edit/Delete modals (AJAX-powered)
- Columns: SKU, Name, Category, Price, Qty, Low Stock Threshold, Actions

#### [MODIFY] [views/categories.php](file:///c:/xampp/htdocs/1st_term_proj_js/views/categories.php)

- Category list with inline add/edit/delete

#### [MODIFY] [views/activity_log.php](file:///c:/xampp/htdocs/1st_term_proj_js/views/activity_log.php)

- Full activity log table with pagination + filters (user, action type, date range)

#### [NEW] [views/batches.php](file:///c:/xampp/htdocs/1st_term_proj_js/views/batches.php)

- Batch & Expiry full management page
- Add batch modal (item, batch no., expiry date, qty)
- Expiry status computed badges

#### [MODIFY] [views/users.php](file:///c:/xampp/htdocs/1st_term_proj_js/views/users.php)

- User management (Admin only)
- Table + modal for create/edit/delete with role selector

#### [NEW] [views/reports.php](file:///c:/xampp/htdocs/1st_term_proj_js/views/reports.php)

- Summary reports: low stock report, expiry report, activity summary

---

### 7. Frontend Assets

#### [NEW] [public/css/style.css](file:///c:/xampp/htdocs/1st_term_proj_js/public/css/style.css)

Core styles:

- CSS custom properties: color palette (charcoal sidebar `#1e2330`, teal `#20c9a6`, accent blues)
- Sidebar width, collapse animation
- Metric card styles (gradient backgrounds, icon sizing)
- Table styles (zebra, hover, badge variants)
- Dark mode override class `.dark-mode`
- Micro-animations: card hover lift, sidebar link hover

#### [NEW] [public/css/bootstrap-overrides.css](file:///c:/xampp/htdocs/1st_term_proj_js/public/css/bootstrap-overrides.css)

- Custom Bootstrap component overrides matching the design system

#### [NEW] [public/js/app.js](file:///c:/xampp/htdocs/1st_term_proj_js/public/js/app.js)

- Sidebar toggle (collapse/expand)
- Dark/light theme toggle (localStorage persistence)
- AJAX helper function (GET/POST with CSRF)
- Notification badge fetch (polls `ajax/dashboard.php` every 60s)
- Dashboard chart initialization (Chart.js bar chart)
- Activity log auto-refresh (every 30s)
- Batch watchlist search/filter

#### [NEW] [public/js/main.js](file:///c:/xampp/htdocs/1st_term_proj_js/public/js/main.js)

- CRUD modal handlers for Items, Categories, Users, Batches
- Form validation
- Toast notification system (Bootstrap toasts)
- Confirmation dialogs (Bootstrap modals)

---

### 8. Application Entry Point

#### [MODIFY] [index.php](file:///c:/xampp/htdocs/1st_term_proj_js/index.php)

- Front controller / router
- Parses `?page=` query param to route to correct view
- Requires `config/session.php`, guards with `requireLogin()`
- Routes: `dashboard`, `items`, `categories`, `activity_log`, `batches`, `users`, `reports`
- Default: redirect to `login` if not authenticated, `dashboard` if authenticated

---

## Visual Design System

| Element         | Value                                       |
| --------------- | ------------------------------------------- |
| Sidebar bg      | `#1e2330` (Dark Charcoal)                   |
| Sidebar text    | `#a8b2d8`                                   |
| Active nav link | `#ffffff` + left border `#20c9a6` (teal)    |
| Top navbar      | `#ffffff` with shadow                       |
| Page bg         | `#f0f2f5` (Light Gray)                      |
| Card bg         | `#ffffff`                                   |
| Teal card       | `linear-gradient(135deg, #1abc9c, #16a085)` |
| Green card      | `linear-gradient(135deg, #2ecc71, #27ae60)` |
| Amber card      | `linear-gradient(135deg, #f39c12, #e67e22)` |
| Red card        | `linear-gradient(135deg, #e74c3c, #c0392b)` |
| Font            | Inter (Google Fonts)                        |
| Icons           | Bootstrap Icons 1.11                        |
| Charts          | Chart.js 4.x                                |

---

## Build Order (Execution Sequence)

1. `config/db.php` — foundation dependency
2. `config/session.php` — auth middleware
3. `classes/` — all model classes
4. `index.php` — front controller/router
5. `views/login.php` — entry gate (login page)
6. `views/layout.php` — master layout (sidebar + navbar)
7. `public/css/style.css` + `bootstrap-overrides.css` — design system
8. `views/dashboard.php` + `ajax/dashboard.php` — main dashboard
9. `public/js/app.js` — sidebar toggle, charts, dark mode, AJAX refresh
10. `views/items.php` + `ajax/items.php` + controllers — Product CRUD
11. `views/categories.php` + `ajax/categories.php` — Category CRUD
12. `views/activity_log.php` + `ajax/activity_log.php` — Logs
13. `views/batches.php` + `ajax/batches.php` + `classes/Batch.php` — Batch/Expiry
14. `views/users.php` + `ajax/users.php` — User Management
15. `views/reports.php` — Reports page
16. `public/js/main.js` — CRUD modals, toasts, validation

---

## Verification Plan

### Manual Verification Steps

1. Visit `http://localhost/1st_term_proj_js/` — should redirect to login page
2. Login with seeded admin credentials — should redirect to dashboard
3. Verify all 4 metric cards display real data from MySQL
4. Verify bar chart renders with category stock data
5. Verify activity log table populates and auto-refreshes
6. Verify Batch & Expiry Watchlist with correct status badges
7. Test Add/Edit/Delete for Items, Categories, Users, Batches
8. Test sidebar navigation to all pages
9. Test dark/light mode toggle persistence
10. Test low stock notification badge updates
11. Test Employee role restrictions (cannot access User Management)
12. Verify CSRF protection on all forms
13. Test responsive layout at mobile breakpoints
