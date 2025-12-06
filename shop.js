// Sample products data
const products = [
  {
    category: "Fresh Produce",
    items: [
      { id: 1, name: "Tomatoes (1kg)", price: 25, image: "https://images.unsplash.com/photo-1592841200221-a6895f5f0a0b?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" },
      { id: 2, name: "Onions (1kg)", price: 18, image: "https://images.unsplash.com/photo-1582284540020-8acbe03f4924?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" },
      { id: 3, name: "Carrots (1kg)", price: 22, image: "https://images.unsplash.com/photo-1447175008436-054170c2e979?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" }
    ]
  },
  {
    category: "Meat & Proteins",
    items: [
      { id: 4, name: "Chicken (1kg)", price: 55, image: "https://images.unsplash.com/photo-1604977048617-3ab9ec6ff4e3?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" },
      { id: 5, name: "Boerewors (500g)", price: 40, image: "https://images.unsplash.com/photo-1555939594-888d8b54f7d1?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" }
    ]
  },
  {
    category: "Staples & Dry Goods",
    items: [
      { id: 6, name: "Bread", price: 13, image: "https://images.unsplash.com/photo-1509440159596-0249088772ff?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" },
      { id: 7, name: "Rice (2kg)", price: 30, image: "https://images.unsplash.com/photo-1547496502-affa22d38842?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" }
    ]
  },
  {
    category: "Drinks & Snacks",
    items: [
      { id: 8, name: "Oros (2L)", price: 45, image: "https://images.unsplash.com/photo-1551029506-0807df4e2031?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" },
      { id: 9, name: "Chips", price: 10, image: "https://images.unsplash.com/photo-1576479556463-fa75977d9c3b?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" }
    ]
  },
  {
    category: "Household Essentials",
    items: [
      { id: 10, name: "Toilet Paper", price: 25, image: "https://images.unsplash.com/photo-1583947581924-a8b1d6cf0f82?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" }
    ]
  }
];

// Initialize cart
let cart = JSON.parse(localStorage.getItem('tumaCart')) || [];

// Log initial cart state for debugging
console.log('shop.js: Initial cart loaded from localStorage:', cart);

// DOM Elements
const categoryTabs = document.getElementById("categoryTabs");
const productGrid = document.getElementById("productGrid");
const searchInput = document.getElementById("searchInput");
const searchButton = document.getElementById("searchButton");
const clearSearch = document.getElementById("clearSearch");

const cartCount = document.getElementById("cartCount");
const sidebarCartList = document.getElementById("sidebarCartList");
const sidebarCartTotal = document.getElementById("sidebarCartTotal");
const sidebarCartCount = document.getElementById("sidebarCartCount");
const sidebarWhatsappLink = document.getElementById("sidebarWhatsappLink");

const mobileCartDrawer = document.getElementById("mobileCartDrawer");
const mobileCartList = document.getElementById("mobileCartList");
const mobileCartTotal = document.getElementById("mobileCartTotal");
const mobileCartCount = document.getElementById("mobileCartCount");
const mobileWhatsappLink = document.getElementById("mobileWhatsappLink");
const closeCart = document.getElementById("closeCart");

// Render category tabs
function renderTabs() {
  categoryTabs.innerHTML = "";
  products.forEach((cat, index) => {
    const btn = document.createElement("button");
    btn.className = "tab-btn flex-shrink-0 px-4 py-2 mx-1 font-medium text-gray-700 hover:text-green-600 transition";
    btn.textContent = cat.category;
    btn.onclick = () => {
      document.querySelectorAll(".tab-btn").forEach(b => b.classList.remove("active", "text-green-600"));
      btn.classList.add("active", "text-green-600");
      renderProducts(cat.items);
    };
    if(index === 0) btn.classList.add("active", "text-green-600");
    categoryTabs.appendChild(btn);
  });
}

