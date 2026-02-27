<?php
require_once 'db_connect.php';

$id = $_GET['id'] ?? null;
$product = null;

if ($id) {
    // Join with categories to get category name if needed
    $stmt = $conn->prepare("
        SELECT p.*, c.name as category_name 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        WHERE p.id = ?
    ");
    $stmt->execute([$id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    // Parse dimensions for JS
    $dims = ['l' => 0, 'w' => 0, 'h' => 0];
    if (!empty($product['dimensions'])) {
        $parts = explode('x', str_ireplace('cm', '', $product['dimensions']));
        if (count($parts) === 3) {
            $dims['l'] = (float)trim($parts[0]);
            $dims['w'] = (float)trim($parts[1]);
            $dims['h'] = (float)trim($parts[2]);
        }
    }
}

if (!$product) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AR View - <?php echo htmlspecialchars($product['name']); ?></title>
    <script type="module" src="https://ajax.googleapis.com/ajax/libs/model-viewer/3.4.0/model-viewer.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { margin: 0; overflow: hidden; background-color: #f5f5f5; font-family: 'Inter', sans-serif; }
        model-viewer { width: 100vw; height: 100vh; --poster-color: transparent; }
        
        .ar-button {
            background-color: #D4AF37;
            color: #121212;
            border-radius: 30px;
            border: none;
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            padding: 12px 24px;
            font-weight: bold;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            display: flex;
            align-items: center;
            gap: 8px;
            z-index: 100;
            cursor: pointer;
            transition: transform 0.2s;
        }
        .ar-button:active { transform: translateX(-50%) scale(0.95); }
        
        .back-btn {
            position: absolute;
            top: 20px;
            left: 20px;
            z-index: 100;
            background: white;
            border-radius: 50%;
            padding: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            cursor: pointer;
            transition: transform 0.2s;
        }
        .back-btn:hover { transform: scale(1.1); color: #D4AF37; }

        .info-panel {
            position: absolute;
            top: 20px;
            left: 80px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            padding: 20px;
            border-radius: 16px;
            max-width: 300px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            z-index: 50;
        }
        
        .action-buttons {
            position: absolute;
            top: 20px;
            right: 20px;
            z-index: 100;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        
        .action-btn {
            background: white;
            border-radius: 50%;
            padding: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            cursor: pointer;
            transition: transform 0.2s;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #374151;
        }
        .action-btn:hover { transform: scale(1.1); color: #D4AF37; }

        .resize-controls {
            position: absolute;
            bottom: 100px;
            right: 20px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            padding: 15px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            z-index: 50;
            width: 200px;
        }
    </style>
</head>
<body>

    <a href="product.php?id=<?php echo $product['id']; ?>" class="back-btn text-gray-700 hover:text-[#D4AF37]">
        <span class="material-symbols-outlined">arrow_back</span>
    </a>

    <div class="action-buttons">
        <button id="share-btn" class="action-btn" title="Share">
            <span class="material-symbols-outlined">share</span>
        </button>
        <button id="screenshot-btn" class="action-btn" title="Take Screenshot">
            <span class="material-symbols-outlined">photo_camera</span>
        </button>
        <?php if (!empty($product['model_src'])): ?>
        <button id="download-model-btn" class="action-btn" title="Download 3D Model">
            <span class="material-symbols-outlined">download</span>
        </button>
        <?php endif; ?>
    </div>

    <div class="info-panel hidden md:block">
        <h1 class="text-xl font-bold text-[#121212] mb-1"><?php echo htmlspecialchars($product['name']); ?></h1>
        <p class="text-sm text-[#8C8C8C] mb-3"><?php echo htmlspecialchars($product['category_name'] ?? 'Furniture'); ?></p>
        <p id="price-display" class="text-[#D4AF37] font-bold text-lg mb-4"><?php echo number_format($product['price']); ?> FCFA</p>
        <p id="dimensions-display" class="text-sm font-medium text-gray-700 mb-2 border-t pt-2 border-gray-200">Dimensions: <?php echo htmlspecialchars($product['dimensions']); ?></p>
        <div class="text-xs text-[#8C8C8C]">
            <p class="flex items-center gap-2 mb-1"><span class="material-symbols-outlined text-sm">360</span> Drag to rotate</p>
            <p class="flex items-center gap-2"><span class="material-symbols-outlined text-sm">pinch</span> Pinch to zoom</p>
        </div>
    </div>

    <?php if (!empty($product['model_src'])): ?>
    <model-viewer 
        src="<?php echo htmlspecialchars($product['model_src']); ?>"
        poster="<?php echo htmlspecialchars($product['image']); ?>" 
        alt="3D model of <?php echo htmlspecialchars($product['name']); ?>"
        shadow-intensity="1"
        camera-controls
        ar
        ar-placement="floor"
        ar-scale="auto"
        ar-modes="scene-viewer quick-look"
        camera-orbit="45deg 55deg 2.5m"
        field-of-view="30deg"
        environment-image="neutral"
        exposure="1"
        preserve-drawing-buffer
    >
        <button slot="ar-button" class="ar-button">
            <span class="material-symbols-outlined">view_in_ar</span>
            View in your space
        </button>

        <div class="resize-controls hidden md:block">
            <label class="text-xs font-bold text-gray-500 uppercase mb-2 block">Resize Model</label>
            <input type="range" id="scale-slider" min="0.5" max="2" step="0.05" value="1" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-[#D4AF37]">
            <div class="flex justify-between text-xs text-gray-400 mt-1">
                <span>50%</span>
                <span id="scale-value">100%</span>
                <span>200%</span>
            </div>
            <button id="custom-order-btn" class="w-full mt-4 bg-[#D4AF37] text-[#121212] py-3 rounded-lg text-sm font-bold uppercase tracking-wider hover:bg-[#C9A24D] transition-all shadow-lg shadow-amber-900/20 transform hover:scale-105">
                Request Custom Order
            </button>
        </div>

        <div class="absolute bottom-24 left-1/2 -translate-x-1/2 bg-white/90 backdrop-blur-sm rounded-full p-1 shadow-lg flex gap-1 z-50">
            <button onclick="setPlacement('floor')" id="btn-floor" class="px-4 py-2 rounded-full text-xs font-bold transition-colors bg-[#D4AF37] text-[#121212] shadow-sm">Floor</button>
            <button onclick="setPlacement('wall')" id="btn-wall" class="px-4 py-2 rounded-full text-xs font-bold transition-colors text-[#8C8C8C] hover:bg-gray-100">Wall</button>
        </div>

        <div slot="poster" class="flex items-center justify-center w-full h-full bg-gray-100 absolute inset-0">
            <div class="text-center">
                <div class="inline-block animate-spin rounded-full h-12 w-12 border-4 border-[#D4AF37] border-r-transparent mb-4"></div>
                <p class="text-[#8C8C8C] font-medium">Loading 3D Model...</p>
            </div>
        </div>
    </model-viewer>
    <?php else: ?>
        <div class="flex items-center justify-center h-screen flex-col">
            <span class="material-symbols-outlined text-6xl text-[#8C8C8C] mb-4">view_in_ar</span>
            <h2 class="text-2xl font-bold text-[#3A2E24]">AR Model Not Available</h2>
            <p class="text-[#8C8C8C] mt-2">This product does not have a 3D model yet.</p>
            <a href="shop.php" class="mt-6 text-[#D4AF37] font-bold hover:underline">Return to Shop</a>
        </div>
    <?php endif; ?>

    <!-- Device Compatibility Check -->
    <div id="ar-unsupported" class="hidden items-center justify-center h-screen flex-col absolute inset-0 z-[60] pointer-events-none">
        <div class="bg-white/90 backdrop-blur-md p-8 rounded-3xl shadow-2xl max-w-md mx-4 text-center pointer-events-auto relative">
            <button onclick="document.getElementById('ar-unsupported').classList.add('hidden')" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 transition-colors">
                <span class="material-symbols-outlined">close</span>
            </button>
            
            <span class="material-symbols-outlined text-5xl text-[#D4AF37] mb-4">view_in_ar</span>
            <h2 class="text-2xl font-bold text-[#121212] mb-2">Experience in AR</h2>
            <p class="text-[#8C8C8C] mb-6 text-sm">To view this product in your space, scan the QR code below with your mobile device.</p>
            
            <div id="desktop-qr" class="hidden flex-col items-center bg-white p-4 rounded-xl border border-gray-100 shadow-inner mx-auto">
                <img id="qr-image" src="" alt="QR Code" class="w-48 h-48 mix-blend-multiply">
            </div>
            
            <p class="text-xs text-[#8C8C8C] mt-6">You can still interact with the 3D model here.</p>
        </div>
    </div>

    <!-- Custom Order Confirmation Modal -->
    <div id="customOrderConfirmModal" class="hidden items-center justify-center h-screen flex-col absolute inset-0 z-[70] pointer-events-none bg-black/50 backdrop-blur-sm">
        <div class="bg-white p-8 rounded-3xl shadow-2xl max-w-md mx-4 text-center pointer-events-auto relative">
            <button onclick="closeConfirmCustomOrderModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 transition-colors">
                <span class="material-symbols-outlined">close</span>
            </button>
            
            <span class="material-symbols-outlined text-5xl text-[#D4AF37] mb-4">style</span>
            <h2 class="text-2xl font-bold text-[#121212] mb-2">Confirm Custom Order</h2>
            <p class="text-[#8C8C8C] mb-6 text-sm">Please review the details of your custom-sized item before adding it to your cart.</p>
            
            <div class="text-left bg-gray-50 p-4 rounded-xl border border-gray-200 space-y-2 mb-6">
                <div>
                    <span class="text-xs font-bold text-gray-500 uppercase">Product</span>
                    <p id="confirm-product-name" class="font-bold text-gray-800"></p>
                </div>
                <div>
                    <span class="text-xs font-bold text-gray-500 uppercase">Custom Dimensions</span>
                    <p id="confirm-product-dims" class="font-bold text-gray-800"></p>
                </div>
                <div>
                    <span class="text-xs font-bold text-gray-500 uppercase">Final Price</span>
                    <p id="confirm-product-price" class="font-bold text-lg text-[#D4AF37]"></p>
                </div>
            </div>
            
            <div class="flex gap-3">
                <button onclick="closeConfirmCustomOrderModal()" class="flex-1 py-3 bg-gray-200 text-gray-700 rounded-lg font-bold hover:bg-gray-300 transition">Cancel</button>
                <button id="confirm-and-add-btn" class="flex-1 py-3 bg-[#D4AF37] text-[#121212] rounded-lg font-bold hover:bg-[#C9A24D] transition">Confirm & Add</button>
            </div>
        </div>
    </div>

    <script>
         document.addEventListener('DOMContentLoaded', () => {
            const mv = document.querySelector('model-viewer');
            const unsupportedDiv = document.getElementById('ar-unsupported');

            // --- Modal Helper Functions ---
            const openConfirmCustomOrderModal = () => {
                const modal = document.getElementById('customOrderConfirmModal');
                if (modal) {
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                }
            };

            const closeConfirmCustomOrderModal = () => {
                const modal = document.getElementById('customOrderConfirmModal');
                if (modal) {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                    // Reset confirm button state
                    const confirmBtn = document.getElementById('confirm-and-add-btn');
                    if(confirmBtn) {
                        confirmBtn.textContent = 'Confirm & Add';
                        confirmBtn.disabled = false;
                        confirmBtn.classList.remove('bg-green-600', 'text-white');
                    }
                }
            };
            
            // Make functions global for onclick attributes
            window.openConfirmCustomOrderModal = openConfirmCustomOrderModal;
            window.closeConfirmCustomOrderModal = closeConfirmCustomOrderModal;

            if (mv) {
                customElements.whenDefined('model-viewer').then(() => {
                    if (!mv.canActivateAR) {
                        unsupportedDiv.classList.remove('hidden');
                        unsupportedDiv.classList.add('flex');
    
                        const isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
    
                        if (isMobile) {
                            document.querySelector('#ar-unsupported h2').textContent = 'Device Not Compatible';
                            document.querySelector('#ar-unsupported p').textContent = 'Your device does not support Augmented Reality. You can still interact with the 3D model on this screen.';
                            document.getElementById('desktop-qr').style.display = 'none';
                        } else {
                            document.querySelector('#ar-unsupported h2').textContent = 'View in AR';
                            document.querySelector('#ar-unsupported p').textContent = 'Scan this QR code with your smartphone to view the product in AR.';
    
                            document.getElementById('desktop-qr').classList.remove('hidden');
                            document.getElementById('desktop-qr').classList.add('flex');
                            document.getElementById('qr-image').src = `https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=${encodeURIComponent(window.location.href)}`;
                        }
                    }
                });
    
                const basePrice = <?php echo $product['price']; ?>;

                // --- Main Logic ---
                mv.addEventListener('load', () => {
                    const slider = document.getElementById('scale-slider');
                    const scaleValue = document.getElementById('scale-value');
                    const dimDisplay = document.getElementById('dimensions-display');
                    const priceDisplay = document.getElementById('price-display');
    
                    const initialDims = mv.getDimensions();
    
                    const updateDisplays = () => {
                        const scale = parseFloat(slider.value);
    
                        scaleValue.textContent = Math.round(scale * 100) + '%';
    
                        const newWidth = Math.round(initialDims.x * scale * 100);
                        const newHeight = Math.round(initialDims.y * scale * 100);
                        const newDepth = Math.round(initialDims.z * scale * 100);
                        dimDisplay.textContent = `Approx. Dimensions: ${newWidth}cm (W) x ${newHeight}cm (H) x ${newDepth}cm (D)`;
    
                        const newPrice = Math.round(basePrice * scale);
                        if (priceDisplay) {
                            priceDisplay.textContent = newPrice.toLocaleString() + ' FCFA';
                        }
                    };
    
                    updateDisplays(); // Initial call
    
                    slider.addEventListener('input', () => {
                        const newScale = slider.value;
                        mv.scale = `${newScale} ${newScale} ${newScale}`;
                        updateDisplays();
                    });
                });
    
                // --- Action Buttons ---
                const shareBtn = document.getElementById('share-btn');
                if (shareBtn) {
                    shareBtn.addEventListener('click', async () => {
                        const shareData = {
                            title: <?php echo json_encode($product['name']); ?>,
                            text: 'Check out this product in AR on HomFit!',
                            url: window.location.href
                        };
                        if (navigator.share) {
                            await navigator.share(shareData).catch(err => console.log('Share canceled'));
                        } else {
                            navigator.clipboard.writeText(window.location.href);
                            const originalIcon = shareBtn.innerHTML;
                            shareBtn.innerHTML = '<span class="material-symbols-outlined text-green-600">check</span>';
                            setTimeout(() => shareBtn.innerHTML = originalIcon, 2000);
                        }
                    });
                }
    
                const screenshotBtn = document.getElementById('screenshot-btn');
                if (screenshotBtn) {
                    screenshotBtn.addEventListener('click', async () => {
                        const blob = await mv.toBlob({ mimeType: 'image/png' });
                        const file = new File([blob], 'homfit-ar-snapshot.png', { type: blob.type });
                        if (navigator.canShare && navigator.canShare({ files: [file] })) {
                            await navigator.share({ files: [file], title: 'AR Snapshot' });
                        } else {
                            const url = URL.createObjectURL(blob);
                            const a = document.createElement('a');
                            a.href = url;
                            a.download = file.name;
                            a.click();
                            URL.revokeObjectURL(url);
                        }
                    });
                }
    
                const downloadModelBtn = document.getElementById('download-model-btn');
                if (downloadModelBtn) {
                    downloadModelBtn.addEventListener('click', () => {
                        const link = document.createElement('a');
                        link.href = <?php echo json_encode($product['model_src']); ?>;
                        link.download = <?php echo json_encode(basename($product['model_src'])); ?>;
                    document.body.appendChild(link);
                        link.click();
                    document.body.removeChild(link);
                    });
                }
    
                const orderBtn = document.getElementById('custom-order-btn');
                if (orderBtn) {
                    orderBtn.addEventListener('click', () => {
                        const scale = parseFloat(document.getElementById('scale-slider').value);
                        const initialDims = mv.getDimensions();
                        const newWidth = Math.round(initialDims.x * scale * 100);
                        const newHeight = Math.round(initialDims.y * scale * 100);
                        const newDepth = Math.round(initialDims.z * scale * 100);
                        let dimsString = 'Standard';
                        if (initialDims) {
                            dimsString = `${newWidth}cm x ${newHeight}cm x ${newDepth}cm`;
                        }
                        const finalPrice = Math.round(basePrice * scale);
    
                        // Populate modal
                        document.getElementById('confirm-product-name').textContent = <?php echo json_encode($product['name']); ?> + ' (Custom Size)';
                        document.getElementById('confirm-product-dims').textContent = dimsString;
                        document.getElementById('confirm-product-price').textContent = finalPrice.toLocaleString() + ' FCFA';

                        // Show modal
                        openConfirmCustomOrderModal();

                        // Handle confirmation
                        const confirmBtn = document.getElementById('confirm-and-add-btn');
                        
                        // Clone and replace to remove old listeners and prevent multiple additions
                        const newConfirmBtn = confirmBtn.cloneNode(true);
                        confirmBtn.parentNode.replaceChild(newConfirmBtn, confirmBtn);

                        newConfirmBtn.addEventListener('click', () => {
                            const product = {
                                id: <?php echo $product['id']; ?>,
                                name: <?php echo json_encode($product['name']); ?> + ' (Custom Size)',
                                price: finalPrice,
                                image: <?php echo json_encode($product['image']); ?>,
                                quantity: 1,
                                custom_dimensions: dimsString
                            };
        
                            let cart = JSON.parse(localStorage.getItem('homfit_cart')) || [];
                            cart.push(product);
                            localStorage.setItem('homfit_cart', JSON.stringify(cart));
        
                            // Give feedback and redirect
                            newConfirmBtn.textContent = 'Added!';
                            newConfirmBtn.disabled = true;
                            newConfirmBtn.classList.add('bg-green-600', 'text-white');
                            
                            setTimeout(() => {
                                closeConfirmCustomOrderModal();
                                window.location.href = 'checkout.php';
                            }, 1000);
                        });
                    });
                }
            }
        });
    
        // AR Placement Toggle
        window.setPlacement = (mode) => {
            const mv = document.querySelector('model-viewer');
            mv.setAttribute('ar-placement', mode);
            
            document.getElementById('btn-floor').className = mode === 'floor' ? 'px-4 py-2 rounded-full text-xs font-bold transition-colors bg-[#D4AF37] text-[#121212] shadow-sm' : 'px-4 py-2 rounded-full text-xs font-bold transition-colors text-[#8C8C8C] hover:bg-gray-100';
            document.getElementById('btn-wall').className = mode === 'wall' ? 'px-4 py-2 rounded-full text-xs font-bold transition-colors bg-[#D4AF37] text-[#121212] shadow-sm' : 'px-4 py-2 rounded-full text-xs font-bold transition-colors text-[#8C8C8C] hover:bg-gray-100';
        };
    </script>
</body>
</html>