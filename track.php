<?php
// API Endpoint: Order Status Tracking
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';

$query = trim($_GET['order_number'] ?? $_GET['q'] ?? '');

if (empty($query)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Please provide an Order Tracking ID (e.g. ORD-XXXX-GFX).']);
    exit;
}

$order = get_order_by_number($query);

// Also try searching by email if not found by order number
if (!$order && filter_var($query, FILTER_VALIDATE_EMAIL)) {
    global $pdo;
    if ($pdo) {
        try {
            $stmt = $pdo->prepare("SELECT * FROM orders WHERE email = :e ORDER BY created_at DESC LIMIT 1");
            $stmt->execute([':e' => $query]);
            $order = $stmt->fetch();
        } catch (Exception $e) {}
    }
}

if (!$order) {
    http_response_code(404);
    echo json_encode(['success' => false, 'error' => 'No order found matching "' . htmlspecialchars($query) . '". Please check your Order ID.']);
    exit;
}

// Return sanitized order data (protecting sensitive details)
echo json_encode([
    'success'         => true,
    'order_number'    => $order['order_number'],
    'customer_name'   => htmlspecialchars($order['customer_name']),
    'service'         => htmlspecialchars($order['service']),
    'amount'          => htmlspecialchars($order['amount']),
    'payment_method'  => htmlspecialchars($order['payment_method']),
    'status'          => $order['status'],
    'created_at'      => $order['created_at'],
    'admin_notes'     => htmlspecialchars($order['admin_notes'] ?? '')
]);
