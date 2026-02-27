<?php include 'header.php'; ?>

    <!-- Breadcrumb -->
    <div class="bg-[#F7F7F5] pt-8 px-4 md:px-16">
        <div class="container mx-auto">
            <nav class="flex text-sm text-gray-500" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="index.php" class="inline-flex items-center hover:text-[#D4AF37] transition-colors">
                            <span class="material-symbols-outlined text-base mr-1">home</span>
                            Home
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <span class="material-symbols-outlined text-base mx-1">chevron_right</span>
                            <span class="text-gray-700 font-medium">Collections</span>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Categories Grid Section -->
    <section class="py-8 px-4 md:px-16 bg-[#F7F7F5] relative min-h-screen">
        <!-- Decorative background element -->
        <div class="absolute top-0 left-0 w-full h-64 bg-gradient-to-b from-white to-transparent opacity-50 pointer-events-none"></div>
        
        <div class="container mx-auto">
            <div class="text-center mb-8 max-w-2xl mx-auto">
                <span class="text-[#D4AF37] font-bold tracking-widest text-xs uppercase mb-2 block scroll-animate fade-up">Curated Spaces</span>
                <h2 class="text-3xl md:text-4xl font-bold serif mb-4 text-[#3A2E24] scroll-animate fade-up delay-100">Design Your Perfect Home</h2>
                <p class="text-[#8C8C8C] scroll-animate fade-up delay-200">Discover our thoughtfully designed collections, crafted to bring comfort, style, and functionality to every corner of your living space.</p>
            </div>

            <!-- Search Bar -->
            <div class="max-w-md mx-auto mb-8 relative scroll-animate fade-up delay-300">
                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">search</span>
                <input type="text" id="categorySearch" placeholder="Search collections..." class="w-full pl-12 pr-4 py-3 rounded-full border border-gray-200 focus:outline-none focus:border-[#D4AF37] focus:ring-1 focus:ring-[#D4AF37] transition-all shadow-sm">
            </div>

            <div id="allCategoriesGrid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                <!-- Categories will be loaded here dynamically -->
            </div>
        </div>
    </section>
    
    <!-- Featured Collection Highlight -->
    <section class="py-20 bg-white overflow-hidden">
        <div class="container mx-auto px-4 md:px-16">
            <div class="flex flex-col md:flex-row items-center gap-12">
                <div class="md:w-1/2 scroll-animate fade-left">
                    <div class="relative group">
                        <div class="absolute -top-4 -left-4 w-24 h-24 bg-[#D4AF37]/20 rounded-full -z-10"></div>
                        <div class="absolute -bottom-4 -right-4 w-32 h-32 bg-gray-100 rounded-full -z-10"></div>
                        <img id="featured-cat-img" src="" alt="Featured Collection" class="rounded-2xl shadow-2xl w-full object-cover h-[500px] transition-transform duration-700 group-hover:scale-[1.02]">
                        <div class="absolute -bottom-6 -right-6 bg-white p-6 rounded-xl shadow-xl max-w-xs hidden md:block">
                            <p class="text-[#D4AF37] font-bold text-sm mb-2">NEW ARRIVAL</p>
                            <p id="featured-cat-name-small" class="font-serif text-lg">Loading...</p>
                        </div>
                    </div>
                </div>
                <div class="md:w-1/2 scroll-animate fade-right">
                    <span class="text-[#D4AF37] font-bold tracking-widest text-xs uppercase mb-2 block">Featured Collection</span>
                    <h2 id="featured-cat-name-large" class="text-4xl md:text-5xl font-bold serif mb-6 text-[#3A2E24]">Loading...</h2>
                    <p id="featured-cat-desc" class="text-[#8C8C8C] mb-8 text-lg leading-relaxed">Loading description...</p>
                    <a id="featured-cat-link" href="#" class="inline-block bg-[#121212] text-[#F7F7F5] px-8 py-4 rounded-full font-bold uppercase text-xs tracking-widest hover:bg-[#D4AF37] hover:text-[#121212] transition-colors">Explore Collection</a>
                </div>
            </div>
        </div>
    </section>

