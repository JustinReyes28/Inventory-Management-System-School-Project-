Phase 5: Product & Category Management (CRUD)
Objective: Implement full Create, Read, Update, Delete functionality for Items and Categories using AJAX and Tailwind CSS Modals.
Files to Create/Modify:
[MODIFY] classes/Item.php, [MODIFY] classes/Category.php (Full CRUD methods)
[NEW] controllers/ItemController.php, [NEW] controllers/CategoryController.php
[NEW] ajax/items.php, [NEW] ajax/categories.php
[NEW] views/items.php, [NEW] views/categories.php
[NEW] public/js/main.js (CRUD handlers)
Detailed Instructions for AI:
Models & Controllers: Implement standard CRUD methods in Models. Controllers should handle validation, call models, log actions to ActivityLog, and return JSON responses.
AJAX Endpoints:
ajax/items.php: Handle GET (list/search/filter) and POST (create/update/delete). Validate CSRF token on POST.
ajax/categories.php: Same structure for categories.
Views:
views/items.php: Tailwind CSS Data Table with search/filter. Include "Add Item" button. Create hidden Tailwind CSS Modals for Add/Edit forms.
views/categories.php: Similar table and modals for categories.
public/js/main.js:
Write functions to open modals, populate edit forms with existing data, and handle form submissions via fetch().
Implement a Toast notification system to show success/error messages after AJAX calls.
Handle table re-rendering after successful CRUD operations.
Verification Milestone:
Add, edit, and delete an item and a category. Verify the database updates, the activity log records the change, and the UI updates without a page reload.
