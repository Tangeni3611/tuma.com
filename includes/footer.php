    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <!-- Company Info -->
                <div class="footer-section">
                    <h3 class="footer-title">TUMA-INC</h3>
                    <p class="footer-text">Your trusted grocery delivery service in Windhoek West. Fresh products delivered directly to your door.</p>
                    <div class="contact-info">
                        <p class="contact-item">
                            <i class="fas fa-phone"></i>
                            <span>+264 81 234 5678</span>
                        </p>
                        <p class="contact-item">
                            <i class="fas fa-envelope"></i>
                            <span>info@tuma-inc.com</span>
                        </p>
                        <p class="contact-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Windhoek West, Namibia</span>
                        </p>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="footer-section">
                    <h4 class="footer-subtitle">Quick Links</h4>
                    <ul class="footer-links">
                        <li><a href="index.php" class="footer-link">Home</a></li>
                        <li><a href="shop.php" class="footer-link">Shop</a></li>
                        <li><a href="#" class="footer-link">About Us</a></li>
                        <li><a href="#" class="footer-link">Contact</a></li>
                        <li><a href="#" class="footer-link">FAQ</a></li>
                    </ul>
                </div>

                <!-- Delivery Info -->
                <div class="footer-section">
                    <h4 class="footer-subtitle">Delivery Info</h4>
                    <div class="delivery-info">
                        <p class="delivery-item">
                            <i class="fas fa-clock"></i>
                            <span>Daily: 9:00 AM - 6:00 PM</span>
                        </p>
                        <p class="delivery-item">
                            <i class="fas fa-truck"></i>
                            <span>Delivery Fee: N$ 15.00</span>
                        </p>
                        <p class="delivery-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Windhoek West Area</span>
                        </p>
                        <p class="delivery-item">
                            <i class="fas fa-wallet"></i>
                            <span>Cash or eWallet on Delivery</span>
                        </p>
                    </div>
                </div>

                <!-- Categories -->
                <div class="footer-section">
                    <h4 class="footer-subtitle">Categories</h4>
                    <ul class="footer-links">
                        <li><a href="#" class="footer-link">Fresh Produce</a></li>
                        <li><a href="#" class="footer-link">Meat & Proteins</a></li>
                        <li><a href="#" class="footer-link">Staples & Dry Goods</a></li>
                        <li><a href="#" class="footer-link">Drinks & Snacks</a></li>
                        <li><a href="#" class="footer-link">Household Essentials</a></li>
                    </ul>
                </div>
            </div>

            <!-- Social Media & Payment Methods -->
            <div class="footer-middle">
                <div class="social-links">
                    <a href="#" class="social-link" aria-label="Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="social-link" aria-label="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="social-link" aria-label="WhatsApp">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                </div>
                <div class="payment-methods">
                    <p class="payment-text">We Accept:</p>
                    <div class="payment-icons">
                        <i class="fas fa-money-bill-wave payment-icon" title="Cash"></i>
                        <i class="fas fa-mobile-alt payment-icon" title="eWallet"></i>
                        <i class="fab fa-cc-visa payment-icon" title="Visa"></i>
                        <i class="fab fa-cc-mastercard payment-icon" title="Mastercard"></i>
                    </div>
                </div>
            </div>

            <!-- Copyright -->
            <div class="footer-bottom">
                <p>&copy; 2024 TUMA-INC Grocery Delivery. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <style>
        /* Footer Styles */
        .footer {
            background: linear-gradient(135deg, var(--tuma-dark-green), #0a4a1c);
            color: white;
            padding: 50px 0 20px;
            margin-top: 60px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 30px;
        }

        .footer-section h3.footer-title {
            font-size: 24px;
            font-weight: 700;
            color: var(--tuma-orange);
            margin-bottom: 15px;
        }

        .footer-section h4.footer-subtitle {
            font-size: 18px;
            font-weight: 600;
            color: var(--tuma-orange);
            margin-bottom: 15px;
        }

        .footer-text {
            color: #e0e0e0;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .contact-info,
        .delivery-info {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .contact-item,
        .delivery-item {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #e0e0e0;
        }

        .contact-item i,
        .delivery-item i {
            color: var(--tuma-orange);
            width: 20px;
            text-align: center;
        }

        .footer-links {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .footer-link {
            color: #e0e0e0;
            text-decoration: none;
            transition: color 0.3s ease;
            position: relative;
            padding-left: 0;
            transition: all 0.3s ease;
        }

        .footer-link:hover {
            color: var(--tuma-orange);
            padding-left: 8px;
        }

        .footer-link:hover::before {
            content: '➜';
            position: absolute;
            left: -12px;
            color: var(--tuma-orange);
        }

        /* Footer Middle Section */
        .footer-middle {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 25px 0;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 20px;
        }

        .social-links {
            display: flex;
            gap: 15px;
        }

        .social-link {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .social-link:hover {
            background: var(--tuma-orange);
            transform: translateY(-3px);
        }

        .payment-methods {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .payment-text {
            color: #e0e0e0;
            font-weight: 500;
        }

        .payment-icons {
            display: flex;
            gap: 12px;
        }

        .payment-icon {
            font-size: 24px;
            color: #e0e0e0;
            transition: color 0.3s ease;
        }

        .payment-icon:hover {
            color: var(--tuma-orange);
        }

        /* Footer Bottom */
        .footer-bottom {
            text-align: center;
            padding-top: 20px;
            color: #b0b0b0;
            font-size: 14px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .footer-content {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .footer-middle {
                flex-direction: column;
                text-align: center;
            }

            .payment-methods {
                flex-direction: column;
                gap: 10px;
            }

            .footer {
                padding: 40px 0 20px;
            }
        }

        @media (max-width: 480px) {
            .footer-section h3.footer-title {
                font-size: 20px;
            }

            .footer-section h4.footer-subtitle {
                font-size: 16px;
            }

            .social-links {
                gap: 10px;
            }

            .social-link {
                width: 35px;
                height: 35px;
            }
        }
    </style>