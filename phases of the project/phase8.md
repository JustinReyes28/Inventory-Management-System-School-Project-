Phase 8: Reports, Polish, Dark Mode & Final Verification
Objective: Build the reports page, finalize the dark/light theme toggle, ensure mobile responsiveness, and do a final code review.
Files to Create/Modify:
[NEW] views/reports.php
[MODIFY] public/css/style.css (Dark mode overrides)
[MODIFY] public/js/app.js (Dark mode persistence)
Detailed Instructions for AI:
Reports Page: Create views/reports.php. Build summary cards/tables for: "Low Stock Report" (items below threshold), "Expiry Report" (batches expiring in 30/60/90 days), and "Activity Summary" (count of actions per user).
Dark Mode:
NO DARK MODE
Responsiveness: Ensure the sidebar turns into an offcanvas overlay on mobile screens (< 992px). Ensure DataTables scroll horizontally on small screens.
Verification Milestone:
Toggle dark mode, refresh the page (it should persist). Shrink the browser window to mobile size (verify sidebar behavior). Generate the reports and verify data accuracy.
