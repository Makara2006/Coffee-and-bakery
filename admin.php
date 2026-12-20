<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit();
}

if (($_SESSION['user_role'] ?? 'customer') !== 'admin') {
    http_response_code(403);
    die("Access denied: Admin only. <a href='index.php'>Back to menu</a>");
}

$allowedStatuses = ['Pending', 'Ready', 'Completed'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $orderId = (int)($_POST['order_id'] ?? 0);
    $status  = $_POST['status'] ?? '';

    if ($orderId > 0 && in_array($status, $allowedStatuses, true)) {
        $upd = $pdo->prepare("UPDATE orders SET status = :status WHERE id = :id");
        $upd->execute(['status' => $status, 'id' => $orderId]);
    }
    header("Location: admin.php?updated=1");
    exit();
}

$stmt = $pdo->query("
    SELECT o.id, o.items_summary, o.total_amount, o.status, o.created_at, u.full_name, u.email
    FROM orders o
    JOIN users u ON u.id = o.user_id
    ORDER BY o.id DESC
");
$orders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Orders — Coffee &amp; Bakery</title>
  <style>
    body { margin: 0; font-family: sans-serif; background: #faf6f1; color: #2c1e16; }
    header { display: flex; justify-content: space-between; align-items: center; padding: 1rem 5%; background: #5c3a21; color: #fff; }
    nav { display: flex; gap: 0.75rem; align-items: center; }
    nav a, button { color: #fff; background: #c88a4b; border: none; padding: 0.45rem 0.85rem; border-radius: 6px; text-decoration: none; cursor: pointer; }
    .outline { background: transparent; border: 1px solid #fff; }
    main { max-width: 1000px; margin: 2rem auto; padding: 0 1rem; }
    table { width: 100%; border-collapse: collapse; background: #fff; margin-top: 0.75rem; }
    th, td { border: 1px solid #e5d8c8; padding: 0.65rem; text-align: left; }
    th { background: #f4ece2; }
    select { padding: 0.35rem; border-radius: 4px; border: 1px solid #cbb8a3; }
    .msg { background: #e8f5e9; color: #1b5e20; padding: 0.6rem 1rem; border-radius: 6px; margin-bottom: 1rem; }
  </style>
</head>
<body>
  <header>
    <strong>Coffee &amp; Bakery — Admin</strong>
    <nav>
      <a class="outline" href="index.php">Menu</a>
      <a class="outline" href="logout.php">Logout</a>
    </nav>
  </header>

  <main>
    <?php if (isset($_GET['updated'])): ?>
      <div class="msg">Order status updated.</div>
    <?php endif; ?>

    <h2>All Orders</h2>
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Customer</th>
          <th>Items</th>
          <th>Total</th>
          <th>Status</th>
          <th>Update</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!$orders): ?>
          <tr><td colspan="6">No orders yet.</td></tr>
        <?php else: ?>
          <?php foreach ($orders as $o): ?>
            <tr>
              <td><?= (int)$o['id'] ?></td>
              <td><?= htmlspecialchars($o['full_name']) ?> (<?= htmlspecialchars($o['email']) ?>)</td>
              <td><?= htmlspecialchars($o['items_summary']) ?></td>
              <td>$<?= number_format((float)$o['total_amount'], 2) ?></td>
              <td><?= htmlspecialchars($o['status']) ?></td>
              <td>
                <form method="POST" style="display:flex; gap:0.4rem; margin:0;">
                  <input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>" />
                  <select name="status">
                    <?php foreach ($allowedStatuses as $st): ?>
                      <option value="<?= $st ?>" <?= $o['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                    <?php endforeach; ?>
                  </select>
                  <button type="submit">Save</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </main>
</body>
</html>