<?php include 'header.php'; ?>

<!-- Hero Section -->
<section class="relative h-[50vh] min-h-[400px] flex items-center justify-center bg-[#121212] text-[#F7F7F5] overflow-hidden parallax-section">
    <div class="parallax-bg absolute inset-0 w-full h-full bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1556228453-efd6c1ff04f6?q=80&w=2070&auto=format&fit=crop'); opacity: 0.5;"></div>
    <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-transparent to-black/80"></div>
    <div class="relative z-10 text-center px-4 max-w-4xl mx-auto">
        <p class="text-[#D4AF37] font-bold tracking-[0.2em] text-sm mb-4 fade-in-up">HOMFIT REWARDS</p>
        <h1 class="text-5xl md:text-7xl font-bold mb-6 serif fade-in-up delay-100">Loyalty Program</h1>
        <p class="text-xl md:text-2xl text-[#F7F7F5] font-light fade-in-up delay-200">
            Earn points with every purchase and unlock exclusive benefits.
        </p>
        <?php if (!isset($_SESSION['user_id'])): ?>
            <a href="login.php" class="inline-block mt-8 bg-[#D4AF37] text-[#121212] px-8 py-3 rounded-full font-bold uppercase text-xs tracking-widest hover:bg-[#C9A24D] transition-colors fade-in-up delay-300">Join Now</a>
        <?php else: ?>
            <a href="profile.php" class="inline-block mt-8 bg-[#D4AF37] text-[#121212] px-8 py-3 rounded-full font-bold uppercase text-xs tracking-widest hover:bg-[#C9A24D] transition-colors fade-in-up delay-300">View My Points</a>
        <?php endif; ?>
    </div>
</section>

<!-- How it Works -->
<section class="py-20 px-4 md:px-16 bg-white">
    <div class="container mx-auto">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold serif mb-4 text-[#3A2E24]">How It Works</h2>
            <p class="text-[#8C8C8C] max-w-2xl mx-auto">Simple steps to start earning rewards today.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center p-8 rounded-2xl bg-[#F7F7F5] scroll-animate fade-in-up">
                <div class="w-16 h-16 bg-[#D4AF37]/20 text-[#D4AF37] rounded-full flex items-center justify-center mx-auto mb-6">
                    <span class="material-symbols-outlined text-3xl">person_add</span>
                </div>
                <h3 class="text-xl font-bold mb-3 text-[#3A2E24]">1. Join</h3>
                <p class="text-[#8C8C8C]">Create an account to start your journey. It's free and takes less than a minute.</p>
            </div>
            <div class="text-center p-8 rounded-2xl bg-[#F7F7F5] scroll-animate fade-in-up delay-100">
                <div class="w-16 h-16 bg-[#D4AF37]/20 text-[#D4AF37] rounded-full flex items-center justify-center mx-auto mb-6">
                    <span class="material-symbols-outlined text-3xl">shopping_bag</span>
                </div>
                <h3 class="text-xl font-bold mb-3 text-[#3A2E24]">2. Earn</h3>
                <p class="text-[#8C8C8C]">Earn <strong>1 Point</strong> for every <strong>100 FCFA</strong> you spend on our store.</p>
            </div>
            <div class="text-center p-8 rounded-2xl bg-[#F7F7F5] scroll-animate fade-in-up delay-200">
                <div class="w-16 h-16 bg-[#D4AF37]/20 text-[#D4AF37] rounded-full flex items-center justify-center mx-auto mb-6">
                    <span class="material-symbols-outlined text-3xl">redeem</span>
                </div>
                <h3 class="text-xl font-bold mb-3 text-[#3A2E24]">3. Redeem</h3>
                <p class="text-[#8C8C8C]">Use your points for discounts at checkout. <strong>1 Point = 1 FCFA</strong>.</p>
            </div>
        </div>
    </div>
</section>

<!-- Tiers -->
<section class="py-20 px-4 md:px-16 bg-[#1A1A1A] text-white">
    <div class="container mx-auto">
        <div class="text-center mb-16">
            <span class="text-[#D4AF37] font-bold tracking-widest text-xs uppercase mb-2 block">Level Up</span>
            <h2 class="text-3xl md:text-4xl font-bold serif mb-4">Membership Tiers</h2>
            <p class="text-gray-400 max-w-2xl mx-auto">Unlock more benefits as you move up the tiers.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Bronze -->
            <div class="bg-[#2A2A2A] p-8 rounded-2xl border-t-4 border-[#CD7F32] hover:-translate-y-2 transition-transform duration-300 scroll-animate">
                <h3 class="text-2xl font-bold text-[#CD7F32] mb-2">Bronze</h3>
                <p class="text-sm text-gray-400 mb-6">0 - 499 Points</p>
                <ul class="space-y-3 text-sm">
                    <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[#CD7F32] text-sm">check</span> Earn 1 pt / 100 FCFA</li>
                    <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[#CD7F32] text-sm">check</span> Birthday Reward</li>
                </ul>
            </div>

            <!-- Silver -->
            <div class="bg-[#2A2A2A] p-8 rounded-2xl border-t-4 border-[#C0C0C0] hover:-translate-y-2 transition-transform duration-300 scroll-animate delay-100">
                <h3 class="text-2xl font-bold text-[#C0C0C0] mb-2">Silver</h3>
                <p class="text-sm text-gray-400 mb-6">500 - 999 Points</p>
                <ul class="space-y-3 text-sm">
                    <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[#C0C0C0] text-sm">check</span> All Bronze Benefits</li>
                    <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[#C0C0C0] text-sm">check</span> Early Access to Sales</li>
                    <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[#C0C0C0] text-sm">check</span> 5% Off AR Services</li>
                </ul>
            </div>

            <!-- Gold -->
            <div class="bg-[#2A2A2A] p-8 rounded-2xl border-t-4 border-[#D4AF37] hover:-translate-y-2 transition-transform duration-300 scroll-animate delay-200 relative overflow-hidden">
                <div class="absolute top-0 right-0 bg-[#D4AF37] text-[#121212] text-[10px] font-bold px-3 py-1 rounded-bl-lg">POPULAR</div>
                <h3 class="text-2xl font-bold text-[#D4AF37] mb-2">Gold</h3>
                <p class="text-sm text-gray-400 mb-6">1000 - 2499 Points</p>
                <ul class="space-y-3 text-sm">
                    <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[#D4AF37] text-sm">check</span> All Silver Benefits</li>
                    <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[#D4AF37] text-sm">check</span> Free Standard Shipping</li>
                    <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[#D4AF37] text-sm">check</span> Priority Support</li>
                </ul>
            </div>

            <!-- Platinum -->
            <div class="bg-[#2A2A2A] p-8 rounded-2xl border-t-4 border-[#E5E4E2] hover:-translate-y-2 transition-transform duration-300 scroll-animate delay-300">
                <h3 class="text-2xl font-bold text-[#E5E4E2] mb-2">Platinum</h3>
                <p class="text-sm text-gray-400 mb-6">2500+ Points</p>
                <ul class="space-y-3 text-sm">
                    <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[#E5E4E2] text-sm">check</span> All Gold Benefits</li>
                    <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[#E5E4E2] text-sm">check</span> 2x Points on New Arrivals</li>
                    <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[#E5E4E2] text-sm">check</span> Exclusive Events Invite</li>
                    <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[#E5E4E2] text-sm">check</span> Dedicated Account Manager</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>