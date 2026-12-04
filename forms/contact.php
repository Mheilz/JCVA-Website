<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Sanitize form input
    $name     = htmlspecialchars($_POST['name']);
    $email    = htmlspecialchars($_POST['email']);
    $company  = htmlspecialchars($_POST['company']);
    $nature   = htmlspecialchars($_POST['natureofbusiness']);
    $subject  = htmlspecialchars($_POST['subject']);
    $website  = htmlspecialchars($_POST['website']);
    $message  = htmlspecialchars($_POST['message']);

    $mail = new PHPMailer(true);

    try {
        // --- SMTP SETTINGS ---
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'jcvaagencywebsite@gmail.com';   // Your Gmail
        $mail->Password   = 'fxyo ncga nhlq cria';           // Gmail App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // --- EMAIL HEADER ---
        $mail->setFrom('jcvaagencywebsite@gmail.com', 'JC VA Agency Website');
        $mail->addAddress('inquiry@jcvaagency.ph', 'JC VA Agency Website');
        
        // --- EMAIL CONTENT ---
        $mail->isHTML(true);
        $mail->Subject = "New Inquiry from {$company} - {$subject}";
        $mail->Body = "
            <h2>New Inquiry from JC VA Agency Website</h2>
            <p><strong>Name:</strong> {$name}</p>
            <p><strong>Email:</strong> {$email}</p>
            <p><strong>Company:</strong> {$company}</p>
            <p><strong>Nature of Business:</strong> {$nature}</p>
            <p><strong>Website/Social Media:</strong> {$website}</p>
            <hr>
            <p><strong>Message:</strong><br>{$message}</p>
            <hr>
            <p><em>This message was sent via JC VA Agency Contact Form.</em></p>
        ";

        // --- SEND EMAIL ---
        if ($mail->send()) {
            echo 'OK'; // success response for AJAX
        } else {
            echo 'Mailer Error: ' . $mail->ErrorInfo;
        }

    } catch (Exception $e) {
        echo 'Mailer Error: ' . $mail->ErrorInfo;
    }

} else {
    echo 'Invalid request method.';
}
?>
