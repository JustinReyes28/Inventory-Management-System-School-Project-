/**
 * InvControl Frontend Application JavaScript
 */

document.addEventListener('DOMContentLoaded', () => {
    // 1. Sidebar Toggle Setup
    const sidebarToggleBtn = document.getElementById('sidebarToggle');
    const body = document.body;

    // Restore saved sidebar state
    const savedSidebarState = localStorage.getItem('inv_sidebar_collapsed');
    if (savedSidebarState === 'true') {
        body.classList.add('sidebar-collapsed');
    }

    if (sidebarToggleBtn) {
        sidebarToggleBtn.addEventListener('click', (e) => {
            e.preventDefault();
            body.classList.toggle('sidebar-collapsed');
            const isCollapsed = body.classList.contains('sidebar-collapsed');
            localStorage.setItem('inv_sidebar_collapsed', isCollapsed);
        });
    }

    // 2. User Dropdown Toggle (replaces Bootstrap data-bs-toggle="dropdown")
    const userDropdownBtn = document.getElementById('userDropdownToggle');
    const userDropdownMenu = document.getElementById('userDropdownMenu');

    if (userDropdownBtn && userDropdownMenu) {
        userDropdownBtn.addEventListener('click', (e) => {
            e.preventDefault();
            userDropdownMenu.classList.toggle('hidden');
            userDropdownMenu.classList.toggle('block');
        });

        document.addEventListener('click', (e) => {
            if (!userDropdownBtn.contains(e.target) && !userDropdownMenu.contains(e.target)) {
                userDropdownMenu.classList.add('hidden');
                userDropdownMenu.classList.remove('block');
            }
        });
    }

    // 3. Dismissible Alert (replaces data-bs-dismiss="alert")
    const alertCloseBtn = document.getElementById('alertCloseBtn');
    if (alertCloseBtn) {
        alertCloseBtn.addEventListener('click', () => {
            const alert = alertCloseBtn.closest('.alert-container');
            if (alert) {
                alert.remove();
            }
        });
    }

    // 4. Dashboard Initialization
    const chartCanvas = document.getElementById('categoryStockChart');
    if (chartCanvas) {
        let categoryChart = null;
        let dashboardInterval = null;

        function getActionBadge(actionType) {
            const badges = {
                'stock_in': 'bg-green-500',
                'stock_out': 'bg-red-500',
                'adjustment': 'bg-blue-500',
                'create': 'bg-teal-500',
                'update': 'bg-amber-500',
                'delete': 'bg-red-600',
            };
            const color = badges[actionType] || 'bg-gray-500';
            const label = actionType.replace(/_/g, ' ').replace(/\b\w/g, c => c.toUpperCase());
            return `<span class="inline-block ${color} text-white text-xs font-semibold rounded-full px-2 py-0.5">${label}</span>`;
        }

        function getExpiryBadge(daysUntil) {
            if (daysUntil <= 7) {
                return `<span class="inline-block bg-red-100 text-red-700 text-xs font-semibold rounded-full px-2 py-0.5">${daysUntil} days</span>`;
            } else if (daysUntil <= 14) {
                return `<span class="inline-block bg-amber-100 text-amber-700 text-xs font-semibold rounded-full px-2 py-0.5">${daysUntil} days</span>`;
            }
            return `<span class="inline-block bg-green-100 text-green-700 text-xs font-semibold rounded-full px-2 py-0.5">${daysUntil} days</span>`;
        }

        function formatTimeAgo(dateStr) {
            const now = new Date();
            const date = new Date(dateStr.replace(' ', 'T'));
            const diffMs = now - date;
            const diffMins = Math.floor(diffMs / 60000);
            if (diffMins < 1) return 'Just now';
            if (diffMins < 60) return `${diffMins} min ago`;
            const diffHours = Math.floor(diffMins / 60);
            if (diffHours < 24) return `${diffHours} hr ago`;
            const diffDays = Math.floor(diffHours / 24);
            if (diffDays < 7) return `${diffDays}d ago`;
            return date.toLocaleDateString();
        }

        function formatCurrency(value) {
            return '$' + Number(value).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        function updateMetrics(metrics) {
            document.getElementById('metricTotalProducts').textContent = Number(metrics.total_products).toLocaleString();
            document.getElementById('metricTotalValue').textContent = formatCurrency(metrics.total_value);
            document.getElementById('metricLowStock').textContent = Number(metrics.low_stock_count).toLocaleString();
            document.getElementById('metricNearExpiry').textContent = Number(metrics.near_expiry_count).toLocaleString();
        }

        function renderChart(labels, data) {
            if (categoryChart) {
                categoryChart.data.labels = labels;
                categoryChart.data.datasets[0].data = data;
                categoryChart.update('none');
                return;
            }

            const ctx = chartCanvas.getContext('2d');
            categoryChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Stock Quantity',
                        data: data,
                        backgroundColor: 'rgba(32, 201, 166, 0.7)',
                        borderColor: 'rgba(32, 201, 166, 1)',
                        borderWidth: 1,
                        borderRadius: 4,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: { display: false },
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { precision: 0 },
                            grid: { color: 'rgba(0,0,0,0.05)' },
                        },
                        x: {
                            grid: { display: false },
                        },
                    },
                },
            });
        }

        function populateActivityTable(activities) {
            const tbody = document.getElementById('recentActivityTableBody');
            if (!activities || activities.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" class="px-4 py-6 text-center text-slate-400 text-sm">No recent activity found.</td></tr>';
                return;
            }
            tbody.innerHTML = activities.map(a => {
                const qtyChange = a.new_quantity !== null && a.old_quantity !== null
                    ? (a.new_quantity - a.old_quantity)
                    : '';
                const qtyDisplay = qtyChange !== '' ? (qtyChange >= 0 ? `+${qtyChange}` : `${qtyChange}`) : '--';
                return `<tr class="hover:bg-gray-50">
                    <td class="px-4 py-3"><span class="font-semibold text-slate-700">${escapeHtml(a.user_name || 'System')}</span></td>
                    <td class="px-4 py-3">${getActionBadge(a.action_type)}</td>
                    <td class="px-4 py-3 text-slate-600">${escapeHtml(a.item_name || '--')}</td>
                    <td class="px-4 py-3 text-slate-600">${qtyDisplay}</td>
                    <td class="px-4 py-3 text-slate-400 text-xs">${formatTimeAgo(a.created_at)}</td>
                </tr>`;
            }).join('');
        }

        function populateExpiryTable(batches) {
            const tbody = document.getElementById('expiryWatchlistTableBody');
            if (!batches || batches.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" class="px-4 py-6 text-center text-slate-400 text-sm">No batches expiring soon.</td></tr>';
                return;
            }
            tbody.innerHTML = batches.map(b => {
                const expiryDate = new Date(b.expiry_date.replace(' ', 'T'));
                const formattedDate = expiryDate.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
                return `<tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-mono text-xs text-slate-600">${escapeHtml(b.sku)}</td>
                    <td class="px-4 py-3 text-slate-700 font-medium">${escapeHtml(b.name)}</td>
                    <td class="px-4 py-3 text-slate-600">${escapeHtml(b.batch_number)}</td>
                    <td class="px-4 py-3 text-slate-600">${Number(b.quantity).toLocaleString()}</td>
                    <td class="px-4 py-3 text-slate-600 text-xs">${formattedDate}</td>
                    <td class="px-4 py-3">${getExpiryBadge(b.days_until_expiry)}</td>
                </tr>`;
            }).join('');
        }

        function escapeHtml(str) {
            if (!str) return '';
            const div = document.createElement('div');
            div.textContent = str;
            return div.innerHTML;
        }

        async function fetchDashboardData() {
            try {
                const response = await fetch('ajax/dashboard.php');
                if (!response.ok) throw new Error('Network response was not ok');
                const data = await response.json();

                updateMetrics(data.metrics);
                renderChart(data.chart.labels, data.chart.data);
                populateActivityTable(data.recent_activity);
                populateExpiryTable(data.expiring_batches);
            } catch (error) {
                console.error('Dashboard data fetch failed:', error);
            }
        }

        fetchDashboardData();
        dashboardInterval = setInterval(fetchDashboardData, 30000);
    }
});