// Render products list
function renderProducts(items) {
  productGrid.innerHTML = "";
  if(!items.length) {
    productGrid.innerHTML = `
      <div class="col-span-3 text-center py-10">
        <i class="fas fa-search text-4xl text-gray-300 mb-4"></i>
        <p class="text-gray-500">No products found. Try a different search.</p>
      </div>
    `;
    return;
  }
  items.forEach(product => {
    const cartItem = cart.find(i => i.id === product.id);
    const quantity = cartItem ? cartItem.quantity : 0;
    const card = document.createElement("div");
    card.className = "product-card bg-white rounded-xl overflow-hidden shadow-md hover:shadow-lg transition duration-300";
    card.innerHTML = `
      <img src="${product.image}" alt="${product.name}" class="w-full h-48 object-cover" />
      <div class="p-4">
        <h4 class="font-semibold text-lg mb-1">${product.name}</h4>
        <p class="text-green-600 font-bold mb-3">N$ ${product.price}</p>
        <div class="flex items-center justify-between">
          <div class="flex items-center ${quantity > 0 ? '' : 'hidden'}" id="quantityControls-${product.id}">
            <button onclick='updateQuantity(${product.id}, ${quantity - 1})' class="quantity-btn bg-gray-100 hover:bg-gray-200">
              <i class="fas fa-minus text-xs"></i>
            </button>
            <span class="mx-3 w-8 text-center">${quantity}</span>
            <button onclick='updateQuantity(${product.id}, ${quantity + 1})' class="quantity-btn bg-gray-100 hover:bg-gray-200">
              <i class="fas fa-plus text-xs"></i>
            </button>
          </div>
          <button onclick='addToCart(${JSON.stringify(product)})' class="${quantity > 0 ? 'hidden' : ''} bg-green-100 hover:bg-green-600 hover:text-white text-green-700 py-2 px-4 rounded-lg transition duration-200 font-medium" id="addButton-${product.id}">
            Add to Cart
          </button>
        </div>
      </div>
    `;
    productGrid.appendChild(card);
  });
}

// Add product to cart
function addToCart(product) {
  const existing = cart.find(i => i.id === product.id);
  if(existing) {
    existing.quantity++;
  } else {
    cart.push({...product, quantity:1});
  }
  saveCart();
  updateCart();
  updateProductUI(product.id);
  animateCartButton();
  if(window.innerWidth < 1024) toggleMobileCart(true);
}

// Update product card UI for quantity and buttons
function updateProductUI(productId) {
  const cartItem = cart.find(i => i.id === productId);
  const quantityControls = document.getElementById(`quantityControls-${productId}`);
  const addButton = document.getElementById(`addButton-${productId}`);
  if(cartItem && quantityControls && addButton) {
    quantityControls.classList.remove('hidden');
    addButton.classList.add('hidden');
    quantityControls.querySelector('span').textContent = cartItem.quantity;
  } else if(quantityControls && addButton) {
    quantityControls.classList.add('hidden');
    addButton.classList.remove('hidden');
  }
}

// Animate cart float button
function animateCartButton() {
  const cartFloat = document.querySelector('.cart-float');
  if(cartFloat) {
    cartFloat.classList.add('animate-bounce');
    setTimeout(() => cartFloat.classList.remove('animate-bounce'), 1000);
  }
}

// Update quantity (increase/decrease)
function updateQuantity(productId, newQuantity) {
  const index = cart.findIndex(i => i.id === productId);
  if(index === -1) return;
  if(newQuantity < 1) {
    cart.splice(index, 1);
  } else {
    cart[index].quantity = newQuantity;
  }
  saveCart();
  updateCart();
  updateProductUI(productId);
}

// Remove from cart by index
function removeFromCart(index) {
  if(index < 0 || index >= cart.length) return;
  const removed = cart.splice(index,1)[0];
  saveCart();
  updateCart();
  updateProductUI(removed.id);
}

// Update all cart displays and counts
function updateCart() {
  updateCartList(sidebarCartList);
  updateCartList(mobileCartList);
  const total = calculateTotal();
  const itemCount = cart.reduce((sum, i) => sum + i.quantity, 0);

  // Update any element using the .cart-count class
  document.querySelectorAll('.cart-count').forEach(el => { el.textContent = itemCount; });

  // Update sidebar/mobile textual totals if present
  if (sidebarCartTotal) sidebarCartTotal.textContent = total;
  if (mobileCartTotal) mobileCartTotal.textContent = total;

  updateWhatsappLinks(total);

  // Fire a global event for other scripts
  try { window.dispatchEvent(new CustomEvent('cart:updated', { detail: cart })); } catch (e) {}
}

