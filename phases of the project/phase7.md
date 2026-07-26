Phase 7: User Management & Role-Based Access Control
Objective: Allow Admins to manage users and enforce strict role-based restrictions across the app.
Files to Create/Modify:
[MODIFY] classes/User.php (Add full CRUD)
[NEW] controllers/UserController.php
[NEW] ajax/users.php
[NEW] views/users.php
[MODIFY] index.php & [MODIFY] views/layout.php (Enforce RBAC)
Detailed Instructions for AI:
User CRUD: Implement createUser, updateUser, deleteUser in User.php. Ensure passwords are hashed on create/update. Prevent deleting the last admin.
RBAC Enforcement:
In index.php, if $page == 'users', call requireAdmin().
In views/layout.php, wrap the "User Management" sidebar link in a PHP if ($\_SESSION['role'] === 'admin') check so employees can't even see the link.
Views & AJAX: Build views/users.php with a table and modals. The edit modal should include a dropdown for Roles (Admin/Employee). Wire up ajax/users.php.
Verification Milestone:
Log in as Admin, create an "Employee" user. Log out, log in as Employee. Verify the "User Management" link is hidden and accessing ?page=users directly redirects to the dashboard or shows a 403 error.
