<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About TUMA | Grocery Delivery Service in Windhoek</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Learn about TUMA Grocery Delivery - our mission, values, and commitment to providing fresh groceries delivered to your doorstep in Windhoek.">
    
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
        padding: 0.5rem 1rem;
        border-radius: 0.375rem;
        font-weight: 600;
        transition: all 0.2s;
        border: none;
        cursor: pointer;
        font-size: 0.875rem;
    }
    
    .btn-primary:hover {
        background-color: #15803d;
        transform: translateY(-1px);
    }
    
    .btn-outline {
        background-color: transparent;
        color: #16a34a;
        padding: 0.5rem 1rem;
        border-radius: 0.375rem;
        font-weight: 600;
        border: 2px solid #16a34a;
        cursor: pointer;
        transition: all 0.2s;
        font-size: 0.875rem;
    }
    
    .btn-outline:hover {
        background-color: #16a34a;
        color: white;
    }
    
    .hero-gradient {
        background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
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
    
    .team-card {
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }
    
    .team-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        border-color: #16a34a;
    }
    
    .value-card {
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }
    
    .value-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        border-color: #16a34a;
    }
    
    .timeline-item {
        position: relative;
        padding-left: 2rem;
        margin-bottom: 3rem;
    }
    
    .timeline-item:before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #16a34a;
    }
    
    .timeline-item:after {
        content: '';
        position: absolute;
        left: 5px;
        top: 12px;
        width: 2px;
        height: calc(100% + 1.5rem);
        background: #16a34a;
    }
    
    .timeline-item:last-child:after {
        display: none;
    }
    
    .floating-cart {
        position: fixed;
        bottom: 2rem;
        right: 2rem;
        z-index: 40;
        background: #16a34a;
        color: white;
        width: 60px;
        height: 60px;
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
</style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg sticky top-0 z-30">
        <div class="container mx-auto flex justify-between items-center py-4 px-6">
            <a href="index.php" class="flex items-center space-x-3">
                <div class="w-12 h-12 bg-green-600 rounded-full flex items-center justify-center text-white font-bold text-lg">TM</div>
                <div>
                    <span style="color: #16a34a; font-weight: 800; font-size: 1.5rem;">TUMA</span>
                    <p class="text-gray-600 text-sm -mt-1">Grocery Delivery</p>
                </div>
            </a>

            <!-- Desktop Links -->
            <div class="hidden md:flex space-x-8 items-center">
                <a href="index.php" class="text-gray-700 hover:text-green-600 transition-colors">Home</a>
                <a href="shop.php" class="text-gray-700 hover:text-green-600 transition-colors">Shop</a>
                <a href="about.php" class="text-green-600 font-semibold border-b-2 border-green-600 pb-1">About</a>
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
            <button id="mobileMenuButton" class="md:hidden text-gray-700">
                <i class="fas fa-bars fa-lg"></i>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden md:hidden bg-white border-t border-gray-200">
            <a href="index.php" class="block px-6 py-3 text-gray-700 hover:text-green-600 hover:bg-gray-50">Home</a>
            <a href="shop.php" class="block px-6 py-3 text-gray-700 hover:text-green-600 hover:bg-gray-50">Shop</a>
            <a href="about.php" class="block px-6 py-3 text-green-600 font-semibold border-l-4 border-green-600 bg-green-50">About</a>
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

    <!-- Hero Section -->
    <section class="hero-gradient text-white">
        <div class="container mx-auto px-4 py-20">
            <div class="flex flex-col lg:flex-row items-center justify-between">
                <div class="lg:w-1/2 text-center lg:text-left mb-10 lg:mb-0">
                    <h1 class="text-4xl md:text-6xl font-bold mb-6 leading-tight">
                        Our Story
                        <span class="block text-green-200">About TUMA</span>
                    </h1>
                    <p class="text-xl mb-8 text-green-100 max-w-2xl">
                        We're on a mission to make grocery shopping convenient, reliable, and accessible for everyone in Windhoek.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                        <a href="shop.php" class="bg-white text-green-600 px-8 py-4 rounded-lg font-semibold text-lg hover:bg-green-50 transition-colors shadow-lg flex items-center justify-center gap-3">
                            <i class="fas fa-shopping-bag"></i>
                            Start Shopping
                        </a>
                        <a href="#our-mission" class="border-2 border-white text-white px-8 py-4 rounded-lg font-semibold text-lg hover:bg-white hover:text-green-600 transition-colors flex items-center justify-center gap-3">
                            <i class="fas fa-bullseye"></i>
                            Our Mission
                        </a>
                    </div>
                </div>
                
                <div class="lg:w-1/2 relative">
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-8 border border-white/20">
                        <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80" alt="TUMA Team" class="w-full h-auto rounded-lg">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Mission -->
    <section id="our-mission" class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-3xl md:text-4xl font-bold mb-6">Our Mission</h2>
                    <p class="text-gray-600 mb-6 text-lg">
                        At TUMA, we believe that everyone deserves access to fresh, high-quality groceries without the hassle of traditional shopping. Our mission is to transform the grocery shopping experience in Windhoek by providing a convenient, reliable, and personalized delivery service.
                    </p>
                    <p class="text-gray-600 mb-8 text-lg">
                        We partner with local stores and suppliers to bring you the best products while supporting our community's economy. Our AI-powered platform ensures you get personalized recommendations and a seamless shopping experience.
                    </p>
                    <div class="grid grid-cols-2 gap-6">
                        <div class="stat-card rounded-xl p-6 text-center">
                            <div class="text-3xl font-bold text-green-600 mb-2">40+</div>
                            <div class="text-gray-700">Local Partners</div>
                        </div>
                        <div class="stat-card rounded-xl p-6 text-center">
                            <div class="text-3xl font-bold text-green-600 mb-2">100+</div>
                            <div class="text-gray-700">Happy Customers</div>
                        </div>
                    </div>
                </div>
                <div>
                    <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80" alt="Our Mission" class="w-full h-auto rounded-2xl shadow-lg">
                </div>
            </div>
        </div>
    </section>

    <!-- Our Values -->
    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Our Values</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">
                    These core values guide everything we do at TUMA and shape our commitment to our customers and community.
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="value-card bg-white rounded-xl p-6 text-center">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-leaf text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Freshness First</h3>
                    <p class="text-gray-600">
                        We prioritize freshness in every product we deliver, working directly with local suppliers to ensure quality.
                    </p>
                </div>
                
                <div class="value-card bg-white rounded-xl p-6 text-center">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-bolt text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Speed & Efficiency</h3>
                    <p class="text-gray-600">
                        We're committed to fast, reliable delivery so you get your groceries when you need them.
                    </p>
                </div>
                
                <div class="value-card bg-white rounded-xl p-6 text-center">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-users text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Community Focus</h3>
                    <p class="text-gray-600">
                        We support local businesses and contribute to the economic growth of Windhoek.
                    </p>
                </div>
                
                <div class="value-card bg-white rounded-xl p-6 text-center">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-robot text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Innovation</h3>
                    <p class="text-gray-600">
                        We leverage technology to create a smarter, more personalized shopping experience.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Story Timeline -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Our Journey</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">
                    From a simple idea to Windhoek's favorite grocery delivery service
                </p>
            </div>
            
            <div class="max-w-3xl mx-auto">
                <div class="timeline-item">
                    <h3 class="text-xl font-bold mb-2">January 2023</h3>
                    <p class="text-gray-600 mb-2">The Idea Was Born</p>
                    <p class="text-gray-600">
                        Recognizing the need for convenient grocery delivery in Windhoek, our founders conceptualized TUMA as a solution to busy schedules and limited shopping options.
                    </p>
                </div>
                
                <div class="timeline-item">
                    <h3 class="text-xl font-bold mb-2">March 2023</h3>
                    <p class="text-gray-600 mb-2">First Local Partnerships</p>
                    <p class="text-gray-600">
                        We established our first partnerships with local grocery stores and suppliers, building the foundation of our delivery network.
                    </p>
                </div>
                
                <div class="timeline-item">
                    <h3 class="text-xl font-bold mb-2">June 2023</h3>
                    <p class="text-gray-600 mb-2">Platform Development</p>
                    <p class="text-gray-600">
                        Our development team built the TUMA platform with a focus on user experience and AI-powered recommendations.
                    </p>
                </div>
                
                <div class="timeline-item">
                    <h3 class="text-xl font-bold mb-2">September 2023</h3>
                    <p class="text-gray-600 mb-2">Official Launch</p>
                    <p class="text-gray-600">
                        TUMA officially launched in Windhoek, offering grocery delivery services to our first customers.
                    </p>
                </div>
                
                <div class="timeline-item">
                    <h3 class="text-xl font-bold mb-2">December 2023</h3>
                    <p class="text-gray-600 mb-2">100+ Happy Customers</p>
                    <p class="text-gray-600">
                        We reached our milestone of serving over 100 customers and expanded our product range based on customer feedback.
                    </p>
                </div>
                
                <div class="timeline-item">
                    <h3 class="text-xl font-bold mb-2">Today</h3>
                    <p class="text-gray-600 mb-2">Growing Strong</p>
                    <p class="text-gray-600">
                        We continue to expand our services, improve our platform, and serve the Windhoek community with fresh groceries delivered to their doorstep.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Benefits Section -->
    <section id="benefits" class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Experience the TUMA Difference</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">
                    We're redefining grocery shopping in Windhoek with a focus on convenience, quality, and community
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="benefit-card bg-gray-50 rounded-xl p-8 text-center">
                    <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-bolt text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-4">Lightning Fast Delivery</h3>
                    <p class="text-gray-600">
                        Get your groceries delivered in as little as 1-2 hours with our express service. We understand you need your items when you need them.
                    </p>
                </div>
                
                <div class="benefit-card bg-gray-50 rounded-xl p-8 text-center">
                    <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-leaf text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-4">Always Fresh Guarantee</h3>
                    <p class="text-gray-600">
                        We work directly with local stores to ensure you get the freshest products. Our quality guarantee means you'll love every item.
                    </p>
                </div>
                
                <div class="benefit-card bg-gray-50 rounded-xl p-8 text-center">
                    <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-robot text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-4">Smart Recommendations</h3>
                    <p class="text-gray-600">
                        Our AI-powered system learns your preferences and suggests products you'll love, making shopping faster and more personalized.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- AI-Powered Featured Products -->
    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">
                    <i class="fas fa-robot text-green-600 mr-2"></i>
                    Recommended For You
                </h2>
                <p class="text-gray-600 max-w-2xl mx-auto">
                    Products we think you'll love based on your browsing and shopping behavior
                </p>
            </div>
            
            <div id="featuredProducts" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="col-span-4 text-center py-12">
                    <div class="loading-spinner mb-4"></div>
                    <p class="text-gray-600">Loading personalized recommendations...</p>
                </div>
            </div>
            
            <div class="text-center mt-8">
                <a href="shop.php" class="btn-primary inline-flex items-center gap-2 px-8 py-3 text-lg">
                    <i class="fas fa-store"></i>
                    View All Products
                </a>
            </div>
        </div>
    </section>

    <!-- Categories -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Shop by Category</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">
                    Explore our wide range of grocery categories with fresh products from local stores
                </p>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                <a href="shop.php?category=bakery" class="category-card bg-gray-50 rounded-xl p-6 text-center hover:shadow-lg transition-all">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-bread-slice text-green-600 text-xl"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900">Bakery</h3>
                    <p class="text-green-600 text-sm mt-1 font-medium">Shop Now →</p>
                </a>
                
                <a href="shop.php?category=breakfast-cereals" class="category-card bg-gray-50 rounded-xl p-6 text-center hover:shadow-lg transition-all">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-bowl-food text-green-600 text-xl"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900">Breakfast & Cereals</h3>
                    <p class="text-green-600 text-sm mt-1 font-medium">Shop Now →</p>
                </a>
                
                <a href="shop.php?category=beverages" class="category-card bg-gray-50 rounded-xl p-6 text-center hover:shadow-lg transition-all">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-wine-bottle text-green-600 text-xl"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900">Beverages</h3>
                    <p class="text-green-600 text-sm mt-1 font-medium">Shop Now →</p>
                </a>
                
                <a href="shop.php?category=snacks" class="category-card bg-gray-50 rounded-xl p-6 text-center hover:shadow-lg transition-all">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-cookie text-green-600 text-xl"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900">Snacks</h3>
                    <p class="text-green-600 text-sm mt-1 font-medium">Shop Now →</p>
                </a>
                
                <a href="shop.php?category=personal-care" class="category-card bg-gray-50 rounded-xl p-6 text-center hover:shadow-lg transition-all">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-soap text-green-600 text-xl"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900">Personal Care</h3>
                    <p class="text-green-600 text-sm mt-1 font-medium">Shop Now →</p>
                </a>
                
                <a href="shop.php?category=condiments" class="category-card bg-gray-50 rounded-xl p-6 text-center hover:shadow-lg transition-all">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-mortar-pestle text-green-600 text-xl"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900">Condiments</h3>
                    <p class="text-green-600 text-sm mt-1 font-medium">Shop Now →</p>
                </a>
            </div>
        </div>
    </section>

    <!-- Customer Testimonials -->
    <section class="py-20 bg-green-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">What Our Customers Say</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">
                    Don't just take our word for it - hear from our satisfied customers in Windhoek
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="testimonial-card p-6 rounded-xl">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center text-green-600 font-bold mr-4">
                            SM
                        </div>
                        <div>
                            <h4 class="font-semibold">Sarah M.</h4>
                            <div class="flex text-yellow-400">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                    <p class="text-gray-600">
                        "TUMA has completely changed how I shop for groceries. The delivery is always on time, and the quality is consistently excellent. I love the personalized recommendations!"
                    </p>
                </div>
                
                <div class="testimonial-card p-6 rounded-xl">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center text-green-600 font-bold mr-4">
                            JK
                        </div>
                        <div>
                            <h4 class="font-semibold">John K.</h4>
                            <div class="flex text-yellow-400">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                    <p class="text-gray-600">
                        "As a busy professional, TUMA saves me hours each week. The app is easy to use, and the delivery drivers are always friendly and professional. Highly recommended!"
                    </p>
                </div>
                
                <div class="testimonial-card p-6 rounded-xl">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center text-green-600 font-bold mr-4">
                            LP
                        </div>
                        <div>
                            <h4 class="font-semibold">Lisa P.</h4>
                            <div class="flex text-yellow-400">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                    <p class="text-gray-600">
                        "I was skeptical about grocery delivery at first, but TUMA won me over. The produce is always fresh, and I love supporting local stores through their platform."
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Feature Highlight -->
    <section class="py-20 feature-highlight">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-3xl md:text-4xl font-bold mb-6">Smart Shopping Made Simple</h2>
                    <p class="text-gray-700 mb-6 text-lg">
                        Our AI-powered platform learns your preferences over time to create a personalized shopping experience just for you.
                    </p>
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-green-600 mr-3"></i>
                            <span>Personalized product recommendations</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-green-600 mr-3"></i>
                            <span>Smart shopping lists that remember your favorites</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-green-600 mr-3"></i>
                            <span>Dietary preference filters</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-green-600 mr-3"></i>
                            <span>Seasonal and local specials highlighted for you</span>
                        </li>
                    </ul>
                    <a href="shop.php" class="btn-primary inline-flex items-center gap-2 px-6 py-3 text-lg">
                        <i class="fas fa-magic"></i>
                        Try Smart Shopping
                    </a>
                </div>
                <div class="relative">
                    <div class="bg-white rounded-2xl p-6 shadow-lg">
                        <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80" alt="Smart Shopping" class="w-full h-auto rounded-lg">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Popular This Week -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">
                    <i class="fas fa-fire text-red-500 mr-2"></i>
                    Popular This Week
                </h2>
                <p class="text-gray-600 max-w-2xl mx-auto">
                    See what other customers in Windhoek are buying right now
                </p>
            </div>
            
            <div id="popularProducts" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="col-span-3 text-center py-12">
                    <div class="loading-spinner mb-4"></div>
                    <p class="text-gray-600">Loading popular products...</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Meet the Team -->
    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Meet Our Team</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">
                    The passionate people behind TUMA who work tirelessly to bring you the best grocery delivery experience
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="team-card bg-white rounded-xl p-6 text-center">
                    <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=687&q=80" alt="John Doe" class="w-full h-full object-cover">
                    </div>
                    <h3 class="text-xl font-semibold mb-1">John Doe</h3>
                    <p class="text-green-600 mb-3">Founder & CEO</p>
                    <p class="text-gray-600 text-sm">
                        John envisioned TUMA after experiencing the challenges of grocery shopping with a busy schedule.
                    </p>
                </div>
                
                <div class="team-card bg-white rounded-xl p-6 text-center">
                    <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1494790108755-2616b612b786?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=687&q=80" alt="Jane Smith" class="w-full h-full object-cover">
                    </div>
                    <h3 class="text-xl font-semibold mb-1">Jane Smith</h3>
                    <p class="text-green-600 mb-3">Operations Manager</p>
                    <p class="text-gray-600 text-sm">
                        Jane ensures our delivery operations run smoothly and our customers receive their orders on time.
                    </p>
                </div>
                
                <div class="team-card bg-white rounded-xl p-6 text-center">
                    <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80" alt="David Brown" class="w-full h-full object-cover">
                    </div>
                    <h3 class="text-xl font-semibold mb-1">David Brown</h3>
                    <p class="text-green-600 mb-3">Head of Technology</p>
                    <p class="text-gray-600 text-sm">
                        David leads our tech team in developing the AI-powered platform that makes shopping with TUMA seamless.
                    </p>
                </div>
                
                <div class="team-card bg-white rounded-xl p-6 text-center">
                    <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80" alt="Sarah Johnson" class="w-full h-full object-cover">
                    </div>
                    <h3 class="text-xl font-semibold mb-1">Sarah Johnson</h3>
                    <p class="text-green-600 mb-3">Customer Experience Lead</p>
                    <p class="text-gray-600 text-sm">
                        Sarah ensures every customer has an exceptional experience with TUMA from start to finish.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Community Impact -->
    <section class="py-20 bg-green-600 text-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-3xl md:text-4xl font-bold mb-6">Our Community Impact</h2>
                    <p class="text-green-100 mb-6 text-lg">
                        At TUMA, we're more than just a delivery service - we're an active member of the Windhoek community. We're committed to making a positive impact through our business practices and community initiatives.
                    </p>
                    <div class="grid grid-cols-2 gap-6">
                        <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 text-center">
                            <div class="text-3xl font-bold mb-2">40+</div>
                            <div class="text-green-200">Local Partners</div>
                        </div>
                        <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 text-center">
                            <div class="text-3xl font-bold mb-2">15+</div>
                            <div class="text-green-200">Jobs Created</div>
                        </div>
                    </div>
                </div>
                <div>
                    <img src="https://images.unsplash.com/photo-1559027615-cd4628902d4a?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1174&q=80" alt="Community Impact" class="w-full h-auto rounded-2xl shadow-lg">
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="bg-gradient-to-r from-green-600 to-green-700 rounded-2xl p-8 md:p-12 text-center text-white">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Ready to Experience TUMA?</h2>
                <p class="text-green-100 text-xl mb-8 max-w-2xl mx-auto">
                    Join our growing community of satisfied customers in Windhoek who trust TUMA for their grocery delivery needs.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="shop.php" class="bg-white text-green-600 px-8 py-4 rounded-lg font-semibold text-lg hover:bg-green-50 transition-colors">
                        <i class="fas fa-shopping-bag mr-2"></i> Start Shopping Now
                    </a>
                    <a href="contact.php" class="border-2 border-white text-white px-8 py-4 rounded-lg font-semibold text-lg hover:bg-white hover:text-green-600 transition-colors">
                        <i class="fas fa-question-circle mr-2"></i> Contact Us
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white pt-12 pb-8">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-10 h-10 bg-green-600 rounded-full flex items-center justify-center text-white font-bold">TM</div>
                        <span style="color: #16a34a; font-weight: 700; font-size: 1.25rem;">TUMA</span>
                    </div>
                    <p class="text-gray-400 mb-4">
                        Fresh groceries delivered to your doorstep in Windhoek and surrounding areas.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="index.php" class="hover:text-white transition-colors">Home</a></li>
                        <li><a href="shop.php" class="hover:text-white transition-colors">Shop</a></li>
                        <li><a href="about.php" class="hover:text-white transition-colors">About Us</a></li>
                        <li><a href="contact.php" class="hover:text-white transition-colors">Contact</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold mb-4">Customer Service</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white transition-colors">Delivery Information</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Returns & Refunds</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Privacy Policy</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Terms & Conditions</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold mb-4">Contact Info</h4>
                    <div class="space-y-2 text-gray-400">
                        <p class="flex items-center gap-2">
                            <i class="fas fa-phone w-4"></i>
                            <span>+264 61 123 4567</span>
                        </p>
                        <p class="flex items-center gap-2">
                            <i class="fas fa-envelope w-4"></i>
                            <span>info@tuma.com.na</span>
                        </p>
                        <p class="flex items-center gap-2">
                            <i class="fas fa-map-marker-alt w-4"></i>
                            <span>Windhoek, Namibia</span>
                        </p>
                        <p class="flex items-center gap-2">
                            <i class="fas fa-clock w-4"></i>
                            <span>Mon-Sun: 7AM - 10PM</span>
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-gray-700 pt-8 text-center text-gray-400">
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
            document.getElementById('mobileMenuButton').addEventListener('click', function() {
                document.getElementById('mobileMenu').classList.toggle('hidden');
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
            const totalItems = cart.reduce((total, item) => total + item.quantity, 0);
            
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