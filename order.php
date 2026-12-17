<?php
// API Endpoint: Order Booking & Payment Screenshot Submission
header('Content-Type: application/json; charset=utf-8');
date_default_timezone_set('Asia/Karachi');
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/formsubmit.php';

$settings = file_exists(__DIR__ . '/../config/settings.php') ? require __DIR__ . '/../config/settings.php' : [];

// Check request method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed. Use POST.']);
    exit;
}

// Support both multipart/form-data and JSON
$input = $_POST;
if (empty($input)) {
    $raw = file_get_contents('php://input');
    $input = json_decode($raw, true) ?: [];
}

$mode        = trim($input['payment_mode'] ?? 'mobile');
$name        = trim($input['customer_name'] ?? '');
$email       = trim($input['email'] ?? '');
$whatsapp    = trim($input['whatsapp'] ?? '');
$service     = trim($input['service'] ?? '');
$description = trim($input['description'] ?? '');
$requirements= trim($input['requirements'] ?? '');
$amount      = trim($input['amount'] ?? '');
$ip          = $_SERVER['REMOTE_ADDR'] ?? '';

// Determine payment/order mode cleanly
if ($mode === 'card') {
    $cardRaw = preg_replace('/\D/', '', $input['card_number'] ?? '');
    $last4 = substr($cardRaw, -4) ?: '4242';
    $method = "Credit/Debit Card (Visa/Mastercard ending in {$last4})";
    $trx_id = 'CARD-' . $last4 . '-' . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));
    $initial_status = 'Payment Verified';
} elseif ($mode === 'direct') {
    $method = trim($input['payment_method'] ?? 'Direct Order');
    $trx_id = trim($input['transaction_id'] ?? '');
    if ($trx_id === '') {
        $trx_id = 'Pending Confirmation';
    }
    $initial_status = 'Payment Pending';
} else {
    $method = trim($input['payment_method'] ?? 'Direct Order');
    $trx_id = trim($input['transaction_id'] ?? '');
    if ($trx_id === '') {
        $trx_id = 'Pending Confirmation';
    }
    $initial_status = 'Payment Under Review';
}

// Validate required fields
if (empty($name) || empty($email) || empty($whatsapp) || empty($service) || empty($description) || empty($amount)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Please fill all required customer and order details.'
    ]);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Please enter a valid email address.']);
    exit;
}

// Generate unique order tracking number
$order_num = 'ORD-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5)) . '-GFX';

// Handle payment screenshot upload safely
$screenshot_path = '';
if (isset($_FILES['screenshot']) && $_FILES['screenshot']['error'] === UPLOAD_ERR_OK) {
    $fileTmp  = $_FILES['screenshot']['tmp_name'];
    $fileSize = $_FILES['screenshot']['size'];
    $fileName = $_FILES['screenshot']['name'];

    // 1. Max size: 8MB
    if ($fileSize > 8 * 1024 * 1024) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Screenshot file size exceeds 8MB limit.']);
        exit;
    }

    // 2. Validate extension
    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $allowed_exts = ['jpg', 'jpeg', 'png', 'webp', 'pdf'];
    if (!in_array($ext, $allowed_exts)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Only JPG, PNG, WebP images, and PDF documents are allowed.']);
        exit;
    }

    // 3. Validate MIME type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime  = finfo_file($finfo, $fileTmp);
    finfo_close($finfo);
    $allowed_mimes = ['image/jpeg', 'image/png', 'image/webp', 'application/pdf'];
    if (!in_array($mime, $allowed_mimes)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Invalid file format. Uploaded file is not a valid image or PDF.']);
        exit;
    }

    // 4. Verify image integrity if image
    if ($mime !== 'application/pdf') {
        $imgInfo = @getimagesize($fileTmp);
        if ($imgInfo === false) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Corrupt or unreadable image file.']);
            exit;
        }
    }

    // 5. Store with random filename in protected uploads folder
    $uploadDir = ensure_upload_directory();
    $safeName  = 'pay_' . date('Ymd_His') . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
    $targetPath = $uploadDir . '/' . $safeName;

    if (move_uploaded_file($fileTmp, $targetPath)) {
        $screenshot_path = 'uploads/' . $safeName;
    }
}

// Initial status
$initial_status = ($mode === 'direct' && $screenshot_path === '' && $trx_id === 'Pending Confirmation')
    ? 'Payment Pending'
    : 'Payment Under Review';
$db_saved = false;

