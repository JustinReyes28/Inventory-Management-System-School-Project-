# Phase 6: Batch, Expiry Tracking & Activity Logs

## Overview

Phase 6 brings two fully functional modules to the inventory system:

1. **Batch Management** — Full CRUD for product batches with expiry-date tracking. Each batch row displays a dynamic color-coded status badge (Expired / Near Expiry / Safe) computed from `DATEDIFF` against today's date. A modal form allows creating and editing batches.
2. **Activity Log Viewer** — The existing `ActivityLog` class is extended to support server-side pagination and multi-field filtering (user, action type, date range). The view renders a full paginated table with dropdown filters at the top and page navigation at the bottom.

Both modules follow the same **Controller → AJAX endpoint → View** pattern already established by Items and Categories.

---

## Current State

| File | Status | Notes |
|---|---|---|
| `classes/Batch.php` | ❌ Missing | Must be created from scratch |
| `classes/ActivityLog.php` | ✅ Exists | Has `log()` and `getRecentLogs()` only — needs `getAll()` with pagination/filtering |
| `controllers/BatchController.php` | ❌ Missing | Must be created |
| `controllers/ActivityLogController.php` | ⚠️ Stub | File exists but is empty (2-line comment only) |
| `ajax/batches.php` | ❌ Missing | Must be created |
| `ajax/activity_log.php` | ⚠️ Stub | File exists but is empty — must be fully implemented |
| `views/batches.php` | ⚠️ Placeholder | Shows a static info banner only |
| `views/activity_log.php` | ⚠️ Placeholder | Shows a static info banner only |

The database schema is already complete — the `batches` and `activity_log` tables exist with the correct columns and foreign keys.

---

## Proposed Changes

### 1. Model Layer — `classes/`

#### [NEW] [Batch.php](file:///c:/xampp/htdocs/1st_term_proj_js/classes/Batch.php)

Full CRUD model backed by the existing `batches` table (`id`, `item_id`, `batch_number`, `quantity`, `expiry_date`, `created_at`).

Methods to implement:

| Method | Signature | Description |
|---|---|---|
| `getAll` | `(?int $itemId): array` | Fetch all batches, optionally filtered by item. JOINs `items.name`. Computes `status` via `DATEDIFF(expiry_date, CURDATE())`. |
| `getNearExpiry` | `(int $days = 30): array` | Returns batches expiring within N days (not already expired). Used for dashboard alerts. |
| `getById` | `(int $id): ?array` | Fetch single batch. |
| `create` | `(array $data): int\|false` | Insert new batch, return new ID. |
| `update` | `(int $id, array $data): bool` | Update batch fields. |
| `delete` | `(int $id): bool` | Hard delete a batch row. |

**Status logic (computed in SQL):**
```sql
CASE
  WHEN DATEDIFF(expiry_date, CURDATE()) < 0  THEN 'Expired'
  WHEN DATEDIFF(expiry_date, CURDATE()) <= 30 THEN 'Near Expiry'
  ELSE 'Safe'
END AS status
```

#### [MODIFY] [ActivityLog.php](file:///c:/xampp/htdocs/1st_term_proj_js/classes/ActivityLog.php)

Add two new methods alongside the existing `log()` and `getRecentLogs()`:

| Method | Signature | Description |
|---|---|---|
| `getAll` | `(int $page, int $limit, ?int $userId, ?string $action, ?string $dateFrom, ?string $dateTo): array` | Paginated + filtered log fetch with `LIMIT`/`OFFSET`. |
| `countAll` | `(?int $userId, ?string $action, ?string $dateFrom, ?string $dateTo): int` | Returns total row count for the same filters (used to compute total pages). |

---

### 2. Controller Layer — `controllers/`

#### [NEW] [BatchController.php](file:///c:/xampp/htdocs/1st_term_proj_js/controllers/BatchController.php)

Mirrors the structure of `ItemController.php`.

| Method | Description |
|---|---|
| `listBatches(?int $itemId)` | Delegates to `Batch::getAll()` |
| `getBatch(int $id)` | Delegates to `Batch::getById()` |
| `createBatch(array $data, ?int $userId)` | Validates, creates, logs to `activity_log` |
| `updateBatch(int $id, array $data, ?int $userId)` | Validates, updates, logs |
| `deleteBatch(int $id, ?int $userId)` | Deletes, logs |
| `validateBatchData(array $data)` | Private validator — checks `item_id`, `batch_number`, `quantity`, `expiry_date` |

#### [MODIFY] [ActivityLogController.php](file:///c:/xampp/htdocs/1st_term_proj_js/controllers/ActivityLogController.php)

