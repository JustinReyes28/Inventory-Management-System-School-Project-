<?php
// Dashboard View Template
?>
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-4">
    <!-- Total Items Metric Card -->
    <div class="card-metric bg-teal-gradient">
        <div class="flex flex-col">
            <span class="text-xs text-white/50 uppercase font-semibold mb-1">Total Items</span>
            <h2 class="font-bold mb-0 text-3xl">1,248</h2>
        </div>
        <i class="bi bi-box-seam metric-icon"></i>
    </div>

    <!-- Total Value Metric Card -->
    <div class="card-metric bg-green-gradient">
        <div class="flex flex-col">
            <span class="text-xs text-white/50 uppercase font-semibold mb-1">Total Value</span>
            <h2 class="font-bold mb-0 text-3xl">$48,250</h2>
        </div>
        <i class="bi bi-currency-dollar metric-icon"></i>
    </div>

    <!-- Low Stock Metric Card -->
    <div class="card-metric bg-amber-gradient">
        <div class="flex flex-col">
            <span class="text-xs text-white/50 uppercase font-semibold mb-1">Low Stock Alerts</span>
            <h2 class="font-bold mb-0 text-3xl">14</h2>
        </div>
        <i class="bi bi-exclamation-triangle metric-icon"></i>
    </div>

    <!-- Expiring Soon Metric Card -->
    <div class="card-metric bg-red-gradient">
        <div class="flex flex-col">
            <span class="text-xs text-white/50 uppercase font-semibold mb-1">Expiring Batches</span>
            <h2 class="font-bold mb-0 text-3xl">6</h2>
        </div>
        <i class="bi bi-clock-history metric-icon"></i>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
    <div class="lg:col-span-2">
        <div class="card-custom p-4">
            <div class="flex items-center justify-between mb-3">
                <h6 class="font-bold mb-0">Recent Inventory Activity</h6>
                <a href="index.php?page=activity_log" class="no-underline text-xs text-teal-500 font-semibold hover:text-teal-600">View All</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="px-4 py-3 font-semibold text-slate-700">User</th>
                            <th class="px-4 py-3 font-semibold text-slate-700">Action</th>
                            <th class="px-4 py-3 font-semibold text-slate-700">Item</th>
                            <th class="px-4 py-3 font-semibold text-slate-700">Qty Change</th>
                            <th class="px-4 py-3 font-semibold text-slate-700">Time</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3"><span class="font-semibold text-slate-700">Admin</span></td>
                            <td class="px-4 py-3"><span class="inline-block bg-green-500 text-white text-xs font-semibold rounded-full px-2 py-0.5">Stock In</span></td>
                            <td class="px-4 py-3 text-slate-600">Wireless Keyboard K380</td>
                            <td class="px-4 py-3 text-slate-600">+50</td>
                            <td class="px-4 py-3 text-slate-400 text-xs">Just now</td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3"><span class="font-semibold text-slate-700">Admin</span></td>
                            <td class="px-4 py-3"><span class="inline-block bg-red-500 text-white text-xs font-semibold rounded-full px-2 py-0.5">Stock Out</span></td>
                            <td class="px-4 py-3 text-slate-600">Ergonomic Mouse M570</td>
                            <td class="px-4 py-3 text-slate-600">-5</td>
                            <td class="px-4 py-3 text-slate-400 text-xs">10 mins ago</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="lg:col-span-1">
        <div class="card-custom p-4">
            <h6 class="font-bold mb-3">System Quick Actions</h6>
            <div class="flex flex-col gap-2">
                <a href="index.php?page=items" class="btn-teal py-2 px-4 font-semibold flex items-center justify-center gap-2 text-sm no-underline cursor-pointer rounded-lg">
                    <i class="bi bi-plus-circle"></i> Add New Item
                </a>
                <a href="index.php?page=batches" class="py-2 px-4 font-semibold flex items-center justify-center gap-2 text-sm no-underline cursor-pointer rounded-lg border border-gray-300 text-slate-700 hover:bg-gray-50">
                    <i class="bi bi-layers"></i> Register New Batch
                </a>
            </div>
        </div>
    </div>
</div>