// 1. Save into MySQL if connected
if ($pdo) {
    try {
        $stmt = $pdo->prepare("
            INSERT INTO orders (
                order_number, customer_name, email, whatsapp, service, description, requirements,
                payment_method, amount, transaction_id, screenshot_path, status, ip_address
            ) VALUES (
                :order_num, :name, :email, :whatsapp, :service, :desc, :req,
                :method, :amount, :trx, :screenshot, :status, :ip
            )
        ");
        $stmt->execute([
            ':order_num'   => $order_num,
            ':name'        => $name,
            ':email'       => $email,
            ':whatsapp'    => $whatsapp,
            ':service'     => $service,
            ':desc'        => $description,
            ':req'         => $requirements,
            ':method'      => $method,
            ':amount'      => $amount,
            ':trx'         => $trx_id,
            ':screenshot'  => $screenshot_path,
            ':status'      => $initial_status,
            ':ip'          => $ip
        ]);
        $db_saved = true;
    } catch (Exception $e) {
        $db_saved = false;
    }
}

// 2. Always persist into JSON fallback
$orderData = [
    'order_number'    => $order_num,
    'customer_name'   => $name,
    'email'           => $email,
    'whatsapp'        => $whatsapp,
    'service'         => $service,
    'description'     => $description,
    'requirements'    => $requirements,
    'payment_method'  => $method,
    'amount'          => $amount,
    'transaction_id'  => $trx_id,
    'screenshot_path' => $screenshot_path,
    'status'          => $initial_status,
    'admin_notes'     => '',
    'ip_address'      => $ip,
    'saved_to_mysql'  => $db_saved,
    'created_at'      => date('Y-m-d H:i:s')
];
save_to_json_fallback('orders.json', $orderData);

// 3. Build Pre-filled WhatsApp Link
$waNumber = $settings['whatsapp']['number'] ?? '923001234567';
$waMsg = "🎨 *NEW DESIGN ORDER & PAYMENT CONFIRMATION*\n";
$waMsg .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
$waMsg .= "📋 *Order ID:* {$order_num}\n";
$waMsg .= "👤 *Client Name:* {$name}\n";
$waMsg .= "📱 *WhatsApp:* {$whatsapp}\n";
$waMsg .= "📧 *Email:* {$email}\n";
$waMsg .= "🖌️ *Service:* {$service}\n";
$waMsg .= "💰 *Amount Paid:* {$amount}\n";
$waMsg .= "💳 *Method:* {$method}\n";
$waMsg .= "🔢 *Transaction ID:* {$trx_id}\n";
if (!empty($description)) {
    $waMsg .= "📝 *Project:* " . substr($description, 0, 150) . (strlen($description) > 150 ? '...' : '') . "\n";
}
$waMsg .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
$waMsg .= "📎 *Note:* Payment screenshot uploaded on website. Sending this confirmation to verify and start work!";

$whatsapp_url = "https://wa.me/" . rawurlencode($waNumber) . "?text=" . rawurlencode($waMsg);

// 4. Send Order & Payment Notification Email to msohailgfx@gmail.com via FormSubmit
$recipient_email = !empty($settings['inquiry_email']) ? trim($settings['inquiry_email']) : 'msohailgfx@gmail.com';
$protocol        = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
$host            = $_SERVER['HTTP_HOST'] ?? 'localhost';
$screenshot_info = $screenshot_path ? ($protocol . $host . '/uuhp/' . $screenshot_path) : 'No receipt file uploaded';
$order_subject   = "New Order & Payment \u{2013} {$name} \u{2013} {$service} ({$order_num})";

$order_fields = [
    'Order_Number'             => $order_num,
    'Customer_Name'            => $name,
    'email'                    => $email,
    'WhatsApp_Number'          => $whatsapp,
    'Service_Ordered'          => $service,
    'Amount_Paid'              => $amount,
    'Payment_Method'           => $method,
    'Transaction_ID'           => $trx_id,
    'Order_Status'             => $initial_status,
    'Project_Description'      => $description,
    'Additional_Requirements'  => $requirements !== '' ? $requirements : 'None specified',
    'Payment_Receipt'          => $screenshot_info,
    'Submission_Date_and_Time' => date('M d, Y \a\t h:i A') . ' (PKT)',
    'Website_Name'             => 'Sohail GFX Portfolio',
    '_subject'                 => $order_subject,
    '_replyto'                 => $email,
    '_template'                => 'table',
    '_captcha'                 => 'false'
];

$dispatch = send_formsubmit_email($recipient_email, $order_fields, $settings, 10);

save_to_json_fallback('email_log.json', [
    'type'             => 'order',
    'order_number'     => $order_num,
    'recipient'        => $recipient_email,
    'subject'          => $order_subject,
    'client'           => "{$name} <{$email}>",
    'service'          => $service,
    'amount'           => $amount,
    'email_delivered'  => $dispatch['email_delivered'],
    'needs_activation' => $dispatch['needs_activation'],
    'http_status'      => $dispatch['http_status'],
    'service_message'  => $dispatch['service_message'],
    'timestamp'        => date('Y-m-d H:i:s')
]);

// Output response
echo json_encode([
    'success'          => true,
    'message'          => "Your order has been booked! Tracking ID: {$order_num}",
    'order_number'     => $order_num,
    'status'           => $initial_status,
    'whatsapp_url'     => $whatsapp_url,
    'whatsapp_link'    => $whatsapp_url,
    'screenshot_saved' => !empty($screenshot_path),
    'db_saved'         => $db_saved,
    'email_delivered'  => $dispatch['email_delivered'],
    'needs_activation' => $dispatch['needs_activation'],
    'email_recipient'  => $recipient_email
]);
