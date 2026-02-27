<?php include 'header.php'; ?>

    <!-- Filter and Sort Bar -->
    <div class="bg-[#1A1A1A] text-[#F7F7F5] py-3 px-4 md:px-16 flex items-center justify-between">
        <div class="hidden md:block text-sm">
            <span id="productCount" class="font-bold">0</span> products found
        </div>
        
        <div class="flex items-center gap-4 md:gap-6 w-full md:w-auto">
            <button id="mobileFilterButton" class="md:hidden flex items-center gap-2">
                <span class="material-symbols-outlined text-base">filter_alt</span>
                <span class="text-sm">Filter</span>
            </button>
            
            <div class="relative ml-auto md:ml-0">
                <button id="sortButton" class="flex items-center gap-2 text-sm">
                    <span>Sort by:</span>
                    <span id="sortLabel" class="font-bold">Features</span>
                    <span class="material-symbols-outlined text-base">expand_more</span>
                </button>
                <div id="sortDropdown" class="absolute right-0 top-full mt-2 w-56 bg-white rounded-xl shadow-xl z-30 hidden border border-gray-100 overflow-hidden text-gray-700">
                    <div class="py-2">
                        <div class="sort-option px-4 py-2 text-sm font-medium hover:bg-gray-100 cursor-pointer" data-sort="default">Features</div>
                        <div class="sort-option px-4 py-2 text-sm font-medium hover:bg-gray-100 cursor-pointer" data-sort="price-low">Price: Low to High</div>
                        <div class="sort-option px-4 py-2 text-sm font-medium hover:bg-gray-100 cursor-pointer" data-sort="price-high">Price: High to Low</div>
                        <div class="sort-option px-4 py-2 text-sm font-medium hover:bg-gray-100 cursor-pointer" data-sort="name">Name A-Z</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Filter Overlay -->
    <div id="mobileFilterOverlay" class="fixed inset-0 bg-white z-40 hidden flex-col">
        <div class="p-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-bold">Filter Products</h3>
                <button id="closeMobileFilter">
                    <span class="material-symbols-outlined text-2xl">close</span>
                </button>
            </div>
        </div>
        <div class="flex-1 overflow-y-auto p-4">
            <div id="mobileFilterContent"></div>
        </div>
        <div class="p-4 border-t border-gray-200">
            <button id="applyMobileFilters" class="w-full bg-[#D4AF37] text-[#121212] py-3 rounded-lg font-bold">
                Apply Filters
            </button>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container mx-auto px-4 md:px-16 py-10 flex flex-col md:flex-row gap-8">
        <!-- Desktop Sidebar -->
        <aside class="hidden md:block md:w-1/4">
            <div class="filter-panel p-6 sticky top-24">
                <!-- Categories Filter -->
                <div class="mb-8">
                    <h3 class="font-bold text-[#D4AF37] text-sm uppercase mb-4 flex justify-between items-center">
                        Categories
                        <span class="material-symbols-outlined text-base">expand_more</span>
                    </h3>
                    <div class="space-y-3" id="category-filters-container">
                        <!-- Populated by JS -->
                    </div>
                </div>

                <!-- Price Range -->
                <div>
                    <h3 class="font-bold text-[#D4AF37] text-sm uppercase mb-4">Categories</h3>
                    <div class="px-2">
                        <input type="range" min="0" max="50000" value="50000" step="1000" class="w-full h-1 bg-gray-200 rounded-lg appearance-none cursor-pointer" id="priceRange">
                        <div class="flex justify-between text-sm font-bold text-gold mt-2">
                            <span id="priceRangeMin" class="text-[#D4AF37]">0</span>
                            <span id="priceRangeValue">...</span>
                        </div>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Products Grid -->
        <div id="shop-grid" class="md:w-3/4">
            <div id="productsGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Products will be dynamically generated here -->
            </div>
            <div id="paginationContainer" class="mt-16 flex items-center justify-center gap-3"></div>
        </div>
    </div>

<?php include 'footer.php'; ?>

