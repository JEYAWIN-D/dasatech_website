<?php
header('Content-Type: application/json');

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

$name = trim($data['name'] ?? '');
$phone = trim($data['phone'] ?? '');
$company = trim($data['company'] ?? 'Not provided');
$message = trim($data['message'] ?? '');
$email = trim($data['email'] ?? '');
$subject = trim($data['subject'] ?? 'Project Consultation Request');

if ($name === '' || ($phone === '' && $email === '') || $message === '') {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Please provide your name, contact details, and project brief.']);
    exit;
}

$refCode = 'DASA-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));

// Store inquiry locally in data/inquiries.json for auditability
$dataDir = __DIR__ . '/../data';
if (!is_dir($dataDir)) {
    @mkdir($dataDir, 0755, true);
}
$logFile = $dataDir . '/inquiries.json';
$entries = [];
if (file_exists($logFile)) {
    $existing = json_decode(@file_get_contents($logFile), true);
    if (is_array($existing)) {
        $entries = $existing;
    }
}
$entries[] = [
    'refCode' => $refCode,
    'timestamp' => date('c'),
    'name' => $name,
    'phone' => $phone,
    'email' => $email,
    'company' => $company,
    'subject' => $subject,
    'message' => $message,
    'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
];
@file_put_contents($logFile, json_encode($entries, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

// Attempt native PHP mail() if configured on server
$to = 'dasatechmu@gmail.com';
$mailSubject = "[DASA TECH] {$subject} - {$name} ({$refCode})";
$mailBody = "Reference: {$refCode}\nName: {$name}\nPhone: {$phone}\nEmail: {$email}\nCompany: {$company}\n\nRequirements:\n{$message}\n";
$headers = "From: noreply@dasatech.in\r\nReply-To: " . ($email ?: 'noreply@dasatech.in') . "\r\nX-Mailer: PHP/" . phpversion();
@mail($to, $mailSubject, $mailBody, $headers);

echo json_encode([
    'success' => true,
    'refCode' => $refCode,
    'message' => 'Project brief dispatched successfully.'
]);
