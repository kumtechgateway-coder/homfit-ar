<?php include 'header.php'; ?>

    <!-- Filter and Sort Bar -->
    <div class="bg-[#1A1A1A] text-[#F7F7F5] py-3 px-4 md:px-16 flex items-center justify-between">
        <div class="hidden md:block text-sm">
            <span id="productCount" class="font-bold">0</span> products found
        </div>
        
        <div class="flex items-center gap-4 md:gap-6 w-full md:w-auto">
            <!-- Filter Button for Mobile -->
            <button id="mobileFilterButton" class="md:hidden flex items-center gap-2">
                <span class="material-symbols-outlined text-base">filter_alt</span>
                <span class="text-sm">Filter</span>
            </button>
            
            <!-- Sort Dropdown -->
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
                        <div class="sort-option px-4 py-2 text-sm font-medium hover:bg-gray-100 cursor-pointer" data-sort="popular">Most Popular</div>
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
            <!-- Mobile filter content will be inserted here -->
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
                    <div id="desktop-category-filters" class="space-y-3"></div>
                </div>

                <!-- Price Range -->
                <div>
                    <h3 class="font-bold text-[#D4AF37] text-sm uppercase mb-4">Price Range</h3>
                    <div class="px-2">
                        <input type="range" min="0" max="50000" value="50000" step="1000" class="w-full h-1 bg-gray-200 rounded-lg appearance-none cursor-pointer" id="priceRange">
                        <div class="flex justify-between text-sm font-bold text-gold mt-2">
                            <span id="priceRangeMin" class="text-[#D4AF37]">0</span>
                            <span id="priceRangeValue">...</span>
                        </div>
                    </div>
                </div>
                
                <!-- AR Filter -->
                <div class="mt-8 pt-8 border-t border-gray-200">
                    <h3 class="font-bold text-[#D4AF37] text-sm uppercase mb-4">AR Features</h3>
                    <label class="flex items-center gap-3 text-sm cursor-pointer">
                        <input type="checkbox" class="ar-filter w-4 h-4 rounded border-[#D4AF37] accent-[#D4AF37]">
                        <span>AR Enabled Only</span>
                        <span class="ar-badge ml-auto">
                            <span class="material-symbols-outlined text-xs">view_in_ar</span> AR
                        </span>
                    </label>
                </div>
            </div>
        </aside>

        <!-- Products Grid -->
        <div id="shop-grid" class="md:w-3/4">
            <div id="productsGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Products will be dynamically generated here -->
            </div>

            <!-- Pagination -->
            <div id="paginationContainer" class="mt-16 flex items-center justify-center gap-3"></div>
        </div>
    </div>

    <!-- AR Feature Section -->
    <section class="bg-[#F7F7F5] py-16 md:py-20 px-4 md:px-16 mt-20 stagger-animation">
        <div class="container mx-auto">
            <div class="text-center mb-12">
                <p class="text-[#D4AF37] font-bold tracking-widest text-xs mb-2 uppercase">AUGMENTED REALITY</p>
                <h2 class="text-2xl md:text-3xl italic serif mb-4 text-[#3A2E24]">Try Before You Buy</h2>
                <p class="text-[#8C8C8C] max-w-2xl mx-auto">
                    All our products are AR-enabled. See exactly how furniture will look and fit in your space before making a purchase.
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Step 1 -->
                <div class="bg-[#1A1A1A] p-8 md:p-10 rounded-lg text-[#F7F7F5] relative product-card">
                    <div class="bg-[#D4AF37] text-[#121212] w-10 h-10 rounded-full flex items-center justify-center absolute -top-5 left-1/2 -translate-x-1/2 border-4 border-white font-bold">1</div>
                    <h4 class="text-[#D4AF37] font-bold mb-4 mt-2 text-lg">Scan Your Room</h4>
                    <p class="text-sm text-[#8C8C8C]">
                        Use your phone's camera to scan your space. Our technology maps dimensions and lighting in seconds.
                    </p>
                </div>
                
                <!-- Step 2 -->
                <div class="bg-[#1A1A1A] p-8 md:p-10 rounded-lg text-[#F7F7F5] relative product-card">
                    <div class="bg-[#D4AF37] text-[#121212] w-10 h-10 rounded-full flex items-center justify-center absolute -top-5 left-1/2 -translate-x-1/2 border-4 border-white font-bold">2</div>
                    <h4 class="text-[#D4AF37] font-bold mb-4 mt-2 text-lg">Place In AR</h4>
                    <p class="text-sm text-[#8C8C8C]">
                        Select any furniture piece and place it in your room. Rotate, resize, and customize in real-time.
                    </p>
                </div>
                
                <!-- Step 3 -->
                <div class="bg-[#1A1A1A] p-8 md:p-10 rounded-lg text-[#F7F7F5] relative product-card">
                    <div class="bg-[#D4AF37] text-[#121212] w-10 h-10 rounded-full flex items-center justify-center absolute -top-5 left-1/2 -translate-x-1/2 border-4 border-white font-bold">3</div>
                    <h4 class="text-[#D4AF37] font-bold mb-4 mt-2 text-lg">Confidently Purchase</h4>
                    <p class="text-sm text-[#8C8C8C]">
                        See exactly how it fits and looks. Purchase with 100% confidence and free 30-day returns.
                    </p>
                </div>
            </div>
            
            <div class="mt-12 text-center">
                <button id="downloadAppButton" class="bg-[#D4AF37] hover:bg-[#C9A24D] text-[#121212] px-8 py-3 rounded-full font-bold uppercase text-xs flex items-center gap-2 mx-auto transform hover:scale-105 transition-all">
                    <span class="material-symbols-outlined text-base">download</span> Download Our AR App
                </button>
            </div>
        </div>
    </section>