<script>
    // Reuse logic from shop.php but tailored for single category view if needed
    // or just general category browsing
    let products = [];
    let allCategories = [];
    let selectedCategories = [];
    let activePromotion = null;
    let maxPrice = 50000;
    let currentSort = 'default';
    let currentPage = 1;
    const productsPerPage = 6;

    // DOM Elements
    const productsGrid = document.getElementById('productsGrid');
    const productCount = document.getElementById('productCount');
    const sortButton = document.getElementById('sortButton');
    const sortDropdown = document.getElementById('sortDropdown');
    const sortLabel = document.getElementById('sortLabel');
    const priceRange = document.getElementById('priceRange');
    const priceRangeValue = document.getElementById('priceRangeValue');

    function formatPrice(price) {
        return parseInt(price).toLocaleString() + ' FCFA';
    }

    document.addEventListener('DOMContentLoaded', () => {
        const urlParams = new URLSearchParams(window.location.search);
        const categoryParam = urlParams.get('cat');
        
        if (categoryParam) {
            selectedCategories = [categoryParam];
        }

        fetchData();
        setupEventListeners();
    });

    function fetchData() {
        productsGrid.innerHTML = '<div class="col-span-full text-center py-20"><div class="inline-block animate-spin rounded-full h-12 w-12 border-4 border-gold border-r-transparent"></div></div>';
        
        const productsPromise = fetch('api_products.php').then(res => res.json());
        const categoriesPromise = fetch('api_public.php?action=categories').then(res => res.json());
        const promotionsPromise = fetch('api_public.php?action=promotions').then(res => res.json());

        Promise.all([productsPromise, categoriesPromise, promotionsPromise])
            .then(([productsData, categoriesData, promotionData]) => {
                products = productsData;
                allCategories = categoriesData;
                activePromotion = promotionData;
                
                // Always augment products with the correct category_slug from the categories table to ensure consistency
                products.forEach(p => {
                    const category = allCategories.find(c => c.id == p.category_id);
                    if (category) {
                        p.category_slug = category.slug;
                    }
                });
                
                if (allCategories.length === 0) {
                    const container = document.getElementById('category-filters-container');
                    if(container) container.innerHTML = '<p class="text-sm text-gray-500 italic">No categories available</p>';
                } else {
                    // If no category selected via URL, select all
                    if (selectedCategories.length === 0) {
                        selectedCategories = allCategories.map(c => c.slug);
                    }
                    renderCategoryFilters();
                }
                
                if (products.length === 0) {
                    productsGrid.innerHTML = '<div class="col-span-full text-center py-20 text-gray-500"><span class="material-symbols-outlined text-4xl mb-2">inventory_2</span><p class="text-xl font-bold">No products available</p><p class="text-sm mt-2">We are stocking up! Please check back later.</p></div>';
                    productCount.textContent = 0;
                } else {
                    // Dynamically set max price based on products before rendering
                    if (products.length > 0) {
                        const maxProductPrice = Math.max(...products.map(p => p.price));
                        maxPrice = Math.ceil(maxProductPrice / 1000) * 1000;
                        if(priceRange) { priceRange.max = maxPrice; priceRange.value = maxPrice; }
                    }
                    renderProducts();
                }
                
                // Update price slider labels
                if(document.getElementById('priceRangeMin')) document.getElementById('priceRangeMin').textContent = formatPrice(0);
                if(document.getElementById('priceRangeValue')) document.getElementById('priceRangeValue').textContent = formatPrice(maxPrice);
            })
            .catch(error => {
                console.error("Error loading data:", error);
                productsGrid.innerHTML = '<div class="col-span-full text-center py-20 text-red-500">Failed to load products. Please try again later.</div>';
                if(typeof handleApiError === 'function') handleApiError(error);
            });
    }

    function renderCategoryFilters() {
        const container = document.getElementById('category-filters-container');
        if(!container) return;
        
        container.innerHTML = allCategories.map(cat => `
            <label class="flex items-center justify-between text-sm cursor-pointer">
                <div class="flex items-center gap-3">
                                    <input type="checkbox" ${selectedCategories.includes(cat.slug) ? 'checked' : ''} class="category-filter w-4 h-4 rounded border-[#D4AF37] accent-[#D4AF37]" data-category="${cat.slug}">
                    <span>${cat.name}</span>
                </div>
                <span class="text-xs text-gray-500">(${products.filter(p => p.category_slug === cat.slug).length})</span>
            </label>
        `).join('');
    }

    function renderProducts() {
        let filtered = products.filter(p => selectedCategories.includes(p.category_slug) && p.price <= maxPrice);
        
        // Sort
        if (currentSort === 'price-low') filtered.sort((a, b) => a.price - b.price);
        else if (currentSort === 'price-high') filtered.sort((a, b) => b.price - a.price);
        else if (currentSort === 'name') filtered.sort((a, b) => a.name.localeCompare(b.name));

        productCount.textContent = filtered.length;
        
        // Pagination logic (simplified for brevity)
        const startIndex = (currentPage - 1) * productsPerPage;
        const pageProducts = filtered.slice(startIndex, startIndex + productsPerPage);
        
        productsGrid.innerHTML = '';
        if (pageProducts.length === 0) {
            productsGrid.innerHTML = '<div class="col-span-full text-center py-10 text-gray-500">No products found.</div>';
            return;
        }

        pageProducts.forEach(product => {
            const isInWishlist = wishlistItems.some(item => item.id == product.id);
            
            const card = document.createElement('div');
            card.className = 'product-card bg-[#F7F7F5] p-4 rounded-xl border border-gray-200 fade-in-up';
            
            card.innerHTML = `
                <div class="flex justify-between mb-2">
                    ${product.discount > 0 ? `<span class="bg-red-500 text-white text-[10px] px-2 py-1 rounded-full">${product.discount}% OFF</span>` : '<span></span>'}
                    <button class="wishlist-toggle" data-product="${product.id}" data-name="${product.name}" data-price="${product.price}" data-image="${product.image}">
                        <span class="material-symbols-outlined text-base cursor-pointer ${isInWishlist ? 'wishlist-active' : 'text-gray-400'}" ${isInWishlist ? 'style="color: #ef4444;"' : ''}>favorite</span>
                    </button>
                </div>
                
                <div class="relative h-40 mb-4 overflow-hidden rounded-lg">
                    <a href="product.php?id=${product.id}" class="product-link">
                        <img src="${product.image}" class="w-full h-full object-cover hover:scale-110 transition-transform duration-500" alt="${product.name}">
                    </a>
                    ${product.ar_enabled 
                        ? `<div class="absolute top-1 left-1 bg-[#D4AF37] text-[#121212] text-[8px] px-2 py-1 rounded-full flex items-center gap-1"><span class="material-symbols-outlined text-xs">view_in_ar</span> AR Ready</div>`
                        : `<div class="absolute top-1 left-1 bg-gray-400 text-white text-[8px] px-2 py-1 rounded-full flex items-center gap-1"><span class="material-symbols-outlined text-xs">view_in_ar</span> AR not Available</div>`
                    }
                </div>
                
                <a href="product.php?id=${product.id}" class="product-link">
                    <h5 class="font-bold text-sm mb-1 hover:text-[#D4AF37] transition-colors line-clamp-1">${product.name}</h5>
                    <p class="text-xs text-[#8C8C8C] mb-4 leading-tight line-clamp-3">
                        ${product.description || 'Premium furniture for your home.'}
                    </p>
                </a>

                ${activePromotion && activePromotion.status === 'Active' ? `
                <div class="mb-3 text-xs bg-[#D4AF37]/10 text-[#8a7122] p-2 rounded border border-[#D4AF37]/20 text-center">
                    Use code <span class="font-bold">${activePromotion.code}</span> for ${activePromotion.discount_percent}% OFF
                </div>` : ''}
                
                <div class="flex justify-between items-center mb-3">
                    <div>
                        <span class="text-sm font-bold">${formatPrice(product.price)}</span>
                        ${product.original_price > product.price ? `<span class="text-xs text-gray-400 line-through ml-2">${formatPrice(product.original_price)}</span>` : ''}
                    </div>
                    <div class="flex gap-2">
                        <button class="view-ar ar-pulse bg-[#D4AF37]/20 text-[#D4AF37] p-2 rounded-full hover:bg-[#D4AF37]/30 transition-colors" data-product="${product.id}" title="View in AR">
                            <span class="material-symbols-outlined text-base">view_in_ar</span>
                        </button>
                        <button class="add-to-cart bg-[#D4AF37] text-[#121212] p-2 rounded-full hover:bg-[#C9A24D] transition-colors" data-product="${product.id}" data-name="${product.name}" data-price="${product.price}" data-image="${product.image}" title="Add to Cart">
                            <span class="material-symbols-outlined text-base">shopping_cart</span>
                        </button>
                    </div>
                </div>
            `;
            productsGrid.appendChild(card);
        });
    }

    function setupEventListeners() {
        // ... (Same event listeners as shop.php for filters/sort) ...
        document.addEventListener('change', function(e) {
            if (e.target.matches('.category-filter')) {
                const cat = e.target.dataset.category;
                if (e.target.checked) selectedCategories.push(cat);
                else selectedCategories = selectedCategories.filter(c => c !== cat);
                renderProducts();
            }
        });

        // Price range
        if (priceRange) {
            priceRange.addEventListener('input', function() {
                maxPrice = parseInt(this.value);
                priceRangeValue.textContent = formatPrice(maxPrice);
                currentPage = 1;
                renderProducts();
            });
        }

        // Sort dropdown
        if (sortButton) {
            sortButton.addEventListener('click', (e) => {
                e.stopPropagation();
                sortDropdown.classList.toggle('hidden');
            });
        }
        
        document.addEventListener('click', (e) => {
            if (sortDropdown && !sortDropdown.contains(e.target) && !sortButton.contains(e.target)) {
                sortDropdown.classList.add('hidden');
            }
        });

        document.querySelectorAll('.sort-option').forEach(option => {
            option.addEventListener('click', function() {
                currentSort = this.dataset.sort;
                sortLabel.textContent = this.textContent;
                sortDropdown.classList.add('hidden');
                renderProducts();
            });
        });

        // Mobile filter
        const mobileFilterButton = document.getElementById('mobileFilterButton');
        const closeMobileFilter = document.getElementById('closeMobileFilter');
        const applyMobileFilters = document.getElementById('applyMobileFilters');
        const mobileFilterOverlay = document.getElementById('mobileFilterOverlay');

        if (mobileFilterButton) mobileFilterButton.addEventListener('click', openMobileFilter);
        if (closeMobileFilter) closeMobileFilter.addEventListener('click', () => mobileFilterOverlay.classList.add('hidden'));
        if (applyMobileFilters) applyMobileFilters.addEventListener('click', () => {
            mobileFilterOverlay.classList.add('hidden');
            renderProducts();
        });

        // Add to Cart Listener
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.add-to-cart');
            if (btn) {
                e.preventDefault();
                e.stopPropagation();
                
                const product = {
                    id: btn.dataset.product,
                    name: btn.dataset.name,
                    price: btn.dataset.price,
                    image: btn.dataset.image,
                    quantity: 1
                };
                
                let cart = JSON.parse(localStorage.getItem('homfit_cart')) || [];
                const existing = cart.find(p => p.id === product.id);
                
                if (existing) {
                    existing.quantity++;
                } else {
                    cart.push(product);
                }
                
                localStorage.setItem('homfit_cart', JSON.stringify(cart));
                
                // Visual feedback
                const originalHTML = btn.innerHTML;
                btn.innerHTML = '<span class="material-symbols-outlined text-base">check</span>';
                btn.classList.add('bg-green-600', 'text-white');
                btn.classList.remove('bg-[#D4AF37]', 'text-[#121212]');
                
                setTimeout(() => {
                    btn.innerHTML = originalHTML;
                    btn.classList.remove('bg-green-600', 'text-white');
                    btn.classList.add('bg-[#D4AF37]', 'text-[#121212]');
                }, 2000);
            }
        });
    }
</script>