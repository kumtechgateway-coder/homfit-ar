// Admin Panel JavaScript - No Authentication Version
class AdminPanel {
    constructor() {
        this.apiBase = typeof CONFIG !== 'undefined' ? CONFIG.API_BASE_URL : '.';
        this.currentView = 'dashboard';
        this.dashboardChart = null;
        this.currentUser = { name: 'Admin' };
        this.dataCache = {};
        this.pagination = {
            orders: { page: 1, limit: 10, total: 0 },
            products: { page: 1, limit: 12, total: 0 },
            customers: { page: 1, limit: 10, total: 0 },
            inventory: { page: 1, limit: 10, total: 0 },
            reviews: { page: 1, limit: 10, total: 0 }
        };
        this.filters = {
            orders: {},
            products: {},
            customers: {},
            inventory: {},
            reviews: {}
        };
        this.confirmCallback = null;
    }

    // Helper for XSS prevention
    escapeHtml(text) {
        if (text === null || text === undefined) return '';
        return String(text)
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    // Initialize the admin panel
    async init() {
        try {
            await this.checkAuth();
            await this.loadUserData();
            this.setupEventListeners();
            await this.loadInitialData();
            await this.loadDashboardData();
            await this.loadNotifications(); // Load notifications on startup
            
            // Poll for new notifications every 30 seconds
            setInterval(() => this.loadNotifications(), 30000);
        } catch (error) {
            console.error('Init failed:', error);
        } finally {
            this.hideLoading();
        }
    }

    // Check authentication
    async checkAuth() {
        try {
            // Attempt to fetch admin profile to verify session
            await this.apiCall('GET', '/admin/profile');
        } catch (error) {
            // apiCall handles 401/403 redirects
            console.warn('Auth check failed');
        }
    }

    // Load user data
    async loadUserData() {
        const avatarEl = document.getElementById('user-avatar');
        if (avatarEl) {
            avatarEl.textContent = this.currentUser.name.charAt(0).toUpperCase();
            avatarEl.title = this.currentUser.name;
            
            const welcomeMsg = document.getElementById('welcome-message');
            if (welcomeMsg) {
                welcomeMsg.textContent = `Welcome to HomFit Admin Panel`;
            }
        }
    }

    // API call helper - Simplified version
    async apiCall(method, endpoint, data = null) {
        console.log(`[API Call] ${method} ${endpoint}`); // Debug log
        const options = {
            method,
            headers: {}
        };

        if (data) {
            if (data instanceof FormData) {
                options.body = data;
            } else {
                options.headers['Content-Type'] = 'application/json';
                options.body = JSON.stringify(data);
            }
        }

        try {
            // Map internal endpoints to PHP files
            const url = this.resolveEndpoint(endpoint);
            console.log(`[Resolved URL] ${url}`); // Debug log
            
            const response = await fetch(url, options);
            
            if (response.status === 401 || response.status === 403) {
                window.location.href = 'login.php';
                throw new Error('Unauthorized');
            }
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return await response.json();
        } catch (error) {
            this.showNotification(error.message || 'Request failed', 'error');
            console.error("[API Call Error]", error); // Add error logging
            throw error;
        }
    }

    // Resolve internal endpoints to PHP files
    resolveEndpoint(endpoint) {
        // Handle parameterized routes
        if (endpoint.match(/^\/products\/\d+$/)) {
            console.log(`[resolveEndpoint] Matching product ID route for endpoint: ${endpoint}`);
            return `${this.apiBase}/products.php?id=${endpoint.split('/').pop()}`;
        }
        if (endpoint.match(/^\/customers\/\d+$/)) {
            return `${this.apiBase}/users.php?id=${endpoint.split('/').pop()}`;
        }
        if (endpoint.match(/^\/categories\/\d+$/)) {
            return `${this.apiBase}/categories.php?id=${endpoint.split('/').pop()}`;
        }
        if (endpoint.match(/^\/orders\/\d+$/)) {
            return `${this.apiBase}/orders.php?id=${endpoint.split('/').pop()}`;
        }
        if (endpoint.match(/^\/orders\/\d+\/items$/)) {
            const id = endpoint.split('/')[2];
            return `${this.apiBase}/orders.php?id=${id}&items=true`;
        }
        if (endpoint.match(/^\/team\/\d+$/)) {
            return `${this.apiBase}/team.php?id=${endpoint.split('/').pop()}`;
        }
        if (endpoint.match(/^\/promotions\/\d+$/)) {
            return `${this.apiBase}/promotions.php?id=${endpoint.split('/').pop()}`;
        }
        if (endpoint.match(/^\/reviews\/\d+\/approve$/)) {
            const id = endpoint.split('/')[2];
            return `${this.apiBase}/reviews.php?id=${id}&action=approve`;
        }
        if (endpoint.match(/^\/reviews\/\d+$/)) {
            return `${this.apiBase}/reviews.php?id=${endpoint.split('/').pop()}`;
        }
        if (endpoint === '/admin/profile') { // Fixed: Point to the existing users endpoint for session check
            return `${this.apiBase}/users.php?id=me`;
        }

        // Map static routes
        console.log(`[resolveEndpoint] Checking static routes for endpoint: ${endpoint}`);
        const map = {
            '/dashboard/stats': '/dashboard.php', // Note: points to a missing file
            '/orders/recent': '/orders.php?recent=true',
            '/products/top-selling': '/products.php?top_selling=true',
            '/inventory/low-stock': '/products.php?low_stock=true',
            '/categories': '/categories.php',
            '/categories/list': '/categories.php',
            '/products': '/products.php',
            '/orders': '/orders.php',
            '/customers': '/users.php',
            '/inventory': '/products.php',
            '/analytics': '/analytics.php', // Note: points to a missing file
            '/reviews': '/reviews.php',
            '/team': '/team.php',
            '/promotions': '/promotions.php',
            '/settings': '/settings.php', // Fixed: Consolidated all settings endpoints
            '/notifications': '/notifications.php',
            '/notifications/read': '/notifications.php?action=read_all',
            '/notifications/clear': '/notifications.php?action=clear_all',
            '/analytics/sales': '/analytics.php?type=sales' // Note: points to a missing file
        };

        // Check for exact match or return original (appended to base)
        const mapped = map[endpoint.split('?')[0]]; // Simple check ignoring query params for now
        if (mapped) {
            console.log(`[resolveEndpoint] Found matching mapped route: ${mapped} for endpoint: ${endpoint}`);
            // Preserve query params if any
            if (endpoint.includes('?')) {
                const separator = mapped.includes('?') ? '&' : '?';
                return `${this.apiBase}${mapped}${separator}${endpoint.split('?')[1]}`;
            }
            return `${this.apiBase}${mapped}`;
        }
        
        console.warn(`[resolveEndpoint] No matching static or param route found for endpoint: ${endpoint}. Returning default.`);
        return `${this.apiBase}${endpoint}.php`;
    }

    // Setup event listeners
    setupEventListeners() {
        // Search functionality
        const searchInput = document.getElementById('header-search');
        if (searchInput) {
            searchInput.addEventListener('input', (e) => this.handleSearch(e.target.value));
        }

        // Customer search
        const customerSearch = document.getElementById('customer-search');
        if (customerSearch) {
            customerSearch.addEventListener('input', (e) => this.filterCustomers(e.target.value));
        }

        // File input previews
        this.setupFilePreviews();

        // Notification dropdown toggle
        const notifBtn = document.getElementById('notification-button');
        const notifDropdown = document.getElementById('notification-dropdown');
        
        if (notifBtn && notifDropdown) {
            notifBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                const isHidden = notifDropdown.classList.contains('hidden');
                
                if (isHidden) {
                    notifDropdown.classList.remove('hidden');
                    // Small delay to allow display:block to apply before opacity transition
                    requestAnimationFrame(() => {
                        notifDropdown.classList.remove('scale-95', 'opacity-0');
                        notifDropdown.classList.add('scale-100', 'opacity-100');
                    });
                } else {
                    notifDropdown.classList.add('scale-95', 'opacity-0');
                    notifDropdown.classList.remove('scale-100', 'opacity-100');
                    setTimeout(() => notifDropdown.classList.add('hidden'), 200);
                }
            });

            // Close on click outside
            document.addEventListener('click', (e) => {
                if (!notifDropdown.classList.contains('hidden') && !notifBtn.contains(e.target) && !notifDropdown.contains(e.target)) {
                    notifDropdown.classList.add('scale-95', 'opacity-0');
                    notifDropdown.classList.remove('scale-100', 'opacity-100');
                    setTimeout(() => notifDropdown.classList.add('hidden'), 200);
                }
            });
        }
    }

    // Setup file previews
    setupFilePreviews() {
        // Product image preview
        const prodImage = document.getElementById('prod-img');
        if (prodImage) {
            prodImage.addEventListener('change', (e) => {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = (event) => {
                        const preview = document.getElementById('prod-img-preview');
                        const container = document.getElementById('prod-img-preview-container');
                        if (preview) preview.src = event.target.result;
                        if (container) container.classList.remove('hidden');
                    };
                    reader.readAsDataURL(file);
                }
            });
        }

        // Category image preview
        const catImage = document.getElementById('cat-image');
        if (catImage) {
            catImage.addEventListener('change', (e) => {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = (event) => {
                        const preview = document.getElementById('cat-img-preview');
                        const container = document.getElementById('cat-img-preview-container');
                        if (preview) preview.src = event.target.result;
                        if (container) container.classList.remove('hidden');
                    };
                    reader.readAsDataURL(file);
                }
            });
        }

        // 3D model file name display
        const prodModel = document.getElementById('prod-model');
        if (prodModel) {
            prodModel.addEventListener('change', (e) => {
                const fileName = e.target.files[0]?.name || '';
                const nameDisplay = document.getElementById('prod-model-name');
                if (nameDisplay) {
                    nameDisplay.textContent = fileName ? `Selected: ${fileName}` : '';
                }
            });
        }

        // Team image preview
        const teamImage = document.getElementById('team-image');
        if (teamImage) {
            teamImage.addEventListener('change', (e) => {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = (event) => {
                        const preview = document.getElementById('team-img-preview');
                        const container = document.getElementById('team-img-preview-container');
                        if (preview) preview.src = event.target.result;
                        if (container) container.classList.remove('hidden');
                    };
                    reader.readAsDataURL(file);
                }
            });
        }
    }

    // Load initial data
    async loadInitialData() {
        await this.loadCategories();
        await this.loadSettings();
    }

    // Load categories for dropdowns
    async loadCategories() {
        try {
            const categories = await this.apiCall('GET', '/categories');
            this.dataCache.categories = categories;
            
            // Populate category dropdowns
            const categorySelects = document.querySelectorAll('#prod-cat, #product-filter-category');
            categorySelects.forEach(select => {
                select.innerHTML = '<option value="">All Categories</option>' +
                    categories.map(cat => `<option value="${cat.id}">${cat.name}</option>`).join('');
            });
        } catch (error) {
            console.error('Failed to load categories:', error);
        }
    }

    // Load settings
    async loadSettings() {
        try {
            const settings = await this.apiCall('GET', '/settings');
            
            this.dataCache.settings = settings;
            
            // Populate settings form
            this.populateSettingsForm(settings);
        } catch (error) {
            console.error('Failed to load settings:', error);
        }
    }

    // Populate settings form
    populateSettingsForm(settings) {
        const settingMap = {
            'contact_email': 'setting-support-email',
            'contact_phone': 'setting-phone',
            'contact_address': 'setting-address',
            'home_hero_title': 'home-hero-title',
            'home_hero_desc': 'home-hero-desc',
            'about_hero_title': 'about-hero-title',
            'about_hero_desc': 'about-hero-desc'
        };

        Object.keys(settingMap).forEach(key => {
            const elementId = settingMap[key];
            const element = document.getElementById(elementId);
            if (element && settings[key]) {
                element.value = settings[key];
            }
        });
    }

    // Switch between views
    async switchView(viewId, linkElement = null) {
        this.currentView = viewId;
        
        // Hide all views
        document.querySelectorAll('.view-section').forEach(el => {
            el.classList.add('hidden');
        });
        
        // Show target view
        const targetView = document.getElementById(`view-${viewId}`);
        if (targetView) {
            targetView.classList.remove('hidden');
        }
        
        // Update active nav item
        if (linkElement) {
            document.querySelectorAll('.nav-item').forEach(el => {
                el.className = 'nav-item flex items-center gap-4 px-4 py-3 hover:bg-white/10 rounded-lg transition-all duration-200 text-gray-300 hover:text-white';
            });
            linkElement.className = 'nav-item active flex items-center gap-4 px-4 py-3 rounded-lg font-bold transition-all duration-200';
        }
        
        // Update page title
        const titles = {
            'dashboard': 'Dashboard Overview',
            'orders': 'Order Management',
            'products': 'Product Catalog',
            'categories': 'Category Management',
            'inventory': 'Inventory Control',
            'customers': 'Customer Database',
            'analytics': 'Analytics Dashboard',
            'reviews': 'Product Reviews',
            'team': 'Team Management',
            'promotions': 'Promotion Management',
            'settings': 'System Settings'
        };
        
        const pageTitle = document.getElementById('page-title');
        if (pageTitle) {
            pageTitle.textContent = titles[viewId] || 'Dashboard';
        }
        
        // Load view-specific data
        await this.loadViewData(viewId);
        
        // Close mobile sidebar if open
        if (window.innerWidth < 1024) {
            this.toggleSidebar();
        }
    }

    // Load data for specific view
    async loadViewData(viewId) {
        this.showLoading();
        
        try {
            switch (viewId) {
                case 'dashboard':
                    await this.loadDashboardData();
                    break;
                case 'orders':
                    await this.loadOrders();
                    break;
                case 'products':
                    await this.loadProducts();
                    break;
                case 'categories':
                    await this.loadCategoriesList();
                    break;
                case 'inventory':
                    await this.loadInventory();
                    break;
                case 'customers':
                    await this.loadCustomers();
                    break;
                case 'analytics':
                    await this.loadAnalytics();
                    break;
                case 'reviews':
                    await this.loadReviews();
                    break;
                case 'team':
                    await this.loadTeam();
                    break;
                case 'promotions':
                    await this.loadPromotions();
                    break;
                case 'settings':
                    // Settings are already loaded
                    break;
            }
        } catch (error) {
            this.showNotification(`Failed to load ${viewId} data`, 'error');
        } finally {
            this.hideLoading();
        }
    }

    // Dashboard data
    async loadDashboardData() {
        try {
            const stats = await this.apiCall('GET', '/dashboard/stats');
            this.renderDashboardStats(stats);
            
            const recentOrders = await this.apiCall('GET', '/orders/recent');
            this.renderRecentOrders(recentOrders);
            
            const topProducts = await this.apiCall('GET', '/products/top-selling');
            this.renderTopProducts(topProducts);
            
            const lowStock = await this.apiCall('GET', '/inventory/low-stock');
            this.renderLowStock(lowStock);
            
            await this.renderSalesChart();
        } catch (error) {
            console.error('Failed to load dashboard data:', error);
        }
    }

    // Render dashboard stats
    renderDashboardStats(stats) {
        const statsContainer = document.querySelector('#view-dashboard .grid-cols-4');
        if (!statsContainer) return;

        statsContainer.innerHTML = `
            <div class="bg-white p-6 rounded-2xl card-shadow border border-gray-100 fade-in-up hover:border-gold/30 transition-colors">
                <div class="flex items-center gap-4">
                    <div class="bg-[#5A3E2B] p-4 rounded-xl text-white shadow-lg shadow-orange-100">
                        <span class="material-symbols-outlined text-[28px]">shopping_basket</span>
                    </div>
                    <div>
                        <p class="text-[#9A8D82] text-sm font-medium">Total Orders</p>
                        <p class="text-2xl font-bold">${stats.totalOrders.toLocaleString()}</p>
                        <p class="text-gray-500 text-xs font-bold mt-1">
                            <span class="${stats.orderGrowth >= 0 ? 'text-green-600' : 'text-red-600'}">
                                ${stats.orderGrowth >= 0 ? '+' : ''}${stats.orderGrowth}%
                            </span> from last month
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white p-6 rounded-2xl card-shadow border border-[#D8CFC4] fade-in-up hover:border-green-500/30 transition-colors">
                <div class="flex items-center gap-4">
                    <div class="bg-green-700 p-4 rounded-xl text-white shadow-lg shadow-green-100">
                        <span class="material-symbols-outlined text-[28px]">payments</span>
                    </div>
                    <div>
                        <p class="text-[#9A8D82] text-sm font-medium">Revenue</p>
                        <p class="text-2xl font-bold">${stats.totalRevenue.toLocaleString()} FCFA</p>
                        <p class="text-gray-500 text-xs font-bold mt-1">
                            <span class="${stats.revenueGrowth >= 0 ? 'text-green-600' : 'text-red-600'}">
                                ${stats.revenueGrowth >= 0 ? '+' : ''}${stats.revenueGrowth}%
                            </span> from last month
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white p-6 rounded-2xl card-shadow border border-[#D8CFC4] fade-in-up hover:border-gray-800/30 transition-colors">
                <div class="flex items-center gap-4">
                    <div class="bg-gray-800 p-4 rounded-xl text-white shadow-lg shadow-gray-200">
                        <span class="material-symbols-outlined text-[28px]">group</span>
                    </div>
                    <div>
                        <p class="text-[#9A8D82] text-sm font-medium">Total Customers</p>
                        <p class="text-2xl font-bold">${stats.totalCustomers.toLocaleString()}</p>
                        <p class="text-gray-500 text-xs font-bold mt-1">
                            <span class="${stats.customerGrowth >= 0 ? 'text-green-600' : 'text-red-600'}">
                                ${stats.customerGrowth >= 0 ? '+' : ''}${stats.customerGrowth}%
                            </span> from last month
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white p-6 rounded-2xl card-shadow border border-[#D8CFC4] fade-in-up hover:border-red-500/30 transition-colors">
                <div class="flex items-center gap-4">
                    <div class="bg-red-500 p-4 rounded-xl text-white shadow-lg shadow-red-100">
                        <span class="material-symbols-outlined text-[28px]">inventory_2</span>
                    </div>
                    <div>
                        <p class="text-[#9A8D82] text-sm font-medium">Low Stock</p>
                        <p class="text-2xl font-bold">${stats.lowStockCount}</p>
                        <p class="text-red-500 text-[10px] font-bold flex items-center gap-1">
                            <span class="material-symbols-outlined text-xs">error_outline</span> Needs attention
                        </p>
                    </div>
                </div>
            </div>
        `;
    }

    // Render recent orders
    renderRecentOrders(orders) {
        const tbody = document.getElementById('recent-orders-tbody');
        if (!tbody) return;

        tbody.innerHTML = orders.map(order => `
            <tr class="table-row">
                <td class="py-4 font-medium">${order.order_id}</td>
                <td class="py-4">${this.escapeHtml(order.customer_name)}</td>
                <td class="py-4">${parseFloat(order.total_amount).toLocaleString()} FCFA</td>
                <td class="py-4">
                    <span class="status-badge status-${order.status.toLowerCase()}">
                        ${order.status}
                    </span>
                </td>
            </tr>
        `).join('');
    }

    // Render top products
    renderTopProducts(products) {
        const container = document.getElementById('top-selling-products');
        if (!container) return;

        container.innerHTML = products.map(product => `
            <div class="bg-[#F3EEE7] p-4 rounded-2xl flex justify-between items-center hover:bg-[#E6DED3] transition-colors">
                <div class="flex items-center gap-4">
                    <div class="bg-white p-2 rounded-lg shadow-sm">
                        <img src="${product.image}" 
                             class="w-8 h-8 rounded object-cover"
                             alt="${product.name}">
                    </div>
                    <div>
                        <h5 class="font-bold text-sm">${this.escapeHtml(product.name)}</h5>
                        <p class="text-xs text-[#9A8D82]">${product.sold_count} sold this week</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-sm">${product.revenue.toLocaleString()} FCFA</p>
                </div>
            </div>
        `).join('');
    }

    // Render low stock products
    renderLowStock(products) {
        const container = document.getElementById('low-stock-products');
        if (!container) return;

        container.innerHTML = products.map(product => `
            <div class="bg-red-50 p-4 rounded-2xl flex justify-between items-center border border-red-100">
                <div class="flex items-center gap-4">
                    <div class="bg-white p-2 rounded-lg shadow-sm">
                        <img src="${product.image}" 
                             class="w-8 h-8 rounded object-cover"
                             alt="${product.name}">
                    </div>
                    <div>
                        <h5 class="font-bold text-sm">${this.escapeHtml(product.name)}</h5>
                        <p class="text-xs text-red-600 font-bold">Only ${product.stock} left</p>
                    </div>
                </div>
                <button onclick="adminPanel.openRestockModal(${product.id})" 
                        class="btn btn-sm btn-primary">
                    Restock
                </button>
            </div>
        `).join('');
    }

    // Render sales chart
    async renderSalesChart() {
        const period = document.getElementById('chart-period')?.value || '7';
        const salesData = await this.apiCall('GET', `/analytics/sales?period=${period}`);
        
        const ctx = document.getElementById('dashboardSalesChart');
        if (!ctx) return;

        // Hide skeleton
        const skeleton = document.getElementById('sales-chart-skeleton');
        if (skeleton) skeleton.classList.add('hidden');
        ctx.classList.remove('hidden');

        // Destroy existing chart
        if (this.dashboardChart) {
            this.dashboardChart.destroy();
        }

        // Create new chart
        this.dashboardChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: salesData.labels,
                datasets: [{
                    label: 'Revenue',
                    data: salesData.data,
                    borderColor: '#5A3E2B',
                    backgroundColor: 'rgba(90, 62, 43, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4,
                    pointBackgroundColor: '#5A3E2B',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (context) => `${context.parsed.y.toLocaleString()} FCFA`
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { 
                            display: true, 
                            borderDash: [5, 5] 
                        },
                        ticks: {
                            callback: (value) => `${value.toLocaleString()} FCFA`
                        }
                    },
                    x: { 
                        grid: { display: false }
                    }
                }
            }
        });
    }

    // Load orders
    async loadOrders() {
        const { page, limit } = this.pagination.orders;
        const filters = this.filters.orders;
        
        try {
            const response = await this.apiCall('GET', '/orders');
            this.dataCache.orders = response.orders; // Cache for search
            this.renderOrders(response.orders);
            this.pagination.orders.total = response.total;
            this.renderPagination('orders');
        } catch (error) {
            console.error('Failed to load orders:', error);
        }
    }

    // Render orders
    renderOrders(orders) {
        const tbody = document.getElementById('orders-table-body');
        if (!tbody) return;

        if (orders.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="7" class="text-center py-8 text-[#9A8D82]">
                        No orders found
                    </td>
                </tr>
            `;
            return;
        }

        tbody.innerHTML = orders.map(order => `
            <tr class="table-row">
                <td class="font-medium">${order.order_id}</td>
                <td>${new Date(order.created_at).toLocaleDateString()}</td>
                <td>${this.escapeHtml(order.customer_name || 'N/A')}</td>
                <td>${order.items_count}</td>
                <td>${parseFloat(order.total_amount).toLocaleString()} FCFA</td>
                <td>
                    <span class="status-badge status-${order.status.toLowerCase()}">
                        ${order.status}
                    </span>
                </td>
                <td>
                    <div class="flex items-center gap-2">
                        <button onclick="adminPanel.openOrderModal(${order.id})" 
                                class="p-1 hover:bg-[#F3EEE7] rounded transition-colors"
                                title="View Details">
                            <span class="material-symbols-outlined text-gray-600 text-sm">visibility</span>
                        </button>
                        <button onclick="adminPanel.deleteOrder(${order.id})" 
                                class="p-1 hover:bg-red-50 rounded transition-colors"
                                title="Delete Order">
                            <span class="material-symbols-outlined text-red-600 text-sm">delete</span>
                        </button>
                    </div>
                </td>
            </tr>
        `).join('');
    }

    // Load products
    async loadProducts() {
        const { page, limit } = this.pagination.products;
        const filters = this.filters.products;
        
        try {
            const response = await this.apiCall('GET', '/products');
            // Handle array response from simple PHP backend
            const products = Array.isArray(response) ? response : (response.products || []);
            this.dataCache.products = products; // Cache for search
            this.renderProducts(products);
            this.pagination.products.total = products.length;
            this.renderPagination('products');
        } catch (error) {
            console.error('Failed to load products:', error);
        }
    }

    // Render products
    renderProducts(products) {
        const container = document.getElementById('products-grid');
        if (!container) return;

        if (products.length === 0) {
            container.innerHTML = `
                <div class="col-span-full text-center py-12">
                    <div class="empty-state">
                        <span class="material-symbols-outlined empty-state-icon">inventory_2</span>
                        <h3 class="empty-state-title">No products found</h3>
                        <p class="empty-state-description">Add your first product to get started</p>
                    </div>
                </div>
            `;
            return;
        }

        container.innerHTML = products.map(product => `
            <div class="border border-[#D8CFC4] rounded-xl p-4 card-shadow bg-white flex flex-col">
                <div class="h-48 bg-[#F3EEE7] rounded-lg mb-4 flex items-center justify-center overflow-hidden">
                    <img src="${product.image}" 
                         alt="${product.name}"
                         class="w-full h-full object-cover">
                </div>
                <div class="flex-grow">
                    <h4 class="font-bold text-sm mb-1 line-clamp-1">${this.escapeHtml(product.name)}</h4>
                    <p class="text-[#9A8D82] text-xs mb-2 line-clamp-2">${this.escapeHtml(product.description)}</p>
                    <div class="flex justify-between items-center mt-2">
                        <span class="font-bold text-[#5A3E2B]">${parseFloat(product.price).toLocaleString()} FCFA</span>
                        <span class="text-xs font-medium ${product.stock < 10 ? 'text-red-600' : 'text-green-600'}">
                            Stock: ${product.stock}
                        </span>
                    </div>
                </div>
                <div class="mt-auto pt-4 border-t border-[#D8CFC4] flex gap-2">
                    <button onclick="adminPanel.openProductModal(${product.id})" 
                            class="flex-1 btn btn-sm btn-secondary flex items-center justify-center gap-1">
                        <span class="material-symbols-outlined text-sm">edit</span> Edit
                    </button>
                    <button onclick="adminPanel.deleteProduct(${product.id})" 
                            class="btn btn-sm btn-danger">
                        <span class="material-symbols-outlined text-sm">delete</span>
                    </button>
                </div>
            </div>
        `).join('');
    }

    // Load categories list
    async loadCategoriesList() {
        try {
            const categories = await this.apiCall('GET', '/categories/list');
            this.dataCache.categoriesList = categories; // Cache for search
            this.renderCategories(categories);
        } catch (error) {
            console.error('Failed to load categories:', error);
        }
    }

    // Render categories
    renderCategories(categories) {
        const container = document.getElementById('categories-grid');
        if (!container) return;

        container.innerHTML = categories.map(category => `
            <div class="border border-[#D8CFC4] rounded-xl p-4 card-shadow bg-white flex flex-col">
                <div class="h-32 bg-[#F3EEE7] rounded-lg mb-4 flex items-center justify-center overflow-hidden">
                    <img src="${category.image}" 
                         alt="${category.name}"
                         class="w-full h-full object-cover">
                </div>
                <div class="flex-grow">
                    <h4 class="font-bold text-sm mb-1">${this.escapeHtml(category.name)}</h4>
                    <p class="text-[#9A8D82] text-xs mb-2 line-clamp-2">${this.escapeHtml(category.description)}</p>
                    <span class="text-xs font-medium text-[#6F5C4C]">${category.product_count} products</span>
                </div>
                <div class="mt-auto pt-4 border-t border-[#D8CFC4] flex gap-2">
                    <button onclick="adminPanel.openCategoryModal(${category.id})" 
                            class="flex-1 btn btn-sm btn-secondary flex items-center justify-center gap-1">
                        <span class="material-symbols-outlined text-sm">edit</span> Edit
                    </button>
                    <button onclick="adminPanel.deleteCategory(${category.id})" 
                            class="btn btn-sm btn-danger">
                        <span class="material-symbols-outlined text-sm">delete</span>
                    </button>
                </div>
            </div>
        `).join('');
    }

    // Load inventory
    async loadInventory() {
        const { page, limit } = this.pagination.inventory;
        const filters = this.filters.inventory;
        
        try {
            const response = await this.apiCall('GET', '/inventory');
            this.dataCache.inventory = response.inventory; // Cache for search
            this.renderInventory(response.inventory);
            this.pagination.inventory.total = response.total;
            this.renderPagination('inventory');
        } catch (error) {
            console.error('Failed to load inventory:', error);
        }
    }

    // Render inventory
    renderInventory(items) {
        const tbody = document.getElementById('inventory-table-body');
        if (!tbody) return;

        tbody.innerHTML = items.map(item => `
            <tr class="table-row">
                <td>
                    <div class="flex items-center gap-3">
                        <img src="${item.image}" 
                             alt="${item.name}"
                             class="w-10 h-10 rounded object-cover">
                        <span class="font-medium">${this.escapeHtml(item.name)}</span>
                    </div>
                </td>
                <td class="font-mono text-sm">PROD-${item.id.toString().padStart(4, '0')}</td>
                <td>${this.escapeHtml(item.category_name || 'Uncategorized')}</td>
                <td class="font-bold ${item.stock < 10 ? 'text-red-600' : 'text-[#6F5C4C]'}">
                    ${item.stock}
                </td>
                <td>
                    ${item.stock === 0 ? 
                        '<span class="status-badge status-cancelled">Out of Stock</span>' :
                      item.stock < 10 ? 
                        '<span class="status-badge status-pending">Low Stock</span>' :
                        '<span class="status-badge status-delivered">In Stock</span>'
                    }
                </td>
                <td>
                    <button onclick="adminPanel.openRestockModal(${item.id})" 
                            class="btn btn-sm btn-primary">
                        Restock
                    </button>
                </td>
            </tr>
        `).join('');
    }

    // Load customers
    async loadCustomers() {
        const { page, limit } = this.pagination.customers;
        const filters = this.filters.customers;
        
        try {
            const response = await this.apiCall('GET', `/customers?page=${page}&limit=${limit}`);
            this.dataCache.customers = response.customers; // Cache for search
            this.renderCustomers(response.customers);
            this.pagination.customers.total = response.total;
            this.renderPagination('customers');
        } catch (error) {
            console.error('Failed to load customers:', error);
        }
    }

    // Render customers
    renderCustomers(customers) {
        const tbody = document.getElementById('customers-table-body');
        if (!tbody) return;

        tbody.innerHTML = customers.map(customer => `
            <tr class="table-row">
                <td>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-[#5A3E2B] rounded-full flex items-center justify-center text-white font-bold">
                            ${customer.name.charAt(0).toUpperCase()}
                        </div>
                        <div>
                            <div class="font-medium">${this.escapeHtml(customer.name)}</div>
                            <div class="text-xs text-[#9A8D82]">ID: ${customer.id}</div>
                        </div>
                    </div>
                </td>
                <td>${customer.email}</td>
                <td>${customer.order_count}</td>
                <td>${parseFloat(customer.total_spent).toLocaleString()} FCFA</td>
                <td>${new Date(customer.created_at).toLocaleDateString()}</td>
                <td>
                    <div class="flex items-center gap-2">
                        <button onclick="adminPanel.viewCustomer(${customer.id})" 
                                class="btn btn-sm btn-secondary">
                            View
                        </button>
                        <button onclick="adminPanel.deleteCustomer(${customer.id})" 
                                class="btn btn-sm btn-danger" title="Delete User">
                            <span class="material-symbols-outlined text-sm">delete</span>
                        </button>
                    </div>
                </td>
            </tr>
        `).join('');
    }

    // Load analytics
    async loadAnalytics() {
        try {
            const analytics = await this.apiCall('GET', '/analytics');
            this.renderAnalytics(analytics);
        } catch (error) {
            console.error('Failed to load analytics:', error);
        }
    }

    // Render analytics
    renderAnalytics(analytics) {
        const container = document.getElementById('analytics-content');
        if (!container) return;

        container.innerHTML = `
            <div class="md:col-span-2 lg:col-span-3">
                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                    <div class="bg-white p-6 rounded-2xl border border-[#D8CFC4]">
                        <div class="text-[#9A8D82] text-sm mb-2">Monthly Revenue</div>
                        <div class="text-2xl font-bold text-[#5A3E2B]">${analytics.monthlyRevenue.toLocaleString()} FCFA</div>
                    </div>
                    <div class="bg-white p-6 rounded-2xl border border-[#D8CFC4]">
                        <div class="text-[#9A8D82] text-sm mb-2">Average Order Value</div>
                        <div class="text-2xl font-bold text-[#5A3E2B]">${analytics.avgOrderValue.toLocaleString()} FCFA</div>
                    </div>
                    <div class="bg-white p-6 rounded-2xl border border-[#D8CFC4]">
                        <div class="text-[#9A8D82] text-sm mb-2">Conversion Rate</div>
                        <div class="text-2xl font-bold text-[#5A3E2B]">${analytics.conversionRate}%</div>
                    </div>
                    <div class="bg-white p-6 rounded-2xl border border-[#D8CFC4]">
                        <div class="text-[#9A8D82] text-sm mb-2">Customer Retention</div>
                        <div class="text-2xl font-bold text-[#5A3E2B]">${analytics.retentionRate}%</div>
                    </div>
                </div>
                
                <div class="grid lg:grid-cols-2 gap-6">
                    <div class="bg-white p-6 rounded-2xl border border-[#D8CFC4]">
                        <h4 class="font-bold mb-4">Top Categories</h4>
                        <div class="space-y-3">
                            ${analytics.topCategories.map(cat => `
                                <div class="flex items-center justify-between">
                                    <span>${this.escapeHtml(cat.name)}</span>
                                    <span class="font-bold">${cat.revenue.toLocaleString()} FCFA</span>
                                </div>
                            `).join('')}
                        </div>
                    </div>
                    
                    <div class="bg-white p-6 rounded-2xl border border-[#D8CFC4]">
                        <h4 class="font-bold mb-4">Customer Acquisition</h4>
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <span>New Customers This Month</span>
                                <span class="font-bold">${analytics.newCustomers}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span>Returning Customers</span>
                                <span class="font-bold">${analytics.returningCustomers}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    // Load reviews
    async loadReviews() {
        const { page, limit } = this.pagination.reviews;
        const filters = this.filters.reviews;
        
        try {
            const response = await this.apiCall('GET', '/reviews');
            this.dataCache.reviews = response.reviews; // Cache for search
            this.renderReviews(response.reviews);
            this.pagination.reviews.total = response.total;
            this.renderPagination('reviews');
        } catch (error) {
            console.error('Failed to load reviews:', error);
        }
    }

    // Render reviews
    renderReviews(reviews) {
        const container = document.getElementById('reviews-list');
        if (!container) return;

        container.innerHTML = reviews.map(review => `
            <div class="bg-white p-4 rounded-xl border border-[#D8CFC4] card-shadow">
                <div class="flex items-start justify-between mb-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-[#F3EEE7] rounded-full flex items-center justify-center">
                            <span class="material-symbols-outlined text-gray-600">person</span>
                        </div>
                        <div>
                            <div class="font-bold">${this.escapeHtml(review.customer_name)}</div>
                            <div class="text-sm text-[#9A8D82]">${this.escapeHtml(review.product_name)}</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-1">
                        ${Array.from({ length: 5 }, (_, i) => `
                            <span class="material-symbols-outlined text-sm ${i < review.rating ? 'text-yellow-400' : 'text-gray-300'}">
                                star
                            </span>
                        `).join('')}
                    </div>
                </div>
                <p class="text-[#6F5C4C] mb-3">${this.escapeHtml(review.comment)}</p>
                <div class="flex items-center justify-between text-sm text-[#9A8D82]">
                    <span>${new Date(review.created_at).toLocaleDateString()}</span>
                    <div class="flex items-center gap-2">
                        <button onclick="adminPanel.approveReview(${review.id})" 
                                class="text-green-600 hover:text-green-700">
                            Approve
                        </button>
                        <button onclick="adminPanel.deleteReview(${review.id})" 
                                class="text-red-600 hover:text-red-700">
                            Delete
                        </button>
                    </div>
                </div>
            </div>
        `).join('');
    }

    // Load team members
    async loadTeam() {
        try {
            const team = await this.apiCall('GET', '/team');
            this.dataCache.team = team; // Cache for search
            this.renderTeam(team);
        } catch (error) {
            console.error('Failed to load team:', error);
        }
    }

    // Render team members
    renderTeam(team) {
        const container = document.getElementById('team-grid');
        if (!container) return;

        container.innerHTML = team.map(member => `
            <div class="bg-white p-6 rounded-2xl border border-[#D8CFC4] text-center card-shadow">
                <img src="${member.image}" 
                     alt="${member.name}"
                     class="w-24 h-24 rounded-full mx-auto mb-4 object-cover">
                <h4 class="font-bold mb-1">${this.escapeHtml(member.name)}</h4>
                <p class="text-[#6F5C4C] text-sm mb-4">${this.escapeHtml(member.role)}</p>
                <div class="flex justify-center gap-2">
                    <button onclick="adminPanel.openTeamModal(${member.id})" 
                            class="btn btn-sm btn-secondary">
                        Edit
                    </button>
                    <button onclick="adminPanel.deleteTeamMember(${member.id})" 
                            class="btn btn-sm btn-danger">
                        Delete
                    </button>
                </div>
            </div>
        `).join('');
    }

    // Load promotions
    async loadPromotions() {
        try {
            const promotions = await this.apiCall('GET', '/promotions');
            this.dataCache.promotions = promotions; // Cache for search
            this.renderPromotions(promotions);
        } catch (error) {
            console.error('Failed to load promotions:', error);
        }
    }

    // Render promotions
    renderPromotions(promotions) {
        const container = document.getElementById('promotions-list');
        if (!container) return;

        container.innerHTML = promotions.map(promo => `
            <div class="bg-white p-4 rounded-xl border border-[#D8CFC4] card-shadow">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <div class="font-bold text-lg">${this.escapeHtml(promo.code)}</div>
                        <div class="text-sm text-[#9A8D82]">${promo.discount_percent}% OFF</div>
                    </div>
                    <span class="status-badge ${promo.status === 'Active' ? 'status-delivered' : 'status-cancelled'}">
                        ${promo.status}
                    </span>
                </div>
                <div class="flex justify-end gap-2">
                    <button onclick="adminPanel.openPromotionModal(${promo.id})" 
                            class="btn btn-sm btn-secondary">
                        Edit
                    </button>
                    <button onclick="adminPanel.deletePromotion(${promo.id})" 
                            class="btn btn-sm btn-danger">
                        Delete
                    </button>
                </div>
            </div>
        `).join('');
    }

    // Render pagination
    renderPagination(type) {
        const { page, limit, total } = this.pagination[type];
        const totalPages = Math.ceil(total / limit);
        
        const infoEl = document.getElementById(`${type}-pagination-info`);
        const buttonsEl = document.getElementById(`${type}-pagination`);
        
        if (infoEl) {
            const start = (page - 1) * limit + 1;
            const end = Math.min(page * limit, total);
            infoEl.textContent = `Showing ${start}-${end} of ${total}`;
        }
        
        if (buttonsEl) {
            let buttons = '';
            
            // Previous button
            buttons += `
                <button onclick="adminPanel.changePage('${type}', ${page - 1})" 
                        ${page === 1 ? 'disabled' : ''}
                        class="pagination-button">
                    Previous
                </button>
            `;
            
            // Page numbers
            for (let i = 1; i <= totalPages; i++) {
                if (i === 1 || i === totalPages || (i >= page - 2 && i <= page + 2)) {
                    buttons += `
                        <button onclick="adminPanel.changePage('${type}', ${i})" 
                                ${page === i ? 'class="pagination-button active"' : 'class="pagination-button"'}>
                            ${i}
                        </button>
                    `;
                } else if (i === page - 3 || i === page + 3) {
                    buttons += `<span class="px-2">...</span>`;
                }
            }
            
            // Next button
            buttons += `
                <button onclick="adminPanel.changePage('${type}', ${page + 1})" 
                        ${page === totalPages ? 'disabled' : ''}
                        class="pagination-button">
                    Next
                </button>
            `;
            
            buttonsEl.innerHTML = buttons;
        }
    }

    // Change page
    changePage(type, newPage) {
        const { total, limit } = this.pagination[type];
        const totalPages = Math.ceil(total / limit);
        
        if (newPage >= 1 && newPage <= totalPages) {
            this.pagination[type].page = newPage;
            this.loadViewData(type === 'orders' ? 'orders' : 
                             type === 'products' ? 'products' :
                             type === 'customers' ? 'customers' :
                             type === 'inventory' ? 'inventory' :
                             type === 'reviews' ? 'reviews' : 'dashboard');
        }
    }

    // Filter data (simplified - just reloads data)
    filterOrders() {
        const status = document.getElementById('order-status-filter').value;
        
        if (!this.dataCache.orders) return;

        if (!status) {
            this.renderOrders(this.dataCache.orders);
            return;
        }

        const filtered = this.dataCache.orders.filter(order => order.status === status);
        this.renderOrders(filtered);
    }

    filterProducts() {
        this.loadProducts();
    }

    filterCustomers(query = null) {
        if (query === null) {
            const input = document.getElementById('customer-search');
            query = input ? input.value : '';
        }
        
        const searchTerm = String(query).toLowerCase().trim();
        
        if (this.dataCache.customers) {
            const filtered = this.dataCache.customers.filter(c => c.name.toLowerCase().includes(searchTerm) || c.email.toLowerCase().includes(searchTerm));
            this.renderCustomers(filtered);
        }
    }

    filterInventory() {
        this.loadInventory();
    }

    filterReviews() {
        this.loadReviews();
    }

    // Handle search
    handleSearch(query) {
        query = query.toLowerCase().trim();
        
        if (!query) {
            // Restore original data from cache if search is cleared
            if (this.currentView === 'orders' && this.dataCache.orders) this.renderOrders(this.dataCache.orders);
            if (this.currentView === 'products' && this.dataCache.products) this.renderProducts(this.dataCache.products);
            if (this.currentView === 'categories' && this.dataCache.categoriesList) this.renderCategories(this.dataCache.categoriesList);
            if (this.currentView === 'inventory' && this.dataCache.inventory) this.renderInventory(this.dataCache.inventory);
            if (this.currentView === 'customers' && this.dataCache.customers) this.renderCustomers(this.dataCache.customers);
            if (this.currentView === 'reviews' && this.dataCache.reviews) this.renderReviews(this.dataCache.reviews);
            if (this.currentView === 'team' && this.dataCache.team) this.renderTeam(this.dataCache.team);
            if (this.currentView === 'promotions' && this.dataCache.promotions) this.renderPromotions(this.dataCache.promotions);
            return;
        }

        // Filter logic based on current view
        let filtered = [];
        switch(this.currentView) {
            case 'orders':
                filtered = (this.dataCache.orders || []).filter(o => 
                    o.order_id.toLowerCase().includes(query) || 
                    o.customer_name?.toLowerCase().includes(query)
                );
                this.renderOrders(filtered);
                break;
            case 'products':
                filtered = (this.dataCache.products || []).filter(p => p.name.toLowerCase().includes(query));
                this.renderProducts(filtered);
                break;
            case 'categories':
                filtered = (this.dataCache.categoriesList || []).filter(c => c.name.toLowerCase().includes(query));
                this.renderCategories(filtered);
                break;
            case 'inventory':
                filtered = (this.dataCache.inventory || []).filter(i => i.name.toLowerCase().includes(query));
                this.renderInventory(filtered);
                break;
            case 'customers':
                filtered = (this.dataCache.customers || []).filter(c => 
                    c.name.toLowerCase().includes(query) || 
                    c.email.toLowerCase().includes(query)
                );
                this.renderCustomers(filtered);
                break;
            case 'team':
                filtered = (this.dataCache.team || []).filter(t => t.name.toLowerCase().includes(query));
                this.renderTeam(filtered);
                break;
        }
        
        // Note: Pagination is temporarily disabled during search in this simple implementation
    }

    // Update chart period
    updateChartPeriod() {
        this.renderSalesChart();
    }

    // Open modals
    async openProductModal(id = null) {
        const modal = document.getElementById('productModal');
        const title = document.getElementById('product-modal-title');
        const form = document.getElementById('product-form');
        
        if (id) {
            title.textContent = 'Edit Product';
            try {
                const product = await this.apiCall('GET', `/products/${id}`);
                this.populateProductForm(product);
            } catch (error) {
                this.showNotification('Failed to load product', 'error');
                return;
            }
        } else {
            title.textContent = 'Add New Product';
            form.reset();
            document.getElementById('prod-img-preview-container').classList.add('hidden');
            document.getElementById('prod-model-name').textContent = '';
            
            // Reset dimension inputs if they exist
            if (document.getElementById('dim-length')) {
                document.getElementById('dim-length').value = '';
                document.getElementById('dim-width').value = '';
                document.getElementById('dim-height').value = '';
            }
        }

        // Inject Dimension Inputs if not present
        const dimInput = document.getElementById('prod-dimensions');
        if (dimInput && !document.getElementById('dimension-inputs-container')) {
            // Hide original input
            dimInput.style.display = 'none';
            
            const container = document.createElement('div');
            container.id = 'dimension-inputs-container';
            container.className = 'grid grid-cols-3 gap-2 mt-1';
            container.innerHTML = `
                <div>
                    <label class="text-xs text-gray-500">Length (cm)</label>
                    <input type="number" id="dim-length" class="w-full rounded-md border-gray-300 shadow-sm focus:border-olive focus:ring-olive sm:text-sm border p-2" placeholder="L">
                </div>
                <div>
                    <label class="text-xs text-gray-500">Width (cm)</label>
                    <input type="number" id="dim-width" class="w-full rounded-md border-gray-300 shadow-sm focus:border-olive focus:ring-olive sm:text-sm border p-2" placeholder="W">
                </div>
                <div>
                    <label class="text-xs text-gray-500">Height (cm)</label>
                    <input type="number" id="dim-height" class="w-full rounded-md border-gray-300 shadow-sm focus:border-olive focus:ring-olive sm:text-sm border p-2" placeholder="H">
                </div>
            `;
            dimInput.parentNode.insertBefore(container, dimInput.nextSibling);
        }
        
        modal.classList.add('active');
    }

    populateProductForm(product) {
        document.getElementById('prod-id').value = product.id;
        document.getElementById('prod-name').value = product.name;
        document.getElementById('prod-cat').value = product.category_id || '';
        document.getElementById('prod-desc').value = product.description || '';
        document.getElementById('prod-price').value = product.price;
        document.getElementById('prod-original-price').value = product.original_price || '';
        document.getElementById('prod-stock').value = product.stock;
        document.getElementById('prod-material').value = product.material || '';
        document.getElementById('prod-dimensions').value = product.dimensions || '';
        document.getElementById('prod-ar-enabled').checked = product.ar_enabled || false;
        
        // Populate split dimension fields
        if (product.dimensions) {
            // Expected format: "100x50x30 cm" or similar
            const parts = product.dimensions.toLowerCase().replace('cm', '').split('x');
            if (parts.length === 3) {
                document.getElementById('dim-length').value = parts[0].trim();
                document.getElementById('dim-width').value = parts[1].trim();
                document.getElementById('dim-height').value = parts[2].trim();
            }
        } else {
            document.getElementById('dim-length').value = '';
            document.getElementById('dim-width').value = '';
            document.getElementById('dim-height').value = '';
        }

        if (product.image) {
            const preview = document.getElementById('prod-img-preview');
            const container = document.getElementById('prod-img-preview-container');
            if (preview) preview.src = product.image;
            if (container) container.classList.remove('hidden');
        }
    }

    async openCategoryModal(id = null) {
        const modal = document.getElementById('categoryModal');
        const title = document.getElementById('category-modal-title');
        const form = document.querySelector('#categoryModal form');
        
        if (id) {
            title.textContent = 'Edit Category';
            try {
                const category = await this.apiCall('GET', `/categories/${id}`);
                document.getElementById('cat-id').value = category.id;
                document.getElementById('cat-name').value = category.name;
                document.getElementById('cat-desc').value = category.description || '';
                
                if (category.image) {
                    const preview = document.getElementById('cat-img-preview');
                    const container = document.getElementById('cat-img-preview-container');
                    if (preview) preview.src = category.image;
                    if (container) container.classList.remove('hidden');
                }
            } catch (error) {
                this.showNotification('Failed to load category', 'error');
                return;
            }
        } else {
            title.textContent = 'Add New Category';
            form.reset();
            document.getElementById('cat-img-preview-container').classList.add('hidden');
        }
        
        modal.classList.add('active');
    }

    async openOrderModal(id) {
        const modal = document.getElementById('orderModal');
        
        try {
            const order = await this.apiCall('GET', `/orders/${id}`);
            const items = await this.apiCall('GET', `/orders/${id}/items`);
            
            document.getElementById('modal-order-id').textContent = order.order_id;
            document.getElementById('modal-order-customer').textContent = order.customer_name;
            document.getElementById('modal-order-date').textContent = new Date(order.created_at).toLocaleDateString();
            document.getElementById('modal-order-total').textContent = `${parseFloat(order.total_amount).toLocaleString()} FCFA`;
            
            const statusEl = document.getElementById('modal-order-status');
            statusEl.textContent = order.status;
            statusEl.className = `px-3 py-1 rounded-full text-xs font-bold status-${order.status.toLowerCase()}`;
            
            const statusSelect = document.getElementById('order-status-select');
            statusSelect.value = order.status;
            statusSelect.dataset.orderId = order.id;
            
            const itemsContainer = document.getElementById('order-items-list');
            itemsContainer.innerHTML = `
                <h4 class="font-bold mb-3">Order Items</h4>
                <div class="space-y-2">
                    ${items.map(item => `
                        <div class="flex justify-between items-center border-b border-[#D8CFC4] pb-2">
                            <div>
                                <span>${this.escapeHtml(item.product_name)} x${item.quantity}</span>
                                ${item.custom_dimensions ? `<div class="text-xs text-blue-600 font-bold mt-0.5">Custom Size: ${this.escapeHtml(item.custom_dimensions)}</div>` : ''}
                            </div>
                            <span class="font-medium">${parseFloat(item.price_at_purchase).toLocaleString()} FCFA</span>
                        </div>
                    `).join('')}
                </div>
            `;
            
            modal.classList.add('active');
        } catch (error) {
            this.showNotification('Failed to load order details', 'error');
        }
    }

    async openTeamModal(id = null) {
        const modal = document.getElementById('teamModal');
        const title = document.getElementById('team-modal-title');
        
        if (id) {
            title.textContent = 'Edit Team Member';
            try {
                const member = await this.apiCall('GET', `/team/${id}`);
                document.getElementById('team-id').value = member.id;
                document.getElementById('team-name').value = member.name;
                document.getElementById('team-role').value = member.role;
                
                if (member.image) {
                    const preview = document.getElementById('team-img-preview');
                    const container = document.getElementById('team-img-preview-container');
                    if (preview) preview.src = member.image;
                    if (container) container.classList.remove('hidden');
                }
            } catch (error) {
                this.showNotification('Failed to load team member', 'error');
                return;
            }
        } else {
            title.textContent = 'Add Team Member';
            document.querySelector('#teamModal form').reset();
            document.getElementById('team-img-preview-container').classList.add('hidden');
        }
        
        modal.classList.add('active');
    }

    async openPromotionModal(id = null) {
        const modal = document.getElementById('promotionModal');
        const title = document.getElementById('promotion-modal-title');
        
        if (id) {
            title.textContent = 'Edit Promotion';
            try {
                const promo = await this.apiCall('GET', `/promotions/${id}`);
                document.getElementById('promotion-id').value = promo.id;
                document.getElementById('promotion-code').value = promo.code;
                document.getElementById('promotion-discount').value = promo.discount_percent;
                document.getElementById('promotion-status').value = promo.status;
            } catch (error) {
                this.showNotification('Failed to load promotion', 'error');
                return;
            }
        } else {
            title.textContent = 'Add Promotion';
            document.querySelector('#promotionModal form').reset();
        }
        
        modal.classList.add('active');
    }

    // Save operations
    async saveProduct(event) {
        event.preventDefault();
        this.showLoading();

        // Combine dimensions
        const l = document.getElementById('dim-length')?.value;
        const w = document.getElementById('dim-width')?.value;
        const h = document.getElementById('dim-height')?.value;
        
        if (l && w && h) {
            document.getElementById('prod-dimensions').value = `${l}x${w}x${h} cm`;
        }
        
        const formData = new FormData();
        formData.append('id', document.getElementById('prod-id').value);
        formData.append('name', document.getElementById('prod-name').value);
        formData.append('description', document.getElementById('prod-desc').value);
        formData.append('price', document.getElementById('prod-price').value);
        formData.append('stock', document.getElementById('prod-stock').value);
        formData.append('category_id', document.getElementById('prod-cat').value);
        formData.append('original_price', document.getElementById('prod-original-price').value);
        formData.append('material', document.getElementById('prod-material').value);
        formData.append('dimensions', document.getElementById('prod-dimensions').value);
        formData.append('ar_enabled', document.getElementById('prod-ar-enabled').checked ? 1 : 0);

        const imageFile = document.getElementById('prod-img').files[0];
        if (imageFile) formData.append('image', imageFile);

        const modelFile = document.getElementById('prod-model').files[0];
        if (modelFile) formData.append('model', modelFile);

        try {
            await this.apiCall('POST', '/products', formData);
            this.showNotification('Product saved successfully', 'success');
            this.closeProductModal();
            await this.loadProducts();
        } catch (error) {
            this.showNotification('Failed to save product', 'error');
        } finally {
            this.hideLoading();
        }
    }

    async saveCategory(event) {
        event.preventDefault();
        this.showLoading();
        
        const formData = new FormData();
        formData.append('id', document.getElementById('cat-id').value);
        formData.append('name', document.getElementById('cat-name').value);
        formData.append('description', document.getElementById('cat-desc').value);
        const imageFile = document.getElementById('cat-image').files[0];
        if (imageFile) formData.append('image', imageFile);
        
        try {
            await this.apiCall('POST', '/categories', formData);
            this.showNotification('Category saved successfully', 'success');
            this.closeCategoryModal();
            await this.loadCategoriesList();
            await this.loadCategories();
        } catch (error) {
            this.showNotification('Failed to save category', 'error');
        } finally {
            this.hideLoading();
        }

    }

    async updateOrderStatus() {
        const select = document.getElementById('order-status-select');
        const orderId = select.dataset.orderId;
        const status = select.value;
        
        if (!orderId) return;
        
        this.showLoading();
        
        try {
            await this.apiCall('PUT', `/orders/${orderId}/status`, { status });
            this.showNotification('Order status updated', 'success');
            this.closeOrderModal();
            await this.loadOrders();
        } catch (error) {
            this.showNotification('Failed to update order status', 'error');
        } finally {
            this.hideLoading();
        }
    }

    async saveTeamMember(event) {
        event.preventDefault();
        this.showLoading();
        
        const formData = new FormData();
        formData.append('id', document.getElementById('team-id').value);
        formData.append('name', document.getElementById('team-name').value);
        formData.append('role', document.getElementById('team-role').value);
        const imageFile = document.getElementById('team-image').files[0];
        if (imageFile) formData.append('image', imageFile);
        
        try {
            await this.apiCall('POST', '/team', formData);
            this.showNotification('Team member saved successfully', 'success');
            this.closeTeamModal();
            await this.loadTeam();
        } catch (error) {
            this.showNotification('Failed to save team member', 'error');
        } finally {
            this.hideLoading();
        }
    }

    async savePromotion(event) {
        event.preventDefault();
        this.showLoading();
        
        const data = {
            id: document.getElementById('promotion-id').value,
            code: document.getElementById('promotion-code').value,
            discount_percent: document.getElementById('promotion-discount').value,
            status: document.getElementById('promotion-status').value
        };

        try {
            await this.apiCall('POST', '/promotions', data);
            this.showNotification('Promotion saved successfully', 'success');
            this.closePromotionModal();
            await this.loadPromotions();
        } catch (error) {
            this.showNotification('Failed to save promotion', 'error');
        } finally {
            this.hideLoading();
        }
    }

    async saveGeneralSettings(event) {
        event.preventDefault();
        this.showLoading();
        
        const data = {
            contact_email: document.getElementById('setting-support-email').value,
            contact_phone: document.getElementById('setting-phone').value,
            contact_address: document.getElementById('setting-address').value
        };
        
        try {
            await this.apiCall('PUT', '/settings', data);
            this.showNotification('General settings saved', 'success');
        } catch (error) {
            this.showNotification('Failed to save settings', 'error');
        } finally {
            this.hideLoading();
        }
    }

    async saveHomeSettings(event) {
        event.preventDefault();
        this.showLoading();
        
        const data = {
            home_hero_title: document.getElementById('home-hero-title').value,
            home_hero_desc: document.getElementById('home-hero-desc').value
        };

        try {
            await this.apiCall('PUT', '/settings', data);
            this.showNotification('Home settings saved', 'success');
        } catch (error) {
            this.showNotification('Failed to save settings', 'error');
        } finally {
            this.hideLoading();
        }
    }

    async saveAboutSettings(event) {
        event.preventDefault();
        this.showLoading();

        const data = {
            about_hero_title: document.getElementById('about-hero-title').value,
            about_hero_desc: document.getElementById('about-hero-desc').value
        };
        
        try {
            await this.apiCall('PUT', '/settings', data);
            this.showNotification('About settings saved', 'success');
        } catch (error) {
            this.showNotification('Failed to save settings', 'error');
        } finally {
            this.hideLoading();
        }
    }

    async saveAdminAccount(event) {
        event.preventDefault();
        const email = document.getElementById('admin-email').value;
        const password = document.getElementById('admin-password').value;
        const confirmPassword = document.getElementById('admin-confirm-password').value;

        if (password && password !== confirmPassword) {
            this.showNotification('Passwords do not match', 'error');
            return;
        }

        this.showLoading();
        try {
            await this.apiCall('POST', '/admin/profile', { email, password });
            this.showNotification('Admin account updated successfully', 'success');
            document.getElementById('admin-password').value = '';
            document.getElementById('admin-confirm-password').value = '';
        } catch (error) {
            this.showNotification('Failed to update account', 'error');
        } finally {
            this.hideLoading();
        }
    }

    // Delete customer
    async deleteCustomer(id) {
        if (!confirm('Are you sure you want to delete this user? This action cannot be undone.')) return;
        
        this.showLoading();
        
        try {
            await this.apiCall('DELETE', `/customers/${id}`);
            this.showNotification('User deleted successfully', 'success');
            await this.loadCustomers();
        } catch (error) {
            this.showNotification(error.message || 'Failed to delete user', 'error');
        } finally {
            this.hideLoading();
        }
    }

    // Delete operations
    async deleteProduct(id) {
        if (!confirm('Are you sure you want to delete this product?')) return;
        
        this.showLoading();
        
        try {
            await this.apiCall('DELETE', `/products/${id}`);
            this.showNotification('Product deleted successfully', 'success');
            await this.loadProducts();
        } catch (error) {
            this.showNotification('Failed to delete product', 'error');
        } finally {
            this.hideLoading();
        }
    }

    async deleteCategory(id) {
        if (!confirm('Are you sure you want to delete this category?')) return;
        
        this.showLoading();
        
        try {
            await this.apiCall('DELETE', `/categories/${id}`);
            this.showNotification('Category deleted successfully', 'success');
            await this.loadCategoriesList();
            await this.loadCategories();
        } catch (error) {
            this.showNotification('Failed to delete category', 'error');
        } finally {
            this.hideLoading();
        }
    }

    async deleteOrder(id) {
        if (!confirm('Are you sure you want to delete this order?')) return;
        
        this.showLoading();
        
        try {
            await this.apiCall('DELETE', `/orders/${id}`);
            this.showNotification('Order deleted successfully', 'success');
            await this.loadOrders();
        } catch (error) {
            this.showNotification('Failed to delete order', 'error');
        } finally {
            this.hideLoading();
        }
    }

    async deleteTeamMember(id) {
        if (!confirm('Are you sure you want to delete this team member?')) return;
        
        this.showLoading();
        
        try {
            await this.apiCall('DELETE', `/team/${id}`);
            this.showNotification('Team member deleted successfully', 'success');
            await this.loadTeam();
        } catch (error) {
            this.showNotification('Failed to delete team member', 'error');
        } finally {
            this.hideLoading();
        }
    }

    async deletePromotion(id) {
        if (!confirm('Are you sure you want to delete this promotion?')) return;
        
        this.showLoading();
        
        try {
            await this.apiCall('DELETE', `/promotions/${id}`);
            this.showNotification('Promotion deleted successfully', 'success');
            await this.loadPromotions();
        } catch (error) {
            this.showNotification('Failed to delete promotion', 'error');
        } finally {
            this.hideLoading();
        }
    }

    async deleteReview(id) {
        if (!confirm('Are you sure you want to delete this review?')) return;
        
        this.showLoading();
        
        try {
            await this.apiCall('DELETE', `/reviews/${id}`);
            this.showNotification('Review deleted successfully', 'success');
            await this.loadReviews();
        } catch (error) {
            this.showNotification('Failed to delete review', 'error');
        } finally {
            this.hideLoading();
        }
    }

    async approveReview(id) {
        this.showLoading();
        
        try {
            await this.apiCall('PUT', `/reviews/${id}/approve`);
            this.showNotification('Review approved', 'success');
            await this.loadReviews();
        } catch (error) {
            this.showNotification('Failed to approve review', 'error');
        } finally {
            this.hideLoading();
        }
    }

    // Close modals
    closeProductModal() {
        document.getElementById('productModal').classList.remove('active');
        document.getElementById('product-form').reset();
        document.getElementById('prod-img-preview-container').classList.add('hidden');
    }

    closeCategoryModal() {
        document.getElementById('categoryModal').classList.remove('active');
    }

    closeOrderModal() {
        document.getElementById('orderModal').classList.remove('active');
    }

    closeTeamModal() {
        document.getElementById('teamModal').classList.remove('active');
    }

    closePromotionModal() {
        document.getElementById('promotionModal').classList.remove('active');
    }

    // Confirm Modal
    openConfirmModal(message, callback) {
        const modal = document.getElementById('confirmModal');
        const msgEl = document.getElementById('confirm-message');
        const btn = document.getElementById('confirm-action-btn');
        
        if (msgEl) msgEl.textContent = message;
        this.confirmCallback = callback;
        
        // Remove old listeners to prevent stacking
        const newBtn = btn.cloneNode(true);
        btn.parentNode.replaceChild(newBtn, btn);
        
        newBtn.addEventListener('click', () => {
            if (this.confirmCallback) this.confirmCallback();
            this.closeConfirmModal();
        });
        
        modal.classList.add('active');
    }

    closeConfirmModal() {
        document.getElementById('confirmModal').classList.remove('active');
        this.confirmCallback = null;
    }

    // Restock modal
    async openRestockModal(productId) {
        const modal = document.getElementById('restockModal');
        const productName = document.getElementById('restock-product-name');
        
        if (productName) {
            productName.textContent = `Adding stock for product ID: ${productId}`;
        }
        
        document.getElementById('restock-prod-id').value = productId;
        document.getElementById('restock-qty').value = '';
        modal.classList.add('active');
    }

    async submitRestock(event) {
        event.preventDefault();
        const productId = document.getElementById('restock-prod-id').value;
        const qty = document.getElementById('restock-qty').value;
        
        if (!qty || qty < 1) {
            this.showNotification('Please enter a valid quantity', 'error');
            return;
        }
        
        this.showLoading();
        
        try {
            await this.apiCall('PUT', `/inventory/${productId}/restock`, { quantity: qty });
            this.showNotification('Product restocked successfully', 'success');
            this.closeRestockModal();
            await this.loadInventory();
            if (this.currentView === 'dashboard') {
                await this.loadDashboardData();
            }
        } catch (error) {
            this.showNotification('Failed to restock product', 'error');
        } finally {
            this.hideLoading();
        }
    }

    closeRestockModal() {
        document.getElementById('restockModal').classList.remove('active');
    }

    // View customer
    async viewCustomer(id) {
        this.showLoading();
        try {
            // Fetch user details
            const user = await this.apiCall('GET', `/customers/${id}`);
            // Fetch user orders
            const orders = await this.apiCall('GET', `/orders?user_id=${id}`);

            document.getElementById('cust-modal-name').textContent = user.name;
            document.getElementById('cust-modal-email').textContent = user.email;
            document.getElementById('cust-modal-joined').textContent = new Date(user.created_at).toLocaleDateString();
            document.getElementById('cust-modal-avatar').textContent = user.name.charAt(0).toUpperCase();
            document.getElementById('cust-modal-points').textContent = user.points || 0;

            document.getElementById('cust-modal-orders').textContent = orders.length;
            const totalSpent = orders.reduce((sum, order) => sum + parseFloat(order.total_amount), 0);
            document.getElementById('cust-modal-spent').textContent = `${totalSpent.toLocaleString()} FCFA`;

            const historyContainer = document.getElementById('cust-modal-history');
            if (orders.length === 0) {
                historyContainer.innerHTML = '<p class="text-[#9A8D82] text-sm">No orders found.</p>';
            } else {
                historyContainer.innerHTML = orders.map(order => `
                    <div class="flex justify-between items-center p-3 bg-[#F3EEE7] rounded-lg">
                        <div>
                            <p class="font-bold text-sm">${order.order_id}</p>
                            <p class="text-xs text-[#9A8D82]">${new Date(order.created_at).toLocaleDateString()}</p>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-sm">${parseFloat(order.total_amount).toLocaleString()} FCFA</p>
                            <span class="status-badge status-${order.status.toLowerCase()} text-[10px]">${order.status}</span>
                        </div>
                    </div>
                `).join('');
            }

            document.getElementById('customerModal').classList.add('active');
        } catch (error) {
            this.showNotification('Failed to load customer details', 'error');
        } finally {
            this.hideLoading();
        }
    }

    // Export orders
    async exportOrders() {
        if (!this.dataCache.orders || this.dataCache.orders.length === 0) {
            this.showNotification('No orders to export', 'warning');
            return;
        }

        this.showLoading();
        
        try {
            const headers = ['Order ID', 'Customer', 'Amount', 'Status', 'Date', 'Items Count'];
            const rows = this.dataCache.orders.map(order => [
                order.order_id,
                `"${order.customer_name}"`, // Quote to handle commas in names
                order.total_amount,
                order.status,
                new Date(order.created_at).toLocaleDateString(),
                order.items_count
            ]);

            const csvContent = [
                headers.join(','),
                ...rows.map(row => row.join(','))
            ].join('\n');
            
            // Create download link
            const blob = new Blob([csvContent], { type: 'text/csv' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `orders_${new Date().toISOString().split('T')[0]}.csv`;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            window.URL.revokeObjectURL(url);
            
            this.showNotification('Orders exported successfully', 'success');
        } catch (error) {
            this.showNotification('Failed to export orders', 'error');
        } finally {
            this.hideLoading();
        }
    }

    // Notifications Logic
    async loadNotifications() {
        try {
            const notifications = await this.apiCall('GET', '/notifications');
            if (!Array.isArray(notifications)) return;

            const list = document.getElementById('all-notifications-list');
            const dropdownList = document.getElementById('notification-list');
            const countBadge = document.getElementById('notification-count');
            
            const unreadCount = notifications.filter(n => !n.is_read).length;
            if (countBadge) {
                countBadge.textContent = unreadCount;
                countBadge.classList.toggle('hidden', unreadCount === 0);
            }

            const renderNotif = (n) => `
                <div class="p-4 flex items-start gap-4 border-b border-[#D8CFC4] ${n.is_read ? 'bg-white' : 'bg-[#F3EEE7]'}">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center bg-${n.type === 'success' ? 'green' : n.type === 'warning' ? 'yellow' : 'blue'}-100 text-${n.type === 'success' ? 'green' : n.type === 'warning' ? 'yellow' : 'blue'}-600">
                        <span class="material-symbols-outlined text-sm">notifications</span>
                    </div>
                    <div>
                        <p class="text-sm text-[#6F5C4C]">${this.escapeHtml(n.message)}</p>
                        <p class="text-xs text-[#9A8D82] mt-1">${new Date(n.created_at).toLocaleString()}</p>
                    </div>
                </div>
            `;

            if (list) list.innerHTML = notifications.map(renderNotif).join('');
            if (dropdownList) dropdownList.innerHTML = notifications.slice(0, 5).map(renderNotif).join('');

        } catch (error) {
            console.error('Failed to load notifications', error);
        }
    }

    // Logout - Just goes back to home
    async logout(event) {
        event.preventDefault();
        
        this.openConfirmModal('Exit admin panel?', () => {
            this.showNotification('Exiting admin panel', 'info');
            setTimeout(() => {
                // In a real application, this would redirect to the main site
                window.location.href = 'index.php';
                console.log('Redirecting to home page...');
            }, 1000);
        });
    }

    // Toggle sidebar
    toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('mobile-overlay');
        
        if (sidebar) {
            sidebar.classList.toggle('sidebar-hidden');
        }
        
        if (sidebar && sidebar.classList.contains('sidebar-hidden')) {
            if (overlay) overlay.classList.add('hidden');
        } else {
            if (overlay) overlay.classList.remove('hidden');
        }
    }

    // Notification system
    showNotification(message, type = 'success') {
        const toast = document.getElementById('notification-toast');
        const messageEl = document.getElementById('notification-message');
        const iconEl = document.getElementById('notification-icon');
        
        if (!toast || !messageEl || !iconEl) return;
        
        // Set message and icon
        messageEl.textContent = message;
        
        const icons = {
            success: 'check_circle',
            error: 'error',
            warning: 'warning',
            info: 'info'
        };
        
        iconEl.textContent = icons[type] || icons.success;
        
        // Set classes
        toast.className = 'toast';
        toast.classList.add(`toast-${type}`);
        toast.classList.remove('hidden');
        
        // Auto-hide after 5 seconds
        setTimeout(() => {
            this.hideNotification();
        }, 5000);
    }

    hideNotification() {
        const toast = document.getElementById('notification-toast');
        if (toast) {
            toast.classList.add('hidden');
        }
    }

    // Loading overlay
    showLoading() {
        const overlay = document.getElementById('loading-overlay');
        if (overlay) {
            overlay.classList.remove('hidden');
        }
    }

    hideLoading() {
        const overlay = document.getElementById('loading-overlay');
        if (overlay) {
            overlay.classList.add('hidden');
        }
    }
}

// Initialize admin panel
const adminPanel = new AdminPanel();

// Global functions for HTML event handlers
function switchView(viewId, linkElement) {
    adminPanel.switchView(viewId, linkElement);
}

function toggleSidebar() {
    adminPanel.toggleSidebar();
}

function logout(event) {
    adminPanel.logout(event);
}

function openProductModal(id) {
    adminPanel.openProductModal(id);
}

function closeProductModal() {
    adminPanel.closeProductModal();
}

function openCategoryModal(id) {
    adminPanel.openCategoryModal(id);
}

function closeCategoryModal() {
    adminPanel.closeCategoryModal();
}

function openOrderModal(id) {
    adminPanel.openOrderModal(id);
}

function closeOrderModal() {
    adminPanel.closeOrderModal();
}

function updateOrderStatus() {
    adminPanel.updateOrderStatus();
}

function openTeamModal(id) {
    adminPanel.openTeamModal(id);
}

function closeTeamModal() {
    adminPanel.closeTeamModal();
}

function openPromotionModal(id) {
    adminPanel.openPromotionModal(id);
}

function closePromotionModal() {
    adminPanel.closePromotionModal();
}

function openRestockModal(id) {
    adminPanel.openRestockModal(id);
}

function closeRestockModal() {
    adminPanel.closeRestockModal();
}

function closeConfirmModal() {
    adminPanel.closeConfirmModal();
}

function confirmAction() {
    if (adminPanel.confirmAction) {
        adminPanel.confirmAction();
    }
}

function submitRestock(event) {
    adminPanel.submitRestock(event);
}

function filterOrders() {
    adminPanel.filterOrders();
}

function filterProducts() {
    adminPanel.filterProducts();
}

function filterCustomers() {
    adminPanel.filterCustomers();
}

function deleteCustomer(id) {
    adminPanel.deleteCustomer(id);
}

function filterInventory() {
    adminPanel.filterInventory();
}

function filterReviews() {
    adminPanel.filterReviews();
}

function handleSearch(event) {
    adminPanel.handleSearch(event.target.value);
}

function updateChartPeriod() {
    adminPanel.updateChartPeriod();
}

function exportOrders() {
    adminPanel.exportOrders();
}

function saveProduct(event) {
    adminPanel.saveProduct(event);
}

function saveCategory(event) {
    adminPanel.saveCategory(event);
}

function saveTeamMember(event) {
    adminPanel.saveTeamMember(event);
}

function savePromotion(event) {
    adminPanel.savePromotion(event);
}

function saveGeneralSettings(event) {
    adminPanel.saveGeneralSettings(event);
}

function saveHomeSettings(event) {
    adminPanel.saveHomeSettings(event);
}

function saveAboutSettings(event) {
    adminPanel.saveAboutSettings(event);
}

function saveAdminAccount(event) {
    adminPanel.saveAdminAccount(event);
}

function markNotificationsAsRead() {
    adminPanel.apiCall('POST', '/notifications/read').then(() => {
        adminPanel.loadNotifications();
        adminPanel.showNotification('All notifications marked as read', 'success');
    });
}

function clearAllNotifications() {
    adminPanel.apiCall('DELETE', '/notifications/clear').then(() => adminPanel.loadNotifications());
}

// Initialize on DOM ready
document.addEventListener('DOMContentLoaded', () => {
    adminPanel.init();
});
