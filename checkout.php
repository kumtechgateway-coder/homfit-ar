<?php include 'header.php'; ?>

<div class="bg-[#F7F7F5] min-h-screen py-12">
    <div class="container mx-auto px-4 md:px-16">
        <h1 class="text-3xl md:text-4xl font-bold serif mb-8 text-[#3A2E24]">Checkout</h1>

        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Left Column: Cart Items -->
            <div class="lg:w-2/3">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
                    <h2 class="text-xl font-bold mb-6 flex items-center gap-2">
                        <span class="material-symbols-outlined text-[#D4AF37]">shopping_cart</span>
                        Your Items
                    </h2>
                    <div id="cart-items-container" class="space-y-6">
                        <!-- Items will be loaded here -->
                        <div class="text-center py-8 text-gray-500">Loading cart...</div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Order Summary -->
            <div class="lg:w-1/3">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sticky top-24">
                    <h2 class="text-xl font-bold mb-6">Order Summary</h2>
                    
                    <div class="space-y-3 text-sm mb-6">
                        <div class="flex justify-between text-gray-600">
                            <span>Subtotal</span>
                            <span id="summary-subtotal" class="font-bold text-gray-900">0 FCFA</span>
                        </div>
                        <div id="discount-row" class="flex justify-between text-green-600 hidden">
                            <span>Discount <span id="discount-percent" class="text-xs bg-green-100 px-2 py-0.5 rounded-full"></span></span>
                            <span id="summary-discount" class="font-bold">-0 FCFA</span>
                        </div>
                        <div id="points-row" class="flex justify-between text-blue-600 hidden">
                            <span>Points Redeemed</span>
                            <span id="summary-points-discount" class="font-bold">-0 FCFA</span>
                        </div>
                        <div class="border-t border-gray-100 pt-3 mt-3 flex justify-between text-lg font-bold text-[#3A2E24]">
                            <span>Total</span>
                            <span id="summary-total">0 FCFA</span>
                        </div>
                    </div>

                    <!-- Promo Code Section -->
                    <div class="mb-6 bg-[#F7F7F5] p-4 rounded-xl">
                        <label class="block text-xs font-bold uppercase text-gray-500 mb-2">Have a Promo Code?</label>
                        <div class="flex gap-2">
                            <input type="text" id="promo-code-input" class="flex-1 border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#D4AF37] focus:ring-1 focus:ring-[#D4AF37]" placeholder="Enter code">
                            <button id="apply-promo-btn" class="bg-gray-800 text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-gray-700 transition-colors">
                                Claim Offer
                            </button>
                        </div>
                        <p id="promo-message" class="text-xs mt-2 hidden"></p>
                    </div>

                    <!-- Points Section -->
                    <div class="mb-6 bg-[#F7F7F5] p-4 rounded-xl hidden" id="points-section">
                        <label class="block text-xs font-bold uppercase text-gray-500 mb-2">Use Loyalty Points</label>
                        <p class="text-xs text-gray-500 mb-2">Available: <span id="available-points" class="font-bold text-[#3A2E24]">0</span> points</p>
                        <div class="flex gap-2">
                            <input type="number" id="points-input" class="flex-1 border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#D4AF37] focus:ring-1 focus:ring-[#D4AF37]" placeholder="Points to use">
                            <button id="apply-points-btn" class="bg-blue-800 text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-blue-700 transition-colors">
                                Apply
                            </button>
                        </div>
                    </div>

                    <button id="checkout-btn" class="w-full bg-[#D4AF37] text-[#121212] py-4 rounded-xl font-bold uppercase tracking-widest hover:bg-[#C9A24D] transition-all shadow-lg shadow-orange-900/10">
                        Place Order
                    </button>
                    
                    <p class="text-xs text-center text-gray-400 mt-4 flex items-center justify-center gap-1">
                        <span class="material-symbols-outlined text-sm">lock</span> Secure Checkout
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        loadCart();
        setupPromoCode();
        setupPoints();
        setupCheckout();
    });

    let cart = [];
    let activeDiscount = 0;
    let pointsRedeemed = 0;
    let userPoints = 0;

    function loadCart() {
        cart = JSON.parse(localStorage.getItem('homfit_cart')) || [];
        const container = document.getElementById('cart-items-container');
        
        if (cart.length === 0) {
            container.innerHTML = `
                <div class="text-center py-12">
                    <span class="material-symbols-outlined text-4xl text-gray-300 mb-2">shopping_basket</span>
                    <p class="text-gray-500">Your cart is empty.</p>
                    <a href="category.php" class="text-[#D4AF37] font-bold text-sm mt-2 inline-block hover:underline">Continue Shopping</a>
                </div>`;
            updateSummary();
            return;
        }

        container.innerHTML = cart.map((item, index) => `
            <div class="flex gap-4 items-center border-b border-gray-50 last:border-0 pb-4 last:pb-0">
                <div class="w-20 h-20 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
                    <img src="${item.image}" class="w-full h-full object-cover" alt="${item.name}">
                </div>
                <div class="flex-grow">
                    <h4 class="font-bold text-[#3A2E24]">${item.name}</h4>
                    ${item.custom_dimensions ? `<p class="text-xs text-blue-600 font-bold mt-1">Custom Size: ${item.custom_dimensions}</p>` : ''}
                    <p class="text-[#D4AF37] font-bold text-sm mt-1">${parseInt(item.price).toLocaleString()} FCFA</p>
                </div>
                <div class="flex items-center gap-3 bg-[#F7F7F5] rounded-lg px-2 py-1">
                    <button onclick="updateQuantity(${index}, -1)" class="text-gray-500 hover:text-black font-bold">-</button>
                    <span class="text-sm font-bold w-4 text-center">${item.quantity}</span>
                    <button onclick="updateQuantity(${index}, 1)" class="text-gray-500 hover:text-black font-bold">+</button>
                </div>
                <button onclick="removeItem(${index})" class="text-red-400 hover:text-red-600 p-2">
                    <span class="material-symbols-outlined text-xl">delete</span>
                </button>
            </div>
        `).join('');

        updateSummary();
    }

    window.updateQuantity = (index, change) => {
        if (cart[index].quantity + change > 0) {
            cart[index].quantity += change;
            localStorage.setItem('homfit_cart', JSON.stringify(cart));
            loadCart();
        }
    };

    window.removeItem = (index) => {
        cart.splice(index, 1);
        localStorage.setItem('homfit_cart', JSON.stringify(cart));
        loadCart();
    };

    function updateSummary() {
        const subtotal = cart.reduce((sum, item) => sum + (parseInt(item.price) * item.quantity), 0);
        const discountAmount = Math.round(subtotal * (activeDiscount / 100));
        const total = Math.max(0, subtotal - discountAmount - pointsRedeemed);

        document.getElementById('summary-subtotal').textContent = subtotal.toLocaleString() + ' FCFA';
        document.getElementById('summary-total').textContent = total.toLocaleString() + ' FCFA';
        
        const discountRow = document.getElementById('discount-row');
        if (activeDiscount > 0) {
            discountRow.classList.remove('hidden');
            document.getElementById('summary-discount').textContent = '-' + discountAmount.toLocaleString() + ' FCFA';
            document.getElementById('discount-percent').textContent = activeDiscount + '% OFF';
        } else {
            discountRow.classList.add('hidden');
        }

        const pointsRow = document.getElementById('points-row');
        if (pointsRedeemed > 0) {
            pointsRow.classList.remove('hidden');
            document.getElementById('summary-points-discount').textContent = '-' + pointsRedeemed.toLocaleString() + ' FCFA';
        } else {
            pointsRow.classList.add('hidden');
        }
    }

    function setupPromoCode() {
        const btn = document.getElementById('apply-promo-btn');
        const input = document.getElementById('promo-code-input');
        const msg = document.getElementById('promo-message');

        btn.addEventListener('click', async () => {
            const code = input.value.trim();
            if (!code) return;

            btn.disabled = true;
            btn.textContent = 'Checking...';

            try {
                const res = await fetch('api_public.php?action=promotions');
                const promo = await res.json();

                if (promo && promo.status === 'Active' && promo.code.toUpperCase() === code.toUpperCase()) {
                    activeDiscount = parseInt(promo.discount_percent);
                    msg.textContent = `Success! ${activeDiscount}% discount applied.`;
                    msg.className = 'text-xs mt-2 text-green-600 font-bold';
                    msg.classList.remove('hidden');
                    updateSummary();
                } else {
                    msg.textContent = 'Invalid or expired promo code.';
                    msg.className = 'text-xs mt-2 text-red-500 font-bold';
                    msg.classList.remove('hidden');
                    activeDiscount = 0;
                    updateSummary();
                }
            } catch (error) {
                console.error(error);
                msg.textContent = 'Error validating code.';
                msg.classList.remove('hidden');
            } finally {
                btn.disabled = false;
                btn.textContent = 'Claim Offer';
            }
        });
    }

    function setupPoints() {
        // Fetch user points
        fetch('api_auth.php?action=check_session')
            .then(res => res.json())
            .then(data => {
                if (data.isLoggedIn && data.user) {
                    userPoints = parseInt(data.user.points) || 0;
                    if (userPoints > 0) {
                        document.getElementById('points-section').classList.remove('hidden');
                        document.getElementById('available-points').textContent = userPoints;
                    }
                }
            });

        const btn = document.getElementById('apply-points-btn');
        const input = document.getElementById('points-input');

        btn.addEventListener('click', () => {
            const pointsToUse = parseInt(input.value) || 0;
            
            if (pointsToUse > userPoints) {
                alert('You do not have enough points.');
                return;
            }
            
            if (pointsToUse < 0) {
                alert('Please enter a valid amount.');
                return;
            }

            pointsRedeemed = pointsToUse; // 1 Point = 1 FCFA
            updateSummary();
        });
    }

    function setupCheckout() {
        const btn = document.getElementById('checkout-btn');
        
        btn.addEventListener('click', async () => {
            if (cart.length === 0) return;

            // Check auth first
            try {
                const authRes = await fetch('api_auth.php?action=check_session');
                const authData = await authRes.json();
                
                if (!authData.isLoggedIn) {
                    window.location.href = 'login.php?redirect=checkout.php';
                    return;
                }

                btn.disabled = true;
                btn.textContent = 'Processing...';

                const subtotal = cart.reduce((sum, item) => sum + (parseInt(item.price) * item.quantity), 0);
                const discountAmount = Math.round(subtotal * (activeDiscount / 100));
                const total = Math.max(0, subtotal - discountAmount - pointsRedeemed);

                // Gather shipping info (assuming form fields exist in a real scenario, 
                // but for now we'll use placeholders or prompt if you add a form)
                // Since the previous checkout.php didn't have a full form, we'll send defaults 
                // or you can add inputs. For now, let's assume a simple flow.
                const shippingAddress = "Customer Address"; // Replace with document.getElementById('address').value if inputs exist
                const paymentMethod = "Credit Card";

                const response = await fetch('api_checkout.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        items: cart,
                        total: total,
                        shipping_address: shippingAddress,
                        payment_method: paymentMethod,
                        points_used: pointsRedeemed
                    })
                });

                const result = await response.json();

                if (result.success) {
                    localStorage.removeItem('homfit_cart');
                    alert('Order placed successfully! Order ID: ' + result.order_id);
                    window.location.href = 'index.php'; // Redirect to home or order confirmation
                } else {
                    alert('Checkout failed: ' + result.message);
                    btn.disabled = false;
                    btn.textContent = 'Place Order';
                }
            } catch (error) {
                console.error(error);
                alert('An error occurred during checkout.');
                btn.disabled = false;
                btn.textContent = 'Place Order';
            }
        });
    }
</script>

<?php include 'footer.php'; ?>