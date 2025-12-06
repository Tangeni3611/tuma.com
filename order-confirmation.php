<?php
session_start();

// Get order ID from URL parameter
$order_id = $_GET['order_id'] ?? '';

// If no order ID provided, redirect to shop
if (empty($order_id)) {
    header('Location: shop.php');
    exit();
}

// Try to get order details from localStorage simulation
$order_details = null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Confirmation - TUMA Grocery Delivery</title>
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
        
        .confirmation-card {
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
            border: 2px solid #16a34a;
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
            background-color: #16a34a;
        }
        
        .timeline-step {
            position: relative;
            margin-bottom: 2rem;
        }
        
        .timeline-step::before {
            content: '';
            position: absolute;
            left: -2rem;
            top: 0.25rem;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background-color: #16a34a;
            border: 2px solid white;
        }
        
        .timeline-step.completed::before {
            background-color: #16a34a;
        }
        
        .timeline-step.current::before {
            background-color: white;
            border: 2px solid #16a34a;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.2); }
            100% { transform: scale(1); }
        }
        
        .print-only {
            display: none;
        }
        
        @media print {
            .no-print {
                display: none !important;
            }
            .print-only {
                display: block !important;
            }
            .confirmation-card {
                border: 2px solid #000 !important;
                background: white !important;
            }
        }
        
        .celebrate-animation {
            animation: celebrate 0.6s ease-in-out;
        }
        
        @keyframes celebrate {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-md no-print">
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
        <div id="mobileMenu" class="hidden md:hidden bg-white border-t border-gray-200 no-print">
            <a href="index.php" class="block px-6 py-3 text-gray-700 hover:text-green-600">Home</a>
            <a href="shop.php" class="block px-6 py-3 text-gray-700 hover:text-green-600">Shop</a>
            <a href="cart.php" class="block px-6 py-3 text-gray-700 hover:text-green-600">Cart</a>
            <a href="orders.php" class="block px-6 py-3 text-green-600 font-semibold">My Orders</a>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <!-- Confirmation Header -->
            <div class="text-center mb-8 celebrate-animation">
                <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-check-circle text-4xl text-green-600"></i>
                </div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Order Confirmed!</h1>
                <p class="text-gray-600 text-lg">Thank you for your purchase. Your order has been received.</p>
            </div>

            <!-- Order Summary Card -->
            <div class="confirmation-card rounded-lg p-6 mb-8">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div>
                        <h2 class="text-xl font-semibold text-gray-900 mb-1">Order #<span id="orderId"><?php echo htmlspecialchars($order_id); ?></span></h2>
                        <p class="text-gray-600" id="orderDate">Placed on <?php echo date('F j, Y \a\t g:i A'); ?></p>
                    </div>
                    <div class="flex gap-3">
                        <button onclick="window.print()" class="btn-outline no-print flex items-center gap-2">
                            <i class="fas fa-print"></i>
                            Print Receipt
                        </button>
                        <a href="shop.php" class="btn-primary no-print flex items-center gap-2">
                            <i class="fas fa-shopping-bag"></i>
                            Continue Shopping
                        </a>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Order Details -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Order Timeline -->
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                            <i class="fas fa-shipping-fast text-green-600"></i>
                            Order Status
                        </h3>
                        
                        <div class="order-timeline">
                            <div class="timeline-step completed">
                                <h4 class="font-semibold text-green-600">Order Confirmed</h4>
                                <p class="text-gray-600 text-sm">Your order has been received and confirmed</p>
                                <p class="text-gray-500 text-xs" id="confirmedTime"><?php echo date('g:i A'); ?></p>
                            </div>
                            
                            <div class="timeline-step current">
                                <h4 class="font-semibold">Preparing Your Order</h4>
                                <p class="text-gray-600 text-sm">We're gathering your items</p>
                                <p class="text-gray-500 text-xs">Estimated: Within 1 hour</p>
                            </div>
                            
                            <div class="timeline-step">
                                <h4 class="font-semibold text-gray-400">Out for Delivery</h4>
                                <p class="text-gray-600 text-sm">Your order is on the way</p>
                                <p class="text-gray-500 text-xs">Estimated delivery: <span id="estimatedDelivery"><?php echo date('g:i A', strtotime('+2 hours')); ?></span></p>
                            </div>
                            
                            <div class="timeline-step">
                                <h4 class="font-semibold text-gray-400">Delivered</h4>
                                <p class="text-gray-600 text-sm">Your order has been delivered</p>
                            </div>
                        </div>
                    </div>

                    <!-- Order Items -->
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                            <i class="fas fa-receipt text-green-600"></i>
                            Order Items
                        </h3>
                        
                        <div id="orderItemsContainer" class="space-y-4">
                            <!-- Order items will be loaded here -->
                            <div class="text-center py-8 text-gray-500" id="loadingOrder">
                                <div class="loading-spinner mx-auto mb-2"></div>
                                <p>Loading order details...</p>
                            </div>
                        </div>
                    </div>

                    <!-- Delivery Information -->
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                            <i class="fas fa-map-marker-alt text-green-600"></i>
                            Delivery Information
                        </h3>
                        
                        <div id="deliveryInfoContainer">
                            <!-- Delivery info will be loaded here -->
                        </div>
                    </div>
                </div>

                <!-- Order Summary Sidebar -->
                <div class="space-y-6">
                    <!-- Order Total -->
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h3 class="text-lg font-semibold mb-4">Order Summary</h3>
                        
                        <div class="space-y-3">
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
                    </div>

                    <!-- Payment Information -->
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h3 class="text-lg font-semibold mb-4">Payment Information</h3>
                        
                        <div id="paymentInfoContainer">
                            <!-- Payment info will be loaded here -->
                        </div>
                    </div>

                    <!-- Support Card -->
                    <div class="bg-green-50 rounded-lg p-6 border border-green-200">
                        <h3 class="font-semibold text-green-800 mb-2 flex items-center gap-2">
                            <i class="fas fa-headset"></i>
                            Need Help?
                        </h3>
                        <p class="text-green-700 text-sm mb-3">We're here to help with your order</p>
                        <div class="space-y-2 text-sm">
                            <p class="flex items-center gap-2 text-green-700">
                                <i class="fas fa-phone w-4"></i>
                                <span>+264 61 123 4567</span>
                            </p>
                            <p class="flex items-center gap-2 text-green-700">
                                <i class="fas fa-envelope w-4"></i>
                                <span>support@tuma.com.na</span>
                            </p>
                            <p class="flex items-center gap-2 text-green-700">
                                <i class="fas fa-clock w-4"></i>
                                <span>Mon-Sun: 7AM - 10PM</span>
                            </p>
                        </div>
                    </div>

                    <!-- Next Steps -->
                    <div class="bg-blue-50 rounded-lg p-6 border border-blue-200">
                        <h3 class="font-semibold text-blue-800 mb-2">What's Next?</h3>
                        <ul class="text-blue-700 text-sm space-y-2">
                            <li class="flex items-start gap-2">
                                <i class="fas fa-check-circle text-blue-500 mt-0.5"></i>
                                <span>You'll receive an order confirmation email</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <i class="fas fa-sms text-blue-500 mt-0.5"></i>
                                <span>Delivery updates via SMS</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <i class="fas fa-truck text-blue-500 mt-0.5"></i>
                                <span>Track your order in real-time</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Print Header (Hidden on screen) -->
            <div class="print-only text-center mb-8">
                <h1 class="text-2xl font-bold mb-2">TUMA Grocery Delivery</h1>
                <p class="text-gray-600">Order Confirmation</p>
                <p class="text-gray-600">Order #: <span id="printOrderId"><?php echo htmlspecialchars($order_id); ?></span></p>
                <p class="text-gray-600">Date: <?php echo date('F j, Y \a\t g:i A'); ?></p>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-16 no-print">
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
        // DOM elements
        const orderItemsContainer = document.getElementById('orderItemsContainer');
        const deliveryInfoContainer = document.getElementById('deliveryInfoContainer');
        const paymentInfoContainer = document.getElementById('paymentInfoContainer');
        const loadingOrder = document.getElementById('loadingOrder');
        const mobileMenuButton = document.getElementById('mobileMenuButton');
        const mobileMenu = document.getElementById('mobileMenu');

        // Initialize the page
        document.addEventListener('DOMContentLoaded', function() {
            loadOrderDetails();
            
            // Mobile menu toggle
            mobileMenuButton.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });

            // Add confetti effect on load
            celebrateOrder();
        });

        // Load order details from localStorage
        function loadOrderDetails() {
            const orders = JSON.parse(localStorage.getItem('tumaOrders') || '[]');
            const orderId = '<?php echo $order_id; ?>';
            const order = orders.find(o => o.orderId === orderId);

            if (order) {
                displayOrderDetails(order);
            } else {
                showOrderNotFound();
            }
        }

        // Display order details
        function displayOrderDetails(order) {
            // Hide loading
            loadingOrder.style.display = 'none';

            // Display order items
            let orderItemsHTML = '';
            let subtotal = 0;

            order.items.forEach(item => {
                const itemTotal = item.price * item.quantity;
                subtotal += itemTotal;
                
                orderItemsHTML += `
                    <div class="flex justify-between items-center py-3 border-b border-gray-100 last:border-b-0">
                        <div class="flex items-center gap-3">
                            <img src="${item.image}" alt="${item.name}" 
                                 class="w-16 h-16 object-cover rounded"
                                 onerror="this.src='img/product-1.jpg'">
                            <div>
                                <h4 class="font-semibold">${item.name}</h4>
                                <p class="text-gray-500 text-sm">Qty: ${item.quantity}</p>
                                <p class="text-green-600 font-semibold">NAD ${item.price.toFixed(2)} each</p>
                            </div>
                        </div>
                        <p class="font-bold text-lg">NAD ${itemTotal.toFixed(2)}</p>
                    </div>
                `;
            });

            orderItemsContainer.innerHTML = orderItemsHTML;

            // Update order summary
            const deliveryFee = 15.00;
            const tax = subtotal * 0.15;
            const total = subtotal + deliveryFee + tax;

            document.getElementById('summarySubtotal').textContent = subtotal.toFixed(2);
            document.getElementById('summaryTax').textContent = tax.toFixed(2);
            document.getElementById('summaryTotal').textContent = total.toFixed(2);

            // Display delivery information
            const deliveryInfoHTML = `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-2">Customer Details</h4>
                        <p class="text-gray-600">${order.customer.firstName} ${order.customer.lastName}</p>
                        <p class="text-gray-600">${order.customer.email}</p>
                        <p class="text-gray-600">${order.customer.phone}</p>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-2">Delivery Address</h4>
                        <p class="text-gray-600">${order.customer.address}</p>
                        <p class="text-gray-600">${order.customer.city}</p>
                        <p class="text-gray-600">Delivery Time: ${getDeliveryTimeLabel(order.customer.deliveryTime)}</p>
                        ${order.customer.instructions ? `<p class="text-gray-600 text-sm mt-1"><strong>Instructions:</strong> ${order.customer.instructions}</p>` : ''}
                    </div>
                </div>
            `;

            deliveryInfoContainer.innerHTML = deliveryInfoHTML;

            // Display payment information
            let paymentInfoHTML = '';
            switch (order.payment.method) {
                case 'card':
                    paymentInfoHTML = `
                        <div class="space-y-2">
                            <p><strong>Payment Method:</strong> Credit/Debit Card</p>
                            <p><strong>Status:</strong> <span class="text-green-600 font-semibold">Paid</span></p>
                            <p><strong>Amount:</strong> NAD ${order.payment.total.toFixed(2)}</p>
                        </div>
                    `;
                    break;
                case 'cash':
                    paymentInfoHTML = `
                        <div class="space-y-2">
                            <p><strong>Payment Method:</strong> Cash on Delivery</p>
                            <p><strong>Status:</strong> <span class="text-orange-600 font-semibold">Pay on Delivery</span></p>
                            <p><strong>Amount Due:</strong> NAD ${order.payment.total.toFixed(2)}</p>
                            <p class="text-sm text-gray-600">Please have exact change ready for the delivery driver.</p>
                        </div>
                    `;
                    break;
                case 'bank':
                    paymentInfoHTML = `
                        <div class="space-y-2">
                            <p><strong>Payment Method:</strong> Bank Transfer</p>
                            <p><strong>Status:</strong> <span class="text-blue-600 font-semibold">Pending Payment</span></p>
                            <p><strong>Amount Due:</strong> NAD ${order.payment.total.toFixed(2)}</p>
                            <div class="bg-yellow-50 p-3 rounded border border-yellow-200">
                                <p class="text-sm text-yellow-800">
                                    <strong>Bank Details:</strong><br>
                                    Bank: First National Bank<br>
                    Account: TUMA Grocery Delivery<br>
                    Account No: 6234 5678 9012<br>
                    Reference: ${order.orderId}
                                </p>
                            </div>
                        </div>
                    `;
                    break;
            }

            paymentInfoContainer.innerHTML = paymentInfoHTML;

            // Update print version
            document.getElementById('printOrderId').textContent = order.orderId;
        }

        // Show order not found message
        function showOrderNotFound() {
            loadingOrder.innerHTML = `
                <div class="text-center py-8">
                    <i class="fas fa-exclamation-triangle text-4xl text-yellow-500 mb-3"></i>
                    <h3 class="text-xl font-semibold text-gray-700 mb-2">Order Not Found</h3>
                    <p class="text-gray-600 mb-4">We couldn't find the order you're looking for.</p>
                    <a href="shop.php" class="btn-primary inline-flex items-center gap-2">
                        <i class="fas fa-shopping-bag"></i>
                        Start Shopping
                    </a>
                </div>
            `;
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

        // Celebration effect
        function celebrateOrder() {
            // Add celebration animation to the checkmark
            const checkmark = document.querySelector('.fa-check-circle');
            checkmark.classList.add('celebrate-animation');
            
            // Remove animation class after it completes
            setTimeout(() => {
                checkmark.classList.remove('celebrate-animation');
            }, 600);

            // Show success notification
            showNotification('Your order has been confirmed successfully!', 'success');
        }

        // Show notification
        function showNotification(message, type = 'success') {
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

            // Remove after 5 seconds
            setTimeout(() => {
                notification.classList.add('translate-x-full');
                setTimeout(() => {
                    document.body.removeChild(notification);
                }, 300);
            }, 5000);
        }

        // Simulate order status updates (for demo purposes)
        function simulateOrderUpdates() {
            setTimeout(() => {
                // Update to "Preparing" status
                document.querySelectorAll('.timeline-step')[1].classList.remove('current');
                document.querySelectorAll('.timeline-step')[1].classList.add('completed');
                document.querySelectorAll('.timeline-step')[2].classList.add('current');
                
                showNotification('Your order is now being prepared!', 'info');
            }, 10000); // 10 seconds

            setTimeout(() => {
                // Update to "Out for Delivery" status
                document.querySelectorAll('.timeline-step')[2].classList.remove('current');
                document.querySelectorAll('.timeline-step')[2].classList.add('completed');
                document.querySelectorAll('.timeline-step')[3].classList.add('current');
                
                showNotification('Your order is out for delivery!', 'info');
            }, 30000); // 30 seconds
        }

        // Start simulating order updates (for demo)
        setTimeout(simulateOrderUpdates, 5000);
    </script>
</body>
</html>