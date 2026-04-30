<?php



if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (!empty($_POST['name']) || !empty($_POST['hidden-message'])) {
        echo 'Stop execution';
        die(); // Stop execution if honeypot fields are filled
    }

    $name = htmlspecialchars($_POST['full-name']);
    $email = htmlspecialchars($_POST['c-email']);
    $phone = htmlspecialchars($_POST['phone-number']);

    // Set recipient email
    $to = "umutaqi@axcelnet.com";
    $subject = "Inquiry from AxcelNet Contact Form";

    // Email content
    $email_content = "
    An inquiry form was submitted on AxcelNet Website, following details were specified.\n
    Name: $name\n
    Email: $email\n
    Phone: $phone\n
    ";

    // Email headers
    $headers = "From: $email\r\nReply-To: $email";

    // Email headers with Reply-To
    $headers = "From: AxcelNet Website <umutaqi@axcelnet.com>\r\n";
    $headers .= "Reply-To: $email\r\n"; // Allows the recipient to reply directly to the sender's email
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";


    // Send email and redirect
    if (mail($to, $subject, $email_content, $headers)) {
        header("Location: index.html?status=success"); // Redirect to contact-us.html with success status
        exit();
    } else {
        header("Location: index.html?status=error"); // Redirect to contact-us.html with error status
        exit();
    }
} else {
    header("Location: index.html"); // Redirect if accessed directly
    exit();
}