<?php include 'footer.php'; ?>

<script>
    let allCategoriesData = [];

    document.addEventListener('DOMContentLoaded', () => {
        loadAllCategories();
        
        const searchInput = document.getElementById('categorySearch');
        if (searchInput) {
            searchInput.addEventListener('input', (e) => {
                const term = e.target.value.toLowerCase();
                const filtered = allCategoriesData.filter(c => 
                    c.name.toLowerCase().includes(term) || 
                    (c.description && c.description.toLowerCase().includes(term))
                );
                renderCategories(filtered);
            });
        }
    });

    function loadAllCategories() {
        const grid = document.getElementById('allCategoriesGrid');
        if (!grid) return;

        grid.innerHTML = '<div class="col-span-full text-center py-20"><div class="inline-block animate-spin rounded-full h-12 w-12 border-4 border-[#D4AF37] border-r-transparent"></div></div>';

        const categoriesPromise = fetch('api_public.php?action=categories').then(res => res.json());
        const productsPromise = fetch('api_products.php').then(res => res.json());

        Promise.all([categoriesPromise, productsPromise])
            .then(([categories, products]) => {
                // Process data
                allCategoriesData = categories.map(cat => ({
                    ...cat,
                    productCount: products.filter(p => p.category_slug === cat.slug).length
                }));

                renderCategories(allCategoriesData);
                
                // Pick a random category for featured section
                if (categories.length > 0) {
                    const randomCat = categories[Math.floor(Math.random() * categories.length)];
                    document.getElementById('featured-cat-img').src = randomCat.image || 'images/default-category.jpg';
                    document.getElementById('featured-cat-name-small').textContent = randomCat.name;
                    document.getElementById('featured-cat-name-large').textContent = randomCat.name;
                    document.getElementById('featured-cat-desc').textContent = randomCat.description || 'Explore our exclusive collection.';
                    document.getElementById('featured-cat-link').href = `category.php?cat=${randomCat.slug}`;
                }
                
                // Trigger animations if needed, though footer.php handles scroll animations generally
            })
            .catch(error => {
                console.error("Error loading categories:", error);
                grid.innerHTML = '<div class="col-span-full text-center py-20 text-red-500">Failed to load categories.</div>';
            });
    }

    function renderCategories(categories) {
        const grid = document.getElementById('allCategoriesGrid');
        grid.innerHTML = ''; 
        
        if (categories.length === 0) {
            grid.innerHTML = '<div class="col-span-full text-center py-20 text-gray-500"><span class="material-symbols-outlined text-4xl mb-2">category</span><p class="text-xl font-bold">No categories found</p><p class="text-sm mt-2">Try a different search term.</p></div>';
            return;
        }

        categories.forEach((category, index) => {
            const delayClass = `delay-${(index % 3) * 100}`;
            
            const card = document.createElement('a');
            card.href = `category.php?cat=${category.slug}`;
            card.className = `bg-[#3A2E24] text-[#F7F7F5] overflow-hidden rounded-xl shadow-lg product-card block scroll-animate fade-up ${delayClass}`;
            
            card.innerHTML = `
                <div class="relative overflow-hidden h-56">
                    <img src="${category.image}" class="w-full h-full object-cover opacity-80 hover:scale-110 transition-transform duration-500" alt="${category.name}">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                </div>
                <div class="p-5">
                    <h4 class="font-bold text-lg mb-1">${category.name}</h4>
                    <p class="text-xs text-gray-300 mb-4 line-clamp-3">${category.description}</p>
                    <div class="flex justify-between items-center">
                        <span class="text-xs">${category.productCount} Products</span>
                        <span class="material-symbols-outlined text-base">arrow_forward</span>
                    </div>
                </div>
            `;
            grid.appendChild(card);
            
            // Trigger animation manually if needed
            setTimeout(() => card.classList.add('animated'), 100 + (index * 50));
        });
    }
</script>