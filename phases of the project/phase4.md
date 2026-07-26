Phase 4: Dashboard UI & Aggregated Data
Objective: Build the main dashboard view with real-time metric cards, a Chart.js bar chart, and a live activity feed.
Files to Create/Modify:
[NEW] views/dashboard.php
[NEW] ajax/dashboard.php
[MODIFY] classes/Item.php (Add metric methods)
[MODIFY] classes/ActivityLog.php (Add recent logs method)
[MODIFY] public/js/app.js (Add Chart.js and AJAX polling)
Detailed Instructions for AI:
Model Methods:
In Item.php: Add getTotalProducts(), getTotalInventoryValue(), getLowStockCount(), and getStockByCategory() (returns array for Chart.js).
In ActivityLog.php: Add getRecentLogs($limit = 10) joining users and items.
ajax/dashboard.php: Create an endpoint that calls the above model methods and returns a JSON response containing all metrics and chart data. Ensure it requires login.
views/dashboard.php:
Top Row: 4 metric cards using the gradient colors defined in CSS (Total Products, Total Value, Low Stock, Near Expiry).
Middle Row: Left column for a <canvas> element for the Bar Chart. Right column for a "Recent Activity" table.
Bottom Row: "Batch & Expiry Watchlist" DataTable (SKU, Item, Batch, Expiry, Status).
public/js/app.js:
Fetch data from ajax/dashboard.php on load.
Initialize Chart.js bar chart using the fetched category data.
Populate the recent activity table.
Set an interval to poll ajax/dashboard.php every 30 seconds to update the activity table and notification badges.
Verification Milestone:
The dashboard loads with 4 populated metric cards. The bar chart renders correctly. The activity log updates automatically.
