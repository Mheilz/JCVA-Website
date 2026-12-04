<?php

class PHP_Email_Form {
    public $to;
    public $from_name;
    public $from_email;
    public $subject;
    public $message;
    public $ajax = false;
    public $smtp = array();

    // Add message to the email
    public function add_message($message, $type) {
        if($type == 'Message') {
            $this->message = $message;
        } else {
            $this->$type = $message;
        }
    }

    // Send email function
    public function send() {
        // Headers
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8" . "\r\n";

        // From Email
        $headers .= "From: " . $this->from_name . " <" . $this->from_email . ">" . "\r\n";

        // Additional Headers (Optional)
        $headers .= "Reply-To: " . $this->from_email . "\r\n";

        // Build the email content
        $email_content = "
        <html>
        <head>
            <title>" . $this->subject . "</title>
        </head>
        <body>
            <h2>Message from " . $this->from_name . " (" . $this->from_email . ")</h2>
            <p><strong>Subject:</strong> " . $this->subject . "</p>
            <p><strong>Message:</strong><br>" . nl2br($this->message) . "</p>
        </body>
        </html>
        ";

        // SMTP Configuration (Optional)
        if (isset($this->smtp) && count($this->smtp) > 0) {
            // If you want to use SMTP, enable and configure the SMTP settings here
            // Example: SMTP via PHPMailer or similar library
        } else {
            // Sending the email
            if(mail($this->to, $this->subject, $email_content, $headers)) {
                if($this->ajax) {
                    return json_encode(array("status" => "success", "message" => "Your message has been sent. Thank you!"));
                } else {
                    return "Your message has been sent. Thank you!";
                }
            } else {
                if($this->ajax) {
                    return json_encode(array("status" => "error", "message" => "Something went wrong. Please try again later."));
                } else {
                    return "Something went wrong. Please try again later.";
                }
            }
        }
    }
}

?>
