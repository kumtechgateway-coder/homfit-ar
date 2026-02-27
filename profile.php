<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Prevent caching so back button forces a server-side check
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    header("Location: admin.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HomFit - User Profile</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <script>
        // Prevent admin from accessing this page via back/forward cache
        window.addEventListener('pageshow', function(event) {
            // If loaded from back/forward cache, force reload to trigger PHP check
            if (event.persisted) {
                document.body.style.display = 'none';
                window.location.reload();
                return;
            }
            fetch('api_auth.php?action=check_session')
                .then(response => response.json())
                .then(data => {
                    if (data.isLoggedIn && data.user.role === 'admin') {
                        window.location.replace('admin.php');
                    }
                });
        });
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #F7F7F5; }
        .brand-olive { background-color: #3A2E24; }
        .brand-light-olive { background-color: #F7F7F5; }
        .text-olive { color: #D4AF37; }
        .bg-olive { background-color: #3A2E24; }
        .sidebar-item-active { background-color: white; color: #3A2E24; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1); border-left-color: #D4AF37; }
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
        @keyframes slideUpFade {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-slide-up { animation: slideUpFade 0.4s ease-out forwards; }
        .pb-safe { padding-bottom: env(safe-area-inset-bottom); }
    </style>
</head>
<body class="text-gray-900">

    <main class="container mx-auto px-4 md:px-12 py-8 pb-24 lg:pb-8">
        <button onclick="goBack()" class="mb-8 bg-white p-2 rounded-full shadow-md hover:shadow-lg hover:-translate-y-0.5 transition duration-300 border border-[#F7F7F5]">
            <span class="material-symbols-outlined text-[20px] text-olive">arrow_back</span>
        </button>

        <div class="flex flex-col lg:flex-row gap-8">
            <aside class="lg:w-1/4 space-y-6">
                <div class="bg-gradient-to-br from-[#3A2E24] to-[#1A1A1A] rounded-3xl p-8 text-center shadow-xl relative overflow-hidden text-[#F7F7F5]">
                    <button onclick="openModal('editProfileModal')" class="absolute top-4 right-4 bg-white/20 backdrop-blur-sm p-1.5 rounded-full text-white hover:bg-white/30 transition cursor-pointer">
                        <span class="material-symbols-outlined text-base">edit</span>
                    </button>
                    <img id="profile-image" src="images/default-avatar.png" onerror="this.src='images/default-avatar.png'" alt="Profile" class="w-24 h-24 rounded-full border-4 border-white/30 mx-auto mb-4 object-cover shadow-md">
                    <h2 id="profile-name" class="text-2xl font-bold mb-1">Guest User</h2>
                    <p id="profile-email" class="text-sm text-[#F7F7F5]/90 mb-1">guest@example.com</p>
                    <p id="profile-joined" class="text-xs text-[#F7F7F5]/70 mb-6">Member since 2024</p>
                    
                    <div class="text-left mb-6">
                        <div class="flex justify-between text-[10px] font-bold text-white/90 mb-1 uppercase tracking-wider">
                            <span class="text-[#D4AF37]" id="tier-name">Loyalty Status</span>
                            <span id="tier-next-info" class="text-white/70">Loading...</span>
                        </div>
                        <div class="w-full bg-black/20 h-2 rounded-full overflow-hidden backdrop-blur-sm">
                            <div id="tier-progress-bar" class="bg-white h-full w-0 shadow-[0_0_10px_rgba(255,255,255,0.5)] transition-all duration-1000"></div>
                        </div>
                    </div>

                    <div class="flex justify-between border-t border-white/20 pt-4">
                        <div class="text-center">
                            <span id="stat-orders" class="block font-bold text-xl">0</span>
                            <span class="text-[10px] uppercase font-medium text-[#F7F7F5]/60">orders</span>
                        </div>
                        <div class="text-center border-x border-white/20 px-4">
                            <span id="stat-payments" class="block font-bold text-xl">0</span>
                            <span class="text-[10px] uppercase font-medium text-[#F7F7F5]/60">Payments</span>
                        </div>
                        <div class="text-center">
                            <span id="sidebar-points" class="block font-bold text-xl">0</span>
                            <span class="text-[10px] uppercase font-medium text-[#F7F7F5]/60">Points</span>
                        </div>
                    </div>
                </div>

                <div class="space-y-2 hidden lg:block">
                    <div id="nav-dashboard" onclick="switchView('dashboard')" role="button" tabindex="0" class="flex items-center gap-4 p-4 sidebar-item-active rounded-xl border-l-4 border-transparent transition-all duration-300 group cursor-pointer hover:shadow-md hover:bg-white">
                        <div class="text-olive group-hover:scale-110 transition-transform">
                            <span class="material-symbols-outlined text-[20px]">dashboard</span>
                        </div>
                        <div>
                            <p class="font-bold text-[#3A2E24] text-sm">Dashboard</p>
                            <p class="text-[10px] text-gray-500">Overview & Activities</p>
                        </div>
                    </div>
                    <div id="nav-orders" onclick="switchView('orders')" role="button" tabindex="0" class="flex items-center gap-4 p-4 hover:bg-white rounded-xl border-l-4 border-transparent transition-all duration-300 cursor-pointer hover:shadow-md hover:border-[#F7F7F5]">
                        <div class="text-gray-400 group-hover:text-olive transition-colors">
                            <span class="material-symbols-outlined text-[20px]">inventory_2</span>
                        </div>
                        <div>
                            <p class="font-bold text-[#8C8C8C] text-sm group-hover:text-[#3A2E24]">My Orders</p>
                            <p class="text-[10px] text-gray-400">Track and Manage orders</p>
                        </div>
                    </div>
                    <div id="nav-payments" onclick="switchView('payments')" role="button" tabindex="0" class="flex items-center gap-4 p-4 hover:bg-white rounded-xl border-l-4 border-transparent transition-all duration-300 cursor-pointer hover:shadow-md hover:border-[#F7F7F5]">
                        <div class="text-gray-400 group-hover:text-olive transition-colors">
                            <span class="material-symbols-outlined text-[20px]">credit_card</span>
                        </div>
                        <div>
                            <p class="font-bold text-[#8C8C8C] text-sm group-hover:text-[#3A2E24]">Payment Methods</p>
                            <p class="text-[10px] text-gray-400">Cards & Mobile Money</p>
                        </div>
                    </div>
                    <div id="nav-points" onclick="switchView('points')" role="button" tabindex="0" class="flex items-center gap-4 p-4 hover:bg-white rounded-xl border-l-4 border-transparent transition-all duration-300 cursor-pointer hover:shadow-md hover:border-[#F7F7F5]">
                        <div class="text-gray-400 group-hover:text-olive transition-colors">
                            <span class="material-symbols-outlined text-[20px]">history</span>
                        </div>
                        <div>
                            <p class="font-bold text-[#8C8C8C] text-sm group-hover:text-[#3A2E24]">Points History</p>
                            <p class="text-[10px] text-gray-400">Track earned & redeemed</p>
                        </div>
                    </div>
                </div>

                <!-- Logout Button -->
                <div class="pt-4 border-t border-gray-200 hidden lg:block">
                    <div onclick="handleLogout()" role="button" tabindex="0" class="flex items-center gap-4 p-4 hover:bg-red-50 rounded-xl border-l-4 border-transparent transition-all duration-300 cursor-pointer group">
                        <div class="text-red-400 group-hover:text-red-600 transition-colors">
                            <span class="material-symbols-outlined text-[20px]">logout</span>
                        </div>
                        <div>
                            <p class="font-bold text-red-500 text-sm group-hover:text-red-600">Logout</p>
                            <p class="text-[10px] text-gray-400">End your session</p>
                        </div>
                    </div>
                </div>
            </aside>

            <div class="lg:w-3/4">
                <div class="bg-white border border-[#F7F7F5] rounded-3xl p-8 md:p-10 shadow-xl shadow-gray-200/50 h-full relative overflow-hidden">
                    <!-- Decorative background blob -->
                    <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-br from-yellow-50 to-transparent rounded-bl-full opacity-50 pointer-events-none"></div>
                    
                    <!-- Dashboard View -->
                    <div id="view-dashboard" class="animate-slide-up">
                        <div class="grid md:grid-cols-3 gap-6 mb-12 text-[#3A2E24]">
                        <div class="bg-white border border-gray-100 p-6 rounded-2xl flex flex-col justify-between h-40 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group relative overflow-hidden">
                            <div class="flex justify-between items-start">
                                <div class="bg-orange-50 text-orange-600 p-3 rounded-xl"><span class="material-symbols-outlined text-2xl">shopping_cart</span></div>
                                <div class="text-right text-[#3A2E24]">
                                    <p class="text-[10px] uppercase font-bold tracking-wider text-gray-500">Active Orders</p>
                                    <p id="dashboard-active-orders" class="text-3xl font-bold text-gray-800 mt-1">0</p>
                                </div>
                            </div>
                            <button onclick="switchView('orders')" class="flex items-center gap-2 text-xs font-bold text-[#D4AF37] hover:gap-3 transition-all mt-4">
                                Track New Orders <span class="material-symbols-outlined text-base">arrow_forward</span>
                            </button>
                        </div>
                        <div class="bg-white border border-gray-100 p-6 rounded-2xl flex flex-col justify-between h-40 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group relative overflow-hidden">
                            <div class="flex justify-between items-start">
                                <div class="bg-blue-50 text-blue-600 p-3 rounded-xl"><span class="material-symbols-outlined text-2xl">credit_card</span></div>
                                <div class="text-right text-[#3A2E24]">
                                    <p class="text-[10px] uppercase font-bold tracking-wider text-gray-500">Payment methods</p>
                                    <p id="dashboard-payment-methods" class="text-3xl font-bold text-gray-800 mt-1">0</p>
                                </div>
                            </div>
                            <button onclick="switchView('payments')" class="flex items-center gap-2 text-xs font-bold text-[#D4AF37] hover:gap-3 transition-all mt-4">
                                manage Payments <span class="material-symbols-outlined text-base">arrow_forward</span>
                            </button>
                        </div>
                        <div class="bg-white border border-gray-100 p-6 rounded-2xl flex flex-col justify-between h-40 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group relative overflow-hidden">
                            <div class="flex justify-between items-start">
                                <div class="bg-yellow-50 text-yellow-600 p-3 rounded-xl"><span class="material-symbols-outlined text-2xl">diamond</span></div>
                                <div class="text-right text-[#3A2E24]">
                                    <p class="text-[10px] uppercase font-bold tracking-wider text-gray-500">Loyalty Points</p>
                                    <p id="points-display" class="text-3xl font-bold text-gray-800 mt-1">0</p>
                                </div>
                            </div>
                            <button onclick="openModal('redeemModal')" class="flex items-center gap-2 text-xs font-bold text-[#D4AF37] hover:gap-3 transition-all mt-4">
                                Redeem Points <span class="material-symbols-outlined text-base">arrow_forward</span>
                            </button>
                        </div>
                    </div>

                    <div class="border border-[#F7F7F5] rounded-2xl p-8 bg-[#F7F7F5]/50">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-xl font-bold text-[#3A2E24]">Recent Activities</h3>
                            <button onclick="switchView('orders')" class="text-xs font-bold text-olive uppercase tracking-widest hover:underline">View All</button>
                        </div>
                        
                        <div id="recent-activities-list" class="space-y-4">
                            <p class="text-center text-gray-400 text-sm py-4">No recent activities</p>
                        </div>
                    </div>
                    </div>

                    <!-- Orders View -->
                    <div id="view-orders" class="hidden h-full">
                        <h3 class="text-2xl font-bold text-[#3A2E24] mb-6">My Orders</h3>
                        <div class="overflow-x-auto rounded-xl border border-gray-100">
                            <table class="w-full text-left text-sm text-gray-600">
                                <thead class="bg-gray-50 text-gray-800 font-bold uppercase text-xs">
                                    <tr>
                                        <th class="p-4">Order ID</th>
                                        <th class="p-4">Date</th>
                                        <th class="p-4">Status</th>
                                        <th class="p-4">Total</th>
                                        <th class="p-4 text-right">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="orders-table-body" class="divide-y divide-gray-100">
                                    <tr><td colspan="5" class="p-4 text-center text-gray-400">No orders found</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Payments View -->
                    <div id="view-payments" class="hidden h-full">
                        <div class="flex justify-between items-center mb-8">
                            <h3 class="text-2xl font-bold text-[#3A2E24]">Payment Methods</h3>
                            <button onclick="openModal('paymentModal')" class="bg-[#D4AF37] text-[#121212] px-4 py-2 rounded-lg text-xs font-bold uppercase tracking-wider hover:bg-[#C9A24D] transition shadow-md flex items-center gap-2">
                                <span class="material-symbols-outlined text-sm">add</span> Add New
                            </button>
                        </div>
                        <div id="payment-list" class="grid gap-4">
                            <p class="text-center text-gray-400 py-8">No payment methods saved</p>
                        </div>
                    </div>

                    <!-- Points History View -->
                    <div id="view-points" class="hidden h-full">
                        <h3 class="text-2xl font-bold text-[#3A2E24] mb-6">Points History</h3>
                        <div class="overflow-x-auto rounded-xl border border-gray-100">
                            <table class="w-full text-left text-sm text-gray-600">
                                <thead class="bg-gray-50 text-gray-800 font-bold uppercase text-xs">
                                    <tr>
                                        <th class="p-4">Date</th>
                                        <th class="p-4">Description</th>
                                        <th class="p-4 text-right">Points</th>
                                    </tr>
                                </thead>
                                <tbody id="points-table-body" class="divide-y divide-gray-100">
                                    <tr><td colspan="3" class="p-4 text-center text-gray-400">No history found</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Payment Modal -->
                    <div id="paymentModal" class="fixed top-0 left-0 w-full h-full bg-gray-900/50 backdrop-blur-sm hidden z-50 transition-opacity duration-300 opacity-0">
                        <div class="bg-white rounded-2xl p-6 md:p-8 w-[90%] md:max-w-md mx-auto mt-20 transform transition-all duration-300 scale-95 opacity-0 shadow-2xl">
                            <div class="flex justify-between items-center mb-4">
                                <h4 class="text-xl font-bold text-[#3A2E24]">Add New Payment Method</h4>
                                <button onclick="closeModal('paymentModal')" class="text-gray-500 hover:text-gray-700"><span class="material-symbols-outlined">close</span></button>
                            </div>

                            <div class="space-y-4">
                                <div class="flex gap-2 p-1 bg-gray-100 rounded-lg mb-2">
                                    <button type="button" onclick="setPaymentType('card')" id="type-card" class="flex-1 py-2 text-xs font-bold rounded-md bg-white shadow-sm text-[#3A2E24] transition-all">Credit Card</button>
                                    <button type="button" onclick="setPaymentType('momo')" id="type-momo" class="flex-1 py-2 text-xs font-bold rounded-md text-gray-500 hover:bg-white/50 transition-all">Mobile Money</button>
                                </div>
                                <input type="hidden" id="paymentType" value="card">

                                <div>
                                    <label for="paymentName" class="block text-sm font-medium text-[#3A2E24]">Account Name</label>
                                    <input type="text" id="paymentName" placeholder="e.g. John Doe" autocomplete="off" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-olive focus:ring-olive sm:text-sm border p-2">
                                </div>
                                
                                <div id="card-inputs">
                                    <label for="cardNumber" class="block text-sm font-medium text-[#3A2E24]">Card Number</label>
                                    <input type="text" id="cardNumber" placeholder="0000 0000 0000 0000" autocomplete="off" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-olive focus:ring-olive sm:text-sm border p-2">
                                </div>

                                <div id="momo-inputs" class="hidden space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-[#3A2E24]">Provider</label>
                                        <select id="momoProvider" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-olive focus:ring-olive sm:text-sm border p-2"><option value="MTN">MTN Mobile Money</option><option value="Orange">Orange Money</option></select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-[#3A2E24]">Phone Number</label>
                                        <input type="text" id="momoNumber" placeholder="670000000" autocomplete="off" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-olive focus:ring-olive sm:text-sm border p-2">
                                    </div>
                                </div>
                                
                                <div class="flex gap-3">
                                    <button type="button" onclick="closeModal('paymentModal')" class="flex-1 bg-gray-200 text-gray-700 py-2 rounded-lg font-bold hover:bg-gray-300 transition">Cancel</button>
                                    <button type="button" onclick="handleSavePayment()" class="flex-1 bg-[#D4AF37] text-[#121212] py-2 rounded-lg font-bold hover:bg-[#C9A24D] transition">Save</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Redeem Points Modal -->
                    <div id="redeemModal" class="fixed top-0 left-0 w-full h-full bg-gray-900/50 backdrop-blur-sm hidden z-50 flex items-center justify-center transition-opacity duration-300 opacity-0">
                        <div class="bg-white rounded-2xl p-6 md:p-8 w-[90%] md:max-w-md mx-auto relative transform transition-all duration-300 scale-95 opacity-0 shadow-2xl">
                            <button onclick="closeModal('redeemModal')" class="absolute top-4 right-4 text-gray-500 hover:text-gray-700"><span class="material-symbols-outlined">close</span></button>
                            <h4 class="text-xl font-bold text-[#3A2E24] mb-4">Redeem Loyalty Points</h4>
                            <p class="text-sm text-gray-600 mb-4">You have <span id="modal-points-display" class="font-bold">0</span> points available.</p>
                            <input type="number" id="redeemPointsInput" autocomplete="off" placeholder="Enter points to redeem" class="w-full rounded-md border-gray-300 shadow-sm focus:border-[#D4AF37] focus:ring-[#D4AF37] sm:text-sm mb-4 p-2 border">
                            <button onclick="handleRedeem()" class="w-full bg-[#D4AF37] text-[#121212] py-2 rounded-lg font-bold hover:bg-[#C9A24D] transition">Redeem Now</button>
                        </div>
                    </div>

                    <!-- Track Order Modal -->
                    <div id="trackOrderModal" class="fixed top-0 left-0 w-full h-full bg-gray-900/50 backdrop-blur-sm hidden z-50 flex items-center justify-center transition-opacity duration-300 opacity-0">
                        <div class="bg-white rounded-2xl p-6 md:p-8 w-[90%] md:max-w-md mx-auto relative transform transition-all duration-300 scale-95 opacity-0 shadow-2xl">
                            <button onclick="closeModal('trackOrderModal')" class="absolute top-4 right-4 text-gray-500 hover:text-gray-700"><span class="material-symbols-outlined">close</span></button>
                            <h4 class="text-xl font-bold text-[#3A2E24] mb-6">Track Order #WC-7842</h4>
                            <div class="space-y-6 border-l-2 border-gray-200 ml-3 pl-6 relative">
                                <div class="relative">
                                    <div class="absolute -left-[31px] bg-green-500 h-4 w-4 rounded-full border-2 border-white"></div>
                                    <p class="text-sm font-bold text-gray-800">Order Placed</p>
                                    <p class="text-xs text-gray-500">Oct 24, 2023 - 10:00 AM</p>
                                </div>
                                <div class="relative">
                                    <div class="absolute -left-[31px] bg-green-500 h-4 w-4 rounded-full border-2 border-white"></div>
                                    <p class="text-sm font-bold text-gray-800">Shipped</p>
                                    <p class="text-xs text-gray-500">Oct 25, 2023 - 02:30 PM</p>
                                </div>
                                <div class="relative">
                                    <div class="absolute -left-[31px] bg-gray-300 h-4 w-4 rounded-full border-2 border-white"></div>
                                    <p class="text-sm font-bold text-gray-400">Out for Delivery</p>
                                    <p class="text-xs text-gray-400">Pending</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Invoice Modal -->
                    <div id="invoiceModal" class="fixed top-0 left-0 w-full h-full bg-gray-900/50 backdrop-blur-sm hidden z-50 flex items-center justify-center transition-opacity duration-300 opacity-0">
                        <div class="bg-white rounded-2xl p-6 md:p-8 w-[90%] md:max-w-md mx-auto relative transform transition-all duration-300 scale-95 opacity-0 shadow-2xl">
                            <button onclick="closeModal('invoiceModal')" class="absolute top-4 right-4 text-gray-500 hover:text-gray-700"><span class="material-symbols-outlined">close</span></button>
                            <h4 class="text-xl font-bold text-[#3A2E24] mb-2">Invoice #INV-2023</h4>
                            <p class="text-xs text-gray-500 mb-6">Date: Oct 20, 2023</p>
                            <div class="bg-gray-50 p-4 rounded-lg mb-4 space-y-2">
                                <div class="flex justify-between text-sm"><span class="text-gray-600">Oak Dining Table</span> <span class="font-bold">$120.50</span></div>
                                <div class="flex justify-between text-sm"><span class="text-gray-600">Shipping</span> <span class="font-bold">$0.00</span></div>
                                <div class="border-t border-gray-200 pt-2 flex justify-between text-sm font-bold text-olive"><span>Total</span> <span>$120.50</span></div>
                            </div>
                            <button onclick="handleDownloadInvoice()" class="w-full border border-[#D4AF37] text-[#D4AF37] py-2 rounded-lg font-bold hover:bg-[#D4AF37] hover:text-[#121212] transition">Download PDF</button>
                        </div>
                    </div>

                    <!-- Edit Profile Modal -->
                    <div id="editProfileModal" class="fixed top-0 left-0 w-full h-full bg-gray-900/50 backdrop-blur-sm hidden z-50 transition-opacity duration-300 opacity-0">
                        <div class="bg-white rounded-2xl p-6 md:p-8 w-[90%] md:max-w-md mx-auto mt-20 transform transition-all duration-300 scale-95 opacity-0 shadow-2xl">
                            <div class="flex justify-between items-center mb-4">
                                <h4 class="text-xl font-bold text-[#3A2E24]">Edit Profile</h4>
                                <button onclick="closeModal('editProfileModal')" class="text-gray-500 hover:text-gray-700"><span class="material-symbols-outlined">close</span></button>
                            </div>
                            <div class="space-y-4">
                                <div class="flex flex-col items-center gap-2 mb-4">
                                    <div class="relative group cursor-pointer">
                                        <img id="preview-image" src="images/default-avatar.png" class="w-20 h-20 rounded-full object-cover border-2 border-gray-200">
                                        <label for="editAvatar" class="absolute inset-0 flex items-center justify-center bg-black/30 rounded-full opacity-0 group-hover:opacity-100 transition text-white cursor-pointer">
                                            <span class="material-symbols-outlined text-sm">upload</span>
                                        </label>
                                    </div>
                                    <input type="file" id="editAvatar" accept="image/*" class="hidden" onchange="previewProfileImage(this)">
                                    <p class="text-xs text-gray-500">Click to upload new picture</p>
                                </div>
                                <div>
                                    <label for="editName" class="block text-sm font-medium text-[#3A2E24]">Full Name</label>
                                    <input type="text" id="editName" value="" autocomplete="off" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-olive focus:ring-olive sm:text-sm border p-2">
                                </div>
                                <div>
                                    <label for="editEmail" class="block text-sm font-medium text-[#3A2E24]">Email Address</label>
                                    <input type="email" id="editEmail" value="" autocomplete="off" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-olive focus:ring-olive sm:text-sm border p-2">
                                </div>
                                <div>
                                    <label for="editPassword" class="block text-sm font-medium text-[#3A2E24]">New Password</label>
                                    <input type="password" id="editPassword" autocomplete="new-password" placeholder="Leave blank to keep current" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-olive focus:ring-olive sm:text-sm border p-2">
                                </div>
                                <button onclick="handleSaveProfile()" class="w-full bg-[#D4AF37] text-[#121212] py-2 rounded-lg font-bold hover:bg-[#C9A24D] transition">Save Changes</button>
                            </div>
                        </div>
                    </div>

                    <!-- Delete Payment Modal -->
                    <div id="deletePaymentModal" class="fixed top-0 left-0 w-full h-full bg-gray-900/50 backdrop-blur-sm hidden z-50 flex items-center justify-center transition-opacity duration-300 opacity-0">
                        <div class="bg-white rounded-2xl p-6 md:p-8 w-[90%] md:max-w-sm mx-auto text-center transform transition-all duration-300 scale-95 opacity-0 shadow-2xl">
                            <div class="bg-red-100 w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-4 text-red-600">
                                <span class="material-symbols-outlined">warning</span>
                            </div>
                            <h4 class="text-lg font-bold text-gray-900 mb-2">Remove Payment Method?</h4>
                            <p class="text-sm text-gray-500 mb-6">Are you sure you want to remove this card? This action cannot be undone.</p>
                            <div class="flex gap-3 justify-center">
                                <button onclick="closeModal('deletePaymentModal')" class="px-4 py-2 bg-gray-200 rounded-lg text-sm font-bold text-gray-700 hover:bg-gray-300">Cancel</button>
                                <button onclick="handleDeletePayment()" class="px-4 py-2 bg-red-600 rounded-lg text-sm font-bold text-white hover:bg-red-700">Delete</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Toast Container -->
        <div id="toast-container" class="fixed bottom-5 right-5 z-[100] flex flex-col gap-2"></div>
    </main>

    <!-- Mobile Bottom Navigation -->
    <div class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 flex justify-around items-center z-40 lg:hidden pb-safe shadow-[0_-4px_20px_rgba(0,0,0,0.05)]">
        <button onclick="switchView('dashboard')" class="mobile-nav-btn flex-1 py-3 flex flex-col items-center text-[#D4AF37] transition-colors" data-target="dashboard">
            <span class="material-symbols-outlined text-[24px]">dashboard</span>
            <span class="text-[10px] font-bold mt-1">Home</span>
        </button>
        <button onclick="switchView('orders')" class="mobile-nav-btn flex-1 py-3 flex flex-col items-center text-gray-400 transition-colors" data-target="orders">
            <span class="material-symbols-outlined text-[24px]">inventory_2</span>
            <span class="text-[10px] font-bold mt-1">Orders</span>
        </button>
        <button onclick="switchView('payments')" class="mobile-nav-btn flex-1 py-3 flex flex-col items-center text-gray-400 transition-colors" data-target="payments">
            <span class="material-symbols-outlined text-[24px]">credit_card</span>
            <span class="text-[10px] font-bold mt-1">Wallet</span>
        </button>
        <button onclick="switchView('points')" class="mobile-nav-btn flex-1 py-3 flex flex-col items-center text-gray-400 transition-colors" data-target="points">
            <span class="material-symbols-outlined text-[24px]">history</span>
            <span class="text-[10px] font-bold mt-1">Points</span>
        </button>
        <button onclick="handleLogout()" class="flex-1 py-3 flex flex-col items-center text-gray-400 hover:text-red-500 transition-colors">
            <span class="material-symbols-outlined text-[24px]">logout</span>
            <span class="text-[10px] font-bold mt-1">Exit</span>
        </button>
    </div>

    <script>

        function goBack() {
            if (window.history.length > 1) {
                window.history.back();
            } else {
                window.location.href = 'index.php';
            }
        }

        function switchView(viewId) {
            const views = ['dashboard', 'orders', 'payments', 'points'];
            
            views.forEach(v => {
                const viewEl = document.getElementById('view-' + v);
                const navEl = document.getElementById('nav-' + v);
                const mobileBtn = document.querySelector(`.mobile-nav-btn[data-target="${v}"]`);
                
                if (v === viewId) {
                    viewEl.classList.remove('hidden');
                    viewEl.classList.add('animate-slide-up');
                    if (navEl) {
                        navEl.classList.add('sidebar-item-active');
                        navEl.classList.remove('hover:bg-white', 'hover:shadow-md');
                    }
                    if (mobileBtn) {
                        mobileBtn.classList.add('text-[#D4AF37]');
                        mobileBtn.classList.remove('text-gray-400');
                    }
                } else {
                    viewEl.classList.add('hidden');
                    if (navEl) {
                        navEl.classList.remove('sidebar-item-active');
                        navEl.classList.add('hover:bg-white', 'hover:shadow-md');
                    }
                    if (mobileBtn) {
                        mobileBtn.classList.remove('text-[#D4AF37]');
                        mobileBtn.classList.add('text-gray-400');
                    }
                }
            });
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        let modalTimeouts = {};
        let paymentToDelete = null;

        // Enhanced Modal Logic with Animations
        function openModal(modalId) {
            const modal = document.getElementById(modalId);
            const content = modal.querySelector('div'); // The inner container
            
            if (modalTimeouts[modalId]) {
                clearTimeout(modalTimeouts[modalId]);
                delete modalTimeouts[modalId];
            }
            
            modal.classList.remove('hidden');
            // Small delay to allow display:block to apply before transition
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                content.classList.remove('scale-95', 'opacity-0');
                content.classList.add('scale-100', 'opacity-100');
            }, 10);
        }

        function closeModal(modalId) {
            const modal = document.getElementById(modalId);
            const content = modal.querySelector('div');
            
            modal.classList.add('opacity-0');
            content.classList.remove('scale-100', 'opacity-100');
            content.classList.add('scale-95', 'opacity-0');
            
            modalTimeouts[modalId] = setTimeout(() => {
                modal.classList.add('hidden');
            }, 300); // Match duration
        }

        // Toast Notification System
        function showToast(message, type = 'success') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            
            // Icon based on type
            const icon = type === 'success' ? 'check_circle' : 'error';
            const color = type === 'success' ? 'bg-green-600' : 'bg-red-600';
            
            toast.className = `flex items-center gap-3 ${color} text-white px-6 py-4 rounded-xl shadow-2xl transform transition-all duration-500 translate-y-10 opacity-0`;
            toast.innerHTML = `
                <span class="material-symbols-outlined">${icon}</span>
                <p class="font-medium text-sm">${message}</p>
            `;
            
            container.appendChild(toast);
            
            // Animate in
            requestAnimationFrame(() => {
                toast.classList.remove('translate-y-10', 'opacity-0');
            });
            
            // Remove after 3s
            setTimeout(() => {
                toast.classList.add('translate-y-10', 'opacity-0');
                setTimeout(() => toast.remove(), 500);
            }, 3000);
        }

        // Helper Functions
        function formatPrice(amount) {
            // Simple formatter for profile view
            return new Intl.NumberFormat('fr-FR', { style: 'currency', currency: 'XAF' }).format(amount);
        }

        function handleApiError(error) {
            console.error("Api Error:", error);
            let message = "An unexpected error occurred.";
            if (error instanceof TypeError && error.message.includes('Failed to fetch')) {
                message = "Network error. Please check your connection.";
            } else if (error.message) {
                message = error.message;
            }
            showToast(message, 'error');
        }

        // --- Backend Integration ---

        document.addEventListener('DOMContentLoaded', () => {
            checkAuthAndLoad();
        });

        async function checkAuthAndLoad() {
            try {
                // Check session via auth API
                const authRes = await fetch('api_auth.php?action=check_session');
                const authData = await authRes.json();
                
                if (!authData.isLoggedIn) {
                    window.location.href = 'login.php';
                    return;
                }

                loadProfileData();
                loadOrders();
                loadSavedPayments();
                loadPointsHistory();
            } catch (e) {
                handleApiError(e);
            }
        }

        async function loadProfileData() {
            const res = await fetch('api_profile.php?action=details');
            const user = await res.json();
            
            // Update UI
            document.getElementById('profile-name').textContent = user.name;
            document.getElementById('profile-email').textContent = user.email;
            document.getElementById('profile-joined').textContent = 'Member since ' + new Date(user.created_at).getFullYear();
            document.getElementById('profile-image').src = user.profile_image || 'images/default-avatar.png';
            
            document.getElementById('stat-orders').textContent = user.orders_count;
            document.getElementById('stat-payments').textContent = formatPrice(user.total_spent);
            
            document.getElementById('sidebar-points').textContent = user.points;
            document.getElementById('points-display').textContent = user.points;
            document.getElementById('modal-points-display').textContent = user.points;

            // Update Loyalty Tier
            document.getElementById('tier-name').textContent = user.tier_name + ' Member';
            document.getElementById('tier-progress-bar').style.width = user.tier_progress + '%';
            if (user.next_tier_name) {
                document.getElementById('tier-next-info').textContent = `${user.points_needed} pts to ${user.next_tier_name}`;
            } else {
                document.getElementById('tier-next-info').textContent = 'Max Tier Reached';
            }
            
            // Pre-fill edit modal
            document.getElementById('editName').value = user.name;
            document.getElementById('editEmail').value = user.email;
            document.getElementById('preview-image').src = user.profile_image || 'images/default-avatar.png';
        }

        async function loadOrders() {
            const res = await fetch('api_profile.php?action=orders');
            const orders = await res.json();
            
            document.getElementById('dashboard-active-orders').textContent = orders.length;
            
            const tbody = document.getElementById('orders-table-body');
            if (orders.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" class="p-4 text-center text-gray-400">No orders found</td></tr>';
                return;
            }
            
            tbody.innerHTML = orders.map(order => `
                <tr class="border-b border-gray-50 hover:bg-gray-50 transition">
                    <td class="p-4 font-bold text-gray-800">#${order.id}</td>
                    <td class="p-4">${new Date(order.created_at).toLocaleDateString()}</td>
                    <td class="p-4"><span class="px-2 py-1 rounded-full text-xs font-bold ${order.status === 'Delivered' ? 'bg-green-100 text-green-600' : 'bg-yellow-100 text-yellow-600'}">${order.status}</span></td>
                    <td class="p-4 font-bold text-olive">${formatPrice(order.total_amount)}</td>
                    <td class="p-4 text-right">
                        <button class="text-xs font-bold text-gray-500 hover:text-olive">View</button>
                    </td>
                </tr>
            `).join('');
        }

        async function loadPointsHistory() {
            const res = await fetch('api_profile.php?action=points_history');
            const history = await res.json();
            
            const tbody = document.getElementById('points-table-body');
            if (history.length === 0) {
                tbody.innerHTML = '<tr><td colspan="3" class="p-4 text-center text-gray-400">No points history found</td></tr>';
                return;
            }
            
            tbody.innerHTML = history.map(item => `
                <tr class="border-b border-gray-50 hover:bg-gray-50 transition">
                    <td class="p-4">${new Date(item.date).toLocaleDateString()}</td>
                    <td class="p-4 font-medium text-gray-800">${item.description}</td>
                    <td class="p-4 text-right font-bold ${item.type === 'earned' ? 'text-green-600' : 'text-red-500'}">${item.type === 'earned' ? '+' : '-'}${item.points}</td>
                </tr>
            `).join('');
        }

        function loadSavedPayments() {
            const payments = JSON.parse(localStorage.getItem('homfit_payments')) || [];
            const list = document.getElementById('payment-list');
            if (payments.length > 0) list.innerHTML = '';
            
            payments.forEach(p => {
                const newCard = document.createElement('div');
                const icon = p.type === 'momo' ? 'smartphone' : 'credit_card';
                const subtext = p.type === 'momo' ? `${p.provider} • ${p.number}` : `${p.number} • Saved`;
                
                newCard.className = 'border border-gray-200 p-5 rounded-xl flex justify-between items-center hover:shadow-md transition group animate-slide-up';
                newCard.innerHTML = `
                    <div class="flex items-center gap-4">
                        <div class="bg-gray-100 p-3 rounded-lg text-gray-600"><span class="material-symbols-outlined">${icon}</span></div>
                        <div>
                            <p class="font-bold text-gray-800">${p.name}</p>
                            <p class="text-xs text-gray-500">${subtext}</p>
                        </div>
                    </div>
                    <button onclick="confirmDelete(this, '${p.id}')" class="text-gray-400 hover:text-red-500 transition"><span class="material-symbols-outlined">delete</span></button>
                `;
                list.appendChild(newCard);
            });
        }

        function setPaymentType(type) {
            document.getElementById('paymentType').value = type;
            
            // Update UI tabs
            const cardBtn = document.getElementById('type-card');
            const momoBtn = document.getElementById('type-momo');
            
            if (type === 'card') {
                cardBtn.className = 'flex-1 py-2 text-xs font-bold rounded-md bg-white shadow-sm text-[#3A2E24] transition-all';
                momoBtn.className = 'flex-1 py-2 text-xs font-bold rounded-md text-gray-500 hover:bg-white/50 transition-all';
                document.getElementById('card-inputs').classList.remove('hidden');
                document.getElementById('momo-inputs').classList.add('hidden');
            } else {
                momoBtn.className = 'flex-1 py-2 text-xs font-bold rounded-md bg-white shadow-sm text-[#3A2E24] transition-all';
                cardBtn.className = 'flex-1 py-2 text-xs font-bold rounded-md text-gray-500 hover:bg-white/50 transition-all';
                document.getElementById('card-inputs').classList.add('hidden');
                document.getElementById('momo-inputs').classList.remove('hidden');
            }
        }

        // Mock Actions
        function handleSavePayment() {
            const type = document.getElementById('paymentType').value;
            const name = document.getElementById('paymentName').value;
            let number = '';
            let provider = '';

            if (type === 'card') {
                number = document.getElementById('cardNumber').value;
                if (!/^\d{16}$/.test(number)) {
                    showToast('Card number must be 16 digits', 'error');
                    return;
                }
                // Mask for storage
                number = number.slice(-4).padStart(number.length, '*');
            } else {
                number = document.getElementById('momoNumber').value;
                provider = document.getElementById('momoProvider').value;
                if (!number) {
                    showToast('Phone number is required', 'error');
                    return;
                }
            }
            
            if(!name) {
                showToast('Please fill in all fields', 'error');
                return;
            }
            
            closeModal('paymentModal');
            setTimeout(() => showToast('Payment method saved successfully!'), 300);

            // Save to LocalStorage
            const payments = JSON.parse(localStorage.getItem('homfit_payments')) || [];
            const newPayment = { 
                id: Date.now().toString(), 
                type: type,
                name: name, 
                number: number,
                provider: provider
            };
            payments.push(newPayment);
            localStorage.setItem('homfit_payments', JSON.stringify(payments));

            // Reload list
            loadSavedPayments();
            
            // Clear inputs
            document.getElementById('paymentName').value = '';
            document.getElementById('cardNumber').value = '';
            document.getElementById('momoNumber').value = '';
        }

        async function handleRedeem() {
            const pointsInput = document.getElementById('redeemPointsInput');
            const pointsToRedeem = parseInt(pointsInput.value);
            
            if (!pointsToRedeem || pointsToRedeem <= 0) {
                showToast('Please enter valid points', 'error');
                return;
            }

            const formData = new FormData();
            formData.append('points', pointsToRedeem);

            const res = await fetch('api_profile.php?action=redeem_points', { method: 'POST', body: formData });
            const data = await res.json();

            if (data.success) {
                loadProfileData(); // Reload points
                closeModal('redeemModal');
                setTimeout(() => showToast(`${pointsToRedeem} points redeemed successfully!`), 300);
                pointsInput.value = '';
            } else {
                throw new Error(data.message || 'Redemption failed');
            }
        }

        let paymentIdToDelete = null;
        function confirmDelete(btn, id) {
            paymentToDelete = btn.closest('.group');
            paymentIdToDelete = id;
            openModal('deletePaymentModal');
        }

        function handleDeletePayment() {
            closeModal('deletePaymentModal');
            
            if (paymentToDelete) {
                // Animate out before removing
                paymentToDelete.style.transition = 'all 0.3s ease';
                paymentToDelete.style.opacity = '0';
                paymentToDelete.style.transform = 'scale(0.95)';
                
                setTimeout(() => {
                    paymentToDelete.remove();
                    paymentToDelete = null;
                    
                    // Remove from LocalStorage
                    let payments = JSON.parse(localStorage.getItem('homfit_payments')) || [];
                    payments = payments.filter(p => p.id !== paymentIdToDelete);
                    localStorage.setItem('homfit_payments', JSON.stringify(payments));
                    
                    showToast('Payment method removed');
                }, 300);
            }
        }

        function handleDownloadInvoice() {
            closeModal('invoiceModal');
            setTimeout(() => showToast('Downloading Invoice...'), 300);
        }

        function previewProfileImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('preview-image').src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        async function handleSaveProfile() {
            const name = document.getElementById('editName').value;
            const email = document.getElementById('editEmail').value;
            const password = document.getElementById('editPassword').value;
            const avatarInput = document.getElementById('editAvatar');
            
            if (!name || !email) {
                showToast('Name and Email cannot be empty', 'error');
                return;
            }
            
            const formData = new FormData();
            formData.append('name', name);
            formData.append('email', email);
            if (password) formData.append('password', password);
            if (avatarInput.files[0]) formData.append('avatar', avatarInput.files[0]);

            await fetch('api_profile.php?action=update_profile', { method: 'POST', body: formData });
            
            loadProfileData(); // Reload to show changes
            closeModal('editProfileModal');
            setTimeout(() => showToast('Profile updated successfully!'), 300);
        }

        async function handleLogout() {
            try {
                const res = await fetch('api_auth.php?action=logout', { method: 'POST' });
                const data = await res.json();
                if (data.success) {
                    showToast('Logged out successfully. Redirecting...', 'success');
                    setTimeout(() => {
                        window.location.href = 'index.php';
                    }, 1500);
                } else {
                    throw new Error('Logout failed. Please try again.');
                }
            } catch (error) {
                handleApiError(error);
            }
        }
    </script>
</body>
</html>