<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: checkout.php");
    exit();
}

$CATALOG = [
    'Caramel Latte'    => 4.50,
    'Americano'        => 3.25,
    'Espresso'         => 2.50,
    'Cappuccino'       => 3.95,
    'Mocha'            => 4.75,
    'Iced Latte'       => 3.75,
    'Flat White'       => 4.25,
    'Macchiato'        => 3.50,
    'Croissant'        => 3.50,
    'Sourdough'        => 4.75,
    'Cinnamon Roll'    => 3.75,
    'Chocolate Muffin' => 3.25,
    'Pain au Chocolat' => 4.25,
    'Blueberry Danish' => 3.95,
    'Almond Tart'      => 4.50,
    'Banana Bread'     => 2.95,
];

$userId          = (int)$_SESSION['user_id'];
$phone           = trim($_POST['phone'] ?? '');
$shippingAddress = trim($_POST['shipping_address'] ?? '');
$paymentMethod   = $_POST['payment_method'] ?? 'Cash on Delivery';
$cartJson        = $_POST['cart_json'] ?? '{}';

if (!in_array($paymentMethod, ['Cash on Delivery', 'Bank Transfer'], true)) {
    $paymentMethod = 'Cash on Delivery';
}

$cart = json_decode($cartJson, true);
if (!is_array($cart) || !$cart) {
    header("Location: cart.php");
    exit();
}

$summaryParts = [];
$totalAmount  = 0.0;

foreach ($cart as $name => $qty) {
    $qty = (int)$qty;
    if (!isset($CATALOG[$name]) || $qty <= 0) {
        continue;
    }
    $price = $CATALOG[$name];
    $totalAmount += $price * $qty;
    $summaryParts[] = $name . ' x' . $qty;
}

if (!$summaryParts) {
    header("Location: cart.php");
    exit();
}

$itemsSummary  = implode(', ', $summaryParts);
$receiptNo     = 'CB-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));
$paymentStatus = ($paymentMethod === 'Bank Transfer') ? 'Pending Verification' : 'Pay on Delivery';

$stmt = $pdo->prepare(
    "INSERT INTO orders
        (user_id, receipt_no, items_summary, total_amount, phone, shipping_address, payment_method, payment_status, status)
     VALUES
        (:uid, :receipt_no, :items_summary, :total_amount, :phone, :shipping_address, :payment_method, :payment_status, 'Pending')"
);

$stmt->execute([
    'uid'              => $userId,
    'receipt_no'       => $receiptNo,
    'items_summary'    => $itemsSummary,
    'total_amount'     => number_format($totalAmount, 2, '.', ''),
    'phone'            => $phone,
    'shipping_address' => $shippingAddress,
    'payment_method'   => $paymentMethod,
    'payment_status'   => $paymentStatus,
]);

$orderId = (int)$pdo->lastInsertId();
header("Location: receipt.php?id=" . $orderId);
exit();