<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../vendor/autoload.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// Accept both JSON body and form POST
$contentType = $_SERVER['CONTENT_TYPE'] ?? '';
if (str_contains($contentType, 'application/json')) {
    $body     = json_decode(file_get_contents('php://input'), true) ?? [];
    $to_email = trim($body['to_email'] ?? '');
    $to_name  = trim($body['to_name']  ?? '');
    $subject  = trim($body['subject']  ?? '');
    $message  = trim($body['message']  ?? '');
    $reply_to = trim($body['reply_to'] ?? '');
} else {
    $to_email = trim($_POST['to_email'] ?? '');
    $to_name  = trim($_POST['to_name']  ?? '');
    $subject  = trim($_POST['subject']  ?? '');
    $message  = trim($_POST['message']  ?? '');
    $reply_to = trim($_POST['reply_to'] ?? '');
}

if (!$to_email || !$subject || !$message) {
    echo json_encode(['success' => false, 'error' => 'Missing required fields.']);
    exit;
}

// Credentials from Vercel environment variables
$mail_user = getenv('MAIL_USER') ?: '';
$mail_pass = getenv('MAIL_PASS') ?: '';

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = $mail_user;
    $mail->Password   = $mail_pass;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    $mail->setFrom($mail_user, 'Master Muscle Gym');
    $mail->addAddress($to_email, $to_name);

    if ($reply_to) {
        $mail->addReplyTo($reply_to);
    }

    $mail->isHTML(true);
    $mail->Subject = $subject;

    $html_message  = nl2br(htmlspecialchars($message));
    $safe_name     = htmlspecialchars($to_name);
    $mail->Body    = "
        <div style='font-family:sans-serif;font-size:15px;color:#1f2328;max-width:600px;margin:0 auto'>
            <div style='background:#111;padding:20px 24px;border-radius:8px 8px 0 0'>
                <span style='color:#fff;font-weight:900;font-size:18px;letter-spacing:1px;text-transform:uppercase'>Master Muscle</span>
            </div>
            <div style='padding:24px;border:1px solid #e5e7eb;border-top:none;border-radius:0 0 8px 8px'>
                <p style='margin:0 0 16px'>Hi <strong>{$safe_name}</strong>,</p>
                <div style='line-height:1.7'>{$html_message}</div>
            </div>
        </div>";
    $mail->AltBody = $message;

    $mail->send();
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $mail->ErrorInfo]);
}
