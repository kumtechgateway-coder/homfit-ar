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
                            <span class="text-gray-700 font-medium">About Us</span>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- The Story Section -->
    <section class="py-20 px-4 md:px-16 bg-white">
        <div class="container mx-auto">
            <div class="flex flex-col md:flex-row gap-16 items-center">
                <div class="md:w-1/2 scroll-animate fade-in-left">
                    <div class="relative">
                        <img id="about-story-image" src="images/workshop.jpg" onerror="this.src='https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&q=80&w=2070'" class="rounded-2xl shadow-2xl w-full bg-gray-100 h-64 md:h-80 object-cover" alt="Our Workshop">
                        <div class="absolute -bottom-6 -right-6 bg-gold text-white p-8 rounded-xl hidden md:block shadow-xl">
                            <p id="about-story-stat" class="text-4xl font-bold mb-1">...</p>
                            <p class="text-sm uppercase tracking-wider">Homes Transformed</p>
                        </div>
                    </div>
                </div>
                <div class="md:w-1/2 scroll-animate fade-in-right">
                    <h2 class="text-gold font-bold tracking-widest text-xs mb-2 uppercase">OUR JOURNEY</h2>
                    <h3 id="about-story-title" class="text-4xl font-bold mb-6 text-gray-900">Loading...</h3>
                    <div id="about-story-content" class="text-gray-600 leading-relaxed space-y-6">
                        <p>Loading content...</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section (Animated) -->
    <section class="py-16 bg-dark-section text-white">
        <div class="container mx-auto px-4 md:px-16">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center divide-x divide-gray-700">
                <div class="scroll-animate">
                    <span id="stat-founded" class="block text-4xl md:text-5xl font-bold text-gold mb-2 stat-number" data-count="0">0</span>
                    <span class="text-xs uppercase tracking-widest text-gray-400">Founded</span>
                </div>
                <div class="scroll-animate delay-100">
                    <span id="stat-artisans" class="block text-4xl md:text-5xl font-bold text-gold mb-2 stat-number" data-count="0">0</span>
                    <span class="text-xs uppercase tracking-widest text-gray-400">Artisans</span>
                </div>
                <div class="scroll-animate delay-200">
                    <span id="stat-products" class="block text-4xl md:text-5xl font-bold text-gold mb-2 stat-number" data-count="0">0</span>
                    <span class="text-xs uppercase tracking-widest text-gray-400">Products</span>
                </div>
                <div class="scroll-animate delay-300">
                    <span id="stat-satisfaction" class="block text-4xl md:text-5xl font-bold text-gold mb-2 stat-number" data-count="0">0</span>
                    <span class="text-xs uppercase tracking-widest text-gray-400">Satisfaction</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="py-20 px-4 md:px-16 bg-white">
        <div class="container mx-auto">
            <div class="flex justify-between items-end mb-12">
                <div>
                    <p class="text-gold font-bold tracking-widest text-xs mb-2 uppercase">THE TEAM</p>
                    <h2 class="text-3xl md:text-4xl font-bold">Meet the Visionaries</h2>
                </div>
                <a href="#" class="hidden md:flex items-center gap-2 text-gold font-bold hover:gap-3 transition-all">
                    Join our team <span class="material-symbols-outlined text-sm">arrow_forward</span>
                </a>
            </div>
            
            <div id="team-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Team members will be loaded here -->
            </div>
        </div>
    </section>

<?php include 'footer.php'; ?>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        loadAboutContent();
        loadTeamMembers();
    });

    function loadAboutContent() {
        fetch('api_public.php?action=about')
            .then(response => response.json())
            .then(data => {
                if (data) {
                    document.getElementById('about-story-title').textContent = data.storyTitle || 'Our Story';
                    document.getElementById('about-story-content').innerHTML = data.storyContent ? `<p>${data.storyContent.replace(/\n/g, '</p><p>')}</p>` : '';
                    
                    if (data.storyImage) {
                        document.getElementById('about-story-image').src = data.storyImage;
                    }
                    
                    // Set static stat for "Homes Transformed" since it's not in DB yet
                    document.getElementById('about-story-stat').textContent = '5,000+';
                    
                    // Update Stats
                    if(data.stat_founded) {
                        document.getElementById('stat-founded').setAttribute('data-count', parseFloat(data.stat_founded));
                        document.getElementById('stat-founded').textContent = data.stat_founded;
                    }
                    if(data.stat_artisans) {
                        document.getElementById('stat-artisans').setAttribute('data-count', parseFloat(data.stat_artisans));
                        document.getElementById('stat-artisans').textContent = data.stat_artisans;
                    }
                    if(data.stat_products) {
                        document.getElementById('stat-products').setAttribute('data-count', parseFloat(data.stat_products));
                        document.getElementById('stat-products').textContent = data.stat_products;
                    }
                    if(data.stat_satisfaction) {
                        document.getElementById('stat-satisfaction').setAttribute('data-count', parseFloat(data.stat_satisfaction));
                        document.getElementById('stat-satisfaction').textContent = data.stat_satisfaction;
                    }
                    
                    // Re-initialize animations for the new numbers
                    if(typeof initCountAnimations === 'function') {
                        initCountAnimations();
                    }
                }
            })
            .catch(err => console.error('Error loading about content:', err));
    }

    function loadTeamMembers() {
        const grid = document.getElementById('team-grid');
        fetch('api_public.php?action=team')
            .then(response => response.json())
            .then(members => {
                if (!members || members.length === 0) {
                    grid.innerHTML = '<div class="col-span-full text-center text-gray-500 py-10">Our team is growing! Check back soon.</div>';
                    return;
                }
                
                grid.innerHTML = members.map((member, index) => `
                    <div class="group scroll-animate delay-${(index % 4) * 100}">
                        <div class="relative overflow-hidden rounded-xl mb-4 aspect-[3/4]">
                            <img src="${member.image}" onerror="this.src='images/default-avatar.png'" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" alt="${member.name}">
                        </div>
                        <h4 class="text-xl font-bold">${member.name}</h4>
                        <p class="text-gold text-sm">${member.role}</p>
                    </div>
                `).join('');
                
                // Re-init scroll animations for new elements
                if(typeof initScrollAnimations === 'function') {
                    initScrollAnimations();
                }
            });
    }
</script>