# Phase 7: User Management & Role-Based Access Control

## Overview

This phase completes the **User Management** module by wiring up full CRUD operations (Create, Read, Update, Delete) for system users. It also enforces strict **Role-Based Access Control (RBAC)** — restricting the "Users" page and its sidebar link exclusively to Admin users. All scaffolding from earlier phases (stub files, RBAC guards in `index.php` and `layout.php`) is already in place; this phase fills in the business logic and builds the full UI.

---

## Current State Assessment

| File | Status | Notes |
|---|---|---|
| `classes/User.php` | ⚠️ Partial | Has `login()`, `getUserById()`, `getAll()` — missing `createUser`, `updateUser`, `deleteUser` |
| `controllers/UserController.php` | ❌ Empty | Only a comment stub |
| `ajax/users.php` | ⚠️ Partial | Only handles `GET /list` — no POST create/update/delete |
| `views/users.php` | ❌ Placeholder | Shows info banner only, no table, no modals |
| `index.php` | ✅ Done | `requireAdmin()` already called for `?page=users` |
| `views/layout.php` | ✅ Done | Sidebar link already wrapped in `if ($isAdmin)` |

---

## Proposed Changes

### 1. Model Layer

#### [MODIFY] [User.php](file:///c:/xampp/htdocs/1st_term_proj_js/classes/User.php)

Add three new methods to the existing `User` class:

- **`createUser(string $fullName, string $username, string $password, int $roleId): int|false`**
  - Hash password using `password_hash($password, PASSWORD_DEFAULT)`
  - Insert into `users` table with `full_name`, `username`, `password_hash`, `role_id`
  - Return the new user's `lastInsertId()` or `false` on failure

- **`updateUser(int $id, string $fullName, string $username, int $roleId, ?string $password): bool`**
  - Update `full_name`, `username`, `role_id`
  - If `$password` is non-empty, also update `password_hash`
  - Return `true` on success

- **`deleteUser(int $id): bool`**
  - Delete the user by ID
  - Return `true` on success

- **`countAdmins(): int`**
  - Returns the count of users with `role_id = 1` (Admin role)
  - Used to prevent deleting the last admin

- **`existsUsername(string $username, ?int $excludeId = null): bool`**
  - Checks for duplicate usernames
  - Accepts an optional `$excludeId` to allow updating without self-collision

- **`getRoles(): array`**
  - Fetches all rows from the `roles` table (`id`, `role_name`)
  - Used to populate the role dropdown in the modal

---

### 2. Controller Layer

#### [MODIFY] [UserController.php](file:///c:/xampp/htdocs/1st_term_proj_js/controllers/UserController.php)

Implement the full controller following the exact pattern of `CategoryController.php`:

- **`listUsers(): array`** — Returns all users via `User::getAll()`
- **`getUser(int $id): array`** — Returns a single user by ID
- **`getRoles(): array`** — Returns all roles for the dropdown
- **`createUser(array $data, ?int $actorId): array`**
  - Validates: `full_name`, `username`, `password` (required), `role_id`
  - Checks for duplicate username via `existsUsername()`
  - Calls `User::createUser()` and logs the action to `ActivityLog`
- **`updateUser(int $id, array $data, ?int $actorId): array`**
  - Validates all fields; `password` is optional on update
  - Checks for duplicate username (excluding self)
  - Calls `User::updateUser()` and logs the action
- **`deleteUser(int $id, ?int $actorId): array`**
  - Prevents deleting the currently logged-in user's own account
  - Calls `User::countAdmins()` — blocks deletion if it would remove the last admin
  - Calls `User::deleteUser()` and logs the action

---

### 3. AJAX Handler

#### [MODIFY] [ajax/users.php](file:///c:/xampp/htdocs/1st_term_proj_js/ajax/users.php)

Replace the current stub with a full handler, following `ajax/categories.php` pattern exactly:

- Require `requireLogin()` and `requireAdmin()` for all mutating (POST) actions
- Parse `$_GET['action']` for GET, and `action` from POST body / JSON for POST
- **GET actions:** `list`, `get?id=`, `roles`
- **POST actions (CSRF validated):** `create`, `update`, `delete`
- Dispatch to `UserController` methods, return `json_encode($response)`

---

### 4. View Layer

#### [MODIFY] [views/users.php](file:///c:/xampp/htdocs/1st_term_proj_js/views/users.php)

Replace the placeholder with a full feature page. Match the exact structure and CSS classes of `views/categories.php`:

**HTML Structure:**
- Page header with title "User Management" + "Add User" button (`btn-teal`)
- Search input (`userSearchInput`) to filter the table client-side
- Responsive table (`usersTableBody`) with columns: `#`, `Full Name`, `Username`, `Role`, `Created`, `Actions`
  - Role shown as a colored badge: teal for Admin, slate for Employee
  - Actions column: Edit button (pencil icon) + Delete button (trash icon)
- Loading spinner as the initial table state

**Add/Edit Modal (`userModal`):**
- Title changes between "Add User" / "Edit User"
- Fields: Full Name, Username, Password (required on create, optional on edit with placeholder hint), Role dropdown (populated from `ajax/users.php?action=roles`)
- Hidden `#userFormId` field, CSRF token hidden input
- Cancel + Save buttons

**Delete Confirmation Modal (`deleteUserModal`):**
- Warning icon, confirmation message with user's name
- Cancel + Delete (red) buttons

**JavaScript (`<script>` block at end of file):**
- On page load: `loadUsers()` → `fetch('ajax/users.php?action=list')` → render rows
- `openAddUserBtn` click → reset form, set modal title to "Add User", open modal
- Edit button click → fetch `ajax/users.php?action=get&id=X` → populate form, open modal
- Form `submit` → POST to `ajax/users.php` with action `create` or `update`
- Delete button click → open confirm modal → POST `action=delete`
- `userSearchInput` → filter table rows by full name / username
- Follow the exact same toast/alert pattern used in other views for success/error feedback

---

### 5. No Changes Required

| File | Reason |
|---|---|
| `index.php` | `requireAdmin()` already in place for `?page=users` |
| `views/layout.php` | Sidebar link already wrapped in `if ($isAdmin)` check |
| `config/session.php` | `requireAdmin()` already implemented |
| `inventory_system.sql` | Schema already has `users` and `roles` tables |

---

## Verification Plan

### Manual Test Steps

1. **As Admin:** Log in → navigate to `?page=users`
   - ✅ Sidebar "Users" link is visible
   - ✅ User table loads with all users
   - ✅ Can create a new "Employee" user (password is hashed)
   - ✅ Can edit user's name, username, role, or password
   - ✅ Cannot delete own account (error message shown)
   - ✅ Cannot delete the last admin (error message shown)
   - ✅ Activity log records all create/update/delete actions

2. **As Employee:** Log in
   - ✅ Sidebar "Users" link is **not visible**
   - ✅ Accessing `?page=users` directly shows 403 Forbidden
   - ✅ Posting to `ajax/users.php` with a mutating action returns a 403 error

3. **Session Verification Milestone (from phase7.md):**
   - Log in as Admin → create "Employee" user
   - Log out → log in as Employee
   - Confirm "User Management" link is hidden
   - Confirm direct URL `?page=users` redirects or shows 403
