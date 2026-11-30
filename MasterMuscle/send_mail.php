<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../vendor/autoload.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$to_email = trim($_POST['to_email'] ?? '');
$to_name  = trim($_POST['to_name']  ?? '');
$subject  = trim($_POST['subject']  ?? '');
$message  = trim($_POST['message']  ?? '');

if (!$to_email || !$subject || !$message) {
    echo json_encode(['success' => false, 'error' => 'Missing required fields.']);
    exit;
}

$mail = new PHPMailer(true);

try {
    // SMTP — Gmail
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'mastermusclegym08@gmail.com'; // ← your Gmail address
    $mail->Password   = 'agavdakxmxmbfjli';            // ← your App Password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    // Sender & recipient
    $mail->setFrom('mastermusclegym08@gmail.com', 'Master Muscle Gym');
    $mail->addAddress($to_email, $to_name);

    // Content
    $mail->isHTML(true);
    $mail->Subject = $subject;

    // Plain text version of the message (nl2br for HTML)
    $html_message = nl2br(htmlspecialchars($message));
    $mail->Body    = "
        <div style='font-family:sans-serif;font-size:15px;color:#1f2328;max-width:600px;margin:0 auto'>
            <div style='background:#111;padding:20px 24px;border-radius:8px 8px 0 0'>
                <span style='color:#fff;font-weight:900;font-size:18px;letter-spacing:1px;text-transform:uppercase'>Master Muscle</span>
            </div>
            <div style='padding:24px;border:1px solid #e5e7eb;border-top:none;border-radius:0 0 8px 8px'>
                <p style='margin:0 0 16px'>Hi <strong>" . htmlspecialchars($to_name) . "</strong>,</p>
                <div style='line-height:1.7'>{$html_message}</div>
            </div>
        </div>";
    $mail->AltBody = $message;

    $mail->send();
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $mail->ErrorInfo]);
}
