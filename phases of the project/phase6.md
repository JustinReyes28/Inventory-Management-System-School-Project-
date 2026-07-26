Phase 6: Batch, Expiry Tracking & Activity Logs
Objective: Implement batch management with expiry calculations and the full paginated activity log viewer.
Files to Create/Modify:
[NEW] classes/Batch.php
[MODIFY] classes/ActivityLog.php (Add pagination)
[NEW] controllers/BatchController.php, [NEW] controllers/ActivityLogController.php
[NEW] ajax/batches.php, [NEW] ajax/activity_log.php
[NEW] views/batches.php, [NEW] views/activity_log.php
Detailed Instructions for AI:
Batch Logic: In classes/Batch.php, implement CRUD. Add getNearExpiry($days = 30) using MySQL DATEDIFF. Add logic to compute status (Expired, Near Expiry, Safe) based on the current date.
Activity Log: Update ActivityLog.php to support pagination (getAll($page, $limit)) and filtering by user/action/date.
Views:
views/batches.php: Table showing batches. Expiry dates should have color-coded badges (Red for expired, Amber for <30 days, Green for safe). Add batch modal.
views/activity_log.php: Full log table with pagination controls at the bottom and filter dropdowns at the top.
AJAX & Controllers: Wire up the endpoints to handle the specific queries (e.g., filtering batches by item, paginating logs).
Verification Milestone:
Create a batch with a past date (Expired) and a future date (Safe). Verify badges render correctly. Navigate through activity log pages and test filters.
