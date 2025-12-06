<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>TUMA | Grocery Delivery or Pickup from Local Stores Near You</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="TUMA Grocery Delivery - Get fresh groceries delivered from local stores near you or pickup at your convenience.">
    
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
        border-radius: 0.5rem;
        font-weight: 600;
        transition: all 0.2s;
        border: none;
        cursor: pointer;
        font-size: 1rem;
        min-height: 44px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    
    .btn-primary:hover {
        background-color: #15803d;
        transform: translateY(-1px);
    }
    
    .btn-outline {
        background-color: transparent;
        color: #16a34a;
        padding: 0.75rem 1.5rem;
        border-radius: 0.5rem;
        font-weight: 600;
        border: 2px solid #16a34a;
        cursor: pointer;
        transition: all 0.2s;
        font-size: 1rem;
        min-height: 44px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    
    .btn-outline:hover {
        background-color: #16a34a;
        color: white;
    }
    
    /* DESKTOP HERO - Hidden on mobile */
    .desktop-hero {
        display: block;
    }
    
    .banner-container {
        position: relative;
        width: 100%;
        height: 333px;
        overflow: hidden;
        border-radius: 12px;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        margin-bottom: 2rem;
    }

    .banner-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .banner-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(90deg, rgba(22, 163, 74, 0.8) 0%, rgba(22, 163, 74, 0.4) 100%);
        display: flex;
        align-items: center;
        padding: 2rem;
    }

    .banner-content {
        max-width: 50%;
        color: white;
    }

    /* MOBILE HERO - Hidden on desktop */
    .mobile-hero {
        display: none;
        background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
        border-radius: 16px;
        overflow: hidden;
        margin-bottom: 1.5rem;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
    }
    
    .mobile-hero-content {
        padding: 2rem 1.5rem;
        color: white;
        text-align: center;
    }
    
    .mobile-hero-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }
    
    .mobile-hero-badge {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 50px;
        font-size: 0.875rem;
        font-weight: 600;
        display: inline-block;
        margin-bottom: 1rem;
    }
    
    .mobile-feature-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 0.75rem;
        margin-top: 1.5rem;
    }
    
    .mobile-feature-item {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border-radius: 12px;
        padding: 0.75rem 0.5rem;
        text-align: center;
    }
    
    .mobile-feature-item i {
        font-size: 1.25rem;
        margin-bottom: 0.5rem;
        display: block;
    }
    
    .mobile-feature-item span {
        font-size: 0.75rem;
        font-weight: 500;
    }

    @media (max-width: 768px) {
        .desktop-hero {
            display: none;
        }
        
        .mobile-hero {
            display: block;
        }
        
        .banner-container {
            height: 250px;
        }
        
        .banner-overlay {
            padding: 1.5rem;
        }
        
        .banner-content {
            max-width: 70%;
        }
    }

    @media (max-width: 480px) {
        .banner-container {
            height: 200px;
        }
        
        .banner-overlay {
            padding: 1rem;
        }
        
        .banner-content {
            max-width: 100%;
        }
        
        .mobile-hero-content {
            padding: 1.5rem 1rem;
        }
        
        .mobile-hero-image {
            height: 160px;
        }
        
        .mobile-feature-grid {
            grid-template-columns: repeat(3, 1fr);
            gap: 0.5rem;
        }
        
        .mobile-feature-item {
            padding: 0.5rem 0.25rem;
        }
        
        .mobile-feature-item i {
            font-size: 1rem;
        }
        
        .mobile-feature-item span {
            font-size: 0.7rem;
        }
    }
    
    /* Compact Product Cards for Recommendations */
    .product-card {
        border: 1px solid #e5e7eb;
        border-radius: 0.5rem;
        padding: 0.75rem;
        transition: all 0.3s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
        background: white;
    }
    
    .product-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    }
    
    /* Even more compact cards for AI recommendations */
    .recommendation-card {
        padding: 0.75rem;
        border-radius: 0.5rem;
    }
    
    .recommendation-card .product-image {
        height: 140px !important;
        object-fit: cover;
        margin-bottom: 0.75rem;
    }
    
    .recommendation-card h3 {
        font-size: 1rem;
        font-weight: 600;
        margin-bottom: 0.25rem;
        line-height: 1.2;
        height: 2.4rem;
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }
    
    .recommendation-card .category {
        font-size: 0.875rem;
        color: #6b7280;
        margin-bottom: 0.5rem;
    }
    
    .recommendation-card .price {
        font-size: 1.125rem;
        font-weight: bold;
        color: #16a34a;
        margin-bottom: 0.75rem;
    }
    
    .recommendation-card .btn-primary {
        padding: 0.5rem 1rem;
        font-size: 0.875rem;
        margin-top: auto;
        min-height: 40px;
    }
    
    .category-card {
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }
    
    .category-card:hover {
        transform: translateY(-3px);
        border-color: #16a34a;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    }
    
    .stat-card {
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
        border: 1px solid #bbf7d0;
        transition: all 0.3s ease;
    }
    
    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    }
    
    .hero-gradient {
        background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
    }
    
    .feature-badge {
        position: absolute;
        top: 0.5rem;
        right: 0.5rem;
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
        z-index: 10;
    }
    
    .ai-badge {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
        z-index: 10;
    }
    
    .loading-spinner {
        border: 3px solid #f3f4f6;
        border-top: 3px solid #16a34a;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        animation: spin 1s linear infinite;
        margin: 0 auto;
    }
    
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    
    .pulse-animation {
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.7; }
    }
    
    .floating-cart {
        position: fixed;
        bottom: 2rem;
        right: 2rem;
        z-index: 40;
        background: #16a34a;
        color: white;
        width: 64px;
        height: 64px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3);
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .floating-cart:hover {
        transform: scale(1.1);
        background: #15803d;
    }

    /* Compact grid layout for recommendations */
    .recommendations-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 1rem;
    }

    /* Smaller product images for recommendations */
    .recommendation-image {
        height: 120px;
        object-fit: cover;
        width: 100%;
        border-radius: 0.375rem;
        margin-bottom: 0.5rem;
    }

    /* New sections styling */
    .benefit-card {
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }
    
    .benefit-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        border-color: #16a34a;
    }
    
    .testimonial-card {
        background: white;
        border-radius: 1rem;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }
    
    .testimonial-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    }
    
    .offer-banner {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        border: 2px solid #f59e0b;
    }
    
    .feature-highlight {
        background: linear-gradient(135deg, #dbeafe 0%, #93c5fd 100%);
        border: 2px solid #3b82f6;
    }

    /* Mobile-specific improvements */
    @media (max-width: 768px) {
        .container {
            padding-left: 1rem;
            padding-right: 1rem;
        }
        
        .recommendations-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 0.75rem;
        }
        
        .recommendation-card {
            padding: 0.5rem;
        }
        
        .recommendation-card .product-image {
            height: 120px !important;
        }
        
        .recommendation-card h3 {
            font-size: 0.9rem;
            height: 2.2rem;
        }
        
        .recommendation-card .btn-primary {
            padding: 0.5rem 0.75rem;
            font-size: 0.8rem;
        }
        
        /* Improved mobile menu */
        #mobileMenu {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            z-index: 50;
        }
        
        #mobileMenu a {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #f3f4f6;
            font-size: 1rem;
        }
    }

    @media (max-width: 480px) {
        .recommendations-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 0.5rem;
        }
        
        /* Improved footer for mobile */
        footer .grid {
            grid-template-columns: 1fr;
            gap: 2rem;
        }
    }

    /* Improved touch targets for all interactive elements */
    a, button, .btn-primary, .btn-outline {
        min-height: 44px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    /* Prevent horizontal scrolling */
    body {
        overflow-x: hidden;
    }

.shop-card {
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.shop-card:hover {
    transform: translateY(-5px);
    border-color: #16a34a;
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
}

/* Fallback for missing logos */
.shop-card img {
    object-fit: cover;
}

/* Improved typography for mobile */
@media (max-width: 768px) {
    h1 {
        font-size: 1.75rem !important;
    }
    
    h2 {
        font-size: 1.5rem !important;
    }
    
    h3 {
        font-size: 1.25rem !important;
    }
    
    p, li, a {
        font-size: 1rem !important;
    }
}

/* Improved spacing for mobile */
@media (max-width: 768px) {
    .py-8 {
        padding-top: 1.5rem !important;
        padding-bottom: 1.5rem !important;
    }
    
    .py-12 {
        padding-top: 2rem !important;
        padding-bottom: 2rem !important;
    }
    
    .py-20 {
        padding-top: 3rem !important;
        padding-bottom: 3rem !important;
    }
    
    .mb-8 {
        margin-bottom: 1.5rem !important;
    }
    
    .mb-12 {
        margin-bottom: 2rem !important;
    }
}
</style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg sticky top-0 z-30">
        <div class="container mx-auto flex justify-between items-center py-4 px-4 md:px-6">
            <a href="index.php" class="flex items-center space-x-3">
                <div class="w-10 h-10 md:w-12 md:h-12 bg-green-600 rounded-full flex items-center justify-center text-white font-bold text-base md:text-lg">TM</div>
                <div>
                    <span style="color: #16a34a; font-weight: 800; font-size: 1.25rem; md:text-1.5rem">TUMA</span>
                    <p class="text-gray-600 text-xs md:text-sm -mt-1">Grocery Delivery</p>
                </div>
            </a>

            <!-- Desktop Links -->
            <div class="hidden md:flex space-x-8 items-center">
                <a href="index.php" class="text-green-600 font-semibold border-b-2 border-green-600 pb-1">Home</a>
                <a href="shop.php" class="text-gray-700 hover:text-green-600 transition-colors">Shop</a>
                <a href="about.php" class="text-gray-700 hover:text-green-600 transition-colors">About</a>
                <a href="contact.php" class="text-gray-700 hover:text-green-600 transition-colors">Contact</a>
                <a href="cart.php" class="relative text-gray-700 hover:text-green-600 transition-colors">
                    <i class="fas fa-shopping-cart fa-lg"></i>
                    <span class="cart-count absolute -top-2 -right-3 bg-red-600 text-white rounded-full text-xs w-5 h-5 flex items-center justify-center">0</span>
                </a>
                <?php if (isset($_SESSION['customer_id'])): ?>
                    <a href="orders.php" class="text-gray-700 hover:text-green-600 transition-colors">
                        <i class="fas fa-clipboard-list fa-lg"></i> My Orders
                    </a>
                <?php else: ?>
                    <a href="login.php" class="btn-outline">Login</a>
                <?php endif; ?>
            </div>

            <!-- Mobile Menu Button -->
            <button id="mobileMenuButton" class="md:hidden text-gray-700 p-2 rounded-md">
                <i class="fas fa-bars fa-lg"></i>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden md:hidden bg-white border-t border-gray-200">
            <a href="index.php" class="block px-6 py-3 text-green-600 font-semibold border-l-4 border-green-600 bg-green-50">Home</a>
            <a href="shop.php" class="block px-6 py-3 text-gray-700 hover:text-green-600 hover:bg-gray-50">Shop</a>
            <a href="about.php" class="block px-6 py-3 text-gray-700 hover:text-green-600 hover:bg-gray-50">About</a>
            <a href="contact.php" class="block px-6 py-3 text-gray-700 hover:text-green-600 hover:bg-gray-50">Contact</a>
            <a href="cart.php" class="block px-6 py-3 text-gray-700 hover:text-green-600 hover:bg-gray-50 flex items-center justify-between">
                <span>Cart</span>
                <span class="cart-count bg-red-600 text-white rounded-full text-xs w-5 h-5 flex items-center justify-center">0</span>
            </a>
            <?php if (isset($_SESSION['customer_id'])): ?>
                <a href="orders.php" class="block px-6 py-3 text-gray-700 hover:text-green-600 hover:bg-gray-50">My Orders</a>
            <?php else: ?>
                <a href="login.php" class="block px-6 py-3 text-gray-700 hover:text-green-600 hover:bg-gray-50">Login</a>
            <?php endif; ?>
        </div>
    </nav>

    <!-- DESKTOP Hero Section (Hidden on Mobile) -->
    <section class="desktop-hero py-6 md:py-8 bg-white">
        <div class="container mx-auto px-4">
            <div class="banner-container">
                <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1074&q=80" alt="Fresh Groceries Delivered to Your Door" class="banner-image">
                <div class="banner-overlay">
                    <div class="banner-content">
                        <h1 class="text-2xl md:text-4xl lg:text-5xl font-bold mb-3 md:mb-4">Fresh Groceries Delivered</h1>
                        <p class="text-base md:text-xl mb-4 md:mb-6">From local stores to your doorstep in Windhoek. Fast, reliable, and always fresh.</p>
                        <a href="shop.php" class="bg-white text-green-600 px-4 py-3 md:px-6 md:py-3 rounded-lg font-semibold text-base md:text-lg hover:bg-green-50 transition-colors inline-flex items-center justify-center">
                            <i class="fas fa-shopping-bag mr-2"></i> Start Shopping Now
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- MOBILE Hero Section (Hidden on Desktop) -->
    <section class="mobile-hero">
        <div class="mobile-hero-content">
            <div class="mobile-hero-badge">
                <i class="fas fa-bolt mr-1"></i> Fast Delivery in Windhoek
            </div>
            <h1 class="text-2xl font-bold mb-2">Groceries Delivered to Your Door</h1>
            <p class="text-white/90 mb-4 text-sm">Fresh from local stores. Order now for same-day delivery!</p>
            
            <div class="flex flex-col gap-3">
                <a href="shop.php" class="bg-white text-green-600 px-4 py-3 rounded-lg font-semibold text-base hover:bg-green-50 transition-colors inline-flex items-center justify-center">
                    <i class="fas fa-shopping-bag mr-2"></i> Shop Now
                </a>
                <a href="contact.php" class="bg-transparent border-2 border-white text-white px-4 py-3 rounded-lg font-semibold text-base hover:bg-white hover:text-green-600 transition-colors inline-flex items-center justify-center">
                    <i class="fas fa-question-circle mr-2"></i> Learn More
                </a>
            </div>
            
            <div class="mobile-feature-grid">
                <div class="mobile-feature-item">
                    <i class="fas fa-truck"></i>
                    <span>Fast Delivery</span>
                </div>
                <div class="mobile-feature-item">
                    <i class="fas fa-leaf"></i>
                    <span>Fresh Products</span>
                </div>
                <div class="mobile-feature-item">
                    <i class="fas fa-shield-alt"></i>
                    <span>Safe & Secure</span>
                </div>
            </div>
        </div>
        
        <img src="https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=870&q=80" alt="Fresh Groceries" class="mobile-hero-image">
    </section>

   
    <!-- CTA Section -->
    <section class="py-12 md:py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="bg-gradient-to-r from-green-600 to-green-700 rounded-2xl p-6 md:p-12 text-center text-white">
                <h2 class="text-2xl md:text-4xl font-bold mb-4">Ready to Experience TUMA?</h2>
                <p class="text-green-100 text-lg md:text-xl mb-6 md:mb-8 max-w-2xl mx-auto">
                    Join our growing community of satisfied customers in Windhoek who trust TUMA for their grocery delivery needs.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center cta-buttons">
                    <a href="shop.php" class="bg-white text-green-600 px-6 py-4 md:px-8 md:py-4 rounded-lg font-semibold text-base md:text-lg hover:bg-green-50 transition-colors">
                        <i class="fas fa-shopping-bag mr-2"></i> Start Shopping Now
                    </a>
                    <a href="contact.php" class="border-2 border-white text-white px-6 py-4 md:px-8 md:py-4 rounded-lg font-semibold text-base md:text-lg hover:bg-white hover:text-green-600 transition-colors">
                        <i class="fas fa-question-circle mr-2"></i> Contact Us
                    </a>
                </div>
            </div>
        </div>
    </section>

   
   
        
    <!-- Footer -->
    <footer class="bg-gray-800 text-white pt-8 md:pt-12 pb-6 md:pb-8">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 md:gap-8 mb-6 md:mb-8">
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-8 h-8 md:w-10 md:h-10 bg-green-600 rounded-full flex items-center justify-center text-white font-bold text-sm md:text-base">TM</div>
                        <span style="color: #16a34a; font-weight: 700; font-size: 1.125rem; md:text-1.25rem">TUMA</span>
                    </div>
                    <p class="text-gray-400 mb-4 text-sm md:text-base">
                        Fresh groceries delivered to your doorstep in Windhoek and surrounding areas.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white transition-colors p-2">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors p-2">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors p-2">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="index.php" class="hover:text-white transition-colors block py-1">Home</a></li>
                        <li><a href="shop.php" class="hover:text-white transition-colors block py-1">Shop</a></li>
                        <li><a href="about.php" class="hover:text-white transition-colors block py-1">About Us</a></li>
                        <li><a href="contact.php" class="hover:text-white transition-colors block py-1">Contact</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold mb-4">Customer Service</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white transition-colors block py-1">Delivery Information</a></li>
                        <li><a href="#" class="hover:text-white transition-colors block py-1">Returns & Refunds</a></li>
                        <li><a href="#" class="hover:text-white transition-colors block py-1">Privacy Policy</a></li>
                        <li><a href="#" class="hover:text-white transition-colors block py-1">Terms & Conditions</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold mb-4">Contact Info</h4>
                    <div class="space-y-2 text-gray-400">
                        <p class="flex items-center gap-2 py-1">
                            <i class="fas fa-phone w-4"></i>
                            <span>+264 61 123 4567</span>
                        </p>
                        <p class="flex items-center gap-2 py-1">
                            <i class="fas fa-envelope w-4"></i>
                            <span>info@tuma.com.na</span>
                        </p>
                        <p class="flex items-center gap-2 py-1">
                            <i class="fas fa-map-marker-alt w-4"></i>
                            <span>Windhoek, Namibia</span>
                        </p>
                        <p class="flex items-center gap-2 py-1">
                            <i class="fas fa-clock w-4"></i>
                            <span>Mon-Sun: 7AM - 10PM</span>
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-gray-700 pt-6 md:pt-8 text-center text-gray-400 text-sm md:text-base">
                <p>&copy; 2024 TUMA Grocery Delivery. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Floating Cart Button -->
    <div class="floating-cart lg:hidden" onclick="window.location.href='cart.php'">
        <i class="fas fa-shopping-cart text-xl"></i>
        <span class="cart-count absolute -top-1 -right-1 bg-red-600 text-white rounded-full text-xs w-5 h-5 flex items-center justify-center">0</span>
    </div>

    <script>
        // Cart state
        let cart = [];
        
        // Initialize the page
        document.addEventListener('DOMContentLoaded', function() {
            loadCartFromStorage();
            updateCartUI();
            
            // Mobile menu toggle
            const btn = document.getElementById('mobileMenuButton');
            if (btn) btn.addEventListener('click', function() {
                const menu = document.getElementById('mobileMenu');
                if (menu) menu.classList.toggle('hidden');
            });
            
            // Close mobile menu when clicking outside
            document.addEventListener('click', function(event) {
                const menu = document.getElementById('mobileMenu');
                const button = document.getElementById('mobileMenuButton');
                
                if (menu && !menu.contains(event.target) && !button.contains(event.target)) {
                    menu.classList.add('hidden');
                }
            });
        });

        // Cart management functions
        function loadCartFromStorage() {
            const savedCart = localStorage.getItem('tumaCart');
            if (savedCart) {
                cart = JSON.parse(savedCart);
            }
        }

        function updateCartUI() {
            const totalItems = cart.reduce((total, item) => total + (item.quantity || 0), 0);
            
            // Update all cart count elements
            document.querySelectorAll('.cart-count').forEach(element => {
                element.textContent = totalItems;
            });
        }

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>