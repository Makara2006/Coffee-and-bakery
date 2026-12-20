<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit();
}

$orderId = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("
    SELECT o.*, u.full_name, u.email, u.role
    FROM orders o
    JOIN users u ON u.id = o.user_id
    WHERE o.id = :id
    LIMIT 1
");
$stmt->execute(['id' => $orderId]);
$order = $stmt->fetch();

if (!$order || ((int)$order['user_id'] !== (int)$_SESSION['user_id'] && ($_SESSION['user_role'] ?? '') !== 'admin')) {
    http_response_code(404);
    die("Receipt not found.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Receipt <?= htmlspecialchars($order['receipt_no']) ?> — Coffee &amp; Bakery</title>
  <style>
    body { margin: 0; font-family: sans-serif; background: #f3f5f9; color: #2c1e16; padding: 2rem 1rem; }
    .receipt { max-width: 720px; margin: 0 auto; background: #fff; border-radius: 12px; padding: 2rem; box-shadow: 0 6px 24px rgba(0,0,0,0.06); }
    .top { display: flex; justify-content: space-between; border-bottom: 1px solid #e5d8c8; padding-bottom: 1rem; }
    .meta { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin: 1.25rem 0; }
    table { width: 100%; border-collapse: collapse; margin: 1rem 0; }
    th, td { padding: 0.65rem 0.25rem; border-bottom: 1px solid #ece3d8; text-align: left; }
    .badge { display: inline-block; padding: 0.2rem 0.55rem; border-radius: 6px; background: #f7c948; font-weight: 700; font-size: 0.85rem; }
    .actions { max-width: 720px; margin: 1.25rem auto 0; display: flex; justify-content: center; gap: 0.75rem; }
    .btn { background: #5c3a21; color: #fff; border: none; padding: 0.7rem 1.2rem; border-radius: 8px; cursor: pointer; text-decoration: none; font-weight: 600; }
    .btn-light { background: #fff; color: #2c1e16; border: 1px solid #cbb8a3; }
    @media print { .actions { display: none; } body { background: #fff; padding: 0; } .receipt { box-shadow: none; } }
  </style>
</head>
<body>
  <div class="receipt">
    <div class="top">
      <div>
        <h2 style="margin:0;color:#5c3a21;">Coffee &amp; Bakery</h2>
        <div style="color:#7a685b;font-size:0.9rem;">Phnom Penh, Cambodia | support@coffeebakery.local</div>
      </div>
      <div style="text-align:right;">
        <strong>ORDER RECEIPT</strong><br />
        <span><?= htmlspecialchars($order['receipt_no']) ?></span><br />
        <small style="color:#7a685b;"><?= htmlspecialchars($order['created_at']) ?></small>
      </div>
    </div>

    <div class="meta">
      <div>
        <strong>Billed to</strong><br />
        <?= htmlspecialchars($order['full_name']) ?><br />
        <?= htmlspecialchars($order['email']) ?><br />
        <?= htmlspecialchars($order['phone']) ?>
      </div>
      <div>
        <strong>Ship to</strong><br />
        <?= nl2br(htmlspecialchars($order['shipping_address'])) ?>
      </div>
    </div>

    <table>
      <thead>
        <tr><th>Order Summary</th><th style="text-align:right;">Amount</th></tr>
      </thead>
      <tbody>
        <tr>
          <td><?= htmlspecialchars($order['items_summary']) ?></td>
          <td style="text-align:right;">$<?= number_format((float)$order['total_amount'], 2) ?></td>
        </tr>
        <tr>
          <td style="text-align:right;"><strong>Total</strong></td>
          <td style="text-align:right;"><strong>$<?= number_format((float)$order['total_amount'], 2) ?></strong></td>
        </tr>
      </tbody>
    </table>

    <p><strong>Payment method:</strong> <?= htmlspecialchars($order['payment_method']) ?></p>
    <p><strong>Payment status:</strong> <span class="badge"><?= htmlspecialchars($order['payment_status']) ?></span></p>
    <p><strong>Order status:</strong> <span class="badge"><?= htmlspecialchars($order['status']) ?></span></p>
    <p style="text-align:center;color:#7a685b;margin-top:1.5rem;">Thank you for shopping with Coffee &amp; Bakery!</p>
  </div>

  <div class="actions">
    <button type="button" class="btn" onclick="window.print()">Print / Save as PDF</button>
    <a class="btn btn-light" href="index.php">Back to Menu</a>
  </div>
</body>
</html>