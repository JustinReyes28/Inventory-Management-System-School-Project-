# Fix Mobile & Tablet Responsive Sidebar Layout Clipping Issue

## Problem Summary
In responsive viewports (< 992px width, such as 768px tablet mode), the dashboard content (specifically the top metric cards "Total Items" and "Low Stock Alerts") is obscured on the left side by the fixed sidebar overlay when opened, or gets cut off due to layout state conflicts between `sidebar-collapsed`, `sidebar-open`, and fixed CSS dimensions.

## Root Cause Analysis
1. **Z-Index and Drawer Overlay Behavior**: At `< 992px`, `#sidebar` uses `position: fixed` with `transform: translateX(-100%)` and `z-index: 1040`. When `sidebar-open` is toggled, it overlays the main content area (which has `margin-left: 0 !important`). Without clear offcanvas z-index layering and proper backdrop interaction, the drawer obscures content without a distinct visual container boundary or auto-dismiss behavior on viewport changes.
2. **Text & Display Rule Conflicts**: In `public/css/style.css` (lines 466-475), hiding text elements (`.sidebar-brand-text`, `.user-info`, `.nav-text`) under `@media (max-width: 992px)` clashes with `body.sidebar-collapsed` rules. This can cause text to hide/show unpredictably depending on local storage flags (`inv_sidebar_collapsed`) saved during desktop usage.
3. **Resize Breakpoint Handling**: In `public/js/app.js`, when transitioning across the `992px` boundary during window resize or responsive DevTools toggling, body classes (`sidebar-open`, `sidebar-collapsed`) are not synchronized cleanly, leading to stale states.

---

## User Review Required

> [!IMPORTANT]
> **Mobile Drawer Design Choice**: Under 992px width, the sidebar operates strictly as an offcanvas slide-over drawer with a semi-transparent backdrop. Clicking anywhere outside the sidebar or clicking a link will automatically dismiss the drawer.

---

## Open Questions

> [!NOTE]
> No critical open questions remain. The standard offcanvas behavior will be applied consistently across all pages.

---

## Proposed Changes

### Stylesheets & Layout

#### [MODIFY] [style.css](file:///c:/xampp/htdocs/1st_term_proj_js/public/css/style.css)
- Refactor `@media (max-width: 992px)` responsive rules:
  - Enforce strictly that `#sidebar` acts as a full-height offcanvas drawer (`width: 260px`, `z-index: 1050`, high elevation shadow).
  - Explicitly reset `.sidebar-brand-text`, `.user-info`, `.nav-text` display rules so text is always fully legible inside the offcanvas drawer when opened on mobile/tablet.
  - Ensure `#content-wrapper` has `margin-left: 0 !important` and `width: 100%` across mobile/tablet viewports so main dashboard grid cards fill the full screen width when the sidebar drawer is closed.
  - Correct `.sidebar-backdrop` z-index (`1040`) so it correctly sits directly behind the open drawer (`1050`) and covers the entire viewport.

### Frontend Logic

#### [MODIFY] [app.js](file:///c:/xampp/htdocs/1st_term_proj_js/public/js/app.js)
- Update window resize listener and initialization logic:
  - Automatically remove `sidebar-collapsed` when window width is `< 992px`.
  - Close `sidebar-open` and hide backdrop whenever window is resized across the 992px breakpoint.
  - Ensure backdrop click handler and route change links reliably execute `closeSidebar()`.

---

## Verification Plan

### Automated Verification
- Code syntax inspection on modified CSS and JavaScript files.

### Manual Verification
1. **Responsive Viewport Testing (768px)**:
   - Set browser width to 768px (Tablet view).
   - Verify that by default, the sidebar is completely hidden (`translateX(-100%)`) and all 4 metric cards ("Total Items", "Total Value", "Low Stock Alerts", "Expiring Batches") are completely visible across the grid.
2. **Offcanvas Drawer Toggle**:
   - Click the hamburger toggle button (`#sidebarToggle`).
   - Confirm the sidebar slides in from the left over the backdrop cleanly with full text labels displayed.
   - Click the backdrop (`#sidebarBackdrop`) and verify the drawer smoothly slides out and closes.
