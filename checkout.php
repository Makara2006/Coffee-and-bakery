<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit();
}
$userName = $_SESSION['user_name'] ?? 'Customer';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Checkout — Coffee &amp; Bakery</title>
  <style>
    body { margin: 0; font-family: sans-serif; background: #faf6f1; color: #2c1e16; }
    header { display: flex; justify-content: space-between; align-items: center; padding: 1rem 5%; background: #5c3a21; color: #fff; }
    header a { color: #fff; text-decoration: none; margin-left: 1rem; }
    main { max-width: 980px; margin: 2rem auto; padding: 0 1rem; }
    .layout { display: grid; grid-template-columns: 1.4fr 1fr; gap: 1.25rem; align-items: start; }
    .card { background: #fff; border: 1px solid #e5d8c8; border-radius: 10px; padding: 1.25rem; }
    label { display: block; font-weight: 600; margin-top: 0.9rem; font-size: 0.92rem; }
    textarea, input, select { width: 100%; box-sizing: border-box; margin-top: 0.35rem; padding: 0.65rem; border: 1px solid #cbb8a3; border-radius: 8px; font-family: inherit; }
    .hint { font-size: 0.82rem; color: #7a685b; margin-top: 0.3rem; }
    .row { display: flex; justify-content: space-between; align-items: center; padding: 0.5rem 0; border-bottom: 1px solid #f0e6da; }
    .qty-btn { width: 28px; height: 28px; border-radius: 50%; border: 1px solid #5c3a21; background: #fff; color: #5c3a21; cursor: pointer; font-weight: 700; }
    .total-row { display: flex; justify-content: space-between; font-size: 1.2rem; font-weight: 700; margin-top: 0.9rem; }
    .btns { display: flex; gap: 0.6rem; margin-top: 1.25rem; }
    .btn { background: #5c3a21; color: #fff; border: none; padding: 0.7rem 1.2rem; border-radius: 8px; font-weight: 600; cursor: pointer; text-decoration: none; }
    .btn-light { background: #fff; color: #2c1e16; border: 1px solid #cbb8a3; }
    @media (max-width: 760px) { .layout { grid-template-columns: 1fr; } }
  </style>
</head>
<body>
  <header>
    <strong>Coffee &amp; Bakery</strong>
    <div>
      <span>Hi, <?= htmlspecialchars($userName) ?></span>
      <a href="cart.php">Cart</a>
      <a href="logout.php">Logout</a>
    </div>
  </header>

  <main>
    <h2>Checkout</h2>
    <form class="layout" action="place_order.php" method="POST" onsubmit="return submitCheckout()">
      <div class="card">
        <h3>Payment</h3>

        <label for="shipping_address">Address</label>
        <textarea id="shipping_address" name="shipping_address" rows="3" required placeholder="Street, Phnom Penh"></textarea>

        <label for="phone">Phone Number</label>
        <input id="phone" type="text" name="phone" required placeholder="012 345 678" />
        <div class="hint">We use this number to contact you about your delivery.</div>

        <label for="payment_method">Payment Method</label>
        <select id="payment_method" name="payment_method">
          <option value="Cash on Delivery">Cash on Delivery</option>
          <option value="Bank Transfer">Bank Transfer</option>
        </select>
        <div class="hint">Bank Transfer: you will see our QR note on your receipt. Cash on Delivery: pay when you receive it.</div>

        <input type="hidden" name="cart_json" id="cartJsonInput" />

        <div class="btns">
          <button type="submit" class="btn">Place Order</button>
          <a class="btn btn-light" href="cart.php">Back to Cart</a>
        </div>
      </div>

      <div class="card">
        <h3>Order Summary</h3>
        <div id="summaryItems"></div>
        <div class="total-row">
          <span>Total</span>
          <span>$<span id="summaryTotal">0.00</span></span>
        </div>
      </div>
    </form>
  </main>

  <script>
    const CATALOG = {
      'Caramel Latte':    4.50,
      'Americano':        3.25,
      'Espresso':         2.50,
      'Cappuccino':       3.95,
      'Mocha':            4.75,
      'Iced Latte':       3.75,
      'Flat White':       4.25,
      'Macchiato':        3.50,
      'Croissant':        3.50,
      'Sourdough':        4.75,
      'Cinnamon Roll':    3.75,
      'Chocolate Muffin': 3.25,
      'Pain au Chocolat': 4.25,
      'Blueberry Danish': 3.95,
      'Almond Tart':      4.50,
      'Banana Bread':     2.95
    };

    function getCart() {
      return JSON.parse(localStorage.getItem('cb_cart') || '{}');
    }

    function saveCart(cart) {
      localStorage.setItem('cb_cart', JSON.stringify(cart));
    }

    function changeQty(name, delta) {
      const cart = getCart();
      const next = (cart[name] || 0) + delta;
      if (next <= 0) delete cart[name];
      else cart[name] = next;
      saveCart(cart);
      renderSummary();
    }

    function renderSummary() {
      const cart = getCart();
      const box = document.getElementById('summaryItems');
      const entries = Object.entries(cart);
      let total = 0;

      if (!entries.length) {
        box.innerHTML = '<p>No items in cart.</p>';
        document.getElementById('summaryTotal').textContent = '0.00';
        return;
      }

      box.innerHTML = entries.map(([name, qty]) => {
        const price = CATALOG[name] || 0;
        const sub = price * qty;
        total += sub;
        return `
          <div class="row">
            <span>${name}</span>
            <span>
              <button type="button" class="qty-btn" onclick="changeQty('${name}', -1)">-</button>
              <strong style="margin:0 0.35rem;">${qty}</strong>
              <button type="button" class="qty-btn" onclick="changeQty('${name}', 1)">+</button>
              <strong style="margin-left:0.5rem;">$${sub.toFixed(2)}</strong>
            </span>
          </div>
        `;
      }).join('');

      document.getElementById('summaryTotal').textContent = total.toFixed(2);
    }

    function submitCheckout() {
      const cart = getCart();
      if (!Object.keys(cart).length) {
        alert('Your cart is empty.');
        return false;
      }
      document.getElementById('cartJsonInput').value = JSON.stringify(cart);
      localStorage.removeItem('cb_cart');
      return true;
    }

    renderSummary();
  </script>
</body>
</html>