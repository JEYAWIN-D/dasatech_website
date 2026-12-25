<?php
if (session_status() === PHP_SESSION_NONE) {
    $savePath = session_save_path();
    if ($savePath === '' || !@is_writable($savePath)) {
        @session_save_path(sys_get_temp_dir());
    }
    @session_start();
}
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
if (!is_array($data)) {
    $data = $_POST;
}

// Honeypot spam trap
if (!empty($data['website_url'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid submission detected.']);
    exit;
}

// CSRF validation (when session token is present)
$csrfSent = $data['csrf_token'] ?? '';
if (!empty($_SESSION['csrf_token']) && !hash_equals($_SESSION['csrf_token'], (string)$csrfSent)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Security token expired. Please refresh the page and try again.']);
    exit;
}

$name = trim(strip_tags((string)($data['name'] ?? '')));
$phone = trim(strip_tags((string)($data['phone'] ?? '')));
$email = trim(strip_tags((string)($data['email'] ?? '')));
$company = trim(strip_tags((string)($data['company'] ?? 'Not provided')));
$service = trim(strip_tags((string)($data['service'] ?? 'General Consultation')));
$message = trim(strip_tags((string)($data['message'] ?? '')));
$consent = !empty($data['consent']);

if ($name === '' || mb_strlen($name) < 2) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Please enter your full name.']);
    exit;
}
if ($phone === '' || !preg_match('/^[0-9+\-\s()]{7,20}$/', $phone)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Please enter a valid phone or WhatsApp number.']);
    exit;
}
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Please enter a valid email address.']);
    exit;
}
if ($message === '' || mb_strlen($message) < 5) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Please briefly describe your project or enquiry.']);
    exit;
}
if (isset($data['consent']) && !$consent) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Please confirm consent so our team can contact you.']);
    exit;
}

$dataDir = __DIR__ . '/../../storage/data';
if (!is_dir($dataDir) && !@mkdir($dataDir, 0750, true)) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Unable to store enquiry right now. Please call +91 76399 30148.']);
    exit;
}

// Rate Limiting (max 5 requests per 10 minutes per IP)
$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$rateFile = $dataDir . '/ratelimit.json';
$rates = file_exists($rateFile) ? (json_decode(@file_get_contents($rateFile), true) ?: []) : [];
$now = time();
$rates[$ip] = array_values(array_filter($rates[$ip] ?? [], fn($ts) => ($now - $ts) < 600));
if (count($rates[$ip]) >= 5) {
    http_response_code(429);
    echo json_encode(['success' => false, 'message' => 'Too many enquiries submitted. Please wait a few minutes or call +91 76399 30148.']);
    exit;
}
$rates[$ip][] = $now;
@file_put_contents($rateFile, json_encode($rates), LOCK_EX);

// Duplicate Submission Prevention (same phone + message hash within 5 minutes)
$logFile = $dataDir . '/inquiries.json';
$entries = file_exists($logFile) ? (json_decode(@file_get_contents($logFile), true) ?: []) : [];
$sig = hash('sha256', strtolower($phone . '|' . $message));
foreach (array_slice($entries, -25) as $prev) {
    if (($prev['sig'] ?? '') === $sig && ($now - strtotime($prev['timestamp'] ?? '1970-01-01')) < 300) {
        http_response_code(409);
        echo json_encode(['success' => false, 'message' => 'Your enquiry was already received (Ref: ' . ($prev['refCode'] ?? 'DASA') . '). Our team will contact you shortly.']);
        exit;
    }
}

$refCode = 'DASA-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));
$entries[] = [
    'refCode' => $refCode,
    'timestamp' => date('c'),
    'name' => $name,
    'phone' => $phone,
    'email' => $email,
    'company' => $company ?: 'Not provided',
    'service' => $service,
    'message' => $message,
    'ip' => $ip,
    'sig' => $sig,
];

if (@file_put_contents($logFile, json_encode($entries, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX) === false) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to save enquiry. Please call or WhatsApp +91 76399 30148.']);
    exit;
}

$to = 'dasatechmu@gmail.com';
$mailSubject = "[DASA TECH] {$service} - {$name} ({$refCode})";
$mailBody = "Reference: {$refCode}\nService: {$service}\nName: {$name}\nPhone: {$phone}\nEmail: {$email}\nCompany: {$company}\n\nRequirements:\n{$message}\n";
$headers = "From: noreply@dasatech.in\r\nReply-To: " . ($email ?: 'noreply@dasatech.in') . "\r\nX-Mailer: PHP/" . phpversion();
@mail($to, $mailSubject, $mailBody, $headers);

echo json_encode([
    'success' => true,
    'refCode' => $refCode,
    'message' => 'Your enquiry has been saved and dispatched to our engineering team.'
]);
