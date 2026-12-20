<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit();
}

$userName = $_SESSION['user_name'] ?? 'Customer';
$userRole = $_SESSION['user_role'] ?? 'customer';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Coffee &amp; Bakery — Menu</title>
  <style>
    body { margin: 0; font-family: sans-serif; background: #faf6f1; color: #2c1e16; }
    header { display: flex; justify-content: space-between; align-items: center; padding: 1rem 5%; background: #5c3a21; color: #fff; }
    nav { display: flex; gap: 0.75rem; align-items: center; flex-wrap: wrap; }
    nav a, button { color: #fff; background: #c88a4b; border: none; padding: 0.45rem 0.85rem; border-radius: 6px; text-decoration: none; cursor: pointer; font-weight: 600; }
    .outline { background: transparent; border: 1px solid #fff; }
    main { max-width: 960px; margin: 2rem auto; padding: 0 1rem; }
    .filters { display: flex; gap: 0.5rem; margin-bottom: 1rem; }
    .filters button { background: #fff; color: #5c3a21; border: 1px solid #e5d8c8; }
    .filters button.active { background: #5c3a21; color: #fff; }
    .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 1rem; }
    .card { background: #fff; border: 1px solid #e5d8c8; border-radius: 8px; padding: 1rem; }
    .msg { background: #e8f5e9; color: #1b5e20; padding: 0.6rem 1rem; border-radius: 6px; margin-bottom: 1rem; }
  </style>
</head>
<body>
  <header>
    <strong>Coffee &amp; Bakery</strong>
    <nav>
      <span>Hi, <?= htmlspecialchars($userName) ?></span>
      <?php if ($userRole === 'admin'): ?>
        <a class="outline" href="admin.php">Admin</a>
      <?php endif; ?>
      <a class="outline" href="logout.php">Logout</a>
      <a href="cart.php">Cart (<span id="count">0</span>)</a>
    </nav>
  </header>

  <main>
    <?php if (isset($_GET['ordered'])): ?>
      <div class="msg">Order saved!</div>
    <?php endif; ?>

    <h2>Menu</h2>
    <div class="filters">
      <button type="button" class="active" onclick="filterItems('All', this)">All</button>
      <button type="button" onclick="filterItems('Coffee', this)">Coffee</button>
      <button type="button" onclick="filterItems('Bakery', this)">Bakery</button>
    </div>

    <div class="grid" id="menuGrid"></div>
  </main>

  <script>
    const items = [
      { name: 'Caramel Latte',    cat: 'Coffee', price: 4.50 },
      { name: 'Americano',        cat: 'Coffee', price: 3.25 },
      { name: 'Espresso',         cat: 'Coffee', price: 2.50 },
      { name: 'Cappuccino',       cat: 'Coffee', price: 3.95 },
      { name: 'Mocha',            cat: 'Coffee', price: 4.75 },
      { name: 'Iced Latte',       cat: 'Coffee', price: 3.75 },
      { name: 'Flat White',       cat: 'Coffee', price: 4.25 },
      { name: 'Macchiato',        cat: 'Coffee', price: 3.50 },
      { name: 'Croissant',        cat: 'Bakery', price: 3.50 },
      { name: 'Sourdough',        cat: 'Bakery', price: 4.75 },
      { name: 'Cinnamon Roll',    cat: 'Bakery', price: 3.75 },
      { name: 'Chocolate Muffin', cat: 'Bakery', price: 3.25 },
      { name: 'Pain au Chocolat', cat: 'Bakery', price: 4.25 },
      { name: 'Blueberry Danish', cat: 'Bakery', price: 3.95 },
      { name: 'Almond Tart',      cat: 'Bakery', price: 4.50 },
      { name: 'Banana Bread',     cat: 'Bakery', price: 2.95 }
    ];

    function getCart() {
      return JSON.parse(localStorage.getItem('cb_cart') || '{}');
    }

    function saveCart(cart) {
      localStorage.setItem('cb_cart', JSON.stringify(cart));
      renderCount();
    }

    function renderCount() {
      const cart = getCart();
      const count = Object.values(cart).reduce((sum, qty) => sum + Number(qty || 0), 0);
      document.getElementById('count').textContent = count;
    }

    function renderMenu(cat = 'All') {
      const grid = document.getElementById('menuGrid');
      grid.innerHTML = items
        .filter(i => cat === 'All' || i.cat === cat)
        .map(i => `
          <div class="card">
            <small>${i.cat}</small>
            <h3>${i.name}</h3>
            <p>$${i.price.toFixed(2)}</p>
            <button type="button" onclick="addItem('${i.name}')">Add</button>
          </div>
        `).join('');
    }

    function filterItems(cat, btn) {
      document.querySelectorAll('.filters button').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      renderMenu(cat);
    }

    function addItem(name) {
      const cart = getCart();
      cart[name] = (Number(cart[name]) || 0) + 1;
      saveCart(cart);
    }

    renderMenu();
    renderCount();
  </script>
</body>
</html>