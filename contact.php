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
                            <span class="text-gray-700 font-medium">Contact</span>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Contact Info & Form Section -->
    <section class="py-20 px-4 md:px-16 bg-white">
        <div class="container mx-auto">
            <div class="flex flex-col lg:flex-row gap-16">
                <!-- Contact Info -->
                <div class="lg:w-1/3 space-y-8">
                    <div class="scroll-animate fade-in-left">
                        <h3 class="text-2xl font-bold mb-6 text-[#3A2E24]">Get In Touch</h3>
                        <p class="text-[#8C8C8C] mb-8">
                            Whether you have a question about features, pricing, need a demo, or anything else, our team is ready to answer all your questions.
                        </p>
                    </div>

                    <!-- Info Cards -->
                    <div class="bg-[#F7F7F5] p-6 rounded-xl flex items-start gap-4 scroll-animate delay-100">
                        <div class="bg-white p-3 rounded-full text-[#D4AF37] shadow-sm">
                            <span class="material-symbols-outlined">location_on</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-lg mb-1 text-[#3A2E24]">Visit Us</h4>
                            <p id="contact-address" class="text-[#8C8C8C] text-sm">Loading address...</p>
                        </div>
                    </div>

                    <div class="bg-[#F7F7F5] p-6 rounded-xl flex items-start gap-4 scroll-animate delay-200">
                        <div class="bg-white p-3 rounded-full text-[#D4AF37] shadow-sm">
                            <span class="material-symbols-outlined">mail</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-lg mb-1 text-[#3A2E24]">Email Us</h4>
                            <p id="contact-email" class="text-[#8C8C8C] text-sm">Loading email...</p>
                        </div>
                    </div>

                    <div class="bg-[#F7F7F5] p-6 rounded-xl flex items-start gap-4 scroll-animate delay-300">
                        <div class="bg-white p-3 rounded-full text-[#D4AF37] shadow-sm">
                            <span class="material-symbols-outlined">call</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-lg mb-1 text-[#3A2E24]">Call Us</h4>
                            <p id="contact-phone" class="text-[#8C8C8C] text-sm">Loading phone...</p>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="lg:w-2/3 bg-white rounded-2xl shadow-xl p-8 md:p-10 border border-[#F7F7F5] scroll-animate fade-in-right">
                    <h3 class="text-2xl font-bold mb-6 text-[#3A2E24]">Send a Message</h3>
                    <form id="contactForm" class="space-y-6" autocomplete="off">
                        <!-- Form fields same as HTML -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-[#3A2E24] mb-2">First Name</label>
                                <input type="text" id="contact-first-name" required class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#D4AF37] transition-all" placeholder="John" autocomplete="off">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-[#3A2E24] mb-2">Last Name</label>
                                <input type="text" id="contact-last-name" required class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#D4AF37] transition-all" placeholder="Doe" autocomplete="off">
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-[#3A2E24] mb-2">Email Address</label>
                                <input type="email" id="contact-email-input" required class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#D4AF37] transition-all" placeholder="john@example.com" autocomplete="off">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-[#3A2E24] mb-2">Phone Number</label>
                                <input type="tel" id="contact-phone-input" class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#D4AF37] transition-all" placeholder="+1 (555) 000-0000" autocomplete="off">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-[#3A2E24] mb-2">Subject</label>
                            <input type="text" id="contact-subject" required class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#D4AF37] transition-all" placeholder="How can we help?" autocomplete="off">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-[#3A2E24] mb-2">Message</label>
                            <textarea id="contact-message" required rows="4" class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#D4AF37] transition-all" placeholder="Your message here..."></textarea>
                        </div>
                        <button type="submit" class="w-full bg-[#D4AF37] hover:bg-[#C9A24D] text-[#121212] py-4 rounded-lg font-bold uppercase tracking-widest transition-all transform hover:scale-[1.02]">
                            Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section id="map-section" class="h-[400px] w-full bg-gray-100 relative">
        <iframe id="contact-map-frame" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15923.560686976265!2d11.4635665!3d3.8274636!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x108bcf7a309a7977%3A0x7f54d93f1f1a1d1!2sSimbock%2C%20Yaound%C3%A9!5e0!3m2!1sen!2scm!4v1708541234567!5m2!1sen!2scm" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" class="grayscale hover:grayscale-0 transition-all duration-500"></iframe>
    </section>

<?php include 'footer.php'; ?>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        fetch('api_public.php?action=contact')
            .then(response => response.json())
            .then(data => {
                if (data) {
                    document.getElementById('contact-address').innerHTML = data.address || 'Address not available';
                    document.getElementById('contact-email').innerHTML = data.email || 'Email not available';
                    document.getElementById('contact-phone').innerHTML = data.phone || 'Phone not available';
                    
                    if (data.mapUrl) {
                        const mapFrame = document.getElementById('contact-map-frame');
                        const mapSection = document.getElementById('map-section');
                        if (mapFrame && mapSection) {
                            // Prevent X-Frame-Options error by checking for embed URL
                            if (data.mapUrl.includes('google.com') && !data.mapUrl.includes('embed')) {
                                console.warn('Map URL is not an embed link. Hiding map section.');
                            } else {
                                mapFrame.src = data.mapUrl;
                                mapSection.classList.remove('hidden');
                            }
                        }
                    }
                }
            });
            
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = this.querySelector('button[type="submit"]');
            const originalText = btn.innerText;
            btn.innerText = 'Sending...';
            btn.disabled = true;

            const firstName = document.getElementById('contact-first-name').value;
            const lastName = document.getElementById('contact-last-name').value;
            const email = document.getElementById('contact-email-input').value;
            const phone = document.getElementById('contact-phone-input').value;
            const subject = document.getElementById('contact-subject').value;
            const message = document.getElementById('contact-message').value;

            fetch('api_public.php?action=send_message', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ firstName, lastName, email, phone, subject, message })
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    showNotification('Message sent successfully!');
                    document.getElementById('contactForm').reset();
                } else {
                    throw new Error('Failed to send message');
                }
                btn.innerText = originalText;
                btn.disabled = false;
            })
            .catch(error => {
                handleApiError(error);
                btn.innerText = originalText;
                btn.disabled = false;
            });
        });
    });
</script>