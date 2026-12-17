<?php
/**
 * Project Inquiry API Endpoint - Sohail GFX Portfolio
 * Validates client inquiries, stores in MySQL/JSON, and dispatches
 * complete formatted emails to msohailgfx@gmail.com via FormSubmit.
 */

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
date_default_timezone_set('Asia/Karachi');

// Load database, settings, and FormSubmit helper
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/formsubmit.php';
$settings = file_exists(__DIR__ . '/../config/settings.php') ? require __DIR__ . '/../config/settings.php' : [];

// Receiving email address
$recipient_email = !empty($settings['inquiry_email']) ? trim($settings['inquiry_email']) : 'msohailgfx@gmail.com';
$website_name    = 'Sohail GFX Portfolio';

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed. POST required.']);
    exit;
}

// Parse request payload (JSON or standard POST / FormData)
$raw_input = file_get_contents('php://input');
$data = json_decode($raw_input, true);
if (!is_array($data)) {
    $data = $_POST;
}

// Extract and sanitize all form fields
$name                    = isset($data['name']) ? trim(strip_tags($data['name'])) : '';
$email                   = isset($data['email']) ? trim(filter_var($data['email'], FILTER_SANITIZE_EMAIL)) : '';
$phone                   = isset($data['phone']) ? trim(strip_tags($data['phone'])) : '';
$service                 = isset($data['service']) ? trim(strip_tags($data['service'])) : 'Logo Design';
$budget                  = isset($data['budget']) ? trim(strip_tags($data['budget'])) : 'Not specified';
$additional_requirements = isset($data['additional_requirements']) ? trim(strip_tags($data['additional_requirements'])) : '';
$message                 = isset($data['message']) ? trim(strip_tags($data['message'])) : '';

$ip             = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
$time_sql       = date('Y-m-d H:i:s');
$time_formatted = date('M d, Y \a\t h:i A') . ' (PKT)';

// Server-side validation (format & required fields; note: no OTP verification is performed)
$errors = [];

if (empty($name) || mb_strlen($name) < 2) {
    $errors[] = 'Please enter your full name (at least 2 characters).';
}

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please provide a valid email address format.';
}

if (empty($service)) {
    $errors[] = 'Please select the service you need.';
}

if (empty($message) || mb_strlen($message) < 5) {
    $errors[] = 'Please provide your project description (at least 5 characters).';
}

if (!empty($errors)) {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'error'   => implode(' ', $errors),
        'errors'  => $errors
    ]);
    exit;
}

// 1. Store in MySQL database (`contacts` table)
$saved_db   = false;
$inquiry_id = null;

if ($pdo) {
    try {
        $stmt = $pdo->prepare("
            INSERT INTO contacts (name, email, phone, service, budget, additional_requirements, message, ip_address, created_at)
            VALUES (:name, :email, :phone, :service, :budget, :req, :message, :ip, NOW())
        ");
        $stmt->execute([
            ':name'    => $name,
            ':email'   => $email,
            ':phone'   => $phone,
            ':service' => $service,
            ':budget'  => $budget,
            ':req'     => $additional_requirements,
            ':message' => $message,
            ':ip'      => $ip
        ]);
        $inquiry_id = $pdo->lastInsertId();
        $saved_db   = true;
    } catch (Exception $e) {
        $saved_db = false;
    }
}

// 2. JSON backup storage (ensures inquiries are retained in Admin Portal even if DB is offline)
$inquiry_record = [
    'id'                      => $inquiry_id ?: ('inq_' . time() . '_' . substr(bin2hex(random_bytes(3)), 0, 4)),
    'name'                    => $name,
    'email'                   => $email,
    'phone'                   => $phone,
    'service'                 => $service,
    'budget'                  => $budget,
    'additional_requirements' => $additional_requirements,
    'message'                 => $message,
    'ip_address'              => $ip,
    'created_at'              => $time_sql,
    'saved_to_db'             => $saved_db
];
save_to_json_fallback('messages.json', $inquiry_record);

// 3. Dispatch complete, structured inquiry via FormSubmit
$ref_tag       = $inquiry_id ? " (#{$inquiry_id})" : '';
$email_subject = "New Project Inquiry \u{2013} {$name} \u{2013} {$service}{$ref_tag}";

$phone_display = $phone !== '' ? $phone : 'Not provided';
$req_display   = $additional_requirements !== '' ? $additional_requirements : 'None specified';

$formsubmit_fields = [
    'Full_Name'                => $name,
    'email'                    => $email,
    'Phone_Number'             => $phone_display,
    'Service_Needed'           => $service,
    'Estimated_Budget'         => $budget,
    'Project_Description'      => $message,
    'Additional_Requirements'  => $req_display,
    'Submission_Date_and_Time' => $time_formatted,
    'Website_Name'             => $website_name,
    '_subject'                 => $email_subject,
    '_replyto'                 => $email,
    '_template'                => 'table',
    '_captcha'                 => 'false'
];

$dispatch                 = send_formsubmit_email($recipient_email, $formsubmit_fields, $settings, 20);
$email_delivered          = $dispatch['email_delivered'];
$needs_activation         = $dispatch['needs_activation'];
$http_status              = $dispatch['http_status'];
$service_response_message = $dispatch['service_message'];
$origin                   = $dispatch['origin'];

// Log delivery status
save_to_json_fallback('email_log.json', [
    'type'             => 'inquiry',
    'recipient'        => $recipient_email,
    'subject'          => $email_subject,
    'client'           => "{$name} <{$email}>",
    'phone'            => $phone_display,
    'service'          => $service,
    'budget'           => $budget,
    'email_delivered'  => $email_delivered,
    'needs_activation' => $needs_activation,
    'http_status'      => $http_status,
    'service_message'  => $service_response_message,
    'timestamp'        => $time_sql
]);

if ($email_delivered) {
    http_response_code(200);
    echo json_encode([
        'success'         => true,
        'email_delivered' => true,
        'recipient'       => $recipient_email,
        'message'         => "Thank you, {$name}! Your project inquiry has been sent to {$recipient_email}. We will reply to {$email} shortly.",
        'inquiry_id'      => $inquiry_id
    ]);
    exit;
}

if ($needs_activation) {
    http_response_code(403);
    echo json_encode([
        'success'          => false,
        'email_delivered'  => false,
        'needs_activation' => true,
        'recipient'        => $recipient_email,
        'error'            => "FormSubmit requires one-time activation for {$recipient_email} on {$origin}. Please open the 'Activate Form' email in {$recipient_email} and click Activate Form, then resubmit. (Your inquiry was saved locally in the database as ID " . ($inquiry_id ?: 'saved') . ".)",
        'details'          => $service_response_message,
        'inquiry_id'       => $inquiry_id
    ]);
    exit;
}

http_response_code(502);
echo json_encode([
    'success'         => false,
    'email_delivered' => false,
    'error'           => "Email delivery failed ({$service_response_message}). Your inquiry was saved in the website database (ID: " . ($inquiry_id ?: 'saved') . "), or you can email {$recipient_email} directly.",
    'recipient'       => $recipient_email
]);
exit;
