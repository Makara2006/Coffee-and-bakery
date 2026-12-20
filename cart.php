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
  <title>Cart — Coffee &amp; Bakery</title>
  <style>
    body { margin: 0; font-family: sans-serif; background: #faf6f1; color: #2c1e16; }
    header { display: flex; justify-content: space-between; align-items: center; padding: 1rem 5%; background: #5c3a21; color: #fff; }
    header a { color: #fff; text-decoration: none; margin-left: 1rem; }
    main { max-width: 980px; margin: 2rem auto; padding: 0 1rem; }
    table { width: 100%; border-collapse: collapse; background: #fff; border: 1px solid #e5d8c8; }
    th, td { padding: 0.85rem; text-align: left; border-bottom: 1px solid #e5d8c8; }
    th { background: #f4ece2; }
    .prod { display: flex; align-items: center; gap: 0.75rem; }
    .thumb { width: 48px; height: 48px; border-radius: 6px; object-fit: cover; background: #efe6dc; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }
    .del { background: #fff; color: #b9382c; border: 1px solid #e0a39d; border-radius: 6px; padding: 0.35rem 0.6rem; cursor: pointer; }
    .actions { display: flex; justify-content: space-between; align-items: flex-start; margin-top: 1.25rem; gap: 1rem; flex-wrap: wrap; }
    .btn { background: #5c3a21; color: #fff; border: none; padding: 0.65rem 1.1rem; border-radius: 6px; text-decoration: none; cursor: pointer; font-weight: 600; display: inline-block; }
    .btn-light { background: #fff; color: #2c1e16; border: 1px solid #cbb8a3; }
    .summary { text-align: right; }
    .summary .total { font-size: 1.35rem; font-weight: 700; margin-bottom: 0.6rem; }
  </style>
</head>
<body>
  <header>
    <strong>Coffee &amp; Bakery</strong>
    <div>
      <span>Hi, <?= htmlspecialchars($userName) ?></span>
      <a href="index.php">Menu</a>
      <a href="logout.php">Logout</a>
    </div>
  </header>

  <main>
    <h2>Cart</h2>
    <table>
      <thead>
        <tr>
          <th>Product</th>
          <th>Price</th>
          <th></th>
        </tr>
      </thead>
      <tbody id="cartBody"></tbody>
    </table>

    <div class="actions">
      <div>
        <a class="btn btn-light" href="index.php">Continue</a>
      </div>
      <div class="summary">
        <div class="total">Total: $<span id="cartTotal">0.00</span></div>
        <a class="btn" href="checkout.php">Proceed to Checkout</a>
      </div>
    </div>
  </main>

  <script>
    const CATALOG = {
      'Caramel Latte':    { price: 4.50, img: 'images/caramel-latte.jpg',    icon: '☕' },
      'Americano':        { price: 3.25, img: 'images/americano.jpg',        icon: '🖤' },
      'Espresso':         { price: 2.50, img: 'images/espresso.jpg',         icon: '☕' },
      'Cappuccino':       { price: 3.95, img: 'images/cappuccino.jpg',       icon: '☕' },
      'Mocha':            { price: 4.75, img: 'images/mocha.jpg',            icon: '🍫' },
      'Iced Latte':       { price: 3.75, img: 'images/iced-latte.jpg',       icon: '🧊' },
      'Flat White':       { price: 4.25, img: 'images/flat-white.jpg',       icon: '☕' },
      'Macchiato':        { price: 3.50, img: 'images/macchiato.jpg',        icon: '☕' },
      'Croissant':        { price: 3.50, img: 'images/croissant.jpg',        icon: '🥐' },
      'Sourdough':        { price: 4.75, img: 'images/sourdough.jpg',        icon: '🍞' },
      'Cinnamon Roll':    { price: 3.75, img: 'images/cinnamon-roll.jpg',    icon: '🌀' },
      'Chocolate Muffin': { price: 3.25, img: 'images/chocolate-muffin.jpg', icon: '🧁' },
      'Pain au Chocolat': { price: 4.25, img: 'images/pain-au-chocolat.jpg', icon: '🥐' },
      'Blueberry Danish': { price: 3.95, img: 'images/blueberry-danish.jpg', icon: '🥧' },
      'Almond Tart':      { price: 4.50, img: 'images/almond-tart.jpg',      icon: '🥧' },
      'Banana Bread':     { price: 2.95, img: 'images/banana-bread.jpg',     icon: '🍞' }
    };

    function getCart() {
      return JSON.parse(localStorage.getItem('cb_cart') || '{}');
    }

    function saveCart(cart) {
      localStorage.setItem('cb_cart', JSON.stringify(cart));
    }

    function renderCart() {
      const cart = getCart();
      const body = document.getElementById('cartBody');
      const entries = Object.entries(cart);
      let total = 0;

      if (!entries.length) {
        body.innerHTML = '<tr><td colspan="3">Your cart is empty.</td></tr>';
        document.getElementById('cartTotal').textContent = '0.00';
        return;
      }

      body.innerHTML = entries.map(([name, qty]) => {
        const info = CATALOG[name] || { price: 0, img: '', icon: '🥐' };
        const count = Math.max(1, Number(qty) || 1);
        total += info.price * count;
        return `
          <tr>
            <td>
              <div class="prod">
                <img class="thumb" src="${info.img}" alt="${name}" onerror="this.replaceWith(Object.assign(document.createElement('div'),{className:'thumb',textContent:'${info.icon}'}));" />
                <strong>${name}</strong>
              </div>
            </td>
            <td>$${info.price.toFixed(2)}</td>
            <td><button type="button" class="del" onclick="removeItem('${name}')">🗑</button></td>
          </tr>
        `;
      }).join('');

      document.getElementById('cartTotal').textContent = total.toFixed(2);
    }

    function removeItem(name) {
      const cart = getCart();
      delete cart[name];
      saveCart(cart);
      renderCart();
    }

    renderCart();
  </script>
</body>
</html>