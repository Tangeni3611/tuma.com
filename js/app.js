// Combined site JS: mobile menu, cart count, product/shop logic consolidated

// Mobile menu toggle
const mobileMenuBtn = document.querySelector('.mobile-menu-button');
const mobileMenu = document.getElementById('mobileMenu');

// Ensure mobile menu is hidden on load
document.addEventListener('DOMContentLoaded', () => {
  if(mobileMenu) {
    mobileMenu.style.display = 'none';
    mobileMenu.setAttribute('aria-hidden', 'true');
  }
  if(mobileMenuBtn) mobileMenuBtn.setAttribute('aria-expanded', 'false');
  updateCartCount();
});

if (mobileMenuBtn) mobileMenuBtn.addEventListener('click', () => {
  const isExpanded = mobileMenuBtn.getAttribute('aria-expanded') === 'true';
  if (isExpanded) {
    mobileMenu.style.display = 'none';
  } else {
    mobileMenu.style.display = 'flex';
  }
  mobileMenuBtn.setAttribute('aria-expanded', (!isExpanded).toString());
  mobileMenu.setAttribute('aria-hidden', isExpanded.toString());
});

// Cart count from localStorage
function updateCartCount() {
  const cart = JSON.parse(localStorage.getItem('tumaCart')) || [];
  const count = cart.reduce((sum, item) => sum + (item.quantity || 1), 0);
  const cartCountElem = document.getElementById('navbarCartCount');
  if(cartCountElem) cartCountElem.textContent = count;
}

// Notification helper
function showNotification(text) {
  const notification = document.createElement('div');
  notification.className = 'cart-notification';
  notification.textContent = text;
  document.body.appendChild(notification);
  setTimeout(() => notification.classList.add('show'), 10);
  setTimeout(() => {
    notification.classList.remove('show');
    setTimeout(() => document.body.removeChild(notification), 300);
  }, 2500);
}

// Simple addToCart for pages that use inline products
function addToCartInline(product) {
  const cart = JSON.parse(localStorage.getItem('tumaCart')) || [];
  const existing = cart.find(i => i.id === product.id);
  if(existing) {
    existing.quantity += 1;
  } else {
    cart.push({...product, quantity:1});
  }
  localStorage.setItem('tumaCart', JSON.stringify(cart));
  updateCartCount();
  showNotification(`${product.name} added to cart!`);
}

// Export small API for inline usage
window.addToCartInline = addToCartInline;
window.updateCartCount = updateCartCount;
window.toggleMobileCart = function(){
  const drawer = document.getElementById('mobileCartDrawer');
  if(!drawer) return;
  drawer.classList.toggle('translate-y-full');
};

// The rest of the shop/cart/checkout page logic is included in page-specific scripts
// but common helpers are here for reuse.
