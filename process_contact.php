<?php
/**
 * process_contact.php — D&C Tech Solution Contact Form Handler
 * Validates and processes the contact form submission.
 * Returns JSON response for AJAX or redirects for standard POST.
 */

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contact.php');
    exit;
}

// ---- Sanitize & Validate ----
function sanitize(string $value): string {
    return htmlspecialchars(strip_tags(trim($value)));
}

$errors = [];
$name    = sanitize($_POST['name']    ?? '');
$email   = sanitize($_POST['email']   ?? '');
$phone   = sanitize($_POST['phone']   ?? '');
$message = sanitize($_POST['message'] ?? '');

// Required field checks
if (empty($name)) {
    $errors['name'] = 'Your name is required.';
}
if (empty($email)) {
    $errors['email'] = 'Your email address is required.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Please enter a valid email address.';
}
if (empty($message)) {
    $errors['message'] = 'Please write a message.';
}
if (strlen($message) < 10) {
    $errors['message'] = 'Message is too short. Please give us some more detail.';
}

// Phone (optional) — basic numeric/format check
if (!empty($phone) && !preg_match('/^[\d\s\+\-\(\)]{7,15}$/', $phone)) {
    $errors['phone'] = 'Please enter a valid phone number.';
}

// ---- Handle AJAX requests ----
$isAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) &&
          strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

if (!empty($errors)) {
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'errors' => $errors]);
        exit;
    }
    // Store errors in session for redirect
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION['form_errors']  = $errors;
    $_SESSION['form_data']    = compact('name', 'email', 'phone', 'message');
    header('Location: contact.php?status=error');
    exit;
}

// ---- Send Email (configure before going live) ----
$toEmail     = 'dctechsolution147@gmail.com';         // ← Change to your real email
$fromEmail   = 'noreply@dctechsolution.com';          // ← Change to your domain email
$subjectLine = "New Enquiry from D&C Tech Solution Website — $name";

$emailBody  = "New contact form submission from D&C Tech Solution website.\n\n";
$emailBody .= "-------------------------------------------\n";
$emailBody .= "Name    : $name\n";
$emailBody .= "Email   : $email\n";
$emailBody .= "Phone   : " . ($phone ?: 'Not provided') . "\n";
$emailBody .= "Message :\n$message\n";
$emailBody .= "-------------------------------------------\n";
$emailBody .= "Submitted: " . date('d M Y H:i:s') . " IST\n";

$headers  = "From: D&C Tech Solution Website <$fromEmail>\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

$mailSent = mail($toEmail, $subjectLine, $emailBody, $headers);

// ---- Respond ----
if ($isAjax) {
    header('Content-Type: application/json');
    if ($mailSent) {
        echo json_encode([
            'success' => true,
            'message' => "Thank you, $name! We've received your message and will get back to you within 24 hours.",
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'errors'  => ['general' => 'Message could not be sent. Please email us directly at dctechsolution147@gmail.com'],
        ]);
    }
    exit;
}

// Standard redirect
if ($mailSent) {
    header('Location: contact.php?status=success');
} else {
    header('Location: contact.php?status=mail_error');
}
exit;