<?php include 'footer.php'; ?>

<script>
    // Page specific state
    let allProducts = [];
    let allCategories = [];
    let selectedCategories = [];
    let maxPrice = 50000;
    let currentSort = 'default';
    let currentPage = 1;
    const productsPerPage = 6;
    let arEnabledOnly = false;

    // DOM Elements
    const productsGrid = document.getElementById('productsGrid');
    const productCount = document.getElementById('productCount');
    const sortButton = document.getElementById('sortButton');
    const sortDropdown = document.getElementById('sortDropdown');
    const sortLabel = document.getElementById('sortLabel');
    const priceRange = document.getElementById('priceRange');
    const priceRangeValue = document.getElementById('priceRangeValue');
    const mobileFilterButton = document.getElementById('mobileFilterButton');
    const mobileFilterOverlay = document.getElementById('mobileFilterOverlay');
    const closeMobileFilter = document.getElementById('closeMobileFilter');
    const applyMobileFilters = document.getElementById('applyMobileFilters');
    const mobileFilterContent = document.getElementById('mobileFilterContent');

    // Initialize
    document.addEventListener('DOMContentLoaded', () => {
        // Check for discount param
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('discount') === 'true') {
            // Logic to filter by discount could go here
        }

        fetchAndRender();
        setupEventListeners();
    });

    function fetchAndRender() {
        productsGrid.innerHTML = '<div class="col-span-full text-center py-20"><div class="inline-block animate-spin rounded-full h-12 w-12 border-4 border-[#D4AF37] border-r-transparent"></div></div>';

        const productsPromise = fetch('api_products.php').then(res => res.json());
        const categoriesPromise = fetch('api_public.php?action=categories').then(res => res.json());

        Promise.all([productsPromise, categoriesPromise])
            .then(([productsData, categoriesData]) => {
                allProducts = productsData;
                allCategories = categoriesData;
                
                if (allCategories.length === 0) {
                    const desktopContainer = document.getElementById('desktop-category-filters');
                    if (desktopContainer) desktopContainer.innerHTML = '<p class="text-sm text-gray-500 italic">No categories available</p>';
                } else {
                    selectedCategories = allCategories.map(c => c.slug);
                    renderCategoryFilters();
                }

                if (allProducts.length === 0) {
                    productsGrid.innerHTML = '<div class="col-span-full text-center py-20 text-gray-500"><span class="material-symbols-outlined text-4xl mb-2">inventory_2</span><p class="text-xl font-bold">No products available</p><p class="text-sm mt-2">We are stocking up! Please check back later.</p></div>';
                    productCount.textContent = 0;
                } else {
                    renderProducts();
                }
                
                // Dynamically set max price based on products
                if (allProducts.length > 0) {
                    const maxProductPrice = Math.max(...allProducts.map(p => p.price));
                    maxPrice = Math.ceil(maxProductPrice / 1000) * 1000;
                    if(priceRange) { priceRange.max = maxPrice; priceRange.value = maxPrice; }
                }
                
                // Update price slider labels
                if(document.getElementById('priceRangeMin')) document.getElementById('priceRangeMin').textContent = formatPrice(0);
                if(document.getElementById('priceRangeValue')) document.getElementById('priceRangeValue').textContent = formatPrice(maxPrice);
            })
            .catch(error => {
                handleApiError(error);
                productsGrid.innerHTML = '<div class="col-span-full text-center py-20 text-red-500">Failed to load products. Please try again.</div>';
            });
    }

    function renderCategoryFilters() {
        const desktopContainer = document.getElementById('desktop-category-filters');
        if (!desktopContainer) return;

        desktopContainer.innerHTML = allCategories.map(cat => {
            const isChecked = selectedCategories.includes(cat.slug) ? 'checked' : '';
            return `
                <label class="flex items-center justify-between text-sm cursor-pointer">
                    <div class="flex items-center gap-3">
                        <input type="checkbox" ${isChecked} class="category-filter w-4 h-4 rounded border-[#D4AF37] accent-[#D4AF37]" data-category="${cat.slug}">
                        <span>${cat.name}</span>
                    </div>
                    <span class="text-xs text-gray-500">(${allProducts.filter(p => p.category_slug === cat.slug).length})</span>
                </label>
            `;
        }).join('');
    }

    function renderProducts() {
        let filteredProducts = allProducts.filter(product => {
            const categoryMatch = selectedCategories.includes(product.category_slug);
            const priceMatch = product.price <= maxPrice;
            const arMatch = !arEnabledOnly || product.ar_enabled;
            return categoryMatch && priceMatch && arMatch;
        });

        filteredProducts = sortProducts(filteredProducts, currentSort);
        productCount.textContent = filteredProducts.length;

        const totalPages = Math.ceil(filteredProducts.length / productsPerPage);
        if (currentPage > totalPages && totalPages > 0) currentPage = totalPages;
        if (currentPage < 1) currentPage = 1;
        
        const startIndex = (currentPage - 1) * productsPerPage;
        const endIndex = startIndex + productsPerPage;
        const pageProducts = filteredProducts.slice(startIndex, endIndex);

        productsGrid.innerHTML = '';

        if (pageProducts.length === 0) {
            productsGrid.innerHTML = `
                <div class="col-span-full text-center py-20 text-gray-500">
                    <p class="text-lg mb-2">No products match your filters.</p>
                    <p class="text-sm">Try adjusting your search criteria.</p>
                </div>`;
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
                        <img src="${product.image}" onerror="this.src='https://placehold.co/400x300?text=No+Image'" class="w-full h-full object-cover hover:scale-110 transition-transform duration-500" alt="${product.name}">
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
                
                <a href="product.php?id=${product.id}" class="block w-full bg-[#1A1A1A] hover:bg-[#121212] text-[#F7F7F5] text-xs py-2.5 rounded-full font-bold uppercase transition-colors text-center">
                    View Details
                </a>
            `;
            productsGrid.appendChild(card);
        });

        updatePaginationUI(totalPages);
    }

    function sortProducts(products, sortBy) {
        const sorted = [...products];
        switch(sortBy) {
            case 'price-low': return sorted.sort((a, b) => a.price - b.price);
            case 'price-high': return sorted.sort((a, b) => b.price - a.price);
            case 'name': return sorted.sort((a, b) => a.name.localeCompare(b.name));
            case 'popular': return sorted.sort((a, b) => b.stock - a.stock); // Fallback to stock for popularity
            default: return sorted;
        }
    }

    function updatePaginationUI(totalPages) {
        const container = document.getElementById('paginationContainer');
        if (!container) return;
        container.innerHTML = '';
        if (totalPages <= 1) return;

        const createBtn = (text, page, disabled = false) => {
            const btn = document.createElement('button');
            btn.className = `pagination-btn w-10 h-10 rounded-lg font-bold text-sm transition flex items-center justify-center ${page === currentPage ? 'bg-[#D4AF37] text-[#121212]' : 'bg-white border border-gray-200 text-[#8C8C8C] hover:border-[#D4AF37]'}`;
            if (text === 'prev') btn.innerHTML = '<span class="material-symbols-outlined text-[20px]">chevron_left</span>';
            else if (text === 'next') btn.innerHTML = '<span class="material-symbols-outlined text-[20px]">chevron_right</span>';
            else btn.textContent = text;
            
            if (disabled) {
                btn.disabled = true;
                btn.classList.add('opacity-50', 'cursor-not-allowed');
            } else {
                btn.addEventListener('click', () => {
                    currentPage = page;
                    renderProducts();
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });
            }
            container.appendChild(btn);
        };

        createBtn('prev', currentPage - 1, currentPage === 1);
        for (let i = 1; i <= totalPages; i++) createBtn(i, i);
        createBtn('next', currentPage + 1, currentPage === totalPages);
    }

    function setupEventListeners() {
        // Category filters delegation
        document.addEventListener('change', function(e) {
            if (e.target.matches('.category-filter')) {
                const category = e.target.dataset.category;
                if (e.target.checked) {
                    if (!selectedCategories.includes(category)) selectedCategories.push(category);
                } else {
                    selectedCategories = selectedCategories.filter(c => c !== category);
                }
                currentPage = 1;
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
        
        // AR filter
        const arFilter = document.querySelector('.ar-filter');
        if (arFilter) {
            arFilter.addEventListener('change', function() {
                arEnabledOnly = this.checked;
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
    
    // Close dropdown when clicking outside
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
        if (mobileFilterButton) mobileFilterButton.addEventListener('click', openMobileFilter);
        if (closeMobileFilter) closeMobileFilter.addEventListener('click', () => mobileFilterOverlay.classList.add('hidden'));
        if (applyMobileFilters) applyMobileFilters.addEventListener('click', () => {
            mobileFilterOverlay.classList.add('hidden');
            renderProducts();
        });
    }

    function openMobileFilter() {
        // Simplified mobile filter content injection
        mobileFilterContent.innerHTML = `
            <div class="space-y-6">
                <div>
                    <h3 class="font-bold text-[#D4AF37] text-sm uppercase mb-4">Categories</h3>
                    <div class="space-y-3">
                        ${allCategories.map(cat => `
                            <label class="flex items-center justify-between text-sm cursor-pointer">
                                <div class="flex items-center gap-3">
                                    <input type="checkbox" ${selectedCategories.includes(cat.slug) ? 'checked' : ''} class="category-filter w-4 h-4 rounded border-[#D4AF37] accent-[#D4AF37]" data-category="${cat.slug}">
                                    <span>${cat.name}</span>
                                </div>
                            </label>`).join('')}
                    </div>
                </div>
            </div>`;
        mobileFilterOverlay.classList.remove('hidden');
    }
</script>