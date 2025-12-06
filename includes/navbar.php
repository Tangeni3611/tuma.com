<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<!-- Navbar CSS -->
<style>
:root {
    --bs-primary: #16a34a; /* Green color */
}

.navbar-link {
    font-weight: 500;
    transition: color 0.2s;
}

.navbar-link:hover {
    color: var(--bs-primary);
}

.cart-count {
    font-size: 0.7rem;
    padding: 0 0.25rem;
    line-height: 1.25rem;
}

.mobile-menu-button {
    cursor: pointer;
}

/* Mobile Menu */
#mobileMenu a {
    transition: color 0.2s;
}
#mobileMenu a:hover {
    color: var(--bs-primary);
}
</style>

<!-- Navbar -->
<nav class="bg-white shadow-md">
    <div class="container mx-auto flex justify-between items-center py-4 px-6 navbar-container">
        <a href="index.php" class="flex items-center space-x-2 navbar-brand">
            <!-- Logo Placeholder -->
            <div class="w-10 h-10 bg-green-600 rounded-full flex items-center justify-center text-white font-bold">TM</div>
            <span style="color: var(--bs-primary); font-weight: 700;">Grocery Delivery</span>
        </a>

        <!-- Desktop Links -->
        <div class="hidden md:flex space-x-6 navbar-links">
            <a href="index.php" class="navbar-link text-gray-700 hover:text-green-600">Home</a>
            <a href="shop.php" class="navbar-link text-gray-700 hover:text-green-600">Shop</a>
            <a href="cart.php" class="navbar-link text-gray-700 hover:text-green-600">Cart</a>
            <a href="about.php" class="navbar-link text-gray-700 hover:text-green-600">About</a>
            <a href="cart.php" class="cart-icon relative text-gray-700 hover:text-green-600">
                <i class="fas fa-shopping-cart fa-lg"></i>
                <span class="cart-count absolute -top-2 -right-3 bg-red-600 text-white rounded-full text-xs px-1" id="navbarCartCount">0</span>
            </a>
        </div>
<!-- Mobile Menu Button -->
<button id="mobileMenuButton" class="md:hidden text-gray-500 p-2 rounded-lg hover:bg-gray-100">
    <i class="fas fa-bars text-xl"></i>
</button>

    <!-- Mobile Menu -->
    <div id="mobileMenu" class="hidden md:hidden bg-white border-t border-gray-200">
        <a href="index.php" class="block px-6 py-3 text-gray-700 hover:text-green-600">Home</a>
        <a href="shop.php" class="block px-6 py-3 text-gray-700 hover:text-green-600">Shop</a>
        <a href="cart.php" class="block px-6 py-3 text-gray-700 hover:text-green-600">Cart</a>
        <a href="about.php" class="block px-6 py-3 text-gray-700 hover:text-green-600">About</a>
    </div>
</nav>

<!-- Mobile toggle JS -->
<script>
document.getElementById('mobileMenuButton').addEventListener('click', function() {
    document.getElementById('mobileMenu').classList.toggle('hidden');
});
</script>
