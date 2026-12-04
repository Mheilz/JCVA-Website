<?php
declare(strict_types=1);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/PHPMailer/Exception.php';
require __DIR__ . '/PHPMailer/PHPMailer.php';
require __DIR__ . '/PHPMailer/SMTP.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Invalid request method.';
    exit;
}

// Use filter_input instead of raw $_POST
$subscriberEmail = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);

if (!$subscriberEmail) {
    echo 'Invalid email address.';
    exit;
}

// Escape for HTML output (defense-in-depth)
$safeEmail = htmlspecialchars($subscriberEmail, ENT_QUOTES, 'UTF-8');

$mail = new PHPMailer(true);

try {
    // --- SMTP SETTINGS ---
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'jcvaagencywebsite@gmail.com';
    $mail->Password   = 'fxyo ncga nhlq cria'; // move to env in production
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // PHP 8-safe constant
    $mail->Port       = 587;

    // --- EMAIL HEADER ---
    $mail->setFrom('jcvaagencywebsite@gmail.com', 'JC VA Agency Website');
    $mail->addAddress('inquiry@jcvaagency.ph', 'JC VA Agency Website');

    // --- EMAIL CONTENT ---
    $mail->isHTML(true);
    $mail->Subject = 'New Newsletter Subscription';
    $mail->Body = "
        <h2>New Newsletter Subscriber</h2>
        <p><strong>Email:</strong> {$safeEmail}</p>
        <hr>
        <p><em>This subscription was sent from the JC VA Agency website form.</em></p>
    ";

    // --- SEND ---
    if ($mail->send()) {
        echo 'OK';
    } else {
        echo 'Mailer Error: ' . $mail->ErrorInfo;
    }

} catch (Exception $e) {
    echo 'Mailer Error: ' . $mail->ErrorInfo;
}