// Update cart item list UI
function updateCartList(listElement) {
  listElement.innerHTML = "";
  if(cart.length === 0) {
    listElement.innerHTML = `<li class="py-4 text-center text-gray-500">Your cart is empty</li>`;
    return;
  }
  cart.forEach((item, i) => {
    const li = document.createElement("li");
    li.className = "py-3 flex justify-between items-center";
    li.innerHTML = `
      <div class="flex items-center gap-2">
        <span>${item.name}</span>
        <span class="text-sm text-gray-500">(${item.quantity}x)</span>
      </div>
      <div class="flex items-center gap-4">
        <span class="font-semibold">N$ ${item.price * item.quantity}</span>
        <button onclick="removeFromCart(${i})" class="text-red-500 hover:text-red-700">
          <i class="fas fa-times"></i>
        </button>
      </div>
    `;
    listElement.appendChild(li);
  });
}

// Calculate cart subtotal
function calculateTotal() {
  return cart.reduce((sum, i) => sum + (i.price * i.quantity), 0);
}

// Update WhatsApp links for order message
function updateWhatsappLinks(total) {
  const itemsList = cart.map(i => `➡ ${i.name} (${i.quantity}x) - N$${i.price * i.quantity}`).join("\n");
  const message = encodeURIComponent(
    `*TUMA Grocery Order*\n\n${itemsList}\n\n*Subtotal: N$${total}*\n*Delivery Fee: N$15.00*\n*Total: N$${total + 15}*\n\nDelivery to: [Your Address]\n\n*Payment Method:* Cash on Delivery`
  );
  const whatsappUrl = `https://wa.me/264816501070?text=${message}`;
  if(sidebarWhatsappLink) sidebarWhatsappLink.href = whatsappUrl;
  if(mobileWhatsappLink) mobileWhatsappLink.href = whatsappUrl;
}

// Toggle mobile cart drawer
function toggleMobileCart(show = null) {
  if(show === null) {
    show = mobileCartDrawer.classList.contains('translate-y-full');
  }
  if(show) {
    mobileCartDrawer.classList.remove('translate-y-full');
    mobileCartDrawer.classList.add('translate-y-0');
  } else {
    mobileCartDrawer.classList.remove('translate-y-0');
    mobileCartDrawer.classList.add('translate-y-full');
  }
}

// Search handler
function handleSearch() {
  const term = searchInput.value.trim().toLowerCase();
  if(term) {
    clearSearch.classList.remove('hidden');
  } else {
    clearSearch.classList.add('hidden');
  }
  const filtered = products.flatMap(p => p.items).filter(i => i.name.toLowerCase().includes(term));
  renderProducts(filtered);
}

// Save cart to localStorage
function saveCart() {
  localStorage.setItem('tumaCart', JSON.stringify(cart));
  console.log('shop.js: Cart saved to localStorage:', cart);
  // Notify other scripts/pages that the cart changed
  try {
    window.dispatchEvent(new CustomEvent('cart:updated', { detail: cart }));
  } catch (e) {
    // ignore if CustomEvent unsupported
  }
}

// Event listeners
searchInput.addEventListener('input', handleSearch);
searchButton.addEventListener('click', handleSearch);
clearSearch.addEventListener('click', () => {
  searchInput.value = "";
  clearSearch.classList.add('hidden');
  handleSearch();
  searchInput.focus();
});
closeCart.addEventListener('click', () => toggleMobileCart(false));
searchInput.addEventListener('keypress', e => {
  if(e.key === 'Enter') handleSearch();
});

// Expose globally for inline onclick usage
window.addToCart = addToCart;
window.updateQuantity = updateQuantity;
window.removeFromCart = removeFromCart;
window.toggleMobileCart = toggleMobileCart;

// Initialize on DOM ready
document.addEventListener('DOMContentLoaded', () => {
  renderTabs();
  renderProducts(products[0].items);
  updateCart();
});
 