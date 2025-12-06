<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us | TUMA Grocery Delivery</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Contact TUMA Grocery Delivery - Get in touch with our team for any questions or support.">
    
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
    
    /* Contact Page Specific Styles */
    .contact-hero {
        background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
        color: white;
    }
    
    .contact-card {
        background: white;
        border-radius: 1rem;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }
    
    .contact-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
    }
    
    .form-group {
        margin-bottom: 1.5rem;
    }
    
    .form-label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 600;
        color: #374151;
    }
    
    .form-input {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 2px solid #e5e7eb;
        border-radius: 0.5rem;
        font-size: 1rem;
        transition: all 0.2s;
    }
    
    .form-input:focus {
        outline: none;
        border-color: #16a34a;
        box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.1);
    }
    
    .form-textarea {
        min-height: 120px;
        resize: vertical;
    }
    
    .contact-info-item {
        display: flex;
        align-items: flex-start;
        margin-bottom: 1.5rem;
        padding: 1rem;
        background: #f8fafc;
        border-radius: 0.75rem;
        transition: all 0.3s ease;
    }
    
    .contact-info-item:hover {
        background: #f0fdf4;
        transform: translateX(5px);
    }
    
    .contact-icon {
        width: 50px;
        height: 50px;
        background: #16a34a;
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1rem;
        flex-shrink: 0;
    }
    
    .alert {
        padding: 1rem;
        border-radius: 0.5rem;
        margin-bottom: 1.5rem;
        border: 1px solid transparent;
    }
    
    .alert-success {
        background: #f0fdf4;
        color: #15803d;
        border-color: #bbf7d0;
    }
    
    .alert-error {
        background: #fef2f2;
        color: #dc2626;
        border-color: #fecaca;
    }
    
    .alert-warning {
        background: #fffbeb;
        color: #d97706;
        border-color: #fed7aa;
    }
    
    /* Floating Cart */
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

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .container {
            padding-left: 1rem;
            padding-right: 1rem;
        }
        
        .contact-hero {
            padding: 2rem 1rem !important;
        }
        
        .contact-info-item {
            padding: 0.75rem;
        }
        
        .contact-icon {
            width: 40px;
            height: 40px;
            margin-right: 0.75rem;
        }
    }

    /* Improved touch targets */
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
    
    .status-indicator {
        display: inline-flex;
        align-items: center;
        padding: 0.5rem 1rem;
        border-radius: 2rem;
        font-size: 0.875rem;
        font-weight: 600;
        margin-bottom: 1rem;
    }
    
    .status-connected {
        background: #f0fdf4;
        color: #15803d;
        border: 1px solid #bbf7d0;
    }
    
    .status-testing {
        background: #fef3c7;
        color: #d97706;
        border: 1px solid #fcd34d;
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
                    <span style="color: #16a34a; font-weight: 800; font-size: 1.25rem;">TUMA</span>
                    <p class="text-gray-600 text-xs md:text-sm -mt-1">Grocery Delivery</p>
                </div>
            </a>

            <!-- Desktop Links -->
            <div class="hidden md:flex space-x-8 items-center">
                <a href="index.php" class="text-gray-700 hover:text-green-600 transition-colors">Home</a>
                <a href="shop.php" class="text-gray-700 hover:text-green-600 transition-colors">Shop</a>
                <a href="about.php" class="text-gray-700 hover:text-green-600 transition-colors">About</a>
                <a href="contact.php" class="text-green-600 font-semibold border-b-2 border-green-600 pb-1">Contact</a>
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
            <a href="index.php" class="block px-6 py-3 text-gray-700 hover:text-green-600 hover:bg-gray-50">Home</a>
            <a href="shop.php" class="block px-6 py-3 text-gray-700 hover:text-green-600 hover:bg-gray-50">Shop</a>
            <a href="about.php" class="block px-6 py-3 text-gray-700 hover:text-green-600 hover:bg-gray-50">About</a>
            <a href="contact.php" class="block px-6 py-3 text-green-600 font-semibold border-l-4 border-green-600 bg-green-50">Contact</a>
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

    <!-- Contact Hero Section -->
    <section class="contact-hero py-12 md:py-16">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold mb-4">Get In Touch</h1>
            <p class="text-xl md:text-2xl text-white/90 max-w-2xl mx-auto">
                We're here to help! Contact us with any questions about our grocery delivery service.
            </p>
        </div>
    </section>

    <!-- Contact Form & Information -->
    <section class="py-12 md:py-16 bg-white">
        <div class="container mx-auto px-4">
            <!-- Connection Status -->
            <div class="text-center mb-8">
                <?php if ($sheets_connection_status): ?>
                    <div class="status-indicator status-connected inline-flex">
                        <i class="fas fa-check-circle mr-2"></i>
                        Google Sheets Integration Active
                    </div>
                    <p class="text-gray-600 text-sm mt-2">All contact form submissions are automatically saved to our system</p>
                <?php else: ?>
                    <div class="status-indicator status-testing inline-flex">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        Google Sheets Connection Testing
                    </div>
                    <p class="text-gray-600 text-sm mt-2">Submissions will be saved locally and synced later</p>
                <?php endif; ?>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 md:gap-12">
                <!-- Contact Form -->
                <div class="contact-card p-6 md:p-8">
                    <h2 class="text-2xl md:text-3xl font-bold mb-6 text-gray-800">Send us a Message</h2>
                    
                    <?php if ($contact_message): ?>
                        <div class="alert alert-<?php echo $contact_status; ?>">
                            <?php echo $contact_message; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="contact.php" id="contactForm">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="form-group">
                                <label for="name" class="form-label">Full Name *</label>
                                <input type="text" id="name" name="name" class="form-input" 
                                       value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" 
                                       required>
                            </div>
                            
                            <div class="form-group">
                                <label for="email" class="form-label">Email Address *</label>
                                <input type="email" id="email" name="email" class="form-input" 
                                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                                       required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" id="phone" name="phone" class="form-input" 
                                   value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="subject" class="form-label">Subject *</label>
                            <select id="subject" name="subject" class="form-input" required>
                                <option value="">Select a subject</option>
                                <option value="General Inquiry" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'General Inquiry') ? 'selected' : ''; ?>>General Inquiry</option>
                                <option value="Delivery Support" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Delivery Support') ? 'selected' : ''; ?>>Delivery Support</option>
                                <option value="Product Quality" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Product Quality') ? 'selected' : ''; ?>>Product Quality</option>
                                <option value="Account Help" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Account Help') ? 'selected' : ''; ?>>Account Help</option>
                                <option value="Partnership" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Partnership') ? 'selected' : ''; ?>>Partnership</option>
                                <option value="Other" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="message" class="form-label">Message *</label>
                            <textarea id="message" name="message" class="form-input form-textarea" required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                        </div>
                        
                        <button type="submit" name="contact_submit" class="btn-primary w-full" id="submitBtn">
                            <i class="fas fa-paper-plane mr-2"></i> Send Message
                        </button>
                    </form>
                </div>
                
                <!-- Contact Information -->
                <div class="space-y-6">
                    <div class="contact-card p-6 md:p-8">
                        <h2 class="text-2xl md:text-3xl font-bold mb-6 text-gray-800">Contact Information</h2>
                        
                        <div class="space-y-4">
                            <div class="contact-info-item">
                                <div class="contact-icon">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-800">Phone</h3>
                                    <p class="text-gray-600">+264 61 123 4567</p>
                                    <p class="text-sm text-gray-500">Mon-Sun: 7AM - 10PM</p>
                                </div>
                            </div>
                            
                            <div class="contact-info-item">
                                <div class="contact-icon">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-800">Email</h3>
                                    <p class="text-gray-600">info@tuma.com.na</p>
                                    <p class="text-sm text-gray-500">We'll respond within 24 hours</p>
                                </div>
                            </div>
                            
                            <div class="contact-info-item">
                                <div class="contact-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-800">Address</h3>
                                    <p class="text-gray-600">Windhoek, Namibia</p>
                                    <p class="text-sm text-gray-500">Serving Windhoek and surrounding areas</p>
                                </div>
                            </div>
                            
                            <div class="contact-info-item">
                                <div class="contact-icon">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-800">Business Hours</h3>
                                    <p class="text-gray-600">Monday - Sunday</p>
                                    <p class="text-sm text-gray-500">7:00 AM - 10:00 PM</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- FAQ Section -->
                    <div class="contact-card p-6 md:p-8">
                        <h2 class="text-2xl font-bold mb-4 text-gray-800">Quick Help</h2>
                        <div class="space-y-3">
                            <div class="border-b border-gray-200 pb-3">
                                <h3 class="font-semibold text-gray-800">How fast is delivery?</h3>
                                <p class="text-gray-600 text-sm">We offer same-day delivery for orders placed before 6 PM.</p>
                            </div>
                            <div class="border-b border-gray-200 pb-3">
                                <h3 class="font-semibold text-gray-800">What areas do you serve?</h3>
                                <p class="text-gray-600 text-sm">Currently serving Windhoek and surrounding suburbs.</p>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800">Can I modify my order?</h3>
                                <p class="text-gray-600 text-sm">Yes, you can modify your order up to 1 hour after placement.</p>
                            </div>
                        </div>
                    </div>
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
                        <span style="color: #16a34a; font-weight: 700; font-size: 1.125rem;">TUMA</span>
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
            
            // Form submission handling
            const contactForm = document.getElementById('contactForm');
            if (contactForm) {
                contactForm.addEventListener('submit', function() {
                    const submitBtn = document.getElementById('submitBtn');
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Saving to Google Sheets...';
                    submitBtn.disabled = true;
                    
                    // Add a small delay to show the loading state
                    setTimeout(() => {
                        this.submit();
                    }, 500);
                });
            }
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
    </script>
</body>
</html>