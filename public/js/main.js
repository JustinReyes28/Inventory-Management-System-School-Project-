/**
 * InvControl Main Client-Side JavaScript
 * Phase 5: Product & Category Management (CRUD)
 */

document.addEventListener('DOMContentLoaded', () => {
    // --------------------------------------------------------
    // 1. Toast Notification System
    // --------------------------------------------------------
    function getToastContainer() {
        let container = document.getElementById('toastContainer');
        if (!container) {
            container = document.createElement('div');
            container.id = 'toastContainer';
            container.className = 'fixed top-5 right-5 z-[9999] flex flex-col gap-2 max-w-sm w-full pointer-events-none';
            document.body.appendChild(container);
        }
        return container;
    }

    window.showToast = function(message, type = 'success', duration = 3500) {
        const container = getToastContainer();
        const toast = document.createElement('div');
        toast.className = `pointer-events-auto flex items-center justify-between p-4 rounded-xl shadow-lg border text-sm transition-all duration-300 transform translate-x-full opacity-0 ${
            type === 'success'
                ? 'bg-slate-900 text-white border-teal/40'
                : 'bg-red-900 text-white border-red-500/40'
        }`;

        const iconClass = type === 'success' ? 'bi-check-circle-fill text-teal' : 'bi-exclamation-triangle-fill text-red-400';

        toast.innerHTML = `
            <div class="flex items-center gap-3">
                <i class="bi ${iconClass} text-lg shrink-0"></i>
                <span class="font-medium">${escapeHtml(message)}</span>
            </div>
            <button type="button" class="ml-4 text-slate-400 hover:text-white transition-colors cursor-pointer" onclick="this.parentElement.remove()">
                <i class="bi bi-x-lg text-xs"></i>
            </button>
        `;

        container.appendChild(toast);

        // Animate in
        requestAnimationFrame(() => {
            toast.classList.remove('translate-x-full', 'opacity-0');
        });

        // Auto remove
        setTimeout(() => {
            toast.classList.add('translate-x-full', 'opacity-0');
            setTimeout(() => {
                if (toast.parentElement) toast.remove();
            }, 300);
        }, duration);
    };

    // --------------------------------------------------------
    // 2. Utility Helpers
    // --------------------------------------------------------
    function escapeHtml(str) {
        if (str === null || str === undefined) return '';
        const div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    }

    function getCsrfToken() {
        const meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.getAttribute('content') : '';
    }

    function formatCurrency(value) {
        return '$' + Number(value).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    // --------------------------------------------------------
    // 3. Category Management Module
    // --------------------------------------------------------
    const categoriesTableBody = document.getElementById('categoriesTableBody');
    if (categoriesTableBody) {
        let categoriesData = [];
        let categoryToDeleteId = null;

        const categoryModal = document.getElementById('categoryModal');
        const categoryForm = document.getElementById('categoryForm');
        const categoryModalTitle = document.getElementById('categoryModalTitle');
        const categoryFormId = document.getElementById('categoryFormId');
        const categoryNameInput = document.getElementById('categoryNameInput');
        const categorySearchInput = document.getElementById('categorySearchInput');

        const deleteCategoryModal = document.getElementById('deleteCategoryModal');
        const deleteCategoryMsg = document.getElementById('deleteCategoryMsg');
        const confirmDeleteCategoryBtn = document.getElementById('confirmDeleteCategoryBtn');

        // Fetch & render categories
        async function fetchCategories() {
            try {
                const res = await fetch('ajax/categories.php?action=list');
                const result = await res.json();

                if (result.success) {
                    categoriesData = result.data || [];
                    renderCategoriesTable(categoriesData);
                } else {
                    categoriesTableBody.innerHTML = `<tr><td colspan="4" class="px-4 py-6 text-center text-red-500 text-sm">${escapeHtml(result.message)}</td></tr>`;
                }
            } catch (err) {
                console.error('Error fetching categories:', err);
                categoriesTableBody.innerHTML = '<tr><td colspan="4" class="px-4 py-6 text-center text-red-500 text-sm">Failed to load categories. Please try again.</td></tr>';
            }
        }

        function renderCategoriesTable(data) {
            const query = (categorySearchInput ? categorySearchInput.value : '').trim().toLowerCase();
            const filtered = data.filter(c => c.category_name.toLowerCase().includes(query));

            if (filtered.length === 0) {
                categoriesTableBody.innerHTML = `<tr><td colspan="4" class="px-4 py-8 text-center text-slate-400 text-sm">No categories found matching your search.</td></tr>`;
                return;
            }

            categoriesTableBody.innerHTML = filtered.map(c => `
                <tr class="hover:bg-slate-50/80 transition-colors">
                    <td class="px-4 py-3 font-mono text-xs text-slate-500">#${c.id}</td>
                    <td class="px-4 py-3 font-semibold text-slate-800">${escapeHtml(c.category_name)}</td>
                    <td class="px-4 py-3">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                            <i class="bi bi-box-seam text-slate-400"></i>
                            ${c.product_count} product(s)
                        </span>
                    </td>
                    <td class="px-4 py-3 text-right">
                        <div class="flex items-center justify-end gap-1">
                            <button type="button" class="editCategoryBtn text-slate-500 hover:text-teal p-1.5 rounded-lg hover:bg-teal/10 transition-colors cursor-pointer" data-id="${c.id}" title="Edit Category">
                                <i class="bi bi-pencil-square text-base"></i>
                            </button>
                            <button type="button" class="deleteCategoryBtn text-slate-500 hover:text-red-600 p-1.5 rounded-lg hover:bg-red-50 transition-colors cursor-pointer" data-id="${c.id}" data-name="${escapeHtml(c.category_name)}" title="Delete Category">
                                <i class="bi bi-trash3 text-base"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `).join('');

            // Attach row button events
            document.querySelectorAll('.editCategoryBtn').forEach(btn => {
                btn.addEventListener('click', () => openEditCategoryModal(btn.dataset.id));
            });

            document.querySelectorAll('.deleteCategoryBtn').forEach(btn => {
                btn.addEventListener('click', () => openDeleteCategoryModal(btn.dataset.id, btn.dataset.name));
            });
        }

        if (categorySearchInput) {
            categorySearchInput.addEventListener('input', () => renderCategoriesTable(categoriesData));
        }

        // Modal Open/Close helpers
        const openAddCategoryBtn = document.getElementById('openAddCategoryBtn');
        if (openAddCategoryBtn) {
            openAddCategoryBtn.addEventListener('click', () => {
                categoryForm.reset();
                categoryFormId.value = '';
                categoryModalTitle.textContent = 'Add Category';
                categoryModal.classList.remove('hidden');
                categoryNameInput.focus();
            });
        }

        async function openEditCategoryModal(id) {
            try {
                const res = await fetch(`ajax/categories.php?action=get&id=${id}`);
                const result = await res.json();
                if (result.success) {
                    categoryFormId.value = result.data.id;
                    categoryNameInput.value = result.data.category_name;
                    categoryModalTitle.textContent = 'Edit Category';
                    categoryModal.classList.remove('hidden');
                    categoryNameInput.focus();
                } else {
                    showToast(result.message, 'error');
                }
            } catch (err) {
                showToast('Failed to fetch category details.', 'error');
            }
        }

        function closeCategoryModal() {
            categoryModal.classList.add('hidden');
        }

        document.querySelectorAll('.closeModalBtn').forEach(btn => {
            btn.addEventListener('click', closeCategoryModal);
        });

        // Submit form (Add / Edit)
        categoryForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const id = categoryFormId.value;
            const action = id ? 'update' : 'create';

            const formData = new FormData(categoryForm);
            formData.append('action', action);
            if (!formData.has('csrf_token')) {
                formData.append('csrf_token', getCsrfToken());
            }

            try {
                const res = await fetch('ajax/categories.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await res.json();

                if (result.success) {
                    showToast(result.message, 'success');
                    closeCategoryModal();
                    fetchCategories();
                } else {
                    showToast(result.message, 'error');
                }
            } catch (err) {
                showToast('Failed to save category. Network error.', 'error');
            }
        });

        // Delete Category logic
        function openDeleteCategoryModal(id, name) {
            categoryToDeleteId = id;
            deleteCategoryMsg.textContent = `Are you sure you want to delete category "${name}"? This action cannot be undone.`;
            deleteCategoryModal.classList.remove('hidden');
        }

        function closeDeleteCategoryModal() {
            deleteCategoryModal.classList.add('hidden');
            categoryToDeleteId = null;
        }

        document.querySelectorAll('.closeDeleteCategoryModalBtn').forEach(btn => {
            btn.addEventListener('click', closeDeleteCategoryModal);
        });

        if (confirmDeleteCategoryBtn) {
            confirmDeleteCategoryBtn.addEventListener('click', async () => {
                if (!categoryToDeleteId) return;

                const formData = new FormData();
                formData.append('action', 'delete');
                formData.append('id', categoryToDeleteId);
                formData.append('csrf_token', getCsrfToken());

                try {
                    const res = await fetch('ajax/categories.php', {
                        method: 'POST',
                        body: formData
                    });
                    const result = await res.json();

                    if (result.success) {
                        showToast(result.message, 'success');
                        closeDeleteCategoryModal();
                        fetchCategories();
                    } else {
                        showToast(result.message, 'error');
                        closeDeleteCategoryModal();
                    }
                } catch (err) {
                    showToast('Failed to delete category.', 'error');
                    closeDeleteCategoryModal();
                }
            });
        }

        // Initial Load
        fetchCategories();
    }

    // --------------------------------------------------------
    // 4. Item Management Module
    // --------------------------------------------------------
    const itemsTableBody = document.getElementById('itemsTableBody');
    if (itemsTableBody) {
        let itemToDeleteId = null;

        const itemModal = document.getElementById('itemModal');
        const itemForm = document.getElementById('itemForm');
        const itemModalTitle = document.getElementById('itemModalTitle');
        const itemFormId = document.getElementById('itemFormId');
        const itemSkuInput = document.getElementById('itemSkuInput');
        const itemNameInput = document.getElementById('itemNameInput');
        const itemCategorySelect = document.getElementById('itemCategorySelect');
        const itemPriceInput = document.getElementById('itemPriceInput');
        const itemQuantityInput = document.getElementById('itemQuantityInput');
        const itemThresholdInput = document.getElementById('itemThresholdInput');

        const itemSearchInput = document.getElementById('itemSearchInput');
        const itemCategoryFilter = document.getElementById('itemCategoryFilter');
        const itemLowStockFilter = document.getElementById('itemLowStockFilter');

        const deleteItemModal = document.getElementById('deleteItemModal');
        const deleteItemMsg = document.getElementById('deleteItemMsg');
        const confirmDeleteItemBtn = document.getElementById('confirmDeleteItemBtn');

        // Fetch categories for select dropdowns
        async function fetchCategoryOptions() {
            try {
                const res = await fetch('ajax/categories.php?action=list');
                const result = await res.json();
                if (result.success) {
                    const categories = result.data || [];
                    
                    // Filter dropdown
                    itemCategoryFilter.innerHTML = '<option value="">All Categories</option>' +
                        categories.map(c => `<option value="${c.id}">${escapeHtml(c.category_name)}</option>`).join('');

                    // Form select dropdown
                    itemCategorySelect.innerHTML = '<option value="">Select Category</option>' +
                        categories.map(c => `<option value="${c.id}">${escapeHtml(c.category_name)}</option>`).join('');
                }
            } catch (err) {
                console.error('Error fetching category options:', err);
            }
        }

        // Fetch & render items
        async function fetchItems() {
            const search = itemSearchInput ? itemSearchInput.value.trim() : '';
            const categoryId = itemCategoryFilter ? itemCategoryFilter.value : '';
            const lowStock = itemLowStockFilter && itemLowStockFilter.checked ? '1' : '0';

            const params = new URLSearchParams({
                action: 'list',
                search: search,
                category_id: categoryId,
                low_stock: lowStock
            });

            try {
                const res = await fetch(`ajax/items.php?${params.toString()}`);
                const result = await res.json();

                if (result.success) {
                    renderItemsTable(result.data || []);
                } else {
                    itemsTableBody.innerHTML = `<tr><td colspan="8" class="px-4 py-6 text-center text-red-500 text-sm">${escapeHtml(result.message)}</td></tr>`;
                }
            } catch (err) {
                console.error('Error fetching items:', err);
                itemsTableBody.innerHTML = '<tr><td colspan="8" class="px-4 py-6 text-center text-red-500 text-sm">Failed to load items. Please try again.</td></tr>';
            }
        }

        function getStockBadge(quantity, threshold) {
            if (quantity === 0) {
                return '<span class="inline-flex items-center gap-1 bg-red-100 text-red-700 text-xs font-semibold px-2.5 py-0.5 rounded-full"><i class="bi bi-x-circle-fill"></i> Out of Stock</span>';
            } else if (quantity <= threshold) {
                return '<span class="inline-flex items-center gap-1 bg-amber-100 text-amber-800 text-xs font-semibold px-2.5 py-0.5 rounded-full"><i class="bi bi-exclamation-triangle-fill"></i> Low Stock</span>';
            }
            return '<span class="inline-flex items-center gap-1 bg-green-100 text-green-700 text-xs font-semibold px-2.5 py-0.5 rounded-full"><i class="bi bi-check-circle-fill"></i> In Stock</span>';
        }

        function renderItemsTable(items) {
            if (items.length === 0) {
                itemsTableBody.innerHTML = `<tr><td colspan="8" class="px-4 py-8 text-center text-slate-400 text-sm">No items found.</td></tr>`;
                return;
            }

            itemsTableBody.innerHTML = items.map(item => `
                <tr class="hover:bg-slate-50/80 transition-colors">
                    <td class="px-4 py-3 font-mono text-xs font-semibold text-slate-600">${escapeHtml(item.sku)}</td>
                    <td class="px-4 py-3 font-semibold text-slate-800">${escapeHtml(item.name)}</td>
                    <td class="px-4 py-3 text-slate-600">${escapeHtml(item.category_name)}</td>
                    <td class="px-4 py-3 font-medium text-slate-700">${formatCurrency(item.price)}</td>
                    <td class="px-4 py-3 font-bold text-slate-800">${Number(item.quantity).toLocaleString()}</td>
                    <td class="px-4 py-3 text-slate-500 text-xs">${item.low_stock_threshold}</td>
                    <td class="px-4 py-3">${getStockBadge(Number(item.quantity), Number(item.low_stock_threshold))}</td>
                    <td class="px-4 py-3 text-right">
                        <div class="flex items-center justify-end gap-1">
                            <button type="button" class="editItemBtn text-slate-500 hover:text-teal p-1.5 rounded-lg hover:bg-teal/10 transition-colors cursor-pointer" data-id="${item.id}" title="Edit Item">
                                <i class="bi bi-pencil-square text-base"></i>
                            </button>
                            <button type="button" class="deleteItemBtn text-slate-500 hover:text-red-600 p-1.5 rounded-lg hover:bg-red-50 transition-colors cursor-pointer" data-id="${item.id}" data-name="${escapeHtml(item.name)}" title="Delete Item">
                                <i class="bi bi-trash3 text-base"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `).join('');

            // Attach row action listeners
            document.querySelectorAll('.editItemBtn').forEach(btn => {
                btn.addEventListener('click', () => openEditItemModal(btn.dataset.id));
            });

            document.querySelectorAll('.deleteItemBtn').forEach(btn => {
                btn.addEventListener('click', () => openDeleteItemModal(btn.dataset.id, btn.dataset.name));
            });
        }

        // Filters debounce & listeners
        let searchTimeout = null;
        if (itemSearchInput) {
            itemSearchInput.addEventListener('input', () => {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(fetchItems, 250);
            });
        }
        if (itemCategoryFilter) {
            itemCategoryFilter.addEventListener('change', fetchItems);
        }
        if (itemLowStockFilter) {
            itemLowStockFilter.addEventListener('change', fetchItems);
        }

        // Modal Open/Close
        const openAddItemBtn = document.getElementById('openAddItemBtn');
        if (openAddItemBtn) {
            openAddItemBtn.addEventListener('click', () => {
                itemForm.reset();
                itemFormId.value = '';
                itemModalTitle.textContent = 'Add Item';
                itemThresholdInput.value = 10;
                itemModal.classList.remove('hidden');
                itemSkuInput.focus();
            });
        }

        async function openEditItemModal(id) {
            try {
                const res = await fetch(`ajax/items.php?action=get&id=${id}`);
                const result = await res.json();
                if (result.success) {
                    const item = result.data;
                    itemFormId.value = item.id;
                    itemSkuInput.value = item.sku;
                    itemNameInput.value = item.name;
                    itemCategorySelect.value = item.category_id;
                    itemPriceInput.value = item.price;
                    itemQuantityInput.value = item.quantity;
                    itemThresholdInput.value = item.low_stock_threshold;

                    itemModalTitle.textContent = 'Edit Item';
                    itemModal.classList.remove('hidden');
                    itemSkuInput.focus();
                } else {
                    showToast(result.message, 'error');
                }
            } catch (err) {
                showToast('Failed to fetch item details.', 'error');
            }
        }

        function closeItemModal() {
            itemModal.classList.add('hidden');
        }

        document.querySelectorAll('.closeItemModalBtn').forEach(btn => {
            btn.addEventListener('click', closeItemModal);
        });

        // Submit Item Form (Add / Edit)
        itemForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const id = itemFormId.value;
            const action = id ? 'update' : 'create';

            const formData = new FormData(itemForm);
            formData.append('action', action);
            if (!formData.has('csrf_token')) {
                formData.append('csrf_token', getCsrfToken());
            }

            try {
                const res = await fetch('ajax/items.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await res.json();

                if (result.success) {
                    showToast(result.message, 'success');
                    closeItemModal();
                    fetchItems();
                } else {
                    showToast(result.message, 'error');
                }
            } catch (err) {
                showToast('Failed to save item. Network error.', 'error');
            }
        });

        // Delete Item
        function openDeleteItemModal(id, name) {
            itemToDeleteId = id;
            deleteItemMsg.textContent = `Are you sure you want to delete "${name}"? This action will mark the product as deleted.`;
            deleteItemModal.classList.remove('hidden');
        }

        function closeDeleteItemModal() {
            deleteItemModal.classList.add('hidden');
            itemToDeleteId = null;
        }

        document.querySelectorAll('.closeDeleteItemModalBtn').forEach(btn => {
            btn.addEventListener('click', closeDeleteItemModal);
        });

        if (confirmDeleteItemBtn) {
            confirmDeleteItemBtn.addEventListener('click', async () => {
                if (!itemToDeleteId) return;

                const formData = new FormData();
                formData.append('action', 'delete');
                formData.append('id', itemToDeleteId);
                formData.append('csrf_token', getCsrfToken());

                try {
                    const res = await fetch('ajax/items.php', {
                        method: 'POST',
                        body: formData
                    });
                    const result = await res.json();

                    if (result.success) {
                        showToast(result.message, 'success');
                        closeDeleteItemModal();
                        fetchItems();
                    } else {
                        showToast(result.message, 'error');
                        closeDeleteItemModal();
                    }
                } catch (err) {
                    showToast('Failed to delete item.', 'error');
                    closeDeleteItemModal();
                }
            });
        }

        // Init
        fetchCategoryOptions();
        fetchItems();
    }
});
