// Simple cart (localStorage)
const CART_KEY = 'pcjr_cart_v1';

function readCart() {
  try { return JSON.parse(localStorage.getItem(CART_KEY)) || []; } 
  catch (e) { return []; }
}

function writeCart(cart) {
  localStorage.setItem(CART_KEY, JSON.stringify(cart));
  updateCartCount();
  renderCartRoot();
}

function addToCart(item) {
  const cart = readCart();
  const found = cart.find(c => c.id == item.id);
  if (found) found.qty += 1;
  else cart.push({ ...item, qty: 1 });
  
  writeCart(cart);
}

function changeQty(id, change) {
  let cart = readCart();
  const item = cart.find(c => c.id == id);
  if (item) {
    item.qty += change;
    if (item.qty <= 0) cart = cart.filter(c => c.id != id);
    writeCart(cart);
  }
}

function removeFromCart(id) {
  const cart = readCart().filter(i => i.id != id);
  writeCart(cart);
}

function clearCart() {
  if(confirm("Are you sure you want to clear your cart?")) {
    writeCart([]);
  }
}

// --- UPDATED CHECKOUT LOGIC ---
async function checkout() {
  // 1. Check Login
  if (typeof isUserLoggedIn !== 'undefined' && !isUserLoggedIn) {
    alert("Please Log In to checkout.");
    window.location.href = "login.php";
    return;
  }

  const cart = readCart();
  if (cart.length === 0) {
    alert("Your cart is empty!");
    return;
  }
  
  if(!confirm("Confirm your order?")) return;

  // 2. Send Cart to PHP
  try {
    const response = await fetch('place_order.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ cart: cart })
    });

    const result = await response.json();

    if (result.success) {
        // 3. Clear Cart and Redirect on Success
        writeCart([]); 
        window.location.href = "cart.php?success=1";
    } else {
        alert("Order failed: " + result.message);
    }
  } catch (error) {
    console.error('Error:', error);
    alert("An error occurred processing your order.");
  }
}

function updateCartCount() {
  const el = document.getElementById('cart-count');
  if (!el) return;
  const count = readCart().reduce((s, i) => s + i.qty, 0);
  el.textContent = count;
}

// Event Listeners
document.addEventListener('click', (e) => {
  const btn = e.target.closest('.add-cart');
  if (btn) {
    e.preventDefault();
    const id = btn.dataset.id;
    const title = btn.dataset.title || btn.getAttribute('data-title');
    const price = Number(btn.dataset.price || btn.getAttribute('data-price') || 0);
    
    addToCart({ id, title, price });
    
    // Visual Feedback
    const originalText = btn.textContent;
    btn.textContent = 'Added ✓';
    btn.style.background = '#059669';
    btn.style.color = '#fff';
    setTimeout(() => {
      btn.textContent = originalText;
      btn.style.background = '';
      btn.style.color = '';
    }, 1000);
  }
});

function renderCartRoot() {
  const root = document.getElementById('cart-root');
  if (!root) return;
  
  const cart = readCart();
  
  if (cart.length === 0) {
    root.innerHTML = `
      <div style="text-align: center; padding: 50px; background: white; border-radius: 8px;">
        <h2>Your cart is empty</h2>
        <a href="store.php" class="btn btn-primary" style="margin-top:15px">Start Shopping</a>
      </div>`;
    return;
  }

  let total = 0;
  let itemsHtml = `<div class="cart-items">`;
  cart.forEach(item => {
    const itemTotal = item.price * item.qty;
    total += itemTotal;
    itemsHtml += `
      <div class="cart-row">
        <div class="cart-info">
            <strong>${escapeHtml(item.title)}</strong>
            <div class="muted">Price: ₱${Number(item.price).toLocaleString()}</div>
        </div>
        <div class="cart-qty">
            <button onclick="changeQty(${item.id}, -1)">-</button>
            <span>${item.qty}</span>
            <button onclick="changeQty(${item.id}, 1)">+</button>
        </div>
        <div class="cart-price">
            ₱${itemTotal.toLocaleString()}
            <button onclick="removeFromCart(${item.id})" class="text-danger">×</button>
        </div>
      </div>`;
  });
  itemsHtml += `</div>`;

  const summaryHtml = `
    <div class="cart-summary">
      <h3>Order Summary</h3>
      <div class="summary-row total">
        <span>Total</span>
        <span>₱${total.toLocaleString()}</span>
      </div>
      <button onclick="checkout()" class="btn btn-primary" style="width: 100%;">Proceed to Checkout</button>
      <button onclick="clearCart()" class="btn-text" style="width: 100%; margin-top: 10px; color: #64748b;">Clear Cart</button>
    </div>
  `;

  root.innerHTML = `<div class="cart-layout">${itemsHtml}${summaryHtml}</div>`;
}

function escapeHtml(str) {
  return String(str).replace(/[&<>"']/g, (s) =>
    ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[s])
  );
}

document.addEventListener('DOMContentLoaded', () => {
  updateCartCount();
  renderCartRoot();
});