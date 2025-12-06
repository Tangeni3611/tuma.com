<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Cart - TUMA Grocery Delivery</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
    
    <style>
        :root {
            --bs-primary: #16a34a;
            --bs-primary-dark: #15803d;
        }
        
        .btn-primary {
            background-color: #16a34a;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 0.375rem;
            font-weight: 600;
            transition: background-color 0.2s;
            border: none;
            cursor: pointer;
        }
        
        .btn-primary:hover {
            background-color: #15803d;
        }
        
        .btn-outline {
            background-color: transparent;
            color: #16a34a;
            padding: 0.75rem 1.5rem;
            border-radius: 0.375rem;
            font-weight: 600;
            border: 2px solid #16a34a;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .btn-outline:hover {
            background-color: #16a34a;
            color: white;
        }
        
        .quantity-btn {
            width: 32px;
            height: 32px;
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
        
        .cart-item {
            transition: background-color 0.2s;
        }
        
        .cart-item:hover {
            background-color: #f9fafb;
        }
        
        .empty-cart {
            text-align: center;
            padding: 4rem 2rem;
        }
        
        .empty-cart i {
            font-size: 4rem;
            color: #d1d5db;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-md">
        <div class="container mx-auto flex justify-between items-center py-4 px-6">
            <a href="index.php" class="flex items-center space-x-2">
                <div class="w-10 h-10 bg-green-600 rounded-full flex items-center justify-center text-white font-bold">TM</div>
                <span style="color: #16a34a; font-weight: 700;">TUMA Grocery Delivery</span>
            </a>

            <div class="hidden md:flex space-x-6">
                <a href="index.php" class="text-gray-700 hover:text-green-600">Home</a>
                <a href="shop.php" class="text-gray-700 hover:text-green-600">Shop</a>
                <a href="cart.php" class="text-green-600 font-semibold">Cart</a>
                <a href="about.php" class="text-gray-700 hover:text-green-600">About</a>
            </div>

            <button id="mobileMenuButton" class="md:hidden text-gray-700">
                <i class="fas fa-bars fa-lg"></i>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden md:hidden bg-white border-t border-gray-200">
            <a href="index.php" class="block px-6 py-3 text-gray-700 hover:text-green-600">Home</a>
            <a href="shop.php" class="block px-6 py-3 text-gray-700 hover:text-green-600">Shop</a>
            <a href="cart.php" class="block px-6 py-3 text-green-600 font-semibold">Cart</a>
            <a href="about.php" class="block px-6 py-3 text-gray-700 hover:text-green-600">About</a>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-6xl mx-auto">
            <!-- Page Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Your Shopping Cart</h1>
                <p class="text-gray-600">Review your items and proceed to checkout</p>
            </div>

            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Cart Items -->
                <div class="lg:w-2/3">
                    <div class="bg-white rounded-lg shadow-md overflow-hidden">
                        <div class="bg-green-600 text-white px-6 py-4">
                            <h2 class="text-xl font-semibold flex items-center gap-2">
                                <i class="fas fa-shopping-cart"></i>
                                Cart Items (<span id="cartCount">0</span>)
                            </h2>
                        </div>
                        
                        <div id="cartItemsContainer">
                            <!-- Cart items will be loaded here -->
                            <div class="empty-cart" id="emptyCart">
                                <i class="fas fa-shopping-cart"></i>
                                <h3 class="text-xl font-semibold text-gray-700 mb-2">Your cart is empty</h3>
                                <p class="text-gray-500 mb-4">Add some delicious groceries to get started!</p>
                                <a href="shop.php" class="btn-primary inline-flex items-center gap-2">
                                    <i class="fas fa-store"></i>
                                    Start Shopping
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="lg:w-1/3">
                    <div class="bg-white rounded-lg shadow-md sticky top-8">
                        <div class="bg-green-600 text-white px-6 py-4 rounded-t-lg">
                            <h3 class="text-xl font-semibold">Order Summary</h3>
                        </div>
                        
                        <div class="p-6">
                            <div class="space-y-3 mb-6">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Subtotal</span>
                                    <span class="font-semibold">NAD <span id="subtotal">0.00</span></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Delivery Fee</span>
                                    <span class="font-semibold">NAD <span id="deliveryFee">15.00</span></span>
                                </div>
                                <div class="flex justify-between text-sm text-gray-500">
                                    <span>Estimated Tax</span>
                                    <span>NAD <span id="tax">0.00</span></span>
                                </div>
                                <hr class="my-3">
                                <div class="flex justify-between text-lg font-bold">
                                    <span>Total</span>
                                    <span>NAD <span id="total">15.00</span></span>
                                </div>
                            </div>

                            <div class="space-y-3">
                                <button id="checkoutBtn" class="btn-primary w-full py-3 flex items-center justify-center gap-2" disabled>
                                    <i class="fas fa-lock"></i>
                                    Proceed to Checkout
                                </button>
                                <a href="shop.php" class="btn-outline w-full py-3 flex items-center justify-center gap-2">
                                    <i class="fas fa-arrow-left"></i>
                                    Continue Shopping
                                </a>
                            </div>

                            <!-- Security Badges -->
                            <div class="mt-6 pt-6 border-t border-gray-200">
                                <div class="flex justify-center space-x-4 text-gray-500">
                                    <div class="text-center">
                                        <i class="fas fa-shield-alt text-xl mb-1"></i>
                                        <p class="text-xs">Secure Checkout</p>
                                    </div>
                                    <div class="text-center">
                                        <i class="fas fa-truck text-xl mb-1"></i>
                                        <p class="text-xs">Fast Delivery</p>
                                    </div>
                                    <div class="text-center">
                                        <i class="fas fa-undo-alt text-xl mb-1"></i>
                                        <p class="text-xs">Easy Returns</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
<!-- AI-Powered Recommendations Section -->
<div class="mt-12" id="recommendationsSection">
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-2xl font-bold text-gray-900">
            <i class="fas fa-robot text-green-600 mr-2"></i>
            Recommended For You
        </h3>
        <div class="flex space-x-2 text-sm">
            <button id="refreshRecommendations" class="text-green-600 hover:text-green-700">
                <i class="fas fa-sync-alt mr-1"></i> Refresh
            </button>
        </div>
    </div>
    
    <div id="recommendationsLoading" class="text-center py-8">
        <div class="loading-spinner"></div>
        <p class="text-gray-600 mt-2">Analyzing your cart for personalized recommendations...</p>
    </div>
    
    <div id="recommendationsContainer" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6 hidden">
        <!-- Recommendations will be loaded here -->
    </div>
    
    <div id="noRecommendations" class="text-center py-8 hidden">
        <i class="fas fa-search text-4xl text-gray-300 mb-3"></i>
        <p class="text-gray-600">Add items to your cart to get personalized recommendations</p>
    </div>
</div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-16">
        <div class="container mx-auto px-4 py-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h4 class="text-lg font-semibold mb-4">TUMA Grocery</h4>
                    <p class="text-gray-400">Fresh groceries delivered to your doorstep in Windhoek and surrounding areas.</p>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="index.php" class="hover:text-white">Home</a></li>
                        <li><a href="shop.php" class="hover:text-white">Shop</a></li>
                        <li><a href="about.php" class="hover:text-white">About Us</a></li>
                        <li><a href="contact.php" class="hover:text-white">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Customer Service</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white">Delivery Information</a></li>
                        <li><a href="#" class="hover:text-white">Returns & Refunds</a></li>
                        <li><a href="#" class="hover:text-white">Privacy Policy</a></li>
                        <li><a href="#" class="hover:text-white">Terms & Conditions</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Contact Info</h4>
                    <div class="space-y-2 text-gray-400">
                        <p><i class="fas fa-phone mr-2"></i> +264 61 123 4567</p>
                        <p><i class="fas fa-envelope mr-2"></i> info@tuma.com.na</p>
                        <p><i class="fas fa-map-marker-alt mr-2"></i> Windhoek, Namibia</p>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2024 TUMA Grocery Delivery. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
    // Enhanced Product Database with Categories and Relationships
    const products = [
        // Bakery
        { id: 1, name: "Albany Superior White Sliced Bread 700g", price: 25.99, category: "bakery", tags: ["bread", "bakery", "breakfast", "sandwich"], image: "img/Albany Superior White Sliced Bread 700g.jpeg" },
        
        // Breakfast & Cereals
        { id: 2, name: "Bokomo Weet-Bix Family Pack 900g", price: 65.50, category: "breakfast-cereals", tags: ["cereal", "breakfast", "healthy", "fiber"], image: "img/Bokomo Weet-Bix Family Pack 900g.jpeg" },
        { id: 3, name: "Tastic Rice 2kg", price: 45.99, category: "breakfast-cereals", tags: ["rice", "grains", "staple", "cooking"], image: "img/Tastic Rice 2kg.jpeg" },
        { id: 4, name: "Nestle Cremora Creamer 750g", price: 52.75, category: "breakfast-cereals", tags: ["creamer", "coffee", "breakfast", "dairy-free"], image: "img/Nestle Cremora Creamer 750g.jpeg" },
        { id: 5, name: "Jacobs Kronung Instant Coffee 200g", price: 89.99, category: "breakfast-cereals", tags: ["coffee", "beverage", "breakfast", "instant"], image: "img/Jacobs Kronung Instant Coffee 200g.jpeg" },
        { id: 6, name: "Yum Yum Peanut Butter Smooth 400g", price: 38.50, category: "breakfast-cereals", tags: ["peanut-butter", "spread", "breakfast", "protein"], image: "img/Yum Yum Peanut Butter Smooth 400g.jpeg" },
        
        // Beverages
        { id: 7, name: "Brookes Oros 2L", price: 32.99, category: "beverages", tags: ["juice", "beverage", "orange", "refreshment"], image: "img/Brookes Oros 2L.jpeg" },
        { id: 8, name: "Coca-Cola 1.5L", price: 24.50, category: "beverages", tags: ["soda", "soft-drink", "beverage", "refreshment"], image: "img/coke 1.5.jpeg" },
        { id: 9, name: "Liqui-Fruit Cranberry Cooler Juice 1L", price: 29.99, category: "beverages", tags: ["juice", "cranberry", "beverage", "healthy"], image: "img/Liqui-Fruit Cranberry Cooler Juice 1L.jpeg" },
        { id: 10, name: "Schweppes Tonic Water 1L", price: 19.99, category: "beverages", tags: ["tonic", "mixer", "beverage", "refreshment"], image: "img/Schweppes Tonic Water 1L.jpeg" },
        
        // Snacks
        { id: 11, name: "Simba Potato Chips 120g", price: 18.99, category: "snacks", tags: ["chips", "snack", "potato", "crispy"], image: "img/simba  potato chips120g.jpeg" },
        { id: 12, name: "Simba Potato Chips Salt & Vinegar 120g", price: 18.99, category: "snacks", tags: ["chips", "snack", "salt-vinegar", "crispy"], image: "img/Simba Potato Chips Salt & Vinegar 120g.jpeg" },
        { id: 13, name: "Maggi 2 Minute Noodles Durban Curry Multipack 5 x 68g", price: 32.50, category: "snacks", tags: ["noodles", "instant", "snack", "curry"], image: "img/Maggi 2 Minute Noodles Durban Curry Multipack 5 x 68g.jpeg" },
        
        // Personal Care
        { id: 14, name: "Colgate Double Action Medium Toothbrush 2 Pack", price: 35.75, category: "personal-care", tags: ["toothbrush", "dental", "hygiene", "oral-care"], image: "img/Colgate Double Action Medium Toothbrush 2 Pack.jpeg" },
        { id: 15, name: "Colgate Triple Action Multibenefit Toothpaste 2 x 100ml", price: 42.99, category: "personal-care", tags: ["toothpaste", "dental", "hygiene", "oral-care"], image: "img/Colgate Triple Action Multibenefit Toothpaste 2 x 100ml.jpeg" },
        { id: 16, name: "Dove Original White Beauty Soap 4 x 90g", price: 55.50, category: "personal-care", tags: ["soap", "bath", "hygiene", "personal-care"], image: "img/Dove Original White Beauty Soap 4 x 90g.jpeg" },
        { id: 17, name: "Lifebuoy Total 10 Hygiene Bar Soap 175g", price: 22.99, category: "personal-care", tags: ["soap", "antibacterial", "hygiene", "bath"], image: "img/Lifebuoy Total 10 Hygiene Bar Soap 175g.jpeg" },
        { id: 18, name: "Protex Fresh Antigerm Bar Soap 175g", price: 24.50, category: "personal-care", tags: ["soap", "antibacterial", "fresh", "bath"], image: "img/Protex Fresh Antigerm Bar Soap 175g.jpeg" },
        { id: 19, name: "Durex Featherlite Condoms 12 Pack", price: 89.99, category: "personal-care", tags: ["condoms", "protection", "health", "intimate"], image: "img/Durex Featherlite Condoms 12 Pack.jpeg" },
        { id: 20, name: "Durex Invisible Regular Fit Condoms 12 Pack", price: 95.50, category: "personal-care", tags: ["condoms", "protection", "health", "intimate"], image: "img/Durex Invisible Regular Fit Condoms 12 Pack.jpeg" },
        { id: 21, name: "Essential Scented Duo Pads 16 Pack", price: 32.75, category: "personal-care", tags: ["pads", "feminine-hygiene", "health", "care"], image: "img/Essential Scented Duo Pads 16 Pack.jpeg" },
        { id: 22, name: "Stayfree Normal Aloe Pantyliners 20 Pack", price: 28.99, category: "personal-care", tags: ["pantyliners", "feminine-hygiene", "aloe", "care"], image: "img/Stayfree Normal Aloe Pantyliners 20 Pack.jpeg" },
        
        // Condiments & Sauces
        { id: 23, name: "Knorr Brown Onion Thickening Soup 50g", price: 15.99, category: "condiments", tags: ["soup", "cooking", "seasoning", "sauce"], image: "img/Knorr Brown Onion Thickening Soup 50g.jpeg" },
        { id: 24, name: "Koo Baked Beans In Tomato Sauce 400g", price: 18.50, category: "condiments", tags: ["beans", "canned", "protein", "side-dish"], image: "img/Koo Baked Beans In Tomato Sauce 400g.jpeg" },
        { id: 25, name: "Wellington's Tomato Sauce 700ml", price: 28.75, category: "condiments", tags: ["sauce", "ketchup", "condiment", "tomato"], image: "img/Wellington's tomato Sauce 700ml.jpeg" },
        { id: 26, name: "Sunfoil Sunflower Oil 500ml", price: 32.99, category: "condiments", tags: ["oil", "cooking", "sunflower", "kitchen"], image: "img/Sunfoil Sunflower Oil 500ml.jpeg" },
        { id: 27, name: "Sunfoil Sunflower Oil 750ml", price: 45.50, category: "condiments", tags: ["oil", "cooking", "sunflower", "kitchen"], image: "img/Sunfoil Sunflower Oil 750ml.jpeg" },
        
        // Meat
        { id: 28, name: "PnP Bulk Bomb Squad Beef & Pork Oukraal Wors", price: 98.99, category: "meat", tags: ["sausage", "meat", "braai", "protein"], image: "img/PnP Bulk Bomb Squad Beef & Pork Oukraal Wors.jpeg" },
        { id: 29, name: "PnP Lamb Rib Chops", price: 125.50, category: "meat", tags: ["lamb", "meat", "chops", "protein"], image: "img/PnP Lamb Rib Chops.jpeg" },
        { id: 30, name: "PnP Pork Braai Chops", price: 89.99, category: "meat", tags: ["pork", "meat", "chops", "braai"], image: "img/PnP Pork Braai Chops.jpeg" },
        { id: 31, name: "PnP Pork Rasher Bone-in", price: 75.75, category: "meat", tags: ["pork", "meat", "rasher", "protein"], image: "img/PnP Pork Rasher Bone-in.jpeg" },
        { id: 32, name: "Lucky Star Pilchards in Tomato Sauce 155g", price: 16.99, category: "meat", tags: ["fish", "canned", "protein", "seafood"], image: "img/Lucky Star Pilchards in Tomato Sauce 155g.jpeg" },
        
        // Produce
        { id: 33, name: "PnP Cabbage Head", price: 19.99, category: "produce", tags: ["vegetable", "cabbage", "fresh", "cooking"], image: "img/PnP Cabbage Head.jpeg" },
        { id: 34, name: "PnP Carrot Carry Bag", price: 22.50, category: "produce", tags: ["vegetable", "carrot", "fresh", "healthy"], image: "img/PnP Carrot Carry Bag.jpeg" },
        { id: 35, name: "PnP Green Peppers 800g", price: 35.99, category: "produce", tags: ["vegetable", "peppers", "fresh", "cooking"], image: "img/PnP Green Peppers 800g.jpeg" },
        { id: 36, name: "PnP Oranges Bag 2.5kg", price: 68.75, category: "produce", tags: ["fruit", "oranges", "fresh", "vitamin-c"], image: "img/PnP Oranges Bag 2.5kg.jpeg" },
        { id: 37, name: "PnP Weather Blemished Onions 7kg", price: 45.99, category: "produce", tags: ["vegetable", "onions", "fresh", "cooking"], image: "img/PnP Weather Blemished Onions 7kg.jpeg" },
        
        // Dairy & Eggs
        { id: 38, name: "PnP Large Eggs 30 Pack", price: 72.50, category: "dairy", tags: ["eggs", "dairy", "protein", "breakfast"], image: "img/PnP Large Eggs 30 Pack.jpeg" },
        
        // Household
        { id: 39, name: "Silo Product", price: 42.99, category: "household", tags: ["cleaning", "household", "utility"], image: "img/silo-product-image-v2-01Mar2024-180516-5449000098580-Straight_on-208481-3837_515Wx515H.jpeg" },
        
        // Alcohol
        { id: 40, name: "Gordon's Gin 750ml", price: 189.99, category: "alcohol", tags: ["gin", "alcohol", "spirits", "drinks"], image: "img/Gordon's Gin 750ml.jpeg" }
    ];

    // Product Relationships and Complementary Items
    const productRelationships = {
        // Complementary pairs
        "coffee": ["creamer", "sugar", "biscuits", "bread"],
        "bread": ["peanut-butter", "jam", "cheese", "butter", "eggs"],
        "noodles": ["vegetables", "sauce", "meat", "eggs"],
        "rice": ["curry", "vegetables", "meat", "sauce", "beans"],
        "chips": ["soda", "dip", "salsa", "juice"],
        "juice": ["cereal", "bread", "eggs", "fruit"],
        "toothbrush": ["toothpaste", "mouthwash", "dental-floss"],
        "creamer": ["coffee", "tea", "biscuits"],
        "peanut-butter": ["bread", "jam", "bananas", "honey"],
        "eggs": ["bread", "bacon", "cheese", "milk"],
        "meat": ["vegetables", "rice", "sauce", "spices"],
        "fish": ["lemon", "vegetables", "rice", "sauce"],
        "vegetable": ["meat", "sauce", "rice", "oil"],
        "fruit": ["yogurt", "cereal", "juice"],
        "soap": ["shampoo", "conditioner", "body-lotion"],
        "pads": ["pantyliners", "feminine-care", "hygiene"]
    };

    // Cart state
    let cart = [];

    // DOM elements
    const cartItemsContainer = document.getElementById('cartItemsContainer');
    const emptyCart = document.getElementById('emptyCart');
    const cartCount = document.getElementById('cartCount');
    const subtotalElement = document.getElementById('subtotal');
    const totalElement = document.getElementById('total');
    const taxElement = document.getElementById('tax');
    const checkoutBtn = document.getElementById('checkoutBtn');
    const recommendationsContainer = document.getElementById('recommendationsContainer');
    const recommendationsLoading = document.getElementById('recommendationsLoading');
    const noRecommendations = document.getElementById('noRecommendations');
    const refreshRecommendations = document.getElementById('refreshRecommendations');
    const mobileMenuButton = document.getElementById('mobileMenuButton');
    const mobileMenu = document.getElementById('mobileMenu');

    // AI Recommendation Engine
    class RecommendationEngine {
        constructor(products, relationships) {
            this.products = products;
            this.relationships = relationships;
            this.userPreferences = this.loadUserPreferences();
        }

        loadUserPreferences() {
            return JSON.parse(localStorage.getItem('tumaUserPreferences')) || {
                preferredCategories: [],
                priceRange: { min: 0, max: 200 },
                frequentlyBought: []
            };
        }

        saveUserPreferences() {
            localStorage.setItem('tumaUserPreferences', JSON.stringify(this.userPreferences));
        }

        // Analyze cart and generate recommendations
        generateRecommendations(cartItems, limit = 8) {
            if (cartItems.length === 0) {
                return this.getPopularProducts(limit);
            }

            const recommendations = new Set();
            
            // Strategy 1: Complementary items based on relationships
            cartItems.forEach(item => {
                const product = this.products.find(p => p.id === item.id);
                if (product) {
                    product.tags.forEach(tag => {
                        const complementaryTags = this.relationships[tag] || [];
                        complementaryTags.forEach(compTag => {
                            const compProducts = this.getProductsByTag(compTag);
                            compProducts.forEach(compProduct => {
                                if (!cartItems.some(cartItem => cartItem.id === compProduct.id)) {
                                    recommendations.add(compProduct);
                                }
                            });
                        });
                    });
                }
            });

            // Strategy 2: Same category products
            const cartCategories = [...new Set(cartItems.map(item => {
                const product = this.products.find(p => p.id === item.id);
                return product ? product.category : null;
            }).filter(Boolean))];

            cartCategories.forEach(category => {
                const categoryProducts = this.products.filter(p => 
                    p.category === category && 
                    !cartItems.some(cartItem => cartItem.id === p.id)
                );
                categoryProducts.forEach(product => recommendations.add(product));
            });

            // Strategy 3: Frequently bought together (simulated)
            cartItems.forEach(item => {
                const frequentlyBought = this.getFrequentlyBoughtTogether(item.id);
                frequentlyBought.forEach(product => recommendations.add(product));
            });

            // Strategy 4: Update user preferences
            this.updateUserPreferences(cartItems);

            // Convert Set to Array and limit results
            let recArray = Array.from(recommendations);
            
            // Apply diversity: ensure we have products from different categories
            recArray = this.ensureDiversity(recArray, limit);
            
            return recArray.slice(0, limit);
        }

        getProductsByTag(tag) {
            return this.products.filter(product => 
                product.tags.includes(tag) || 
                product.name.toLowerCase().includes(tag) ||
                product.category.includes(tag)
            );
        }

        getFrequentlyBoughtTogether(productId) {
            // Simulated frequently bought together data
            const frequentlyBoughtMap = {
                1: [6, 4, 5, 38], // Bread with peanut butter, creamer, coffee, eggs
                2: [7, 6, 3, 38], // Cereal with juice, peanut butter, rice, eggs
                3: [28, 33, 34, 26], // Rice with sausage, cabbage, carrots, oil
                4: [5, 1, 11], // Creamer with coffee, bread, chips
                5: [4, 1, 11, 7], // Coffee with creamer, bread, chips, juice
                6: [1, 36, 2], // Peanut butter with bread, oranges, cereal
                7: [2, 1, 38], // Juice with cereal, bread, eggs
                8: [11, 12, 13], // Coke with chips, other chips, noodles
                11: [8, 12, 7], // Chips with coke, other chips, juice
                13: [33, 34, 26], // Noodles with cabbage, carrots, oil
                14: [15, 16], // Toothbrush with toothpaste, soap
                15: [14, 16], // Toothpaste with toothbrush, soap
                26: [3, 33, 34], // Oil with rice, cabbage, carrots
                28: [3, 35, 25], // Sausage with rice, peppers, sauce
                33: [3, 28, 26], // Cabbage with rice, sausage, oil
                38: [1, 2, 7] // Eggs with bread, cereal, juice
            };

            const relatedIds = frequentlyBoughtMap[productId] || [];
            return this.products.filter(p => relatedIds.includes(p.id));
        }

        getPopularProducts(limit) {
            // Return popular products based on simulated popularity score
            return this.products
                .sort((a, b) => {
                    // Simple popularity based on category and price
                    const popularityA = this.calculatePopularityScore(a);
                    const popularityB = this.calculatePopularityScore(b);
                    return popularityB - popularityA;
                })
                .slice(0, limit);
        }

        calculatePopularityScore(product) {
            let score = 0;
            
            // Popular categories get higher scores
            const popularCategories = ["beverages", "snacks", "breakfast-cereals"];
            if (popularCategories.includes(product.category)) {
                score += 2;
            }
            
            // Lower priced items are more popular
            if (product.price < 50) score += 1;
            if (product.price < 25) score += 1;
            
            return score;
        }

        ensureDiversity(recommendations, limit) {
            const categorized = {};
            
            recommendations.forEach(product => {
                if (!categorized[product.category]) {
                    categorized[product.category] = [];
                }
                categorized[product.category].push(product);
            });

            const result = [];
            const categories = Object.keys(categorized);
            
            // Round-robin distribution to ensure diversity
            let index = 0;
            while (result.length < limit && categories.length > 0) {
                const category = categories[index % categories.length];
                if (categorized[category].length > 0) {
                    result.push(categorized[category].shift());
                    if (categorized[category].length === 0) {
                        categories.splice(categories.indexOf(category), 1);
                    }
                }
                index++;
            }

            return result;
        }

        updateUserPreferences(cartItems) {
            cartItems.forEach(item => {
                const product = this.products.find(p => p.id === item.id);
                if (product) {
                    // Update preferred categories
                    if (!this.userPreferences.preferredCategories.includes(product.category)) {
                        this.userPreferences.preferredCategories.push(product.category);
                    }
                    
                    // Update frequently bought items
                    if (!this.userPreferences.frequentlyBought.includes(product.id)) {
                        this.userPreferences.frequentlyBought.push(product.id);
                    }
                    
                    // Update price range
                    this.userPreferences.priceRange.max = Math.max(
                        this.userPreferences.priceRange.max, 
                        product.price * 1.5
                    );
                }
            });
            
            this.saveUserPreferences();
        }
    }

    // Initialize recommendation engine
    const recommendationEngine = new RecommendationEngine(products, productRelationships);

    // Initialize the page
    document.addEventListener('DOMContentLoaded', function() {
        loadCartFromStorage();
        updateCartUI();
        
        // Event listeners
        mobileMenuButton.addEventListener("click", () => {
            mobileMenu.classList.toggle("hidden");
        });
        
        refreshRecommendations.addEventListener('click', loadRecommendations);
        
        // Load recommendations after a short delay
        setTimeout(loadRecommendations, 500);
    });

    // Load cart from localStorage
    function loadCartFromStorage() {
        const savedCart = localStorage.getItem('tumaCart');
        if (savedCart) {
            cart = JSON.parse(savedCart);
        }
    }

    // Save cart to localStorage
    function saveCartToStorage() {
        localStorage.setItem('tumaCart', JSON.stringify(cart));
    }

    // Update cart UI
    function updateCartUI() {
        const totalItems = cart.reduce((total, item) => total + item.quantity, 0);
        const subtotal = cart.reduce((total, item) => total + (item.price * item.quantity), 0);
        const deliveryFee = 15.00;
        const tax = subtotal * 0.15; // 15% VAT
        const total = subtotal + deliveryFee + tax;

        // Update counts and totals
        cartCount.textContent = totalItems;
        subtotalElement.textContent = subtotal.toFixed(2);
        totalElement.textContent = total.toFixed(2);
        taxElement.textContent = tax.toFixed(2);

        // Enable/disable checkout button
        checkoutBtn.disabled = cart.length === 0;
        if (cart.length === 0) {
            checkoutBtn.innerHTML = '<i class="fas fa-lock"></i> Cart is Empty';
        } else {
            checkoutBtn.innerHTML = '<i class="fas fa-lock"></i> Proceed to Checkout';
        }

        // Update cart items display
        renderCartItems();
        
        // Update recommendations
        loadRecommendations();
    }

    // Render cart items
    function renderCartItems() {
        if (cart.length === 0) {
            cartItemsContainer.innerHTML = emptyCart.outerHTML;
            return;
        }

        let cartItemsHTML = '';
        
        cart.forEach(item => {
            cartItemsHTML += `
                <div class="cart-item border-b border-gray-200 last:border-b-0">
                    <div class="p-6 flex items-center space-x-4">
                        <img src="${item.image}" alt="${item.name}" 
                             class="w-20 h-20 object-cover rounded-lg flex-shrink-0"
                             onerror="this.src='img/product-1.jpg'">
                        
                        <div class="flex-grow">
                            <h4 class="font-semibold text-gray-900">${item.name}</h4>
                            <p class="text-green-600 font-bold text-lg">NAD ${item.price.toFixed(2)}</p>
                        </div>
                        
                        <div class="flex items-center space-x-3">
                            <div class="flex items-center space-x-2">
                                <button class="quantity-btn decrease-quantity" data-id="${item.id}">
                                    <i class="fas fa-minus text-xs"></i>
                                </button>
                                <span class="w-8 text-center font-semibold">${item.quantity}</span>
                                <button class="quantity-btn increase-quantity" data-id="${item.id}">
                                    <i class="fas fa-plus text-xs"></i>
                                </button>
                            </div>
                            
                            <div class="text-right min-w-20">
                                <p class="font-bold">NAD ${(item.price * item.quantity).toFixed(2)}</p>
                            </div>
                            
                            <button class="remove-item text-red-500 hover:text-red-700 ml-4" data-id="${item.id}">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            `;
        });

        cartItemsContainer.innerHTML = cartItemsHTML;

        // Add event listeners
        document.querySelectorAll('.increase-quantity').forEach(button => {
            button.addEventListener('click', function() {
                const id = parseInt(this.dataset.id);
                increaseQuantity(id);
            });
        });

        document.querySelectorAll('.decrease-quantity').forEach(button => {
            button.addEventListener('click', function() {
                const id = parseInt(this.dataset.id);
                decreaseQuantity(id);
            });
        });

        document.querySelectorAll('.remove-item').forEach(button => {
            button.addEventListener('click', function() {
                const id = parseInt(this.dataset.id);
                removeFromCart(id);
            });
        });
    }

    // Increase item quantity
    function increaseQuantity(productId) {
        const item = cart.find(item => item.id === productId);
        if (item) {
            item.quantity += 1;
            updateCartUI();
            saveCartToStorage();
            showNotification(`Increased ${item.name} quantity`);
        }
    }

    // Decrease item quantity
    function decreaseQuantity(productId) {
        const itemIndex = cart.findIndex(item => item.id === productId);
        if (itemIndex !== -1) {
            if (cart[itemIndex].quantity > 1) {
                cart[itemIndex].quantity -= 1;
                updateCartUI();
                saveCartToStorage();
                showNotification(`Decreased ${cart[itemIndex].name} quantity`);
            } else {
                removeFromCart(productId);
            }
        }
    }

    // Remove item from cart
    function removeFromCart(productId) {
        const itemIndex = cart.findIndex(item => item.id === productId);
        if (itemIndex !== -1) {
            const removedItem = cart[itemIndex];
            cart.splice(itemIndex, 1);
            updateCartUI();
            saveCartToStorage();
            showNotification(`${removedItem.name} removed from cart`, 'warning');
        }
    }

    // Function to display recommendations
    function displayRecommendations(recommendations) {
        if (recommendations.length === 0) {
            recommendationsContainer.classList.add('hidden');
            noRecommendations.classList.remove('hidden');
            return;
        }

        let recommendationsHTML = '';
        
        recommendations.forEach(product => {
            recommendationsHTML += `
                <div class="bg-white rounded-lg shadow-md overflow-hidden recommendation-card">
                    <div class="relative">
                        <img src="${product.image}" alt="${product.name}" 
                             class="w-full h-48 object-cover"
                             onerror="this.src='img/product-1.jpg'">
                        <div class="absolute top-2 right-2">
                            <span class="bg-green-500 text-white text-xs px-2 py-1 rounded-full">
                                <i class="fas fa-robot mr-1"></i>AI
                            </span>
                        </div>
                    </div>
                    <div class="p-4">
                        <h4 class="font-semibold text-gray-900 mb-2 text-sm">${product.name}</h4>
                        <p class="text-green-600 font-bold text-lg mb-3">NAD ${product.price.toFixed(2)}</p>
                        <div class="flex justify-between items-center">
                            <button class="btn-primary add-recommended-item flex-1 mr-2" 
                                    data-id="${product.id}">
                                <i class="fas fa-cart-plus mr-2"></i>Add
                            </button>
                            <button class="text-gray-400 hover:text-gray-600 not-interested" 
                                    data-id="${product.id}" title="Not interested">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                </div>
            `;
        });

        recommendationsContainer.innerHTML = recommendationsHTML;
        recommendationsContainer.classList.remove('hidden');
        noRecommendations.classList.add('hidden');

        // Add event listeners
        document.querySelectorAll('.add-recommended-item').forEach(button => {
            button.addEventListener('click', function() {
                const productId = parseInt(this.dataset.id);
                addRecommendedToCart(productId);
            });
        });

        document.querySelectorAll('.not-interested').forEach(button => {
            button.addEventListener('click', function() {
                const productId = parseInt(this.dataset.id);
                hideRecommendation(productId);
            });
        });
    }

    // Function to load and display recommendations
    function loadRecommendations() {
        recommendationsLoading.classList.remove('hidden');
        recommendationsContainer.classList.add('hidden');
        noRecommendations.classList.add('hidden');

        // Simulate AI processing time
        setTimeout(() => {
            const recommendations = recommendationEngine.generateRecommendations(cart);
            displayRecommendations(recommendations);
            recommendationsLoading.classList.add('hidden');
        }, 1000);
    }

    // Add recommended product to cart
    function addRecommendedToCart(productId) {
        const product = products.find(p => p.id === productId);
        if (!product) return;

        const existingItem = cart.find(item => item.id === productId);
        
        if (existingItem) {
            existingItem.quantity += 1;
        } else {
            cart.push({
                id: product.id,
                name: product.name,
                price: product.price,
                image: product.image,
                quantity: 1
            });
        }

        updateCartUI();
        saveCartToStorage();
        showNotification(`${product.name} added to cart!`);
    }

    // Hide recommendation (user feedback)
    function hideRecommendation(productId) {
        const recommendationCard = document.querySelector(`[data-id="${productId}"]`).closest('.recommendation-card');
        if (recommendationCard) {
            recommendationCard.style.opacity = '0';
            setTimeout(() => {
                recommendationCard.remove();
                // If no recommendations left, show empty state
                if (document.querySelectorAll('.recommendation-card').length === 0) {
                    recommendationsContainer.classList.add('hidden');
                    noRecommendations.classList.remove('hidden');
                }
            }, 300);
        }
    }

    // Show notification
    function showNotification(message, type = 'success') {
        // Create notification element
        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg text-white ${
            type === 'success' ? 'bg-green-500' : 'bg-yellow-500'
        } transform translate-x-full transition-transform duration-300`;
        notification.innerHTML = `
            <div class="flex items-center space-x-2">
                <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle'}"></i>
                <span>${message}</span>
            </div>
        `;

        document.body.appendChild(notification);

        // Animate in
        setTimeout(() => {
            notification.classList.remove('translate-x-full');
        }, 100);

        // Remove after 3 seconds
        setTimeout(() => {
            notification.classList.add('translate-x-full');
            setTimeout(() => {
                document.body.removeChild(notification);
            }, 300);
        }, 3000);
    }

    // Checkout button handler
    checkoutBtn.addEventListener('click', function() {
        if (cart.length > 0) {
            // In a real application, you would process the cart data
            // For now, we'll just redirect to checkout page
            window.location.href = 'checkout.php';
        }
    });

    // Clear cart function (for testing)
    function clearCart() {
        if (confirm('Are you sure you want to clear your cart?')) {
            cart = [];
            updateCartUI();
            saveCartToStorage();
            showNotification('Cart cleared', 'warning');
        }
    }

    // Add clear cart button for testing (remove in production)
    const clearCartBtn = document.createElement('button');
    clearCartBtn.textContent = 'Clear Cart (Testing)';
    clearCartBtn.className = 'btn-outline mt-4';
    clearCartBtn.onclick = clearCart;
    document.querySelector('.bg-white.rounded-lg.shadow-md.sticky').appendChild(clearCartBtn);
</script>
</body>
</html>