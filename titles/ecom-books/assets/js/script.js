let cart = [];

function addToCart(id, title, price) {
  const existing = cart.find(item => item.id === id);
  if (existing) {
    existing.qty += 1;
  } else {
    cart.push({ id, title, price, qty: 1 });
  }
  updateCartUI();
}

function updateCartUI() {
  const cartItems = document.getElementById('cartItems');
  const cartCount = document.getElementById('cartCount');
  const cartTotal = document.getElementById('cartTotal');

  if (!cartItems) return; // in case not loaded

  cartItems.innerHTML = '';
  let total = 0;
  cart.forEach(item => {
    total += item.qty * item.price;
    cartItems.innerHTML += `<div>${item.title} x ${item.qty} = ₹${item.qty * item.price}</div>`;
  });

  cartCount.innerText = cart.reduce((sum, item) => sum + item.qty, 0);
  cartTotal.innerText = total.toFixed(2);
}

function toggleCart() {
  const sidebar = document.getElementById('cartSidebar');
  sidebar.style.display = sidebar.style.display === 'block' ? 'none' : 'block';
}
