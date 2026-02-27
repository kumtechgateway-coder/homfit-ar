<?php include 'header.php'; ?>

<style>
    /* Product Page Specific Styles */
    :root {
        --safe-area-inset-bottom: env(safe-area-inset-bottom, 0px);
    }
    
    /* Touch-friendly buttons */
    .btn-touch {
        min-height: 44px;
        min-width: 44px;
    }
    
    /* Better scrolling on iOS */
    .scroll-touch {
        -webkit-overflow-scrolling: touch;
        overflow-scrolling: touch;
    }
    
    /* Hide scrollbar but keep functionality */
    .scrollbar-hide {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
    .scrollbar-hide::-webkit-scrollbar {
        display: none;
    }
    
    /* Bottom safe area for mobile */
    .pb-safe {
        padding-bottom: calc(1rem + var(--safe-area-inset-bottom));
    }
    
    /* Smooth animations */
    .animate-slide-up {
        animation: slideUp 0.3s ease-out;
    }
    
    @keyframes slideUp {
        from { transform: translateY(20px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }
    
    .animate-fade-in {
        animation: fadeIn 0.4s ease-out;
    }
    
    /* Image zoom on mobile */
    .img-zoom {
        transition: transform 0.3s ease;
    }
    .img-zoom:active {
        transform: scale(1.05);
    }
    
    /* Tab indicator */
    .tab-indicator {
        height: 3px;
        background: var(--brand-gold);
        border-radius: 3px;
        transition: all 0.3s ease;
        position: absolute;
        bottom: 0;
    }
    
    /* Prevent horizontal overflow */
    body {
        overflow-x: hidden;
    }
    
    /* Container fixes */
    .container-fix {
        width: 100%;
        padding-left: 1rem;
        padding-right: 1rem;
        margin-left: auto;
        margin-right: auto;
    }
    
    @media (min-width: 640px) {
        .container-fix { max-width: 640px; padding-left: 1.5rem; padding-right: 1.5rem; }
    }
    @media (min-width: 768px) {
        .container-fix { max-width: 768px; padding-left: 2rem; padding-right: 2rem; }
    }
    @media (min-width: 1024px) {
        .container-fix { max-width: 1024px; padding-left: 3rem; padding-right: 3rem; }
    }
    @media (min-width: 1280px) {
        .container-fix { max-width: 1280px; padding-left: 4rem; padding-right: 4rem; }
    }
    
    /* Swipeable gallery */
    .swipe-gallery {
        display: flex;
        overflow-x: auto;
        scroll-snap-type: x mandatory;
        -webkit-overflow-scrolling: touch;
        scroll-behavior: smooth;
    }
    .swipe-gallery::-webkit-scrollbar {
        display: none;
    }
    .swipe-slide {
        flex: 0 0 100%;
        scroll-snap-align: start;
    }
    
    /* Custom scroll for tabs */
    .tabs-scroll {
        overflow-x: auto;
        white-space: nowrap;
        -webkit-overflow-scrolling: touch;
    }
    .tabs-scroll::-webkit-scrollbar {
        display: none;
    }
</style>

    <!-- Sticky Mobile Action Bar -->
    <div class="md:hidden fixed bottom-0 left-0 right-0 bg-white border-t shadow-[0_-4px_20px_rgba(0,0,0,0.08)] z-40 pb-safe">
        <div class="flex items-center p-4 gap-2">
            <div class="flex-1">
                <div class="flex items-center border rounded-xl overflow-hidden">
                    <button id="mobile-decrease-qty" class="px-4 py-3 text-xl text-gray-600 active:bg-gray-100 flex-1">−</button>
                    <span id="mobile-product-qty" class="px-4 py-3 bg-[#D4AF37] text-[#121212] font-bold text-center flex-1">1</span>
                    <button id="mobile-increase-qty" class="px-4 py-3 text-xl text-gray-600 active:bg-gray-100 flex-1">+</button>
                </div>
            </div>
            <button id="mobile-add-to-cart-btn" class="bg-[#D4AF37] text-[#121212] py-3 px-4 rounded-xl font-bold flex items-center justify-center gap-2 active:opacity-90 flex-1 btn-touch">
                <span class="material-symbols-outlined text-[20px]">shopping_cart</span>
                <span class="text-sm">Add</span>
            </button>
        </div>
    </div>

    <main class="container-fix py-4 md:py-8 pb-20 md:pb-10">
        <!-- Product Gallery Section -->
        <div class="mb-6 md:mb-12">
            <!-- Mobile Image Carousel -->
            <div class="md:hidden mb-6">
                <div class="swipe-gallery mb-4">
                    <div class="swipe-slide w-full">
                        <div class="bg-[#F7F7F5] rounded-2xl p-6 flex justify-center items-center h-[55vh] min-h-[300px] max-h-[400px]">
                            <img id="main-image-mobile" src="" alt="Main Product" class="w-full h-full object-contain img-zoom">
                        </div>
                    </div>
                    <div class="swipe-slide w-full">
                        <div class="bg-[#F7F7F5] rounded-2xl p-6 flex justify-center items-center h-[55vh] min-h-[300px] max-h-[400px]">
                            <img id="detail-image-mobile" src="" alt="Product Detail" class="w-full h-full object-contain img-zoom">
                        </div>
                    </div>
                    <div class="swipe-slide w-full">
                        <div class="bg-[#F7F7F5] rounded-2xl p-6 flex justify-center items-center h-[55vh] min-h-[300px] max-h-[400px]">
                            <img id="lifestyle-image-mobile" src="" alt="Lifestyle" class="w-full h-full object-contain img-zoom">
                        </div>
                    </div>
                </div>
                
                <!-- Carousel Dots -->
                <div class="flex justify-center gap-2">
                    <div class="w-2 h-2 bg-[#D4AF37] rounded-full"></div>
                    <div class="w-2 h-2 bg-gray-300 rounded-full"></div>
                    <div class="w-2 h-2 bg-gray-300 rounded-full"></div>
                </div>
                
                <!-- Wishlist Button Mobile -->
                <button id="mobile-wishlist-icon" class="absolute top-20 right-6 bg-white p-3 rounded-full shadow-lg active:scale-95 transition-transform">
                    <span class="material-symbols-outlined text-[20px] text-gray-400">favorite</span>
                </button>
            </div>

            <!-- Desktop Gallery -->
            <div class="hidden md:grid lg:grid-cols-2 gap-8">
                <div class="space-y-4">
                    <div class="bg-[#F7F7F5] rounded-2xl p-6 md:p-8 relative flex justify-center items-center h-[400px] md:h-[450px]">
                        <button id="wishlist-icon" class="absolute top-6 right-6 bg-white p-3 rounded-full shadow-lg hover:scale-105 transition-transform">
                            <span class="material-symbols-outlined text-[20px] text-gray-400">favorite</span>
                        </button>
                        <img id="main-image" src="" alt="Main Product" class="max-h-full max-w-full object-contain">
                    </div>
                    <div class="grid grid-cols-3 gap-3">
                        <div class="border-2 border-[#D4AF37] rounded-xl p-2 bg-[#F7F7F5] cursor-pointer active:scale-95 transition-transform"><img id="thumb-1" src="" class="h-20 w-full object-contain"></div>
                        <div class="border rounded-xl p-2 bg-gray-50 cursor-pointer hover:border-[#D4AF37] active:scale-95 transition-transform"><img id="thumb-2" src="" class="h-20 w-full object-contain"></div>
                        <div class="border rounded-xl p-2 bg-gray-50 cursor-pointer hover:border-[#D4AF37] active:scale-95 transition-transform"><img id="thumb-3" src="" class="h-20 w-full object-contain"></div>
                    </div>
                </div>

                <!-- Product Info -->
                <div class="lg:pl-6">
                    <div class="sticky top-24">
                        <div class="mb-4">
                            <div class="inline-flex items-center gap-2 bg-gray-100 px-3 py-1 rounded-full mb-3">
                                <span class="text-xs font-medium text-[#8C8C8C]">Best Seller</span>
                            </div>
                            <h1 id="product-name" class="text-2xl md:text-3xl font-bold mb-2">Loading...</h1>
                            <div class="flex items-center gap-2 mb-3 flex-wrap" id="header-rating-container">
                                <!-- Stars injected by JS -->
                                <span class="text-sm text-gray-500" id="header-review-count">...</span>
                                <span id="stock-status" class="text-sm font-bold px-2 py-1 rounded-full">...</span>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="flex items-center gap-3 mb-2">
                                <span id="product-price" class="text-2xl md:text-3xl font-bold text-[#D4AF37]">...</span>
                                <span id="product-original-price" class="text-xl text-gray-300 line-through hidden"></span>
                                <span id="product-discount" class="bg-red-100 text-red-600 px-2 py-1 rounded-lg text-xs font-bold hidden">Save ...</span>
                            </div>
                            <p id="product-description" class="text-[#8C8C8C] leading-relaxed text-sm">
                                Loading description...
                            </p>
                        </div>

                        <!-- Size Selector -->
                        <div class="mb-4">
                            <span class="font-bold block mb-2">Select Size</span>
                            <div class="flex flex-col sm:flex-row gap-2">
                                <button onclick="selectSize(this, '5 Seater')" class="size-btn border rounded-lg px-4 py-2 text-sm active:scale-95 transition-transform flex-1 hover:border-[#D4AF37]">5 Seater</button>
                                <button onclick="selectSize(this, '1 Seater')" class="size-btn bg-[#3A2E24] text-[#F7F7F5] rounded-lg px-4 py-2 text-sm active:scale-95 transition-transform flex-1 border border-[#3A2E24]">1 Seater</button>
                                <button onclick="selectSize(this, '3 Seater')" class="size-btn border rounded-lg px-4 py-2 text-sm active:scale-95 transition-transform flex-1 hover:border-[#D4AF37]">3 Seater</button>
                            </div>
                        </div>

                        <!-- Desktop Quantity & Actions -->
                        <div class="hidden md:block">
                            <div class="flex flex-col sm:flex-row items-center gap-3 mb-6">
                                <div class="flex items-center border rounded-xl overflow-hidden">
                                    <button id="decrease-qty" class="px-4 py-3 text-xl text-gray-600 hover:bg-gray-50 w-12">-</button>
                                    <span id="product-qty" class="px-4 py-3 bg-[#D4AF37] text-[#121212] font-bold text-center w-12">1</span>
                                    <button id="increase-qty" class="px-4 py-3 text-xl text-gray-600 hover:bg-gray-50 w-12">+</button>
                                </div>
                                <button id="add-to-cart-btn" class="bg-[#D4AF37] text-[#121212] flex-1 py-3 rounded-xl font-bold flex items-center justify-center gap-2 hover:bg-[#C9A24D] transition-colors btn-touch">
                                    <span class="material-symbols-outlined text-[20px]">shopping_cart</span> Add to Cart
                                </button>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <button id="view-ar-btn" class="bg-blue-600 text-white py-3 rounded-xl font-bold flex items-center justify-center gap-2 hover:bg-blue-700 transition-colors btn-touch">
                                    <span class="material-symbols-outlined text-[20px]">view_in_ar</span> View in AR
                                </button>
                                <button class="bg-[#F7F7F5] text-[#D4AF37] py-3 rounded-xl font-bold flex items-center justify-center gap-2 border border-[#D4AF37] hover:bg-[#D4AF37] hover:text-[#121212] transition-colors btn-touch">
                                    <span class="material-symbols-outlined text-[20px]">credit_card</span> Buy Now
                                </button>
                            </div>
                        </div>

                        <!-- Product Highlights -->
                        <div class="hidden md:grid grid-cols-2 gap-4 mt-6 pt-6 border-t">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-[#D4AF37] text-lg">local_shipping</span>
                                <div>
                                    <p class="font-medium text-xs">Free Shipping</p>
                                    <p class="text-xs text-gray-500">Over 50,000 CFA</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-[#D4AF37] text-lg">verified</span>
                                <div>
                                    <p class="font-medium text-xs">5-Year Warranty</p>
                                    <p class="text-xs text-gray-500">Quality Guaranteed</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile Product Info (Below Carousel) -->
        <div class="md:hidden mb-8 animate-slide-up">
            <div class="mb-4">
                <h1 id="mobile-product-name" class="text-xl font-bold mb-1">Loading...</h1>
                <div class="flex items-center gap-2 mb-3" id="mobile-header-rating-container">
                    <!-- Stars injected by JS -->
                    <span class="text-xs text-gray-500" id="mobile-header-review-count">...</span>
                    <span id="mobile-stock-status" class="text-xs font-bold ml-auto">...</span>
                </div>
            </div>

            <div class="mb-4">
                <div class="flex items-center gap-3 mb-1">
                    <span id="mobile-product-price" class="text-2xl font-bold text-[#D4AF37]">...</span>
                    <span id="mobile-product-original-price" class="text-lg text-gray-300 line-through hidden"></span>
                    <span id="mobile-product-discount" class="bg-red-100 text-red-600 px-2 py-1 rounded text-xs font-bold hidden">Save ...</span>
                </div>
                <p id="mobile-product-description" class="text-[#8C8C8C] leading-relaxed text-sm">
                    Loading description...
                </p>
            </div>

            <!-- Size Selector Mobile -->
            <div class="mb-6">
                <span class="font-bold block mb-2">Select Size</span>
                <div class="flex gap-2 overflow-x-auto pb-2 tabs-scroll">
                    <button class="border rounded-xl px-4 py-2 text-xs whitespace-nowrap active:scale-95 transition-transform hover:border-[#D4AF37]">5 Seater (10")</button>
                    <button class="bg-[#3A2E24] text-[#F7F7F5] rounded-xl px-4 py-2 text-xs whitespace-nowrap active:scale-95 transition-transform">1 Seater (10")</button>
                    <button class="border rounded-xl px-4 py-2 text-xs whitespace-nowrap active:scale-95 transition-transform hover:border-[#D4AF37]">3 Seater (10")</button>
                </div>
            </div>

            <!-- Mobile AR & Buy Buttons -->
            <div class="grid grid-cols-2 gap-3 mb-6">
                <button id="mobile-view-ar-btn" class="bg-blue-600 text-white py-3 rounded-xl font-bold flex items-center justify-center gap-2 active:bg-blue-700 transition-colors text-sm">
                    <span class="material-symbols-outlined text-[18px]">view_in_ar</span> View in AR
                </button>
                <button id="mobile-buy-now-btn" class="bg-[#F7F7F5] text-[#D4AF37] py-3 rounded-xl font-bold flex items-center justify-center gap-2 border border-[#D4AF37] active:bg-[#D4AF37] active:text-[#121212] text-sm">
                    <span class="material-symbols-outlined text-[18px]">credit_card</span> Buy Now
                </button>
            </div>

            <!-- Product Highlights Mobile -->
            <div class="grid grid-cols-2 gap-3 p-3 bg-gray-50 rounded-xl mb-8">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[#D4AF37] text-lg">local_shipping</span>
                    <div>
                        <p class="font-medium text-xs">Free Shipping</p>
                        <p class="text-xs text-gray-500">Over 50k</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[#D4AF37] text-lg">verified</span>
                    <div>
                        <p class="font-medium text-xs">5-Year Warranty</p>
                        <p class="text-xs text-gray-500">Guaranteed</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabs Navigation -->
        <div class="relative mb-6">
            <div class="tabs-scroll" id="product-tabs">
                <div class="inline-flex gap-4 min-w-full">
                    <button onclick="switchTab('description')" class="tab-btn text-sm font-medium px-2 py-3 whitespace-nowrap text-gray-500 hover:text-gray-900 transition-colors" data-tab="description">
                        Description
                    </button>
                    <button onclick="switchTab('specifications')" class="tab-btn text-sm font-medium px-2 py-3 whitespace-nowrap text-gray-500 hover:text-gray-900 transition-colors" data-tab="specifications">
                        Specifications
                    </button>
                    <button onclick="switchTab('reviews')" class="tab-btn text-sm font-medium px-2 py-3 whitespace-nowrap text-gray-500 hover:text-gray-900 transition-colors" data-tab="reviews">
                        Reviews (<span id="review-count-tab">0</span>)
                    </button>
                    <button onclick="switchTab('shipping')" class="tab-btn text-sm font-medium px-2 py-3 whitespace-nowrap text-gray-500 hover:text-gray-900 transition-colors" data-tab="shipping">
                        Shipping
                    </button>
                    <button onclick="switchTab('faq')" class="tab-btn text-sm font-medium px-2 py-3 whitespace-nowrap text-gray-500 hover:text-gray-900 transition-colors" data-tab="faq">
                        FAQ
                    </button>
                </div>
            </div>
            <div class="tab-indicator" id="tab-indicator"></div>
        </div>

        <!-- Tab Contents -->
        <div id="tab-contents" class="mb-8 md:mb-12">
            <!-- Description Tab -->
            <div id="content-description" class="tab-content animate-fade-in">
                <div class="grid md:grid-cols-2 gap-6 md:gap-8">
                    <div>
                        <h3 class="text-lg font-bold mb-2 md:mb-3 text-[#3A2E24]">Craftsmanship & Quality</h3>
                        <p id="desc-tab-text" class="text-[#8C8C8C] text-sm leading-relaxed mb-3 md:mb-4">
                            <!-- Description injected by JS -->
                        </p>
                        <ul class="text-sm text-[#8C8C8C] space-y-1 md:space-y-2 list-disc pl-4">
                            <li>Premium materials</li>
                            <li>Reinforced joinery for superior durability</li>
                            <li>Designed for both aesthetics and longevity</li>
                        </ul>
                    </div>
                    <div class="space-y-4 md:space-y-6">
                        <div>
                            <h3 class="text-lg font-bold mb-2 md:mb-3 text-[#3A2E24]">Perfect For Your Space</h3>
                            <p class="text-[#8C8C8C] text-sm leading-relaxed">
                                This versatile piece seamlessly complements various interior styles, from rustic farmhouse to modern minimalist. Its timeless design ensures it remains a cherished centerpiece for years to come.
                            </p>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold mb-2 md:mb-3 text-[#3A2E24]">Care Instructions</h3>
                            <ul class="text-sm text-[#8C8C8C] space-y-1">
                                <li class="flex items-start gap-2"><span class="text-[#D4AF37] mt-1">•</span> Wipe with a soft, damp cloth for daily cleaning</li>
                                <li class="flex items-start gap-2"><span class="text-[#D4AF37] mt-1">•</span> Avoid direct sunlight and extreme humidity</li>
                                <li class="flex items-start gap-2"><span class="text-[#D4AF37] mt-1">•</span> Use coasters for hot or cold items</li>
                                <li class="flex items-start gap-2"><span class="text-[#D4AF37] mt-1">•</span> Check and tighten hardware periodically</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Specifications Tab -->
            <div id="content-specifications" class="tab-content hidden animate-fade-in">
                <div>
                    <h3 class="text-lg font-bold mb-3 md:mb-4 text-[#3A2E24]">Technical Specifications</h3>
                    <div id="specs-container" class="border rounded-xl overflow-hidden">
                        <!-- Specs injected by JS -->
                    </div>
                </div>
            </div>

            <!-- Reviews Tab -->
            <div id="content-reviews" class="tab-content hidden animate-fade-in">
                <div class="grid lg:grid-cols-3 gap-4 md:gap-6 lg:gap-8">
                    <div class="lg:col-span-1">
                        <div class="bg-gray-50 p-4 rounded-xl mb-4">
                            <h3 id="avg-rating-display" class="text-2xl font-bold text-[#121212] mb-1">0.0</h3>
                            <div id="avg-rating-stars" class="flex text-orange-400 mb-1"></div>
                            <p id="total-reviews-display" class="text-xs text-gray-500">Based on 0 reviews</p>
                        </div>
                        
                        <form id="review-form" onsubmit="handleReviewSubmit(event)" class="border border-gray-200 p-4 rounded-xl">
                            <h4 class="font-bold mb-2 text-[#3A2E24]">Write a Review</h4>
                            <div class="mb-2">
                                <label class="block text-xs font-bold text-gray-700 mb-1 uppercase">Rating</label>
                                <div class="flex gap-1 text-gray-300 cursor-pointer" id="star-rating-input">
                                    <button type="button" onclick="setRating(1)" class="material-symbols-outlined text-lg hover:text-orange-400 transition-colors star-btn" style="font-variation-settings: 'FILL' 1;">star</button>
                                    <button type="button" onclick="setRating(2)" class="material-symbols-outlined text-lg hover:text-orange-400 transition-colors star-btn" style="font-variation-settings: 'FILL' 1;">star</button>
                                    <button type="button" onclick="setRating(3)" class="material-symbols-outlined text-lg hover:text-orange-400 transition-colors star-btn" style="font-variation-settings: 'FILL' 1;">star</button>
                                    <button type="button" onclick="setRating(4)" class="material-symbols-outlined text-lg hover:text-orange-400 transition-colors star-btn" style="font-variation-settings: 'FILL' 1;">star</button>
                                    <button type="button" onclick="setRating(5)" class="material-symbols-outlined text-lg hover:text-orange-400 transition-colors star-btn text-orange-400" style="font-variation-settings: 'FILL' 1;">star</button>
                                </div>
                                <input type="hidden" id="review-rating" value="5">
                            </div>
                            <div class="mb-3">
                                <label class="block text-xs font-bold text-gray-700 mb-1 uppercase">Review</label>
                                <textarea id="review-comment" required rows="3" class="w-full p-3 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#D4AF37]" placeholder="Share your thoughts..."></textarea>
                            </div>
                            <button type="submit" class="w-full bg-[#121212] text-[#F7F7F5] py-3 rounded-lg font-bold text-xs hover:bg-[#1A1A1A] transition-colors btn-touch">Submit Review</button>
                        </form>
                    </div>
                    
                    <div class="lg:col-span-2 space-y-3 md:space-y-4" id="reviews-list">
                        <!-- Reviews injected by JS -->
                        <p class="text-gray-500 text-sm">Loading reviews...</p>
                    </div>
                </div>
            </div>

            <!-- Shipping Tab -->
            <div id="content-shipping" class="tab-content hidden animate-fade-in">
                <div class="grid md:grid-cols-2 gap-4 md:gap-6">
                    <div>
                        <h3 class="text-lg font-bold mb-2 flex items-center gap-2 text-[#3A2E24]"><span class="material-symbols-outlined text-[#D4AF37] text-lg">local_shipping</span> Shipping Information</h3>
                        <p class="text-[#8C8C8C] text-sm mb-2">We offer reliable shipping options to ensure your furniture arrives safely and on time.</p>
                        <ul class="space-y-2 text-sm text-[#8C8C8C]">
                            <li class="flex justify-between border-b border-gray-100 pb-2"><span>Standard Delivery</span> <span class="font-bold">3-5 Days</span></li>
                            <li class="flex justify-between border-b border-gray-100 pb-2"><span>Express Delivery</span> <span class="font-bold">1-2 Days</span></li>
                            <li class="flex justify-between border-b border-gray-100 pb-2"><span>White Glove Service</span> <span class="font-bold">Scheduled</span></li>
                        </ul>
                        <p class="text-xs text-gray-500 mt-2">* Shipping costs are calculated at checkout based on your location and order size.</p>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold mb-2 flex items-center gap-2 text-[#3A2E24]"><span class="material-symbols-outlined text-[#D4AF37] text-lg">assignment_return</span> Returns Policy</h3>
                        <p class="text-[#8C8C8C] text-sm mb-2">We want you to love your purchase. If you're not completely satisfied, we're here to help.</p>
                        <ul class="list-disc pl-4 space-y-1 text-sm text-[#8C8C8C]">
                            <li><strong>30-Day Returns:</strong> You have 30 days from delivery to return items.</li>
                            <li><strong>Condition:</strong> Items must be in original condition and packaging.</li>
                            <li><strong>Free Returns:</strong> We cover return shipping for defective items.</li>
                            <li><strong>Easy Process:</strong> Start returns directly from your account.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- FAQ Tab -->
            <div id="content-faq" class="tab-content hidden animate-fade-in">
                <div class="space-y-2 md:space-y-3">
                    <div class="border border-gray-200 rounded-xl p-3 cursor-pointer hover:bg-gray-50 active:bg-gray-50 transition-colors" onclick="toggleFAQ(this)">
                        <div class="flex justify-between items-center">
                            <h4 class="font-bold text-sm text-[#3A2E24]">Does this product require assembly?</h4>
                            <span class="material-symbols-outlined icon text-gray-400 transition-transform duration-300">expand_more</span>
                        </div>
                        <p class="answer hidden text-gray-600 text-sm mt-2 pt-2 border-t border-gray-100">
                            Yes, minimal assembly is required. You will need to attach the legs to the tabletop. All necessary tools and instructions are included in the box.
                        </p>
                    </div>
                    <div class="border border-gray-200 rounded-xl p-3 cursor-pointer hover:bg-gray-50 active:bg-gray-50 transition-colors" onclick="toggleFAQ(this)">
                        <div class="flex justify-between items-center">
                            <h4 class="font-bold text-sm text-[#3A2E24]">How do I clean and maintain the wood?</h4>
                            <span class="material-symbols-outlined icon text-gray-400 transition-transform duration-300">expand_more</span>
                        </div>
                        <p class="answer hidden text-gray-600 text-sm mt-2 pt-2 border-t border-gray-100">
                            We recommend dusting regularly with a soft, dry cloth. For deeper cleaning, use a damp cloth with mild soap, then dry immediately. Avoid harsh chemicals.
                        </p>
                    </div>
                    <div class="border border-gray-200 rounded-xl p-3 cursor-pointer hover:bg-gray-50 active:bg-gray-50 transition-colors" onclick="toggleFAQ(this)">
                        <div class="flex justify-between items-center">
                            <h4 class="font-bold text-sm text-[#3A2E24]">Is the AR preview accurate to size?</h4>
                            <span class="material-symbols-outlined icon text-gray-400 transition-transform duration-300">expand_more</span>
                        </div>
                        <p class="answer hidden text-gray-600 text-sm mt-2 pt-2 border-t border-gray-100">
                            Yes! Our AR models are built to exact scale. When you view the product in your room using a compatible device, it appears true to size (within 98% accuracy).
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        <div class="mb-8 md:mb-12">
            <h2 class="text-lg md:text-xl font-bold mb-4 md:mb-6 text-[#3A2E24]">You May Also Like</h2>
            <div id="related-products" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-2 md:gap-3">
                <!-- Populated by JS -->
            </div>
        </div>
    </main>

<?php include 'footer.php'; ?>

<script>
    // Mobile-specific functions
    function toggleFAQ(element) {
        const answer = element.querySelector('.answer');
        const icon = element.querySelector('.icon');
        answer.classList.toggle('hidden');
        icon.style.transform = answer.classList.contains('hidden') ? 'rotate(0deg)' : 'rotate(180deg)';
    }

    function updateTabIndicator() {
        const activeTab = document.querySelector('.tab-btn.text-gray-900');
        if (!activeTab) return;
        const indicator = document.getElementById('tab-indicator');
        const tabRect = activeTab.getBoundingClientRect();
        const containerRect = activeTab.closest('.tabs-scroll').getBoundingClientRect();
        
        indicator.style.width = tabRect.width + 'px';
        indicator.style.left = (tabRect.left - containerRect.left) + 'px';
    }

    // Update indicator on load and resize
    window.addEventListener('load', updateTabIndicator);
    window.addEventListener('resize', updateTabIndicator);

    // Product Data
    let products = [];

    // State
    let currentProduct = null;
    let quantity = 1;
    let mobileQuantity = 1;
    let selectedSize = '1 Seater'; // Default

    function setupSwipeGallery() {
        const container = document.querySelector('.swipe-gallery');
        const slides = container.querySelectorAll('.swipe-slide');
        const dots = document.querySelectorAll('.swipe-gallery + .flex > div');
        
        let isSwiping = false;
        let startX = 0;
        let currentIndex = 0;
        
        container.addEventListener('touchstart', (e) => {
            isSwiping = true;
            startX = e.touches[0].clientX;
        });
        
        container.addEventListener('touchmove', (e) => {
            if (!isSwiping) return;
            e.preventDefault();
        });
        
        container.addEventListener('touchend', (e) => {
            if (!isSwiping) return;
            isSwiping = false;
            
            const endX = e.changedTouches[0].clientX;
            const diff = startX - endX;
            
            if (Math.abs(diff) > 50) {
                if (diff > 0 && currentIndex < slides.length - 1) {
                    currentIndex++;
                } else if (diff < 0 && currentIndex > 0) {
                    currentIndex--;
                }
                
                container.scrollTo({
                    left: currentIndex * container.offsetWidth,
                    behavior: 'smooth'
                });
                
                // Update dots (using new gold color)
                dots.forEach((dot, index) => {
                    dot.classList.toggle('bg-[#D4AF37]', index === currentIndex);
                    dot.classList.toggle('bg-gray-300', index !== currentIndex);
                });
            }
        });
    }

    function switchTab(tabName) {
        // Hide all contents
        document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
        document.getElementById('content-' + tabName).classList.remove('hidden');

        // Update buttons
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('text-gray-900');
            btn.classList.add('text-gray-500');
        });
        
        const activeBtn = document.querySelector(`.tab-btn[data-tab="${tabName}"]`);
        if(activeBtn) {
            activeBtn.classList.add('text-gray-900');
            activeBtn.classList.remove('text-gray-500');
        }
        
        updateTabIndicator();
    }

    function setRating(rating) {
        document.getElementById('review-rating').value = rating;
        const stars = document.querySelectorAll('.star-btn');
        stars.forEach((star, index) => {
            if (index < rating) {
                star.classList.add('text-orange-400');
            } else {
                star.classList.remove('text-orange-400');
            }
        });
    }

    function selectSize(btn, size) {
        selectedSize = size;
        document.querySelectorAll('.size-btn').forEach(b => {
            b.className = 'size-btn border rounded-lg px-4 py-2 text-sm active:scale-95 transition-transform flex-1 hover:border-[#D4AF37] text-gray-600';
        });
        // Highlight selected
        btn.className = 'size-btn bg-[#3A2E24] text-[#F7F7F5] rounded-lg px-4 py-2 text-sm active:scale-95 transition-transform flex-1 border border-[#3A2E24]';
    }

    function handleReviewSubmit(e) {
        e.preventDefault();
        
        // Check if user is logged in (using global variable from footer.php if available, or assume false)
        // Note: footer.php defines isLoggedIn but it's local to its script block unless we made it global.
        // Since they are in separate script blocks, they share global scope.
        
        if (typeof isLoggedIn !== 'undefined' && (!isLoggedIn || !currentUser)) {
            showNotification('Please login to submit a review', 'info');
            return;
        }

        // Mock user if not logged in for demo purposes, or enforce login
        const name = (typeof currentUser !== 'undefined' && currentUser) ? currentUser.name : "Guest User";
        
        const comment = document.getElementById('review-comment').value;
        const rating = document.getElementById('review-rating').value;
        const initials = name.split(' ').map(n => n[0]).join('').toUpperCase().substring(0, 2);
        
        fetch('api_reviews.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                product_id: currentProduct.id,
                rating: rating,
                comment: comment
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                showNotification('Review submitted successfully!');
                document.getElementById('review-form').reset();
                setRating(5);
                fetchAndRenderReviews(); // Reload reviews
            } else {
                throw new Error(data.message || 'Failed to submit review');
            }
        })
        .catch(handleApiError);
    }

    document.addEventListener('DOMContentLoaded', () => {
        const urlParams = new URLSearchParams(window.location.search);
        const productId = parseInt(urlParams.get('id'));

        if (!productId) {
            // Fallback or redirect if no ID is provided
            window.location.href = 'shop.php';
            return;
        }

        // Fetch specific product details
        fetch(`api_products.php?id=${productId}`)
            .then(res => res.json())
            .then(data => {
                if (data && data.length > 0) {
                    currentProduct = data[0];
                    renderProductDetails();
                    renderSpecifications();
                    fetchAndRenderReviews();
                    setupEventListeners();
                    setupSwipeGallery();
                    updateTabIndicator();

                    // Fetch related products based on category
                    if (currentProduct.category_slug) {
                        fetch(`api_products.php?category=${currentProduct.category_slug}&limit=7`)
                            .then(res => res.json())
                            .then(relatedData => {
                                products = relatedData; // Update global products for related logic
                                renderRelatedProducts();
                            });
                    }
                } else {
                    // Product not found
                    document.querySelector('main').innerHTML = '<div class="text-center py-20"><h2 class="text-2xl font-bold">Product not found</h2><a href="shop.php" class="text-gold hover:underline mt-4 block">Return to Shop</a></div>';
                }
            })
            .catch(handleApiError);
    });

    function renderProductDetails() {
        document.title = `HomFit - ${currentProduct.name}`;
        
        // Desktop images
        const mainImage = currentProduct.image;
        const fallbackImage = 'https://placehold.co/600x600?text=No+Image';
        
        document.getElementById('main-image').onerror = function() { this.src = fallbackImage; };
        document.getElementById('main-image').src = mainImage;
        
        document.getElementById('thumb-1').src = mainImage;
        document.getElementById('thumb-2').src = mainImage;
        document.getElementById('thumb-3').src = mainImage;
        
        // Mobile images
        document.getElementById('main-image-mobile').onerror = function() { this.src = fallbackImage; };
        document.getElementById('main-image-mobile').src = mainImage;
        document.getElementById('detail-image-mobile').src = mainImage;
        document.getElementById('lifestyle-image-mobile').src = mainImage;
        
        // Desktop info
        document.getElementById('product-name').textContent = currentProduct.name;
        document.getElementById('product-price').textContent = formatPrice(currentProduct.price);
        
        // Mobile info
        document.getElementById('mobile-product-name').textContent = currentProduct.name;
        document.getElementById('mobile-product-price').textContent = formatPrice(currentProduct.price);
        document.getElementById('mobile-product-description').textContent = currentProduct.description || 'No description available.';
        
        // Stock Status
        const stockStatus = document.getElementById('stock-status');
        const mobileStockStatus = document.getElementById('mobile-stock-status');
        
        if (currentProduct.stock > 0) {
            stockStatus.textContent = 'In Stock';
            stockStatus.className = 'text-sm text-green-600 font-bold px-2 py-1 bg-green-50 rounded-full';
            mobileStockStatus.textContent = 'In Stock';
            mobileStockStatus.className = 'text-xs text-green-600 font-bold ml-auto';
        } else {
            stockStatus.textContent = 'Out of Stock';
            stockStatus.className = 'text-sm text-red-600 font-bold px-2 py-1 bg-red-50 rounded-full';
            mobileStockStatus.textContent = 'Out of Stock';
            mobileStockStatus.className = 'text-xs text-red-600 font-bold ml-auto';
        }
        
        if (currentProduct.discount > 0) {
            const originalPrice = document.getElementById('product-original-price');
            const discountBadge = document.getElementById('product-discount');
            const mobileOriginalPrice = document.getElementById('mobile-product-original-price');
            const mobileDiscountBadge = document.getElementById('mobile-product-discount');
            
            // Desktop
            originalPrice.textContent = formatPrice(currentProduct.original_price);
            originalPrice.classList.remove('hidden');
            discountBadge.textContent = `Save ${currentProduct.discount}%`;
            discountBadge.classList.remove('hidden');
            
            // Mobile
            mobileOriginalPrice.textContent = formatPrice(currentProduct.original_price);
            mobileOriginalPrice.classList.remove('hidden');
            mobileDiscountBadge.textContent = `Save ${currentProduct.discount}%`;
            mobileDiscountBadge.classList.remove('hidden');
        }

        document.getElementById('product-description').textContent = currentProduct.description || 'No description available.';
        document.getElementById('desc-tab-text').textContent = currentProduct.description || 'No description available.';
        
        // Update wishlist icon state
        const wishlistIcon = document.getElementById('wishlist-icon');
        const mobileWishlistIcon = document.getElementById('mobile-wishlist-icon');
        
        // Check if item is in wishlist (using global wishlistItems from footer.php)
        if (typeof wishlistItems !== 'undefined' && wishlistItems.some(item => item.id === currentProduct.id)) {
            wishlistIcon.classList.add('text-red-500');
            wishlistIcon.classList.remove('text-gray-400');
            wishlistIcon.style.fontVariationSettings = "'FILL' 1";
            
            mobileWishlistIcon.classList.add('text-red-500');
            mobileWishlistIcon.classList.remove('text-gray-400');
            mobileWishlistIcon.querySelector('span').style.fontVariationSettings = "'FILL' 1";
        }

        // AR Button State
        const arBtn = document.getElementById('view-ar-btn');
        const mobileArBtn = document.getElementById('mobile-view-ar-btn');
        
        if (currentProduct.ar_enabled) {
            if(arBtn) {
                arBtn.disabled = false;
                arBtn.classList.remove('opacity-50', 'cursor-not-allowed', 'bg-gray-400');
                arBtn.classList.add('bg-blue-600', 'hover:bg-blue-700');
                arBtn.innerHTML = '<span class="material-symbols-outlined text-[20px]">view_in_ar</span> View in AR';
            }
            if(mobileArBtn) {
                mobileArBtn.disabled = false;
                mobileArBtn.classList.remove('opacity-50', 'cursor-not-allowed', 'bg-gray-400');
                mobileArBtn.classList.add('bg-blue-600');
                mobileArBtn.innerHTML = '<span class="material-symbols-outlined text-[18px]">view_in_ar</span> View in AR';
            }
        } else {
            if(arBtn) {
                arBtn.disabled = true;
                arBtn.classList.remove('bg-blue-600', 'hover:bg-blue-700');
                arBtn.classList.add('opacity-50', 'cursor-not-allowed', 'bg-gray-400');
                arBtn.innerHTML = '<span class="material-symbols-outlined text-[20px]">view_in_ar_off</span> No AR Model';
            }
            if(mobileArBtn) {
                mobileArBtn.disabled = true;
                mobileArBtn.classList.remove('bg-blue-600');
                mobileArBtn.classList.add('opacity-50', 'cursor-not-allowed', 'bg-gray-400');
                mobileArBtn.innerHTML = '<span class="material-symbols-outlined text-[18px]">view_in_ar_off</span> No AR';
            }
        }
    }

    function renderSpecifications() {
        const container = document.getElementById('specs-container');
        const specs = [
            { label: 'Material', value: currentProduct.material || 'N/A' },
            { label: 'Dimensions', value: currentProduct.dimensions || 'N/A' },
            { label: 'Category', value: currentProduct.category_name || 'General' },
            { label: 'Stock', value: currentProduct.stock > 0 ? `${currentProduct.stock} units` : 'Out of Stock' },
            // Static fallbacks for fields not in DB yet
            { label: 'Assembly', value: 'Partial assembly required' },
            { label: 'Warranty', value: '1-Year Standard Warranty' }
        ];

        let html = `
            <div class="grid grid-cols-3 border-b bg-gray-50 p-3 text-sm font-bold text-gray-700">
                <div class="col-span-1">Feature</div>
                <div class="col-span-2">Details</div>
            </div>
        `;

        specs.forEach(spec => {
            html += `
                <div class="grid grid-cols-3 border-b p-3 text-sm last:border-0">
                    <div class="col-span-1 font-medium text-gray-600">${spec.label}</div>
                    <div class="col-span-2 text-gray-800">${spec.value}</div>
                </div>
            `;
        });

        container.innerHTML = html;
    }

    function fetchAndRenderReviews() {
        fetch(`api_reviews.php?product_id=${currentProduct.id}`)
            .then(res => res.json())
            .then(reviews => {
                const list = document.getElementById('reviews-list');
                const countTab = document.getElementById('review-count-tab');
                const totalDisplay = document.getElementById('total-reviews-display');
                const avgDisplay = document.getElementById('avg-rating-display');
                const avgStars = document.getElementById('avg-rating-stars');
                
                // Header elements
                const headerCount = document.getElementById('header-review-count');
                const mobileHeaderCount = document.getElementById('mobile-header-review-count');
                const headerRatingContainer = document.getElementById('header-rating-container');
                const mobileHeaderRatingContainer = document.getElementById('mobile-header-rating-container');

                if (reviews.length === 0) {
                    list.innerHTML = '<p class="text-gray-500 text-sm italic">No reviews yet. Be the first to review!</p>';
                    countTab.textContent = '0';
                    totalDisplay.textContent = 'Based on 0 reviews';
                    avgDisplay.textContent = '0.0';
                    avgStars.innerHTML = generateStars(0);
                    
                    headerCount.textContent = '0 Reviews';
                    mobileHeaderCount.textContent = '0 Reviews';
                    // Insert stars at start of container
                    if(headerRatingContainer.querySelector('.flex')) headerRatingContainer.querySelector('.flex').remove();
                    if(mobileHeaderRatingContainer.querySelector('.flex')) mobileHeaderRatingContainer.querySelector('.flex').remove();
                    headerRatingContainer.insertAdjacentHTML('afterbegin', `<div class="flex text-orange-400">${generateStars(0)}</div>`);
                    mobileHeaderRatingContainer.insertAdjacentHTML('afterbegin', `<div class="flex text-orange-400">${generateStars(0)}</div>`);
                    return;
                }

                // Calculate Average
                const totalRating = reviews.reduce((sum, r) => sum + parseInt(r.rating), 0);
                const avg = (totalRating / reviews.length).toFixed(1);

                // Update UI
                countTab.textContent = reviews.length;
                totalDisplay.textContent = `Based on ${reviews.length} reviews`;
                avgDisplay.textContent = avg;
                avgStars.innerHTML = generateStars(avg);
                
                headerCount.textContent = `${avg} (${reviews.length} Reviews)`;
                mobileHeaderCount.textContent = `${avg} (${reviews.length})`;
                
                if(headerRatingContainer.querySelector('.flex')) headerRatingContainer.querySelector('.flex').remove();
                if(mobileHeaderRatingContainer.querySelector('.flex')) mobileHeaderRatingContainer.querySelector('.flex').remove();
                headerRatingContainer.insertAdjacentHTML('afterbegin', `<div class="flex text-orange-400">${generateStars(avg)}</div>`);
                mobileHeaderRatingContainer.insertAdjacentHTML('afterbegin', `<div class="flex text-orange-400">${generateStars(avg)}</div>`);

                // Render List
                list.innerHTML = reviews.map(r => `
                    <div class="border-b border-gray-100 pb-3 md:pb-4">
                        <div class="flex justify-between items-start mb-1">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center overflow-hidden">
                                    ${r.profile_image && r.profile_image !== 'default-avatar.png' ? `<img src="${r.profile_image}" class="w-full h-full object-cover">` : `<span class="text-gray-600 font-bold text-xs">${r.user_name.substring(0,2).toUpperCase()}</span>`}
                                </div>
                                <div>
                                    <h5 class="font-bold text-sm">${r.user_name}</h5>
                                    <div class="flex text-orange-400 text-xs">
                                        ${generateStars(r.rating)}
                                    </div>
                                </div>
                            </div>
                            <span class="text-xs text-gray-400">${new Date(r.created_at).toLocaleDateString()}</span>
                        </div>
                        <p class="text-gray-600 text-sm leading-relaxed">${r.comment}</p>
                    </div>
                `).join('');
            });
    }

    function generateStars(rating) {
        let stars = '';
        for (let i = 1; i <= 5; i++) {
            if (i <= rating) {
                stars += '<span class="material-symbols-outlined text-xs" style="font-variation-settings: \'FILL\' 1;">star</span>';
            } else if (i - 0.5 <= rating) {
                stars += '<span class="material-symbols-outlined text-xs" style="font-variation-settings: \'FILL\' 1;">star_half</span>';
            } else {
                stars += '<span class="material-symbols-outlined text-gray-300 text-xs" style="font-variation-settings: \'FILL\' 1;">star</span>';
            }
        }
        return stars;
    }

    function renderRelatedProducts() {
        const container = document.getElementById('related-products');
        // Get 6 random products excluding current
        const related = products
            .filter(p => p.id !== currentProduct.id)
            .sort(() => 0.5 - Math.random())
            .slice(0, 6);

        container.innerHTML = related.map(p => `
            <a href="product.php?id=${p.id}" class="relative bg-gray-100 rounded-lg p-3 h-24 flex items-center justify-center hover:shadow transition-shadow group active:scale-95">
                <img src="${p.image}" class="max-h-full object-contain group-hover:scale-110 transition-transform duration-300">
                ${p.ar_enabled 
                    ? `<div class="absolute top-1 left-1 bg-[#D4AF37] text-[#121212] text-[7px] px-1.5 py-0.5 rounded-full flex items-center gap-0.5"><span class="material-symbols-outlined text-[9px]">view_in_ar</span> AR</div>`
                    : `<div class="absolute top-1 left-1 bg-gray-400 text-white text-[7px] px-1.5 py-0.5 rounded-full flex items-center gap-0.5"><span class="material-symbols-outlined text-[9px]">view_in_ar</span> No AR</div>`
                }
            </a>
        `).join('');
    }

    function setupEventListeners() {
        // Desktop Quantity controls
        document.getElementById('decrease-qty')?.addEventListener('click', () => {
            if (quantity > 1) {
                quantity--;
                document.getElementById('product-qty').textContent = quantity;
            }
        });
        
        document.getElementById('increase-qty')?.addEventListener('click', () => {
            quantity++;
            document.getElementById('product-qty').textContent = quantity;
        });

        // Mobile Quantity controls
        document.getElementById('mobile-decrease-qty').addEventListener('click', () => {
            if (mobileQuantity > 1) {
                mobileQuantity--;
                document.getElementById('mobile-product-qty').textContent = mobileQuantity;
            }
        });
        
        document.getElementById('mobile-increase-qty').addEventListener('click', () => {
            mobileQuantity++;
            document.getElementById('mobile-product-qty').textContent = mobileQuantity;
        });

        // Add to Cart (Desktop)
        document.getElementById('add-to-cart-btn')?.addEventListener('click', () => {
            addToCart(quantity);
        });

        // Add to Cart (Mobile)
        document.getElementById('mobile-add-to-cart-btn').addEventListener('click', () => {
            addToCart(mobileQuantity);
        });

        // View in AR
        document.getElementById('view-ar-btn')?.addEventListener('click', () => {
            openARModal(currentProduct.id);
        });

        document.getElementById('mobile-view-ar-btn').addEventListener('click', () => {
            openARModal(currentProduct.id);
        });

        // Buy Now
        document.getElementById('mobile-buy-now-btn').addEventListener('click', () => {
            addToCart(1);
            showNotification('Proceeding to checkout...', 'info');
        });

        // Add to Wishlist (Desktop)
        document.getElementById('wishlist-icon')?.addEventListener('click', toggleWishlist);

        // Add to Wishlist (Mobile)
        document.getElementById('mobile-wishlist-icon').addEventListener('click', toggleWishlist);
    }

    function addToCart(qty) {
        // Use global cartItems from footer.php
        const existingItem = cartItems.find(item => item.id === currentProduct.id && item.size === selectedSize);
        if (existingItem) {
            existingItem.quantity += qty;
        } else {
            cartItems.push({ ...currentProduct, quantity: qty, size: selectedSize, name: `${currentProduct.name} (${selectedSize})` });
        }
        saveCart(); 
    }

    function toggleWishlist() {
        if (!currentProduct) return;

        const icon = document.getElementById('wishlist-icon');
        const mobileIcon = document.getElementById('mobile-wishlist-icon');
        const existingIndex = wishlistItems.findIndex(item => item.id === currentProduct.id);

        if (existingIndex !== -1) {
            wishlistItems.splice(existingIndex, 1);
            if (icon) {
                icon.classList.remove('text-red-500');
                icon.classList.add('text-gray-400');
                icon.style.fontVariationSettings = "'FILL' 0";
            }
            
            mobileIcon.classList.remove('text-red-500');
            mobileIcon.classList.add('text-gray-400');
            mobileIcon.querySelector('span').style.fontVariationSettings = "'FILL' 0";
            showNotification(`${currentProduct.name} removed from wishlist`, 'info');
        } else {
            wishlistItems.push(currentProduct);
            if (icon) {
                icon.classList.add('text-red-500');
                icon.classList.remove('text-gray-400');
                icon.style.fontVariationSettings = "'FILL' 1";
            }
            
            mobileIcon.classList.add('text-red-500');
            mobileIcon.classList.remove('text-gray-400');
            mobileIcon.querySelector('span').style.fontVariationSettings = "'FILL' 1";
            showNotification(`Added ${currentProduct.name} to wishlist`);
        }
        // saveWishlist(); // Removed
        updateWishlistCount(); // From footer.php
    }
</script>