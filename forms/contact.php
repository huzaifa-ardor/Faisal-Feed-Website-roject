<?php

// Get the form data
$name = $_POST['name'];
$email = $_POST['email'];
$subject = $_POST['subject'];
$message = $_POST['message'];

// Validate the form data
if (empty($name) || empty($email) || empty($subject) || empty($message)) {
    // Display an error message
    echo 'Please fill in all required fields.';
    exit;
}

// Send the email
$to = 'huzaifa.ardor@email.com';
$subject = 'Contact form submission from ' . $name;
$body = "
Name: $name
Email: $email
Subject: $subject
Message: $message
";
$headers = 'From: ' . $email . "\r\n" .
    'Reply-To: ' . $email . "\r\n" .
    'X-Mailer: PHP/' . phpversion();

if (mail($to, $subject, $body, $headers)) {
    // Display a success message
    echo 'Your message has been sent. Thank you!';
} else {
    // Display an error message
    echo 'There was an error sending your message. Please try again later.';
}

?>
