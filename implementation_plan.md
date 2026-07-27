# Bootstrap → Tailwind CSS System-Wide Refactor

Migrate the InvControl Inventory Management System from Bootstrap 5 to Tailwind CSS v3 (CDN). The visual design, dark-mode toggle, sidebar collapse behavior, and all page layouts must be preserved 1-to-1 but expressed entirely in Tailwind utility classes. No Bootstrap CSS or JS will remain in the project after this refactor.

---

## User Review Required

> [!IMPORTANT]
> **Tailwind version**: This plan uses downloaded version of Tailwind

> [!WARNING]
> **Bootstrap Icons are kept**: Bootstrap 5's CSS framework is removed, but the **Bootstrap Icons** icon font (`bootstrap-icons`) will be retained via CDN because the entire icon system is already using it throughout all views. Swapping icons would be out of scope for this task.

> [!WARNING]
> **Bootstrap JS is removed**: The Bootstrap bundle JS (used for dropdowns and alerts) will be removed. Any Bootstrap JS-dependent behavior (dropdown menus, `data-bs-*` attributes, dismissible alerts) will be re-implemented in `app.js` with vanilla JS equivalents.

---

## Open Questions

> [!IMPORTANT]
> **Dark mode strategy**: The current system uses a CSS class `body.dark-mode` driven by `localStorage`. Tailwind's dark mode can work via `class` strategy (same pattern) — this will be used directly and is compatible with the existing `app.js` logic. The Tailwind config will include `darkMode: 'class'`.

---

## Proposed Changes

### 1. CDN / Asset Layer

#### [MODIFY] [header.php](file:///c:/xampp/htdocs/1st_term_proj_js/views/header.php)

- **Remove**: Bootstrap 5 CSS CDN link.
- **Add**: Tailwind CSS v3 Play CDN `<script>` tag with inline config block (sets `darkMode: 'class'`, custom colors: `accent-teal`, custom font family).
- **Keep**: Bootstrap Icons CDN, Google Fonts (Inter), and `public/css/style.css` link (repurposed for remaining custom CSS).
- **Remove**: `public/css/bootstrap-overrides.css` link (file will be deleted).

#### [MODIFY] [footer.php](file:///c:/xampp/htdocs/1st_term_proj_js/views/footer.php)

- **Remove**: Bootstrap 5 Bundle JS CDN `<script>` tag.
- **Keep**: `public/js/app.js` script tag.

---

### 2. CSS Layer

#### [MODIFY] [style.css](file:///c:/xampp/htdocs/1st_term_proj_js/public/css/style.css)

This file becomes a lean custom stylesheet that only handles:

