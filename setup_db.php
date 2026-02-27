<?php
require_once 'db_connect.php';

try {
    echo "<h2>HomFit Database Setup & Update</h2>";
    echo "Checking and updating database schema...<br><br>";

    // 1. Users Table
    $conn->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role ENUM('admin', 'customer') DEFAULT 'customer',
        profile_image VARCHAR(255) DEFAULT 'default-avatar.png',
        points INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Add columns if missing
    $columns = $conn->query("SHOW COLUMNS FROM users")->fetchAll(PDO::FETCH_COLUMN);
    if (!in_array('profile_image', $columns)) { $conn->exec("ALTER TABLE users ADD COLUMN profile_image VARCHAR(255) DEFAULT 'default-avatar.png'"); echo "Updated users table: added profile_image<br>"; }
    if (!in_array('points', $columns)) { $conn->exec("ALTER TABLE users ADD COLUMN points INT DEFAULT 0"); echo "Updated users table: added points<br>"; }

    // 2. Categories Table
    $conn->exec("CREATE TABLE IF NOT EXISTS categories (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        slug VARCHAR(100) NOT NULL,
        description TEXT,
        image VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // 3. Products Table
    $conn->exec("CREATE TABLE IF NOT EXISTS products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        category_id INT,
        name VARCHAR(200) NOT NULL,
        description TEXT,
        price DECIMAL(10, 2) NOT NULL,
        original_price DECIMAL(10, 2) DEFAULT NULL,
        stock INT DEFAULT 0,
        image VARCHAR(255),
        model_src VARCHAR(255),
        material VARCHAR(100),
        dimensions VARCHAR(100),
        ar_enabled TINYINT(1) DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
    )");

    // Add columns if missing
    $p_columns = $conn->query("SHOW COLUMNS FROM products")->fetchAll(PDO::FETCH_COLUMN);
    if (!in_array('original_price', $p_columns)) { $conn->exec("ALTER TABLE products ADD COLUMN original_price DECIMAL(10, 2) DEFAULT NULL"); echo "Updated products table: added original_price<br>"; }
    if (!in_array('model_src', $p_columns)) { $conn->exec("ALTER TABLE products ADD COLUMN model_src VARCHAR(255)"); echo "Updated products table: added model_src<br>"; }
    if (!in_array('material', $p_columns)) { $conn->exec("ALTER TABLE products ADD COLUMN material VARCHAR(100)"); echo "Updated products table: added material<br>"; }
    if (!in_array('dimensions', $p_columns)) { $conn->exec("ALTER TABLE products ADD COLUMN dimensions VARCHAR(100)"); echo "Updated products table: added dimensions<br>"; }
    if (!in_array('ar_enabled', $p_columns)) { $conn->exec("ALTER TABLE products ADD COLUMN ar_enabled TINYINT(1) DEFAULT 0"); echo "Updated products table: added ar_enabled<br>"; }

    // 4. Orders Table
    $conn->exec("CREATE TABLE IF NOT EXISTS orders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        total_amount DECIMAL(10, 2) NOT NULL,
        status VARCHAR(50) DEFAULT 'Pending',
        shipping_address TEXT,
        payment_method VARCHAR(50),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id)
    )");

    // Add columns if missing
    $o_columns = $conn->query("SHOW COLUMNS FROM orders")->fetchAll(PDO::FETCH_COLUMN);
    if (!in_array('shipping_address', $o_columns)) { $conn->exec("ALTER TABLE orders ADD COLUMN shipping_address TEXT"); echo "Updated orders table: added shipping_address<br>"; }
    if (!in_array('payment_method', $o_columns)) { $conn->exec("ALTER TABLE orders ADD COLUMN payment_method VARCHAR(50)"); echo "Updated orders table: added payment_method<br>"; }
    if (!in_array('points_used', $o_columns)) { $conn->exec("ALTER TABLE orders ADD COLUMN points_used INT DEFAULT 0"); echo "Updated orders table: added points_used<br>"; }

    // 5. Order Items Table
    $conn->exec("CREATE TABLE IF NOT EXISTS order_items (
        id INT AUTO_INCREMENT PRIMARY KEY,
        order_id INT NOT NULL,
        product_id INT,
        quantity INT NOT NULL,
        price DECIMAL(10, 2) NOT NULL,
        price_at_purchase DECIMAL(10, 2),
        FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
        FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
    )");
    
    $oi_columns = $conn->query("SHOW COLUMNS FROM order_items")->fetchAll(PDO::FETCH_COLUMN);
    if (!in_array('price_at_purchase', $oi_columns)) { $conn->exec("ALTER TABLE order_items ADD COLUMN price_at_purchase DECIMAL(10, 2)"); echo "Updated order_items table: added price_at_purchase<br>"; }
    if (!in_array('custom_dimensions', $oi_columns)) { $conn->exec("ALTER TABLE order_items ADD COLUMN custom_dimensions VARCHAR(50) DEFAULT NULL"); echo "Updated order_items table: added custom_dimensions<br>"; }

    // 6. Reviews Table
    $conn->exec("CREATE TABLE IF NOT EXISTS reviews (
        id INT AUTO_INCREMENT PRIMARY KEY,
        product_id INT NOT NULL,
        user_id INT NOT NULL,
        rating INT NOT NULL,
        comment TEXT,
        status VARCHAR(20) DEFAULT 'Pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )");

    // 7. Promotions Table
    $conn->exec("CREATE TABLE IF NOT EXISTS promotions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        code VARCHAR(50) NOT NULL UNIQUE,
        discount_percent INT NOT NULL,
        status VARCHAR(20) DEFAULT 'Active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // 8. Team Table
    $conn->exec("CREATE TABLE IF NOT EXISTS team (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        role VARCHAR(100) NOT NULL,
        image VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // 9. Settings Table
    $conn->exec("CREATE TABLE IF NOT EXISTS settings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        setting_key VARCHAR(100) NOT NULL UNIQUE,
        setting_value TEXT
    )");

    // 10. Notifications Table
    $conn->exec("CREATE TABLE IF NOT EXISTS notifications (
        id INT AUTO_INCREMENT PRIMARY KEY,
        type VARCHAR(50) NOT NULL,
        message TEXT NOT NULL,
        is_read TINYINT(1) DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // 11. Password Resets Table
    $conn->exec("CREATE TABLE IF NOT EXISTS password_resets (
        email VARCHAR(100) NOT NULL,
        token VARCHAR(255) NOT NULL,
        expires_at DATETIME NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // 12. FAQ Votes Table
    $conn->exec("CREATE TABLE IF NOT EXISTS faq_votes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        faq_id VARCHAR(50) NOT NULL,
        vote ENUM('yes', 'no') NOT NULL,
        user_ip VARCHAR(45),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    echo "<br><strong>Database schema updated successfully!</strong><br>";

    // --- SEED DATA ---
    echo "<br><strong>Seeding data...</strong><br>";

    // Seed Categories
    $categories = [
        ['name' => 'Bed Room', 'slug' => 'bed-room', 'description' => 'Premium bed frames and cozy essentials designed for rest and relaxation.', 'image' => 'uploads/699a884f02c93_Amish Bel Air Solid Wood High Panel Bed Frame.jpg'],
        ['name' => 'Living Room', 'slug' => 'living-room', 'description' => 'Stylish sofas and coffee tables that create a welcoming heart for any home.', 'image' => 'uploads/6999f3ebe3683_695ca4b214fe4_living room.jpg'],
        ['name' => 'Outdoor', 'slug' => 'outdoor', 'description' => 'Weather-resistant furniture and lighting to transform your patio or garden.', 'image' => 'uploads/699a88b063334_695ea7df66ae2_9294bf9ab651435009819359d36fd057.jpg'],
        ['name' => 'Office', 'slug' => 'office', 'description' => 'Professional desks and ergonomic seating for a productive work environment.', 'image' => 'uploads/699a88fdc8d8d_695ca59051712_office.jpg'],
        ['name' => 'Kitchen', 'slug' => 'kitchen', 'description' => 'Modern islands and bar stools built for functionality and culinary style.', 'image' => 'uploads/699a87df41b31_695ea7ab28eb4_6550a75c3358b6c0b5e7dc12a53da1c2.jpg']
    ];

    foreach ($categories as $cat) {
        $stmt = $conn->prepare("SELECT id FROM categories WHERE name = ?");
        $stmt->execute([$cat['name']]);
        if (!$stmt->fetch()) {
            $stmt = $conn->prepare("INSERT INTO categories (name, slug, description, image) VALUES (?, ?, ?, ?)");
            $stmt->execute([$cat['name'], $cat['slug'], $cat['description'], $cat['image']]);
            echo "Inserted category: {$cat['name']}<br>";
        }
    }

    // Seed Products
    $products = [
        [
            'name' => 'Sunshine Tufted Loveseat',
            'price' => 185000,
            'original_price' => 210000,
            'stock' => 5,
            'dimensions' => '140x85x95 cm',
            'category' => 'Living Room',
            'material' => 'Fabric & Wood',
            'image' => 'uploads/c1.png',
            'description' => 'A vibrant yellow, deep-tufted accent sofa with a curved backrest and stylish tapered legs.'
        ],
        [
            'name' => 'Royal Gilded Sofa',
            'price' => 450000,
            'original_price' => 550000,
            'stock' => 2,
            'dimensions' => '210x90x110 cm',
            'category' => 'Living Room',
            'material' => 'Velvet & Gold Leaf',
            'image' => 'uploads/ch12.jpg',
            'description' => 'An ornate, baroque-style luxury sofa with intricate gold-carved framing and cream velvet.'
        ],
        [
            'name' => 'Nordic Wingback Chair',
            'price' => 75000,
            'original_price' => 95000,
            'stock' => 12,
            'dimensions' => '75x80x105 cm',
            'category' => 'Living Room',
            'material' => 'Wool & Oak',
            'image' => 'uploads/c3.png',
            'description' => 'Scandinavian-inspired wingback armchair in charcoal grey with natural wood tripod legs.'
        ],
        [
            'name' => 'Azure Leather Armchair',
            'price' => 120000,
            'original_price' => 145000,
            'stock' => 8,
            'dimensions' => '85x85x90 cm',
            'category' => 'Office',
            'material' => 'Faux Leather & Steel',
            'image' => 'uploads/c4.png',
            'description' => 'Professional blue leather executive chair with grid tufting and a sturdy four-point base.'
        ],
        [
            'name' => 'Lime Swivel Pod',
            'price' => 95000,
            'original_price' => 115000,
            'stock' => 10,
            'dimensions' => '80x75x85 cm',
            'category' => 'Living Room',
            'material' => 'Synthetic & Chrome',
            'image' => 'uploads/c5.png',
            'description' => 'Modern, futuristic round pod chair in lime green with a polished chrome swivel base.'
        ],
        [
            'name' => 'Navy Club Chair',
            'price' => 65000,
            'original_price' => 80000,
            'stock' => 15,
            'dimensions' => '70x75x80 cm',
            'category' => 'Living Room',
            'material' => 'Textured Linen',
            'image' => 'uploads/c6.png',
            'description' => 'A compact navy blue barrel-style club chair, perfect for small living spaces.'
        ],
        [
            'name' => 'Magenta Orb Chair',
            'price' => 88000,
            'original_price' => 105000,
            'stock' => 6,
            'dimensions' => '78x78x92 cm',
            'category' => 'Office',
            'material' => 'Fabric & Steel',
            'image' => 'uploads/c7.png',
            'description' => 'A bold, circular designer chair in magenta pink featuring a sleek metal pedestal stand.'
        ],
        [
            'name' => 'Sapphire Baroque Settee',
            'price' => 380000,
            'original_price' => 425000,
            'stock' => 3,
            'dimensions' => '180x85x115 cm',
            'category' => 'Living Room',
            'material' => 'Velvet & Wood',
            'image' => 'uploads/c8.png',
            'description' => 'Deep blue velvet settee with gold-finished ornamental carvings and a high arched back.'
        ],
        [
            'name' => 'Executive Leather Throne',
            'price' => 155000,
            'original_price' => 180000,
            'stock' => 4,
            'dimensions' => '95x90x100 cm',
            'category' => 'Office',
            'material' => 'Leather & Mahogany',
            'image' => 'uploads/c9.png',
            'description' => 'Heavy-duty executive armchair with deep padding and premium black leather finish.'
        ],
        [
            'name' => 'Modern L-Shape Kitchen',
            'price' => 1250000,
            'original_price' => 1500000,
            'stock' => 2,
            'dimensions' => '300x240x210 cm',
            'category' => 'Kitchen',
            'material' => 'MDF & Quartz',
            'image' => 'uploads/ca1.png',
            'description' => 'Complete modular L-shaped kitchen set in matte white with charcoal countertops.'
        ],
        [
            'name' => 'Deep Teal Wingback',
            'price' => 135000,
            'original_price' => 160000,
            'stock' => 7,
            'dimensions' => '82x85x110 cm',
            'category' => 'Living Room',
            'material' => 'Velvet & Wood',
            'image' => 'uploads/ch10.jpg',
            'description' => 'Elegant teal velvet wingback chair with diamond tufting and dark wood legs.'
        ],
        [
            'name' => 'Oxford Blue Armchair',
            'price' => 110000,
            'original_price' => 135000,
            'stock' => 10,
            'dimensions' => '80x80x105 cm',
            'category' => 'Living Room',
            'material' => 'Linen & Wood',
            'image' => 'uploads/ch11.jpg',
            'description' => 'Classic button-tufted armchair in oxford blue with traditional cabriole legs.'
        ],
        [
            'name' => 'Imperial White Sofa',
            'price' => 520000,
            'original_price' => 600000,
            'stock' => 2,
            'dimensions' => '220x95x115 cm',
            'category' => 'Living Room',
            'material' => 'Silk & Gold Leaf',
            'image' => 'uploads/ch12.jpg',
            'description' => 'Grand baroque sofa with white silk upholstery and highly detailed gold-leaf trim.'
        ],
        [
            'name' => 'Powder Blue Studded Chair',
            'price' => 125000,
            'original_price' => 150000,
            'stock' => 5,
            'dimensions' => '85x85x110 cm',
            'category' => 'Living Room',
            'material' => 'Cotton Blend',
            'image' => 'uploads/ch13.jpg',
            'description' => 'Light blue wingback chair featuring silver stud detailing and plush cushioning.'
        ],
        [
            'name' => 'Sovereign Accent Chair',
            'price' => 210000,
            'original_price' => 250000,
            'stock' => 3,
            'dimensions' => '90x85x120 cm',
            'category' => 'Living Room',
            'material' => 'Velvet & Gold Leaf',
            'image' => 'uploads/ch14.jpg',
            'description' => 'Luxury throne-style accent chair with heavy floral gold carvings and white velvet.'
        ],
        [
            'name' => 'Ruby Classic Wingback',
            'price' => 115000,
            'original_price' => 140000,
            'stock' => 9,
            'dimensions' => '80x80x108 cm',
            'category' => 'Living Room',
            'material' => 'Woven Fabric',
            'image' => 'uploads/ch16.jpg',
            'description' => 'Timeless ruby red wingback chair with deep button tufting and black curved legs.'
        ],
        [
            'name' => 'Tuscan Leather Armchair',
            'price' => 145000,
            'original_price' => 175000,
            'stock' => 4,
            'dimensions' => '95x90x100 cm',
            'category' => 'Office',
            'material' => 'Genuine Leather',
            'image' => 'uploads/ch17.jpg',
            'description' => 'Rich brown leather armchair with cherry wood trim, ideal for executive offices.'
        ],
        [
            'name' => 'Sky Blue Nordic Lounge',
            'price' => 82000,
            'original_price' => 105000,
            'stock' => 11,
            'dimensions' => '78x82x98 cm',
            'category' => 'Living Room',
            'material' => 'Polyester & Ash',
            'image' => 'uploads/ch18.jpg',
            'description' => 'Soft sky blue lounge chair with a contemporary silhouette and light wood legs.'
        ],
        [
            'name' => 'Gilded Wingback Throne',
            'price' => 240000,
            'original_price' => 285000,
            'stock' => 2,
            'dimensions' => '92x88x125 cm',
            'category' => 'Living Room',
            'material' => 'Faux Leather',
            'image' => 'uploads/ch14.jpg',
            'description' => 'A majestic gilded wingback throne chair with gold accents and faux leather upholstery.'
        ],
        [
            'name' => 'Emerald Velvet Bed',
            'price' => 350000,
            'original_price' => 425000,
            'stock' => 10,
            'dimensions' => '160 x 200 x 110 cm',
            'category' => 'Bed Room',
            'material' => 'Velvet & Solid Wood',
            'image' => 'uploads/699a8e382878e_69602349c9747_708616fca48ff9a27f3044f158326252.jpg',
            'description' => 'Elegant emerald green velvet upholstered bed frame with a minimalist headboard design.'
        ],
        [
            'name' => 'Beige Channel Bed',
            'price' => 380000,
            'original_price' => 450000,
            'stock' => 8,
            'dimensions' => '180 x 200 x 120 cm',
            'category' => 'Bed Room',
            'material' => 'Linen & Wood',
            'image' => 'uploads/699a8f1fadda4_69602176ea037_2886cc3b81a9e858a5190aeac10bfad0.jpg',
            'description' => 'Modern beige bed frame featuring a vertical channel-tufted headboard for a sophisticated look.'
        ],
        [
            'name' => 'Royal Gold Sofa',
            'price' => 1200000,
            'original_price' => 1500000,
            'stock' => 2,
            'dimensions' => '220 x 90 x 115 cm',
            'category' => 'Living Room',
            'material' => 'Leather & Gilded Wood',
            'image' => 'uploads/699a91f2869b1_695ca3ee50d08_ch12.jpg',
            'description' => 'Luxurious Baroque-style white leather sofa with intricate gold-leaf hand-carved detailing.'
        ],
        [
            'name' => 'Modern TV Console',
            'price' => 185000,
            'original_price' => 225000,
            'stock' => 15,
            'dimensions' => '180 x 40 x 140 cm',
            'category' => 'Living Room',
            'material' => 'MDF & Veneer',
            'image' => 'uploads/699a8f8c52e33_696024b34b98c_357755434aa65fd5729ec5a23d1c0750.jpg',
            'description' => 'Dark espresso entertainment center with integrated shelving and storage drawers.'
        ],
        [
            'name' => 'Minimalist Coffee Table',
            'price' => 95000,
            'original_price' => 120000,
            'stock' => 20,
            'dimensions' => '100 x 60 x 45 cm',
            'category' => 'Living Room',
            'material' => 'Engineered Wood',
            'image' => 'uploads/699a8d4f92485_ot1.png',
            'description' => 'Two-tone oval coffee table with a central drawer and open side compartments.'
        ],
        [
            'name' => 'Classic Pedestal Table',
            'price' => 450000,
            'original_price' => 550000,
            'stock' => 4,
            'dimensions' => '120 x 120 x 78 cm',
            'category' => 'Kitchen',
            'material' => 'Marble & Carved Wood',
            'image' => 'uploads/699a92aeda931_695cb6519e3b3_dt2.jpg',
            'description' => 'Round dining table featuring a marble inlay top and a heavy decorative pedestal base.'
        ],
        [
            'name' => 'Black Tiered Wine Rack',
            'price' => 45000,
            'original_price' => 60000,
            'stock' => 25,
            'dimensions' => '45 x 25 x 35 cm',
            'category' => 'Kitchen',
            'material' => 'Painted Pine Wood',
            'image' => 'uploads/699a8eafcc302_69602262f0529_61968e762ed6f04529f72c77cb79d805.jpg',
            'description' => 'Space-saving 12-bottle wooden wine rack in a sleek matte black finish.'
        ],
        [
            'name' => 'Imperial Side Table',
            'price' => 150000,
            'original_price' => 185000,
            'stock' => 6,
            'dimensions' => '50 x 50 x 65 cm',
            'category' => 'Living Room',
            'material' => 'Resin & Gold Trim',
            'image' => 'uploads/699a8c4074850_stool1.jpg',
            'description' => 'Elegant white round side table with gold filigree accents and tapered fluted legs.'
        ],
        [
            'name' => 'Executive Aero Desk',
            'price' => 650000,
            'original_price' => 800000,
            'stock' => 3,
            'dimensions' => '200 x 90 x 76 cm',
            'category' => 'Office',
            'material' => 'Walnut & Polished Chrome',
            'image' => 'uploads/699a8cc0a99b9_ot2.png',
            'description' => 'Futuristic executive desk with curved walnut pedestals and a high-gloss floating top.'
        ],
        [
            'name' => 'Velvet Vanity Ottoman',
            'price' => 55000,
            'original_price' => 75000,
            'stock' => 30,
            'dimensions' => '40 x 40 x 45 cm',
            'category' => 'Bed Room',
            'material' => 'Velvet & Stainless Steel',
            'image' => 'uploads/699a900a50bdd_696023cd639ac_895268d31b18e84e84d70d12aff9007c.jpg',
            'description' => 'Round white velvet stool with stylish gold-finished cylindrical legs.'
        ]
    ];

    foreach ($products as $prod) {
        // Get Category ID
        $stmt = $conn->prepare("SELECT id FROM categories WHERE name = ?");
        $stmt->execute([$prod['category']]);
        $cat = $stmt->fetch(PDO::FETCH_ASSOC);
        $catId = $cat ? $cat['id'] : null;

        // Check if product exists
        $stmt = $conn->prepare("SELECT id FROM products WHERE name = ?");
        $stmt->execute([$prod['name']]);
        
        if (!$stmt->fetch()) {
            $sql = "INSERT INTO products (name, price, original_price, stock, dimensions, category_id, material, image, description, ar_enabled) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 0)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                $prod['name'], 
                $prod['price'], 
                $prod['original_price'], 
                $prod['stock'], 
                $prod['dimensions'], 
                $catId, 
                $prod['material'], 
                $prod['image'], 
                $prod['description']
            ]);
            echo "Inserted product: {$prod['name']}<br>";
        }
    }

    echo "You can now delete this file or keep it for future updates.";

} catch (PDOException $e) {
    echo "Error updating database: " . $e->getMessage();
}
?>