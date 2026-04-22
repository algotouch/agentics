<?php
/**
 * Contact form handler for Quatro website
 * Place this file at the root of your web server alongside the dist/ files.
 * Make sure PHP mail() is configured on your server.
 *
 * To use a custom SMTP server instead, install PHPMailer:
 *   composer require phpmailer/phpmailer
 * and update the sendMail() function below.
 */

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(200);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["success" => false, "error" => "Method not allowed"]);
    exit;
}

$input = file_get_contents("php://input");
$data = json_decode($input, true);

// Fallback to $_POST if JSON body is empty
if (!$data) {
    $data = $_POST;
}

// Sanitize inputs
$name    = htmlspecialchars(strip_tags($data["name"]    ?? $data["שם"]    ?? "Unknown"));
$email   = filter_var($data["email"] ?? $data["אימייל"] ?? "", FILTER_SANITIZE_EMAIL);
$message = htmlspecialchars(strip_tags($data["message"] ?? $data["הודעה"] ?? "No message"));
$phone   = htmlspecialchars(strip_tags($data["phone"]   ?? $data["טלפון"] ?? ""));

// Destination email (change this to your email address)
$to      = "quatro.agency4@gmail.com";
$subject = "הודעה חדשה מהאתר | New message from website - " . $name;

$body  = "Name / שם: $name\n";
$body .= "Email: $email\n";
if ($phone) $body .= "Phone / טלפון: $phone\n";
$body .= "Message / הודעה:\n$message\n";

$headers  = "From: noreply@qutro.co.il\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "X-Mailer: PHP/" . phpversion();

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(["success" => false, "error" => "Invalid email address"]);
    exit;
}

$sent = mail($to, $subject, $body, $headers);

if ($sent) {
    echo json_encode(["success" => true, "message" => "Message sent successfully"]);
} else {
    http_response_code(500);
    echo json_encode(["success" => false, "error" => "Failed to send email. Check server mail configuration."]);
}
