<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Sanitize input
    $name       = htmlspecialchars($_POST['name']);
    $company    = htmlspecialchars($_POST['company']);
    $email      = htmlspecialchars($_POST['email']);
    $phone      = htmlspecialchars($_POST['phone']);
    $website    = htmlspecialchars($_POST['website']);
    $employees  = htmlspecialchars($_POST['numberofemployee']);
    $nature     = htmlspecialchars($_POST['natureofbusiness']);
    $rawDate    = htmlspecialchars($_POST['date']);
    $timezone   = htmlspecialchars($_POST['timezone']);
    $message    = htmlspecialchars($_POST['message']);

    // --- Convert date/time to readable format with timezone ---
    try {
        // Create DateTime object from form input
        $datetime = new DateTime($rawDate, new DateTimeZone($timezone));
        // Format: October 29, 2025 - 03:54 AM
        $formattedDate = $datetime->format('F j, Y - g:i A');
    } catch (Exception $e) {
        $formattedDate = $rawDate . " (invalid timezone)";
    }

    $mail = new PHPMailer(true);

    try {
        // --- SMTP CONFIG ---
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'jcvaagencywebsite@gmail.com';
        $mail->Password   = 'fxyo ncga nhlq cria';   // Gmail App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // --- EMAIL HEADER ---
        $mail->setFrom('jcvaagencywebsite@gmail.com', 'JC VA Agency Website');
        $mail->addAddress('inquiry@jcvaagency.ph', 'JC VA Agency Website');
        
        // --- EMAIL CONTENT ---
        $mail->isHTML(true);
        $mail->Subject = "New Appointment Request from {$company}";
        $mail->Body = "
            <h2>New Appointment Booking Request</h2>
            <p><strong>Name:</strong> {$name}</p>
            <p><strong>Company:</strong> {$company}</p>
            <p><strong>Email:</strong> {$email}</p>
            <p><strong>Phone:</strong> {$phone}</p>
            <p><strong>Website/Social Media:</strong> {$website}</p>
            <p><strong>Number of Employees:</strong> {$employees}</p>
            <p><strong>Nature of Business:</strong> {$nature}</p>
            <p><strong>Preferred Date & Time:</strong> {$formattedDate}</p>
            <p><strong>Timezone:</strong> {$timezone}</p>
            <hr>
            <p><strong>Message / Requested Skills:</strong><br>{$message}</p>
            <hr>
            <p><em>This message was sent via JC VA Agency Appointment Form.</em></p>
        ";

        // --- SEND EMAIL ---
        if ($mail->send()) {
            echo 'OK';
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
