<?php
// 1. Check if the form was actually submitted via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 2. Sanitize user inputs to prevent cross-site scripting (XSS) or header injections
    $name    = htmlspecialchars(strip_tags(trim($_POST['name'])));
    $email   = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $subject = htmlspecialchars(strip_tags(trim($_POST['subject'])));
    $message = htmlspecialchars(strip_tags(trim($_POST['message'])));

    // 3. Validation: Make sure no fields are empty and the email is valid
    if (empty($name) || empty($subject) || empty($message) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Redirect back with an error code if validation fails
        header("Location: Contact.html?status=error");
        exit;
    }

    // 4. Configure your email destination settings
    $to = "your-email@example.com"; // <-- REPLACE THIS WITH YOUR ACTUAL EMAIL
    $email_subject = "Portfolio Contact: " . $subject;
    
    // 5. Construct the clean email body structure
    $email_content = "You have received a new message from your portfolio contact form.\n\n";
    $email_content .= "Name: $name\n";
    $email_content .= "Email: $email\n\n";
    $email_content .= "Message:\n$message\n";

    // 6. Build secure email headers
    $headers = "From: webmaster@yourdomain.com\r\n"; // Best practice: Use an email originating from your hosting domain
    $headers .= "Reply-To: $email\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();

    // 7. Attempt to send the email using PHP's native mail() system
    if (mail($to, $email_subject, $email_content, $headers)) {
        // Success redirect
        header("Location: Contact.html?status=success");
    } else {
        // Server configuration mail error redirect
        header("Location: Contact.html?status=server_error");
    }
    exit;
} else {
    // If someone tries to access this script directly without POSTing, redirect them back
    header("Location: Contact.html");
    exit;
}
?>