- CSS custom properties (design tokens: `--sidebar-width`, gradients, etc.) used by custom component classes still needed.
- Sidebar layout (fixed positioning, width transitions) which are too stateful for pure utilities.
- NO DARKMODE
- Metric card gradient backgrounds (Tailwind's `bg-gradient-to-*` can handle this but the custom named gradients are cleaner as CSS variables).
- Sidebar collapse transition animations.

Anything Bootstrap-specific (`.btn-*`, `.form-control`, `.alert`, `.badge`, `.dropdown-menu`, etc.) will be **removed** and replaced inline in the views with Tailwind utilities.

#### [DELETE] bootstrap-overrides.css

`public/css/bootstrap-overrides.css` — this file is exclusively Bootstrap-targeted overrides and will be fully deleted.

---

### 3. JavaScript Layer

#### [MODIFY] [app.js](file:///c:/xampp/htdocs/1st_term_proj_js/public/js/app.js)

- **Sidebar toggle**: No change needed — already uses `body.classList.toggle('sidebar-collapsed')`.
- **Dark mode toggle**: Change class toggled from `dark-mode` to `dark` (Tailwind's `darkMode: 'class'` convention uses `dark` on the `<html>` element). The `localStorage` key and logic remain identical.
- **Dropdown menu**: Add a small vanilla JS handler to toggle a custom `hidden`/`block` class on the user dropdown, replacing Bootstrap's `data-bs-toggle="dropdown"`.
- **Dismissible alert**: Add a click handler for the alert close button in `login.php`, replacing `data-bs-dismiss="alert"`.

---

### 4. View Layer — All PHP Templates

#### [MODIFY] [layout.php](file:///c:/xampp/htdocs/1st_term_proj_js/views/layout.php)

Replace all Bootstrap utility classes with Tailwind equivalents across the entire sidebar and top navbar. Key mappings:

| Bootstrap                                            | Tailwind                                                     |
| ---------------------------------------------------- | ------------------------------------------------------------ |
| `d-flex align-items-center`                          | `flex items-center`                                          |
| `gap-3`                                              | `gap-3`                                                      |
| `d-none d-sm-block`                                  | `hidden sm:block`                                            |
| `d-none d-md-block`                                  | `hidden md:block`                                            |
| `position-relative`                                  | `relative`                                                   |
| `position-absolute top-0 start-100 translate-middle` | `absolute top-0 left-full -translate-x-1/2 -translate-y-1/2` |
| `btn btn-link text-body p-1`                         | `bg-transparent border-none text-current p-1 cursor-pointer` |
| `fw-semibold`                                        | `font-semibold`                                              |
| `mb-0`                                               | `mb-0`                                                       |
| `dropdown-menu dropdown-menu-end shadow-sm`          | Custom Tailwind dropdown panel                               |
| `dropdown-item text-danger`                          | Tailwind styled `<a>`                                        |
| `visually-hidden`                                    | `sr-only`                                                    |

The `data-bs-toggle="dropdown"` and `data-bs-dismiss` attributes will be removed; custom `id`-based JS will handle those interactions.

#### [MODIFY] [login.php](file:///c:/xampp/htdocs/1st_term_proj_js/views/login.php)

Replace all Bootstrap utility classes and component classes with Tailwind:

| Bootstrap Component                                           | Tailwind Equivalent                                                  |
| ------------------------------------------------------------- | -------------------------------------------------------------------- |
| `d-flex align-items-center justify-content-center min-vh-100` | `flex items-center justify-center min-h-screen`                      |
| `card border-0 shadow-lg p-4 p-md-5`                          | `rounded-2xl shadow-2xl p-8 md:p-12`                                 |
| `text-center mb-4`                                            | `text-center mb-6`                                                   |
| `alert alert-danger alert-dismissible fade show`              | Custom Tailwind alert div                                            |
| `btn-close`                                                   | Custom Tailwind `×` close button                                     |
| `form-label fw-semibold`                                      | `block font-semibold mb-1`                                           |
| `input-group` + `input-group-text`                            | `flex` wrapper with styled `<span>`                                  |
| `form-control`                                                | Tailwind `input` styled with `border`, `rounded`, `focus:ring`, etc. |
| `btn btn-teal w-100 py-2`                                     | Tailwind gradient button with `w-full py-2`                          |

#### [MODIFY] [dashboard.php](file:///c:/xampp/htdocs/1st_term_proj_js/views/dashboard.php)

Replace Bootstrap grid and utility classes:

| Bootstrap                                                | Tailwind                                                                                                 |
| -------------------------------------------------------- | -------------------------------------------------------------------------------------------------------- |
| `row g-4 mb-4`                                           | `grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-4`                                              |
| `col-12 col-sm-6 col-xl-3`                               | _(handled by parent grid)_                                                                               |
| `d-flex flex-column`                                     | `flex flex-col`                                                                                          |
| `fs-7 text-white-50 text-uppercase fw-semibold mb-1`     | `text-xs text-white/50 uppercase font-semibold mb-1`                                                     |
| `fw-bold mb-0`                                           | `font-bold mb-0`                                                                                         |
| `col-12 col-lg-8` / `col-12 col-lg-4`                    | `lg:col-span-2` / `lg:col-span-1` in a `lg:grid-cols-3`                                                  |
| `d-flex align-items-center justify-content-between mb-3` | `flex items-center justify-between mb-3`                                                                 |
| `table table-hover align-middle mb-0`                    | Tailwind-styled `<table>`                                                                                |
| `table-light` (`<thead>`)                                | `bg-gray-50 dark:bg-slate-700`                                                                           |
| `badge bg-success` / `badge bg-danger`                   | Tailwind `span` with `bg-green-500`/`bg-red-500`, `text-white`, `rounded-full`, `px-2 py-0.5`, `text-xs` |
| `d-grid gap-2`                                           | `flex flex-col gap-2`                                                                                    |
| `btn btn-outline-secondary py-2`                         | Tailwind outlined button                                                                                 |
| `text-teal`                                              | `text-teal-500`                                                                                          |

#### [MODIFY] [items.php](file:///c:/xampp/htdocs/1st_term_proj_js/views/items.php), [categories.php](file:///c:/xampp/htdocs/1st_term_proj_js/views/categories.php), [batches.php](file:///c:/xampp/htdocs/1st_term_proj_js/views/batches.php), [activity_log.php](file:///c:/xampp/htdocs/1st_term_proj_js/views/activity_log.php), [users.php](file:///c:/xampp/htdocs/1st_term_proj_js/views/users.php), [reports.php](file:///c:/xampp/htdocs/1st_term_proj_js/views/reports.php)

- Replace `card card-custom p-4` container with Tailwind equivalents.
- Replace `d-flex`, `align-items-center`, `justify-content-between`, `fw-bold`, `text-muted`, `fs-7`, `mb-*`, `btn btn-teal`, `alert alert-info`, `me-*` with Tailwind equivalents.
- `card-custom` custom class in CSS is replaced by a Tailwind-style card composition.

---

## Tailwind Custom Config (inline in `header.php`)

```html
<script>
  tailwind.config = {
    darkMode: "class",
    theme: {
      extend: {
        colors: {
          teal: {
            DEFAULT: "#20c9a6",
            hover: "#17a98b",
          },
        },
        fontFamily: {
          sans: ["Inter", "ui-sans-serif", "system-ui"],
        },
      },
    },
  };
</script>
```

---

## Verification Plan

### Manual Verification

1. Confirm **login page** renders correctly (glassmorphic card, gradient button, icon inputs, dismissible error).
2. Confirm **sidebar** shows correct active state, collapses on toggle button click, persists state after page reload.
3. Confirm that there is no **dark mode**
4. Confirm **dashboard** metric cards all show with correct gradient colors and hover lift.
5. Confirm **user dropdown** in the top navbar opens/closes correctly without Bootstrap JS.
6. Confirm all **placeholder views** (Items, Categories, Batches, etc.) render the card container and info alert correctly.
7. Check **responsive behavior** on mobile (sidebar off-canvas, hidden elements).
8. Open browser DevTools → check that **no Bootstrap CSS/JS** is loaded in the Network tab.
