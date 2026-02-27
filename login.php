<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Prevent caching so back button forces a server-side check
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if (isset($_SESSION['user_id'])) {
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        header("Location: admin.php");
    } else {
        header("Location: index.php");
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HomFit - Login / Sign Up</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <script>
        // Prevent admin from accessing this page via back/forward cache
        window.addEventListener('pageshow', function(event) {
            // If loaded from back/forward cache, force reload to trigger PHP check
            if (event.persisted) {
                document.body.style.display = 'none';
                window.location.reload();
                return;
            }
            fetch('api_auth.php?action=check_session')
                .then(response => response.json())
                .then(data => {
                    if (data.isLoggedIn) {
                        if (data.user.role === 'admin') {
                            window.location.replace('admin.php');
                        } else {
                            window.location.replace('index.php');
                        }
                    }
                });
        });
    </script>
    <style>
        :root {
            --brand-gold: #D4AF37;
            --brand-bg-cream: #F7F7F5;
        }
        body { font-family: 'Inter', sans-serif; background-color: #fff; color: #1a1a1a; }
        .serif { font-family: 'Playfair Display', serif; }
        .bg-gold { background-color: var(--brand-gold); }
        .text-gold { color: var(--brand-gold); }
        .bg-cream { background-color: var(--brand-bg-cream); }
        .material-symbols-outlined { font-family: 'Material Symbols Outlined'; font-size: 24px; color: #121212; }
        
        .tab-btn.active { color: var(--brand-gold); border-bottom: 2px solid var(--brand-gold); }
        .tab-btn { color: #9ca3af; border-bottom: 2px solid transparent; }
    </style>
    <style>
        /* Notification Toast */
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            transform: translateX(calc(100% + 20px));
            transition: transform 0.3s ease-in-out;
            z-index: 1050;
        }
        .notification.show {
            transform: translateX(0);
        }
    </style>
</head>
<body class="antialiased flex flex-col min-h-screen">

    <!-- Back Button -->
    <a href="index.php" class="absolute top-6 left-6 flex items-center gap-2 text-[#8C8C8C] hover:text-[#D4AF37] transition-colors z-50 font-medium">
        <span class="material-symbols-outlined">arrow_back</span> Back
    </a>

    <!-- Notification Toast -->
    <div id="notification" class="notification px-6 py-3 rounded-lg shadow-lg flex items-center gap-3">
        <span id="notification-icon" class="material-symbols-outlined">check_circle</span>
        <span id="notification-msg">Action successful</span>
    </div>

    <!-- Main Content -->
    <main class="flex-grow bg-cream flex items-center justify-center py-12 px-4">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-xl overflow-hidden">
            
            <!-- Header -->
            <div class="text-center pt-8 pb-4 px-8">
                <div class="mx-auto mb-4 w-16 h-16 flex items-center justify-center">
                    <img src="images/logo.png" alt="HomFit Logo" class="w-full h-full object-contain">
                </div>
                <h2 class="text-3xl font-bold serif text-[#3A2E24] mb-2">Welcome Back</h2>
                <p class="text-[#8C8C8C] text-sm">Please enter your details to continue</p>
            </div>

            <!-- Tabs -->
            <div class="flex border-b border-gray-100 px-8">
                <button id="tab-login" class="tab-btn active w-1/2 py-4 text-center font-bold transition-colors text-[#3A2E24]" onclick="switchTab('login')">Login</button>
                <button id="tab-signup" class="tab-btn w-1/2 py-4 text-center font-bold transition-colors hover:text-[#D4AF37]" onclick="switchTab('signup')">Sign Up</button>
            </div>

            <div class="p-8">
                <!-- Login Form -->
                <form id="login-form" class="space-y-5" action="#" method="POST" autocomplete="off">
                    <div>
                        <label class="block text-sm font-medium text-[#3A2E24] mb-1">Email Address</label>
                        <input type="email" id="login-email" required class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#D4AF37]" placeholder="name@example.com" autocomplete="username">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-[#3A2E24] mb-1">Password</label>
                        <div class="relative">
                            <input type="password" id="login-password" required class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#D4AF37] pr-10" placeholder="••••••••" autocomplete="current-password">
                            <button type="button" onclick="togglePassword('login-password', 'login-eye-icon')" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-[#D4AF37] focus:outline-none">
                                <span id="login-eye-icon" class="material-symbols-outlined" style="font-size: 20px; color: inherit;">visibility</span>
                            </button>
                        </div>
                        <div class="flex justify-end mt-1">
                            <a href="forgot-password.php" class="text-xs text-[#D4AF37] hover:underline font-medium">Forgot Password?</a>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-[#D4AF37] hover:bg-[#C9A24D] text-[#121212] py-3 rounded-lg font-bold transition-colors shadow-md">
                        Log In
                    </button>
                </form>

                <!-- Sign Up Form (Hidden) -->
                <form id="signup-form" class="space-y-5 hidden" action="#" method="POST" autocomplete="off">
                    <div>
                        <label class="block text-sm font-medium text-[#3A2E24] mb-1">Full Name</label>
                        <input type="text" id="signup-name" required class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#D4AF37]" placeholder="John Doe" autocomplete="name">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-[#3A2E24] mb-1">Email Address</label>
                        <input type="email" id="signup-email" required class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#D4AF37]" placeholder="name@example.com" autocomplete="username">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-[#3A2E24] mb-1">Password</label>
                        <div class="relative">
                            <input type="password" id="signup-password" required class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#D4AF37] pr-10" placeholder="Create a password" autocomplete="new-password">
                            <button type="button" onclick="togglePassword('signup-password', 'signup-eye-icon')" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-[#D4AF37] focus:outline-none">
                                <span id="signup-eye-icon" class="material-symbols-outlined" style="font-size: 20px; color: inherit;">visibility</span>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-[#D4AF37] hover:bg-[#C9A24D] text-[#121212] py-3 rounded-lg font-bold transition-colors shadow-md">
                        Create Account
                    </button>
                </form>
            </div>
        </div>
    </main>

    <script>
        function showNotification(message, type = 'success') {
            const notif = document.getElementById('notification');
            const notifMsg = document.getElementById('notification-msg');
            const notifIcon = document.getElementById('notification-icon');

            notifMsg.innerText = message;

            // Reset classes
            notif.className = 'notification px-6 py-3 rounded-lg shadow-lg flex items-center gap-3';
            
            const typeClasses = {
                error: { bg: 'bg-red-600', text: 'text-white', icon: 'cancel' },
                info: { bg: 'bg-blue-600', text: 'text-white', icon: 'info' },
                success: { bg: 'bg-green-600', text: 'text-white', icon: 'check_circle' }
            };
            const classes = typeClasses[type] || typeClasses.success;
            notif.classList.add(classes.bg, classes.text);
            notifIcon.innerText = classes.icon;

            notif.classList.add('show');
            setTimeout(() => {
                notif.classList.remove('show');
            }, 4000);
        }

        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            
            if (input.type === "password") {
                input.type = "text";
                icon.innerText = "visibility_off";
            } else {
                input.type = "password";
                icon.innerText = "visibility";
            }
        }

        function handleAuthError(error) {
            console.error("Auth Error:", error);
            let message = "An unexpected error occurred. Please try again.";
            if (error instanceof TypeError && error.message.includes('Failed to fetch')) {
                message = "Unable to connect to the server. Please check your internet connection.";
            } else if (error instanceof SyntaxError) {
                message = "The server encountered a temporary error. Please try again later.";
            } else if (error.message) {
                message = error.message;
            }
            showNotification(message, 'error');
        }

        function switchTab(tabName) {
            const loginForm = document.getElementById('login-form');
            const signupForm = document.getElementById('signup-form');
            const tabLogin = document.getElementById('tab-login');
            const tabSignup = document.getElementById('tab-signup');

            if (tabName === 'login') {
                loginForm.classList.remove('hidden');
                signupForm.classList.add('hidden');
                tabLogin.classList.add('active');
                tabSignup.classList.remove('active');
            } else {
                loginForm.classList.add('hidden');
                signupForm.classList.remove('hidden');
                tabLogin.classList.remove('active');
                tabSignup.classList.add('active');
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            const inputs = document.querySelectorAll('input');
            inputs.forEach(input => {
                input.setAttribute('autocomplete', 'off');
                input.setAttribute('readonly', 'readonly');
                input.addEventListener('focus', function() {
                    this.removeAttribute('readonly');
                });
            });
        });

        document.getElementById('login-form').addEventListener('submit', async function(e) {
            e.preventDefault();
            const btn = this.querySelector('button');
            const originalText = btn.innerText;
            btn.innerText = 'Logging in...';
            btn.disabled = true;

            const email = document.getElementById('login-email').value;
            const password = document.getElementById('login-password').value;

            try {
                const res = await fetch('api_auth.php?action=login', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ email, password })
                });

                const data = await res.json();

                if (!res.ok) {
                    throw new Error(data.message || `Server error (${res.status}). Please try again.`);
                }

                if (data.success) {
                    if (data.user.role === 'admin') {
                        window.location.href = 'admin.php';
                    } else {
                        const urlParams = new URLSearchParams(window.location.search);
                        const redirect = urlParams.get('redirect');
                        window.location.href = redirect ? redirect : 'index.php';
                    }
                } else {
                    throw new Error(data.message || 'Login failed');
                }
            } catch (error) {
                handleAuthError(error);
            } finally {
                btn.innerText = originalText;
                btn.disabled = false;
            }
        });

        document.getElementById('signup-form').addEventListener('submit', async function(e) {
            e.preventDefault();
            const btn = this.querySelector('button');
            const originalText = btn.innerText;
            btn.innerText = 'Creating Account...';
            btn.disabled = true;

            const name = document.getElementById('signup-name').value;
            const email = document.getElementById('signup-email').value;
            const password = document.getElementById('signup-password').value;

            try {
                const res = await fetch('api_auth.php?action=signup', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ name, email, password })
                });

                const data = await res.json();

                if (!res.ok) {
                    throw new Error(data.message || `Server error (${res.status}). Please try again.`);
                }

                if (data.success) {
                    const urlParams = new URLSearchParams(window.location.search);
                    const redirect = urlParams.get('redirect');
                    window.location.href = redirect ? redirect : 'index.php';
                } else {
                    throw new Error(data.message || 'Signup failed');
                }
            } catch (error) {
                handleAuthError(error);
            } finally {
                btn.innerText = originalText;
                btn.disabled = false;
            }
        });
    </script>
</body>