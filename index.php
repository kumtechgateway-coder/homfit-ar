<?php include 'header.php'; ?>

    <!-- Hero Section -->
    <section class="relative h-[500px] md:h-[600px] overflow-hidden bg-[#121212] text-[#F7F7F5] scroll-animate parallax-section">
        <!-- Background Image -->
        <div class="parallax-bg" style="background-image: url('https://images.unsplash.com/photo-1616594039964-ae9021a400a0?auto=format&fit=crop&q=80&w=2070');"></div>
        
        <!-- Dark Overlay Container -->
        <div class="hero-overlay-container hero-overlay"></div>
        
        <!-- Hero Content -->
        <div class="relative z-10 container mx-auto px-4 md:px-16 h-full flex flex-col justify-center">
            <p class="text-[#D4AF37] font-bold tracking-widest text-xs md:text-sm mb-4 fade-in-up">—— AR FURNITURE EXPERIENCE</p>
            <h1 class="text-4xl md:text-5xl font-bold mb-2 fade-in-up responsive-heading">Elegant Living</h1>
            <h2 class="text-4xl md:text-5xl italic serif text-[#D4AF37] mb-6 md:mb-8 fade-in-up responsive-subheading">Perfected in AR</h2>
            <p class="max-w-md text-[#F7F7F5] mb-8 md:mb-10 leading-relaxed text-sm md:text-base fade-in-up">
                Experience premium furniture in your space before you buy. Our augmented reality technology brings craftsmanship into your home with millimeter precision.
            </p>
            
            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 mb-12 fade-in-up">
                <a href="shop.php" class="bg-[#D4AF37] hover:bg-[#C9A24D] text-[#121212] px-6 md:px-8 py-3 rounded-full font-bold uppercase text-xs tracking-widest transition-colors transform hover:scale-105 pulse-animation text-center">
                    Shop Now
                </a>
                <button id="watchDemoButton" class="flex items-center justify-center gap-2 border border-[#F7F7F5]/50 hover:border-[#F7F7F5] px-6 md:px-8 py-3 rounded-full font-bold uppercase text-xs tracking-widest transition-colors slide-in-right">
                    <span class="material-symbols-outlined text-base">play_circle</span> Watch Demo
                </button>
            </div>

            <!-- Stats Card -->
            <div class="flex flex-wrap justify-center gap-6 md:gap-10 bg-gradient-to-br from-[#121212]/90 to-[#3A2E24]/80 backdrop-blur-md w-full md:w-fit p-4 md:p-6 rounded-3xl md:rounded-tl-[40px] absolute bottom-0 left-0 right-0 md:right-auto md:left-16 fade-in">
                <div class="text-center"><span id="home-stat-1-val" class="block text-[#D4AF37] font-bold text-lg md:text-xl stat-number" data-count="98">98%</span><span id="home-stat-1-label" class="text-[10px] md:text-xs uppercase text-[#8C8C8C]">Satisfaction</span></div>
                <div class="text-center"><span id="home-stat-2-val" class="block text-[#D4AF37] font-bold text-lg md:text-xl stat-number" data-count="200">200+</span><span id="home-stat-2-label" class="text-[10px] md:text-xs uppercase text-[#8C8C8C]">Products</span></div>
                <div class="text-center"><span id="home-stat-3-val" class="block text-[#D4AF37] font-bold text-lg md:text-xl stat-number" data-count="50">50+</span><span id="home-stat-3-label" class="text-[10px] md:text-xs uppercase text-[#8C8C8C]">Artisans</span></div>
            </div>
        </div>
    </section>

    <!-- Promo Section -->
    <section class="bg-[#F7F7F5] py-12 md:py-16 px-4 md:px-16 flex flex-col md:flex-row items-center justify-between stagger-animation">
        <div class="max-w-xl text-center md:text-left mb-10 md:mb-0 scroll-animate fade-in-left">
            <h2 id="promo-title" class="text-3xl md:text-4xl font-bold text-[#3A2E24] mb-4">SPECIAL OFFER</h2>
            <p class="text-[#8C8C8C] mb-8 font-medium text-sm md:text-base">
                Upgrade your home with HomFit. Premium furniture designed for comfort, style, and durability. Turn your space into a statement.
            </p>
            <a id="promo-btn" href="shop.php" class="inline-block bg-[#D4AF37] hover:bg-[#C9A24D] text-[#121212] px-8 py-3 rounded-full font-bold uppercase text-xs transform hover:scale-105 transition-all">
                Browse Items
            </a>
        </div>
        <div class="relative float-animation scroll-animate delay-200 fade-in-right">
            <div class="w-48 h-48 md:w-64 md:h-64 bg-[#D4AF37] rounded-full opacity-20 absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 blur-2xl"></div>
            <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?auto=format&fit=crop&q=80&w=600" class="w-56 md:w-72 relative z-10 rounded-xl shadow-2xl" alt="Pink Accent Chair">
            <div class="bg-[#D4AF37]/80 w-full h-8 md:h-12 rounded-[50%] absolute bottom-[-8px] md:bottom-[-10px] blur-md"></div>
        </div>
    </section>

    <!-- AR Steps Section -->
    <section class="py-16 md:py-20 bg-white text-center">
        <p class="text-[#D4AF37] font-bold tracking-widest text-xs mb-2 uppercase scroll-animate">Augmented Reality</p>
        <h2 class="text-2xl md:text-3xl italic serif mb-10 md:mb-12 text-[#121212] scroll-animate delay-100">Visualize Before You Purchase</h2>
        
        <!-- AR Steps Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8 px-4 md:px-16">
            <!-- Step 1 -->
            <div class="bg-[#1A1A1A] p-8 md:p-10 rounded-lg text-[#F7F7F5] relative product-card scroll-animate">
                <div class="bg-[#D4AF37] text-[#121212] w-10 h-10 rounded-full flex items-center justify-center absolute -top-5 left-1/2 -translate-x-1/2 border-4 border-white font-bold">1</div>
                <h4 class="text-[#D4AF37] font-bold mb-4 mt-2 text-lg">Scan Your Room</h4>
                <p class="text-xs md:text-sm text-[#8C8C8C]">
                    Use your phone's camera to scan your space. Our technology maps dimensions and lighting in seconds.
                </p>
            </div>
            
            <!-- Step 2 -->
            <div class="bg-[#1A1A1A] p-8 md:p-10 rounded-lg text-[#F7F7F5] relative product-card scroll-animate delay-100">
                <div class="bg-[#D4AF37] text-[#121212] w-10 h-10 rounded-full flex items-center justify-center absolute -top-5 left-1/2 -translate-x-1/2 border-4 border-white font-bold">2</div>
                <h4 class="text-[#D4AF37] font-bold mb-4 mt-2 text-lg">Place In AR</h4>
                <p class="text-xs md:text-sm text-[#8C8C8C]">
                    Select any furniture piece and place it in your room. Rotate, resize, and customize in real-time.
                </p>
            </div>
            
            <!-- Step 3 -->
            <div class="bg-[#1A1A1A] p-8 md:p-10 rounded-lg text-[#F7F7F5] relative product-card scroll-animate delay-200">
                <div class="bg-[#D4AF37] text-[#121212] w-10 h-10 rounded-full flex items-center justify-center absolute -top-5 left-1/2 -translate-x-1/2 border-4 border-white font-bold">3</div>
                <h4 class="text-[#D4AF37] font-bold mb-4 mt-2 text-lg">Confidently Purchase</h4>
                <p class="text-xs md:text-sm text-[#8C8C8C]">
                    See exactly how it fits and looks. Purchase with 100% confidence and free 30-day returns.
                </p>
            </div>
        </div>
    </section>

    <!-- Device Compatibility Section -->
    <section id="compatibility" class="py-16 md:py-20 bg-gradient-to-b from-white to-[#F7F7F5]">
        <div class="container mx-auto px-4 md:px-16">
            <div class="text-center mb-12">
                <p class="text-[#D4AF37] font-bold tracking-widest text-xs mb-2 uppercase scroll-animate">Compatible With</p>
                <h2 class="text-2xl md:text-3xl font-bold text-[#121212] mb-4 scroll-animate delay-100">Works On Your Devices</h2>
                <p class="text-[#8C8C8C] max-w-2xl mx-auto scroll-animate delay-200">
                    Our AR technology is optimized for the latest smartphones and tablets. No special hardware required.
                </p>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 md:gap-8">
                <!-- iOS Devices -->
                <div class="bg-white p-6 rounded-2xl shadow-lg text-center product-card scroll-animate">
                    <div class="w-16 h-16 bg-gradient-to-br from-gray-100 to-gray-200 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <span class="material-symbols-outlined text-[32px] text-[#3A2E24]">smartphone</span>
                    </div>
                    <h4 class="font-bold text-[#121212] mb-2">iOS</h4>
                    <p class="text-xs text-[#8C8C8C] mb-3">iPhone & iPad</p>
                    <div class="flex flex-wrap justify-center gap-1">
                        <span class="bg-green/10 text-green text-[10px] px-2 py-1 rounded-full">iOS 14+</span>
                        <span class="bg-blue-100 text-blue-600 text-[10px] px-2 py-1 rounded-full">ARKit</span>
                    </div>
                </div>
                
                <!-- Android Devices -->
                <div class="bg-white p-6 rounded-2xl shadow-lg text-center product-card scroll-animate delay-100">
                    <div class="w-16 h-16 bg-gradient-to-br from-green-50 to-green-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <span class="material-symbols-outlined text-[32px] text-[#3A2E24]">smartphone</span>
                    </div>
                    <h4 class="font-bold text-[#121212] mb-2">Android</h4>
                    <p class="text-xs text-[#8C8C8C] mb-3">Phones & Tablets</p>
                    <div class="flex flex-wrap justify-center gap-1">
                        <span class="bg-green/10 text-green text-[10px] px-2 py-1 rounded-full">Android 10+</span>
                        <span class="bg-purple-100 text-purple-600 text-[10px] px-2 py-1 rounded-full">ARCore</span>
                    </div>
                </div>
                
                <!-- Web AR -->
                <div class="bg-white p-6 rounded-2xl shadow-lg text-center product-card scroll-animate delay-200">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <span class="material-symbols-outlined text-[32px] text-[#3A2E24]">public</span>
                    </div>
                    <h4 class="font-bold text-[#121212] mb-2">Web AR</h4>
                    <p class="text-xs text-[#8C8C8C] mb-3">Any Modern Browser</p>
                    <div class="flex flex-wrap justify-center gap-1">
                        <span class="bg-green/10 text-green text-[10px] px-2 py-1 rounded-full">Chrome</span>
                        <span class="bg-blue-100 text-blue-600 text-[10px] px-2 py-1 rounded-full">Safari</span>
                        <span class="bg-red-100 text-red-600 text-[10px] px-2 py-1 rounded-full">Firefox</span>
                    </div>
                </div>
                
                <!-- Tablets -->
                <div class="bg-white p-6 rounded-2xl shadow-lg text-center product-card scroll-animate delay-300">
                    <div class="w-16 h-16 bg-gradient-to-br from-yellow-50 to-yellow-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <span class="material-symbols-outlined text-[32px] text-[#3A2E24]">tablet_mac</span>
                    </div>
                    <h4 class="font-bold text-[#121212] mb-2">Tablets</h4>
                    <p class="text-xs text-[#8C8C8C] mb-3">iPad & Android Tablets</p>
                    <div class="flex flex-wrap justify-center gap-1">
                        <span class="bg-green/10 text-green text-[10px] px-2 py-1 rounded-full">Large Screen</span>
                        <span class="bg-indigo-100 text-indigo-600 text-[10px] px-2 py-1 rounded-full">Hi-Res</span>
                    </div>
                </div>
            </div>
            
            <div class="mt-12 text-center">
                <button id="downloadAppButton" class="bg-[#D4AF37] hover:bg-[#C9A24D] text-[#121212] px-8 py-3 rounded-full font-bold uppercase text-xs flex items-center gap-2 mx-auto transform hover:scale-105 transition-all scroll-animate">
                    <span class="material-symbols-outlined text-base">download</span> Download Our AR App
                </button>
            </div>
        </div>
    </section>

    <!-- Collections Section -->
    <section id="shop" class="bg-[#F7F7F5] py-16 md:py-20 px-4 md:px-16">
        <div class="mb-10">
            <p class="text-[#D4AF37] font-bold text-xs mb-1 uppercase scroll-animate">OUR COLLECTIONS</p>
            <h2 class="text-2xl md:text-3xl italic serif mb-6 text-[#3A2E24] scroll-animate delay-100">Explore by Category</h2>
            <p class="text-[#8C8C8C] max-w-2xl scroll-animate delay-200">Discover furniture for every room in your home, all available to preview in AR before purchase.</p>
        </div>
        
        <!-- Categories Grid -->
        <div id="categoriesGrid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
            <!-- Categories will be loaded here dynamically -->
        </div>
    </section>

    <!-- Featured Products Section -->
    <section class="py-16 md:py-20 px-4 md:px-16 bg-white">
        <div class="mb-10">
            <p class="text-[#D4AF37] font-bold text-xs mb-1 uppercase scroll-animate">FEATURED SELECTION</p>
            <h2 class="text-2xl md:text-3xl italic serif mb-2 text-[#3A2E24] scroll-animate delay-100">AR-Enabled Furniture</h2>
            <p class="text-[#8C8C8C] max-w-2xl scroll-animate delay-200">All products can be previewed in your space using our AR technology. Click to view detailed product pages.</p>
        </div>
        
        <!-- Products Grid -->
        <div id="featuredProductsGrid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
            <!-- Products will be loaded dynamically -->
        </div>
        
        <!-- View All Button -->
        <div class="mt-12 text-center">
            <a href="shop.php" class="inline-block bg-[#D4AF37] hover:bg-[#C9A24D] text-[#121212] px-10 py-3 rounded-full text-xs font-bold uppercase transform hover:scale-105 transition-all scroll-animate">
                View All Products
            </a>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-16 md:py-20 bg-[#F7F7F5]">
        <div class="container mx-auto px-4 md:px-16">
            <div class="text-center mb-12">
                <p class="text-[#D4AF37] font-bold tracking-widest text-xs mb-2 uppercase scroll-animate">CUSTOMER STORIES</p>
                <h2 class="text-2xl md:text-3xl italic serif mb-4 text-[#3A2E24] scroll-animate delay-100">What Our Customers Say</h2>
                <p class="text-[#8C8C8C] max-w-2xl mx-auto scroll-animate delay-200">
                    Discover how HomFit's AR technology has transformed furniture shopping for our customers.
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Testimonial 1 -->
                <div class="testimonial-card bg-white p-8 rounded-xl shadow-lg scroll-animate fade-in-left">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-[#D4AF37]/20 rounded-full flex items-center justify-center mr-4">
                            <span class="text-[#D4AF37] font-bold text-lg">SM</span>
                        </div>
                        <div>
                            <h4 class="font-bold">Sarah M.</h4>
                            <p class="text-sm text-[#8C8C8C]">Interior Designer</p>
                        </div>
                    </div>
                    
                    <div class="star-rating flex mb-4">
                        <span class="material-symbols-outlined text-base text-[#D4AF37]" style="font-variation-settings: 'FILL' 1;">star</span>
                        <span class="material-symbols-outlined text-base text-[#D4AF37]" style="font-variation-settings: 'FILL' 1;">star</span>
                        <span class="material-symbols-outlined text-base text-[#D4AF37]" style="font-variation-settings: 'FILL' 1;">star</span>
                        <span class="material-symbols-outlined text-base text-[#D4AF37]" style="font-variation-settings: 'FILL' 1;">star</span>
                        <span class="material-symbols-outlined text-base text-[#D4AF37]" style="font-variation-settings: 'FILL' 1;">star</span>
                    </div>
                    
                    <p class="text-[#8C8C8C] mb-6 italic">
                        "As an interior designer, I need to visualize spaces accurately. HomFit's AR feature saved me hours of measurements and guesswork. The sofa I selected fit perfectly on the first try!"
                    </p>
                    
                    <div class="flex items-center text-sm text-[#8C8C8C]">
                        <span class="material-symbols-outlined text-base mr-2">calendar_today</span>
                        <span>Purchased: Modern Velvet Sectional Sofa</span>
                    </div>
                </div>
                
                <!-- Testimonial 2 -->
                <div class="testimonial-card bg-white p-8 rounded-xl shadow-lg scroll-animate delay-100 zoom-in">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-[#D4AF37]/20 rounded-full flex items-center justify-center mr-4">
                            <span class="text-[#D4AF37] font-bold text-lg">JR</span>
                        </div>
                        <div>
                            <h4 class="font-bold">James R.</h4>
                            <p class="text-sm text-[#8C8C8C]">Remote Worker</p>
                        </div>
                    </div>
                    
                    <div class="star-rating flex mb-4">
                        <span class="material-symbols-outlined text-base text-[#D4AF37]" style="font-variation-settings: 'FILL' 1;">star</span>
                        <span class="material-symbols-outlined text-base text-[#D4AF37]" style="font-variation-settings: 'FILL' 1;">star</span>
                        <span class="material-symbols-outlined text-base text-[#D4AF37]" style="font-variation-settings: 'FILL' 1;">star</span>
                        <span class="material-symbols-outlined text-base text-[#D4AF37]" style="font-variation-settings: 'FILL' 1;">star</span>
                        <span class="material-symbols-outlined text-base text-[#D4AF37]" style="font-variation-settings: 'FILL' 1;">star</span>
                    </div>
                    
                    <p class="text-[#8C8C8C] mb-6 italic">
                        "Working from home required a proper office setup. Using the AR feature, I could see exactly how the ergonomic chair would look in my home office. No more returns or disappointments!"
                    </p>
                    
                    <div class="flex items-center text-sm text-[#8C8C8C]">
                        <span class="material-symbols-outlined text-base mr-2">calendar_today</span>
                        <span>Purchased: Ergonomic Office Chair</span>
                    </div>
                </div>
                
                <!-- Testimonial 3 -->
                <div class="testimonial-card bg-white p-8 rounded-xl shadow-lg scroll-animate delay-200 fade-in-right">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-[#D4AF37]/20 rounded-full flex items-center justify-center mr-4">
                            <span class="text-[#D4AF37] font-bold text-lg">AL</span>
                        </div>
                        <div>
                            <h4 class="font-bold">Amara L.</h4>
                            <p class="text-sm text-[#8C8C8C]">Homeowner</p>
                        </div>
                    </div>
                    
                    <div class="star-rating flex mb-4">
                        <span class="material-symbols-outlined text-base text-[#D4AF37]" style="font-variation-settings: 'FILL' 1;">star</span>
                        <span class="material-symbols-outlined text-base text-[#D4AF37]" style="font-variation-settings: 'FILL' 1;">star</span>
                        <span class="material-symbols-outlined text-base text-[#D4AF37]" style="font-variation-settings: 'FILL' 1;">star</span>
                        <span class="material-symbols-outlined text-base text-[#D4AF37]" style="font-variation-settings: 'FILL' 1;">star</span>
                        <span class="material-symbols-outlined text-base text-[#D4AF37]" style="font-variation-settings: 'FILL' 1;">star</span>
                    </div>
                    
                    <p class="text-[#8C8C8C] mb-6 italic">
                        "I was nervous about buying a dining table online without seeing it in person. The AR preview gave me complete confidence. The table arrived exactly as shown in the AR view. 5 stars!"
                    </p>
                    
                    <div class="flex items-center text-sm text-[#8C8C8C]">
                        <span class="material-symbols-outlined text-base mr-2">calendar_today</span>
                        <span>Purchased: Classic Oval Dining Table</span>
                    </div>
                </div>
            </div>
            
            <!-- Stats -->
            <div class="mt-16 grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
                <div class="scroll-animate">
                    <div class="text-3xl font-bold text-[#D4AF37] mb-2 stat-number" data-count="4.9">4.9/5</div>
                    <p class="text-sm text-[#8C8C8C]">Average Rating</p>
                </div>
                <div class="scroll-animate delay-100">
                    <div class="text-3xl font-bold text-[#D4AF37] mb-2 stat-number" data-count="98">98%</div>
                    <p class="text-sm text-[#8C8C8C]">AR Accuracy Satisfaction</p>
                </div>
                <div class="scroll-animate delay-200">
                    <div class="text-3xl font-bold text-[#D4AF37] mb-2 stat-number" data-count="5000">5,000+</div>
                    <p class="text-sm text-[#8C8C8C]">Happy Customers</p>
                </div>
                <div class="scroll-animate delay-300">
                    <div class="text-3xl font-bold text-[#D4AF37] mb-2 stat-number" data-count="24">24h</div>
                    <p class="text-sm text-[#8C8C8C]">Average Delivery Time</p>
                </div>
            </div>
        </div>
    </section>

<?php include 'footer.php'; ?>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Fetch dynamic stats
        fetch('api_public.php?action=about')
            .then(res => res.json())
            .then(data => {
                if (data.stat_satisfaction) {
                    document.getElementById('home-stat-1-val').textContent = data.stat_satisfaction;
                }
                if (data.stat_products) {
                    document.getElementById('home-stat-2-val').textContent = data.stat_products;
                }
                if (data.stat_artisans) {
                    document.getElementById('home-stat-3-val').textContent = data.stat_artisans;
                }
            });
    });
</script>