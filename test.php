<?php
require 'sendmail.php';

$to = "treasure988888@gmail.com"; 
$subject = "Test Email from Tresure";
$body = "<h3>Hello, this is a test email from Treasure!</h3>";

if (sendMail($to, $subject, $body)) {
    echo "Email sent successfully!";
} else {
    echo "Failed to send email.";
}
?>