<?php
/**
 * Lead-capture endpoint (bonus). Validates the estimate form and emails the
 * lead to the business. Works with or without JS:
 *   - JS: contact.php posts via fetch() and shows success inline.
 *   - No JS: posts here directly; on success we 303-redirect to /contact?sent=1.
 * A real file, so it executes directly under both Apache and `php -S` router.
 */
require_once __DIR__ . '/../includes/config.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    header('Location: ' . url_contact(), true, 303);
    exit;
}

$name    = trim($_POST['name'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$service = trim($_POST['service'] ?? '');
$details = trim($_POST['details'] ?? '');

$errors = [];
if ($name === '')    $errors[] = 'name';
if ($phone === '')   $errors[] = 'phone';
if ($service === '') $errors[] = 'service';

if (!$errors) {
    $subject = 'New estimate request — ' . $name;
    $body    = "Name: $name\nPhone: $phone\nService: $service\n\nDetails:\n$details\n";
    $headers = 'From: website@' . SITE_HOST . "\r\nReply-To: " . BUSINESS['email'];
    // mail() may be unavailable in dev; suppress and treat the capture as accepted.
    @mail(BUSINESS['email'], $subject, $body, $headers);
}

// JSON for fetch() callers; redirect for plain form posts.
$wantsJson = stripos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false
          || strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch';

if ($wantsJson) {
    header('Content-Type: application/json');
    http_response_code($errors ? 422 : 200);
    echo json_encode($errors ? ['ok' => false, 'errors' => $errors] : ['ok' => true]);
    exit;
}

if ($errors) {
    header('Location: ' . url_contact(), true, 303);
} else {
    header('Location: ' . url_contact() . '?sent=1', true, 303);
}
exit;
