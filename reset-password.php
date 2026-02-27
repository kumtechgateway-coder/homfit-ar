<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HomFit - Reset Password</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f4f1e1; }
        .serif { font-family: 'Playfair Display', serif; }
        .text-gold { color: #c5a04d; }
        .bg-gold { background-color: #c5a04d; }
        .hover-bg-gold-dark:hover { background-color: #b08d41; }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-4">
    <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-md">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold serif text-gray-900 mb-2">Reset Password</h1>
            <p class="text-gray-500 text-sm">Enter your new password below</p>
        </div>

        <form id="resetForm" class="space-y-6">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">New Password</label>
                <input type="password" id="password" required 
                    class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-[#c5a04d] focus:ring-2 focus:ring-[#c5a04d]/20 outline-none transition-all"
                    placeholder="••••••••">
            </div>

            <div id="message" class="hidden text-sm text-center p-3 rounded-lg"></div>

            <button type="submit" id="submitBtn" 
                class="w-full bg-gold text-white font-bold py-3 rounded-lg hover-bg-gold-dark transition-colors shadow-lg shadow-orange-100">
                Update Password
            </button>
        </form>
    </div>

    <script>
        document.getElementById('resetForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const urlParams = new URLSearchParams(window.location.search);
            const token = urlParams.get('token');
            const password = document.getElementById('password').value;
            const btn = document.getElementById('submitBtn');
            const msgDiv = document.getElementById('message');

            if (!token) {
                msgDiv.textContent = "Invalid link. Token missing.";
                msgDiv.className = 'text-red-500 bg-red-50 p-3 rounded-lg block';
                return;
            }
            
            btn.disabled = true;
            btn.textContent = 'Updating...';
            msgDiv.classList.add('hidden');

            try {
                const response = await fetch('password_reset_api.php?action=reset', {
                    method: 'POST',
                    body: JSON.stringify({ token, password })
                });
                const data = await response.json();
                
                msgDiv.textContent = data.message;
                msgDiv.className = data.success ? 'text-green-600 bg-green-50 p-3 rounded-lg block' : 'text-red-500 bg-red-50 p-3 rounded-lg block';
                
                if (data.success) {
                    setTimeout(() => window.location.href = 'login.php', 2000);
                }
            } catch (error) {
                msgDiv.textContent = "An error occurred.";
                msgDiv.className = 'text-red-500 bg-red-50 p-3 rounded-lg block';
            } finally {
                btn.disabled = false;
                btn.textContent = 'Update Password';
            }
        });
    </script>
</body>
</html>