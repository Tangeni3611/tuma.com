<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TUMA | Grocery Marketplace</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        :root {
            --primary-color: #16a34a;
            --primary-dark: #15803d;
            --accent-color: #f59e0b;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            scroll-behavior: smooth;
        }
        
        /* Improved Mobile Responsiveness */
        @media (max-width: 640px) {
            .product-grid {
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 0.75rem !important;
            }
            
            .product-card {
                padding: 0.75rem !important;
                margin-bottom: 0 !important;
            }
            
            .product-image {
                height: 120px !important;
                margin-bottom: 0.5rem !important;
            }
            
            .product-title {
                font-size: 0.875rem !important;
                line-height: 1.2 !important;
                margin-bottom: 0.25rem !important;
                height: 2.4rem;
                overflow: hidden;
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
            }
            
            .product-price {
                font-size: 1rem !important;
            }
            
            .quick-actions {
                padding: 1rem !important;
                margin-bottom: 1rem !important;
            }
            
            .quick-action-grid {
                grid-template-columns: repeat(3, 1fr) !important;
                gap: 0.5rem !important;
            }
            
            .quick-action-btn {
                padding: 0.75rem 0.5rem !important;
            }
            
            .quick-action-btn i {
                font-size: 1.25rem !important;
                margin-bottom: 0.25rem !important;
            }
            
            .category-scroll {
                padding-bottom: 0.5rem !important;
                margin-bottom: 1rem !important;
            }
            
            .category-tab {
                padding: 0.5rem 1rem !important;
                font-size: 0.875rem !important;
                margin-right: 0.5rem !important;
            }
            
            .category-tab i {
                margin-right: 0.25rem !important;
            }
            
            .search-bar {
                margin: 0 0.5rem !important;
            }
            
            .search-input {
                padding-left: 2.5rem !important;
                padding-right: 2.5rem !important;
                font-size: 0.875rem !important;
            }
            
            .header-icons {
                gap: 0.25rem !important;
            }
            
            .header-icons button, .header-icons a {
                padding: 0.5rem !important;
            }
            
            .mobile-bottom-nav {
                display: flex !important;
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                background: white;
                border-top: 1px solid #e5e7eb;
                z-index: 40;
                padding: 0.5rem 0;
            }
            
            .mobile-nav-item {
                flex: 1;
                display: flex;
                flex-direction: column;
                align-items: center;
                padding: 0.5rem;
                color: #6b7280;
                text-decoration: none;
                font-size: 0.75rem;
            }
            
            .mobile-nav-item.active {
                color: #16a34a;
            }
            
            .mobile-nav-item i {
                font-size: 1.25rem;
                margin-bottom: 0.25rem;
            }
            
            .mobile-cart-badge {
                position: absolute;
                top: -2px;
                right: 50%;
                transform: translateX(50%);
                background-color: #ef4444;
                color: white;
                border-radius: 50%;
                width: 16px;
                height: 16px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 0.625rem;
                font-weight: 600;
            }
            
            main {
                padding-bottom: 4rem !important;
                padding-left: 0.75rem !important;
                padding-right: 0.75rem !important;
            }
            
            .section-title {
                font-size: 1.25rem !important;
                margin-bottom: 1rem !important;
            }
            
            .stock-badge {
                font-size: 0.625rem !important;
                padding: 0.125rem 0.375rem !important;
            }
            
            .featured-badge, .discount-badge {
                font-size: 0.625rem !important;
                padding: 0.125rem 0.5rem !important;
            }
            
            .cart-badge {
                width: 16px !important;
                height: 16px !important;
                font-size: 0.625rem !important;
            }
            
            .floating-action {
                width: 50px !important;
                height: 50px !important;
                bottom: 4.5rem !important;
                right: 1rem !important;
            }
            
            .floating-action i {
                font-size: 1.25rem !important;
            }
            
            .quantity-btn {
                width: 24px !important;
                height: 24px !important;
            }
            
            /* Mobile Category Tabs Scroll */
            .category-scroll {
                overflow-x: auto;
                white-space: nowrap;
                -webkit-overflow-scrolling: touch;
            }
        }
        
        .sidebar-item.active {
            background-color: #f0fdf4;
            color: #16a34a;
            border-right: 3px solid #16a34a;
        }
        
        .product-card {
            transition: all 0.3s ease;
            position: relative;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        .cart-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: #ef4444;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .category-tab {
            white-space: nowrap;
            padding: 0.75rem 1.5rem;
            border-radius: 9999px;
            background-color: #f3f4f6;
            margin-right: 0.75rem;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 500;
            border: 2px solid transparent;
            display: inline-flex;
            align-items: center;
        }
        
        .category-tab:hover, .category-tab.active {
            background-color: #16a34a;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        
        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }
        
        .toast {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background-color: #16a34a;
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            transform: translateY(100px);
            opacity: 0;
            transition: transform 0.3s, opacity 0.3s;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            max-width: 90%;
            word-break: break-word;
        }
        
        .toast.show {
            transform: translateY(0);
            opacity: 1;
        }
        
        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .quantity-btn {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background-color: #f3f4f6;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        
        .quantity-btn:hover {
            background-color: #e5e7eb;
        }
        
        .floating-action {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            width: 60px;
            height: 60px;
            background: #16a34a;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 25px rgba(22, 163, 74, 0.3);
            cursor: pointer;
            z-index: 30;
            transition: all 0.3s ease;
        }
        
        .floating-action:hover {
            transform: scale(1.1);
            background: #15803d;
        }

        .featured-badge {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .discount-badge {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            padding: 0.25rem 0.5rem;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
            position: absolute;
            top: 0.5rem;
            left: 0.5rem;
        }

        .quick-actions {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .quick-action-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 1rem;
            background: white;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
        }

        .quick-action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border-color: #16a34a;
        }

        .quick-action-btn i {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            color: #16a34a;
        }

        .product-grid {
            display: grid;
            gap: 1rem;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        }

        /* Stock Status Styles */
        .stock-badge {
            padding: 0.25rem 0.5rem;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
            position: absolute;
            top: 0.5rem;
            right: 0.5rem;
        }
        
        .stock-in-stock {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }
        
        .stock-low-stock {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
        }
        
        .stock-out-of-stock {
            background: linear-gradient(135deg, #6b7280, #4b5563);
            color: white;
        }
        
        .out-of-stock-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.9);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
        }

        /* Mobile Menu Styles */
        .mobile-menu-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 40;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s, visibility 0.3s;
        }

        .mobile-menu-overlay.show {
            opacity: 1;
            visibility: visible;
        }

        .mobile-menu-drawer {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 80%;
            max-width: 320px;
            background-color: white;
            z-index: 50;
            transform: translateX(-100%);
            transition: transform 0.3s ease;
            overflow-y: auto;
            box-shadow: 4px 0 6px -1px rgba(0, 0, 0, 0.1);
        }

        .mobile-menu-drawer.show {
            transform: translateX(0);
        }

        .mobile-menu-item {
            display: flex;
            align-items: center;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #f3f4f6;
            color: #374151;
            text-decoration: none;
            transition: background-color 0.2s;
        }

        .mobile-menu-item:hover, .mobile-menu-item.active {
            background-color: #f0fdf4;
            color: #16a34a;
        }

        .mobile-menu-item i {
            width: 24px;
            margin-right: 12px;
            text-align: center;
        }

        /* Cart Sidebar Styles */
        .cart-sidebar {
            background: white;
            border-left: 1px solid #e5e7eb;
            height: 100vh;
            overflow-y: auto;
            transition: all 0.3s ease;
        }

        .cart-item {
            border-bottom: 1px solid #f3f4f6;
            padding: 1rem 0;
        }

        .cart-item:last-child {
            border-bottom: none;
        }
        
        /* Mobile Bottom Navigation */
        .mobile-bottom-nav {
            display: none;
        }
        
        @media (min-width: 768px) {
            .mobile-bottom-nav {
                display: none !important;
            }
        }
        
        /* Improved Mobile Search */
        @media (max-width: 768px) {
            .header-container {
                flex-wrap: wrap;
                padding: 0.5rem !important;
            }
            
            .mobile-menu-button {
                order: 1;
            }
            
            .search-container {
                order: 3;
                width: 100%;
                margin-top: 0.5rem;
                margin-left: 0 !important;
                margin-right: 0 !important;
            }
            
            .header-icons {
                order: 2;
            }
        }
    </style>
