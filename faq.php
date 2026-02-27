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
                            <span class="text-gray-700 font-medium">FAQ</span>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- FAQ Section -->
    <section class="py-16 px-4 md:px-16 bg-white">
        <div class="container mx-auto max-w-4xl">
            <div class="text-center mb-12">
                <h1 class="text-3xl md:text-4xl font-bold serif mb-4 text-[#3A2E24]">Frequently Asked Questions</h1>
                <p class="text-[#8C8C8C]">Find answers to common questions about our products, shipping, and AR technology.</p>
            </div>

            <div class="space-y-6">
                <!-- Category: AR Technology -->
                <div class="border border-gray-200 rounded-2xl overflow-hidden">
                    <button class="w-full flex justify-between items-center p-6 bg-white hover:bg-gray-50 transition-colors text-left focus:outline-none" onclick="toggleCategory(this)">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 bg-[#D4AF37]/10 rounded-full flex items-center justify-center text-[#D4AF37]">
                                <span class="material-symbols-outlined">view_in_ar</span>
                            </div>
                            <h2 class="text-xl font-bold text-[#3A2E24]">AR Technology</h2>
                        </div>
                        <span class="material-symbols-outlined text-gray-400 transition-transform duration-300 category-icon">expand_more</span>
                    </button>
                    
                    <div class="category-content hidden border-t border-gray-100 bg-[#F9F9F9] p-4 space-y-3">
                        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
                            <button class="w-full flex justify-between items-center p-4 hover:bg-gray-50 transition-colors text-left focus:outline-none" onclick="toggleAccordion(this)">
                                <span class="font-bold text-[#3A2E24] text-sm">How does the AR feature work?</span>
                                <span class="material-symbols-outlined text-gray-400 transition-transform duration-300 text-sm">expand_more</span>
                            </button>
                            <div class="hidden p-4 text-gray-600 text-sm leading-relaxed border-t border-gray-100">
                                Our Augmented Reality (AR) feature allows you to visualize furniture in your own space using your smartphone or tablet. Simply click the "View in AR" button on any product page, scan your room with your camera, and place the 3D model.
                                <div class="mt-4 pt-4 border-t border-gray-50 flex items-center gap-4" id="vote-container-faq-ar-1">
                                    <span class="text-xs text-gray-400">Was this helpful?</span>
                                    <button onclick="voteFaq('faq-ar-1', 'yes')" class="text-xs flex items-center gap-1 text-gray-500 hover:text-green-600 transition-colors"><span class="material-symbols-outlined text-sm">thumb_up</span> Yes</button>
                                    <button onclick="voteFaq('faq-ar-1', 'no')" class="text-xs flex items-center gap-1 text-gray-500 hover:text-red-500 transition-colors"><span class="material-symbols-outlined text-sm">thumb_down</span> No</button>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
                            <button class="w-full flex justify-between items-center p-4 hover:bg-gray-50 transition-colors text-left focus:outline-none" onclick="toggleAccordion(this)">
                                <span class="font-bold text-[#3A2E24] text-sm">What devices support AR?</span>
                                <span class="material-symbols-outlined text-gray-400 transition-transform duration-300 text-sm">expand_more</span>
                            </button>
                            <div class="hidden p-4 text-gray-600 text-sm leading-relaxed border-t border-gray-100">
                                Our AR technology works on most modern smartphones and tablets. For iOS, you need an iPhone 6S or newer running iOS 11+. For Android, you need a device that supports ARCore.
                                <div class="mt-4 pt-4 border-t border-gray-50 flex items-center gap-4" id="vote-container-faq-ar-2">
                                    <span class="text-xs text-gray-400">Was this helpful?</span>
                                    <button onclick="voteFaq('faq-ar-2', 'yes')" class="text-xs flex items-center gap-1 text-gray-500 hover:text-green-600 transition-colors"><span class="material-symbols-outlined text-sm">thumb_up</span> Yes</button>
                                    <button onclick="voteFaq('faq-ar-2', 'no')" class="text-xs flex items-center gap-1 text-gray-500 hover:text-red-500 transition-colors"><span class="material-symbols-outlined text-sm">thumb_down</span> No</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Category: Shipping & Returns -->
                <div class="border border-gray-200 rounded-2xl overflow-hidden">
                    <button class="w-full flex justify-between items-center p-6 bg-white hover:bg-gray-50 transition-colors text-left focus:outline-none" onclick="toggleCategory(this)">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 bg-[#D4AF37]/10 rounded-full flex items-center justify-center text-[#D4AF37]">
                                <span class="material-symbols-outlined">local_shipping</span>
                            </div>
                            <h2 class="text-xl font-bold text-[#3A2E24]">Shipping & Returns</h2>
                        </div>
                        <span class="material-symbols-outlined text-gray-400 transition-transform duration-300 category-icon">expand_more</span>
                    </button>
                    
                    <div class="category-content hidden border-t border-gray-100 bg-[#F9F9F9] p-4 space-y-3">
                        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
                            <button class="w-full flex justify-between items-center p-4 hover:bg-gray-50 transition-colors text-left focus:outline-none" onclick="toggleAccordion(this)">
                                <span class="font-bold text-[#3A2E24] text-sm">Do you offer free shipping?</span>
                                <span class="material-symbols-outlined text-gray-400 transition-transform duration-300 text-sm">expand_more</span>
                            </button>
                            <div class="hidden p-4 text-gray-600 text-sm leading-relaxed border-t border-gray-100">
                                Yes, we offer free standard shipping on all orders over 50,000 FCFA within major cities. For orders below this amount, shipping costs are calculated at checkout.
                                <div class="mt-4 pt-4 border-t border-gray-50 flex items-center gap-4" id="vote-container-faq-ship-1">
                                    <span class="text-xs text-gray-400">Was this helpful?</span>
                                    <button onclick="voteFaq('faq-ship-1', 'yes')" class="text-xs flex items-center gap-1 text-gray-500 hover:text-green-600 transition-colors"><span class="material-symbols-outlined text-sm">thumb_up</span> Yes</button>
                                    <button onclick="voteFaq('faq-ship-1', 'no')" class="text-xs flex items-center gap-1 text-gray-500 hover:text-red-500 transition-colors"><span class="material-symbols-outlined text-sm">thumb_down</span> No</button>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
                            <button class="w-full flex justify-between items-center p-4 hover:bg-gray-50 transition-colors text-left focus:outline-none" onclick="toggleAccordion(this)">
                                <span class="font-bold text-[#3A2E24] text-sm">What is your return policy?</span>
                                <span class="material-symbols-outlined text-gray-400 transition-transform duration-300 text-sm">expand_more</span>
                            </button>
                            <div class="hidden p-4 text-gray-600 text-sm leading-relaxed border-t border-gray-100">
                                We want you to love your purchase. If you're not completely satisfied, you can return eligible items within 30 days of delivery.
                                <div class="mt-4 pt-4 border-t border-gray-50 flex items-center gap-4" id="vote-container-faq-ship-2">
                                    <span class="text-xs text-gray-400">Was this helpful?</span>
                                    <button onclick="voteFaq('faq-ship-2', 'yes')" class="text-xs flex items-center gap-1 text-gray-500 hover:text-green-600 transition-colors"><span class="material-symbols-outlined text-sm">thumb_up</span> Yes</button>
                                    <button onclick="voteFaq('faq-ship-2', 'no')" class="text-xs flex items-center gap-1 text-gray-500 hover:text-red-500 transition-colors"><span class="material-symbols-outlined text-sm">thumb_down</span> No</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Category: Product Information -->
                <div class="border border-gray-200 rounded-2xl overflow-hidden">
                    <button class="w-full flex justify-between items-center p-6 bg-white hover:bg-gray-50 transition-colors text-left focus:outline-none" onclick="toggleCategory(this)">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 bg-[#D4AF37]/10 rounded-full flex items-center justify-center text-[#D4AF37]">
                                <span class="material-symbols-outlined">inventory_2</span>
                            </div>
                            <h2 class="text-xl font-bold text-[#3A2E24]">Product Information</h2>
                        </div>
                        <span class="material-symbols-outlined text-gray-400 transition-transform duration-300 category-icon">expand_more</span>
                    </button>
                    
                    <div class="category-content hidden border-t border-gray-100 bg-[#F9F9F9] p-4 space-y-3">
                        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
                            <button class="w-full flex justify-between items-center p-4 hover:bg-gray-50 transition-colors text-left focus:outline-none" onclick="toggleAccordion(this)">
                                <span class="font-bold text-[#3A2E24] text-sm">Do products require assembly?</span>
                                <span class="material-symbols-outlined text-gray-400 transition-transform duration-300 text-sm">expand_more</span>
                            </button>
                            <div class="hidden p-4 text-gray-600 text-sm leading-relaxed border-t border-gray-100">
                                Some of our larger furniture items may require minimal assembly, such as attaching legs. All necessary tools and clear instructions are included in the box.
                                <div class="mt-4 pt-4 border-t border-gray-50 flex items-center gap-4" id="vote-container-faq-prod-1">
                                    <span class="text-xs text-gray-400">Was this helpful?</span>
                                    <button onclick="voteFaq('faq-prod-1', 'yes')" class="text-xs flex items-center gap-1 text-gray-500 hover:text-green-600 transition-colors"><span class="material-symbols-outlined text-sm">thumb_up</span> Yes</button>
                                    <button onclick="voteFaq('faq-prod-1', 'no')" class="text-xs flex items-center gap-1 text-gray-500 hover:text-red-500 transition-colors"><span class="material-symbols-outlined text-sm">thumb_down</span> No</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="mt-12 text-center bg-[#F7F7F5] p-8 rounded-2xl">
                <h3 class="font-bold text-lg mb-2 text-[#3A2E24]">Still have questions?</h3>
                <p class="text-[#8C8C8C] text-sm mb-6">Can't find the answer you're looking for? Please chat to our friendly team.</p>
                <a href="contact.php" class="inline-block bg-[#D4AF37] hover:bg-[#C9A24D] text-[#121212] px-8 py-3 rounded-full font-bold uppercase text-xs tracking-widest transition-colors">
                    Contact Support
                </a>
            </div>
        </div>
    </section>

<?php include 'footer.php'; ?>

<script>
    function toggleCategory(button) {
        const content = button.nextElementSibling;
        const icon = button.querySelector('.category-icon');
        
        content.classList.toggle('hidden');
        
        if (content.classList.contains('hidden')) {
            icon.style.transform = 'rotate(0deg)';
        } else {
            icon.style.transform = 'rotate(180deg)';
        }
    }

    function toggleAccordion(button) {
        const content = button.nextElementSibling;
        const icon = button.querySelector('.material-symbols-outlined:last-child');
        
        content.classList.toggle('hidden');
        
        if (content.classList.contains('hidden')) {
            icon.style.transform = 'rotate(0deg)';
        } else {
            icon.style.transform = 'rotate(180deg)';
        }
    }

    function voteFaq(faqId, vote) {
        const container = document.getElementById(`vote-container-${faqId}`);
        
        fetch('api_public.php?action=vote_faq', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ faq_id: faqId, vote: vote })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                container.innerHTML = `<span class="text-xs text-green-600 font-bold flex items-center gap-1"><span class="material-symbols-outlined text-sm">check_circle</span> Thank you for your feedback!</span>`;
            }
        })
        .catch(err => console.error('Error voting:', err));
    }
</script>