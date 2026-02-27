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

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HomFit - AR Furniture Experience</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script type="module" src="https://ajax.googleapis.com/ajax/libs/model-viewer/3.4.0/model-viewer.min.js"></script>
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
        :root {
            --brand-gold: #D4AF37;
            --brand-gold-light: #C9A24D;
            --brand-bg-cream: #F7F7F5;
            --brand-dark: #1A1A1A;
            --brand-green: #6E7F6A;
        }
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
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #fff; 
            color: #1a1a1a; 
            overflow-x: hidden;
        }
        .serif { font-family: 'Playfair Display', serif; }
        .bg-gold { background-color: var(--brand-gold); }
        .bg-gold-light { background-color: var(--brand-gold-light); }
        .text-gold { color: var(--brand-gold); }
        .bg-dark-section { background-color: var(--brand-dark); }
        .bg-cream { background-color: var(--brand-bg-cream); }
        .bg-green { background-color: var(--brand-green); }
        
        /* Custom animations */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes shake {
            10%, 90% { transform: translate3d(-1px, 0, 0); }
            20%, 80% { transform: translate3d(2px, 0, 0); }
            30%, 50%, 70% { transform: translate3d(-4px, 0, 0); }
            40%, 60% { transform: translate3d(4px, 0, 0); }
        }

        .shake-animation {
            animation: shake 0.82s cubic-bezier(.36,.07,.19,.97) both;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes scaleUp {
            from { transform: scale(0.9); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }
        
        @keyframes slideInRight {
            from { transform: translateX(20px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        @keyframes countUp {
            from { transform: translateY(10px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        
        /* Scroll animation classes */
        .scroll-animate {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s ease, transform 0.8s ease;
        }
        
        .scroll-animate.animated {
            opacity: 1;
            transform: translateY(0);
        }
        
        .delay-100 { transition-delay: 0.1s; }
        .delay-200 { transition-delay: 0.2s; }
        .delay-300 { transition-delay: 0.3s; }
        .delay-400 { transition-delay: 0.4s; }
        .delay-500 { transition-delay: 0.5s; }
        
        .fade-in-up {
            animation: fadeInUp 0.8s ease-out forwards;
        }
        
        .fade-in {
            animation: fadeIn 1s ease-out forwards;
        }
        
        .scale-up {
            animation: scaleUp 0.6s ease-out forwards;
        }
        
        .slide-in-right {
            animation: slideInRight 0.6s ease-out forwards;
        }
        
        .pulse-animation {
            animation: pulse 2s infinite;
        }
        
        .count-animate {
            animation: countUp 1s ease-out forwards;
        }
        
        /* Hero overlay */
        .hero-overlay {
            background: linear-gradient(90deg, rgba(0,0,0,0.85) 0%, rgba(0,0,0,0.7) 50%, rgba(0,0,0,0.4) 100%);
        }
        
        @media (max-width: 768px) {
            .hero-overlay {
                background: linear-gradient(90deg, rgba(0,0,0,0.9) 0%, rgba(0,0,0,0.75) 100%);
            }
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        ::-webkit-scrollbar-thumb {
            background: var(--brand-gold);
            border-radius: 4px;
        }
        
        /* Improved mobile touch targets */
        button, a {
            touch-action: manipulation;
        }
        
        /* Responsive typography */
        @media (max-width: 768px) {
            .responsive-heading {
                font-size: 2.5rem;
            }
            .responsive-subheading {
                font-size: 1.75rem;
            }
        }
        
        /* Card hover effects */
        .product-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }
        
        /* Mobile menu - UPDATED: Added background color */
        .mobile-menu {
            transform: translateX(100%);
            transition: transform 0.3s ease;
            background-color: white;
        }
        .mobile-menu.active {
            transform: translateX(0);
        }
        
        /* AR view button pulse animation */
        .ar-pulse {
            animation: pulse 2s infinite;
        }
        
        /* Dropdown menu */
        .dropdown-menu {
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: opacity 0.3s ease, transform 0.3s ease, visibility 0.3s;
        }
        
        .dropdown:hover .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        
        /* Stagger animations */
        .stagger-animation > * {
            opacity: 0;
            transform: translateY(20px);
        }
        
        .stagger-animation.animate > * {
            animation: fadeInUp 0.6s ease-out forwards;
        }
        
        .stagger-animation.animate > *:nth-child(1) { animation-delay: 0.1s; }
        .stagger-animation.animate > *:nth-child(2) { animation-delay: 0.2s; }
        .stagger-animation.animate > *:nth-child(3) { animation-delay: 0.3s; }
        .stagger-animation.animate > *:nth-child(4) { animation-delay: 0.4s; }
        .stagger-animation.animate > *:nth-child(5) { animation-delay: 0.5s; }
        
        /* Floating animation */
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        
        .float-animation {
            animation: float 5s ease-in-out infinite;
        }
        
        /* Success notification */
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            background-color: #10b981;
            color: white;
            padding: 15px 20px;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            z-index: 1000;
            transform: translateX(100%);
            opacity: 0;
            transition: transform 0.3s ease, opacity 0.3s ease;
        }
        
        .notification.show {
            transform: translateX(0);
            opacity: 1;
        }
        
        /* Active link */
        .active-link {
            color: var(--brand-gold);
            position: relative;
        }
        
        .active-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 100%;
            height: 2px;
            background-color: var(--brand-gold);
        }
        
        /* Modal styles */
        .modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1001;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }
        
        .modal.active {
            opacity: 1;
            visibility: visible;
        }
        
        .modal-content {
            background-color: white;
            border-radius: 12px;
            max-width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            transform: scale(0.9);
            transition: transform 0.3s ease;
        }
        
        .modal.active .modal-content {
            transform: scale(1);
        }
        
        /* Cart and wishlist counters */
        .cart-count, .wishlist-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: var(--brand-gold);
            color: white;
            font-size: 10px;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .wishlist-count {
            background-color: #DC2626;
        }
        
        /* Cart item styles */
        .cart-item {
            transition: background-color 0.2s ease;
        }
        
        .cart-item:hover {
            background-color: #f9f9f9;
        }
        
        /* Search results */
        .search-result-item {
            transition: background-color 0.2s ease;
        }
        
        .search-result-item:hover {
            background-color: #f8f8f8;
        }
        
        /* Wishlist active state */
        .wishlist-active {
            color: #ef4444;
            font-variation-settings: 'FILL' 1;
        }
        
        /* Testimonial styles */
        .testimonial-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .testimonial-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }
        
        /* Star rating */
        .star-rating {
            color: #fbbf24;
        }
        
        /* Logo styling */
        .logo-container {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .logo-container img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        
        /* Hero overlay container */
        .hero-overlay-container {
            position: absolute;
            inset: 0;
            z-index: 1;
        }
        
        /* Mobile header actions */
        .mobile-header-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        /* Count animation for stats */
        .stat-number {
            display: inline-block;
        }
        
        /* NEW: Product link animation */
        .product-link {
            position: relative;
            overflow: hidden;
        }
        
        .product-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background-color: var(--brand-gold);
            transition: width 0.3s ease;
        }
        
        .product-link:hover::after {
            width: 100%;
        }
        
        /* NEW: Enhanced scroll animations */
        .fade-in-left {
            animation: fadeInLeft 0.8s ease-out forwards;
        }
        
        @keyframes fadeInLeft {
            from { opacity: 0; transform: translateX(-30px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        .fade-in-right {
            animation: fadeInRight 0.8s ease-out forwards;
        }
        
        @keyframes fadeInRight {
            from { opacity: 0; transform: translateX(30px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        .zoom-in {
            animation: zoomIn 0.8s ease-out forwards;
        }
        
        @keyframes zoomIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }
        
        /* NEW: Animation on scroll triggers */
        .aos-init {
            opacity: 0;
        }
        
        .aos-animate {
            opacity: 1;
        }
        
        /* NEW: Parallax effect */
        .parallax-section {
            position: relative;
            overflow: hidden;
        }
        
        .parallax-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 110%;
            background-size: cover;
            background-position: center;
            will-change: transform;
        }
    </style>
</head>
<body class="antialiased">
    
    <!-- Success Notification -->
    <div id="notification" class="notification">
        <div class="flex items-center gap-3">
            <span class="material-symbols-outlined text-[20px]">check_circle</span>
            <span id="notification-text">Item added to cart!</span>
        </div>
    </div>

    <!-- Cart Modal -->
    <div id="cartModal" class="modal">
        <div class="modal-content w-full md:w-1/2 lg:w-1/3">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold">Your Shopping Cart</h3>
                    <button id="closeCartModal">
                        <span class="material-symbols-outlined text-2xl">close</span>
                    </button>
                </div>
                
                <div id="cartItems" class="mb-6 max-h-96 overflow-y-auto">
                    <!-- Cart items will be dynamically added here -->
                    <div class="text-center py-10 text-gray-500">
                        <span class="material-symbols-outlined text-[48px] mx-auto mb-4 text-gray-300">shopping_cart</span>
                        <p>Your cart is empty</p>
                    </div>
                </div>
                
                <div class="border-t border-gray-200 pt-4 mb-6">
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-600">Subtotal</span>
                        <span id="cartSubtotal" class="font-bold">0 CFA</span>
                    </div>
                    <div class="flex justify-between text-lg font-bold">
                        <span>Total</span>
                        <span id="cartTotal">0 CFA</span>
                    </div>
                </div>
                
                <div class="flex flex-col gap-3">
                    <button id="checkoutButton" class="w-full bg-[#D4AF37] hover:bg-[#C9A24D] text-[#121212] py-3 rounded-lg font-bold transition-colors">
                        Proceed to Checkout
                    </button>
                    <button id="continueShopping" class="w-full border border-gray-300 text-gray-700 py-3 rounded-lg font-bold hover:bg-gray-50 transition-colors">
                        Continue Shopping
                    </button>
                    <button id="clearCartButton" class="w-full text-red-500 py-2 rounded-lg text-xs font-bold hover:bg-red-50 transition-colors mt-2">
                        Clear Cart
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Wishlist Modal -->
    <div id="wishlistModal" class="modal">
        <div class="modal-content w-full md:w-1/2 lg:w-1/3">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold">Your Wishlist</h3>
                    <button id="closeWishlistModal">
                        <span class="material-symbols-outlined text-2xl">close</span>
                    </button>
                </div>
                
                <div id="wishlistItems" class="max-h-96 overflow-y-auto">
                    <!-- Wishlist items will be dynamically added here -->
                    <div class="text-center py-10 text-gray-500">
                        <span class="material-symbols-outlined text-[48px] mx-auto mb-4 text-gray-300">favorite</span>
                        <p>Your wishlist is empty</p>
                        <p class="text-sm mt-2">Save items you love for later</p>
                    </div>
                </div>
                
                <div class="mt-6">
                    <button id="browseWishlist" class="w-full border border-[#D4AF37] text-[#D4AF37] py-3 rounded-lg font-bold hover:bg-[#D4AF37] hover:text-[#121212] transition-colors">
                        Browse Products
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- AR Modal -->
    <div id="arModal" class="modal">
        <div class="modal-content w-full max-w-2xl p-0 overflow-hidden">
            <div class="relative">
                <div class="flex justify-between items-center p-4 absolute top-0 left-0 right-0 z-10 bg-gradient-to-b from-black/30 to-transparent">
                    <h3 id="ar-modal-title" class="text-lg font-bold text-white">View in Your Space</h3>
                    <div class="flex gap-2">
                        <button id="downloadArModel" class="bg-white/20 text-white rounded-full p-1 hover:bg-white/30 hidden" title="Download 3D Model">
                            <span class="material-symbols-outlined text-xl">download</span>
                        </button>
                        <button id="closeArModal" class="bg-white/20 text-white rounded-full p-1 hover:bg-white/30">
                            <span class="material-symbols-outlined text-xl">close</span>
                        </button>
                    </div>
                </div>
                <div id="ar-viewer-container" class="bg-gray-200 h-96 flex items-center justify-center">
                    <!-- model-viewer will be injected here -->
                    <div class="text-gray-500">Loading 3D Model...</div>
                </div>
                <div id="ar-controls" class="p-4 border-t hidden">
                    <div class="flex items-center gap-4 mb-2">
                        <label for="scale-slider" class="text-sm font-medium whitespace-nowrap">Scale:</label>
                        <input type="range" id="scale-slider" min="0.1" max="2" step="0.05" value="1" class="w-full">
                        <span id="scale-value" class="text-sm font-bold w-12 text-center">1.0x</span>
                    </div>
                    <div class="text-center text-sm text-gray-600">
                        Approx. Dimensions: <span id="model-dimensions" class="font-bold">...</span>
                    </div>
                </div>
                 <button id="ar-button" class="absolute bottom-4 right-4 bg-blue-600 text-white px-4 py-2 rounded-full font-bold flex items-center gap-2 hover:bg-blue-700 transition-colors hidden">
                    <span class="material-symbols-outlined text-lg">view_in_ar</span>
                    <span>View in your space</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="sticky top-0 z-50 flex justify-between items-center px-4 md:px-16 py-4 border-b border-gray-100 bg-white/95 backdrop-blur-sm">
        <div class="flex items-center gap-2">
            <a href="index.php" class="flex items-center gap-2">
                <!-- Logo -->
                <div class="logo-container">
                    <img src="images/logo.png" alt="HomFit Logo" class="w-full h-full">
                </div>
                <span class="font-bold tracking-tight text-lg md:text-base">HomFit</span>
            </a>
        </div>
        
        <!-- Desktop Navigation -->
        <div class="hidden md:flex gap-8 text-sm font-medium items-center">
            <a href="index.php" class="hover:text-gold transition-colors <?php echo $current_page == 'index.php' ? 'active-link' : ''; ?>">Home</a>
            <a href="shop.php" class="hover:text-gold transition-colors <?php echo ($current_page == 'shop.php' || $current_page == 'product.php') ? 'active-link' : ''; ?>">Shop</a>
            
            <a href="collection.php" class="hover:text-gold transition-colors <?php echo ($current_page == 'collection.php' || $current_page == 'category.php') ? 'active-link' : ''; ?>">Categories</a>
            
            <a href="about.php" class="hover:text-gold transition-colors <?php echo $current_page == 'about.php' ? 'active-link' : ''; ?>">About</a>
            <a href="contact.php" class="hover:text-gold transition-colors <?php echo $current_page == 'contact.php' ? 'active-link' : ''; ?>">Contact</a>
            <a href="faq.php" class="hover:text-gold transition-colors <?php echo $current_page == 'faq.php' ? 'active-link' : ''; ?>">FAQ</a>
        </div>
        
        <!-- Desktop Icons -->
        <div class="hidden md:flex items-center gap-5">
            <button id="searchButton" class="hover:text-gold transition-colors">
                <span class="material-symbols-outlined text-[20px]">search</span>
            </button>
            <button id="cartButton" class="relative hover:text-gold transition-colors">
                <span class="material-symbols-outlined text-[20px]">shopping_bag</span>
                <span id="cart-count" class="cart-count">0</span>
            </button>
            <button id="wishlistButton" class="relative hover:text-gold transition-colors">
                <span class="material-symbols-outlined text-[20px]">favorite</span>
                <span id="wishlist-count" class="wishlist-count">0</span>
            </button>
            <a href="login.php" id="authLink" class="flex items-center gap-2 border border-gray-300 px-4 py-2 rounded-full text-sm font-semibold hover:bg-gray-50 transition-colors">
                <div id="authIcon" class="flex items-center justify-center w-6 h-6 overflow-hidden rounded-full"><span class="material-symbols-outlined text-base">person</span></div> <span id="authButtonText">Login</span>
            </a>
        </div>
        
        <!-- Mobile Header Actions -->
        <div class="md:hidden flex items-center gap-3">
            <button id="mobileSearchButton">
                <span class="material-symbols-outlined text-[20px] cursor-pointer">search</span>
            </button>
            <button id="mobileCartButton" class="relative">
                <span class="material-symbols-outlined text-[20px] cursor-pointer">shopping_bag</span>
                <span id="mobile-cart-count" class="cart-count">0</span>
            </button>
            <button id="mobileWishlistButton" class="relative">
                <span class="material-symbols-outlined text-[20px] cursor-pointer">favorite</span>
                <span id="mobile-wishlist-count" class="wishlist-count">0</span>
            </button>
            <button id="mobileMenuButton" class="flex items-center ml-1">
                <span class="material-symbols-outlined text-2xl">menu</span>
            </button>
        </div>
    </nav>

    <!-- Mobile Menu Overlay - UPDATED: Now has cream background -->
    <div id="mobileMenu" class="mobile-menu fixed inset-0 z-[60] flex flex-col p-6 md:hidden bg-white">
        <div class="flex justify-between items-center mb-8">
            <div class="flex items-center gap-2">
                <a href="index.php" class="flex items-center gap-2">
                    <div class="logo-container">
                        <img src="images/logo.png" alt="HomFit Logo" class="w-full h-full">
                    </div>
                    <span class="font-bold tracking-tight text-lg">HomFit</span>
                </a>
            </div>
            <button id="closeMobileMenu">
                <span class="material-symbols-outlined text-2xl">close</span>
            </button>
        </div>
        
        <div class="flex flex-col gap-6 text-lg font-medium mb-8">
            <a href="index.php" class="py-2 border-b border-gray-100 <?php echo $current_page == 'index.php' ? 'active-link' : ''; ?>">Home</a>
            <a href="shop.php" class="py-2 border-b border-gray-100 <?php echo ($current_page == 'shop.php' || $current_page == 'product.php') ? 'active-link' : ''; ?>">Shop</a>
            
            <a href="collection.php" class="py-2 border-b border-gray-100 <?php echo ($current_page == 'collection.php' || $current_page == 'category.php') ? 'active-link' : ''; ?>">Categories</a>
            
            <a href="about.php" class="py-2 border-b border-gray-100 <?php echo $current_page == 'about.php' ? 'active-link' : ''; ?>">About</a>
            <a href="contact.php" class="py-2 border-b border-gray-100 <?php echo $current_page == 'contact.php' ? 'active-link' : ''; ?>">Contact</a>
            <a href="faq.php" class="py-2 border-b border-gray-100 <?php echo $current_page == 'faq.php' ? 'active-link' : ''; ?>">FAQ</a>
        </div>
        
        <!-- Auth Button in Mobile Menu -->
        <div class="py-4 border-t border-gray-100">
            <a href="login.php" id="mobileAuthButton" class="flex items-center justify-center gap-2 border border-gray-300 px-4 py-3 rounded-full text-sm font-semibold w-full">
                <div id="mobileAuthIcon" class="flex items-center justify-center w-6 h-6 overflow-hidden rounded-full"><span class="material-symbols-outlined text-base">person</span></div> <span id="mobileAuthButtonText">Login</span>
            </a>
        </div>
        <div class="mt-auto pt-8 border-t border-gray-100">
            <p class="text-sm text-[#8C8C8C] mb-3 text-center">Experience furniture in AR</p>
            <button id="mobileArButton" class="w-full bg-[#D4AF37] text-[#121212] py-3 rounded-full font-bold hover:bg-[#C9A24D] transition-colors">
                Start AR Experience
            </button>
        </div>
    </div>

    <!-- Search Overlay -->
    <div id="searchOverlay" class="fixed inset-0 bg-white z-50 hidden flex-col">
        <div class="p-4 border-b border-gray-200">
            <div class="flex items-center">
                <button id="closeSearchOverlay" class="mr-4">
                    <span class="material-symbols-outlined text-2xl">arrow_back</span>
                </button>
                <div class="relative flex-1">
                    <input type="text" id="searchInput" class="w-full p-3 text-lg border-0 focus:outline-none" placeholder="Search for furniture, categories, or brands..." autofocus autocomplete="off">
                    <button id="searchSubmit" class="absolute right-3 top-1/2 -translate-y-1/2 bg-[#D4AF37] text-[#121212] p-2 rounded-lg">
                        <span class="material-symbols-outlined text-[20px]">search</span>
                    </button>
                </div>
            </div>
        </div>
        
        <div class="flex-1 overflow-y-auto p-4">
            <div id="searchResults" class="space-y-4">
                <!-- Search results will appear here -->
                <div class="text-center py-10 text-gray-500">
                    <span class="material-symbols-outlined text-[48px] mx-auto mb-4 text-gray-300">search</span>
                    <p>Start typing to search for products</p>
                </div>
            </div>
            
            <div id="searchSuggestions" class="mt-8">
                <h4 class="font-bold text-gray-700 mb-4">Popular Searches</h4>
                <div class="flex flex-wrap gap-2">
                    <button class="search-suggestion bg-gray-100 hover:bg-[#D4AF37] hover:text-[#121212] px-4 py-2 rounded-full transition-colors">Sofas</button>
                    <button class="search-suggestion bg-gray-100 hover:bg-[#D4AF37] hover:text-[#121212] px-4 py-2 rounded-full transition-colors">Dining Tables</button>
                    <button class="search-suggestion bg-gray-100 hover:bg-[#D4AF37] hover:text-[#121212] px-4 py-2 rounded-full transition-colors">Office Chairs</button>
                    <button class="search-suggestion bg-gray-100 hover:bg-[#D4AF37] hover:text-[#121212] px-4 py-2 rounded-full transition-colors">Beds</button>
                    <button class="search-suggestion bg-gray-100 hover:bg-[#D4AF37] hover:text-[#121212] px-4 py-2 rounded-full transition-colors">Outdoor Furniture</button>
                    <button class="search-suggestion bg-gray-100 hover:bg-[#D4AF37] hover:text-[#121212] px-4 py-2 rounded-full transition-colors">Kitchen Cabinets</button>
                    <button class="search-suggestion bg-gray-100 hover:bg-[#D4AF37] hover:text-[#121212] px-4 py-2 rounded-full transition-colors">Coffee Tables</button>
                    <button class="search-suggestion bg-gray-100 hover:bg-[#D4AF37] hover:text-[#121212] px-4 py-2 rounded-full transition-colors">Bookshelves</button>
                </div>
            </div>
        </div>
    </div>
<script>
    // AR Modal Logic
    async function openARModal(productId) {
        const modal = document.getElementById('arModal');
        const container = document.getElementById('ar-viewer-container');
        const controls = document.getElementById('ar-controls');
        const title = document.getElementById('ar-modal-title');
        const arButton = document.getElementById('ar-button');
        const dimensionsDisplay = document.getElementById('model-dimensions');
        const downloadBtn = document.getElementById('downloadArModel');

        if (!modal || !container) return;

        modal.classList.add('active');
        container.innerHTML = '<div class="text-gray-500">Fetching 3D Model...</div>';
        controls.classList.add('hidden');
        arButton.classList.add('hidden');
        if (downloadBtn) downloadBtn.classList.add('hidden');
        dimensionsDisplay.textContent = '...';

        try {
            const res = await fetch(`products.php?id=${productId}`);
            const product = await res.json();

            if (!product.model_src) {
                container.innerHTML = '<div class="text-red-500">3D model not available for this product.</div>';
                return;
            }

            if (downloadBtn) {
                downloadBtn.classList.remove('hidden');
                downloadBtn.onclick = (e) => {
                    e.preventDefault();
                    const link = document.createElement('a');
                    link.href = product.model_src;
                    link.download = product.model_src.split('/').pop();
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                };
            }

            title.textContent = `3D View: ${product.name}`;
            container.innerHTML = `<model-viewer id="ar-viewer" src="${product.model_src}" alt="${product.name}" ar ar-modes="webxr scene-viewer quick-look" camera-controls environment-image="neutral" shadow-intensity="1" style="width: 100%; height: 100%;" exposure="1"></model-viewer>`;

            const modelViewer = document.getElementById('ar-viewer');
            
            modelViewer.addEventListener('load', () => {
                controls.classList.remove('hidden');
                arButton.classList.remove('hidden');

                const slider = document.getElementById('scale-slider');
                const scaleValue = document.getElementById('scale-value');
                
                const initialDims = modelViewer.getDimensions();
                const updateDimensions = () => {
                    const scale = parseFloat(slider.value);
                    const newWidth = Math.round(initialDims.x * scale * 100);
                    const newHeight = Math.round(initialDims.y * scale * 100);
                    const newDepth = Math.round(initialDims.z * scale * 100);
                    dimensionsDisplay.textContent = `${newWidth}cm (W) x ${newHeight}cm (H) x ${newDepth}cm (D)`;
                };

                updateDimensions();

                slider.addEventListener('input', () => {
                    const newScale = slider.value;
                    modelViewer.scale = `${newScale} ${newScale} ${newScale}`;
                    scaleValue.textContent = `${parseFloat(newScale).toFixed(1)}x`;
                    updateDimensions();
                });
            });

        } catch (error) {
            container.innerHTML = '<div class="text-red-500">Failed to load model.</div>';
            console.error("AR Modal Error:", error);
        }
    }

    document.getElementById('closeArModal')?.addEventListener('click', () => {
        const modal = document.getElementById('arModal');
        if (modal) modal.classList.remove('active');
        const container = document.getElementById('ar-viewer-container');
        if (container) container.innerHTML = ''; // Clear viewer
    });
</script>