</head>
<body class="bg-gray-50">
    <?php
    // Load products from JSON file with error handling
    function loadProductsFromJSON() {
        $productsFile = 'data/products.json';
        
        // Check if file exists
        if (!file_exists($productsFile)) {
            // Create default products if file doesn't exist
            $defaultProducts = [
                [
                    "id" => 1,
                    "name" => "Fresh Apples",
                    "price" => 45.99,
                    "category" => "produce",
                    "image" => "https://images.unsplash.com/photo-1568702846914-96b305d2aaeb?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80",
                    "rating" => 4.5,
                    "description" => "Fresh and crisp red apples",
                    "stock" => 25,
                    "featured" => true,
                    "original_price" => 52.99
                ],
                [
                    "id" => 2,
                    "name" => "Whole Wheat Bread",
                    "price" => 32.50,
                    "category" => "bakery",
                    "image" => "https://images.unsplash.com/photo-1509440159596-0249088772ff?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80",
                    "rating" => 4.2,
                    "description" => "Freshly baked whole wheat bread",
                    "stock" => 15,
                    "featured" => false
                ],
                [
                    "id" => 3,
                    "name" => "Orange Juice",
                    "price" => 28.75,
                    "category" => "beverages",
                    "image" => "https://images.unsplash.com/photo-1600271886742-f049cd451bba?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80",
                    "rating" => 4.7,
                    "description" => "100% pure orange juice",
                    "stock" => 30,
                    "featured" => true
                ],
                [
                    "id" => 4,
                    "name" => "Potato Chips",
                    "price" => 19.99,
                    "category" => "snacks",
                    "image" => "https://images.unsplash.com/photo-1566475952902-8f6a4e5d5c36?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80",
                    "rating" => 4.0,
                    "description" => "Crunchy salted potato chips",
                    "stock" => 8,
                    "featured" => false,
                    "original_price" => 24.99
                ],
                [
                    "id" => 5,
                    "name" => "Milk 1L",
                    "price" => 35.50,
                    "category" => "dairy",
                    "image" => "https://images.unsplash.com/photo-1550583724-b2692b85b150?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80",
                    "rating" => 4.6,
                    "description" => "Fresh full cream milk",
                    "stock" => 20,
                    "featured" => true
                ],
                [
                    "id" => 6,
                    "name" => "Hand Soap",
                    "price" => 42.25,
                    "category" => "personal-care",
                    "image" => "https://images.unsplash.com/photo-1608500218590-1f5283205e15?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80",
                    "rating" => 4.3,
                    "description" => "Antibacterial hand soap",
                    "stock" => 12,
                    "featured" => false
                ],
                [
                    "id" => 7,
                    "name" => "Cornflakes",
                    "price" => 58.99,
                    "category" => "breakfast-cereals",
                    "image" => "https://images.unsplash.com/photo-1517673132405-a56a62b18caf?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80",
                    "rating" => 4.4,
                    "description" => "Crispy cornflakes breakfast cereal",
                    "stock" => 18,
                    "featured" => true,
                    "original_price" => 65.99
                ],
                [
                    "id" => 8,
                    "name" => "Carrots 500g",
                    "price" => 22.50,
                    "category" => "produce",
                    "image" => "https://images.unsplash.com/photo-1598170845058-78131a90f4bf?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80",
                    "rating" => 4.1,
                    "description" => "Fresh organic carrots",
                    "stock" => 0,
                    "featured" => false
                ]
            ];
            
            // Create directory if it doesn't exist
            $dir = dirname($productsFile);
            if (!file_exists($dir)) {
                mkdir($dir, 0777, true);
            }
            
            // Create the file with default products
            file_put_contents($productsFile, json_encode($defaultProducts, JSON_PRETTY_PRINT));
            return $defaultProducts;
        }
        
        // Read and parse the JSON file
        $data = file_get_contents($productsFile);
        $products = json_decode($data, true);
        
        // Return products or empty array if decoding fails
        return is_array($products) ? $products : [];
    }

    // PHP variables and logic
    $page_title = "TUMA | Grocery Marketplace";
    $current_page = "shop";
    $user_name = "Welcome Back!";
    
    // Load products from JSON file
    $products = loadProductsFromJSON();
    
    // Updated categories array to match admin.php with 70+ categories
    $categories = [
        "all" => ["name" => "All Products", "icon" => "fas fa-list"],
        "bakery" => ["name" => "Bakery", "icon" => "fas fa-bread-slice"],
        "breakfast-cereals" => ["name" => "Breakfast & Cereals", "icon" => "fas fa-bowl-food"],
        "beverages" => ["name" => "Beverages", "icon" => "fas fa-wine-bottle"],
        "snacks" => ["name" => "Snacks", "icon" => "fas fa-cookie"],
        "food-cupboard" => ["name" => "Cupboard Food", "icon" => "fas fa-archive"],
        "personal-care" => ["name" => "Personal Care", "icon" => "fas fa-soap"],
        "condiments" => ["name" => "Condiments & Sauces", "icon" => "fas fa-mortar-pestle"],
        "meat" => ["name" => "Meat", "icon" => "fas fa-drumstick-bite"],
        "produce" => ["name" => "Produce", "icon" => "fas fa-carrot"],
        "dairy" => ["name" => "Dairy & Eggs", "icon" => "fas fa-egg"],
        "household" => ["name" => "Household", "icon" => "fas fa-home"],
        "alcohol" => ["name" => "Alcohol", "icon" => "fas fa-beer"],
        "frozen" => ["name" => "Frozen Foods", "icon" => "fas fa-snowflake"],
        "baby-care" => ["name" => "Baby Care", "icon" => "fas fa-baby"],
        "pet-supplies" => ["name" => "Pet Supplies", "icon" => "fas fa-paw"],
        "health-wellness" => ["name" => "Health & Wellness", "icon" => "fas fa-heartbeat"],
        "seafood" => ["name" => "Seafood", "icon" => "fas fa-fish"],
        "deli" => ["name" => "Deli & Prepared Foods", "icon" => "fas fa-utensils"],
        "international" => ["name" => "International Foods", "icon" => "fas fa-globe"],
        "gluten-free" => ["name" => "Gluten Free", "icon" => "fas fa-seedling"],
        "organic" => ["name" => "Organic", "icon" => "fas fa-leaf"],
        "vegetarian-vegan" => ["name" => "Vegetarian & Vegan", "icon" => "fas fa-carrot"],
        "baking-ingredients" => ["name" => "Baking Ingredients", "icon" => "fas fa-mortar-pestle"],
        "spices-herbs" => ["name" => "Spices & Herbs", "icon" => "fas fa-pepper-hot"],
        "canned-goods" => ["name" => "Canned Goods", "icon" => "fas fa-box"],
        "pasta-rice" => ["name" => "Pasta & Rice", "icon" => "fas fa-wheat-alt"],
        "soups-broths" => ["name" => "Soups & Broths", "icon" => "fas fa-utensil-spoon"],
        "coffee-tea" => ["name" => "Coffee & Tea", "icon" => "fas fa-mug-hot"],
        "juices" => ["name" => "Juices", "icon" => "fas fa-glass-whiskey"],
        "soft-drinks" => ["name" => "Soft Drinks", "icon" => "fas fa-glass-cheers"],
        "energy-drinks" => ["name" => "Energy Drinks", "icon" => "fas fa-bolt"],
        "candy-chocolate" => ["name" => "Candy & Chocolate", "icon" => "fas fa-candy-cane"],
        "cookies" => ["name" => "Cookies", "icon" => "fas fa-cookie-bite"],
        "chips" => ["name" => "Chips & Pretzels", "icon" => "fas fa-pizza-slice"],
        "nuts-seeds" => ["name" => "Nuts & Seeds", "icon" => "fas fa-acorn"],
        "cleaning-supplies" => ["name" => "Cleaning Supplies", "icon" => "fas fa-broom"],
        "paper-products" => ["name" => "Paper Products", "icon" => "fas fa-toilet-paper"],
        "laundry" => ["name" => "Laundry", "icon" => "fas fa-tshirt"],
        "personal-hygiene" => ["name" => "Personal Hygiene", "icon" => "fas fa-hands-wash"],
        "oral-care" => ["name" => "Oral Care", "icon" => "fas fa-tooth"],
        "hair-care" => ["name" => "Hair Care", "icon" => "fas fa-spray-can"],
        "skin-care" => ["name" => "Skin Care", "icon" => "fas fa-hand-sparkles"],
        "ice-cream" => ["name" => "Ice Cream & Desserts", "icon" => "fas fa-ice-cream"],
        "frozen-vegetables" => ["name" => "Frozen Vegetables", "icon" => "fas fa-carrot"],
        "frozen-meals" => ["name" => "Frozen Meals", "icon" => "fas fa-drumstick-bite"],
        "frozen-seafood" => ["name" => "Frozen Seafood", "icon" => "fas fa-fish"],
        "wine" => ["name" => "Wine", "icon" => "fas fa-wine-glass-alt"],
        "beer" => ["name" => "Beer", "icon" => "fas fa-beer"],
        "spirits" => ["name" => "Spirits", "icon" => "fas fa-glass-whiskey"],
        "cigarettes-tobacco" => ["name" => "Cigarettes & Tobacco", "icon" => "fas fa-smoking"],
        "office-school" => ["name" => "Office & School Supplies", "icon" => "fas fa-pencil-alt"],
        "kitchen-utensils" => ["name" => "Kitchen Utensils", "icon" => "fas fa-utensils"],
        "party-supplies" => ["name" => "Party Supplies", "icon" => "fas fa-birthday-cake"],
        "seasonal" => ["name" => "Seasonal Items", "icon" => "fas fa-calendar-alt"],
        "grilling-bbq" => ["name" => "Grilling & BBQ", "icon" => "fas fa-fire"],
        "diet-foods" => ["name" => "Diet Foods", "icon" => "fas fa-weight"],
        "protein-supplements" => ["name" => "Protein & Supplements", "icon" => "fas fa-dumbbell"],
        "bread" => ["name" => "Bread", "icon" => "fas fa-bread-slice"],
        "pastries" => ["name" => "Pastries", "icon" => "fas fa-croissant"],
        "cheese" => ["name" => "Cheese", "icon" => "fas fa-cheese"],
        "yogurt" => ["name" => "Yogurt", "icon" => "fas fa-blender"],
        "butter-margarine" => ["name" => "Butter & Margarine", "icon" => "fas fa-utensil-knife"],
        "fresh-herbs" => ["name" => "Fresh Herbs", "icon" => "fas fa-leaf"],
        "salads" => ["name" => "Salads", "icon" => "fas fa-apple-alt"],
        "flowers-plants" => ["name" => "Flowers & Plants", "icon" => "fas fa-seedling"],
        "automotive" => ["name" => "Automotive", "icon" => "fas fa-car"],
        "hardware" => ["name" => "Hardware", "icon" => "fas fa-tools"],
        "pharmacy" => ["name" => "Pharmacy", "icon" => "fas fa-pills"],
        "books-magazines" => ["name" => "Books & Magazines", "icon" => "fas fa-book"]
    ];

    // Get current category from URL or default to 'all'
    $current_category = isset($_GET['category']) ? $_GET['category'] : 'all';
    $current_search = isset($_GET['search']) ? $_GET['search'] : '';

    // Filter products based on category and search
    $filtered_products = $products;
    
    if ($current_category !== 'all') {
        $filtered_products = array_filter($filtered_products, function($product) use ($current_category) {
            return $product['category'] === $current_category;
        });
    }
    
    if (!empty($current_search)) {
        $search_term = strtolower($current_search);
        $filtered_products = array_filter($filtered_products, function($product) use ($search_term) {
            $name_match = strpos(strtolower($product['name']), $search_term) !== false;
            $desc_match = isset($product['description']) && strpos(strtolower($product['description']), $search_term) !== false;
            return $name_match || $desc_match;
        });
    }

    $product_count = count($filtered_products);
    ?>

    <!-- Toast Notification -->
    <div id="toast" class="toast" role="alert" aria-live="polite" aria-atomic="true"></div>

    <!-- Floating Action Button -->
    <div class="floating-action" id="floatingCart" onclick="toggleCartSidebar()">
        <i class="fas fa-shopping-cart"></i>
        <span class="cart-badge" id="floatingCartCount">0</span>
    </div>

    <div class="flex h-screen">
        <!-- Sidebar Navigation (Desktop) -->
        <div class="hidden md:flex md:w-64 bg-white shadow-lg flex-col">
            <!-- TUMA Logo -->
            <div class="p-6 border-b border-gray-100">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-green-600 rounded-full flex items-center justify-center text-white font-bold text-lg">TM</div>
                    <span class="text-xl font-bold text-gray-800">TUMA</span>
                </div>
                <p class="text-xs text-gray-500 mt-1">Grocery Marketplace</p>
            </div>
            
            <!-- User Info -->
            <div class="p-4 border-b border-gray-100">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                        <span class="text-green-600 font-semibold text-lg">
                            <i class="fas fa-user"></i>
                        </span>
                    </div>
                    <div>
                        <p class="font-medium text-gray-800"><?php echo $user_name; ?></p>
                        <p class="text-sm text-green-600 font-medium">Guest User</p>
                    </div>
                </div>
            </div>
            
            <!-- Menu Items -->
            <div class="flex-1 overflow-y-auto py-4">
                <nav class="space-y-1 px-4">
                    <a href="index.php" class="sidebar-item flex items-center px-4 py-3 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                        <i class="fas fa-home mr-3 text-lg"></i>
                        Home
                    </a>
                    <a href="shop.php" class="sidebar-item active flex items-center px-4 py-3 text-sm font-medium rounded-lg">
                        <i class="fas fa-store mr-3 text-lg"></i>
                        Shop
                    </a>
                    <a href="favorites.php" class="sidebar-item flex items-center px-4 py-3 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                        <i class="fas fa-heart mr-3 text-lg"></i>
                        Favourites
                    </a>
                    <a href="orders.php" class="sidebar-item flex items-center px-4 py-3 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                        <i class="fas fa-shopping-bag mr-3 text-lg"></i>
                        My Orders
                    </a>
                    <a href="about.php" class="sidebar-item flex items-center px-4 py-3 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                        <i class="fas fa-info-circle mr-3 text-lg"></i>
                        About TUMA
                    </a>
                </nav>
                
                <!-- Support Section -->
                <div class="mt-8 px-4">
                    <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Support</h3>
                    <a href="contact.php" class="w-full flex items-center px-4 py-3 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                        <i class="fas fa-headset mr-3 text-lg"></i>
                        Contact Support
                    </a>
                </div>
                
                <!-- Account Section -->
                <div class="mt-auto px-4 py-6 border-t border-gray-100">
                    <a href="login.php" class="flex items-center px-4 py-3 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                        <i class="fas fa-user-circle mr-3 text-lg"></i>
                        Sign In / Register
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Navigation Bar -->
            <header class="bg-white shadow-sm z-10 sticky top-0">
                <div class="flex items-center justify-between px-4 py-3 md:px-6 md:py-4 header-container">
                    <!-- Mobile Menu Button -->
                    <button id="mobileMenuButton" class="md:hidden text-gray-500 p-2 rounded-lg hover:bg-gray-100 transition-colors mobile-menu-button">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    
                    <!-- Right Side Icons (Mobile) -->
                    <div class="flex items-center space-x-2 md:space-x-4 header-icons">
                        <!-- Favorites -->
                        <div class="relative">
                            <a href="favorites.php" class="p-2 rounded-lg text-gray-600 hover:bg-gray-100 transition-colors">
                                <i class="fas fa-heart"></i>
                            </a>
                        </div>
                        
                        <!-- Cart Icon -->
                        <div class="relative">
                            <button onclick="toggleCartSidebar()" class="p-2 rounded-lg bg-gray-100 text-gray-600 hover:bg-gray-200 transition-colors">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                            <span class="cart-badge" id="navbarCartCount">0</span>
                        </div>

                        <!-- User Account -->
                        <div class="relative">
                            <a href="login.php" class="p-2 rounded-lg text-gray-600 hover:bg-gray-100 transition-colors">
                                <i class="fas fa-user"></i>
                            </a>
                        </div>
                    </div>
                    
                    <!-- Search Bar -->
                    <div class="flex-1 max-w-2xl mx-4 search-container">
                        <form method="GET" action="shop.php" class="relative">
                            <input type="hidden" name="category" value="<?php echo $current_category; ?>">
                            <input type="text" name="search" id="searchInput" placeholder="Search products..." 
                                   value="<?php echo htmlspecialchars($current_search); ?>"
                                   class="w-full pl-12 pr-10 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent bg-gray-50 transition-all search-input">
                            <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            <?php if (!empty($current_search)): ?>
                            <a href="shop.php?category=<?php echo $current_category; ?>" class="cursor-pointer absolute right-12 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors" aria-label="Clear search">
                                <i class="fas fa-times"></i>
                            </a>
                            <?php endif; ?>
                            <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-green-600 hover:text-green-700 transition-colors">
                                <i class="fas fa-arrow-right"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </header>
            
            <!-- Main Content Area -->
            <main class="flex-1 overflow-y-auto p-4 md:p-6">
                <!-- Quick Actions Section -->
                <section class="quick-actions mb-6 md:mb-8">
                    <h2 class="text-lg md:text-xl font-bold text-gray-800 mb-4">Quick Shop</h2>
                    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-3 md:gap-4 quick-action-grid">
                        <a href="shop.php?category=bakery" class="quick-action-btn">
                            <i class="fas fa-bread-slice"></i>
                            <span class="text-xs md:text-sm font-medium">Bakery</span>
                        </a>
                        <a href="shop.php?category=beverages" class="quick-action-btn">
                            <i class="fas fa-wine-bottle"></i>
                            <span class="text-xs md:text-sm font-medium">Drinks</span>
                        </a>
                        <a href="shop.php?category=snacks" class="quick-action-btn">
                            <i class="fas fa-cookie"></i>
                            <span class="text-xs md:text-sm font-medium">Snacks</span>
                        </a>
                        <a href="shop.php?category=dairy" class="quick-action-btn">
                            <i class="fas fa-egg"></i>
                            <span class="text-xs md:text-sm font-medium">Dairy</span>
                        </a>
                        <a href="shop.php?category=produce" class="quick-action-btn">
                            <i class="fas fa-carrot"></i>
                            <span class="text-xs md:text-sm font-medium">Produce</span>
                        </a>
                        <a href="shop.php?category=personal-care" class="quick-action-btn">
                            <i class="fas fa-soap"></i>
                            <span class="text-xs md:text-sm font-medium">Care</span>
                        </a>
                    </div>
                </section>
                
                <!-- Categories Section -->
                <section class="mb-6 md:mb-8">
                    <div class="flex items-center justify-between mb-4 md:mb-6">
                        <h2 class="text-xl md:text-2xl font-bold text-gray-800 section-title">Browse Categories</h2>
                        <span id="productCounter" class="text-gray-500 text-xs md:text-sm">Showing <span id="productCount"><?php echo $product_count; ?></span> products</span>
                    </div>
                    
                    <div id="categoryTabs" class="flex overflow-x-auto pb-2 mb-4 md:mb-6 scrollbar-hide category-scroll" role="tablist" aria-label="Product categories">
                        <?php 
                        // Display a curated selection of popular categories for better mobile experience
                        $popular_categories = [
                            "all", "bakery", "beverages", "snacks", "produce", "dairy", 
                            "personal-care", "meat", "frozen", "alcohol", "household"
                        ];
                        
                        foreach ($categories as $key => $category): 
                            // On mobile, show only popular categories to avoid clutter
                            if (isset($_GET['show_all_categories']) || in_array($key, $popular_categories)): ?>
                                <?php 
                                $is_active = $key === $current_category;
                                ?>
                                <a href="shop.php?category=<?php echo $key; ?><?php echo !empty($current_search) ? '&search=' . urlencode($current_search) : ''; ?>" 
                                   class="category-tab <?php echo $is_active ? 'active' : ''; ?>" 
                                   role="tab" 
                                   aria-selected="<?php echo $is_active ? 'true' : 'false'; ?>">
                                    <i class="<?php echo $category['icon']; ?>"></i>
                                    <span class="ml-1"><?php echo $category['name']; ?></span>
                                </a>
                            <?php endif;
                        endforeach; ?>
                        
                        <!-- Show More Categories Button for Mobile -->
                        <?php if (!isset($_GET['show_all_categories'])): ?>
                            <a href="shop.php?show_all_categories=1&category=<?php echo $current_category; ?><?php echo !empty($current_search) ? '&search=' . urlencode($current_search) : ''; ?>" 
                               class="category-tab bg-gray-100 text-gray-700">
                                <i class="fas fa-ellipsis-h"></i>
                                <span class="ml-1">More</span>
                            </a>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Show All Categories Section (when show_all_categories is set) -->
                    <?php if (isset($_GET['show_all_categories'])): ?>
                    <div class="mt-4 p-4 bg-gray-50 rounded-lg">
                        <div class="flex justify-between items-center mb-3">
                            <h3 class="text-lg font-semibold text-gray-800">All Categories</h3>
                            <a href="shop.php?category=<?php echo $current_category; ?><?php echo !empty($current_search) ? '&search=' . urlencode($current_search) : ''; ?>" 
                               class="text-sm text-green-600 hover:text-green-800">
                                <i class="fas fa-times mr-1"></i> Hide
                            </a>
                        </div>
                        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-2">
                            <?php foreach ($categories as $key => $category): 
                                if ($key !== 'all'): 
                                    $is_active = $key === $current_category; ?>
                                    <a href="shop.php?category=<?php echo $key; ?><?php echo !empty($current_search) ? '&search=' . urlencode($current_search) : ''; ?>" 
                                       class="flex items-center p-2 rounded-lg <?php echo $is_active ? 'bg-green-100 text-green-700' : 'bg-white text-gray-700 hover:bg-gray-50'; ?>">
                                        <i class="<?php echo $category['icon']; ?> mr-2 text-sm"></i>
                                        <span class="text-xs truncate"><?php echo $category['name']; ?></span>
                                    </a>
                                <?php endif;
                            endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </section>
                
                <!-- Products Grid -->
                <section class="mb-8">
                    <div id="productGrid" class="product-grid">
                        <?php if ($product_count > 0): ?>
                            <?php foreach ($filtered_products as $product): ?>
                                <?php
                                // Determine stock status
                                $stock = $product['stock'] ?? 10;
                                $stock_status = 'in-stock';
                                $stock_text = 'In Stock';
                                
                                if ($stock <= 0) {
                                    $stock_status = 'out-of-stock';
                                    $stock_text = 'Out of Stock';
                                } elseif ($stock <= 5) {
                                    $stock_status = 'low-stock';
                                    $stock_text = 'Low Stock';
                                }
                                ?>
                                <div class="product-card bg-white rounded-2xl p-3 md:p-4 shadow-sm border border-gray-100 relative" role="listitem">
                                    <div class="relative">
                                        <img src="<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                             class="w-full h-32 md:h-48 object-cover rounded-xl mb-2 md:mb-3 product-image">
                                        
                                        <!-- Product Badges -->
                                        <div class="absolute top-2 left-2 md:top-3 md:left-3 flex flex-col gap-1">
                                            <?php if (isset($product['featured']) && $product['featured']): ?>
                                                <div class="featured-badge">Featured</div>
                                            <?php endif; ?>
                                            <?php if (isset($product['original_price']) && $product['original_price'] > $product['price']): ?>
                                                <div class="discount-badge">
                                                    -<?php echo number_format((($product['original_price'] - $product['price']) / $product['original_price']) * 100, 0); ?>%
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <!-- Stock Status Badge -->
                                        <div class="stock-badge stock-<?php echo $stock_status; ?>">
                                            <?php echo $stock_text; ?></div>
                                        
                                        <!-- Out of Stock Overlay -->
                                        <?php if ($stock <= 0): ?>
                                            <div class="out-of-stock-overlay">
                                                <div class="text-center">
                                                    <i class="fas fa-times-circle text-2xl md:text-3xl text-gray-400 mb-1 md:mb-2"></i>
                                                    <p class="font-semibold text-gray-600 text-sm md:text-base">Out of Stock</p>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <button class="favorite-btn absolute top-2 right-2 md:top-3 md:right-3 w-7 h-7 md:w-8 md:h-8 bg-white rounded-full shadow-md flex items-center justify-center text-gray-400 hover:text-red-500 transition-colors">
                                            <i class="far fa-heart text-sm md:text-base"></i>
                                        </button>
                                    </div>
                                    
                                    <h3 class="font-semibold text-gray-800 mb-1 md:mb-2 text-sm leading-tight product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                                    
                                    <!-- Rating -->
                                    <?php if (isset($product['rating'])): ?>
                                        <div class="flex items-center gap-1 mb-2">
                                            <div class="flex text-amber-400">
                                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                                    <i class="fas fa-star <?php echo $i <= floor($product['rating']) ? 'text-amber-400' : 'text-gray-300'; ?> text-xs"></i>
                                                <?php endfor; ?>
                                            </div>
                                            <span class="text-xs text-gray-500 hidden md:inline">(<?php echo $product['rating']; ?>)</span>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <p class="text-gray-500 text-xs mb-2 md:mb-3 hidden md:block"><?php echo getProductDescription($product); ?></p>
                                    
                                    <!-- Price -->
                                    <div class="flex items-center justify-between mb-2 md:mb-3">
                                        <div class="flex items-center gap-1 md:gap-2">
                                            <span class="text-base md:text-lg font-bold text-gray-800 product-price">NAD <?php echo number_format($product['price'], 2); ?></span>
                                            <?php if (isset($product['original_price']) && $product['original_price'] > $product['price']): ?>
                                                <span class="text-xs md:text-sm text-gray-500 line-through hidden md:inline">NAD <?php echo number_format($product['original_price'], 2); ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <button class="add-to-cart w-8 h-8 md:w-10 md:h-10 <?php echo $stock <= 0 ? 'bg-gray-400 cursor-not-allowed' : 'bg-green-600 hover:bg-green-700'; ?> text-white rounded-full flex items-center justify-center transition-colors" 
                                                data-id="<?php echo $product['id']; ?>"
                                                data-stock="<?php echo $stock; ?>"
                                                <?php echo $stock <= 0 ? 'disabled' : ''; ?>
                                                aria-label="<?php echo $stock <= 0 ? 'Out of stock' : 'Add to cart'; ?>">
                                            <i class="fas fa-plus text-sm md:text-base"></i>
                                        </button>
                                    </div>
                                    
                                    <!-- Stock Information -->
                                    <?php if ($stock > 0 && $stock <= 10): ?>
                                        <div class="mt-2">
                                            <div class="flex items-center justify-between text-xs text-gray-500">
                                                <span>Only <?php echo $stock; ?> left</span>
                                                <div class="w-12 md:w-16 bg-gray-200 rounded-full h-1 md:h-1.5">
                                                    <div class="bg-<?php echo $stock <= 3 ? 'red' : ($stock <= 5 ? 'yellow' : 'green'); ?>-500 h-1 md:h-1.5 rounded-full" 
                                                         style="width: <?php echo min(100, ($stock / 10) * 100); ?>%"></div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div id="noResults" class="col-span-full text-center py-8 md:py-12">
                                <i class="fas fa-search text-3xl md:text-4xl text-gray-300 mb-3 md:mb-4"></i>
                                <h3 class="text-lg md:text-xl font-semibold text-gray-700 mb-2">No products found</h3>
                                <p class="text-gray-500 text-sm md:text-base mb-4">Try adjusting your search or filter criteria</p>
                                <a href="shop.php" class="inline-block bg-green-600 text-white px-4 py-2 md:px-6 md:py-2 rounded-lg hover:bg-green-700 transition-colors text-sm md:text-base">
                                    View All Products
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </section>
            </main>
            
            <!-- Mobile Bottom Navigation -->
            <div class="mobile-bottom-nav md:hidden">
                <a href="index.php" class="mobile-nav-item">
                    <i class="fas fa-home"></i>
                    <span>Home</span>
                </a>
                <a href="shop.php" class="mobile-nav-item active">
                    <i class="fas fa-store"></i>
                    <span>Shop</span>
                </a>
                <a href="favorites.php" class="mobile-nav-item">
                    <i class="fas fa-heart"></i>
                    <span>Favorites</span>
                </a>
                <a href="javascript:void(0)" class="mobile-nav-item relative" onclick="toggleCartSidebar()">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Cart</span>
                    <span class="mobile-cart-badge" id="mobileCartCount">0</span>
                </a>
            </div>
            
            <!-- Footer -->
            <footer class="bg-white border-t border-gray-200 py-4 px-6 hidden md:block">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <div class="text-gray-500 text-sm mb-4 md:mb-0">
                        &copy; 2024 TUMA Grocery Marketplace. All rights reserved.
                    </div>
                    <div class="flex items-center gap-4 md:gap-6">
                        <a href="about.php" class="text-gray-500 text-sm hover:text-green-600 transition-colors">About</a>
                        <a href="contact.php" class="text-gray-500 text-sm hover:text-green-600 transition-colors">Contact</a>
                        <a href="privacy.php" class="text-gray-500 text-sm hover:text-green-600 transition-colors">Privacy</a>
                        <a href="terms.php" class="text-gray-500 text-sm hover:text-green-600 transition-colors">Terms</a>
                    </div>
                </div>
            </footer>
        </div>

        <!-- Cart Sidebar -->
        <div class="hidden lg:block w-80 cart-sidebar" id="cartSidebar">
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                        <i class="fas fa-shopping-cart"></i>
                        Your Cart
                    </h3>
                    <button onclick="toggleCartSidebar()" class="text-gray-500 hover:text-gray-700 transition-colors">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            
            <div class="p-6">
                <!-- Cart Statistics -->
                <div class="mb-6">
                    <h4 class="font-semibold text-gray-800 mb-4">Cart Summary</h4>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Items:</span>
                            <span class="font-semibold" id="sidebarItemCount">0</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Subtotal:</span>
                            <span class="font-semibold">NAD <span id="sidebarSubtotal">0.00</span></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Delivery:</span>
                            <span class="font-semibold">NAD <span id="sidebarDelivery">15.00</span></span>
                        </div>
                        <div class="border-t border-gray-200 pt-2">
                            <div class="flex justify-between">
                                <span class="text-gray-800 font-semibold">Total:</span>
                                <span class="text-green-600 font-bold">NAD <span id="sidebarTotal">15.00</span></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Cart Items -->
                <div class="mb-6">
                    <h4 class="font-semibold text-gray-800 mb-4">Cart Items (<span id="sidebarCartCount">0</span>)</h4>
                    <div id="sidebarCartList" class="space-y-4 max-h-96 overflow-y-auto">
                        <div class="text-center text-gray-500 py-8" id="sidebarEmptyCartMessage">
                            <i class="fas fa-shopping-cart text-3xl text-gray-300 mb-3"></i>
                            <p>Your cart is empty</p>
                            <p class="text-sm text-gray-400 mt-1">Add some items to get started!</p>
                        </div>
                    </div>
                </div>

                <!-- Checkout Button -->
                <a href="checkout.php" class="w-full block">
                    <button class="w-full bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700 transition-colors flex items-center justify-center gap-2" id="checkoutBtn">
                        <i class="fas fa-lock"></i> Proceed to Checkout
                    </button>
                </a>

                <!-- Continue Shopping -->
                <button onclick="toggleCartSidebar()" class="w-full bg-gray-100 text-gray-700 py-3 rounded-lg font-semibold hover:bg-gray-200 transition-colors flex items-center justify-center gap-2 mt-3">
                    <i class="fas fa-arrow-left"></i> Continue Shopping
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu Overlay -->
    <div id="mobileMenuOverlay" class="mobile-menu-overlay" aria-hidden="true"></div>

    <!-- Mobile Menu Drawer -->
    <div id="mobileMenuDrawer" class="mobile-menu-drawer" role="dialog" aria-modal="true" aria-labelledby="mobileMenuTitle">
        <div class="p-4 border-b border-gray-200">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-green-600 rounded-full flex items-center justify-center text-white font-bold text-lg">TM</div>
                    <div>
                        <span class="text-xl font-bold text-gray-800">TUMA</span>
                        <p class="text-xs text-gray-500">Grocery Marketplace</p>
                    </div>
                </div>
                <button id="closeMobileMenu" class="p-2 rounded-lg hover:bg-gray-100">
                    <i class="fas fa-times text-lg"></i>
                </button>
            </div>
            
            <!-- User Info -->
            <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg">
                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                    <span class="text-green-600 font-semibold">
                        <i class="fas fa-user"></i>
                    </span>
                </div>
                <div>
                    <p class="font-medium text-gray-800">Guest User</p>
                    <p class="text-sm text-gray-500">Sign in for better experience</p>
                </div>
            </div>
        </div>
        
        <!-- Mobile Menu Items -->
        <nav class="py-4">
            <a href="index.php" class="mobile-menu-item">
                <i class="fas fa-home"></i>
                Home
            </a>
            <a href="shop.php" class="mobile-menu-item active">
                <i class="fas fa-store"></i>
                Shop
            </a>
            <a href="favorites.php" class="mobile-menu-item">
                <i class="fas fa-heart"></i>
                Favourites
            </a>
            <a href="orders.php" class="mobile-menu-item">
                <i class="fas fa-shopping-bag"></i>
                My Orders
            </a>
            <a href="about.php" class="mobile-menu-item">
                <i class="fas fa-info-circle"></i>
                About TUMA
            </a>
            <a href="contact.php" class="mobile-menu-item">
                <i class="fas fa-headset"></i>
                Contact Support
            </a>
            <a href="login.php" class="mobile-menu-item">
                <i class="fas fa-user-circle"></i>
                Sign In / Register
            </a>
        </nav>
    </div>

    <script>
        // Product data passed from PHP
        const products = <?php echo json_encode($products); ?>;
        
        // Cart state - load from localStorage or initialize empty
        let cart = JSON.parse(localStorage.getItem('tumaCart')) || [];
        
        // DOM elements
        const mobileMenuButton = document.getElementById("mobileMenuButton");
        const cartSidebar = document.getElementById("cartSidebar");
        
        // Show toast notification
        function showToast(message, type = 'success') {
            const toast = document.getElementById('toast');
            const icons = {
                success: 'fas fa-check-circle',
                error: 'fas fa-exclamation-circle',
                warning: 'fas fa-exclamation-triangle',
                info: 'fas fa-info-circle'
            };
            
            const colors = {
                success: '#16a34a',
                error: '#ef4444',
                warning: '#f59e0b',
                info: '#3b82f6'
            };
            
            toast.innerHTML = `<i class="${icons[type]}"></i> <span>${message}</span>`;
            toast.style.backgroundColor = colors[type];
            toast.className = 'toast show';
            
            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }
        
        // Cart functionality
        function addToCart(productId) {
            const product = products.find(p => p.id === productId);
            
            if (!product) {
                showToast('Product not found', 'error');
                return;
            }
            
            // Check stock availability
            const stock = product.stock || 10;
            if (stock <= 0) {
                showToast('This product is out of stock', 'error');
                return;
            }
            
            const existingItem = cart.find(item => item.id === productId);
            
            if (existingItem) {
                // Check if adding more than available stock
                if (existingItem.quantity >= stock) {
                    showToast(`Only ${stock} items available`, 'warning');
                    return;
                }
                existingItem.quantity += 1;
            } else {
                cart.push({
                    id: product.id,
                    name: product.name,
                    price: product.price,
                    image: product.image,
                    quantity: 1,
                    stock: stock
                });
            }
            
            updateCartUI();
            saveCartToStorage();
            
            // Show confirmation feedback
            const button = document.querySelector(`.add-to-cart[data-id="${productId}"]`);
            if (button) {
                const originalBg = button.style.backgroundColor;
                button.style.backgroundColor = '#15803d';
                
                // Add animation
                button.classList.add('animate-pulse');
                
                setTimeout(() => {
                    button.style.backgroundColor = originalBg;
                    button.classList.remove('animate-pulse');
                }, 500);
            }
            
            // Show toast notification
            showToast(`${product.name} added to cart`);
        }
        
        function updateCartUI() {
            const totalItems = cart.reduce((total, item) => total + item.quantity, 0);
            const subtotal = cart.reduce((total, item) => total + (item.price * item.quantity), 0);
            const deliveryFee = 15.00;
            const total = subtotal + deliveryFee;
            
            // Update all cart counts
            document.getElementById('navbarCartCount').textContent = totalItems;
            document.getElementById('floatingCartCount').textContent = totalItems;
            document.getElementById('mobileCartCount').textContent = totalItems;
            document.getElementById('sidebarCartCount').textContent = totalItems;
            
            // Update cart statistics
            document.getElementById('sidebarItemCount').textContent = totalItems;
            document.getElementById('sidebarSubtotal').textContent = subtotal.toFixed(2);
            document.getElementById('sidebarTotal').textContent = total.toFixed(2);
            
            // Update cart list
            updateCartList();
            
            // Update checkout button state
            const checkoutBtn = document.getElementById('checkoutBtn');
            if (cart.length === 0) {
                checkoutBtn.disabled = true;
                checkoutBtn.classList.add('opacity-50', 'cursor-not-allowed');
            } else {
                checkoutBtn.disabled = false;
                checkoutBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            }
        }
        
        function updateCartList() {
            const cartList = document.getElementById('sidebarCartList');
            const emptyMessage = document.getElementById('sidebarEmptyCartMessage');
            
            cartList.innerHTML = '';
            
            if (cart.length === 0) {
                emptyMessage.classList.remove('hidden');
                cartList.appendChild(emptyMessage);
                return;
            }
            
            emptyMessage.classList.add('hidden');
            
            cart.forEach(item => {
                const cartItem = document.createElement('div');
                cartItem.className = 'cart-item';
                cartItem.innerHTML = `
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <img src="${item.image}" alt="${item.name}" class="w-12 h-12 object-cover rounded-lg">
                            <div class="flex-1 min-w-0">
                                <p class="font-medium text-sm text-gray-800 truncate">${item.name}</p>
                                <p class="text-green-600 font-semibold text-sm">NAD ${item.price.toFixed(2)}</p>
                                <p class="text-xs text-gray-500">Stock: ${item.stock}</p>
                            </div>
                        </div>
                        <div class="quantity-controls">
                            <button class="quantity-btn decrease-quantity" data-id="${item.id}" aria-label="Decrease quantity">
                                <i class="fas fa-minus text-xs"></i>
                            </button>
                            <span class="mx-2 min-w-[20px] text-center font-medium" aria-live="polite">${item.quantity}</span>
                            <button class="quantity-btn increase-quantity" data-id="${item.id}" aria-label="Increase quantity">
                                <i class="fas fa-plus text-xs"></i>
                            </button>
                        </div>
                    </div>
                `;
                
                cartList.appendChild(cartItem);
            });
            
            // Add event listeners to quantity buttons
            cartList.querySelectorAll('.increase-quantity').forEach(button => {
                button.addEventListener('click', function() {
                    const id = parseInt(this.dataset.id);
                    const item = cart.find(item => item.id === id);
                    if (item) {
                        // Check stock before increasing
                        if (item.quantity >= item.stock) {
                            showToast(`Only ${item.stock} items available`, 'warning');
                            return;
                        }
                        item.quantity += 1;
                        updateCartUI();
                        saveCartToStorage();
                        showToast(`Increased ${item.name} quantity to ${item.quantity}`);
                    }
                });
            });
            
            cartList.querySelectorAll('.decrease-quantity').forEach(button => {
                button.addEventListener('click', function() {
                    const id = parseInt(this.dataset.id);
                    const itemIndex = cart.findIndex(item => item.id === id);
                    
                    if (itemIndex !== -1) {
                        if (cart[itemIndex].quantity > 1) {
                            cart[itemIndex].quantity -= 1;
                            updateCartUI();
                            saveCartToStorage();
                            showToast(`Decreased ${cart[itemIndex].name} quantity to ${cart[itemIndex].quantity}`);
                        } else {
                            const removedItem = cart[itemIndex];
                            cart.splice(itemIndex, 1);
                            updateCartUI();
                            saveCartToStorage();
                            showToast(`${removedItem.name} removed from cart`);
                        }
                    }
                });
            });
        }
        
        function saveCartToStorage() {
            localStorage.setItem('tumaCart', JSON.stringify(cart));
        }
        
        function toggleCartSidebar() {
            if (window.innerWidth < 1024) {
                // Show mobile cart modal or redirect to cart page
                if (cart.length === 0) {
                    showToast('Your cart is empty', 'warning');
                    return;
                }
                // Redirect to checkout page on mobile when cart has items
                window.location.href = 'checkout.php';
            } else {
                cartSidebar.classList.toggle('hidden');
            }
        }

        // Mobile Menu Functionality
        function toggleMobileMenu() {
            const mobileMenuDrawer = document.getElementById("mobileMenuDrawer");
            const mobileMenuOverlay = document.getElementById("mobileMenuOverlay");
            const isOpen = mobileMenuDrawer.classList.contains("show");
            
            if (isOpen) {
                mobileMenuDrawer.classList.remove("show");
                mobileMenuOverlay.classList.remove("show");
                document.body.style.overflow = 'auto';
            } else {
                mobileMenuDrawer.classList.add("show");
                mobileMenuOverlay.classList.add("show");
                document.body.style.overflow = 'hidden';
            }
        }

        // Initialize the page
        document.addEventListener('DOMContentLoaded', function() {
            // Load cart from localStorage and update UI
            updateCartUI();
            
            // Event listeners
            mobileMenuButton.addEventListener("click", toggleMobileMenu);
            
            // Close mobile menu buttons
            document.getElementById('closeMobileMenu').addEventListener('click', toggleMobileMenu);
            document.getElementById('mobileMenuOverlay').addEventListener('click', toggleMobileMenu);
            
            // Add event listeners to Add to Cart buttons
            document.querySelectorAll('.add-to-cart').forEach(button => {
                button.addEventListener('click', function() {
                    const productId = parseInt(this.dataset.id);
                    addToCart(productId);
                });
            });
            
            // Add event listeners to Favorite buttons
            document.querySelectorAll('.favorite-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const icon = this.querySelector('i');
                    if (icon.classList.contains('far')) {
                        icon.classList.remove('far');
                        icon.classList.add('fas', 'text-red-500');
                        // Save to favorites in localStorage
                        const productId = parseInt(this.closest('.product-card').querySelector('.add-to-cart').dataset.id);
                        const favorites = JSON.parse(localStorage.getItem('tumaFavorites')) || [];
                        if (!favorites.includes(productId)) {
                            favorites.push(productId);
                            localStorage.setItem('tumaFavorites', JSON.stringify(favorites));
                        }
                        showToast('Added to favorites');
                    } else {
                        icon.classList.remove('fas', 'text-red-500');
                        icon.classList.add('far');
                        // Remove from favorites in localStorage
                        const productId = parseInt(this.closest('.product-card').querySelector('.add-to-cart').dataset.id);
                        const favorites = JSON.parse(localStorage.getItem('tumaFavorites')) || [];
                        const index = favorites.indexOf(productId);
                        if (index > -1) {
                            favorites.splice(index, 1);
                            localStorage.setItem('tumaFavorites', JSON.stringify(favorites));
                        }
                        showToast('Removed from favorites');
                    }
                });
            });
            
            // Checkout button functionality
            document.getElementById('checkoutBtn').addEventListener('click', function(e) {
                if (cart.length === 0) {
                    e.preventDefault();
                    showToast('Your cart is empty', 'warning');
                    return;
                }
                
                // Check if any items are out of stock
                const outOfStockItems = cart.filter(item => {
                    const product = products.find(p => p.id === item.id);
                    return product && (product.stock || 10) < item.quantity;
                });
                
                if (outOfStockItems.length > 0) {
                    e.preventDefault();
                    showToast('Some items are no longer available', 'error');
                    return;
                }
                
                // Save cart to localStorage for checkout page
                localStorage.setItem('tumaCheckoutCart', JSON.stringify(cart));
                showToast('Proceeding to checkout...', 'info');
            });

            // Update favorite buttons based on localStorage
            updateFavoriteButtons();
            
            // Add touch support for mobile
            if ('ontouchstart' in window) {
                // Add touch feedback for product cards
                document.querySelectorAll('.product-card').forEach(card => {
                    card.style.cursor = 'pointer';
                    card.addEventListener('touchstart', function() {
                        this.style.opacity = '0.9';
                    });
                    card.addEventListener('touchend', function() {
                        this.style.opacity = '1';
                    });
                });
            }
            
            // Adjust product grid on resize
            window.addEventListener('resize', adjustProductGrid);
            adjustProductGrid();
            
            // Handle cart sidebar closing on escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && !cartSidebar.classList.contains('hidden')) {
                    cartSidebar.classList.add('hidden');
                }
            });
        });

        function adjustProductGrid() {
            const productGrid = document.getElementById('productGrid');
            if (window.innerWidth < 640) {
                // Ensure 2 columns on mobile
                productGrid.style.gridTemplateColumns = 'repeat(2, 1fr)';
            } else if (window.innerWidth < 768) {
                productGrid.style.gridTemplateColumns = 'repeat(2, 1fr)';
            } else if (window.innerWidth < 1024) {
                productGrid.style.gridTemplateColumns = 'repeat(3, 1fr)';
            } else {
                productGrid.style.gridTemplateColumns = 'repeat(auto-fill, minmax(250px, 1fr))';
            }
        }

        // Update favorite buttons based on saved favorites
        function updateFavoriteButtons() {
            const favorites = JSON.parse(localStorage.getItem('tumaFavorites')) || [];
            document.querySelectorAll('.favorite-btn').forEach(button => {
                const productId = parseInt(button.closest('.product-card').querySelector('.add-to-cart').dataset.id);
                const icon = button.querySelector('i');
                if (favorites.includes(productId)) {
                    icon.classList.remove('far');
                    icon.classList.add('fas', 'text-red-500');
                }
            });
        }
        
        // Handle search on mobile
        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            searchInput.addEventListener('focus', function() {
                if (window.innerWidth < 768) {
                    this.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            });
            
            // Auto-submit on category change
            const categoryTabs = document.querySelectorAll('.category-tab');
            categoryTabs.forEach(tab => {
                tab.addEventListener('click', function(e) {
                    if (searchInput.value.trim()) {
                        // Update the href with search parameter
                        const currentHref = this.getAttribute('href');
                        if (!currentHref.includes('search=')) {
                            this.setAttribute('href', currentHref + '&search=' + encodeURIComponent(searchInput.value.trim()));
                        }
                    }
                });
            });
        }
    </script>
</body>
</html>

<?php
// Helper function to generate product descriptions
function getProductDescription($product) {
    // Use custom description if available, otherwise use category-based description
    if (isset($product['description']) && !empty(trim($product['description']))) {
        return htmlspecialchars($product['description']);
    }
    
    $descriptions = array(
        "bakery" => "Freshly baked daily • Perfect for meals",
        "breakfast-cereals" => "Energy-packed start • Healthy options",
        "beverages" => "Refreshing drinks • Various flavors",
        "snacks" => "Quick bites • Perfect cravings",
        "personal-care" => "Daily hygiene • Essential care",
        "condiments" => "Flavor enhancers • Cooking essentials",
        "produce" => "Farm fresh • Local sources",
        "dairy" => "Fresh dairy • Kitchen essentials"
    );
    
    return $descriptions[$product['category']] ?? "Quality product • Reliable brand";
}