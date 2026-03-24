<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/shiprocket_helper.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

if (!isset($_GET['id'])) {
    die('Invalid Order ID');
}

$orderId = (int)$_GET['id'];

/* ===========================
   FETCH ORDER FROM DATABASE
=========================== */
$stmt = db()->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$orderId]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    die('Order not found');
}

if (strtolower($order['shipment_status']) === 'shipped') {
    die('Order already shipped');
}

/* ===========================
   PREPARE DATA FOR SHIPROCKET
=========================== */
$orderData = [
    'order_number' => $order['order_number'],
    'customer_name' => $order['customer_name'],
    'customer_phone' => $order['customer_phone'],
    'customer_address' => $order['shipping_address'],
    'customer_city' => $order['shipping_city'],
    'customer_state' => $order['shipping_state'],
    'customer_pincode' => $order['shipping_pincode'],
    'total_amount' => $order['total_amount']
];

/* ===========================
   CALL SHIPROCKET API
=========================== */
$result = Shiprocket::createOrder($orderData);

/* ===========================
   DEBUG (IMPORTANT)
=========================== */
if (!$result['success']) {
    echo "<pre>";
    print_r($result);
    exit;
}

/* ===========================
   UPDATE DATABASE
=========================== */
$stmt = db()->prepare("
    UPDATE orders 
    SET shipment_status = 'shipped',
        shiprocket_order_id = ?
    WHERE id = ?
");

$stmt->execute([
    $result['shiprocket_order_id'],
    $orderId
]);

header('Location: orders.php');
exit;