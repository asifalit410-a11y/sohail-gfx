<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';

$raw = file_get_contents('php://input');
$input = json_decode($raw, true) ?: $_POST;
$email = trim($input['email'] ?? '');
$ip = $_SERVER['REMOTE_ADDR'] ?? '';

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Please provide a valid email address.']);
    exit;
}

$saved_db = false;

if ($pdo) {
    try {
        $stmt = $pdo->prepare("INSERT IGNORE INTO newsletter_subscribers (email, ip_address) VALUES (:email, :ip)");
        $stmt->execute([':email' => $email, ':ip' => $ip]);
        $saved_db = true;
    } catch (Exception $e) {
        $saved_db = false;
    }
}

save_to_json_fallback('subscribers.json', [
    'email' => $email,
    'ip' => $ip,
    'saved_to_mysql' => $saved_db
]);

echo json_encode([
    'success' => true,
    'message' => 'Thanks! You’re on the list.',
    'db_saved' => $saved_db
]);
