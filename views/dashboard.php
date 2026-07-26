<?php
// Dashboard View Template
?>
<div class="row g-4 mb-4">
    <!-- Total Items Metric Card -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card-metric bg-teal-gradient">
            <div class="d-flex flex-column">
                <span class="fs-7 text-white-50 text-uppercase fw-semibold mb-1">Total Items</span>
                <h2 class="fw-bold mb-0">1,248</h2>
            </div>
            <i class="bi bi-box-seam metric-icon"></i>
        </div>
    </div>

    <!-- Total Value Metric Card -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card-metric bg-green-gradient">
            <div class="d-flex flex-column">
                <span class="fs-7 text-white-50 text-uppercase fw-semibold mb-1">Total Value</span>
                <h2 class="fw-bold mb-0">$48,250</h2>
            </div>
            <i class="bi bi-currency-dollar metric-icon"></i>
        </div>
    </div>

    <!-- Low Stock Metric Card -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card-metric bg-amber-gradient">
            <div class="d-flex flex-column">
                <span class="fs-7 text-white-50 text-uppercase fw-semibold mb-1">Low Stock Alerts</span>
                <h2 class="fw-bold mb-0">14</h2>
            </div>
            <i class="bi bi-exclamation-triangle metric-icon"></i>
        </div>
    </div>

    <!-- Expiring Soon Metric Card -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card-metric bg-red-gradient">
            <div class="d-flex flex-column">
                <span class="fs-7 text-white-50 text-uppercase fw-semibold mb-1">Expiring Batches</span>
                <h2 class="fw-bold mb-0">6</h2>
            </div>
            <i class="bi bi-clock-history metric-icon"></i>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-12 col-lg-8">
        <div class="card card-custom p-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h6 class="fw-bold mb-0">Recent Inventory Activity</h6>
                <a href="index.php?page=activity_log" class="text-decoration-none fs-7 text-teal fw-semibold">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>User</th>
                            <th>Action</th>
                            <th>Item</th>
                            <th>Qty Change</th>
                            <th>Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><span class="fw-semibold">Admin</span></td>
                            <td><span class="badge bg-success">Stock In</span></td>
                            <td>Wireless Keyboard K380</td>
                            <td>+50</td>
                            <td class="text-muted fs-7">Just now</td>
                        </tr>
                        <tr>
                            <td><span class="fw-semibold">Admin</span></td>
                            <td><span class="badge bg-danger">Stock Out</span></td>
                            <td>Ergonomic Mouse M570</td>
                            <td>-5</td>
                            <td class="text-muted fs-7">10 mins ago</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="card card-custom p-4">
            <h6 class="fw-bold mb-3">System Quick Actions</h6>
            <div class="d-grid gap-2">
                <a href="index.php?page=items" class="btn btn-teal py-2">
                    <i class="bi bi-plus-circle me-2"></i> Add New Item
                </a>
                <a href="index.php?page=batches" class="btn btn-outline-secondary py-2">
                    <i class="bi bi-layers me-2"></i> Register New Batch
                </a>
            </div>
        </div>
    </div>
</div>
