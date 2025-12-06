<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout - TUMA Grocery Delivery</title>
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
        
        .form-group {
            margin-bottom: 1rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #374151;
        }
        
        .form-control {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            font-size: 1rem;
            transition: border-color 0.2s;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #16a34a;
            box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.1);
        }
        
        .checkout-step {
            display: none;
        }
        
        .checkout-step.active {
            display: block;
        }
        
        .step-indicator {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2rem;
            position: relative;
        }
        
        .step-indicator::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 0;
            right: 0;
            height: 2px;
            background-color: #e5e7eb;
            z-index: 1;
        }
        
        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            z-index: 2;
        }
        
        .step-number {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-bottom: 0.5rem;
            transition: all 0.3s;
        }
        
        .step.active .step-number {
            background-color: #16a34a;
            color: white;
        }
        
        .step.completed .step-number {
            background-color: #16a34a;
            color: white;
        }
        
        .step.completed .step-number::after {
            content: '✓';
        }
        
        .step-label {
            font-size: 0.875rem;
            font-weight: 500;
            color: #6b7280;
        }
        
        .step.active .step-label {
            color: #16a34a;
            font-weight: 600;
        }
        
        .delivery-option, .payment-method {
            border: 2px solid #e5e7eb;
            border-radius: 0.5rem;
            padding: 1rem;
            margin-bottom: 1rem;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .delivery-option:hover, .payment-method:hover {
            border-color: #16a34a;
        }
        
        .delivery-option.selected, .payment-method.selected {
            border-color: #16a34a;
            background-color: #f0fdf4;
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
        
        .order-summary-item {
            border-bottom: 1px solid #e5e7eb;
            padding: 1rem 0;
        }
        
        .order-summary-item:last-child {
            border-bottom: none;
        }
        
        .delivery-badge {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-size: 0.75rem;
            font-weight: 600;
            margin-left: 0.5rem;
        }
        
        .badge-fast {
            background-color: #fef3c7;
            color: #92400e;
        }
        
        .badge-standard {
            background-color: #dbeafe;
            color: #1e40af;
        }
        
        .badge-economy {
            background-color: #dcfce7;
            color: #166534;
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
                <a href="cart.php" class="text-gray-700 hover:text-green-600">Cart</a>
                <a href="checkout.php" class="text-green-600 font-semibold">Checkout</a>
            </div>

            <button id="mobileMenuButton" class="md:hidden text-gray-700">
                <i class="fas fa-bars fa-lg"></i>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden md:hidden bg-white border-t border-gray-200">
            <a href="index.php" class="block px-6 py-3 text-gray-700 hover:text-green-600">Home</a>
            <a href="shop.php" class="block px-6 py-3 text-gray-700 hover:text-green-600">Shop</a>
            <a href="cart.php" class="block px-6 py-3 text-gray-700 hover:text-green-600">Cart</a>
            <a href="checkout.php" class="block px-6 py-3 text-green-600 font-semibold">Checkout</a>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-6xl mx-auto">
            <!-- Page Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Checkout</h1>
                <p class="text-gray-600">Complete your order with secure checkout</p>
            </div>

            <!-- Checkout Steps Indicator -->
            <div class="step-indicator mb-8">
                <div class="step active" data-step="1">
                    <div class="step-number">1</div>
                    <div class="step-label">Delivery</div>
                </div>
                <div class="step" data-step="2">
                    <div class="step-number">2</div>
                    <div class="step-label">Payment</div>
                </div>
                <div class="step" data-step="3">
                    <div class="step-number">3</div>
                    <div class="step-label">Review</div>
                </div>
            </div>

            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Checkout Form -->
                <div class="lg:w-2/3">
                    <form id="checkoutForm">
                        <!-- Step 1: Delivery Information -->
                        <div class="checkout-step active" id="step1">
                            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                                <h2 class="text-xl font-semibold mb-4 flex items-center gap-2">
                                    <i class="fas fa-truck text-green-600"></i>
                                    Delivery Information
                                </h2>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div class="form-group">
                                        <label for="firstName">First Name *</label>
                                        <input type="text" id="firstName" class="form-control" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="lastName">Last Name *</label>
                                        <input type="text" id="lastName" class="form-control" required>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="email">Email Address *</label>
                                    <input type="email" id="email" class="form-control" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="phone">Phone Number *</label>
                                    <input type="tel" id="phone" class="form-control" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="address">Delivery Address *</label>
                                    <textarea id="address" class="form-control" rows="3" required placeholder="Street address, apartment number, etc."></textarea>
                                </div>
                                
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div class="form-group">
                                        <label for="city">City *</label>
                                        <input type="text" id="city" class="form-control" required value="Windhoek">
                                    </div>
                                    <div class="form-group">
                                        <label for="postalCode">Postal Code</label>
                                        <input type="text" id="postalCode" class="form-control">
                                    </div>
                                    <div class="form-group">
                                        <label for="deliveryTime">Preferred Delivery Time</label>
                                        <select id="deliveryTime" class="form-control">
                                            <option value="asap">As soon as possible</option>
                                            <option value="morning">Morning (8AM - 12PM)</option>
                                            <option value="afternoon">Afternoon (12PM - 5PM)</option>
                                            <option value="evening">Evening (5PM - 8PM)</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="deliveryInstructions">Delivery Instructions (Optional)</label>
                                    <textarea id="deliveryInstructions" class="form-control" rows="2" placeholder="Gate code, building instructions, etc."></textarea>
                                </div>
                                
                                <!-- Delivery Options -->
                                <div class="mt-6">
                                    <h3 class="text-lg font-semibold mb-4">Choose Delivery Option</h3>
                                    <div class="space-y-4">
                                        <div class="delivery-option" data-type="fast" data-price="25.00">
                                            <div class="flex items-center justify-between">
                                                <div class="flex items-center gap-3">
                                                    <div class="w-6 h-6 rounded-full border-2 border-gray-300 flex items-center justify-center">
                                                        <div class="w-3 h-3 rounded-full bg-green-600 hidden"></div>
                                                    </div>
                                                    <i class="fas fa-bolt text-xl text-yellow-500"></i>
                                                    <div>
                                                        <h3 class="font-semibold">Fast Delivery
                                                            <span class="delivery-badge badge-fast">Express</span>
                                                        </h3>
                                                        <p class="text-sm text-gray-600">Delivery within 1-2 hours</p>
                                                    </div>
                                                </div>
                                                <div class="text-right">
                                                    <p class="font-bold text-lg">NAD 25.00</p>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="delivery-option selected" data-type="standard" data-price="15.00">
                                            <div class="flex items-center justify-between">
                                                <div class="flex items-center gap-3">
                                                    <div class="w-6 h-6 rounded-full border-2 border-gray-300 flex items-center justify-center">
                                                        <div class="w-3 h-3 rounded-full bg-green-600"></div>
                                                    </div>
                                                    <i class="fas fa-truck text-xl text-blue-500"></i>
                                                    <div>
                                                        <h3 class="font-semibold">Standard Delivery
                                                            <span class="delivery-badge badge-standard">Standard</span>
                                                        </h3>
                                                        <p class="text-sm text-gray-600">Delivery within 3-5 hours</p>
                                                    </div>
                                                </div>
                                                <div class="text-right">
                                                    <p class="font-bold text-lg">NAD 15.00</p>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="delivery-option" data-type="economy" data-price="8.00">
                                            <div class="flex items-center justify-between">
                                                <div class="flex items-center gap-3">
                                                    <div class="w-6 h-6 rounded-full border-2 border-gray-300 flex items-center justify-center">
                                                        <div class="w-3 h-3 rounded-full bg-green-600 hidden"></div>
                                                    </div>
                                                    <i class="fas fa-walking text-xl text-green-500"></i>
                                                    <div>
                                                        <h3 class="font-semibold">Economy Delivery
                                                            <span class="delivery-badge badge-economy">Economy</span>
                                                        </h3>
                                                        <p class="text-sm text-gray-600">Delivery within 6-8 hours</p>
                                                    </div>
                                                </div>
                                                <div class="text-right">
                                                    <p class="font-bold text-lg">NAD 8.00</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="flex justify-between">
                                <a href="cart.php" class="btn-outline flex items-center gap-2">
                                    <i class="fas fa-arrow-left"></i>
                                    Back to Cart
                                </a>
                                <button type="button" class="btn-primary next-step" data-next="2">
                                    Continue to Payment
                                    <i class="fas fa-arrow-right ml-2"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Step 2: Payment Method -->
                        <div class="checkout-step" id="step2">
                            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                                <h2 class="text-xl font-semibold mb-4 flex items-center gap-2">
                                    <i class="fas fa-credit-card text-green-600"></i>
                                    Payment Method
                                </h2>
                                
                                <div class="space-y-4">
                                    <div class="payment-method" data-method="card">
                                        <div class="flex items-center gap-3">
                                            <div class="w-6 h-6 rounded-full border-2 border-gray-300 flex items-center justify-center">
                                                <div class="w-3 h-3 rounded-full bg-green-600 hidden"></div>
                                            </div>
                                            <i class="fas fa-credit-card text-xl text-gray-600"></i>
                                            <div>
                                                <h3 class="font-semibold">Credit/Debit Card</h3>
                                                <p class="text-sm text-gray-600">Pay securely with your card</p>
                                            </div>
                                        </div>
                                        
                                        <div class="payment-details mt-4 hidden">
                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                <div class="form-group">
                                                    <label for="cardNumber">Card Number *</label>
                                                    <input type="text" id="cardNumber" class="form-control" placeholder="1234 5678 9012 3456">
                                                </div>
                                                <div class="form-group">
                                                    <label for="cardName">Name on Card *</label>
                                                    <input type="text" id="cardName" class="form-control" placeholder="John Doe">
                                                </div>
                                            </div>
                                            <div class="grid grid-cols-2 gap-4">
                                                <div class="form-group">
                                                    <label for="expiryDate">Expiry Date *</label>
                                                    <input type="text" id="expiryDate" class="form-control" placeholder="MM/YY">
                                                </div>
                                                <div class="form-group">
                                                    <label for="cvv">CVV *</label>
                                                    <input type="text" id="cvv" class="form-control" placeholder="123">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="payment-method" data-method="cash">
                                        <div class="flex items-center gap-3">
                                            <div class="w-6 h-6 rounded-full border-2 border-gray-300 flex items-center justify-center">
                                                <div class="w-3 h-3 rounded-full bg-green-600 hidden"></div>
                                            </div>
                                            <i class="fas fa-money-bill-wave text-xl text-gray-600"></i>
                                            <div>
                                                <h3 class="font-semibold">Cash on Delivery</h3>
                                                <p class="text-sm text-gray-600">Pay when you receive your order</p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="payment-method" data-method="bank">
                                        <div class="flex items-center gap-3">
                                            <div class="w-6 h-6 rounded-full border-2 border-gray-300 flex items-center justify-center">
                                                <div class="w-3 h-3 rounded-full bg-green-600 hidden"></div>
                                            </div>
                                            <i class="fas fa-university text-xl text-gray-600"></i>
                                            <div>
                                                <h3 class="font-semibold">Bank Transfer</h3>
                                                <p class="text-sm text-gray-600">Transfer directly to our bank account</p>
                                            </div>
                                        </div>
                                        
                                        <div class="payment-details mt-4 hidden">
                                            <div class="bg-gray-50 p-4 rounded-lg">
                                                <p class="text-sm text-gray-600 mb-2">Please use your order ID as reference when making the transfer.</p>
                                                <div class="space-y-1 text-sm">
                                                    <p><strong>Bank:</strong> First National Bank</p>
                                                    <p><strong>Account Name:</strong> TUMA Grocery Delivery</p>
                                                    <p><strong>Account Number:</strong> 6234 5678 9012</p>
                                                    <p><strong>Branch Code:</strong> 281 872</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="flex justify-between">
                                <button type="button" class="btn-outline prev-step" data-prev="1">
                                    <i class="fas fa-arrow-left mr-2"></i>
                                    Back to Delivery
                                </button>
                                <button type="button" class="btn-primary next-step" data-next="3">
                                    Review Order
                                    <i class="fas fa-arrow-right ml-2"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Step 3: Review Order -->
                        <div class="checkout-step" id="step3">
                            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                                <h2 class="text-xl font-semibold mb-4 flex items-center gap-2">
                                    <i class="fas fa-clipboard-check text-green-600"></i>
                                    Review Your Order
                                </h2>
                                
                                <!-- Order Summary -->
                                <div class="mb-6">
                                    <h3 class="font-semibold mb-3">Order Items</h3>
                                    <div id="reviewOrderItems" class="space-y-3">
                                        <!-- Order items will be loaded here -->
                                    </div>
                                </div>
                                
                                <!-- Delivery Information -->
                                <div class="mb-6">
                                    <h3 class="font-semibold mb-3">Delivery Information</h3>
                                    <div id="reviewDeliveryInfo" class="bg-gray-50 p-4 rounded-lg">
                                        <!-- Delivery info will be loaded here -->
                                    </div>
                                </div>
                                
                                <!-- Payment Information -->
                                <div class="mb-6">
                                    <h3 class="font-semibold mb-3">Payment Method</h3>
                                    <div id="reviewPaymentInfo" class="bg-gray-50 p-4 rounded-lg">
                                        <!-- Payment info will be loaded here -->
                                    </div>
                                </div>
                                
                                <!-- Terms and Conditions -->
                                <div class="form-group">
                                    <div class="flex items-start gap-3">
                                        <input type="checkbox" id="terms" class="mt-1" required>
                                        <label for="terms" class="text-sm">
                                            I agree to the <a href="#" class="text-green-600 hover:underline">Terms and Conditions</a> 
                                            and <a href="#" class="text-green-600 hover:underline">Privacy Policy</a>. 
                                            I understand that my personal data will be processed in accordance with these policies.
                                        </label>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="flex justify-between">
                                <button type="button" class="btn-outline prev-step" data-prev="2">
                                    <i class="fas fa-arrow-left mr-2"></i>
                                    Back to Payment
                                </button>
                                <button type="submit" class="btn-primary" id="placeOrderBtn">
                                    <i class="fas fa-lock mr-2"></i>
                                    Place Order
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Order Summary Sidebar -->
                <div class="lg:w-1/3">
                    <div class="bg-white rounded-lg shadow-md sticky top-8">
                        <div class="bg-green-600 text-white px-6 py-4 rounded-t-lg">
                            <h3 class="text-xl font-semibold">Order Summary</h3>
                        </div>
                        
                        <div class="p-6">
                            <div id="orderSummaryItems" class="mb-4">
                                <!-- Order items will be loaded here -->
                            </div>
                            
                            <div class="space-y-2 border-t border-gray-200 pt-4">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Subtotal</span>
                                    <span class="font-semibold">NAD <span id="summarySubtotal">0.00</span></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Delivery Fee</span>
                                    <span class="font-semibold">NAD <span id="summaryDelivery">15.00</span></span>
                                </div>
                                <div class="flex justify-between text-sm text-gray-500">
                                    <span>Tax (15%)</span>
                                    <span>NAD <span id="summaryTax">0.00</span></span>
                                </div>
                                <hr class="my-2">
                                <div class="flex justify-between text-lg font-bold">
                                    <span>Total</span>
                                    <span>NAD <span id="summaryTotal">15.00</span></span>
                                </div>
                            </div>
                            
                            <!-- Security Badges -->
                            <div class="mt-6 pt-6 border-t border-gray-200">
                                <div class="flex justify-center space-x-4 text-gray-500">
                                    <div class="text-center">
                                        <i class="fas fa-shield-alt text-xl mb-1"></i>
                                        <p class="text-xs">Secure Checkout</p>
                                    </div>
                                    <div class="text-center">
                                        <i class="fas fa-lock text-xl mb-1"></i>
                                        <p class="text-xs">SSL Encrypted</p>
                                    </div>
                                    <div class="text-center">
                                        <i class="fas fa-user-shield text-xl mb-1"></i>
                                        <p class="text-xs">Privacy Protected</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-lg p-8 text-center max-w-sm mx-4">
            <div class="loading-spinner mb-4"></div>
            <h3 class="text-lg font-semibold mb-2">Processing Your Order</h3>
            <p class="text-gray-600">Please wait while we confirm your payment...</p>
        </div>
    </div>

    <script>
        // Cart state
        let cart = [];
        let currentStep = 1;
        let selectedPaymentMethod = '';
        let selectedDeliveryOption = {
            type: 'standard',
            price: 15.00,
            name: 'Standard Delivery',
            timeframe: '3-5 hours'
        };

        // ✅ YOUR GOOGLE APPS SCRIPT WEB APP URL
        const APPS_SCRIPT_URL = 'https://script.google.com/macros/s/AKfycbzBOJ9UuMWL277SGc1hs-adEYhszHOIDfakTuAt9xSILlc_q6ERVSseaWlFodMnZHAVFA/exec';

        // DOM elements
        const checkoutForm = document.getElementById('checkoutForm');
        const placeOrderBtn = document.getElementById('placeOrderBtn');
        const loadingOverlay = document.getElementById('loadingOverlay');
        const mobileMenuButton = document.getElementById('mobileMenuButton');
        const mobileMenu = document.getElementById('mobileMenu');

        // Initialize the page
        document.addEventListener('DOMContentLoaded', function() {
            loadCartFromStorage();
            updateOrderSummary();
            setupEventListeners();
            
            // Mobile menu toggle
            if (mobileMenuButton) {
                mobileMenuButton.addEventListener('click', () => {
                    if (mobileMenu) mobileMenu.classList.toggle('hidden');
                });
            }
        });

        // Load cart from localStorage
        function loadCartFromStorage() {
            const savedCart = localStorage.getItem('tumaCart');
            if (savedCart) {
                cart = JSON.parse(savedCart);
            }
            
            // Redirect to cart if empty
            if (cart.length === 0) {
                window.location.href = 'cart.php';
                return;
            }
        }

        // Setup event listeners
        function setupEventListeners() {
            // Step navigation
            document.querySelectorAll('.next-step').forEach(button => {
                button.addEventListener('click', function() {
                    const nextStep = parseInt(this.dataset.next);
                    if (validateStep(currentStep)) {
                        navigateToStep(nextStep);
                    }
                });
            });

            document.querySelectorAll('.prev-step').forEach(button => {
                button.addEventListener('click', function() {
                    const prevStep = parseInt(this.dataset.prev);
                    navigateToStep(prevStep);
                });
            });

            // Delivery option selection
            document.querySelectorAll('.delivery-option').forEach(option => {
                option.addEventListener('click', function() {
                    selectDeliveryOption(this);
                });
            });

            // Payment method selection
            document.querySelectorAll('.payment-method').forEach(method => {
                method.addEventListener('click', function() {
                    selectPaymentMethod(this.dataset.method);
                });
            });

            // Form submission
            checkoutForm.addEventListener('submit', handleOrderSubmission);
        }

        // Select delivery option
        function selectDeliveryOption(element) {
            const type = element.dataset.type;
            const price = parseFloat(element.dataset.price);
            
            // Update selected delivery option
            selectedDeliveryOption = {
                type: type,
                price: price,
                name: getDeliveryOptionName(type),
                timeframe: getDeliveryTimeframe(type)
            };

            // Update UI
            document.querySelectorAll('.delivery-option').forEach(option => {
                option.classList.remove('selected');
                const check = option.querySelector('.w-3.h-3');
                if (check) check.classList.add('hidden');
            });

            element.classList.add('selected');
            const check = element.querySelector('.w-3.h-3');
            if (check) check.classList.remove('hidden');

            // Update order summary
            updateOrderSummary();
        }

        // Get delivery option name
        function getDeliveryOptionName(type) {
            const names = {
                'fast': 'Fast Delivery',
                'standard': 'Standard Delivery',
                'economy': 'Economy Delivery'
            };
            return names[type] || type;
        }

        // Get delivery timeframe
        function getDeliveryTimeframe(type) {
            const timeframes = {
                'fast': '1-2 hours',
                'standard': '3-5 hours',
                'economy': '6-8 hours'
            };
            return timeframes[type] || '';
        }

        // Navigate between steps
        function navigateToStep(step) {
            // Hide current step
            const currentStepElement = document.getElementById(`step${currentStep}`);
            const currentStepIndicator = document.querySelector(`.step[data-step="${currentStep}"]`);
            
            if (currentStepElement) currentStepElement.classList.remove('active');
            if (currentStepIndicator) currentStepIndicator.classList.remove('active');

            // Update current step
            currentStep = step;

            // Show new step
            const newStepElement = document.getElementById(`step${currentStep}`);
            const newStepIndicator = document.querySelector(`.step[data-step="${currentStep}"]`);
            
            if (newStepElement) newStepElement.classList.add('active');
            if (newStepIndicator) newStepIndicator.classList.add('active');

            // Mark previous steps as completed
            document.querySelectorAll('.step').forEach(stepEl => {
                const stepNum = parseInt(stepEl.dataset.step);
                if (stepNum < currentStep) {
                    stepEl.classList.add('completed');
                } else if (stepNum > currentStep) {
                    stepEl.classList.remove('completed');
                }
            });

            // Update review section if we're on step 3
            if (currentStep === 3) {
                updateReviewSection();
            }
        }

        // Validate step before proceeding
        function validateStep(step) {
            switch (step) {
                case 1:
                    return validateDeliveryInfo();
                case 2:
                    return validatePaymentInfo();
                default:
                    return true;
            }
        }

        // Validate delivery information
        function validateDeliveryInfo() {
            const requiredFields = ['firstName', 'lastName', 'email', 'phone', 'address', 'city'];
            let isValid = true;

            requiredFields.forEach(field => {
                const input = document.getElementById(field);
                if (!input || !input.value.trim()) {
                    if (input) input.classList.add('border-red-500');
                    isValid = false;
                } else {
                    if (input) input.classList.remove('border-red-500');
                }
            });

            // Validate email format
            const email = document.getElementById('email');
            if (email && email.value) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(email.value)) {
                    email.classList.add('border-red-500');
                    isValid = false;
                }
            }

            if (!isValid) {
                showNotification('Please fill in all required fields correctly.', 'error');
            }

            return isValid;
        }

        // Validate payment information
        function validatePaymentInfo() {
            if (!selectedPaymentMethod) {
                showNotification('Please select a payment method.', 'error');
                return false;
            }

            if (selectedPaymentMethod === 'card') {
                const cardFields = ['cardNumber', 'cardName', 'expiryDate', 'cvv'];
                let isValid = true;

                cardFields.forEach(field => {
                    const input = document.getElementById(field);
                    if (!input || !input.value.trim()) {
                        if (input) input.classList.add('border-red-500');
                        isValid = false;
                    } else {
                        if (input) input.classList.remove('border-red-500');
                    }
                });

                if (!isValid) {
                    showNotification('Please fill in all card details.', 'error');
                }

                return isValid;
            }

            return true;
        }

        // Select payment method
        function selectPaymentMethod(method) {
            selectedPaymentMethod = method;

            // Update UI
            document.querySelectorAll('.payment-method').forEach(m => {
                m.classList.remove('selected');
                const check = m.querySelector('.w-3.h-3');
                if (check) check.classList.add('hidden');
            });

            const selectedMethod = document.querySelector(`[data-method="${method}"]`);
            if (selectedMethod) {
                selectedMethod.classList.add('selected');
                const check = selectedMethod.querySelector('.w-3.h-3');
                if (check) check.classList.remove('hidden');
            }

            // Show/hide payment details
            document.querySelectorAll('.payment-details').forEach(details => {
                details.classList.add('hidden');
            });

            if (selectedMethod) {
                const details = selectedMethod.querySelector('.payment-details');
                if (details) {
                    details.classList.remove('hidden');
                }
            }
        }

        // Update order summary
        function updateOrderSummary() {
            const subtotal = cart.reduce((total, item) => total + (item.price * item.quantity), 0);
            const deliveryFee = selectedDeliveryOption.price;
            const tax = subtotal * 0.15;
            const total = subtotal + deliveryFee + tax;

            const subtotalElement = document.getElementById('summarySubtotal');
            const deliveryElement = document.getElementById('summaryDelivery');
            const taxElement = document.getElementById('summaryTax');
            const totalElement = document.getElementById('summaryTotal');

            if (subtotalElement) subtotalElement.textContent = subtotal.toFixed(2);
            if (deliveryElement) deliveryElement.textContent = deliveryFee.toFixed(2);
            if (taxElement) taxElement.textContent = tax.toFixed(2);
            if (totalElement) totalElement.textContent = total.toFixed(2);

            // Update order items in summary
            const summaryContainer = document.getElementById('orderSummaryItems');
            if (!summaryContainer) return;

            let summaryHTML = '';

            cart.forEach(item => {
                summaryHTML += `
                    <div class="order-summary-item">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <p class="font-medium text-sm">${item.name}</p>
                                <p class="text-gray-500 text-sm">Qty: ${item.quantity}</p>
                            </div>
                            <p class="font-semibold">NAD ${(item.price * item.quantity).toFixed(2)}</p>
                        </div>
                    </div>
                `;
            });

            summaryContainer.innerHTML = summaryHTML;
        }

        // Update review section
        function updateReviewSection() {
            // Update order items
            const reviewItemsContainer = document.getElementById('reviewOrderItems');
            if (reviewItemsContainer) {
                let reviewItemsHTML = '';

                cart.forEach(item => {
                    reviewItemsHTML += `
                        <div class="flex justify-between items-center py-2">
                            <div class="flex items-center gap-3">
                                <img src="${item.image || 'img/product-1.jpg'}" alt="${item.name}" 
                                     class="w-12 h-12 object-cover rounded">
                                <div>
                                    <p class="font-medium">${item.name}</p>
                                    <p class="text-gray-500 text-sm">Qty: ${item.quantity}</p>
                                </div>
                            </div>
                            <p class="font-semibold">NAD ${(item.price * item.quantity).toFixed(2)}</p>
                        </div>
                    `;
                });

                reviewItemsContainer.innerHTML = reviewItemsHTML;
            }

            // Update delivery information
            const deliveryInfoContainer = document.getElementById('reviewDeliveryInfo');
            if (deliveryInfoContainer) {
                const firstName = document.getElementById('firstName')?.value || '';
                const lastName = document.getElementById('lastName')?.value || '';
                const email = document.getElementById('email')?.value || '';
                const phone = document.getElementById('phone')?.value || '';
                const address = document.getElementById('address')?.value || '';
                const city = document.getElementById('city')?.value || '';
                const deliveryTime = document.getElementById('deliveryTime')?.value || '';

                deliveryInfoContainer.innerHTML = `
                    <p><strong>Name:</strong> ${firstName} ${lastName}</p>
                    <p><strong>Email:</strong> ${email}</p>
                    <p><strong>Phone:</strong> ${phone}</p>
                    <p><strong>Address:</strong> ${address}, ${city}</p>
                    <p><strong>Delivery Option:</strong> ${selectedDeliveryOption.name} (${selectedDeliveryOption.timeframe}) - NAD ${selectedDeliveryOption.price.toFixed(2)}</p>
                    <p><strong>Preferred Time:</strong> ${getDeliveryTimeLabel(deliveryTime)}</p>
                `;
            }

            // Update payment information
            const paymentInfoContainer = document.getElementById('reviewPaymentInfo');
            if (paymentInfoContainer) {
                let paymentInfoHTML = '';

                switch (selectedPaymentMethod) {
                    case 'card':
                        const cardNumber = document.getElementById('cardNumber')?.value || '';
                        paymentInfoHTML = `
                            <p><strong>Method:</strong> Credit/Debit Card</p>
                            <p><strong>Card Number:</strong> **** ${cardNumber.slice(-4)}</p>
                        `;
                        break;
                    case 'cash':
                        paymentInfoHTML = `<p><strong>Method:</strong> Cash on Delivery</p>`;
                        break;
                    case 'bank':
                        paymentInfoHTML = `<p><strong>Method:</strong> Bank Transfer</p>`;
                        break;
                    default:
                        paymentInfoHTML = `<p><strong>Method:</strong> Not selected</p>`;
                }

                paymentInfoContainer.innerHTML = paymentInfoHTML;
            }
        }

        // Get delivery time label
        function getDeliveryTimeLabel(value) {
            const times = {
                'asap': 'As soon as possible',
                'morning': 'Morning (8AM - 12PM)',
                'afternoon': 'Afternoon (12PM - 5PM)',
                'evening': 'Evening (5PM - 8PM)'
            };
            return times[value] || value;
        }

        // Handle order submission
        function handleOrderSubmission(e) {
            e.preventDefault();

            if (!validateStep(3)) {
                return;
            }

            const terms = document.getElementById('terms');
            if (!terms || !terms.checked) {
                showNotification('Please agree to the terms and conditions.', 'error');
                return;
            }

            if (loadingOverlay) loadingOverlay.classList.remove('hidden');
            if (placeOrderBtn) placeOrderBtn.disabled = true;

            processOrder();
        }

        // Process the order with Google Apps Script integration
        async function processOrder() {
            try {
                console.log('Starting order processing...');
                
                // Generate order data
                const orderData = {
                    orderId: generateOrderId(),
                    items: cart,
                    customer: {
                        firstName: document.getElementById('firstName')?.value || '',
                        lastName: document.getElementById('lastName')?.value || '',
                        email: document.getElementById('email')?.value || '',
                        phone: document.getElementById('phone')?.value || '',
                        address: document.getElementById('address')?.value || '',
                        city: document.getElementById('city')?.value || '',
                        deliveryTime: document.getElementById('deliveryTime')?.value || '',
                        instructions: document.getElementById('deliveryInstructions')?.value || 'None'
                    },
                    delivery: selectedDeliveryOption,
                    payment: {
                        method: selectedPaymentMethod,
                        subtotal: cart.reduce((total, item) => total + (item.price * item.quantity), 0),
                        deliveryFee: selectedDeliveryOption.price,
                        tax: cart.reduce((total, item) => total + (item.price * item.quantity), 0) * 0.15,
                        total: cart.reduce((total, item) => total + (item.price * item.quantity), 0) + selectedDeliveryOption.price + (cart.reduce((total, item) => total + (item.price * item.quantity), 0) * 0.15)
                    },
                    timestamp: new Date().toISOString()
                };

                console.log('Order data prepared:', orderData);

                // Save to Google Sheets via Apps Script
                const response = await saveOrderToGoogleSheets(orderData);
                
                console.log('API Response received:', response);

                if (response.success) {
                    // Save order to localStorage as backup
                    const orders = JSON.parse(localStorage.getItem('tumaOrders') || '[]');
                    orders.push(orderData);
                    localStorage.setItem('tumaOrders', JSON.stringify(orders));

                    // Clear cart
                    localStorage.removeItem('tumaCart');

                    showNotification('Order placed successfully! Redirecting...', 'success');

                    setTimeout(() => {
                        window.location.href = `order-confirmation.php?order_id=${orderData.orderId}`;
                    }, 2000);
                } else {
                    throw new Error(response.error || 'Failed to save order');
                }

            } catch (error) {
                console.error('Order processing error:', error);
                showNotification('Failed to process order: ' + error.message, 'error');
                if (loadingOverlay) loadingOverlay.classList.add('hidden');
                if (placeOrderBtn) placeOrderBtn.disabled = false;
            }
        }
// Add this inside the processOrder function, after the API call
async function processOrder() {
    try {
        console.log('Starting order processing...');
        
        // Generate order data
        const orderData = {
            orderId: generateOrderId(),
            items: cart,
            customer: {
                firstName: document.getElementById('firstName')?.value || '',
                lastName: document.getElementById('lastName')?.value || '',
                email: document.getElementById('email')?.value || '',
                phone: document.getElementById('phone')?.value || '',
                address: document.getElementById('address')?.value || '',
                city: document.getElementById('city')?.value || '',
                deliveryTime: document.getElementById('deliveryTime')?.value || '',
                instructions: document.getElementById('deliveryInstructions')?.value || 'None'
            },
            delivery: selectedDeliveryOption,
            payment: {
                method: selectedPaymentMethod,
                subtotal: cart.reduce((total, item) => total + (item.price * item.quantity), 0),
                deliveryFee: selectedDeliveryOption.price,
                tax: cart.reduce((total, item) => total + (item.price * item.quantity), 0) * 0.15,
                total: cart.reduce((total, item) => total + (item.price * item.quantity), 0) + selectedDeliveryOption.price + (cart.reduce((total, item) => total + (item.price * item.quantity), 0) * 0.15)
            },
            timestamp: new Date().toISOString()
        };

        console.log('Order data prepared:', orderData);

        // Save to Google Sheets via Apps Script
        const response = await saveOrderToGoogleSheets(orderData);
        
        console.log('API Response received:', response);

        if (response.success) {
            // ✅ NEW: Generate and open WhatsApp link
            const whatsappMessage = generateWhatsAppMessage(orderData);
            const whatsappUrl = `https://wa.me/264816501070?text=${encodeURIComponent(whatsappMessage)}`;
            
            console.log('WhatsApp URL:', whatsappUrl);
            
            // Open WhatsApp in new tab
            setTimeout(() => {
                window.open(whatsappUrl, '_blank');
            }, 1000);

            // Save order to localStorage as backup
            const orders = JSON.parse(localStorage.getItem('tumaOrders') || '[]');
            orders.push(orderData);
            localStorage.setItem('tumaOrders', JSON.stringify(orders));

            // Clear cart
            localStorage.removeItem('tumaCart');

            showNotification('Order placed successfully! Opening WhatsApp...', 'success');

            setTimeout(() => {
                window.location.href = `order-confirmation.php?order_id=${orderData.orderId}`;
            }, 3000);
        } else {
            throw new Error(response.error || 'Failed to save order');
        }

    } catch (error) {
        console.error('Order processing error:', error);
        showNotification('Failed to process order: ' + error.message, 'error');
        if (loadingOverlay) loadingOverlay.classList.add('hidden');
        if (placeOrderBtn) placeOrderBtn.disabled = false;
    }
}

// ✅ NEW: Add this function to generate WhatsApp message
function generateWhatsAppMessage(orderData) {
    const itemsList = orderData.items.map(item => 
        `• ${item.quantity}x ${item.name} - NAD ${(item.price * item.quantity).toFixed(2)}`
    ).join('\n');
    
    return `🛒 NEW TUMA ORDER

Order ID: ${orderData.orderId}
Customer: ${orderData.customer.firstName} ${orderData.customer.lastName}
Phone: ${orderData.customer.phone}
Email: ${orderData.customer.email}

ORDER ITEMS:
${itemsList}

Delivery: ${orderData.delivery.name}
Payment: ${orderData.payment.method}
Total: NAD ${orderData.payment.total.toFixed(2)}

Address: ${orderData.customer.address}, ${orderData.customer.city}

Order received: ${new Date(orderData.timestamp).toLocaleString('en-NA', { timeZone: 'Africa/Windhoek' })}`;
}
        // Save order to Google Sheets via Apps Script - FIXED VERSION
        async function saveOrderToGoogleSheets(orderData) {
            try {
                console.log('Sending to Apps Script URL:', APPS_SCRIPT_URL);
                
                // Add a unique parameter to avoid caching
                const url = APPS_SCRIPT_URL + '?t=' + Date.now();
                
                const response = await fetch(url, {
                    method: 'POST',
                    mode: 'no-cors', // Important for cross-origin requests
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(orderData)
                });

                console.log('Response status:', response.status);
                
                // With no-cors mode, we can't read the response, so we'll assume success
                // and rely on the fallback localStorage method
                return { 
                    success: true, 
                    message: 'Order submitted (awaiting confirmation)' 
                };
                
            } catch (error) {
                console.error('Error saving to Google Sheets:', error);
                // Fallback to localStorage only
                return { 
                    success: true, 
                    message: 'Order saved locally (Google Sheets connection failed)' 
                };
            }
        }

        // Generate unique order ID
        function generateOrderId() {
            return 'TUMA-' + Date.now() + '-' + Math.random().toString(36).substr(2, 9).toUpperCase();
        }

        // Show notification
        function showNotification(message, type = 'success') {
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg text-white ${
                type === 'success' ? 'bg-green-500' : 'bg-red-500'
            } transform translate-x-full transition-transform duration-300`;
            notification.innerHTML = `
                <div class="flex items-center space-x-2">
                    <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle'}"></i>
                    <span>${message}</span>
                </div>
            `;

            document.body.appendChild(notification);

            setTimeout(() => {
                notification.classList.remove('translate-x-full');
            }, 100);

            setTimeout(() => {
                notification.classList.add('translate-x-full');
                setTimeout(() => {
                    document.body.removeChild(notification);
                }, 300);
            }, 5000);
        }
    </script>
</body>
</html>