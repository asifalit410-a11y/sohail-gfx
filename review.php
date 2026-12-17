<?php
/**
 * Client Review Submission & Retrieval API - Sohail GFX Portfolio
 */

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
date_default_timezone_set('Asia/Karachi');

require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $reviews = [];
    if ($pdo) {
        try {
            $stmt = $pdo->query("SELECT * FROM reviews ORDER BY id DESC LIMIT 50");
            $reviews = $stmt->fetchAll();
        } catch (Exception $e) {}
    }
    if (empty($reviews)) {
        $file = __DIR__ . '/../data/reviews.json';
        if (file_exists($file)) {
            $reviews = array_reverse(json_decode(file_get_contents($file), true) ?: []);
        }
    }
    echo json_encode(['success' => true, 'reviews' => $reviews]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed. POST required.']);
    exit;
}

$raw   = file_get_contents('php://input');
$input = json_decode($raw, true);
if (!is_array($input)) {
    $input = $_POST;
}

$name     = isset($input['name']) ? trim(strip_tags($input['name'])) : '';
$location = isset($input['location']) ? trim(strip_tags($input['location'])) : '';
$rating   = isset($input['rating']) ? (int) $input['rating'] : 5;
$comment  = isset($input['comment']) ? trim(strip_tags($input['comment'])) : '';
$ip       = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

if ($rating < 1) $rating = 1;
if ($rating > 5) $rating = 5;

if (empty($name) || mb_strlen($name) < 2) {
    http_response_code(422);
    echo json_encode(['success' => false, 'error' => 'Please enter your name (at least 2 characters).']);
    exit;
}

if (empty($comment) || mb_strlen($comment) < 5) {
    http_response_code(422);
    echo json_encode(['success' => false, 'error' => 'Please write your review feedback (at least 5 characters).']);
    exit;
}

$palette = ['#d99a3d', '#b04a6a', '#4f8f6e', '#5b6cf0', '#8a6bd1', '#c0623a', '#3d8aa8', '#7a8a3d'];
$badge_color = $palette[array_rand($palette)];
$location_display = $location !== '' ? $location : 'Verified Client · Just now';
$created_at = date('Y-m-d H:i:s');

$saved_db = false;
$rev_id   = null;

if ($pdo) {
    try {
        $stmt = $pdo->prepare("
            INSERT INTO reviews (name, location, rating, comment, badge_color, ip_address, created_at)
            VALUES (:name, :loc, :rating, :comment, :color, :ip, NOW())
        ");
        $stmt->execute([
            ':name'    => $name,
            ':loc'     => $location_display,
            ':rating'  => $rating,
            ':comment' => $comment,
            ':color'   => $badge_color,
            ':ip'      => $ip
        ]);
        $rev_id   = $pdo->lastInsertId();
        $saved_db = true;
    } catch (Exception $e) {
        $saved_db = false;
    }
}

$review_record = [
    'id'          => $rev_id ?: ('rev_' . time() . '_' . substr(bin2hex(random_bytes(3)), 0, 4)),
    'name'        => $name,
    'location'    => $location_display,
    'rating'      => $rating,
    'comment'     => $comment,
    'badge_color' => $badge_color,
    'ip_address'  => $ip,
    'saved_to_db' => $saved_db,
    'created_at'  => $created_at
];

save_to_json_fallback('reviews.json', $review_record);

$initial = mb_strtoupper(mb_substr($name, 0, 1));
$stars   = str_repeat('★', $rating) . str_repeat('☆', 5 - $rating);

echo json_encode([
    'success' => true,
    'message' => 'Thank you! Your review has been published to our client reviews.',
    'review'  => [
        'id'          => $review_record['id'],
        'name'        => $name,
        'initial'     => $initial,
        'location'    => $location_display,
        'rating'      => $rating,
        'stars'       => $stars,
        'comment'     => $comment,
        'badge_color' => $badge_color
    ]
]);
