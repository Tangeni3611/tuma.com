<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Orders - TUMA Grocery Delivery</title>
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
        
        .order-card {
            transition: all 0.3s ease;
            border: 1px solid #e5e7eb;
        }
        
        .order-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }
        
        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .status-delivered {
            background-color: #dcfce7;
            color: #166534;
        }
        
        .status-shipped {
            background-color: #dbeafe;
            color: #1e40af;
        }
        
        .status-processing {
            background-color: #fef3c7;
            color: #92400e;
        }
        
        .status-pending {
            background-color: #f3f4f6;
            color: #374151;
        }
        
        .status-cancelled {
            background-color: #fee2e2;
            color: #991b1b;
        }
        
        .status-declined {
            background-color: #fee2e2;
            color: #991b1b;
        }
        
        .filter-tab {
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            cursor: pointer;
            transition: all 0.2s;
            border: 1px solid transparent;
        }
        
        .filter-tab:hover {
            background-color: #f3f4f6;
        }
        
        .filter-tab.active {
            background-color: #16a34a;
            color: white;
            border-color: #16a34a;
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
        
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
        }
        
        .empty-state i {
            font-size: 4rem;
            color: #d1d5db;
            margin-bottom: 1rem;
        }
        
        .order-timeline {
            position: relative;
            padding-left: 2rem;
        }
        
        .order-timeline::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 2px;
            background-color: #e5e7eb;
        }
        
        .timeline-step {
            position: relative;
            margin-bottom: 1.5rem;
        }
        
        .timeline-step::before {
            content: '';
            position: absolute;
            left: -2rem;
            top: 0.25rem;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background-color: #e5e7eb;
            border: 2px solid white;
        }
        
        .timeline-step.completed::before {
            background-color: #16a34a;
        }
        
        .timeline-step.current::before {
            background-color: white;
            border: 2px solid #16a34a;
        }
        
        .timeline-step.active {
            animation: pulse 2s infinite;
        }
        
        .timeline-step.future {
            opacity: 0.6;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.02); }
            100% { transform: scale(1); }
        }
        
        .fa-beat-fade {
            animation: fa-beat-fade 2s ease-in-out infinite;
        }
        
        .eta-badge {
            background: #f0f9ff;
            border: 1px solid #0ea5e9;
            color: #0369a1;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .progress-container {
            background: #f8fafc;
            border-radius: 0.5rem;
            padding: 1rem;
            margin: 1rem 0;
        }
        
        .progress-bar {
            height: 8px;
            background: #e2e8f0;
            border-radius: 4px;
            overflow: hidden;
            margin: 0.5rem 0;
        }
        
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #16a34a, #22c55e);
            transition: width 0.5s ease;
            border-radius: 4px;
        }
        
        .progress-steps {
            display: flex;
            justify-content: space-between;
            margin-top: 0.5rem;
        }
        
        .progress-step {
            font-size: 0.75rem;
            color: #64748b;
            text-align: center;
            flex: 1;
        }
        
        .progress-step.active {
            color: #16a34a;
            font-weight: 600;
        }
        
        .live-tracking {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1rem;
            border-radius: 0.5rem;
            margin: 1rem 0;
        }
        
        .shopper-info {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 0.5rem;
            padding: 1rem;
            margin: 1rem 0;
        }
        
        .time-remaining {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            font-weight: 600;
            margin: 0.5rem 0;
            text-align: center;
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
                <a href="orders.php" class="text-green-600 font-semibold">My Orders</a>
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
            <a href="orders.php" class="block px-6 py-3 text-green-600 font-semibold">My Orders</a>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-6xl mx-auto">
            <!-- Page Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">My Orders</h1>
                <p class="text-gray-600">View your order history and track current deliveries</p>
            </div>

            <!-- Live Tracking Banner for Active Orders -->
            <div id="activeOrdersBanner" class="live-tracking hidden">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-truck-fast text-2xl"></i>
                        <div>
                            <h3 class="font-bold">Active Delivery</h3>
                            <p id="activeOrderInfo" class="text-sm opacity-90">Your order is on the way</p>
                        </div>
                    </div>
                    <div id="activeOrderETA" class="text-right">
                        <p class="text-2xl font-bold" id="etaCountdown">--:--</p>
                        <p class="text-sm opacity-90">Estimated Arrival</p>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="bg-white rounded-lg shadow-sm p-4 mb-6">
                <div class="flex flex-wrap gap-2">
                    <div class="filter-tab active" data-filter="all">
                        All Orders
                    </div>
                    <div class="filter-tab" data-filter="pending">
                        Pending
                    </div>
                    <div class="filter-tab" data-filter="processing">
                        Processing
                    </div>
                    <div class="filter-tab" data-filter="shipped">
                        Shipped
                    </div>
                    <div class="filter-tab" data-filter="delivered">
                        Delivered
                    </div>
                    <div class="filter-tab" data-filter="cancelled">
                        Cancelled
                    </div>
                </div>
            </div>

            <!-- Search and Sort -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
                <div class="relative flex-1 max-w-md">
                    <input type="text" id="searchOrders" placeholder="Search orders..." 
                           class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                </div>
                
                <div class="flex gap-3">
                    <select id="sortOrders" class="border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                        <option value="newest">Newest First</option>
                        <option value="oldest">Oldest First</option>
                        <option value="price-high">Total: High to Low</option>
                        <option value="price-low">Total: Low to High</option>
                    </select>
                </div>
            </div>

            <!-- Orders Container -->
            <div id="ordersContainer">
                <div class="text-center py-12" id="loadingOrders">
                    <div class="loading-spinner mb-4"></div>
                    <p class="text-gray-600">Loading your orders...</p>
                </div>
            </div>

            <!-- Empty State Template -->
            <div id="emptyState" class="empty-state hidden">
                <i class="fas fa-shopping-bag"></i>
                <h3 class="text-xl font-semibold text-gray-700 mb-2">No orders found</h3>
                <p class="text-gray-500 mb-6">You haven't placed any orders yet.</p>
                <a href="shop.php" class="btn-primary inline-flex items-center gap-2">
                    <i class="fas fa-store"></i>
                    Start Shopping
                </a>
            </div>

            <!-- Order Details Modal -->
            <div id="orderModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden p-4">
                <div class="bg-white rounded-lg max-w-4xl w-full max-h-[90vh] overflow-y-auto">
                    <div class="p-6 border-b border-gray-200">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="text-xl font-semibold" id="modalOrderId">Order #TUMA-123456</h3>
                                <p class="text-gray-600" id="modalOrderDate">Placed on January 1, 2024</p>
                            </div>
                            <button id="closeModal" class="text-gray-400 hover:text-gray-600">
                                <i class="fas fa-times text-xl"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="p-6">
                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                            <!-- Order Timeline & Tracking -->
                            <div class="lg:col-span-1">
                                <h4 class="font-semibold mb-4">Order Status & Tracking</h4>
                                
                                <!-- ETA Display -->
                                <div id="modalETA" class="mb-4"></div>
                                
                                <!-- Progress Bar -->
                                <div id="modalProgress" class="progress-container hidden"></div>
                                
                                <!-- Shopper Info -->
                                <div id="modalShopperInfo" class="shopper-info hidden"></div>
                                
                                <!-- Order Timeline -->
                                <div class="order-timeline" id="modalTimeline">
                                    <!-- Timeline will be loaded here -->
                                </div>
                            </div>
                            
                            <!-- Order Details -->
                            <div class="lg:col-span-2">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <!-- Order Items -->
                                    <div class="md:col-span-2">
                                        <h4 class="font-semibold mb-4">Order Items</h4>
                                        <div id="modalOrderItems" class="space-y-3">
                                            <!-- Order items will be loaded here -->
                                        </div>
                                    </div>
                                    
                                    <!-- Delivery Information -->
                                    <div>
                                        <h4 class="font-semibold mb-4">Delivery Information</h4>
                                        <div id="modalDeliveryInfo" class="bg-gray-50 p-4 rounded-lg">
                                            <!-- Delivery info will be loaded here -->
                                        </div>
                                    </div>
                                    
                                    <!-- Payment Information -->
                                    <div>
                                        <h4 class="font-semibold mb-4">Payment Information</h4>
                                        <div id="modalPaymentInfo" class="bg-gray-50 p-4 rounded-lg">
                                            <!-- Payment info will be loaded here -->
                                        </div>
                                    </div>
                                    
                                    <!-- Order Summary -->
                                    <div class="md:col-span-2">
                                        <h4 class="font-semibold mb-4">Order Summary</h4>
                                        <div class="bg-gray-50 p-4 rounded-lg">
                                            <div class="space-y-2">
                                                <div class="flex justify-between">
                                                    <span>Subtotal</span>
                                                    <span>NAD <span id="modalSubtotal">0.00</span></span>
                                                </div>
                                                <div class="flex justify-between">
                                                    <span>Delivery Fee</span>
                                                    <span>NAD <span id="modalDeliveryFee">15.00</span></span>
                                                </div>
                                                <div class="flex justify-between text-sm text-gray-500">
                                                    <span>Tax (15%)</span>
                                                    <span>NAD <span id="modalTax">0.00</span></span>
                                                </div>
                                                <hr class="my-2">
                                                <div class="flex justify-between font-bold">
                                                    <span>Total</span>
                                                    <span>NAD <span id="modalTotal">15.00</span></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-6 border-t border-gray-200 flex justify-end gap-3">
                        <button class="btn-outline" onclick="window.print()">
                            <i class="fas fa-print mr-2"></i>
                            Print Receipt
                        </button>
                        <button class="btn-primary" id="reorderBtn">
                            <i class="fas fa-redo mr-2"></i>
                            Reorder
                        </button>
                    </div>
                </div>
            </div>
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
        // Orders data and state
        let orders = [];
        let filteredOrders = [];
        let currentFilter = 'all';
        let currentSort = 'newest';
        let activeOrder = null;
        let countdownInterval = null;
        let timelineUpdateInterval = null;

        // Timeline configuration
        const TIMELINE_CONFIG = {
            'pending': {
                steps: ['order-confirmed'],
                activeStep: 'order-confirmed',
                dynamicText: (order) => `We've received your order and will start processing it soon.`
            },
            'processing': {
                steps: ['order-confirmed', 'processing'],
                activeStep: 'processing',
                dynamicText: (order) => {
                    const etaText = getDynamicETAText(order);
                    if (order.shopper) {
                        return `Your order is being prepared by ${order.shopper}. ${etaText}`;
                    }
                    return `Your order is being prepared. ${etaText}`;
                }
            },
            'shipped': {
                steps: ['order-confirmed', 'processing', 'shipped'],
                activeStep: 'shipped',
                dynamicText: (order) => {
                    const etaText = getDynamicETAText(order);
                    if (order.shopper) {
                        return `${order.shopper} is on the way with your order. ${etaText}`;
                    }
                    return `Your order is out for delivery. ${etaText}`;
                }
            },
            'delivered': {
                steps: ['order-confirmed', 'processing', 'shipped', 'delivered'],
                activeStep: 'delivered',
                dynamicText: (order) => {
                    if (order.deliveredAt) {
                        const deliveredTime = new Date(order.deliveredAt).toLocaleTimeString('en-US', { 
                            hour: '2-digit', 
                            minute: '2-digit' 
                        });
                        return `Delivered successfully at ${deliveredTime}. Thank you for choosing TUMA!`;
                    }
                    return 'Order delivered successfully. Thank you for choosing TUMA!';
                }
            },
            'declined': {
                steps: ['order-confirmed', 'declined'],
                activeStep: 'declined',
                dynamicText: (order) => {
                    if (order.declineReason) {
                        return `Order declined: ${order.declineReason}. Please contact support if you have questions.`;
                    }
                    return 'This order has been declined. Please contact support for more information.';
                }
            },
            'cancelled': {
                steps: ['order-confirmed', 'cancelled'],
                activeStep: 'cancelled',
                dynamicText: (order) => 'This order has been cancelled. Please contact support if you need assistance.'
            }
        };

        // Step configurations with icons and default texts
        const STEP_CONFIG = {
            'order-confirmed': {
                label: 'Order Confirmed',
                icon: 'fa-check-circle',
                defaultText: (order) => `Confirmed at ${new Date(order.timestamp).toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' })}`
            },
            'processing': {
                label: 'Processing',
                icon: 'fa-user-check',
                defaultText: (order) => {
                    if (order.shopper) {
                        return `Your order is being prepared by ${order.shopper}`;
                    }
                    return 'Your order is being prepared by our team';
                }
            },
            'shipped': {
                label: 'Shipped',
                icon: 'fa-truck',
                defaultText: (order) => {
                    if (order.shopper) {
                        return `${order.shopper} is delivering your order`;
                    }
                    return 'Your order is out for delivery';
                }
            },
            'delivered': {
                label: 'Delivered',
                icon: 'fa-check-double',
                defaultText: (order) => {
                    if (order.deliveredAt) {
                        return `Delivered at ${new Date(order.deliveredAt).toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' })}`;
                    }
                    return 'Order delivered successfully';
                }
            },
            'declined': {
                label: 'Order Declined',
                icon: 'fa-times-circle',
                defaultText: (order) => {
                    if (order.declineReason) {
                        return `Reason: ${order.declineReason}`;
                    }
                    return 'The order was declined';
                }
            },
            'cancelled': {
                label: 'Order Cancelled',
                icon: 'fa-ban',
                defaultText: () => 'This order has been cancelled'
            }
        };

        // DOM elements
        const ordersContainer = document.getElementById('ordersContainer');
        const loadingOrders = document.getElementById('loadingOrders');
        const emptyState = document.getElementById('emptyState');
        const orderModal = document.getElementById('orderModal');
        const closeModal = document.getElementById('closeModal');
        const reorderBtn = document.getElementById('reorderBtn');
        const mobileMenuButton = document.getElementById('mobileMenuButton');
        const mobileMenu = document.getElementById('mobileMenu');
        const activeOrdersBanner = document.getElementById('activeOrdersBanner');
        const activeOrderInfo = document.getElementById('activeOrderInfo');
        const etaCountdown = document.getElementById('etaCountdown');

        // Initialize the page
        document.addEventListener('DOMContentLoaded', function() {
            loadOrders();
            setupEventListeners();
            startAutoRefresh();
            
            // Mobile menu toggle
            mobileMenuButton.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
        });

        // Load orders from localStorage
        function loadOrders() {
            const savedOrders = localStorage.getItem('tumaOrders');
            if (savedOrders) {
                orders = JSON.parse(savedOrders);
                // Sort orders by timestamp (newest first)
                orders.sort((a, b) => new Date(b.timestamp) - new Date(a.timestamp));
            }
            
            // Simulate loading delay
            setTimeout(() => {
                displayOrders();
                updateActiveOrderBanner();
                startTimelineUpdates();
            }, 1000);
        }

        // Enhanced ETA text generator
        function getDynamicETAText(order) {
            if (!order.eta) {
                return 'ETA will be updated soon';
            }
            
            const now = new Date();
            const etaTime = new Date(order.eta);
            const timeDiff = etaTime - now;

            if (timeDiff <= 0) {
                return 'Arriving now!';
            }
            
            const minutes = Math.floor(timeDiff / (1000 * 60));
            const hours = Math.floor(minutes / 60);
            const remainingMinutes = minutes % 60;

            if (hours > 0) {
                return `Estimated arrival in ${hours}h ${remainingMinutes}m`;
            } else if (minutes > 1) {
                return `Estimated arrival in ${minutes} minutes`;
            } else {
                return 'Arriving any moment';
            }
        }

        // Helper function to get time difference for styling
        function getTimeDiff(order) {
            if (!order.eta) return Infinity;
            const now = new Date();
            const etaTime = new Date(order.eta);
            return etaTime - now;
        }

        // Enhanced progress calculation with status-based adjustments
        function calculateProgress(order) {
            const now = new Date();
            const start = new Date(order.timestamp);
            
            // Different end times based on status
            let end;
            if (order.status === 'delivered' && order.deliveredAt) {
                end = new Date(order.deliveredAt);
            } else if (order.eta) {
                end = new Date(order.eta);
            } else {
                // Default estimation based on status
                end = new Date(start);
                switch (order.status) {
                    case 'processing':
                        end.setHours(end.getHours() + 2);
                        break;
                    case 'shipped':
                        end.setHours(end.getHours() + 1);
                        break;
                    default:
                        end.setHours(end.getHours() + 3);
                }
            }

            if (now >= end) return { percentage: 100, text: 'Completed' };
            if (now <= start) return { percentage: 0, text: 'Starting soon' };
            
            const total = end - start;
            const elapsed = now - start;
            const percentage = Math.min(100, (elapsed / total) * 100);

            // Status-specific progress text
            let text = '';
            const timeDiff = end - now;
            const minutes = Math.floor(timeDiff / (1000 * 60));
            const hours = Math.floor(minutes / 60);

            switch (order.status) {
                case 'pending':
                    text = 'Waiting to start processing';
                    break;
                case 'processing':
                    if (hours > 0) {
                        text = `Preparing your order - ${hours}h ${minutes % 60}m remaining`;
                    } else {
                        text = `Preparing your order - ${minutes}m remaining`;
                    }
                    break;
                case 'shipped':
                    if (hours > 0) {
                        text = `On the way - ${hours}h ${minutes % 60}m until delivery`;
                    } else {
                        text = `On the way - ${minutes}m until delivery`;
                    }
                    break;
                case 'delivered':
                    text = 'Delivery completed';
                    break;
                default:
                    if (hours > 0) {
                        text = `Arriving in ${hours}h ${minutes % 60}m`;
                    } else {
                        text = `Arriving in ${minutes}m`;
                    }
            }
            
            return { percentage, text };
        }

        // Start auto-refresh for active orders
        function startAutoRefresh() {
            setInterval(() => {
                if (hasActiveOrders()) {
                    loadOrders();
                    updateCountdowns();
                }
            }, 30000); // Refresh every 30 seconds
        }

        // Start timeline updates for active orders
        function startTimelineUpdates() {
            if (timelineUpdateInterval) {
                clearInterval(timelineUpdateInterval);
            }

            timelineUpdateInterval = setInterval(() => {
                updateAllTimelines();
            }, 10000); // Update every 10 seconds
        }

        // Update all visible timelines
        function updateAllTimelines() {
            // Update modal timeline if open
            const modalOrderId = document.getElementById('modalOrderId')?.textContent;
            if (modalOrderId && orderModal.classList.contains('hidden') === false) {
                const order = orders.find(o => o.orderId === modalOrderId.replace('Order #', ''));
                if (order) {
                    updateOrderTimeline(order);
                    updateModalETA(order);
                    updateModalProgress(order);
                }
            }

            // Update active order banner
            updateActiveOrderBanner();
            
            // Update countdowns in order cards
            updateCountdowns();
        }

        // Check if there are active orders
        function hasActiveOrders() {
            return orders.some(order => 
                ['pending', 'processing', 'shipped'].includes(order.status)
            );
        }

        // Update active order banner
        function updateActiveOrderBanner() {
            activeOrder = orders.find(order => 
                ['processing', 'shipped'].includes(order.status)
            );

            if (activeOrder) {
                activeOrdersBanner.classList.remove('hidden');
                activeOrderInfo.textContent = `${activeOrder.orderId} - ${getDynamicOrderStatus(activeOrder)}`;
                updateCountdowns();
                startCountdownTimer();
            } else {
                activeOrdersBanner.classList.add('hidden');
                if (countdownInterval) {
                    clearInterval(countdownInterval);
                }
            }
        }

        // Get dynamic order status text
        function getDynamicOrderStatus(order) {
            const status = order.status;
            switch (status) {
                case 'processing':
                    return `${order.shopper || 'Our team'} is preparing your order`;
                case 'shipped':
                    return `On the way - ${getDynamicETAText(order)}`;
                default:
                    return getStatusText(status);
            }
        }

        // Update countdown displays
        function updateCountdowns() {
            if (activeOrder && activeOrder.eta) {
                updateETACountdown(activeOrder.eta, etaCountdown);
            }

            // Update countdowns in order cards
            document.querySelectorAll('[id^="etaCountdown-"]').forEach(element => {
                const orderId = element.id.replace('etaCountdown-', '');
                const order = orders.find(o => o.orderId === orderId);
                if (order && order.eta) {
                    updateETACountdown(order.eta, element);
                }
            });
        }

        // Update ETA countdown
        function updateETACountdown(eta, element) {
            const now = new Date();
            const etaTime = new Date(eta);
            const timeDiff = etaTime - now;

            if (timeDiff <= 0) {
                element.textContent = 'Arriving now';
                element.className = 'text-green-600 font-bold';
            } else {
                const minutes = Math.floor(timeDiff / (1000 * 60));
                const hours = Math.floor(minutes / 60);
                const remainingMinutes = minutes % 60;

                if (hours > 0) {
                    element.textContent = `${hours}h ${remainingMinutes}m`;
                } else {
                    element.textContent = `${minutes}m`;
                }

                if (minutes < 30) {
                    element.className = 'text-green-600 font-bold';
                } else if (minutes < 60) {
                    element.className = 'text-yellow-600 font-bold';
                } else {
                    element.className = 'text-blue-600 font-bold';
                }
            }
        }

        // Start countdown timer
        function startCountdownTimer() {
            if (countdownInterval) {
                clearInterval(countdownInterval);
            }

            countdownInterval = setInterval(() => {
                updateCountdowns();
                updateAllTimelines();
            }, 60000); // Update every minute
        }

        // Enhanced timeline rendering function
        function updateOrderTimeline(order) {
            const status = getOrderStatus(order);
            const timeline = document.getElementById('modalTimeline');
            const config = TIMELINE_CONFIG[status] || TIMELINE_CONFIG.pending;
            
            let timelineHTML = '';
            
            config.steps.forEach(stepKey => {
                const step = STEP_CONFIG[stepKey];
                const isActive = stepKey === config.activeStep;
                const isCompleted = config.steps.indexOf(stepKey) < config.steps.indexOf(config.activeStep);
                const isFuture = config.steps.indexOf(stepKey) > config.steps.indexOf(config.activeStep);
                
                let stepText = step.defaultText(order);
                
                // Use dynamic text for active steps when available
                if (isActive && config.dynamicText) {
                    stepText = config.dynamicText(order);
                }

                // Determine step styling based on state
                let stepClass = '';
                let textClass = '';
                let iconClass = '';
                
                if (isCompleted) {
                    stepClass = 'completed';
                    textClass = 'text-green-600';
                    iconClass = 'text-green-600';
                } else if (isActive) {
                    stepClass = 'active current';
                    textClass = 'text-blue-600';
                    iconClass = 'text-blue-600';
                } else if (isFuture) {
                    stepClass = 'future';
                    textClass = 'text-gray-400';
                    iconClass = 'text-gray-300';
                } else {
                    textClass = 'text-gray-600';
                    iconClass = 'text-gray-400';
                }
                
                timelineHTML += `
                    <div class="timeline-step ${stepClass}">
                        <div class="flex items-start gap-3">
                            <i class="fas ${step.icon} mt-1 ${iconClass} ${isActive ? 'fa-beat-fade' : ''}"></i>
                            <div class="flex-1">
                                <h4 class="font-semibold ${textClass}">
                                    ${step.label}
                                    ${isActive ? '<span class="ml-2 text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded">Live</span>' : ''}
                                </h4>
                                <p class="text-gray-600 text-sm mt-1">${stepText}</p>
                                
                                ${isActive && order.eta && ['processing', 'shipped'].includes(status) ? `
                                    <div class="mt-2 flex items-center gap-2 text-xs font-medium">
                                        <i class="fas fa-clock ${getTimeDiff(order) <= 300000 ? 'text-green-600' : 'text-blue-600'}"></i>
                                        <span class="${getTimeDiff(order) <= 300000 ? 'text-green-600' : 'text-blue-600'}">
                                            ${getDynamicETAText(order)}
                                        </span>
                                    </div>
                                ` : ''}
                                
                                ${isActive && order.shopper && ['processing', 'shipped'].includes(status) ? `
                                    <div class="mt-1 flex items-center gap-2 text-xs text-green-600">
                                        <i class="fas fa-user"></i>
                                        <span>Shopper: ${order.shopper}</span>
                                    </div>
                                ` : ''}
                            </div>
                        </div>
                    </div>
                `;
            });

            timeline.innerHTML = timelineHTML;
        }

        // Setup event listeners
        function setupEventListeners() {
            // Filter tabs
            document.querySelectorAll('.filter-tab').forEach(tab => {
                tab.addEventListener('click', function() {
                    const filter = this.dataset.filter;
                    setActiveFilter(filter);
                });
            });

            // Search input
            document.getElementById('searchOrders').addEventListener('input', function() {
                filterAndDisplayOrders();
            });

            // Sort select
            document.getElementById('sortOrders').addEventListener('change', function() {
                currentSort = this.value;
                sortAndDisplayOrders();
            });

            // Modal close
            closeModal.addEventListener('click', closeOrderModal);
            orderModal.addEventListener('click', function(e) {
                if (e.target === orderModal) {
                    closeOrderModal();
                }
            });

            // Reorder button
            reorderBtn.addEventListener('click', handleReorder);
        }

        // Set active filter
        function setActiveFilter(filter) {
            currentFilter = filter;
            
            // Update UI
            document.querySelectorAll('.filter-tab').forEach(tab => {
                tab.classList.remove('active');
            });
            document.querySelector(`[data-filter="${filter}"]`).classList.add('active');
            
            filterAndDisplayOrders();
        }

        // Filter and display orders
        function filterAndDisplayOrders() {
            const searchTerm = document.getElementById('searchOrders').value.toLowerCase();
            
            filteredOrders = orders.filter(order => {
                // Apply status filter
                if (currentFilter !== 'all') {
                    const status = getOrderStatus(order);
                    if (status !== currentFilter) {
                        return false;
                    }
                }
                
                // Apply search filter
                if (searchTerm) {
                    const searchFields = [
                        order.orderId,
                        order.customer.firstName,
                        order.customer.lastName,
                        ...order.items.map(item => item.name)
                    ];
                    return searchFields.some(field => 
                        field.toLowerCase().includes(searchTerm)
                    );
                }
                
                return true;
            });
            
            sortAndDisplayOrders();
        }

        // Sort and display orders
        function sortAndDisplayOrders() {
            const sortedOrders = [...filteredOrders];
            
            switch (currentSort) {
                case 'newest':
                    sortedOrders.sort((a, b) => new Date(b.timestamp) - new Date(a.timestamp));
                    break;
                case 'oldest':
                    sortedOrders.sort((a, b) => new Date(a.timestamp) - new Date(b.timestamp));
                    break;
                case 'price-high':
                    sortedOrders.sort((a, b) => b.payment.total - a.payment.total);
                    break;
                case 'price-low':
                    sortedOrders.sort((a, b) => a.payment.total - b.payment.total);
                    break;
            }
            
            displayOrders(sortedOrders);
        }

        // Display orders
        function displayOrders(ordersToDisplay = filteredOrders) {
            loadingOrders.style.display = 'none';
            
            if (ordersToDisplay.length === 0) {
                emptyState.classList.remove('hidden');
                ordersContainer.innerHTML = '';
                ordersContainer.appendChild(emptyState);
                return;
            }
            
            emptyState.classList.add('hidden');
            
            let ordersHTML = '<div class="space-y-4">';
            
            ordersToDisplay.forEach(order => {
                const status = getOrderStatus(order);
                const statusText = getStatusText(status);
                const itemCount = order.items.reduce((total, item) => total + item.quantity, 0);
                const orderDate = new Date(order.timestamp).toLocaleDateString('en-US', {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                });
                
                // ETA display for active orders
                let etaHTML = '';
                if (order.eta && ['processing', 'shipped'].includes(status)) {
                    etaHTML = `
                        <div class="mt-2">
                            <span class="eta-badge">
                                <i class="fas fa-clock"></i>
                                ETA: <span id="etaCountdown-${order.orderId}">${getETADisplay(order.eta)}</span>
                            </span>
                        </div>
                    `;
                }

                // Progress indicator for active orders
                let progressHTML = '';
                if (['processing', 'shipped'].includes(status)) {
                    const progress = calculateProgress(order);
                    progressHTML = `
                        <div class="mt-2">
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: ${progress.percentage}%"></div>
                            </div>
                            <p class="text-xs text-gray-600 text-center">${progress.text}</p>
                        </div>
                    `;
                }

                // Shopper info for processing orders
                let shopperHTML = '';
                if (order.shopper && status === 'processing') {
                    shopperHTML = `
                        <div class="mt-2 flex items-center gap-2 text-sm text-green-600">
                            <i class="fas fa-user-check"></i>
                            <span>${order.shopper} is preparing your order</span>
                        </div>
                    `;
                }

                ordersHTML += `
                    <div class="order-card bg-white rounded-lg shadow-sm p-6 cursor-pointer hover:shadow-md" onclick="openOrderModal('${order.orderId}')">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <div class="flex-1">
                                <div class="flex flex-col md:flex-row md:items-center gap-2 mb-2">
                                    <h3 class="font-semibold text-lg">${order.orderId}</h3>
                                    <span class="status-badge status-${status}">${statusText}</span>
                                </div>
                                <p class="text-gray-600 mb-2">${itemCount} item${itemCount !== 1 ? 's' : ''} • NAD ${order.payment.total.toFixed(2)}</p>
                                <p class="text-gray-500 text-sm">Placed on ${orderDate}</p>
                                ${shopperHTML}
                                ${etaHTML}
                                ${progressHTML}
                            </div>
                            <div class="flex items-center gap-4">
                                <div class="text-right">
                                    <p class="font-semibold text-lg">NAD ${order.payment.total.toFixed(2)}</p>
                                    <p class="text-gray-500 text-sm">${getDeliveryTimeLabel(order.customer.deliveryTime)}</p>
                                </div>
                                <i class="fas fa-chevron-right text-gray-400"></i>
                            </div>
                        </div>
                    </div>
                `;
            });
            
            ordersHTML += '</div>';
            ordersContainer.innerHTML = ordersHTML;
            
            // Update countdowns after rendering
            updateCountdowns();
        }

        // Get ETA display text
        function getETADisplay(eta) {
            const now = new Date();
            const etaTime = new Date(eta);
            const timeDiff = etaTime - now;
            
            if (timeDiff <= 0) return 'Arriving now';
            
            const minutes = Math.floor(timeDiff / (1000 * 60));
            const hours = Math.floor(minutes / 60);
            
            if (hours > 0) {
                return `${hours}h ${minutes % 60}m`;
            } else {
                return `${minutes}m`;
            }
        }

        // Get order status
        function getOrderStatus(order) {
            return order.status || 'pending';
        }

        // Get status text
        function getStatusText(status) {
            const statusMap = {
                'pending': 'Pending',
                'processing': 'Processing',
                'shipped': 'Shipped',
                'delivered': 'Delivered',
                'cancelled': 'Cancelled',
                'declined': 'Declined'
            };
            return statusMap[status] || status;
        }

        // Get delivery time label
        function getDeliveryTimeLabel(value) {
            const times = {
                'asap': 'ASAP',
                'morning': 'Morning',
                'afternoon': 'Afternoon',
                'evening': 'Evening'
            };
            return times[value] || value;
        }

        // Open order modal
        function openOrderModal(orderId) {
            const order = orders.find(o => o.orderId === orderId);
            if (!order) return;
            
            // Update modal content
            document.getElementById('modalOrderId').textContent = order.orderId;
            document.getElementById('modalOrderDate').textContent = `Placed on ${new Date(order.timestamp).toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            })}`;
            
            // Update ETA display
            updateModalETA(order);
            
            // Update progress bar
            updateModalProgress(order);
            
            // Update shopper info
            updateModalShopperInfo(order);
            
            // Update timeline
            updateOrderTimeline(order);
            
            // Update order items
            updateModalOrderItems(order);
            
            // Update delivery info
            updateModalDeliveryInfo(order);
            
            // Update payment info
            updateModalPaymentInfo(order);
            
            // Update order summary
            updateModalOrderSummary(order);
            
            // Set reorder button data
            reorderBtn.dataset.orderId = order.orderId;
            
            // Show modal
            orderModal.classList.remove('hidden');
        }

        // Update modal ETA display
        function updateModalETA(order) {
            const etaContainer = document.getElementById('modalETA');
            
            if (order.eta && ['processing', 'shipped'].includes(order.status)) {
                const etaTime = new Date(order.eta);
                const timeRemaining = getDynamicETAText(order);
                
                etaContainer.innerHTML = `
                    <div class="time-remaining text-center">
                        <i class="fas fa-clock mr-2"></i>
                        ${timeRemaining}
                        <br>
                        <small>Estimated arrival: ${etaTime.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}</small>
                    </div>
                `;
                etaContainer.classList.remove('hidden');
            } else {
                etaContainer.classList.add('hidden');
            }
        }

        // Update modal progress bar
        function updateModalProgress(order) {
            const progressContainer = document.getElementById('modalProgress');
            
            if (['processing', 'shipped'].includes(order.status)) {
                const progress = calculateProgress(order);
                progressContainer.innerHTML = `
                    <h5 class="font-semibold mb-2">Delivery Progress</h5>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: ${progress.percentage}%"></div>
                    </div>
                    <div class="progress-steps">
                        <div class="progress-step ${order.status === 'processing' ? 'active' : ''}">Order Confirmed</div>
                        <div class="progress-step ${order.status === 'shipped' ? 'active' : ''}">On the Way</div>
                        <div class="progress-step">Delivered</div>
                    </div>
                    <p class="text-sm text-center mt-2">${progress.text}</p>
                `;
                progressContainer.classList.remove('hidden');
            } else {
                progressContainer.classList.add('hidden');
            }
        }

        // Update modal shopper info
        function updateModalShopperInfo(order) {
            const shopperContainer = document.getElementById('modalShopperInfo');
            
            if (order.shopper && ['processing', 'shipped'].includes(order.status)) {
                const statusText = order.status === 'processing' ? 
                    'is preparing your order' : 'is delivering your order';
                
                shopperContainer.innerHTML = `
                    <div class="flex items-center gap-3">
                        <i class="fas fa-user-check text-green-600 text-xl"></i>
                        <div>
                            <h5 class="font-semibold">Your Shopper</h5>
                            <p class="text-sm">${order.shopper} ${statusText}</p>
                            ${order.eta ? `<p class="text-xs text-gray-600">${getDynamicETAText(order)}</p>` : ''}
                        </div>
                    </div>
                `;
                shopperContainer.classList.remove('hidden');
            } else {
                shopperContainer.classList.add('hidden');
            }
        }

        // Close order modal
        function closeOrderModal() {
            orderModal.classList.add('hidden');
        }

        // Update modal order items
        function updateModalOrderItems(order) {
            const container = document.getElementById('modalOrderItems');
            let itemsHTML = '';
            
            order.items.forEach(item => {
                itemsHTML += `
                    <div class="flex justify-between items-center py-2 border-b border-gray-100 last:border-b-0">
                        <div class="flex items-center gap-3">
                            <img src="${item.image}" alt="${item.name}" 
                                 class="w-12 h-12 object-cover rounded"
                                 onerror="this.src='img/product-1.jpg'">
                            <div>
                                <h4 class="font-medium">${item.name}</h4>
                                <p class="text-gray-500 text-sm">Qty: ${item.quantity}</p>
                            </div>
                        </div>
                        <p class="font-semibold">NAD ${(item.price * item.quantity).toFixed(2)}</p>
                    </div>
                `;
            });
            
            container.innerHTML = itemsHTML;
        }

        // Update modal delivery info
        function updateModalDeliveryInfo(order) {
            const container = document.getElementById('modalDeliveryInfo');
            container.innerHTML = `
                <p class="font-medium">${order.customer.firstName} ${order.customer.lastName}</p>
                <p class="text-gray-600">${order.customer.phone}</p>
                <p class="text-gray-600">${order.customer.email}</p>
                <p class="text-gray-600 mt-2">${order.customer.address}</p>
                <p class="text-gray-600">${order.customer.city}</p>
                <p class="text-gray-600 text-sm mt-2">
                    <strong>Delivery Time:</strong> ${getDeliveryTimeLabel(order.customer.deliveryTime)}
                </p>
                ${order.customer.instructions ? `
                    <p class="text-gray-600 text-sm mt-1">
                        <strong>Instructions:</strong> ${order.customer.instructions}
                    </p>
                ` : ''}
            `;
        }

        // Update modal payment info
        function updateModalPaymentInfo(order) {
            const container = document.getElementById('modalPaymentInfo');
            let paymentHTML = '';
            
            switch (order.payment.method) {
                case 'card':
                    paymentHTML = `
                        <p><strong>Method:</strong> Credit/Debit Card</p>
                        <p><strong>Status:</strong> <span class="text-green-600">Paid</span></p>
                    `;
                    break;
                case 'cash':
                    paymentHTML = `
                        <p><strong>Method:</strong> Cash on Delivery</p>
                        <p><strong>Status:</strong> <span class="text-orange-600">Pay on Delivery</span></p>
                    `;
                    break;
                case 'bank':
                    paymentHTML = `
                        <p><strong>Method:</strong> Bank Transfer</p>
                        <p><strong>Status:</strong> <span class="text-blue-600">Pending Payment</span></p>
                    `;
                    break;
            }
            
            container.innerHTML = paymentHTML;
        }

        // Update modal order summary
        function updateModalOrderSummary(order) {
            document.getElementById('modalSubtotal').textContent = order.payment.subtotal.toFixed(2);
            document.getElementById('modalDeliveryFee').textContent = order.payment.deliveryFee.toFixed(2);
            document.getElementById('modalTax').textContent = order.payment.tax.toFixed(2);
            document.getElementById('modalTotal').textContent = order.payment.total.toFixed(2);
        }

        // Handle reorder
        function handleReorder() {
            const orderId = reorderBtn.dataset.orderId;
            const order = orders.find(o => o.orderId === orderId);
            
            if (!order) return;
            
            // Add all items from the order to the cart
            const cart = JSON.parse(localStorage.getItem('tumaCart') || '[]');
            
            order.items.forEach(orderItem => {
                const existingItem = cart.find(cartItem => cartItem.id === orderItem.id);
                
                if (existingItem) {
                    existingItem.quantity += orderItem.quantity;
                } else {
                    cart.push({
                        id: orderItem.id,
                        name: orderItem.name,
                        price: orderItem.price,
                        image: orderItem.image,
                        quantity: orderItem.quantity
                    });
                }
            });
            
            // Save updated cart
            localStorage.setItem('tumaCart', JSON.stringify(cart));
            
            // Show success message
            showNotification('Items added to cart!', 'success');
            
            // Close modal and redirect to cart
            closeOrderModal();
            setTimeout(() => {
                window.location.href = 'cart.php';
            }, 1000);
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

        // Initialize with all orders
        setTimeout(() => {
            filteredOrders = [...orders];
            filterAndDisplayOrders();
        }, 100);
    </script>
</body>
</html>