# Implementation Plan - Phase 4: Dashboard UI & Aggregated Data

This phase builds the interactive main dashboard for the **InvControl** Inventory Management System. It introduces real-time metric cards, a Chart.js bar chart for category stock distribution, a live activity feed, a batch expiry watchlist, and AJAX polling for live updates.

## User Review Required

> [!NOTE]
> **Chart.js CDN Dependency**: Chart.js version 4 (`https://cdn.jsdelivr.net/npm/chart.js`) will be included in `views/header.php` to enable bar chart rendering across dashboard views.
> **Polling Interval**: Dashboard updates will automatically poll `ajax/dashboard.php` every 30 seconds to keep metrics and recent activity updated without page reloads.

## Proposed Changes

### Backend Models

#### [MODIFY] [Item.php](file:///c:/xampp/htdocs/1st_term_proj_js/classes/Item.php)
- Implement PDO initialization in `__construct()`.
- Add metric aggregation methods:
  - `getTotalProducts()`: Returns total active products count (`is_deleted = 0`).
  - `getTotalInventoryValue()`: Returns total inventory value `SUM(price * quantity)`.
  - `getLowStockCount()`: Returns count of active items where `quantity <= low_stock_threshold`.
  - `getNearExpiryCount($days = 30)`: Returns count of batches expiring within the threshold.
  - `getStockByCategory()`: Returns category names and total item stock quantities formatted for Chart.js.
  - `getExpiringBatches($limit = 5)`: Returns watchlist of batches expiring soon with item SKU, name, batch number, quantity, and expiration status.

#### [MODIFY] [ActivityLog.php](file:///c:/xampp/htdocs/1st_term_proj_js/classes/ActivityLog.php)
- Implement PDO initialization in `__construct()`.
- Add `getRecentLogs($limit = 10)` method joining `activity_log`, `users`, and `items` tables to return formatted activity logs (user name, action type, item name, quantity change, created timestamp).

---

### AJAX Endpoint

#### [NEW] [dashboard.php](file:///c:/xampp/htdocs/1st_term_proj_js/ajax/dashboard.php)
- Require user authentication via `requireLogin()`.
- Return JSON payload containing:
  - `metrics`: Total products, total value, low stock alerts, near expiry count.
  - `chart`: Category labels and corresponding stock quantity arrays.
  - `recent_activity`: Array of recent 10 activity log entries.
  - `expiring_batches`: Array of batch expiry watchlist entries.

---

### Frontend & Dashboard Views

#### [MODIFY] [header.php](file:///c:/xampp/htdocs/1st_term_proj_js/views/header.php)
- Include `<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>` CDN link for Chart.js charting library.

#### [MODIFY] [dashboard.php](file:///c:/xampp/htdocs/1st_term_proj_js/views/dashboard.php)
- Structure Top Row: 4 Metric Cards with element IDs (`#metricTotalProducts`, `#metricTotalValue`, `#metricLowStock`, `#metricNearExpiry`).
- Structure Middle Row:
  - Left Column (2/3 width): Card housing `<canvas id="categoryStockChart"></canvas>` for the category stock bar chart.
  - Right Column (1/3 width): Card housing "Recent Activity" table with `#recentActivityTableBody`.
- Structure Bottom Row: Card housing "Batch & Expiry Watchlist" table with `#expiryWatchlistTableBody`.

#### [MODIFY] [app.js](file:///c:/xampp/htdocs/1st_term_proj_js/public/js/app.js)
- Add dashboard initialization logic when `#categoryStockChart` is present on the page:
  - `fetchDashboardData()`: Perform fetch GET request to `ajax/dashboard.php`.
  - Update metric card counters with formatted numbers / currency.
  - Render and update Chart.js Bar Chart instance with smooth transitions.
  - Dynamic table population for Recent Activity and Expiry Watchlist with badge styling.
  - Initialize 30-second interval polling (`setInterval`).

## Verification Plan

### Automated Tests
- Syntax check PHP files using `php -l`:
  - `php -l classes/Item.php`
  - `php -l classes/ActivityLog.php`
  - `php -l ajax/dashboard.php`
  - `php -l views/dashboard.php`

### Manual Verification
- Access `index.php?page=dashboard` in browser and confirm:
  1. The 4 metric cards load with accurate aggregated counts and total currency values.
  2. The Chart.js category stock bar chart renders properly.
  3. The Recent Activity table populates with recent log actions.
  4. The Batch & Expiry Watchlist renders upcoming batch expirations.
  5. Polling triggers every 30 seconds to fetch updated metrics without console errors or layout glitches.
