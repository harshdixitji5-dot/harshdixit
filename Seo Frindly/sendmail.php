<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $to = "Harsh.dixitji.5@gmail.com"; // your Gmail ID
    $name = htmlspecialchars($_POST["name"]);
    $email = htmlspecialchars($_POST["email"]);
    $website = htmlspecialchars($_POST["website"]);
    $mobile = htmlspecialchars($_POST["mobile"]);
    $subject = htmlspecialchars($_POST["subject"]);
    $message = htmlspecialchars($_POST["message"]);

    $email_subject = "New Contact Form Submission: $subject";
    $email_body = "You have received a new message:\n\n".
                  "Name: $name\n".
                  "Email: $email\n".
                  "Website: $website\n".
                  "Mobile: $mobile\n".
                  "Subject: $subject\n".
                  "Message:\n$message";

    $headers = "From: $email\r\nReply-To: $email";

    if (mail($to, $email_subject, $email_body, $headers)) {
        echo "✅ Thank you! We will contact you soon.";
    } else {
        echo "❌ Message could not be sent.";
    }
}
?>