Replace the stub with a full implementation:

| Method | Description |
|---|---|
| `listLogs(int $page, int $limit, ...)` | Calls `ActivityLog::getAll()`, returns data + pagination metadata (total, totalPages, currentPage) |

---

### 3. AJAX Endpoints — `ajax/`

#### [NEW] [batches.php](file:///c:/xampp/htdocs/1st_term_proj_js/ajax/batches.php)

Follows the exact structure of `ajax/items.php`:
- `requireLogin()` + CSRF validation on POST
- **GET actions:** `list` (optional `?item_id=`), `get` (`?id=`)
- **POST actions:** `create`, `update`, `delete`

#### [MODIFY] [activity_log.php](file:///c:/xampp/htdocs/1st_term_proj_js/ajax/activity_log.php)

Replace the stub:
- **GET action:** `list` with query params `page`, `limit`, `user_id`, `action`, `date_from`, `date_to`
- Returns `{ success, data: [...], pagination: { total, totalPages, currentPage, limit } }`

---

### 4. View Layer — `views/`

#### [MODIFY] [batches.php](file:///c:/xampp/htdocs/1st_term_proj_js/views/batches.php)

Replace the placeholder with a full interactive view:

- **Header bar**: Title, subtitle, "New Batch" button (opens modal)
- **Filter bar**: Item dropdown (populated via AJAX from items list)
- **Table** columns: `#`, `Batch No.`, `Item`, `Quantity`, `Expiry Date`, `Status`, `Created At`, `Actions`
- **Status badges** using Tailwind classes:
  - 🔴 `Expired` → `bg-red-100 text-red-700`
  - 🟡 `Near Expiry` → `bg-amber-100 text-amber-700`
  - 🟢 `Safe` → `bg-emerald-100 text-emerald-700`
- **Batch modal** (Add/Edit): Fields — Item (dropdown), Batch Number, Quantity, Expiry Date
- **Empty state** and **loading skeleton** rows consistent with Items view
- All CRUD wired via Fetch API to `ajax/batches.php`

#### [MODIFY] [activity_log.php](file:///c:/xampp/htdocs/1st_term_proj_js/views/activity_log.php)

Replace the placeholder with a full paginated log viewer:

- **Filter bar** at top: User dropdown, Action Type dropdown, Date From, Date To, "Apply Filters" button, "Reset" link
- **Table** columns: `#`, `User`, `Item`, `Action`, `Old Qty`, `New Qty`, `Description`, `Timestamp`
- **Action badges** with color coding (e.g. `create` → teal, `delete` → red, `stock_in` → green, `stock_out` → amber, `update` → blue)
- **Pagination controls** at the bottom: Previous / page numbers / Next — built in vanilla JS
- Loading state while fetching
- All data fetched via `ajax/activity_log.php?action=list&page=1&...`

---

## Verification Plan

### Manual Testing Checklist

1. **Batches — Create**
   - Add a batch with `expiry_date` in the past → badge renders **Expired** (red)
   - Add a batch with `expiry_date` within 30 days → badge renders **Near Expiry** (amber)
   - Add a batch with a far-future `expiry_date` → badge renders **Safe** (green)

2. **Batches — Edit/Delete**
   - Edit a Safe batch's expiry date to the past → badge updates to Expired on reload
   - Delete a batch → row disappears from table, no orphan data

3. **Batches — Item Filter**
   - Select a specific item in the filter dropdown → table shows only that item's batches

4. **Activity Log — Pagination**
   - Navigate through multiple pages → data changes correctly, page indicator updates
   - Confirm total count matches number of entries in the DB

5. **Activity Log — Filters**
   - Filter by Action Type "delete" → only delete entries shown
   - Filter by Date From/To range → only entries within range shown
   - Combine User + Action filter → results respect both constraints
   - Reset filters → all logs load again

6. **Security**
   - POST to `ajax/batches.php` without CSRF token → `403` response returned
   - Unauthenticated GET to AJAX endpoints → redirected to login

---

## Open Questions

> [!IMPORTANT]
> **Batch Number Format**: Should `batch_number` be free-text (e.g. "LOT-001") or auto-generated (e.g. `BATCH-YYYYMMDD-{id}`)? The current DB schema has `VARCHAR(50)`. The plan assumes **free-text input**, but an auto-generate option with a manual override could be added.

> [!NOTE]
> **Activity Log — User Filter Source**: The User dropdown in the filters needs a list of users. This will be fetched from the existing `ajax/users.php` endpoint (currently a stub). If that endpoint is not ready, the user filter will be temporarily omitted or the user list will be inline-fetched from the DB within the activity log endpoint.
