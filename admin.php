<?php
session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HomFit Admin - Dashboard Overview</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Prevent unauthorized access via back button cache
        window.addEventListener('pageshow', function(event) {
            if (event.persisted) {
                window.location.reload();
                return;
            }
            fetch('api_auth.php?action=check_session')
                .then(response => response.json())
                .then(data => {
                    if (!data.isLoggedIn || data.user.role !== 'admin') {
                        window.location.replace('login.php');
                    }
                });
        });
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <style>
        :root {
            --brand-gold: #D4AF37;
            --brand-gold-light: #C9A24D;
            --brand-bg-cream: #F7F7F5;
            --brand-dark: #1A1A1A;
            --brand-green: #6E7F6A;
        }
        body { font-family: 'Inter', sans-serif; background-color: var(--brand-bg-cream); }
        .serif { font-family: 'Playfair Display', serif; }
        .sidebar-bg { background-color: var(--brand-dark); }
        .text-gold { color: var(--brand-gold); }
        .bg-gold { background-color: var(--brand-gold); }
        .card-shadow { box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.05); }
        .text-espresso { color: #3A2E24; }
        .material-symbols-outlined {
            font-family: 'Material Symbols Outlined';
            font-weight: normal;
            font-style: normal;
            font-size: 24px;
            display: inline-block;
            line-height: 1;
            text-transform: none;
            letter-spacing: normal;
            word-wrap: normal;
            white-space: nowrap;
            direction: ltr;
            vertical-align: middle;
        }
        
        /* Animations */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-in-up {
            animation: fadeInUp 0.6s ease-out forwards;
        }
        
        /* Sidebar transition */
        aside {
            transition: transform 0.3s ease-in-out;
        }
        
        @media (max-width: 1024px) {
            .sidebar-hidden {
                transform: translateX(-100%);
            }
        }

        /* Modal Styles */
        .modal {
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }
        .modal.active {
            opacity: 1;
            visibility: visible;
        }
        .modal-content {
            transform: translateY(-30px);
            opacity: 0;
            transition: transform 0.3s ease, opacity 0.3s ease;
        }
        .modal.active .modal-content {
            transform: translateY(0);
            opacity: 1;
        }
        tr.fade-out {
            opacity: 0; transition: opacity 0.5s;
        }
    </style>
</head>
<body class="flex min-h-screen text-gray-800">

    <!-- Mobile Overlay -->
    <div id="mobile-overlay" class="fixed inset-0 bg-black/50 z-20 hidden lg:hidden" onclick="toggleSidebar()"></div>

    <aside id="sidebar" class="w-64 sidebar-bg text-white flex flex-col fixed lg:sticky top-0 h-screen z-30 sidebar-hidden lg:transform-none">
        <div class="p-6 mb-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-white rounded-lg p-1 flex items-center justify-center">
                    <img src="images/logo.png" class="w-full h-full object-contain" alt="Logo">
                </div>
                <span class="font-bold text-lg tracking-tight">HomFit</span>
            </div>
            <button onclick="toggleSidebar()" class="lg:hidden text-gray-400 hover:text-white">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <nav class="flex-1 px-4 space-y-1 overflow-y-auto">
            <a href="#" onclick="switchView('dashboard', this); return false;" class="nav-item flex items-center gap-4 px-4 py-3 bg-gold text-[#121212] rounded-lg font-bold shadow-lg shadow-orange-900/20">
                <span class="material-symbols-outlined text-[20px]">grid_view</span> DASHBOARD
            </a>
            <a href="#" onclick="switchView('orders', this); return false;" class="nav-item flex items-center gap-4 px-4 py-3 hover:bg-white/10 rounded-lg transition text-gray-300 hover:text-white">
                <span class="material-symbols-outlined text-[20px]">shopping_cart</span> ORDERS
            </a>
            <a href="#" onclick="switchView('products', this); return false;" class="nav-item flex items-center gap-4 px-4 py-3 hover:bg-white/10 rounded-lg transition text-gray-300 hover:text-white">
                <span class="material-symbols-outlined text-[20px]">inventory_2</span> PRODUCTS
            </a>
            <a href="#" onclick="switchView('categories', this); return false;" class="nav-item flex items-center gap-4 px-4 py-3 hover:bg-white/10 rounded-lg transition text-gray-300 hover:text-white">
                <span class="material-symbols-outlined text-[20px]">layers</span> CATEGORIES
            </a>
            <a href="#" onclick="switchView('inventory', this); return false;" class="nav-item flex items-center gap-4 px-4 py-3 hover:bg-white/10 rounded-lg transition text-gray-300 hover:text-white">
                <span class="material-symbols-outlined text-[20px]">archive</span> INVENTORY
            </a>
            <a href="#" onclick="switchView('analytics', this); return false;" class="nav-item flex items-center gap-4 px-4 py-3 hover:bg-white/10 rounded-lg transition text-gray-300 hover:text-white">
                <span class="material-symbols-outlined text-[20px]">bar_chart</span> ANALYTICS
            </a>
            <a href="#" onclick="switchView('customers', this); return false;" class="nav-item flex items-center gap-4 px-4 py-3 hover:bg-white/10 rounded-lg transition text-gray-300 hover:text-white">
                <span class="material-symbols-outlined text-[20px]">group</span> CUSTOMERS
            </a>
            <a href="#" onclick="switchView('notifications', this); return false;" class="nav-item flex items-center gap-4 px-4 py-3 hover:bg-white/10 rounded-lg transition text-gray-300 hover:text-white">
                <span class="material-symbols-outlined text-[20px]">notifications</span> NOTIFICATIONS
            </a>
            <div class="px-4 pt-6 mt-6 border-t border-white/10 text-xs font-bold text-gray-500 uppercase tracking-wider">Website Content</div>
            <a href="#" onclick="switchView('promotions', this); return false;" class="nav-item flex items-center gap-4 px-4 py-3 hover:bg-white/10 rounded-lg transition text-gray-300 hover:text-white">
                <span class="material-symbols-outlined text-[20px]">campaign</span> PROMOTIONS
            </a>
            <a href="#" onclick="switchView('about', this); return false;" class="nav-item flex items-center gap-4 px-4 py-3 hover:bg-white/10 rounded-lg transition text-gray-300 hover:text-white">
                <span class="material-symbols-outlined text-[20px]">info</span> ABOUT HOMFIT
            </a>
            <a href="#" onclick="switchView('team', this); return false;" class="nav-item flex items-center gap-4 px-4 py-3 hover:bg-white/10 rounded-lg transition text-gray-300 hover:text-white">
                <span class="material-symbols-outlined text-[20px]">diversity_3</span> HOMFIT TEAM
            </a>
            <a href="#" onclick="switchView('contact', this); return false;" class="nav-item flex items-center gap-4 px-4 py-3 hover:bg-white/10 rounded-lg transition text-gray-300 hover:text-white">
                <span class="material-symbols-outlined text-[20px]">contact_support</span> CONTACT DETAILS
            </a>
            <div class="mt-6 pt-6 border-t border-white/10">
                <a href="#" onclick="switchView('settings', this); return false;" class="nav-item flex items-center gap-4 px-4 py-3 hover:bg-white/10 rounded-lg transition text-gray-300 hover:text-white">
                    <span class="material-symbols-outlined text-[20px]">settings</span> SETTINGS
                </a>
            </div>
        </nav>
        
        <div class="p-4 border-t border-white/10">
            <a href="#" onclick="logout(event)" class="flex items-center gap-4 px-4 py-3 hover:bg-white/10 rounded-lg transition text-sm text-gray-400 hover:text-white">
                <span class="material-symbols-outlined text-[20px]">logout</span> Sign Out
            </a>
        </div>
    </aside>

    <main class="flex-1 p-4 md:p-8 overflow-y-auto">
        <div class="flex justify-between items-center mb-10">
            <div class="flex items-center gap-4">
                <button onclick="toggleSidebar()" class="lg:hidden p-2 hover:bg-gray-100 rounded-lg">
                    <span class="material-symbols-outlined">menu</span>
                </button>
                <div>
                    <h1 id="page-title" class="text-3xl font-bold serif text-gray-900">Dashboard Overview</h1>
                    <p class="text-gray-500 text-sm mt-1">Welcome back, Admin</p>
                </div>
            </div>
            
            <div class="flex items-center gap-6">
                <div class="relative hidden md:flex items-center">
                    <span class="material-symbols-outlined text-base text-gray-400 absolute left-3">search</span>
                    <input type="text" id="header-search" placeholder="Search..." autocomplete="off" class="pl-10 pr-4 py-2 w-64 rounded-full border border-gray-200 focus:outline-none focus:border-[#D4AF37] focus:ring-1 focus:ring-[#D4AF37] bg-white text-sm transition-all">
                </div>
                <div class="flex items-center gap-4">
                    <div class="relative">
                        <button id="notification-button" class="relative p-2 hover:bg-white rounded-full transition-colors">
                            <span class="material-symbols-outlined text-2xl text-gray-600">notifications</span>
                            <span id="notification-count" class="absolute top-1 right-1 bg-red-500 text-white text-[10px] w-4 h-4 flex items-center justify-center rounded-full font-bold border-2 border-[#F7F7F5] hidden">0</span>
                        </button>
                        <!-- Notification Dropdown -->
                        <div id="notification-dropdown" class="absolute top-full right-0 mt-2 w-80 bg-white rounded-2xl shadow-2xl border border-gray-100 hidden z-40 origin-top-right transition-all duration-200 ease-out scale-95 opacity-0">
                            <div class="p-4 flex justify-between items-center border-b">
                                <h4 class="font-bold">Notifications</h4>
                                <button onclick="markNotificationsAsRead()" class="text-xs text-gold font-bold">Mark all as read</button>
                            </div>
                            <div id="notification-list" class="max-h-96 overflow-y-auto">
                                <!-- JS will render here -->
                            </div>
                            <div class="p-2 text-center border-t">
                                <a href="#" onclick="switchView('notifications', document.querySelector('[onclick*=\'notifications\']')); return false;" class="text-xs font-bold text-gray-500 hover:text-gold">View all notifications</a>
                            </div>
                        </div>
                    </div>
                    <div class="w-10 h-10 bg-gold rounded-full flex items-center justify-center text-white font-bold shadow-md cursor-pointer">A</div>
                </div>
            </div>
        </div>

        <!-- Notification Toast -->
        <div id="notification" class="fixed top-4 right-4 px-6 py-3 rounded-lg shadow-lg transform translate-x-full transition-transform duration-300 z-50 flex items-center gap-3">
            <span class="material-symbols-outlined">check_circle</span>
            <span id="notification-msg">Action successful</span>
    </div>

        <div id="view-dashboard" class="view-section fade-in-up">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10 fade-in-up">
            <div class="bg-white p-6 rounded-2xl card-shadow flex gap-4 border border-gray-100">
                <div class="bg-gold p-4 rounded-xl text-white shadow-lg shadow-orange-100"><span class="material-symbols-outlined text-[28px]">shopping_basket</span></div>
                <div>
                    <p class="text-gray-400 text-sm font-medium">Total Orders</p>
                    <p id="stat-total-orders" class="text-2xl font-bold">0</p>
                    <p id="stat-orders-growth" class="text-green-500 text-xs font-bold">0% from last month</p>
                </div>
            </div>
            <div class="bg-white p-6 rounded-2xl card-shadow flex gap-4 border border-gray-100">
                <div class="bg-green-700 p-4 rounded-xl text-white shadow-lg shadow-green-100"><span class="material-symbols-outlined text-[28px]">payments</span></div>
                <div>
                    <p class="text-gray-400 text-sm font-medium">Revenue</p>
                    <p id="stat-total-revenue" class="text-2xl font-bold uppercase">0 FCFA</p>
                    <p id="stat-revenue-growth" class="text-green-500 text-xs font-bold">0% from last month</p>
                </div>
            </div>
            <div class="bg-white p-6 rounded-2xl card-shadow flex gap-4 border border-gray-100">
                <div class="bg-gray-800 p-4 rounded-xl text-white shadow-lg shadow-gray-200"><span class="material-symbols-outlined text-[28px]">group</span></div>
                <div>
                    <p class="text-gray-400 text-sm font-medium">Total Customers</p>
                    <p id="stat-total-customers" class="text-2xl font-bold">0</p>
                    <p id="stat-customers-growth" class="text-green-500 text-xs font-bold">0% from last month</p>
                </div>
            </div>
                        <div class="bg-white p-6 rounded-2xl card-shadow flex gap-4 border border-gray-100">
                <div class="bg-red-500 p-4 rounded-xl text-white shadow-lg shadow-red-100"><span class="material-symbols-outlined text-[28px]">inventory_2</span></div>
                <div>
                    <p class="text-gray-400 text-sm font-medium">Low Stock</p>
                    <p id="stat-low-stock" class="text-2xl font-bold">0</p>
                    <p class="text-red-500 text-[10px] font-bold flex items-center gap-1">
                        <span class="material-symbols-outlined text-xs">error_outline</span> Needs attention
                    </p>
                </div>
            </div>
        </div>

        <div class="grid lg:grid-cols-2 gap-8 mb-8 fade-in-up" style="animation-delay: 0.1s;">
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <div class="flex justify-between items-center mb-8">
                    <h3 class="text-xl font-bold serif">Sales Overview</h3>
                    <div class="flex gap-3">
                        <button onclick="exportSalesChart()" class="text-sm font-bold text-gold hover:text-[#b08d41] flex items-center gap-1 border border-gold/30 px-3 py-1 rounded-lg hover:bg-gold/10 transition-colors">
                            <span class="material-symbols-outlined text-sm">download</span> Export CSV
                        </button>
                        <select id="dashboard-chart-filter" onchange="updateDashboardChart()" class="text-sm font-bold border rounded-lg px-3 py-1 bg-white focus:outline-none focus:border-[#D4AF37]">
                            <option value="7">Last 7 days</option>
                            <option value="30">Last 30 days</option>
                            <option value="90">Last 3 months</option>
                        </select>
                    </div>
                </div>
                <div class="h-64 relative w-full">
                    <canvas id="dashboardSalesChart"></canvas>
                </div>
            </div>

            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <div class="flex justify-between items-center mb-8">
                    <h3 class="text-xl font-bold serif">Recent Orders</h3>
                    <button class="text-gold hover:text-black transition-colors text-xs font-bold uppercase">View All</button>
                </div>
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-gray-400 text-xs font-bold uppercase border-b pb-4">
                            <th class="pb-4">Order ID</th>
                            <th class="pb-4">Customer</th>
                            <th class="pb-4">Amount</th>
                            <th class="pb-4">Status</th>
                        </tr>
                    </thead>
                    <tbody id="recent-orders-tbody" class="text-sm font-bold text-gray-700">
                        <!-- Populated by JS -->
                    </tbody>
                </table>
            </div>
        </div>

        <div class="grid lg:grid-cols-2 gap-8 fade-in-up" style="animation-delay: 0.2s;">
            <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm">
                <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-bold serif">Top Selling Products</h3>
                    <button class="text-gold hover:text-espresso transition-colors text-xs font-bold uppercase">View All</button>
                </div>
                <div id="top-selling-products" class="space-y-4">
                    <!-- Populated by JS -->
                </div>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm">
                <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-bold serif">Recent Activities</h3>
                    <button class="text-gray-400 hover:text-espresso transition-colors text-[10px] font-bold uppercase">Mark All Read</button>
                </div>
                <div id="recent-activities" class="space-y-4">
                    <!-- Populated by JS -->
                </div>
            </div>
        </div>
        </div>

        <!-- Orders View -->
        <div id="view-orders" class="view-section hidden fade-in-up">
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold serif">All Orders</h3>
                        <div class="flex gap-2">
                        <button class="px-4 py-2 border rounded-lg text-sm hover:bg-gray-50">Filter</button>
                        <button class="px-4 py-2 bg-gold text-white rounded-lg text-sm font-bold hover:bg-[#b08d41]">Export</button>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-gray-400 text-xs font-bold uppercase border-b pb-4">
                                <th class="pb-4 pl-4">Order ID</th>
                                <th class="pb-4">Date</th>
                                <th class="pb-4">Customer</th>
                                <th class="pb-4">Items</th>
                                <th class="pb-4">Total</th>
                                <th class="pb-4">Status</th>
                                <th class="pb-4">Action</th>
                            </tr>
                        </thead>
                        <tbody id="orders-table-body" class="text-sm font-bold text-gray-700">
                            <!-- Populated by JS -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Products View -->
        <div id="view-products" class="view-section hidden fade-in-up">
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold serif">Product Catalog</h3>
                    <button onclick="openProductModal()" class="px-4 py-2 bg-gold text-white rounded-lg text-sm font-bold hover:bg-[#b08d41] flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm">add</span> Add Product
                    </button>
                </div>
                <div id="products-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    <!-- Populated by JS -->
                </div>
            </div>
        </div>

        <!-- Promotions View -->
        <div id="view-promotions" class="view-section hidden fade-in-up">
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold serif">Promotions</h3>
                    <button onclick="openPromotionModal()" class="px-4 py-2 bg-gold text-white rounded-lg text-sm font-bold hover:bg-[#b08d41] flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm">add</span> Add Promotion
                    </button>
                </div>
                <div id="promotions-list" class="space-y-4">
                    <!-- Populated by JS -->
                </div>
            </div>
        </div>

        <!-- About View -->
        <div id="view-about" class="view-section hidden fade-in-up">
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <h3 class="text-xl font-bold serif mb-6">About HomFit Content</h3>
                <form onsubmit="saveAbout(event)" class="space-y-6" autocomplete="off">
                    <div class="space-y-4">
                        <h4 class="font-bold text-lg text-gray-800 border-b pb-2">Hero Section</h4>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Hero Title</label>
                            <input type="text" id="about-hero-title" class="w-full p-3 border border-gray-200 rounded-lg focus:outline-none focus:border-[#D4AF37]">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Hero Subtitle</label>
                            <textarea id="about-hero-desc" rows="2" class="w-full p-3 border border-gray-200 rounded-lg focus:outline-none focus:border-[#D4AF37]"></textarea>
                        </div>
                        
                        <h4 class="font-bold text-lg text-gray-800 border-b pb-2 pt-2">Our Story</h4>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Story Title</label>
                            <input type="text" id="about-story-title" class="w-full p-3 border border-gray-200 rounded-lg focus:outline-none focus:border-[#D4AF37]">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Story Content</label>
                            <textarea id="about-story-content" rows="6" class="w-full p-3 border border-gray-200 rounded-lg focus:outline-none focus:border-[#D4AF37]"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Story Image</label>
                            <input type="file" id="about-story-image" accept="image/*" class="w-full p-3 border border-gray-200 rounded-lg text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-gold/10 file:text-gold hover:file:bg-gold/20">
                            <div id="about-story-img-preview-container" class="mt-2 hidden">
                                <img id="about-story-img-preview" src="" class="h-32 rounded-lg border p-1 object-cover">
                            </div>
                        </div>

                        <h4 class="font-bold text-lg text-gray-800 border-b pb-2 pt-2">Company Stats</h4>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Founded</label>
                                <input type="text" id="about-stat-founded" class="w-full p-3 border border-gray-200 rounded-lg focus:outline-none focus:border-[#D4AF37]">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Artisans</label>
                                <input type="text" id="about-stat-artisans" class="w-full p-3 border border-gray-200 rounded-lg focus:outline-none focus:border-[#D4AF37]">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Products</label>
                                <input type="text" id="about-stat-products" class="w-full p-3 border border-gray-200 rounded-lg focus:outline-none focus:border-[#D4AF37]">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Satisfaction</label>
                                <input type="text" id="about-stat-satisfaction" class="w-full p-3 border border-gray-200 rounded-lg focus:outline-none focus:border-[#D4AF37]">
                            </div>
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="bg-gold text-white px-6 py-3 rounded-lg font-bold hover:bg-[#b08d41]">Save Content</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Team View -->
        <div id="view-team" class="view-section hidden fade-in-up">
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold serif">HomFit Team</h3>
                    <button onclick="openTeamModal()" class="px-4 py-2 bg-gold text-white rounded-lg text-sm font-bold hover:bg-[#b08d41] flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm">add</span> Add Member
                    </button>
                </div>
                <div id="team-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Populated by JS -->
                </div>
            </div>
        </div>

        <!-- Contact View -->
        <div id="view-contact" class="view-section hidden fade-in-up">
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <h3 class="text-xl font-bold serif mb-6">Contact Details</h3>
                <form onsubmit="saveContact(event)" autocomplete="off">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Email Address</label>
                            <input type="email" id="contact-email" class="w-full p-3 border border-gray-200 rounded-lg focus:outline-none focus:border-[#D4AF37]">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Phone Number</label>
                            <input type="text" id="contact-phone" class="w-full p-3 border border-gray-200 rounded-lg focus:outline-none focus:border-[#D4AF37]">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-gray-700 mb-1">Address</label>
                            <input type="text" id="contact-address" class="w-full p-3 border border-gray-200 rounded-lg focus:outline-none focus:border-[#D4AF37]">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-gray-700 mb-1">Map Embed URL</label>
                            <input type="text" id="contact-map" class="w-full p-3 border border-gray-200 rounded-lg focus:outline-none focus:border-[#D4AF37]">
                        </div>
                    </div>
                    <div class="pt-6">
                        <button type="submit" class="bg-gold text-white px-6 py-3 rounded-lg font-bold hover:bg-[#b08d41]">Update Details</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Settings View -->
        <div id="view-settings" class="view-section hidden fade-in-up">
            <div class="max-w-2xl bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <h3 class="text-xl font-bold serif mb-6">General Settings</h3>
                <form onsubmit="event.preventDefault(); showNotification('Settings saved successfully', 'success');" autocomplete="off">
                        <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Store Name</label>
                            <input type="text" value="HomFit" class="w-full p-3 border border-gray-200 rounded-lg focus:outline-none focus:border-[#D4AF37]">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Support Email</label>
                            <input type="email" value="support@homfit.com" class="w-full p-3 border border-gray-200 rounded-lg focus:outline-none focus:border-[#D4AF37]">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Currency</label>
                            <select class="w-full p-3 border border-gray-200 rounded-lg focus:outline-none focus:border-[#D4AF37]">
                                <option>FCFA (XAF)</option>
                                <option>USD ($)</option>
                                <option>EUR (€)</option>
                            </select>
                        </div>
                        <div class="pt-4">
                            <button type="submit" class="bg-gold text-white px-6 py-3 rounded-lg font-bold hover:bg-[#b08d41]">Save Changes</button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="max-w-2xl bg-white p-8 rounded-3xl border border-gray-100 shadow-sm mt-8">
                <h3 class="text-xl font-bold serif mb-6">Admin Profile</h3>
                <form onsubmit="saveAdminProfile(event)" autocomplete="off">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Name</label>
                            <input type="text" id="admin-name" required class="w-full p-3 border border-gray-200 rounded-lg focus:outline-none focus:border-[#D4AF37]">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Email</label>
                            <input type="email" id="admin-email" required class="w-full p-3 border border-gray-200 rounded-lg focus:outline-none focus:border-[#D4AF37]">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">New Password</label>
                            <input type="password" id="admin-password" placeholder="Leave blank to keep current" class="w-full p-3 border border-gray-200 rounded-lg focus:outline-none focus:border-[#D4AF37]">
                        </div>
                        <div class="pt-4">
                            <button type="submit" class="bg-gold text-white px-6 py-3 rounded-lg font-bold hover:bg-[#b08d41]">Update Profile</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Placeholder Views for other sections -->
        <div id="view-categories" class="view-section hidden fade-in-up">
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold serif">Category Management</h3>
                    <button onclick="openCategoryModal()" class="px-4 py-2 bg-gold text-white rounded-lg text-sm font-bold hover:bg-[#b08d41] flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm">add</span> Add Category
                    </button>
                </div>
                <div id="categories-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Populated by JS -->
                </div>
            </div>
        </div>

        <div id="view-inventory" class="view-section hidden fade-in-up">
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold serif">Inventory Status</h3>
                    <div class="relative">
                        <span class="material-symbols-outlined text-base text-gray-400 absolute left-3 top-1/2 -translate-y-1/2">search</span>
                        <input type="text" id="inventory-search" placeholder="Search by name or SKU..." class="pl-10 pr-4 py-2 rounded-lg border border-gray-200 focus:outline-none focus:border-[#D4AF37] text-sm w-64">
                    </div>
                </div>
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-gray-400 text-xs font-bold uppercase border-b pb-4">
                            <th class="pb-4">Product Name</th>
                            <th class="pb-4">SKU</th>
                            <th class="pb-4">Stock Level</th>
                            <th class="pb-4">Status</th>
                            <th class="pb-4">Action</th>
                        </tr>
                    </thead>
                    <tbody id="inventory-table-body" class="text-sm font-bold text-gray-700">
                        <!-- Populated by JS -->
                    </tbody>
                </table>
            </div>
        </div>

        <div id="view-analytics" class="view-section hidden fade-in-up">
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <h3 class="text-xl font-bold serif mb-6">Analytics & Reports</h3>
                <div id="analytics-content" class="grid md:grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Charts will be rendered here by JS -->
                </div>
            </div>
        </div>

        <div id="view-notifications" class="view-section hidden fade-in-up">
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold serif">All Notifications</h3>
                    <button onclick="clearAllNotifications()" class="text-red-500 hover:text-red-700 text-xs font-bold">Clear All</button>
                </div>
                <div id="all-notifications-list" class="space-y-4">
                    <!-- Populated by JS -->
                </div>
            </div>
        </div>

        <div id="view-customers" class="view-section hidden fade-in-up">
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <h3 class="text-xl font-bold serif mb-6">Registered Customers</h3>
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-gray-400 text-xs font-bold uppercase border-b pb-4">
                            <th class="pb-4">Name</th>
                            <th class="pb-4">Email</th>
                            <th class="pb-4">Orders</th>
                            <th class="pb-4">Total Spent</th>
                            <th class="pb-4">Joined</th>
                            <th class="pb-4">Action</th>
                        </tr>
                    </thead>
                    <tbody id="customers-table-body" class="text-sm font-bold text-gray-700">
                        <!-- Populated by JS -->
                    </tbody>
                </table>
            </div>
        </div>

    </main>

    <!-- Product Modal -->
    <div id="productModal" class="modal fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
        <div class="modal-content bg-white rounded-2xl shadow-2xl w-full max-w-lg md:max-w-5xl flex flex-col max-h-[95vh]">
            <!-- Modal Header -->
            <div class="p-6 border-b sticky top-0 bg-white rounded-t-2xl z-10">
                <h3 id="product-modal-title" class="text-2xl font-bold serif">Add New Product</h3>
                <button onclick="closeProductModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>

            <!-- Modal Body (Scrollable) -->
            <form id="product-form" onsubmit="saveProduct(event)" class="p-6 overflow-y-auto" autocomplete="off">
                <input type="hidden" id="prod-id">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Left Column: Basic Info -->
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Product Name</label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-base">sell</span>
                                <input type="text" id="prod-name" required class="w-full pl-10 p-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-gold/50 focus:border-gold">
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Price (FCFA)</label>
                                <div class="relative">
                                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-base">payments</span>
                                    <input type="number" id="prod-price" required class="w-full pl-10 p-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-gold/50 focus:border-gold">
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Original Price</label>
                                <div class="relative">
                                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-base">payments</span>
                                    <input type="number" id="prod-original-price" class="w-full pl-10 p-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-gold/50 focus:border-gold">
                                </div>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Stock</label>
                                <div class="relative">
                                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-base">inventory</span>
                                    <input type="number" id="prod-stock" required class="w-full pl-10 p-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-gold/50 focus:border-gold">
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Dimensions</label>
                                <input type="text" id="prod-dimensions" placeholder="e.g. 20x30x40cm" class="w-full p-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-gold/50 focus:border-gold">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Category</label>
                            <select id="prod-cat" class="w-full p-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-gold/50 focus:border-gold">
                                <!-- Populated by JS -->
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Material</label>
                            <input type="text" id="prod-material" class="w-full p-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-gold/50 focus:border-gold">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Description</label>
                            <textarea id="prod-desc" rows="3" class="w-full p-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-gold/50 focus:border-gold"></textarea>
                        </div>
                    </div>

                    <!-- Right Column: Media -->
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Product Image</label>
                            <div class="relative">
                                <input type="file" id="prod-img" accept="image/*" class="w-full p-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-gold/50 focus:border-gold text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-gold/10 file:text-gold hover:file:bg-gold/20">
                            </div>
                            <div id="prod-img-preview-container" class="hidden mt-2">
                                <img id="prod-img-preview" src="" alt="Product Image" class="w-full h-32 object-contain rounded-lg border p-1 bg-gray-50">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">3D Model File</label>
                            <div class="relative">
                                <input type="file" id="prod-model" accept=".glb,.gltf,.usdz" class="w-full p-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-gold/50 focus:border-gold text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-gold/10 file:text-gold hover:file:bg-gold/20">
                            </div>
                            <div id="prod-model-name" class="text-xs text-gray-500 mt-1">
                                <!-- Selected model filename will appear here -->
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <input type="checkbox" id="prod-ar-enabled" class="w-4 h-4 text-gold border-gray-300 rounded focus:ring-gold">
                            <label for="prod-ar-enabled" class="text-sm font-bold text-gray-700">Enable AR View</label>
                        </div>
                    </div>
                </div>
            </form>

            <!-- Modal Footer -->
            <div class="p-6 border-t sticky bottom-0 bg-gray-50 rounded-b-2xl z-10">
                <button type="submit" form="product-form" class="w-full bg-gold text-white py-3 rounded-lg font-bold hover:bg-[#b08d41]">Save Product</button>
            </div>
        </div>
    </div>

    <!-- Category Modal -->
    <div id="categoryModal" class="modal fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm">
        <div class="modal-content bg-white rounded-2xl shadow-2xl w-full max-w-md md:max-w-3xl p-10 relative">
            <button onclick="closeCategoryModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
                <span class="material-symbols-outlined">close</span>
            </button>
            <h3 id="category-modal-title" class="text-2xl font-bold serif mb-6">Add New Category</h3>
            <form onsubmit="saveCategory(event)" class="space-y-4" autocomplete="off">
                <input type="hidden" id="cat-id">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Category Name</label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-base">category</span>
                                <input type="text" id="cat-name" required class="w-full pl-10 p-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-gold/50 focus:border-gold">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Product Count</label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-base">inventory_2</span>
                                <input type="number" id="cat-count" class="w-full pl-10 p-2.5 border border-gray-200 rounded-lg bg-gray-100 text-gray-500 cursor-not-allowed" disabled>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Description</label>
                            <textarea id="cat-desc" rows="3" class="w-full p-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-gold/50 focus:border-gold"></textarea>
                        </div>
                    </div>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Category Image</label>
                            <div class="relative">
                                <input type="file" id="cat-image" accept="image/*" class="w-full p-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-gold/50 focus:border-gold text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-gold/10 file:text-gold hover:file:bg-gold/20">
                            </div>
                            <div id="cat-img-preview-container" class="hidden mt-3">
                                <img id="cat-img-preview" src="" alt="Category Preview" class="w-full h-32 object-contain rounded-lg border p-1 bg-gray-50">
                            </div>
                        </div>
                    </div>
                </div>
                <button type="submit" class="w-full bg-gold text-white py-3 rounded-lg font-bold hover:bg-[#b08d41] mt-2">Save Category</button>
            </form>
        </div>
    </div>

    <!-- Order Details Modal -->
    <div id="orderModal" class="modal fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
        <div class="modal-content bg-white rounded-2xl shadow-2xl w-full max-w-md md:max-w-2xl p-10 relative">
            <button onclick="closeOrderModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
                <span class="material-symbols-outlined">close</span>
            </button>
            <h3 class="text-xl font-bold serif mb-2">Order Details</h3>
            <p class="text-sm text-gray-500 mb-6">Order ID: <span id="modal-order-id" class="font-bold text-gray-800"></span></p>
            
            <dl class="space-y-4 mb-8">
                <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                    <dt class="text-gray-600 text-sm">Customer</dt>
                    <dd id="modal-order-customer" class="font-bold text-sm"></dd>
                </div>
                <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                    <dt class="text-gray-600 text-sm">Date</dt>
                    <dd id="modal-order-date" class="font-bold text-sm"></dd>
                </div>
                <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                    <dt class="text-gray-600 text-sm">Total Amount</dt>
                    <dd id="modal-order-total" class="font-bold text-sm text-gold"></dd>
                </div>
                <div class="flex justify-between items-center pt-2">
                    <dt class="text-gray-600 text-sm">Status</dt>
                    <dd id="modal-order-status" class="px-3 py-1 rounded-full text-xs font-bold"></dd>
                </div>
            </dl>
            
            <div class="flex gap-3">
                <button onclick="updateOrderStatus('Shipped')" class="flex-1 bg-blue-600 text-white py-2 rounded-lg text-sm font-bold hover:bg-blue-700">Mark Shipped</button>
                <button onclick="updateOrderStatus('Delivered')" class="flex-1 bg-green-600 text-white py-2 rounded-lg text-sm font-bold hover:bg-green-700">Mark Delivered</button>
            </div>
        </div>
    </div>

    <!-- Restock Modal -->
    <div id="restockModal" class="modal fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm">
        <div class="modal-content bg-white rounded-2xl shadow-2xl w-full max-w-sm md:max-w-2xl p-10 relative">
            <button onclick="closeRestockModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
                <span class="material-symbols-outlined">close</span>
            </button>
            <h3 class="text-xl font-bold serif mb-4">Restock Product</h3>
            <p id="restock-product-name" class="text-sm text-gray-500 mb-4"></p>
            <form onsubmit="submitRestock(event)" class="space-y-4" autocomplete="off">
                <input type="hidden" id="restock-prod-id">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Quantity to Add</label>
                    <input type="number" id="restock-qty" required min="1" class="w-full p-3 border border-gray-200 rounded-lg focus:outline-none focus:border-[#D4AF37]">
                </div>
                <button type="submit" class="w-full bg-gold text-white py-3 rounded-lg font-bold hover:bg-[#b08d41]">Update Stock</button>
            </form>
        </div>
    </div>

    <!-- Promotion Modal -->
    <div id="promotionModal" class="modal fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm">
        <div class="modal-content bg-white rounded-2xl shadow-2xl w-full max-w-sm md:max-w-2xl p-8 relative">
            <button onclick="closePromotionModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
                <span class="material-symbols-outlined">close</span>
            </button>
            <h3 class="text-xl font-bold serif mb-4">Add Promotion</h3>
            <form onsubmit="savePromotion(event)" class="space-y-4" autocomplete="off">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Promo Code</label>
                        <input type="text" id="promo-code" required class="w-full p-3 border border-gray-200 rounded-lg focus:outline-none focus:border-[#D4AF37]" placeholder="e.g. SUMMER20">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Discount (%)</label>
                        <input type="number" id="promo-discount" required min="1" max="100" class="w-full p-3 border border-gray-200 rounded-lg focus:outline-none focus:border-[#D4AF37]" placeholder="20">
                    </div>
                </div>
                <button type="submit" class="w-full bg-gold text-white py-3 rounded-lg font-bold hover:bg-[#b08d41]">Save Promotion</button>
            </form>
        </div>
    </div>

    <!-- Team Member Modal -->
    <div id="teamModal" class="modal fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm">
        <div class="modal-content bg-white rounded-2xl shadow-2xl w-full max-w-sm md:max-w-2xl p-8 relative">
            <button onclick="closeTeamModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
                <span class="material-symbols-outlined">close</span>
            </button>
            <h3 class="text-xl font-bold serif mb-4">Add Team Member</h3>
            <form onsubmit="saveTeamMember(event)" class="space-y-4" autocomplete="off">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Name</label>
                        <input type="text" id="team-name" required class="w-full p-3 border border-gray-200 rounded-lg focus:outline-none focus:border-[#D4AF37]">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Role</label>
                        <input type="text" id="team-role" required class="w-full p-3 border border-gray-200 rounded-lg focus:outline-none focus:border-[#D4AF37]">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Photo</label>
                    <input type="file" id="team-image" accept="image/*" class="w-full p-3 border border-gray-200 rounded-lg text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-gold/10 file:text-gold hover:file:bg-gold/20">
                    <div id="team-img-preview-container" class="mt-2 hidden">
                        <img id="team-img-preview" src="" class="h-16 w-16 rounded-full object-cover border p-1">
                    </div>
                </div>
                <button type="submit" class="w-full bg-gold text-white py-3 rounded-lg font-bold hover:bg-[#b08d41]">Add Member</button>
            </form>
        </div>
    </div>

    <script>
        // --- Data Management & Persistence ---
        const API_URL = 'api_admin.php';
        // Initialize State
        let products = [];
        let orders = [];
        let categories = [];
        let customers = [];
        let notifications = [];
        let promotions = [];
        let aboutData = {};
        let teamMembers = [];
        let contactData = {};
        let dashboardChartInstance = null;

        // Centralized Error Handler for Admin
        function handleAdminError(error) {
                        console.error("Admin Error:", error);
            let message = "An unexpected error occurred.";
            if (error instanceof TypeError && error.message.includes('Failed to fetch')) {
                message = "Network error. Please check your connection.";
            } else if (error.message) {
                message = error.message;
            }
            showNotification(message, "error");
        }

        // Helper to parse currency strings "125,000 FCFA" -> 125000
        function parseCurrency(str) {
            if (typeof str === 'number') return str;
            return parseInt(str.replace(/[^0-9]/g, '')) || 0;
        }

        function formatTimeAgo(timestamp) {
            const now = new Date();
            const seconds = Math.floor((now - new Date(timestamp)) / 1000);
            let interval = seconds / 31536000;
            if (interval > 1) return Math.floor(interval) + " years ago";
            interval = seconds / 2592000;
            if (interval > 1) return Math.floor(interval) + " months ago";
            interval = seconds / 86400;
            if (interval > 1) return Math.floor(interval) + " days ago";
            interval = seconds / 3600;
            if (interval > 1) return Math.floor(interval) + " hours ago";
            interval = seconds / 60;
            if (interval > 1) return Math.floor(interval) + " minutes ago";
            if (seconds < 10) return "Just now";
            return Math.floor(seconds) + " seconds ago";
        }

        // Dynamic Analytics Calculation
        function calculateAnalytics() {
            const totalRevenue = orders.reduce((sum, o) => sum + parseCurrency(o.total), 0);
            const totalOrders = orders.length;
            const totalUsers = customers.length;
            
            return {
                users: { total: totalUsers, new: Math.floor(totalUsers * 0.1), growth: 8 },
                sales: { total: totalRevenue, orders: totalOrders, growth: 12 },
                ar: { sessions: 1200, conversion: 15, growth: 25 }
            };
        }

        let analyticsData = {
            ...calculateAnalytics()
        };

        let currentViewId = 'dashboard';
        let userChartInstance, salesChartInstance, arChartInstance;

        // Fetch Functions
        async function fetchDashboard() {
            let data;
            try {
                const res = await fetch(`${API_URL}?action=dashboard`);
                if (res.status === 401 || res.status === 403) {
                    window.location.href = 'login.php';
                    return;
                }
                const text = await res.text();
                try {
                    data = JSON.parse(text);
                } catch (e) {
                    throw new Error(`Server Error: ${res.status} ${res.statusText}`);
                }
                
                if (!res.ok || data.error) {
                    throw new Error(data.error || `HTTP error! status: ${res.status}`);
                }
            } catch (e) {
                handleAdminError(e);
                return;
            }
            
            document.getElementById('stat-total-orders').textContent = data.stats.total_orders;
            const ordersGrowth = document.getElementById('stat-orders-growth');
            ordersGrowth.textContent = `${data.stats.orders_growth}% from last month`;
            ordersGrowth.className = `${data.stats.orders_growth >= 0 ? 'text-green-500' : 'text-red-500'} text-xs font-bold`;

            document.getElementById('stat-total-revenue').textContent = parseInt(data.stats.revenue).toLocaleString() + ' FCFA';
            const revenueGrowth = document.getElementById('stat-revenue-growth');
            revenueGrowth.textContent = `${data.stats.revenue_growth}% from last month`;
            revenueGrowth.className = `${data.stats.revenue_growth >= 0 ? 'text-green-500' : 'text-red-500'} text-xs font-bold`;

            document.getElementById('stat-total-customers').textContent = data.stats.customers;
            const customersGrowth = document.getElementById('stat-customers-growth');
            customersGrowth.textContent = `${data.stats.customers_growth}% from last month`;
            customersGrowth.className = `${data.stats.customers_growth >= 0 ? 'text-green-500' : 'text-red-500'} text-xs font-bold`;

            document.getElementById('stat-low-stock').textContent = data.stats.low_stock;

            const recentOrdersTbody = document.getElementById('recent-orders-tbody');
            recentOrdersTbody.innerHTML = data.recent_orders.map(o => {
                let statusColor = o.status === 'Delivered' ? 'bg-green-100 text-green-600' : 
                                  o.status === 'Shipped' ? 'bg-blue-100 text-blue-600' : 'bg-yellow-100 text-yellow-600';
                return `<tr class="border-b"><td class="py-4">${o.id}</td><td class="py-4">${o.customer || 'Guest'}</td><td class="py-4">${parseInt(o.total).toLocaleString()}</td><td class="py-4"><span class="${statusColor} px-3 py-1 rounded-full text-[10px]">${o.status}</span></td></tr>`;
            }).join('');

            const topProductsDiv = document.getElementById('top-selling-products');
            topProductsDiv.innerHTML = data.top_products.map(p => `
                <div class="bg-gray-50/50 p-4 rounded-2xl flex justify-between items-center">
                    <div class="flex items-center gap-4">
                        <div class="bg-white p-2 rounded-lg shadow-sm"><img src="${p.image}" class="w-8 h-8 object-cover rounded"></div>
                        <div>
                            <p class="font-bold text-sm">${p.name}</p>
                                <p class="text-[10px] text-gray-400">Sold: ${p.sold || 0}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-sm uppercase tracking-tight">${parseInt(p.price).toLocaleString()} FCFA</p>
                    </div>
                </div>
            `).join('');

            // Populate notifications from backend
            if (data.notifications) {
                notifications = data.notifications;
                renderNotifications();
                renderAllNotifications();
                updateNotificationCount();
            }

            // The recent activities widget is also populated from this data
            renderRecentActivitiesWidget();
            updateDashboardChart();
        }

        async function fetchData(type) {
            let data;
            try {
                const res = await fetch(`${API_URL}?action=${type}`);
                if (res.status === 401 || res.status === 403) {
                    window.location.href = 'login.php';
                    return;
                }
                const text = await res.text();
                try {
                    data = JSON.parse(text);
                } catch (e) {
                    throw new Error(`Server Error: ${res.status} ${res.statusText}`);
                }

                if (!res.ok || data.error) {
                    throw new Error(data.error || `HTTP error! status: ${res.status}`);
                }
            } catch (e) {
                handleAdminError(e);
                return;
            }
            if (type === 'products') { products = data; renderProducts(); renderInventory(); }
            if (type === 'orders') { orders = data; renderOrders(); }
            if (type === 'categories') { categories = data; renderCategories(); }
            if (type === 'customers') { customers = data; renderCustomers(); }
            if (type === 'team') { teamMembers = data; renderTeam(); }
            if (type === 'promotions') { promotions = data; renderPromotions(); }
            if (type === 'settings') { aboutData = data; contactData = data; renderAbout(); renderContact(); }
            if (type === 'notifications') { 
                notifications = data; 
                renderNotifications(); 
                renderAllNotifications(); 
                updateNotificationCount();
                renderRecentActivitiesWidget();
            }
        }

        // --- Initialization ---
        document.addEventListener('DOMContentLoaded', async () => {
            await fetchDashboard();
            
            // Fetch critical data for analytics first
            await Promise.all([
                fetchData('products'),
                fetchData('orders'),
                fetchData('customers'),
                fetchData('categories')
            ]);
            
            renderAnalytics(); // Now safe to render
            
            fetchData('team');
            fetchData('promotions');
            fetchData('settings');
            
            renderNotifications();
            updateNotificationCount();
            setupSearch();

            document.getElementById('notification-button').addEventListener('click', (e) => {
                e.stopPropagation();
                toggleNotificationDropdown();
            });

            document.addEventListener('click', (e) => {
                const dropdown = document.getElementById('notification-dropdown');
                const button = document.getElementById('notification-button');
                if (!dropdown.classList.contains('hidden') && !button.contains(e.target) && !dropdown.contains(e.target)) {
                    toggleNotificationDropdown();
                }
            });

            document.addEventListener('click', function(e) {
                const item = e.target.closest('.notification-item');
                if (item) {
                    const notificationId = parseInt(item.dataset.id);
                    const notificationType = item.dataset.type;
                    
                    const notification = notifications.find(n => n.id === notificationId);
                    if (notification && notification.unread) {
                        notification.unread = false;
                        renderNotifications();
                        renderAllNotifications();
                        updateNotificationCount();
                    }
                    
                    if (notificationType === 'order') switchView('orders', document.querySelector('[onclick*="orders"]'));
                    if (notificationType === 'inventory') switchView('inventory', document.querySelector('[onclick*="inventory"]'));
                    
                    const dropdown = document.getElementById('notification-dropdown');
                    if (!dropdown.classList.contains('hidden')) toggleNotificationDropdown();
                }
            });

            // Inventory Search Listener
            const invSearch = document.getElementById('inventory-search');
            if (invSearch) {
                invSearch.addEventListener('input', (e) => {
                    renderInventory(e.target.value);
                });
            }

            document.getElementById('prod-img').addEventListener('change', (e) => {
                const imgPreviewContainer = document.getElementById('prod-img-preview-container');
                const imgPreview = document.getElementById('prod-img-preview');
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = (event) => {
                        imgPreview.src = event.target.result;
                        imgPreviewContainer.classList.remove('hidden');
                    };
                    reader.readAsDataURL(file);
                } else {
                    imgPreviewContainer.classList.add('hidden');
                }
            });

            document.getElementById('prod-model').addEventListener('change', (e) => {
                const modelNameEl = document.getElementById('prod-model-name');
                const file = e.target.files[0];
                if (file) {
                    modelNameEl.textContent = `Selected: ${file.name}`;
                } else {
                    modelNameEl.textContent = '';
                }
            });

            document.getElementById('cat-image').addEventListener('change', (e) => {
                const container = document.getElementById('cat-img-preview-container');
                const preview = document.getElementById('cat-img-preview');
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        preview.src = e.target.result;
                        container.classList.remove('hidden');
                    };
                    reader.readAsDataURL(file);
                } else {
                    container.classList.add('hidden');
                }
            });

            document.getElementById('about-story-image').addEventListener('change', (e) => {
                const container = document.getElementById('about-story-img-preview-container');
                const preview = document.getElementById('about-story-img-preview');
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = (e) => { preview.src = e.target.result; container.classList.remove('hidden'); };
                    reader.readAsDataURL(file);
                } else {
                    container.classList.add('hidden');
                }
            });

            document.getElementById('team-image').addEventListener('change', (e) => {
                const container = document.getElementById('team-img-preview-container');
                const preview = document.getElementById('team-img-preview');
                const file = e.target.files[0];
                if (file) {
                            const reader = new FileReader();
                    reader.onload = (e) => { preview.src = e.target.result; container.classList.remove('hidden'); };
                    reader.readAsDataURL(file);
                } else {
                    container.classList.add('hidden');
                }
            });

            // Load Admin Profile Data
            fetch('api_auth.php?action=check_session')
                .then(res => res.json())
                .then(data => {
                    if (data.isLoggedIn && data.user) {
                        if(document.getElementById('admin-name')) document.getElementById('admin-name').value = data.user.name;
                        if(document.getElementById('admin-email')) document.getElementById('admin-email').value = data.user.email;
                    }
                });

            // Poll notifications every 5 seconds
            setInterval(() => fetchData('notifications'), 5000);
        });

        // --- Rendering Functions ---
        function renderProducts(searchTerm = '') {
            const term = searchTerm.toLowerCase();
            const filtered = products.filter(p => p.name.toLowerCase().includes(term) || p.category.toLowerCase().includes(term));
            const grid = document.getElementById('products-grid');
            grid.innerHTML = filtered.map(p => `
                <div id="product-card-${p.id}" class="border border-gray-100 rounded-xl p-4 hover:shadow-lg transition-shadow bg-white flex flex-col">
                    <div class="h-40 bg-gray-50 rounded-lg mb-4 flex items-center justify-center overflow-hidden">
                        ${p.image ? `<img src="${p.image}" class="h-full w-full object-cover">` : '<span class="material-symbols-outlined text-4xl text-gray-300">image</span>'}
                    </div>
                    <div class="flex-grow">
                        <h4 class="font-bold text-gray-800">${p.name}</h4>
                        <p class="text-xs text-gray-500 mb-2">${p.category}</p>
                        <p class="text-xs text-gray-400 mb-2 line-clamp-2">${p.description || ''}</p>
                        <div class="flex justify-between items-center mt-2">
                            <span class="font-bold text-gold">${parseInt(p.price).toLocaleString()} FCFA</span>
                            <span class="text-xs ${p.stock < 5 ? 'bg-red-100 text-red-600' : 'bg-green-100 text-green-600'} px-2 py-1 rounded">
                                ${p.stock < 5 ? 'Low Stock' : 'In Stock'} (${p.stock})
                            </span>
                        </div>
                    </div>
                    <div class="mt-auto pt-4 border-t border-gray-100 flex gap-2">
                        <button onclick="openProductModal(${p.id})" class="flex-1 py-2 border border-gray-200 rounded-lg text-xs font-bold hover:bg-gray-50">Edit</button>
                        <button onclick="deleteProduct(${p.id})" class="p-2 border border-gray-200 rounded-lg text-red-500 hover:bg-red-50"><span class="material-symbols-outlined text-sm">delete</span></button>
                    </div>
                </div>
            `).join('');
        }

        function renderOrders(searchTerm = '') {
            const term = searchTerm.toLowerCase();
            const filtered = orders.filter(o => String(o.id).toLowerCase().includes(term) || o.customer.toLowerCase().includes(term));
            const tbody = document.getElementById('orders-table-body');
            tbody.innerHTML = filtered.map(o => {
                let statusColor = o.status === 'Delivered' ? 'bg-green-100 text-green-600' : 
                                  o.status === 'Shipped' ? 'bg-blue-100 text-blue-600' : 'bg-yellow-100 text-yellow-600';
                return `
                <tr class="border-b hover:bg-gray-50 transition-colors">
                    <td class="py-4 pl-4 font-medium">${o.id}</td>
                    <td class="py-4 text-gray-500">${o.date}</td>
                    <td class="py-4">${o.customer}</td>
                    <td class="py-4">${o.items}</td>
                    <td class="py-4">${parseInt(o.total).toLocaleString()} FCFA</td>
                    <td class="py-4"><span class="${statusColor} px-3 py-1 rounded-full text-[10px] uppercase tracking-wide">${o.status}</span></td>
                    <td class="py-4"><button onclick="openOrderModal('${o.id}')" class="text-gray-400 hover:text-gold"><span class="material-symbols-outlined text-lg">visibility</span></button></td>
                </tr>`;
            }).join('');
        }

        function renderCategories(searchTerm = '') {
            const term = searchTerm.toLowerCase();
            const filtered = categories.filter(c => c.name.toLowerCase().includes(term) || (c.description && c.description.toLowerCase().includes(term)));
            const grid = document.getElementById('categories-grid');
            const select = document.getElementById('prod-cat');
            
            grid.innerHTML = filtered.map(c => {
                // Use manual count if set, otherwise calculate from products
                const productCount = c.count !== undefined && c.count !== "" ? c.count : products.filter(p => p.category === c.name).length;
                return `
                <div id="category-card-${c.id}" class="border border-gray-100 rounded-xl p-4 hover:shadow-lg transition-shadow bg-white flex flex-col">
                    <div class="h-32 bg-gray-50 rounded-lg mb-4 flex items-center justify-center overflow-hidden">
                        ${c.image ? `<img src="${c.image}" class="h-full w-full object-cover">` : '<span class="material-symbols-outlined text-4xl text-gray-300">category</span>'}
                    </div>
                    <div class="flex-grow">
                        <h4 class="font-bold text-gray-800">${c.name}</h4>
                        <p class="text-xs text-gray-500 mb-2 line-clamp-2">${c.description || 'No description available.'}</p>
                        <span class="font-bold text-xs text-gray-500">${productCount} Products</span>
                    </div>
                    <div class="mt-auto pt-4 border-t border-gray-100 flex gap-2">
                        <button onclick="openCategoryModal(${c.id})" class="flex-1 py-2 border border-gray-200 rounded-lg text-xs font-bold hover:bg-gray-50">Edit</button>
                        <button onclick="deleteCategory(${c.id})" class="p-2 border border-gray-200 rounded-lg text-red-500 hover:bg-red-50"><span class="material-symbols-outlined text-sm">delete</span></button>
                    </div>
                </div>`;
            }).join('');

            select.innerHTML = categories.map(c => `<option value="${c.id}">${c.name}</option>`).join('');
        }

        function renderInventory(searchTerm = '') {
            const term = searchTerm.toLowerCase();
            const filtered = products.filter(p => 
                p.name.toLowerCase().includes(term) || 
                `sku-${1000 + parseInt(p.id)}`.toLowerCase().includes(term)
            );
            const tbody = document.getElementById('inventory-table-body');
            tbody.innerHTML = filtered.map(p => `
                <tr class="border-b hover:bg-gray-50 transition-colors">
                    <td class="py-4 font-medium">${p.name}</td>
                    <td class="py-4 text-gray-500">SKU-${1000 + parseInt(p.id)}</td>
                    <td class="py-4 font-bold">${p.stock}</td>
                    <td class="py-4"><span class="${p.stock < 5 ? 'text-red-500' : 'text-green-500'} text-xs font-bold flex items-center gap-1">
                        <span class="material-symbols-outlined text-[14px]">${p.stock < 5 ? 'warning' : 'check_circle'}</span> ${p.stock < 5 ? 'Low Stock' : 'In Stock'}
                    </span></td>
                    <td class="py-4"><button onclick="openRestockModal(${p.id})" class="text-blue-600 text-xs font-bold hover:underline">Restock</button></td>
                </tr>
            `).join('');
        }

        function renderCustomers(searchTerm = '') {
            const term = searchTerm.toLowerCase();
            const filtered = customers.filter(c => c.name.toLowerCase().includes(term) || c.email.toLowerCase().includes(term));
            const tbody = document.getElementById('customers-table-body');
            tbody.innerHTML = filtered.map(c => `
                <tr class="border-b hover:bg-gray-50 transition-colors">
                    <td class="py-4 flex items-center gap-3">
                        <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center text-xs font-bold text-gray-600">${c.name.charAt(0)}</div>
                        ${c.name}
                    </td>
                    <td class="py-4 text-gray-500">${c.email}</td>
                    <td class="py-4 font-bold">${c.orders}</td>
                    <td class="py-4 text-green-600 font-bold">${parseInt(c.spent).toLocaleString()} FCFA</td>
                    <td class="py-4 text-gray-400 text-xs">${c.joined}</td>
                    <td class="py-4"><button onclick="deleteCustomer('${c.email}')" class="text-red-400 hover:text-red-600 p-1 rounded hover:bg-red-50"><span class="material-symbols-outlined text-lg">delete</span></button></td>
                </tr>
            `).join('');
        }

        function renderAllNotifications(searchTerm = '') {
            const term = searchTerm.toLowerCase();
            const filtered = notifications.filter(n => n.message.toLowerCase().includes(term));
            const list = document.getElementById('all-notifications-list');

            if (filtered.length === 0) {
                list.innerHTML = `<p class="text-center text-sm text-gray-500 py-8">No notifications found</p>`;
                return;
            }

            const icons = {
                order: { icon: 'shopping_cart', color: 'bg-blue-500' },
                inventory: { icon: 'inventory_2', color: 'bg-red-500' },
                message: { icon: 'mail', color: 'bg-purple-500' },
                success: { icon: 'check_circle', color: 'bg-green-500' },
                error: { icon: 'cancel', color: 'bg-red-500' },
                info: { icon: 'info', color: 'bg-yellow-500' }
            };

            list.innerHTML = filtered.map(n => {
                const iconInfo = icons[n.type] || icons['info'];
                return `
                <div id="notification-item-${n.id}" data-id="${n.id}" data-type="${n.type}" class="notification-item p-4 flex items-start gap-4 border rounded-xl hover:shadow-md transition-shadow cursor-pointer ${n.unread ? 'bg-blue-50/50 border-blue-200' : 'bg-gray-50 border-gray-100'}">
                    <div class="w-10 h-10 ${iconInfo.color} text-white rounded-full flex-shrink-0 flex items-center justify-center">
                        <span class="material-symbols-outlined text-xl">${iconInfo.icon}</span>
                    </div>
                    <div class="flex-grow">
                        <p class="text-sm text-gray-800">${n.message}</p>
                        <p class="text-xs text-gray-400 mt-1">${formatTimeAgo(n.timestamp)}</p>
                    </div>
                    <button onclick="deleteNotification('${n.id}')" class="text-red-400 hover:text-red-600 p-1 rounded hover:bg-red-50"><span class="material-symbols-outlined text-lg">delete</span></button>
                </div>`;
            }).join('');
        }

        function renderRecentActivitiesWidget() {
            const activitiesDiv = document.getElementById('recent-activities');
            if (!activitiesDiv) return;
            
            if (notifications && notifications.length > 0) {
                activitiesDiv.innerHTML = notifications.slice(0, 5).map(n => {
                    const icons = {
                        order: { icon: 'shopping_cart', color: 'bg-blue-100 text-blue-600' },
                        info: { icon: 'person_add', color: 'bg-green-100 text-green-600' },
                        success: { icon: 'check_circle', color: 'bg-green-100 text-green-600' },
                        error: { icon: 'cancel', color: 'bg-red-100 text-red-600' },
                    };
                    const iconInfo = icons[n.type] || icons['info'];
                    return `
                    <div class="flex items-center gap-4 p-3 hover:bg-gray-50 rounded-xl transition-colors">
                        <div class="${iconInfo.color} p-2 rounded-full"><span class="material-symbols-outlined text-[20px]">${iconInfo.icon}</span></div>
                        <div>
                            <p class="font-bold text-sm text-gray-800">${n.message}</p>
                            <p class="text-[10px] text-gray-400">${formatTimeAgo(n.timestamp)}</p>
                        </div>
                    </div>`;
                }).join('');
            } else {
                activitiesDiv.innerHTML = '<p class="text-sm text-gray-400 text-center py-4">No recent activities.</p>';
            }
        }

        function renderAnalytics() {
            // Recalculate based on fetched data
            analyticsData = calculateAnalytics();
            
            const container = document.getElementById('analytics-content');
            container.innerHTML = `
                <div class="bg-gray-50 p-6 rounded-2xl border">
                    <h3 class="font-bold serif text-lg mb-4">User Growth</h3>
                    <div class="h-64"><canvas id="userChart"></canvas></div>
                </div>
                <div class="bg-gray-50 p-6 rounded-2xl border">
                    <h3 class="font-bold serif text-lg mb-4">Monthly Revenue</h3>
                    <div class="h-64"><canvas id="salesChart"></canvas></div>
                </div>
                <div class="bg-gray-50 p-6 rounded-2xl border">
                    <h3 class="font-bold serif text-lg mb-4">AR Conversion</h3>
                    <div class="h-64"><canvas id="arChart"></canvas></div>
                </div>
            `;

            // Render the charts
            renderUserChart();
            renderSalesChart();
            renderArChart();
        }

        function renderUserChart() {
            if (userChartInstance) userChartInstance.destroy();
            const ctx = document.getElementById('userChart').getContext('2d');
            userChartInstance = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Aug', 'Sep', 'Oct', 'Nov', 'Dec', 'Jan'],
                    datasets: [{
                        label: 'New Users',
                        data: [0, 0, 0, 0, 0, analyticsData.users.total],
                        borderColor: 'rgba(197, 160, 77, 1)',
                        backgroundColor: 'rgba(197, 160, 77, 0.2)',
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
            });
        }

        function renderSalesChart() {
            if (salesChartInstance) salesChartInstance.destroy();
            const ctx = document.getElementById('salesChart').getContext('2d');
            salesChartInstance = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Aug', 'Sep', 'Oct', 'Nov', 'Dec', 'Jan'],
                    datasets: [{
                        label: 'Revenue (FCFA)',
                        data: [0, 0, 0, 0, 0, analyticsData.sales.total],
                        backgroundColor: 'rgba(42, 92, 61, 0.8)',
                        borderRadius: 4
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
            });
        }

        function renderArChart() {
            if (arChartInstance) arChartInstance.destroy();
            const ctx = document.getElementById('arChart').getContext('2d');
            arChartInstance = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Converted', 'Viewed Only'],
                    datasets: [{
                        label: 'AR Sessions',
                        data: [analyticsData.ar.sessions * (analyticsData.ar.conversion / 100), analyticsData.ar.sessions * (1 - (analyticsData.ar.conversion / 100))],
                        backgroundColor: ['rgba(197, 160, 77, 1)', 'rgba(58, 58, 58, 1)'],
                        hoverOffset: 4,
                        borderWidth: 0
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
            });
        }

        function renderPromotions() {
            const list = document.getElementById('promotions-list');
            if (promotions.length === 0) {
                list.innerHTML = `<div class="text-center py-12 text-gray-400 bg-gray-50 rounded-xl border border-dashed border-gray-200"><span class="material-symbols-outlined text-4xl mb-2">campaign</span><p>No active promotions found.</p></div>`;
                return;
            }
            list.innerHTML = promotions.map(p => `
                <div class="flex items-center justify-between p-4 border border-gray-100 rounded-xl bg-white shadow-sm">
                    <div>
                        <p class="font-bold text-lg text-gray-800">${p.code}</p>
                        <p class="text-xs text-gray-500">${p.discount}% Discount</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="px-3 py-1 rounded-full text-xs font-bold ${p.status === 'Active' ? 'bg-green-100 text-green-600' : 'bg-gray-100 text-gray-500'}">${p.status}</span>
                        <button onclick="deletePromotion(${p.id})" class="text-red-400 hover:text-red-600 p-1"><span class="material-symbols-outlined">delete</span></button>
                    </div>
                </div>
            `).join('');
        }

        function renderAbout() {
            document.getElementById('about-hero-title').value = aboutData.about_hero_title || '';
            document.getElementById('about-hero-desc').value = aboutData.about_hero_desc || '';
            document.getElementById('about-story-title').value = aboutData.about_story_title || '';
            document.getElementById('about-story-content').value = aboutData.about_story_content || '';
            
            document.getElementById('about-stat-founded').value = aboutData.stat_founded || '';
            document.getElementById('about-stat-artisans').value = aboutData.stat_artisans || '';
            document.getElementById('about-stat-products').value = aboutData.stat_products || '';
            document.getElementById('about-stat-satisfaction').value = aboutData.stat_satisfaction || '';

            if (aboutData.about_story_image) {
                const preview = document.getElementById('about-story-img-preview');
                preview.src = aboutData.about_story_image;
                document.getElementById('about-story-img-preview-container').classList.remove('hidden');
            }
        }

        function renderTeam() {
            const grid = document.getElementById('team-grid');
            if (teamMembers.length === 0) {
                grid.innerHTML = `<p class="col-span-full text-center text-gray-400">No team members added.</p>`;
                return;
            }
            grid.innerHTML = teamMembers.map(m => `
                <div class="border border-gray-100 rounded-xl p-4 flex items-center gap-4 bg-white shadow-sm">
                    <div class="w-12 h-12 bg-gray-200 rounded-full overflow-hidden flex-shrink-0">
                        <img src="${m.image}" class="w-full h-full object-cover">
                    </div>
                    <div class="overflow-hidden">
                        <h4 class="font-bold text-sm truncate">${m.name}</h4>
                        <p class="text-xs text-gray-500 truncate">${m.role}</p>
                    </div>
                    <button onclick="deleteTeamMember(${m.id})" class="ml-auto text-gray-400 hover:text-red-500"><span class="material-symbols-outlined">delete</span></button>
                </div>
            `).join('');
        }

        function renderContact() {
            document.getElementById('contact-email').value = contactData.contact_email || '';
            document.getElementById('contact-phone').value = contactData.contact_phone || '';
            document.getElementById('contact-address').value = contactData.contact_address || '';
            document.getElementById('contact-map').value = contactData.contact_map || '';
        }

        // --- Actions ---
        async function deleteProduct(id) {
            const card = document.getElementById(`product-card-${id}`);
            if(card) card.classList.add('fade-out');
            
            const formData = new FormData();
            formData.append('type', 'delete_product');
            formData.append('id', id);
            await fetch(API_URL, { method: 'POST', body: formData });
            
            fetchData('products');
            fetchData('categories'); // Update counts
            fetchDashboard(); // Update stats
            showNotification('Product deleted successfully', 'success');
        }

        async function deleteCategory(id) {
            const card = document.getElementById(`category-card-${id}`);
            if(card) card.classList.add('fade-out');

            const formData = new FormData();
            formData.append('type', 'delete_category');
            formData.append('id', id);
            await fetch(API_URL, { method: 'POST', body: formData });
            
            fetchData('categories');
            fetchData('products'); // Refresh products in case category names changed/removed
            showNotification('Category deleted successfully', 'success');
        }

        function deleteNotification(id) {
            notifications = notifications.filter(n => n.id != id);
            renderAllNotifications();
            renderNotifications(); // for the dropdown
            updateNotificationCount();
            showNotification('Notification deleted', 'success', false); // Don't add a new notification for deleting one
        }

        async function deleteCustomer(email) {
            const formData = new FormData();
            formData.append('type', 'delete_customer');
            formData.append('email', email);
            await fetch(API_URL, { method: 'POST', body: formData });
            
            fetchData('customers');
            fetchDashboard(); // Update stats
            showNotification('Customer removed', 'success');
        }

        function clearAllNotifications() {
            notifications = [];
            renderAllNotifications();
            renderNotifications();
            updateNotificationCount();
            showNotification('All notifications cleared', 'info', false);
        }

        async function savePromotion(e) {
            e.preventDefault();
            const formData = new FormData();
            formData.append('type', 'save_promotion');
            formData.append('code', document.getElementById('promo-code').value);
            formData.append('discount', document.getElementById('promo-discount').value);
            
            await fetch(API_URL, { method: 'POST', body: formData });
            fetchData('promotions');
            closePromotionModal();
            showNotification('Promotion added', 'success');
            e.target.reset();
        }

        async function deletePromotion(id) {
            const formData = new FormData();
            formData.append('type', 'delete_promotion');
            formData.append('id', id);
            await fetch(API_URL, { method: 'POST', body: formData });
            fetchData('promotions');
            showNotification('Promotion deleted', 'success');
        }

        async function saveAbout(e) {
            e.preventDefault();
            const formData = new FormData();
            formData.append('type', 'save_settings');
            formData.append('about_hero_title', document.getElementById('about-hero-title').value);
            formData.append('about_hero_desc', document.getElementById('about-hero-desc').value);
            formData.append('about_story_title', document.getElementById('about-story-title').value);
            formData.append('about_story_content', document.getElementById('about-story-content').value);
            
            formData.append('stat_founded', document.getElementById('about-stat-founded').value);
            formData.append('stat_artisans', document.getElementById('about-stat-artisans').value);
            formData.append('stat_products', document.getElementById('about-stat-products').value);
            formData.append('stat_satisfaction', document.getElementById('about-stat-satisfaction').value);

            const fileInput = document.getElementById('about-story-image');
            if (fileInput.files[0]) {
                formData.append('about_story_image', fileInput.files[0]);
            }
            
            await fetch(API_URL, { method: 'POST', body: formData });
            fetchData('settings');
            showNotification('About content updated', 'success');
        }

        async function saveTeamMember(e) {
            e.preventDefault();
            const formData = new FormData();
            formData.append('type', 'save_team');
            formData.append('name', document.getElementById('team-name').value);
            formData.append('role', document.getElementById('team-role').value);
            
            const fileInput = document.getElementById('team-image');
            if (fileInput.files[0]) {
                formData.append('image', fileInput.files[0]);
            }
            
            await fetch(API_URL, { method: 'POST', body: formData });
            fetchData('team');
            closeTeamModal();
            showNotification('Team member added', 'success');
            e.target.reset();
            document.getElementById('team-img-preview-container').classList.add('hidden');
        }

        async function deleteTeamMember(id) {
            const formData = new FormData();
            formData.append('type', 'delete_team');
            formData.append('id', id);
            await fetch(API_URL, { method: 'POST', body: formData });
            fetchData('team');
            showNotification('Member removed', 'success');
        }

        async function saveContact(e) {
            e.preventDefault();
            const formData = new FormData();
            formData.append('type', 'save_settings');
            formData.append('contact_email', document.getElementById('contact-email').value);
            formData.append('contact_phone', document.getElementById('contact-phone').value);
            formData.append('contact_address', document.getElementById('contact-address').value);
            formData.append('contact_map', document.getElementById('contact-map').value);
            
            await fetch(API_URL, { method: 'POST', body: formData });
            fetchData('settings');
            showNotification('Contact details updated', 'success');
        }

        // --- Notification System ---
        function toggleNotificationDropdown() {
            const dropdown = document.getElementById('notification-dropdown');
            if (dropdown.classList.contains('hidden')) {
                dropdown.classList.remove('hidden');
                setTimeout(() => dropdown.classList.remove('scale-95', 'opacity-0'), 10); // Animate in
                markNotificationsAsRead();
            } else {
                dropdown.classList.add('scale-95', 'opacity-0');
                setTimeout(() => dropdown.classList.add('hidden'), 200); // Animate out
            }
        }

        function renderNotifications() {
            const list = document.getElementById('notification-list');
            if (notifications.length === 0) {
                list.innerHTML = `<p class="text-center text-sm text-gray-500 py-8">No new notifications</p>`;
                return;
            }

            const icons = {
                order: { icon: 'shopping_cart', color: 'bg-blue-500' },
                inventory: { icon: 'inventory_2', color: 'bg-red-500' },
                message: { icon: 'mail', color: 'bg-purple-500' },
                success: { icon: 'check_circle', color: 'bg-green-500' },
                error: { icon: 'cancel', color: 'bg-red-500' },
                info: { icon: 'info', color: 'bg-yellow-500' }
            };

            list.innerHTML = notifications.slice(0, 10).map(n => {
                const iconInfo = icons[n.type] || icons['info'];
                return `
                <div data-id="${n.id}" data-type="${n.type}" class="notification-item p-4 flex items-start gap-3 border-b border-gray-100 hover:bg-gray-50 cursor-pointer ${n.unread ? 'bg-blue-50/50' : ''}">
                    <div class="w-8 h-8 ${iconInfo.color} text-white rounded-full flex-shrink-0 flex items-center justify-center">
                        <span class="material-symbols-outlined text-base">${iconInfo.icon}</span>
                    </div>
                    <div>
                        <p class="text-sm text-gray-700">${n.message}</p>
                        <p class="text-xs text-gray-400 mt-1">${formatTimeAgo(n.timestamp)}</p>
                    </div>
                </div>
                `;
            }).join('');
        }

        function updateNotificationCount() {
            const unreadCount = notifications.filter(n => n.unread).length;
            const countEl = document.getElementById('notification-count');
            if (unreadCount > 0) {
                countEl.textContent = unreadCount;
                countEl.classList.remove('hidden');
            } else {
                countEl.classList.add('hidden');
            }
        }

        async function markNotificationsAsRead() {
            const formData = new FormData();
            formData.append('type', 'mark_notifications_read');
            await fetch(API_URL, { method: 'POST', body: formData });
            notifications.forEach(n => n.unread = false);
            updateNotificationCount();
        }

        async function logout(e) {
            e.preventDefault();
            await fetch('api_auth.php?action=logout', { method: 'POST' });
            window.location.href = 'index.php';
        }

        function readFileAsDataURL(file) {
            return new Promise((resolve, reject) => {
                const reader = new FileReader();
                reader.onload = () => resolve(reader.result);
                reader.onerror = reject;
                reader.readAsDataURL(file);
            });
        }

        async function saveProduct(e) {
            e.preventDefault();
            const id = document.getElementById('prod-id').value;
            const formData = new FormData();
            formData.append('type', 'save_product');
            if(id) formData.append('id', id);
            
            formData.append('name', document.getElementById('prod-name').value);
            formData.append('description', document.getElementById('prod-desc').value);
            formData.append('price', document.getElementById('prod-price').value);
            formData.append('stock', document.getElementById('prod-stock').value);
            formData.append('category_id', document.getElementById('prod-cat').value);
            formData.append('original_price', document.getElementById('prod-original-price').value);
            formData.append('material', document.getElementById('prod-material').value);
            formData.append('dimensions', document.getElementById('prod-dimensions').value);
            formData.append('ar_enabled', document.getElementById('prod-ar-enabled').checked ? 1 : 0);

            const imageInput = document.getElementById('prod-img');
            if (imageInput.files[0]) formData.append('image', imageInput.files[0]);
            
            const modelInput = document.getElementById('prod-model');
            if (modelInput.files[0]) formData.append('model', modelInput.files[0]);

            await fetch(API_URL, { method: 'POST', body: formData });
            
            fetchData('products');
            fetchData('categories'); // Update counts
            fetchDashboard(); // Update stats
            closeProductModal();
            document.getElementById('product-form').reset();
            showNotification(id ? 'Product updated' : 'Product added', 'success');
        }

        async function saveCategory(e) {
            e.preventDefault();
            const formData = new FormData();
            formData.append('type', 'save_category');
            const id = document.getElementById('cat-id').value;
            if(id) formData.append('id', id);
            
            formData.append('name', document.getElementById('cat-name').value);
            formData.append('description', document.getElementById('cat-desc').value);
            
            const fileInput = document.getElementById('cat-image');
            if (fileInput.files[0]) formData.append('image', fileInput.files[0]);

            await fetch(API_URL, { method: 'POST', body: formData });
            fetchData('categories');
            closeCategoryModal();
            showNotification(id ? 'Category updated' : 'Category added', 'success');
        }

        async function updateDashboardChart() {
            const period = document.getElementById('dashboard-chart-filter').value;
            const ctx = document.getElementById('dashboardSalesChart').getContext('2d');
            
            try {
                const res = await fetch(`analytics.php?type=sales&period=${period}`);
                const data = await res.json();
                
                if (dashboardChartInstance) {
                    dashboardChartInstance.destroy();
                }

                dashboardChartInstance = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: data.labels,
                        datasets: [{
                            label: 'Revenue',
                            data: data.data,
                            borderColor: '#D4AF37',
                            backgroundColor: 'rgba(212, 175, 55, 0.1)',
                            borderWidth: 2,
                            fill: true,
                            tension: 0.4,
                            pointRadius: 3,
                            pointBackgroundColor: '#D4AF37'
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
                                grid: { display: true, borderDash: [5, 5] },
                                ticks: { callback: (value) => `${value.toLocaleString()} FCFA` }
                            },
                            x: { grid: { display: false } }
                        }
                    }
                });
            } catch (error) {
                console.error("Error loading chart data:", error);
            }
        }

        async function exportSalesChart() {
            const period = document.getElementById('dashboard-chart-filter').value;
            
            try {
                const res = await fetch(`analytics.php?type=sales&period=${period}`);
                const data = await res.json();
                
                if (!data.labels || !data.data || data.labels.length === 0) {
                    showNotification('No data to export', 'error');
                    return;
                }

                let csvContent = "data:text/csv;charset=utf-8,";
                csvContent += "Date,Revenue (FCFA)\n";
                
                data.labels.forEach((label, index) => {
                    const revenue = data.data[index];
                    csvContent += `"${label}",${revenue}\n`;
                });

                const encodedUri = encodeURI(csvContent);
                const link = document.createElement("a");
                link.setAttribute("href", encodedUri);
                link.setAttribute("download", `sales_overview_${period}days.csv`);
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                
                showNotification('Sales data exported', 'success');
            } catch (error) {
                console.error("Error exporting chart data:", error);
                showNotification('Failed to export data', 'error');
            }
        }

        // --- Modal Control ---
        function openProductModal(id = null) {
            const form = document.getElementById('productModal').querySelector('form');
            form.reset();
            const imgPreviewContainer = document.getElementById('prod-img-preview-container');
            const imgPreview = document.getElementById('prod-img-preview');
            const modelNameEl = document.getElementById('prod-model-name');
            
            if (id) { // Editing
                const product = products.find(p => p.id === id);
                document.getElementById('product-modal-title').innerText = 'Edit Product';
                document.getElementById('prod-id').value = product.id;
                document.getElementById('prod-name').value = product.name;
                document.getElementById('prod-desc').value = product.description || '';
                document.getElementById('prod-price').value = product.price;
                document.getElementById('prod-stock').value = product.stock;
                document.getElementById('prod-cat').value = product.category_id;

                if (product.image) {
                    imgPreview.src = product.image;
                    imgPreviewContainer.classList.remove('hidden');
                } else {
                    imgPreviewContainer.classList.add('hidden');
                }

                if (product.modelSrc && !product.modelSrc.startsWith('data:')) {
                    modelNameEl.textContent = `Current model: ${product.modelSrc}`;
                } else if (product.modelSrc) {
                    modelNameEl.textContent = `A custom model is saved. Upload to replace.`;
                } else {
                    modelNameEl.textContent = '';
                }

            } else { // Adding
                document.getElementById('product-modal-title').innerText = 'Add New Product';
                document.getElementById('prod-id').value = '';
                imgPreviewContainer.classList.add('hidden');
                modelNameEl.textContent = '';
            }
            document.getElementById('productModal').classList.add('active');
        }
        function closeProductModal() {
            document.getElementById('productModal').classList.remove('active');
        }

        function openCategoryModal(id = null) {
            const form = document.getElementById('categoryModal').querySelector('form');
            form.reset();
            const imgPreviewContainer = document.getElementById('cat-img-preview-container');
            const imgPreview = document.getElementById('cat-img-preview');

            if (id) { // Editing
                const category = categories.find(c => c.id === id);
                document.getElementById('category-modal-title').innerText = 'Edit Category';
                document.getElementById('cat-id').value = category.id;
                document.getElementById('cat-name').value = category.name;
                document.getElementById('cat-desc').value = category.description || '';
                document.getElementById('cat-count').value = category.count !== undefined ? category.count : '0';
                
                if (category.image) {
                    imgPreview.src = category.image;
                    imgPreviewContainer.classList.remove('hidden');
                } else {
                    imgPreviewContainer.classList.add('hidden');
                }
            } else { // Adding
                document.getElementById('category-modal-title').innerText = 'Add New Category';
                document.getElementById('cat-id').value = '';
                document.getElementById('cat-count').value = '0';
                imgPreviewContainer.classList.add('hidden');
            }
            document.getElementById('categoryModal').classList.add('active');
        }
        function closeCategoryModal() {
            document.getElementById('categoryModal').classList.remove('active');
        }

        function openPromotionModal() { document.getElementById('promotionModal').classList.add('active'); }
        function closePromotionModal() { document.getElementById('promotionModal').classList.remove('active'); }

        function openTeamModal() { 
            document.getElementById('teamModal').querySelector('form').reset();
            document.getElementById('team-img-preview-container').classList.add('hidden');
            document.getElementById('teamModal').classList.add('active'); 
        }
        function closeTeamModal() { document.getElementById('teamModal').classList.remove('active'); }

        // --- Restock Modal ---
        function openRestockModal(id) {
            const product = products.find(p => p.id === id);
            if (!product) return;
            
            document.getElementById('restock-prod-id').value = id;
            document.getElementById('restock-product-name').textContent = `Current Stock: ${product.stock}`;
            document.getElementById('restock-qty').value = '';
            document.getElementById('restockModal').classList.add('active');
        }
        
        function closeRestockModal() {
            document.getElementById('restockModal').classList.remove('active');
        }
        
        async function submitRestock(e) {
            e.preventDefault();
            const formData = new FormData();
            formData.append('type', 'restock');
            formData.append('id', document.getElementById('restock-prod-id').value);
            formData.append('qty', document.getElementById('restock-qty').value);
            
            await fetch(API_URL, { method: 'POST', body: formData });
            fetchData('products');
            fetchDashboard(); // Update stats
            closeRestockModal();
            showNotification('Stock updated', 'success');
        }

        let currentOrderId = null;
        function openOrderModal(id) {
            const order = orders.find(o => o.id === id);
            if(!order) return;
            currentOrderId = id;
            
            document.getElementById('modal-order-id').innerText = order.id;
            document.getElementById('modal-order-customer').innerText = order.customer;
            document.getElementById('modal-order-date').innerText = order.date;
            document.getElementById('modal-order-total').innerText = parseInt(order.total).toLocaleString() + ' FCFA';
            
            const statusSpan = document.getElementById('modal-order-status');
            statusSpan.innerText = order.status;
            statusSpan.className = `px-3 py-1 rounded-full text-xs font-bold ${
                order.status === 'Delivered' ? 'bg-green-100 text-green-600' : 
                order.status === 'Shipped' ? 'bg-blue-100 text-blue-600' : 'bg-yellow-100 text-yellow-600'
            }`;

            document.getElementById('orderModal').classList.add('active');
        }
        function closeOrderModal() {
            document.getElementById('orderModal').classList.remove('active');
        }

        async function updateOrderStatus(status) {
            const formData = new FormData();
            formData.append('type', 'update_order_status');
            formData.append('id', currentOrderId);
            formData.append('status', status);
            
            await fetch(API_URL, { method: 'POST', body: formData });
            fetchData('orders');
            fetchDashboard(); // Update stats
            closeOrderModal();
            showNotification(`Order marked as ${status}`, 'info');
        }

        function showNotification(message, type = 'success', addToFeed = true) {
            // Add to notification feed
            if (addToFeed) {
                notifications.unshift({
                    id: String(Date.now()),
                    message: message,
                    type: type,
                    timestamp: new Date().toISOString(),
                    unread: true
                });
                renderNotifications();
                updateNotificationCount();
            }

            // Show toast
            const notif = document.getElementById('notification');
            const notifMsg = document.getElementById('notification-msg');
            const notifIcon = notif.querySelector('.material-symbols-outlined');

            notifMsg.innerText = message;

            // Reset classes
            notif.className = 'fixed top-4 right-4 px-6 py-3 rounded-lg shadow-lg transform transition-transform duration-300 z-50 flex items-center gap-3';
            
            const typeClasses = {
                error: { bg: 'bg-red-600', text: 'text-white', icon: 'cancel' },
                info: { bg: 'bg-blue-600', text: 'text-white', icon: 'info' },
                success: { bg: 'bg-green-600', text: 'text-white', icon: 'check_circle' }
            };
            const classes = typeClasses[type] || typeClasses.success;
            notif.classList.add(classes.bg, classes.text);
            notifIcon.innerText = classes.icon;

            notif.classList.remove('translate-x-full');
            setTimeout(() => {
                notif.classList.add('translate-x-full');
            }, 4000);
        }

        // --- Navigation & Search ---
        function switchView(viewId, linkElement) {
            currentViewId = viewId;
            document.getElementById('header-search').value = ''; // Clear search on view switch
            if(document.getElementById('inventory-search')) document.getElementById('inventory-search').value = '';

            // Hide all views
            document.querySelectorAll('.view-section').forEach(el => el.classList.add('hidden'));
            // Show target view
            document.getElementById('view-' + viewId).classList.remove('hidden');
            
            // Re-render the view to reset any filters from previous searches
            switch(viewId) {
                case 'products': renderProducts(); break;
                case 'orders': renderOrders(); break;
                case 'categories': renderCategories(); break;
                case 'inventory': renderInventory(); break;
                case 'customers': renderCustomers(); break;
                case 'notifications': renderAllNotifications(); break;
                case 'analytics': renderAnalytics(); break; // Analytics doesn't have search
                case 'dashboard': fetchDashboard(); break; // Dashboard doesn't have search
                case 'promotions': renderPromotions(); break;
                case 'about': renderAbout(); break;
                case 'team': renderTeam(); break;
                case 'contact': renderContact(); break;
            }
            
            // Update sidebar active state
            document.querySelectorAll('.nav-item').forEach(el => {
                // Reset to inactive classes
                el.className = 'nav-item flex items-center gap-4 px-4 py-3 hover:bg-white/10 rounded-lg transition text-gray-300 hover:text-white';
            });
            
            // Set active class
            if(linkElement) {
                linkElement.className = 'nav-item flex items-center gap-4 px-4 py-3 bg-gold text-white rounded-lg font-bold shadow-lg shadow-orange-900/20';
            }
            
            // Update header title
            const titles = {
                'dashboard': 'Dashboard Overview',
                'orders': 'Order Management',
                'products': 'Product Catalog',
                'categories': 'Category Management',
                'inventory': 'Inventory Control',
                'analytics': 'Analytics & Reports',
                'customers': 'Customer Database',
                'notifications': 'All Notifications',
                'promotions': 'Manage Promotions',
                'about': 'About HomFit',
                'team': 'Team Management',
                'contact': 'Contact Details',
                'settings': 'System Settings',
                'admin-profile': 'Admin Profile Settings'
            };
            
            document.getElementById('page-title').textContent = titles[viewId] || 'Dashboard';
            
            // Close mobile sidebar if open
            if (window.innerWidth < 1024) {
                const sidebar = document.getElementById('sidebar');
                if (!sidebar.classList.contains('sidebar-hidden')) {
                    toggleSidebar();
                }
            }
        }

        function setupSearch() {
            const searchInput = document.getElementById('header-search');
                        searchInput.addEventListener('input', (e) => {
                const searchTerm = e.target.value;
                switch(currentViewId) {
                    case 'products': renderProducts(searchTerm); break;
                    case 'orders': renderOrders(searchTerm); break;
                    case 'categories': renderCategories(searchTerm); break;
                    case 'inventory': renderInventory(searchTerm); break;
                    case 'customers': renderCustomers(searchTerm); break;
                    case 'notifications': renderAllNotifications(searchTerm); break;
                }
            });
        }

        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('mobile-overlay');
            
            sidebar.classList.toggle('sidebar-hidden');
            
            if (sidebar.classList.contains('sidebar-hidden')) {
                overlay.classList.add('hidden');
            } else {
                overlay.classList.remove('hidden');
            }
        }

        // Call the API to save admin profile data
        async function saveAdminProfile(event) {
            event.preventDefault();

            const name = document.getElementById('admin-name').value;
            const email = document.getElementById('admin-email').value;
            const password = document.getElementById('admin-password').value;

            const formData = new FormData();
            formData.append('type', 'save_admin_profile');
            formData.append('name', name);
            formData.append('email', email);
            formData.append('password', password);

            try {
                const res = await fetch(API_URL, { method: 'POST', body: formData });
                const data = await res.json();
                if (data.success) showNotification('Admin profile updated successfully', 'success');
                else showNotification(data.error || 'Failed to update profile', 'error');
            } catch (e) {
                handleAdminError(e);
            }
        }

        // Enforce Admin Stay: Trap the user in the admin panel
        (function() {
            history.pushState(null, null, location.href);
            window.onpopstate = function () {
                history.go(1);
            };
        })();
    </script>
</body>
</html>